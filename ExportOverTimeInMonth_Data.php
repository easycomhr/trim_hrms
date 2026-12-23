<?php
/**
 * Báo cáo tổng hợp giờ tăng ca (OT) — chuẩn HR, xuất .xlsx
 *  Sheet 'OT Tong hop': từ tbl_monthly_timesheet_summary — OT150/200/300, phụ cấp đêm, OT đêm, tổng quy đổi; subtotal theo phòng ban + tổng cộng.
 *  Sheet 'OT Chi tiet' : chi tiết theo ngày (tblovertimelist) trong khoảng from..to.
 * Tham số: from, to (Y-m-d; kỳ tổng hợp = tháng của 'from') hoặc month/year; department_id (hoặc departmentid).
 * Logic cũ giữ ở ExportOverTimeInMonth_Data_legacy.php.
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

list($year, $month) = rpt_period();
$deptId = (int)rpt_req('department_id', rpt_req('departmentid'));
$fromDate = rpt_req('from', sprintf('%04d-%02d-01', $year, $month));
$toDate = rpt_req('to', date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $month))));

rpt_ensure_summary($year, $month, $deptId);
$rows = rpt_summary_rows($year, $month, $deptId);

$xl = rpt_new_workbook('Báo cáo giờ tăng ca');
$ws = $xl->getActiveSheet();
$ws->setTitle('OT Tong hop');

$heads = array(
    'STT', 'Mã NV', 'Họ và tên', 'Phòng ban',
    "OT thường\n150% (giờ)", "OT cuối tuần\n200% (giờ)", "OT lễ\n300% (giờ)",
    "Phụ cấp đêm\n30% (ngày)", "OT đêm\n(giờ)",
    "Tổng giờ\nOT thực", "Tổng giờ\nOT quy đổi"
);
$n = count($heads);
$lastColIdx = $n - 1;
$lastCol = rpt_col($lastColIdx);

rpt_style_banner(
    $ws,
    $lastCol,
    sprintf('BÁO CÁO TỔNG HỢP GIỜ TĂNG CA THÁNG %02d/%d', $month, $year),
    'Phòng ban: ' . rpt_dept_name($deptId) . '   |   Quy đổi = 1.5×OT150 + 2×OT200 + 3×OT300 + ' . RPT_NIGHT_OT_FACTOR . '×OT đêm   |   Ngày xuất: ' . date('d/m/Y H:i'),
    15
);

// 2 tầng header
$ws->getRowDimension(4)->setRowHeight(22);
$ws->getRowDimension(5)->setRowHeight(34);
$ws->mergeCells('A4:D4'); $ws->setCellValue('A4', 'THÔNG TIN NHÂN VIÊN');
$ws->mergeCells('E4:I4'); $ws->setCellValue('E4', 'GIỜ TĂNG CA & CA ĐÊM THEO HỆ SỐ');
$ws->mergeCells('J4:K4'); $ws->setCellValue('J4', 'TỔNG HỢP OT');
rpt_style_group_header($ws, 'A4:D4', '1F4E78');
rpt_style_group_header($ws, 'E4:I4', '833C0C');
rpt_style_group_header($ws, 'J4:K4', '385723');

foreach ($heads as $i => $t) $ws->setCellValue(rpt_col($i) . '5', $t);
rpt_style_header($ws, 'A5:D5', 'D9E1F2', '1F4E78');
rpt_style_header($ws, 'E5:I5', 'FCE4D6', '833C0C');
rpt_style_header($ws, 'J5:K5', 'E2EFDA', '274E13');
rpt_style_header($ws, 'K5', 'C6E0B4', '1B3A0D');

function ot_calc($it) {
    $real = $it['ot_150_total'] + $it['ot_200_total'] + $it['ot_300_total'] + $it['night_ot_total'];
    $conv = 1.5 * $it['ot_150_total'] + 2 * $it['ot_200_total'] + 3 * $it['ot_300_total'] + RPT_NIGHT_OT_FACTOR * $it['night_ot_total'];
    return array($real, $conv);
}
function ot_write_line($ws, $row, $vals) {
    foreach ($vals as $i => $v) $ws->setCellValue(rpt_col(4 + $i) . $row, $v);
}

$r0 = 6; $row = $r0; $stt = 1;
$grand = array_fill(0, 7, 0.0);
$deptSum = null; $curDept = null;
$subRows = array();

$flush = function () use (&$deptSum, &$curDept, &$row, $ws, &$grand, $lastCol, &$subRows) {
    if ($deptSum === null) return;
    $ws->mergeCells("A$row:D$row");
    $ws->setCellValue("A$row", 'Cộng phòng ban: ' . $curDept);
    ot_write_line($ws, $row, $deptSum);
    $subRows[] = $row;
    foreach ($deptSum as $i => $v) $grand[$i] += $v;
    $row++;
    $deptSum = null;
};

foreach ($rows as $it) {
    $dn = $it['departmentname'] === null ? '(Chưa có phòng ban)' : $it['departmentname'];
    if ($curDept !== $dn) { $flush(); $curDept = $dn; $deptSum = array_fill(0, 7, 0.0); }
    list($real, $conv) = ot_calc($it);
    $vals = array((float)$it['ot_150_total'], (float)$it['ot_200_total'], (float)$it['ot_300_total'], (float)$it['night_shift_total'], (float)$it['night_ot_total'], $real, $conv);
    $ws->setCellValue("A$row", $stt++);
    $ws->getCell("B$row")->setValueExplicit($it['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
    $ws->setCellValue("C$row", $it['realname']);
    $ws->setCellValue("D$row", $dn);
    ot_write_line($ws, $row, $vals);
    foreach ($vals as $i => $v) $deptSum[$i] += $v;
    $row++;
}
$flush();

$lastDataRow = $row - 1;
rpt_style_body($ws, $r0, $lastDataRow, $lastCol, $subRows);
if ($lastDataRow >= $r0) {
    rpt_style_fill($ws, "K{$r0}:K{$lastDataRow}", 'EBF5E6');
    $ws->getStyle("K{$r0}:K{$lastDataRow}")->getFont()->setBold(true)->getColor()->setRGB('1B3A0D');
}
foreach ($subRows as $sr) {
    rpt_style_subtotal_row($ws, $sr, $lastCol);
    $ws->getStyle("A$sr")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
}

$ws->mergeCells("A$row:D$row");
$ws->setCellValue("A$row", 'TỔNG CỘNG (' . count($rows) . ' nhân viên)');
ot_write_line($ws, $row, $grand);
rpt_style_total_row($ws, $row, $lastCol, 'FFE699', 10.5);
$ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$ws->getStyle("A{$r0}:B{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("C{$r0}:D{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
$ws->getStyle("E{$r0}:{$lastCol}{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("E{$r0}:{$lastCol}{$row}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
foreach (array(5, 11, 26, 22, 13, 13, 12, 13, 12, 13, 14) as $i => $w) $ws->getColumnDimension(rpt_col($i))->setWidth($w);
$ws->freezePane('E' . $r0);
if ($lastDataRow >= $r0) $ws->setAutoFilter("A5:{$lastCol}5");
rpt_add_signatures($ws, $row + 2, $lastColIdx);
rpt_setup_print($ws, 5, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

// ----- Sheet 2: Chi tiết theo ngày -----
$ws2 = $xl->createSheet();
$ws2->setTitle('OT Chi tiet');
$h2 = array('STT', 'Mã NV', 'Họ và tên', 'Phòng ban', 'Ngày OT', 'Giờ vào', 'Giờ ra', 'Giờ OT', 'Ghi chú', 'Tình trạng');
$l2Idx = count($h2) - 1;
$l2 = rpt_col($l2Idx);

rpt_style_banner(
    $ws2,
    $l2,
    'CHI TIẾT TĂNG CA TỪ ' . date('d/m/Y', strtotime($fromDate)) . ' ĐẾN ' . date('d/m/Y', strtotime($toDate)),
    'Phòng ban: ' . rpt_dept_name($deptId) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    14
);
$ws2->getRowDimension(4)->setRowHeight(28);
foreach ($h2 as $i => $t) $ws2->setCellValue(rpt_col($i) . '4', $t);
rpt_style_group_header($ws2, "A4:{$l2}4", '1F4E78');

$cond = $deptId > 0 ? "AND us.departmentid=$deptId" : '';
$f = DB_escape_string($fromDate); $t = DB_escape_string($toDate);
$res = DB_query("SELECT ot.userid, ot.otdate, ot.totalovertime, ot.comment, ot.approved, us.realname, dp.departmentname,
        TIME(uh.fromdatetime) fin, TIME(uh.todatetime) fout
    FROM tblovertimelist ot JOIN tblusers us ON us.userid=ot.userid
    LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid
    LEFT JOIN tbluserworkhours uh ON uh.userid=ot.userid AND uh.dateworked=ot.otdate
    WHERE ot.totalovertime<>0 AND ot.otdate BETWEEN '$f' AND '$t' $cond
    ORDER BY dp.departmentname, ot.userid, ot.otdate", $db);

$r2Start = 5; $r2 = $r2Start; $s2 = 1; $tot = 0.0;
$approvedRows = array();
while ($x = DB_fetch_assoc($res)) {
    $hrs = round((float)$x['totalovertime'] / 60, 2);
    $ws2->setCellValue("A$r2", $s2++);
    $ws2->getCell("B$r2")->setValueExplicit($x['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
    $ws2->setCellValue("C$r2", $x['realname']);
    $ws2->setCellValue("D$r2", $x['departmentname']);
    $ws2->setCellValue("E$r2", date('d/m/Y', strtotime($x['otdate'])));
    $ws2->setCellValue("F$r2", $x['fin']);
    $ws2->setCellValue("G$r2", $x['fout']);
    $ws2->setCellValue("H$r2", $hrs);
    $ws2->setCellValue("I$r2", $x['comment']);
    if ((int)$x['approved'] === 1) {
        $ws2->setCellValue("J$r2", 'Đã duyệt');
        $approvedRows[] = $r2;
    } else {
        $ws2->setCellValue("J$r2", 'Chưa duyệt');
    }
    $tot += $hrs;
    $r2++;
}
$r2Last = $r2 - 1;
rpt_style_body($ws2, $r2Start, $r2Last, $l2);
foreach ($approvedRows as $ar) {
    $ws2->getStyle("J$ar")->getFont()->setBold(true)->getColor()->setRGB('274E13');
}

$ws2->mergeCells("A$r2:G$r2");
$ws2->setCellValue("A$r2", 'TỔNG CỘNG (' . ($s2 - 1) . ' lượt OT)');
$ws2->setCellValue("H$r2", $tot);
rpt_style_total_row($ws2, $r2, $l2, 'FFE699', 10);
$ws2->getStyle("A$r2")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$ws2->getStyle("A{$r2Start}:B{$r2Last}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws2->getStyle("E{$r2Start}:G{$r2Last}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws2->getStyle("H{$r2Start}:H{$r2}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws2->getStyle("H{$r2Start}:H{$r2}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
$ws2->getStyle("J{$r2Start}:J{$r2Last}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
foreach (array(5, 11, 26, 22, 12, 10, 10, 11, 24, 13) as $i => $w) $ws2->getColumnDimension(rpt_col($i))->setWidth($w);
$ws2->freezePane('E' . $r2Start);
if ($r2Last >= $r2Start) $ws2->setAutoFilter("A4:{$l2}4");
rpt_setup_print($ws2, 4, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

$xl->setActiveSheetIndex(0);
rpt_output($xl, sprintf('Bao_cao_tang_ca_%02d_%d.xlsx', $month, $year));
