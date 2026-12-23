<?php
/**
 * Báo cáo đi trễ / về sớm — xuất .xlsx
 *  Sheet 'Chi tiet'     : từng ngày/nhân viên (giờ ca, giờ thực tế, phút trễ, phút sớm), subtotal theo nhân viên + tổng cộng.
 *  Sheet 'Tong hop NV'  : tổng số lần trễ, phút trễ, phút về sớm theo nhân viên (cùng quy tắc với tổng hợp tháng).
 * Tham số: from, to (Y-m-d), departmentid (tùy chọn). Logic cũ giữ ở ExportLateEarlyReport_Data_legacy.php.
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

$fromDate = rpt_req('from', date('Y-m-01'));
$toDate = rpt_req('to', date('Y-m-t'));
$deptId = (int)rpt_req('departmentid', rpt_req('department_id'));
$f = DB_escape_string($fromDate); $t = DB_escape_string($toDate);
$cond = $deptId > 0 ? "AND us.departmentid=$deptId" : '';

ComputeDailyAttendanceSymbols($f, $t);

$sql = "SELECT uwh.userid, us.realname, dp.departmentname, uwh.dateworked, ws.workstart, ws.workend, uwh.fromdatetime, uwh.todatetime,
          CASE WHEN uwh.fromdatetime > CONCAT(uwh.dateworked,' ',ws.workstart) THEN TIMESTAMPDIFF(MINUTE, CONCAT(uwh.dateworked,' ',ws.workstart), uwh.fromdatetime) ELSE 0 END late_min,
          CASE WHEN uwh.todatetime < CONCAT(uwh.dateworked,' ',ws.workend) THEN TIMESTAMPDIFF(MINUTE, uwh.todatetime, CONCAT(uwh.dateworked,' ',ws.workend)) ELSE 0 END early_min
        FROM tbluserworkhours uwh
        JOIN tblusers us ON us.userid=uwh.userid
        LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid
        JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
        WHERE uwh.dateworked BETWEEN '$f' AND '$t' AND ws.dayoff=0 AND uwh.attendance_symbol IN ('X','X/2')
          AND uwh.fromdatetime > '1970-01-01' AND uwh.todatetime > uwh.fromdatetime $cond
        HAVING late_min>0 OR early_min>0
        ORDER BY dp.departmentname, uwh.userid, uwh.dateworked";
$res = DB_query($sql, $db);
$data = array();
while ($x = DB_fetch_assoc($res)) $data[] = $x;

$xl = rpt_new_workbook('Báo cáo đi trễ về sớm');
$ws = $xl->getActiveSheet();
$ws->setTitle('Chi tiet');
$heads = array(
    'STT', 'Mã NV', 'Họ và tên', 'Phòng ban', 'Ngày',
    "Giờ vào\nca", "Giờ vào\nthực tế", "Trễ\n(phút)",
    "Giờ ra\nca", "Giờ ra\nthực tế", "Sớm\n(phút)",
    'Ghi chú'
);
$lcIdx = count($heads) - 1;
$lc = rpt_col($lcIdx);

rpt_style_banner(
    $ws,
    $lc,
    'BÁO CÁO ĐI TRỄ / VỀ SỚM (' . date('d/m/Y', strtotime($fromDate)) . ' - ' . date('d/m/Y', strtotime($toDate)) . ')',
    'Phòng ban: ' . rpt_dept_name($deptId) . '   |   Tổng số lượt: ' . count($data) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    15
);

// 2 tầng header
$ws->getRowDimension(4)->setRowHeight(22);
$ws->getRowDimension(5)->setRowHeight(32);
$ws->mergeCells('A4:E4'); $ws->setCellValue('A4', 'THÔNG TIN NHÂN VIÊN & NGÀY');
$ws->mergeCells('F4:H4'); $ws->setCellValue('F4', 'ĐI TRỄ');
$ws->mergeCells('I4:K4'); $ws->setCellValue('I4', 'VỀ SỚM');
$ws->setCellValue('L4', 'KHÁC');
rpt_style_group_header($ws, 'A4:E4', '1F4E78');
rpt_style_group_header($ws, 'F4:H4', '833C0C');
rpt_style_group_header($ws, 'I4:K4', '7F6000');
rpt_style_group_header($ws, 'L4:L4', '3B3838');

foreach ($heads as $i => $h) $ws->setCellValue(rpt_col($i) . '5', $h);
rpt_style_header($ws, 'A5:E5', 'D9E1F2', '1F4E78');
rpt_style_header($ws, 'F5:H5', 'FCE4D6', '833C0C');
rpt_style_header($ws, 'I5:K5', 'FFF2CC', '7F6000');
rpt_style_header($ws, 'L5:L5', 'EDEDED', '3B3838');

$r0 = 6; $row = $r0; $stt = 1;
$cur = null; $sl = 0; $se = 0; $gl = 0; $ge = 0;
$emp = array(); $subRows = array(); $redCells = array();

$flush = function () use (&$cur, &$sl, &$se, &$row, $ws, &$gl, &$ge, &$subRows) {
    if ($cur === null) return;
    $ws->mergeCells("A$row:G$row");
    $ws->setCellValue("A$row", 'Cộng: ' . $cur);
    $ws->setCellValue("H$row", $sl);
    $ws->setCellValue("K$row", $se);
    $subRows[] = $row;
    $gl += $sl; $ge += $se; $sl = 0; $se = 0; $row++;
};

foreach ($data as $x) {
    $key = $x['userid'] . ' - ' . $x['realname'];
    if ($cur !== $key) { $flush(); $cur = $key; }
    $lm = (int)$x['late_min']; $em = (int)$x['early_min'];
    $ws->setCellValue("A$row", $stt++);
    $ws->getCell("B$row")->setValueExplicit($x['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
    $ws->setCellValue("C$row", $x['realname']);
    $ws->setCellValue("D$row", $x['departmentname']);
    $ws->setCellValue("E$row", date('d/m/Y', strtotime($x['dateworked'])));
    $ws->setCellValue("F$row", substr($x['workstart'], 0, 5));
    $ws->setCellValue("G$row", substr($x['fromdatetime'], 11, 5));
    $ws->setCellValue("H$row", $lm);
    $ws->setCellValue("I$row", substr($x['workend'], 0, 5));
    $ws->setCellValue("J$row", substr($x['todatetime'], 11, 5));
    $ws->setCellValue("K$row", $em);
    if ($lm > 0) $redCells[] = "H$row";
    if ($em > 0) $redCells[] = "K$row";

    $sl += $lm; $se += $em;
    if (!isset($emp[$x['userid']])) $emp[$x['userid']] = array($x['realname'], $x['departmentname'], 0, 0, 0);
    if ($lm > 0) { $emp[$x['userid']][2]++; $emp[$x['userid']][3] += $lm; }
    $emp[$x['userid']][4] += $em;
    $row++;
}
$flush();

$lastDataRow = $row - 1;
rpt_style_body($ws, $r0, $lastDataRow, $lc, $subRows);
foreach ($redCells as $rc) {
    $ws->getStyle($rc)->getFont()->setBold(true)->getColor()->setRGB('C00000');
}
foreach ($subRows as $sr) {
    rpt_style_subtotal_row($ws, $sr, $lc);
    $ws->getStyle("A$sr")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
}

$ws->mergeCells("A$row:G$row");
$ws->setCellValue("A$row", 'TỔNG CỘNG (' . count($emp) . ' nhân viên / ' . count($data) . ' lượt)');
$ws->setCellValue("H$row", $gl);
$ws->setCellValue("K$row", $ge);
rpt_style_total_row($ws, $row, $lc, 'FFE699', 10);
$ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$ws->getStyle("A{$r0}:B{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("E{$r0}:G{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("I{$r0}:J{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("H{$r0}:H{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("K{$r0}:K{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("H{$r0}:H{$row}")->getNumberFormat()->setFormatCode('#,##0;;"-"');
$ws->getStyle("K{$r0}:K{$row}")->getNumberFormat()->setFormatCode('#,##0;;"-"');
foreach (array(5, 11, 25, 21, 12, 10, 11, 10, 10, 11, 10, 16) as $i => $w) $ws->getColumnDimension(rpt_col($i))->setWidth($w);
$ws->freezePane('F' . $r0);
rpt_add_signatures($ws, $row + 2, $lcIdx);
rpt_setup_print($ws, 5, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

// ----- Sheet 2: Tổng hợp theo nhân viên -----
$w2 = $xl->createSheet();
$w2->setTitle('Tong hop NV');
$h2 = array('STT', 'Mã NV', 'Họ và tên', 'Phòng ban', 'Số lần trễ', 'Tổng phút trễ', 'Tổng phút về sớm');
$l2Idx = count($h2) - 1;
$l2 = rpt_col($l2Idx);

rpt_style_banner(
    $w2,
    $l2,
    'TỔNG HỢP ĐI TRỄ / VỀ SỚM THEO NHÂN VIÊN',
    'Kỳ: ' . date('d/m/Y', strtotime($fromDate)) . ' - ' . date('d/m/Y', strtotime($toDate)) . '   |   Phòng ban: ' . rpt_dept_name($deptId),
    14
);
$w2->getRowDimension(4)->setRowHeight(28);
foreach ($h2 as $i => $h) $w2->setCellValue(rpt_col($i) . '4', $h);
rpt_style_group_header($w2, "A4:{$l2}4", '1F4E78');

$r2Start = 5; $r2 = $r2Start; $s2 = 1; $tt = array(0, 0, 0);
foreach ($emp as $uid => $e) {
    $w2->setCellValue("A$r2", $s2++);
    $w2->getCell("B$r2")->setValueExplicit($uid, PHPExcel_Cell_DataType::TYPE_STRING);
    $w2->setCellValue("C$r2", $e[0]);
    $w2->setCellValue("D$r2", $e[1]);
    $w2->setCellValue("E$r2", $e[2]);
    $w2->setCellValue("F$r2", $e[3]);
    $w2->setCellValue("G$r2", $e[4]);
    $tt[0] += $e[2]; $tt[1] += $e[3]; $tt[2] += $e[4];
    $r2++;
}
$r2Last = $r2 - 1;
rpt_style_body($w2, $r2Start, $r2Last, $l2);

$w2->mergeCells("A$r2:D$r2");
$w2->setCellValue("A$r2", 'TỔNG CỘNG (' . count($emp) . ' nhân viên)');
$w2->setCellValue("E$r2", $tt[0]);
$w2->setCellValue("F$r2", $tt[1]);
$w2->setCellValue("G$r2", $tt[2]);
rpt_style_total_row($w2, $r2, $l2, 'FFE699', 10);
$w2->getStyle("A$r2")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$w2->getStyle("A{$r2Start}:B{$r2Last}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$w2->getStyle("E{$r2Start}:G{$r2}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$w2->getStyle("E{$r2Start}:G{$r2}")->getNumberFormat()->setFormatCode('#,##0;;"-"');
foreach (array(5, 11, 26, 22, 13, 15, 17) as $i => $w) $w2->getColumnDimension(rpt_col($i))->setWidth($w);
$w2->freezePane('E' . $r2Start);
if ($r2Last >= $r2Start) $w2->setAutoFilter("A4:{$l2}4");
rpt_add_signatures($w2, $r2 + 2, $l2Idx);
rpt_setup_print($w2, 4, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

$xl->setActiveSheetIndex(0);
rpt_output($xl, 'Bao_cao_di_tre_ve_som_' . str_replace('-', '', $fromDate) . '_' . str_replace('-', '', $toDate) . '.xlsx');
