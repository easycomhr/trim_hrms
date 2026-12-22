<?php
/**
 * Báo cáo ngoại lệ chấm công — xuất .xlsx
 *  Liệt kê theo nhân viên/ngày: MISSING_IN / MISSING_OUT / WRONG_SHIFT / SHORT_HOURS (error_flag) và đi trễ / về sớm.
 *  Sheet 'Ngoai le' (chi tiết) + sheet 'Tong hop' (đếm theo loại, theo phòng ban).
 * Tham số: month, year, departmentid (tùy chọn), userid (tùy chọn).
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

list($year, $month) = rpt_period();
$deptId = (int)rpt_req('departmentid');
$userId = rpt_req('userid');
$first = sprintf('%04d-%02d-01', $year, $month);
$last = date('Y-m-t', strtotime($first));
$cond = '';
if ($deptId > 0) $cond .= " AND us.departmentid=$deptId";
if ($userId !== '') $cond .= " AND uwh.userid='" . DB_escape_string($userId) . "'";

ComputeDailyAttendanceSymbols($first, $last);

$sql = "SELECT uwh.userid, us.realname, dp.departmentname, uwh.dateworked, uwh.attendance_symbol sym, uwh.error_flag err,
          ws.workstart, ws.workend, uwh.fromdatetime, uwh.todatetime,
          CASE WHEN uwh.attendance_symbol IN ('X','X/2') AND ws.dayoff=0 AND uwh.fromdatetime > CONCAT(uwh.dateworked,' ',ws.workstart)
               THEN TIMESTAMPDIFF(MINUTE, CONCAT(uwh.dateworked,' ',ws.workstart), uwh.fromdatetime) ELSE 0 END late_min,
          CASE WHEN uwh.attendance_symbol IN ('X','X/2') AND ws.dayoff=0 AND uwh.todatetime > uwh.fromdatetime AND uwh.todatetime < CONCAT(uwh.dateworked,' ',ws.workend)
               THEN TIMESTAMPDIFF(MINUTE, uwh.todatetime, CONCAT(uwh.dateworked,' ',ws.workend)) ELSE 0 END early_min
        FROM tbluserworkhours uwh
        JOIN tblusers us ON us.userid=uwh.userid
        LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid
        LEFT JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
        WHERE uwh.dateworked BETWEEN '$first' AND '$last' $cond
        HAVING (err IS NOT NULL AND err<>'') OR late_min>0 OR early_min>0
        ORDER BY dp.departmentname, uwh.userid, uwh.dateworked";
$res = DB_query($sql, $db);
$data = array();
while ($x = DB_fetch_assoc($res)) $data[] = $x;

$errLabel = array(
    'MISSING_IN'  => 'Thiếu quẹt vào',
    'MISSING_OUT' => 'Thiếu quẹt ra',
    'WRONG_SHIFT' => 'Sai ca',
    'SHORT_HOURS' => 'Thiếu giờ làm'
);

$xl = rpt_new_workbook('Báo cáo ngoại lệ');
$ws = $xl->getActiveSheet();
$ws->setTitle('Ngoai le');
$heads = array(
    'STT', 'Mã NV', 'Họ và tên', 'Phòng ban', 'Ngày',
    "Giờ vào\nca", "Giờ ra\nca", "Giờ vào\nthực tế", "Giờ ra\nthực tế",
    'Loại ngoại lệ', 'Mã lỗi', "Trễ\n(phút)", "Sớm\n(phút)"
);
$lcIdx = count($heads) - 1;
$lc = rpt_col($lcIdx);

$scope = $userId !== '' ? ('Mã NV: ' . $userId) : ('Phòng ban: ' . rpt_dept_name($deptId));
rpt_style_banner(
    $ws,
    $lc,
    sprintf('BÁO CÁO NGOẠI LỆ CHẤM CÔNG THÁNG %02d/%d', $month, $year),
    $scope . '   |   Tổng số dòng ngoại lệ: ' . count($data) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    15
);

// 2 tầng header
$ws->getRowDimension(4)->setRowHeight(22);
$ws->getRowDimension(5)->setRowHeight(32);
$ws->mergeCells('A4:E4'); $ws->setCellValue('A4', 'THÔNG TIN NHÂN VIÊN & NGÀY');
$ws->mergeCells('F4:I4'); $ws->setCellValue('F4', 'CA LÀM VIỆC & GIỜ QUẸT THẺ');
$ws->mergeCells('J4:M4'); $ws->setCellValue('J4', 'CHI TIẾT NGOẠI LỆ');
rpt_style_group_header($ws, 'A4:E4', '1F4E78');
rpt_style_group_header($ws, 'F4:I4', '2F5597');
rpt_style_group_header($ws, 'J4:M4', 'C00000');

foreach ($heads as $i => $h) $ws->setCellValue(rpt_col($i) . '5', $h);
rpt_style_header($ws, 'A5:E5', 'D9E1F2', '1F4E78');
rpt_style_header($ws, 'F5:I5', 'E9EDF4', '1F4E78');
rpt_style_header($ws, 'J5:M5', 'FCE4D6', '9C0006');

$r0 = 6; $row = $r0; $stt = 1;
$cnt = array();
$zero = array('MISSING_IN' => 0, 'MISSING_OUT' => 0, 'WRONG_SHIFT' => 0, 'SHORT_HOURS' => 0, 'LATE' => 0, 'EARLY' => 0);
$tot = $zero;
$errRows = array();
$sumLate = 0; $sumEarly = 0;

foreach ($data as $x) {
    $kinds = array();
    $hasErr = ($x['err'] !== null && $x['err'] !== '');
    if ($hasErr) $kinds[] = isset($errLabel[$x['err']]) ? $errLabel[$x['err']] : $x['err'];
    if ($x['late_min'] > 0) $kinds[] = 'Đi trễ';
    if ($x['early_min'] > 0) $kinds[] = 'Về sớm';

    $dn = $x['departmentname'] === null ? '(Chưa có phòng ban)' : $x['departmentname'];
    if (!isset($cnt[$dn])) $cnt[$dn] = $zero;
    if ($hasErr) {
        if (!isset($tot[$x['err']])) $tot[$x['err']] = 0;
        if (!isset($cnt[$dn][$x['err']])) $cnt[$dn][$x['err']] = 0;
        $tot[$x['err']]++; $cnt[$dn][$x['err']]++;
    }
    if ($x['late_min'] > 0) { $tot['LATE']++; $cnt[$dn]['LATE']++; }
    if ($x['early_min'] > 0) { $tot['EARLY']++; $cnt[$dn]['EARLY']++; }

    $ws->setCellValue("A$row", $stt++);
    $ws->getCell("B$row")->setValueExplicit($x['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
    $ws->setCellValue("C$row", $x['realname']);
    $ws->setCellValue("D$row", $dn);
    $ws->setCellValue("E$row", date('d/m/Y', strtotime($x['dateworked'])));
    $ws->setCellValue("F$row", $x['workstart'] ? substr($x['workstart'], 0, 5) : '');
    $ws->setCellValue("G$row", $x['workend'] ? substr($x['workend'], 0, 5) : '');
    $ws->setCellValue("H$row", ts_valid_dt($x['fromdatetime']) ? substr($x['fromdatetime'], 11, 5) : '');
    $ws->setCellValue("I$row", ts_valid_dt($x['todatetime']) ? substr($x['todatetime'], 11, 5) : '');
    $ws->setCellValue("J$row", implode(', ', $kinds));
    $ws->setCellValue("K$row", (string)$x['err']);
    $ws->setCellValue("L$row", (int)$x['late_min']);
    $ws->setCellValue("M$row", (int)$x['early_min']);
    $sumLate += (int)$x['late_min'];
    $sumEarly += (int)$x['early_min'];

    if ($hasErr) $errRows[] = $row;
    $row++;
}

$lastDataRow = $row - 1;
rpt_style_body($ws, $r0, $lastDataRow, $lc, $errRows);
foreach ($errRows as $er) {
    rpt_style_fill($ws, "A{$er}:{$lc}{$er}", 'FFD6D6');
    $ws->getStyle("J{$er}:K{$er}")->getFont()->setBold(true)->getColor()->setRGB('C00000');
}

// Dòng tổng kết
$ws->mergeCells("A$row:K$row");
$ws->setCellValue("A$row", 'TỔNG CỘNG (' . count($data) . ' dòng ngoại lệ — ' . count($errRows) . ' lỗi quẹt thẻ/ca)');
$ws->setCellValue("L$row", $sumLate);
$ws->setCellValue("M$row", $sumEarly);
rpt_style_total_row($ws, $row, $lc, 'FFE699', 10);
$ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$ws->getStyle("A{$r0}:B{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("E{$r0}:I{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("K{$r0}:K{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("L{$r0}:M{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("L{$r0}:M{$row}")->getNumberFormat()->setFormatCode('#,##0;;"-"');
foreach (array(5, 11, 25, 21, 12, 10, 10, 11, 11, 26, 15, 10, 10) as $i => $w) $ws->getColumnDimension(rpt_col($i))->setWidth($w);
$ws->freezePane('F' . $r0);
if ($lastDataRow >= $r0) $ws->setAutoFilter("A5:{$lc}5");
rpt_add_signatures($ws, $row + 2, $lcIdx);
rpt_setup_print($ws, 5, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

// ----- Sheet 2: Tổng hợp theo phòng ban -----
$w2 = $xl->createSheet();
$w2->setTitle('Tong hop');
$h2 = array('Phòng ban', "Thiếu\nquẹt vào", "Thiếu\nquẹt ra", "Sai ca", "Thiếu\ngiờ làm", "Lượt\nđi trễ", "Lượt\nvề sớm", "Tổng\nngoại lệ");
$l2Idx = count($h2) - 1;
$l2 = rpt_col($l2Idx);

rpt_style_banner(
    $w2,
    $l2,
    sprintf('TỔNG HỢP NGOẠI LỆ CHẤM CÔNG THÁNG %02d/%d', $month, $year),
    $scope . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    14
);
$w2->getRowDimension(4)->setRowHeight(32);
foreach ($h2 as $i => $h) $w2->setCellValue(rpt_col($i) . '4', $h);
rpt_style_group_header($w2, "A4:G4", '1F4E78');
rpt_style_group_header($w2, "H4:H4", 'C00000');

$r2Start = 5; $r2 = $r2Start;
$keys = array('MISSING_IN', 'MISSING_OUT', 'WRONG_SHIFT', 'SHORT_HOURS', 'LATE', 'EARLY');
foreach ($cnt as $dn => $c) {
    $w2->setCellValue("A$r2", $dn); $s = 0;
    foreach ($keys as $i => $k) {
        $v = isset($c[$k]) ? (int)$c[$k] : 0;
        $w2->setCellValue(rpt_col($i + 1) . $r2, $v);
        $s += $v;
    }
    $w2->setCellValue("H$r2", $s);
    $r2++;
}
$r2Last = $r2 - 1;
rpt_style_body($w2, $r2Start, $r2Last, $l2);
if ($r2Last >= $r2Start) {
    rpt_style_fill($w2, "H{$r2Start}:H{$r2Last}", 'FCE4D6');
    $w2->getStyle("H{$r2Start}:H{$r2Last}")->getFont()->setBold(true)->getColor()->setRGB('C00000');
}

$w2->setCellValue("A$r2", 'TỔNG CỘNG'); $s = 0;
foreach ($keys as $i => $k) {
    $v = (int)$tot[$k];
    $w2->setCellValue(rpt_col($i + 1) . $r2, $v);
    $s += $v;
}
$w2->setCellValue("H$r2", $s);
rpt_style_total_row($w2, $r2, $l2, 'FFE699', 10);

$w2->getStyle("B{$r2Start}:H{$r2}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$w2->getStyle("B{$r2Start}:H{$r2}")->getNumberFormat()->setFormatCode('#,##0;;"-"');
$w2->getColumnDimension('A')->setWidth(28);
foreach (range('B', 'H') as $c) $w2->getColumnDimension($c)->setWidth(13);
$w2->freezePane('B' . $r2Start);
rpt_add_signatures($w2, $r2 + 2, $l2Idx);
rpt_setup_print($w2, 4, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

$xl->setActiveSheetIndex(0);
rpt_output($xl, sprintf('Bao_cao_ngoai_le_%02d_%d.xlsx', $month, $year));
