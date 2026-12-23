<?php
/**
 * HRReportHelper.inc — tiện ích & bộ style chuẩn HR dùng chung cho bộ báo cáo Excel (.xlsx).
 * Yêu cầu: đã include includes/session.inc.
 */
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/IOFactory.php';
include_once('includes/TimesheetSummary.inc');

if (!defined('RPT_NIGHT_OT_FACTOR')) define('RPT_NIGHT_OT_FACTOR', 2.7); // hệ số quy đổi OT đêm (tblovertime id 6/7/8 = 200/270/390%)

function rpt_req($k, $d = '') { return isset($_REQUEST[$k]) ? trim($_REQUEST[$k]) : $d; }

/** Chuẩn hóa tháng/năm từ request (month,year) hoặc từ 'from' (Y-m-d). */
function rpt_period() {
    $m = (int)rpt_req('month'); $y = (int)rpt_req('year');
    if (!$m || !$y) {
        $from = rpt_req('from');
        if ($from !== '') { $y = (int)substr($from, 0, 4); $m = (int)substr($from, 5, 2); }
    }
    if (!$m || !$y) { $m = (int)date('n'); $y = (int)date('Y'); }
    return array($y, $m);
}

/** Bảo đảm tbl_monthly_timesheet_summary có dữ liệu kỳ; nếu chưa có thì chạy tổng hợp (DRAFT). */
function rpt_ensure_summary($year, $month, $deptId = 0, $userId = '') {
    global $db;
    $cond = '';
    if ($deptId > 0) $cond .= " AND departmentid=" . (int)$deptId;
    if ($userId !== '') $cond .= " AND userid='" . DB_escape_string($userId) . "'";
    $r = DB_query("SELECT COUNT(*) c FROM tbl_monthly_timesheet_summary WHERE period_year=" . (int)$year . " AND period_month=" . (int)$month . " $cond", $db);
    $row = DB_fetch_array($r);
    if ((int)$row['c'] === 0) {
        $by = isset($_SESSION['UserID']) ? $_SESSION['UserID'] : '';
        RunMonthlyTimesheetSummary($year, $month, $deptId, $by, $userId);
    }
}

/** Lấy danh sách dòng tổng hợp + thông tin NV (có lọc phòng ban / nhân viên). */
function rpt_summary_rows($year, $month, $deptId = 0, $userId = '') {
    global $db;
    $cond = '';
    if ($deptId > 0) $cond .= " AND s.departmentid=" . (int)$deptId;
    if ($userId !== '') $cond .= " AND s.userid='" . DB_escape_string($userId) . "'";
    $first = sprintf('%04d-%02d-01', $year, $month);
    $last = date('Y-m-t', strtotime($first));
    $sql = "SELECT s.*, us.realname, us.joindate, us.probationstart, us.terminatedate, dp.departmentname,
              (SELECT cp.companyposition FROM tblemployeepositions ep JOIN tblcompanypositions cp ON cp.companypositionid=ep.companypositionid
                WHERE ep.userid=s.userid AND ep.effecteddate<='$last' ORDER BY ep.effecteddate DESC, ep.employeepositionid DESC LIMIT 1) AS position
            FROM tbl_monthly_timesheet_summary s
            LEFT JOIN tblusers us ON us.userid=s.userid
            LEFT JOIN tbldepartments dp ON dp.departmentid=s.departmentid
            WHERE s.period_year=" . (int)$year . " AND s.period_month=" . (int)$month . "
              AND (us.terminatedate IS NULL OR us.terminatedate = '0000-00-00' OR us.terminatedate > '$first') $cond
            ORDER BY dp.departmentname, s.userid";
    $r = DB_query($sql, $db);
    $rows = array();
    while ($row = DB_fetch_assoc($r)) $rows[] = $row;
    return $rows;
}

function rpt_dept_name($deptId) {
    global $db;
    if ($deptId <= 0) return 'Toàn công ty';
    $r = DB_query("SELECT departmentname FROM tbldepartments WHERE departmentid=" . (int)$deptId, $db);
    $row = DB_fetch_array($r);
    return $row ? $row['departmentname'] : '';
}

function rpt_col($idx) {
    return PHPExcel_Cell::stringFromColumnIndex($idx);
}

/* ---------- Style chuẩn HR đồng bộ toàn hệ thống ---------- */
function rpt_style_fill($ws, $range, $rgb) {
    $ws->getStyle($range)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB($rgb);
}

function rpt_style_border($ws, $range, $rgb = 'BFBFBF') {
    $b = $ws->getStyle($range)->getBorders()->getAllBorders();
    $b->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $b->getColor()->setRGB($rgb);
}

function rpt_style_title($ws, $range, $text, $size = 16) {
    $ws->mergeCells($range);
    $first = explode(':', $range); $first = $first[0];
    $ws->setCellValue($first, $text);
    $ws->getStyle($first)->getFont()->setBold(true)->setSize($size)->getColor()->setRGB('1F4E78');
    $ws->getStyle($first)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
}

/** Banner tiêu đề (Dòng 1: Title, Dòng 2: Subtitle, Dòng 3: khoảng trống). */
function rpt_style_banner($ws, $lastCol, $title, $subtitle, $titleSize = 15) {
    rpt_style_title($ws, "A1:{$lastCol}1", $title, $titleSize);
    $ws->getRowDimension(1)->setRowHeight(28);
    $ws->mergeCells("A2:{$lastCol}2");
    $ws->setCellValue('A2', $subtitle);
    $ws->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('595959');
    $ws->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $ws->getRowDimension(2)->setRowHeight(18);
    $ws->getRowDimension(3)->setRowHeight(8);
}

/** Header tầng 1 (nhóm cột) màu đậm chữ trắng. */
function rpt_style_group_header($ws, $range, $bgRgb = '1F4E78', $fontRgb = 'FFFFFF') {
    $st = $ws->getStyle($range);
    $st->getFont()->setBold(true)->setSize(10)->getColor()->setRGB($fontRgb);
    $st->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)->setWrapText(true);
    $st->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB($bgRgb);
    $st->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('FFFFFF');
}

/** Header cột (tầng 2 hoặc bảng 1 tầng header). */
function rpt_style_header($ws, $range, $rgb = 'D9E1F2', $fontRgb = '1F4E78') {
    $st = $ws->getStyle($range);
    $st->getFont()->setBold(true)->setSize(9.5)->getColor()->setRGB($fontRgb);
    $st->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)->setWrapText(true);
    $st->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB($rgb);
    $st->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('8EA9DB');
}

/** Style toàn vùng thân bảng: viền mảnh, chiều cao 20pt, zebra striping cho dòng chẵn. */
function rpt_style_body($ws, $firstRow, $lastRow, $lastCol, $skipZebraRows = array()) {
    if ($lastRow < $firstRow) return;
    rpt_style_border($ws, "A{$firstRow}:{$lastCol}{$lastRow}", 'D9D9D9');
    $skip = array_flip($skipZebraRows);
    for ($r = $firstRow; $r <= $lastRow; $r++) {
        $ws->getRowDimension($r)->setRowHeight(20);
        if (!isset($skip[$r]) && (($r - $firstRow) % 2 === 1)) {
            rpt_style_fill($ws, "A{$r}:{$lastCol}{$r}", 'F9FAFC');
        }
    }
}

/** Dòng cộng nhóm (phòng ban / nhân viên). */
function rpt_style_subtotal_row($ws, $row, $lastCol, $bgRgb = 'DDEBF7') {
    $range = "A{$row}:{$lastCol}{$row}";
    $st = $ws->getStyle($range);
    $st->getFont()->setBold(true)->setItalic(true)->setSize(9.5)->getColor()->setRGB('1F4E78');
    rpt_style_fill($ws, $range, $bgRgb);
    rpt_style_border($ws, $range, '9BC2E6');
    $ws->getRowDimension($row)->setRowHeight(21);
}

/** Dòng TỔNG CỘNG cuối bảng. */
function rpt_style_total_row($ws, $row, $lastCol, $bgRgb = 'FFE699', $size = 10) {
    $range = "A{$row}:{$lastCol}{$row}";
    $st = $ws->getStyle($range);
    $st->getFont()->setBold(true)->setSize($size)->getColor()->setRGB('000000');
    rpt_style_fill($ws, $range, $bgRgb);
    rpt_style_border($ws, $range, 'BFBFBF');
    $st->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE)->getColor()->setRGB('1F4E78');
    $st->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM)->getColor()->setRGB('1F4E78');
    $ws->getRowDimension($row)->setRowHeight(24);
}

/** Khối 3 chữ ký chuẩn HR cuối báo cáo, tự động căn đều theo số cột. */
function rpt_add_signatures($ws, $startRow, $lastColIdx) {
    $n = max(6, $lastColIdx + 1);
    $s1e = max(1, (int)floor($n / 3) - 1);
    $s2s = $s1e + 1;
    $s2e = max($s2s + 1, (int)floor(2 * $n / 3) - 1);
    $s3s = $s2e + 1;
    $s3e = $lastColIdx;

    $blocks = array(
        array(0, $s1e, 'Người lập biểu', '(Ký, ghi rõ họ tên)'),
        array($s2s, $s2e, 'Kiểm tra (Nhân sự)', '(Ký, ghi rõ họ tên)'),
        array($s3s, $s3e, 'Phê duyệt (Giám đốc)', '(Ký, đóng dấu)')
    );
    $ws->getRowDimension($startRow)->setRowHeight(20);
    $ws->getRowDimension($startRow + 1)->setRowHeight(16);
    foreach ($blocks as $b) {
        $c1 = rpt_col($b[0]); $c2 = rpt_col($b[1]);
        $ws->mergeCells("{$c1}{$startRow}:{$c2}{$startRow}");
        $ws->setCellValue("{$c1}{$startRow}", $b[2]);
        $ws->getStyle("{$c1}{$startRow}")->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('1F4E78');
        $ws->getStyle("{$c1}{$startRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $rSub = $startRow + 1;
        $ws->mergeCells("{$c1}{$rSub}:{$c2}{$rSub}");
        $ws->setCellValue("{$c1}{$rSub}", $b[3]);
        $ws->getStyle("{$c1}{$rSub}")->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('595959');
        $ws->getStyle("{$c1}{$rSub}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    }
}

/** Cấu hình in ngang gọn 1 trang rộng, lặp tiêu đề đầu trang. */
function rpt_setup_print($ws, $headerEndRow, $paperSize = PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4) {
    $ps = $ws->getPageSetup();
    $ps->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    $ps->setPaperSize($paperSize);
    $ps->setFitToWidth(1);
    $ps->setFitToHeight(0);
    $ps->setRowsToRepeatAtTopByStartAndEnd(1, $headerEndRow);
    $m = $ws->getPageMargins();
    $m->setTop(0.5)->setBottom(0.5)->setLeft(0.35)->setRight(0.35);
    $ws->setShowGridLines(true);
}

function rpt_new_workbook($title) {
    $x = new PHPExcel();
    $x->getProperties()->setCreator('VTM-VN HRMS')->setTitle($title);
    $ws = $x->getActiveSheet();
    $ws->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(10);
    $ws->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $ws->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE)->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
    return $x;
}

/**
 * Xuất file .xlsx. CLI: ghi vào $GLOBALS['REPORT_OUT'] (đường dẫn file); web: gửi download.
 */
function rpt_output($xl, $filename) {
    $w = PHPExcel_IOFactory::createWriter($xl, 'Excel2007');
    if (php_sapi_name() === 'cli') {
        $out = isset($GLOBALS['REPORT_OUT']) ? $GLOBALS['REPORT_OUT'] : ('tmp/' . $filename);
        $w->save($out);
        return $out;
    }
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $w->save('php://output');
    exit;
}
