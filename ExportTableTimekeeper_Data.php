<?php
/**
 * Báo cáo Bảng tổng hợp công tháng (Master Timesheet) — chuẩn HR 3 khối (spec 3.3), xuất .xlsx
 *  Khối 1: Định danh | Khối 2: Lưới ngày 1..N (1 ký hiệu/ô) | Khối 3: Tổng hợp tính lương
 * Tham số: month, year, departmentid (tùy chọn), employeeid (tùy chọn).
 * Logic cũ giữ ở ExportTableTimekeeper_Data_legacy.php.
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

list($year, $month) = rpt_period();
$deptId = (int)rpt_req('departmentid');
$userId = rpt_req('employeeid');
$days = (int)date('t', strtotime(sprintf('%04d-%02d-01', $year, $month)));
$first = sprintf('%04d-%02d-01', $year, $month);
$last = sprintf('%04d-%02d-%02d', $year, $month, $days);

rpt_ensure_summary($year, $month, $deptId, $userId);
$rows = rpt_summary_rows($year, $month, $deptId, $userId);

// Lưới ký hiệu ngày
$grid = array();
$r = DB_query("SELECT userid, DAY(dateworked) d, attendance_symbol sym, error_flag err FROM tbluserworkhours WHERE dateworked BETWEEN '$first' AND '$last'", $db);
while ($x = DB_fetch_assoc($r)) $grid[$x['userid']][(int)$x['d']] = $x;
$holidays = array();
$r = DB_query("SELECT DAY(holidaydate) d FROM tblholidays WHERE holidaydate BETWEEN '$first' AND '$last'", $db);
while ($x = DB_fetch_assoc($r)) $holidays[(int)$x['d']] = true;

$xl = rpt_new_workbook('Bảng tổng hợp công');
$ws = $xl->getActiveSheet();
$ws->setTitle('BCC');

$idCols = 5;            // A..E
$gridStart = $idCols;   // cột F
$totStart = $gridStart + $days;
$totHeaders = array("Công\nchuẩn", "Công\nthực tế", "Phép năm\n(P)", "Phép PN\n(PN)", "Nghỉ lễ\n(L)", "Nghỉ KL\n(KL)", "Tổng công\ntính lương");
$lastColIdx = $totStart + count($totHeaders) - 1;
$lastCol = rpt_col($lastColIdx);
$payCol = rpt_col($totStart + 6);

$scope = $userId !== '' ? ('Mã NV: ' . $userId) : ('Phòng ban: ' . rpt_dept_name($deptId));
rpt_style_banner(
    $ws,
    $lastCol,
    sprintf('BẢNG TỔNG HỢP CÔNG THÁNG %02d/%d', $month, $year),
    $scope . '   |   Số nhân viên: ' . count($rows) . '   |   Ngày xuất: ' . date('d/m/Y H:i'),
    16
);

// 2 tầng Header phân màu 3 khối
$hg = 4; $hr = 5; $r0 = 6;
$ws->getRowDimension($hg)->setRowHeight(22);
$ws->getRowDimension($hr)->setRowHeight(36);

$idEndCol = rpt_col($idCols - 1);
$gridStartCol = rpt_col($gridStart);
$gridEndCol = rpt_col($totStart - 1);
$totStartCol = rpt_col($totStart);

$ws->mergeCells("A{$hg}:{$idEndCol}{$hg}");         $ws->setCellValue("A{$hg}", 'THÔNG TIN NHÂN VIÊN');
$ws->mergeCells("{$gridStartCol}{$hg}:{$gridEndCol}{$hg}"); $ws->setCellValue("{$gridStartCol}{$hg}", 'CHẤM CÔNG CHI TIẾT THEO NGÀY');
$ws->mergeCells("{$totStartCol}{$hg}:{$lastCol}{$hg}");     $ws->setCellValue("{$totStartCol}{$hg}", 'TỔNG HỢP TÍNH LƯƠNG');

rpt_style_group_header($ws, "A{$hg}:{$idEndCol}{$hg}", '1F4E78');
rpt_style_group_header($ws, "{$gridStartCol}{$hg}:{$gridEndCol}{$hg}", '2F5597');
rpt_style_group_header($ws, "{$totStartCol}{$hg}:{$lastCol}{$hg}", '385723');

$ids = array('STT', 'Mã NV', 'Họ và tên', 'Phòng ban / Tổ', 'Chức vụ');
foreach ($ids as $i => $t) $ws->setCellValue(rpt_col($i) . $hr, $t);

$wkdays = array('CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7');
for ($d = 1; $d <= $days; $d++) {
    $dow = (int)date('w', strtotime(sprintf('%04d-%02d-%02d', $year, $month, $d)));
    $ws->setCellValue(rpt_col($gridStart + $d - 1) . $hr, $d . "\n" . $wkdays[$dow]);
}
foreach ($totHeaders as $i => $t) $ws->setCellValue(rpt_col($totStart + $i) . $hr, $t);

rpt_style_header($ws, "A{$hr}:{$idEndCol}{$hr}", 'D9E1F2', '1F4E78');
rpt_style_header($ws, "{$gridStartCol}{$hr}:{$gridEndCol}{$hr}", 'E9EDF4', '1F4E78');
rpt_style_header($ws, "{$totStartCol}{$hr}:{$lastCol}{$hr}", 'E2EFDA', '274E13');
rpt_style_header($ws, "{$payCol}{$hr}", 'C6E0B4', '1B3A0D');

for ($d = 1; $d <= $days; $d++) {
    $dow = (int)date('w', strtotime(sprintf('%04d-%02d-%02d', $year, $month, $d)));
    $c = rpt_col($gridStart + $d - 1);
    if (isset($holidays[$d])) {
        rpt_style_fill($ws, "{$c}{$hr}", 'FFF2CC');
        $ws->getStyle("{$c}{$hr}")->getFont()->getColor()->setRGB('7F6000');
    } elseif ($dow == 0 || $dow == 6) {
        rpt_style_fill($ws, "{$c}{$hr}", 'FCE4D6');
        $ws->getStyle("{$c}{$hr}")->getFont()->getColor()->setRGB('C55A11');
    }
}

$row = $r0; $stt = 1;
$sum = array_fill(0, 7, 0.0);
$dayTot = array_fill(1, $days, 0.0);
$specialCells = array();

foreach ($rows as $it) {
    $uid = $it['userid'];
    $ws->setCellValue("A$row", $stt++);
    $ws->getCell("B$row")->setValueExplicit($uid, PHPExcel_Cell_DataType::TYPE_STRING);
    $ws->setCellValue("C$row", $it['realname']);
    $ws->setCellValue("D$row", $it['departmentname']);
    $ws->setCellValue("E$row", $it['position']);

    $errAsKL = 0; // so ngay ERR (thieu IN/OUT...) chuyen thanh KL
    for ($d = 1; $d <= $days; $d++) {
        $c = rpt_col($gridStart + $d - 1);
        $dow = (int)date('w', strtotime(sprintf('%04d-%02d-%02d', $year, $month, $d)));
        $g = isset($grid[$uid][$d]) ? $grid[$uid][$d] : null;
        $sym = $g ? (string)$g['sym'] : '';
        // Ngay loi quet the (ERR: khong co IN/OUT) -> xep vao nghi khong luong KL
        if ($sym === 'ERR') { $sym = 'KL'; $errAsKL++; }
        if ($sym !== '') $ws->setCellValueExplicit("$c$row", $sym, PHPExcel_Cell_DataType::TYPE_STRING);
        if ($sym === 'X') $dayTot[$d] += 1; elseif ($sym === 'X/2') $dayTot[$d] += 0.5;

        if (isset($holidays[$d])) {
            $specialCells[] = array("$c$row", 'FFF2CC', '7F6000', false);
        } elseif ($dow == 0 || $dow == 6) {
            $specialCells[] = array("$c$row", 'F2F2F2', '595959', false);
        } elseif ($sym === 'P' || $sym === 'PN') {
            $specialCells[] = array("$c$row", null, '1F4E78', true);
        } elseif ($sym === 'KL') {
            $specialCells[] = array("$c$row", null, '833C0C', false);
        }
    }
    $vals = array(
        (float)$it['standard_work_days'],
        (float)$it['actual_work_days'],
        (float)$it['paid_leave_days'],
        (float)$it['women_leave_hours'] / TS_FULL_DAY_HOURS,
        (float)$it['holiday_days'],
        (float)$it['unpaid_leave_days'] + $errAsKL,
        (float)$it['total_payable_days']
    );
    foreach ($vals as $i => $v) {
        $ws->setCellValue(rpt_col($totStart + $i) . $row, $v);
        $sum[$i] += $v;
    }
    $row++;
}
$lastDataRow = $row - 1;
rpt_style_body($ws, $r0, $lastDataRow, $lastCol);

// Highlight cột Tổng công tính lương & các ô ngày đặc biệt sau khi tô zebra
if ($lastDataRow >= $r0) {
    rpt_style_fill($ws, "{$payCol}{$r0}:{$payCol}{$lastDataRow}", 'EBF5E6');
    $ws->getStyle("{$payCol}{$r0}:{$payCol}{$lastDataRow}")->getFont()->setBold(true)->getColor()->setRGB('1B3A0D');
    foreach ($specialCells as $sc) {
        if ($sc[1] !== null) rpt_style_fill($ws, $sc[0], $sc[1]);
        if ($sc[2] !== null) $ws->getStyle($sc[0])->getFont()->getColor()->setRGB($sc[2]);
        if ($sc[3]) $ws->getStyle($sc[0])->getFont()->setBold(true);
    }
}

// Hàng tổng
$ws->mergeCells("A$row:E$row");
$ws->setCellValue("A$row", 'TỔNG CỘNG (' . count($rows) . ' nhân viên)');
for ($d = 1; $d <= $days; $d++) $ws->setCellValue(rpt_col($gridStart + $d - 1) . $row, $dayTot[$d]);
foreach ($sum as $i => $v) if ($i != 0) $ws->setCellValue(rpt_col($totStart + $i) . $row, $v);
rpt_style_total_row($ws, $row, $lastCol, 'FFE699', 10);
$ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

// Căn lề & định dạng số
$ws->getStyle("A{$r0}:B{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("C{$r0}:E{$lastDataRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
$ws->getStyle("{$gridStartCol}{$r0}:{$gridEndCol}{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$ws->getStyle("{$totStartCol}{$r0}:{$lastCol}{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$ws->getStyle("{$totStartCol}{$r0}:{$lastCol}{$row}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
$ws->getStyle("{$gridStartCol}{$row}:{$gridEndCol}{$row}")->getNumberFormat()->setFormatCode('0.0;;"-"');

// Độ rộng cột
$ws->getColumnDimension('A')->setWidth(5);
$ws->getColumnDimension('B')->setWidth(11);
$ws->getColumnDimension('C')->setWidth(24);
$ws->getColumnDimension('D')->setWidth(20);
$ws->getColumnDimension('E')->setWidth(16);
for ($d = 0; $d < $days; $d++) $ws->getColumnDimension(rpt_col($gridStart + $d))->setWidth(4.5);
for ($i = 0; $i < 7; $i++) $ws->getColumnDimension(rpt_col($totStart + $i))->setWidth(10.5);

$ws->freezePane('F' . $r0);

// Chú giải gọn trong khung nhạt
$lg = $row + 2;
$ws->mergeCells("A{$lg}:{$lastCol}{$lg}");
$ws->setCellValue("A{$lg}", 'Chú giải ký hiệu:  X = Đủ công  |  X/2 = Nửa công  |  P = Phép năm  |  PN = Phép phụ nữ  |  L = Nghỉ lễ  |  KL = Nghỉ không lương/Vắng  |  CT = Công tác  |  NP = Nghỉ hưởng lương khác  |  W = Nghỉ tuần  |  Ô vàng = Lễ  |  Ô xám = Cuối tuần.');
$ws->getStyle("A{$lg}")->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('404040');
$ws->getStyle("A{$lg}:{$lastCol}{$lg}")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('F5F7FA');
rpt_style_border($ws, "A{$lg}:{$lastCol}{$lg}", 'D9E1F2');
$ws->getRowDimension($lg)->setRowHeight(22);

rpt_add_signatures($ws, $lg + 2, $lastColIdx);
rpt_setup_print($ws, $hr, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A3);

rpt_output($xl, sprintf('Tong_hop_cong_%02d_%d.xlsx', $month, $year));
