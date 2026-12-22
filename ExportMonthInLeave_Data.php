<?php
/**
 * Báo cáo nghỉ phép & Quỹ phép — xuất .xlsx
 *  Sheet 'Chi tiet'     : từng ngày nghỉ (đã duyệt/chưa duyệt), subtotal giờ nghỉ theo nhân viên, tổng cộng.
 *  Sheet 'So du phep'   : theo tháng của 'from': phép năm đã nghỉ, phép phụ nữ, KL (tbl_monthly_timesheet_summary) + số dư phép năm & phép phụ nữ còn lại.
 * Tham số: from, to (Y-m-d), departmentid (tùy chọn). Logic cũ giữ ở ExportMonthInLeave_Data_legacy.php.
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

$fromDate = rpt_req('from', date('Y-m-01'));
$toDate = rpt_req('to', date('Y-m-t'));
$deptId = (int)rpt_req('departmentid', rpt_req('department_id'));
$f = DB_escape_string($fromDate); $t = DB_escape_string($toDate);
$cond = $deptId > 0 ? "AND us.departmentid=$deptId" : '';
$year = (int)substr($fromDate, 0, 4); $month = (int)substr($fromDate, 5, 2);

$xl = rpt_new_workbook('Báo cáo nghỉ phép');
$ws = $xl->getActiveSheet();
$ws->setTitle('Chi tiet');
$heads = array('STT', 'Mã NV', 'Họ và tên', 'Phòng ban', 'Ngày nghỉ', 'Giờ nghỉ', 'Số ngày', 'Loại nghỉ', 'Tình trạng', 'Ghi chú');
$lcIdx = count($heads) - 1;
$lc = rpt_col($lcIdx);

rpt_style_banner(
    $ws,
    $lc,
    'BÁO CÁO CHI TIẾT NGHỈ PHÉP (' . date('d/m/Y', strtotime($fromDate)) . ' - ' . date('d/m/Y', strtotime($toDate)) . ')',
    'Phòng ban: ' . rpt_dept_name($deptId) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    15
);
$ws->getRowDimension(4)->setRowHeight(28);
foreach ($heads as $i => $h) $ws->setCellValue(rpt_col($i) . '4', $h);
rpt_style_group_header($ws, "A4:{$lc}4", '1F4E78');

$res = DB_query("SELECT rl.userid, rl.leavedate, rl.leaveamount, rl.approved, rl.comment, us.realname, dp.departmentname, lt.leavetype
    FROM tbluserleaves rl JOIN tblusers us ON us.userid=rl.userid
    LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid
    LEFT JOIN tblleavetypes lt ON lt.leavetypeid=rl.leavetypeid
    WHERE rl.leavedate BETWEEN '$f' AND '$t' $cond ORDER BY dp.departmentname, rl.userid, rl.leavedate", $db);

$r0 = 5; $row = $r0; $stt = 1;
$cur = null; $sub = 0.0; $grand = 0.0;
$subRows = array(); $statusColors = array();

$flush = function () use (&$cur, &$sub, &$row, $ws, &$grand, &$subRows) {
    if ($cur === null) return;
    $ws->mergeCells("A$row:E$row");
    $ws->setCellValue("A$row", 'Cộng: ' . $cur);
    $ws->setCellValue("F$row", $sub);
    $ws->setCellValue("G$row", $sub / TS_FULL_DAY_HOURS);
    $subRows[] = $row;
    $grand += $sub; $sub = 0.0; $row++;
};

while ($x = DB_fetch_assoc($res)) {
    $key = $x['userid'] . ' - ' . $x['realname'];
    if ($cur !== $key) { $flush(); $cur = $key; }
    $ws->setCellValue("A$row", $stt++);
    $ws->getCell("B$row")->setValueExplicit($x['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
    $ws->setCellValue("C$row", $x['realname']);
    $ws->setCellValue("D$row", $x['departmentname']);
    $ws->setCellValue("E$row", date('d/m/Y', strtotime($x['leavedate'])));
    $ws->setCellValue("F$row", (float)$x['leaveamount']);
    $ws->setCellValue("G$row", (float)$x['leaveamount'] / TS_FULL_DAY_HOURS);
    $ws->setCellValue("H$row", $x['leavetype']);
    $isApp = ((int)$x['approved'] === 1);
    $ws->setCellValue("I$row", $isApp ? 'Đã duyệt' : 'Chưa duyệt');
    $statusColors[] = array("I$row", $isApp ? '274E13' : 'C55A11');
    $ws->setCellValue("J$row", $x['comment']);
    $sub += (float)$x['leaveamount'];
    $row++;
}
$flush();

$lastDataRow = $row - 1;
rpt_style_body($ws, $r0, $lastDataRow, $lc, $subRows);
foreach ($statusColors as $sc) {
    $ws->getStyle($sc[0])->getFont()->setBold(true)->getColor()->setRGB($sc[1]);
}
foreach ($subRows as $sr) {
    rpt_style_subtotal_row($ws, $sr, $lc);
    $ws->getStyle("A$sr")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
}

$ws->mergeCells("A$row:E$row");
$ws->setCellValue("A$row", 'TỔNG CỘNG (' . ($stt - 1) . ' lượt nghỉ)');
$ws->setCellValue("F$row", $grand);
$ws->setCellValue("G$row", $grand / TS_FULL_DAY_HOURS);
rpt_style_total_row($ws, $row, $lc, 'FFE699', 10);
$ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$ws->getStyle("A{$r0}:B{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("E{$r0}:E{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("F{$r0}:G{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("F{$r0}:G{$row}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
$ws->getStyle("I{$r0}:I{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
foreach (array(5, 11, 26, 22, 12, 10, 10, 26, 13, 22) as $i => $w) $ws->getColumnDimension(rpt_col($i))->setWidth($w);
$ws->freezePane('F' . $r0);
rpt_add_signatures($ws, $row + 2, $lcIdx);
rpt_setup_print($ws, 4, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

// ----- Sheet 2: Số dư phép -----
rpt_ensure_summary($year, $month, $deptId);
$rows = rpt_summary_rows($year, $month, $deptId);
$bal = array();
$r = DB_query("SELECT userid, start_annual, end_annual FROM tbl_annual_by_month WHERE year=$year AND month=$month", $db);
while ($x = DB_fetch_assoc($r)) $bal[$x['userid']] = $x;
$wom = array();
$r = @DB_query("SELECT userid, annual_remain, woman_leave_remain FROM timesheets WHERE ofyear=$year AND ofmonth=$month", $db);
if ($r) while ($x = DB_fetch_assoc($r)) $wom[$x['userid']] = $x;

$w2 = $xl->createSheet();
$w2->setTitle('So du phep');
$h2 = array(
    'STT', 'Mã NV', 'Họ và tên', 'Phòng ban',
    "Đầu tháng\n(ngày)", "Đã nghỉ\n(ngày)", "Còn lại\ncuối tháng",
    "Đã nghỉ\n(ngày)", "Còn lại\n(ngày)",
    "Nghỉ KL\n(ngày)"
);
$l2Idx = count($h2) - 1;
$l2 = rpt_col($l2Idx);

rpt_style_banner(
    $w2,
    $l2,
    sprintf('BẢNG THEO DÕI QUỸ PHÉP THÁNG %02d/%d', $month, $year),
    'Phòng ban: ' . rpt_dept_name($deptId) . '   |   Số nhân viên: ' . count($rows) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    15
);

// 2 tầng header phân nhóm Quỹ phép
$w2->getRowDimension(4)->setRowHeight(22);
$w2->getRowDimension(5)->setRowHeight(34);
$w2->mergeCells('A4:D4'); $w2->setCellValue('A4', 'THÔNG TIN NHÂN VIÊN');
$w2->mergeCells('E4:G4'); $w2->setCellValue('E4', 'QUỸ PHÉP NĂM');
$w2->mergeCells('H4:I4'); $w2->setCellValue('H4', 'PHÉP PHỤ NỮ');
$w2->setCellValue('J4', 'KHÔNG LƯƠNG');
rpt_style_group_header($w2, 'A4:D4', '1F4E78');
rpt_style_group_header($w2, 'E4:G4', '385723');
rpt_style_group_header($w2, 'H4:I4', '7030A0');
rpt_style_group_header($w2, 'J4:J4', '833C0C');

foreach ($h2 as $i => $h) $w2->setCellValue(rpt_col($i) . '5', $h);
rpt_style_header($w2, 'A5:D5', 'D9E1F2', '1F4E78');
rpt_style_header($w2, 'E5:G5', 'E2EFDA', '274E13');
rpt_style_header($w2, 'G5', 'C6E0B4', '1B3A0D');
rpt_style_header($w2, 'H5:I5', 'EFE4F5', '5B2383');
rpt_style_header($w2, 'J5:J5', 'FCE4D6', '833C0C');

$r2Start = 6; $r2 = $r2Start; $s2 = 1; $tt = array_fill(0, 6, 0.0);
foreach ($rows as $it) {
    $uid = $it['userid'];
    $startA = isset($bal[$uid]) ? (float)$bal[$uid]['start_annual'] : null;
    $endA = isset($bal[$uid]) ? (float)$bal[$uid]['end_annual'] : (isset($wom[$uid]) ? (float)$wom[$uid]['annual_remain'] : null);
    $wRem = isset($wom[$uid]) ? (float)$wom[$uid]['woman_leave_remain'] : null;

    $w2->setCellValue("A$r2", $s2++);
    $w2->getCell("B$r2")->setValueExplicit($uid, PHPExcel_Cell_DataType::TYPE_STRING);
    $w2->setCellValue("C$r2", $it['realname']);
    $w2->setCellValue("D$r2", $it['departmentname']);
    if ($startA !== null) { $w2->setCellValue("E$r2", $startA); $tt[0] += $startA; }
    $w2->setCellValue("F$r2", (float)$it['paid_leave_days']); $tt[1] += (float)$it['paid_leave_days'];
    if ($endA !== null) { $w2->setCellValue("G$r2", $endA); $tt[2] += $endA; }
    $pn = (float)$it['women_leave_hours'] / TS_FULL_DAY_HOURS;
    $w2->setCellValue("H$r2", $pn); $tt[3] += $pn;
    if ($wRem !== null) { $w2->setCellValue("I$r2", $wRem); $tt[4] += $wRem; }
    $w2->setCellValue("J$r2", (float)$it['unpaid_leave_days']); $tt[5] += (float)$it['unpaid_leave_days'];
    $r2++;
}
$r2Last = $r2 - 1;
rpt_style_body($w2, $r2Start, $r2Last, $l2);
if ($r2Last >= $r2Start) {
    rpt_style_fill($w2, "G{$r2Start}:G{$r2Last}", 'EBF5E6');
    $w2->getStyle("G{$r2Start}:G{$r2Last}")->getFont()->setBold(true)->getColor()->setRGB('1B3A0D');
}

$w2->mergeCells("A$r2:D$r2");
$w2->setCellValue("A$r2", 'TỔNG CỘNG (' . count($rows) . ' nhân viên)');
foreach ($tt as $i => $v) $w2->setCellValue(rpt_col(4 + $i) . $r2, $v);
rpt_style_total_row($w2, $r2, $l2, 'FFE699', 10);
$w2->getStyle("A$r2")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$w2->getStyle("A{$r2Start}:B{$r2Last}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$w2->getStyle("E{$r2Start}:J{$r2}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$w2->getStyle("E{$r2Start}:J{$r2}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
foreach (array(5, 11, 26, 22, 13, 13, 14, 13, 13, 13) as $i => $w) $w2->getColumnDimension(rpt_col($i))->setWidth($w);
$w2->freezePane('E' . $r2Start);
if ($r2Last >= $r2Start) $w2->setAutoFilter("A5:{$l2}5");
rpt_add_signatures($w2, $r2 + 2, $l2Idx);
rpt_setup_print($w2, 5, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

$xl->setActiveSheetIndex(0);
rpt_output($xl, 'Bao_cao_nghi_phep_' . str_replace('-', '', $fromDate) . '_' . str_replace('-', '', $toDate) . '.xlsx');
