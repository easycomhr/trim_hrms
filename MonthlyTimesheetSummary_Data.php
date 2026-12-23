<?php
include_once('includes/session.inc');
include_once('includes/TimesheetSummary.inc');

if (!function_exists("mts_json")) { function mts_json($arr) {
    if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
    echo json_encode($arr);
} }

$action = isset($_REQUEST['action']) ? trim((string)$_REQUEST['action']) : 'preview';
$year   = isset($_REQUEST['year']) ? (int)$_REQUEST['year'] : (int)date('Y');
$month  = isset($_REQUEST['month']) ? (int)$_REQUEST['month'] : (int)date('n');
$deptId = isset($_REQUEST['departmentid']) ? (int)$_REQUEST['departmentid'] : 0;
$userId = isset($_REQUEST['userid']) ? trim((string)$_REQUEST['userid']) : '';
$by     = isset($_SESSION['UserID']) ? (string)$_SESSION['UserID'] : '';

if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
    mts_json(array('success' => false, 'msg' => 'Kỳ công không hợp lệ.'));
    return;
}
$first = sprintf('%04d-%02d-01', $year, $month);

if ($action === 'export') {
    include_once('includes/HRReportHelper.inc');
    rpt_ensure_summary($year, $month, $deptId, $userId);
    $data = rpt_summary_rows($year, $month, $deptId, $userId);
    $isLocked = IsTimesheetPeriodLocked($first);

    $cols = array(
        // key, label, width, type (text|center|dec|int|err|status)
        array('userid',              'Mã NV',                   11, 'center'),
        array('realname',            'Họ và tên',               24, 'text'),
        array('departmentname',      'Phòng ban',               20, 'text'),
        array('standard_work_days',  "Công\nchuẩn",             10, 'dec'),
        array('actual_work_days',    "Công\nthực tế",           10, 'dec'),
        array('paid_leave_days',     "Phép có lương\n(ngày)",   12, 'dec'),
        array('women_leave_hours',   "Phép PN\n(giờ)",          10, 'dec'),
        array('holiday_days',        "Nghỉ lễ\n(ngày)",         10, 'dec'),
        array('unpaid_leave_days',   "Nghỉ KL\n(ngày)",         10, 'dec'),
        array('total_payable_days',  "Tổng công\nhưởng lương",  13, 'dec'),
        array('total_late_minutes',  "Đi trễ\n(phút)",          10, 'int'),
        array('total_early_minutes', "Về sớm\n(phút)",          10, 'int'),
        array('total_late_count',    "Số lần\ntrễ",             9,  'int'),
        array('ot_150_total',        "OT 150%\n(giờ)",          10, 'dec'),
        array('ot_200_total',        "OT 200%\n(giờ)",          10, 'dec'),
        array('ot_300_total',        "OT 300%\n(giờ)",          10, 'dec'),
        array('night_shift_total',   "Ca đêm\n(ngày)",          10, 'dec'),
        array('night_ot_total',      "OT đêm\n(giờ)",           10, 'dec'),
        array('error_count',         "Ngày\nlỗi",               9,  'err'),
        array('status',              'Trạng thái',              12, 'status'),
    );

    $xl = rpt_new_workbook('Tổng hợp công tháng');
    $ws = $xl->getActiveSheet();
    $ws->setTitle('Tong hop cong');
    $ws->setShowGridlines(true);

    $C = function ($i) { return PHPExcel_Cell::stringFromColumnIndex($i); };
    $lastCol = $C(count($cols)); // A = STT, B..U = 20 cols -> U

    // Tiêu đề chính & thông tin kỳ công
    rpt_style_title($ws, "A1:{$lastCol}1", sprintf('BẢNG TỔNG HỢP CÔNG THÁNG %02d/%04d', $month, $year), 16);
    $ws->getStyle('A1')->getFont()->getColor()->setRGB('1F4E78');
    $ws->getRowDimension(1)->setRowHeight(28);

    $scope = $userId !== '' ? ('Mã NV: ' . $userId) : ('Phòng ban: ' . rpt_dept_name($deptId));
    $ws->mergeCells("A2:{$lastCol}2");
    $ws->setCellValue('A2', $scope . '   |   Kỳ công: ' . ($isLocked ? 'ĐÃ KHÓA' : 'ĐANG MỞ') . '   |   Ngày xuất: ' . date('d/m/Y H:i'));
    $ws->getStyle('A2')->getFont()->setItalic(true)->setSize(10)->getColor()->setRGB('404040');
    $ws->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $ws->getRowDimension(2)->setRowHeight(18);
    $ws->getRowDimension(3)->setRowHeight(8);

    // Header tầng 1: nhóm cột theo nghiệp vụ
    $groups = array(
        array('A4:D4', 'THÔNG TIN NHÂN VIÊN',   '1F4E78', 'D9E1F2'),
        array('E4:K4', 'NGÀY CÔNG & NGHỈ PHÉP', '2F5597', 'DDEBF7'),
        array('L4:N4', 'ĐI TRỄ / VỀ SỚM',       'C65911', 'FCE4D6'),
        array('O4:S4', 'TĂNG CA & CA ĐÊM',      '375623', 'E2EFDA'),
        array('T4:U4', 'KIỂM SOÁT',             '595959', 'EDEDED'),
    );
    $ws->getRowDimension(4)->setRowHeight(22);
    foreach ($groups as $g) {
        $ws->mergeCells($g[0]);
        $firstCell = explode(':', $g[0]);
        $ws->setCellValue($firstCell[0], $g[1]);
        rpt_style_header($ws, $g[0], $g[2]);
        $ws->getStyle($g[0])->getFont()->getColor()->setRGB('FFFFFF');
        $ws->getStyle($g[0])->getFont()->setSize(10);
    }

    // Header tầng 2: tên cột chi tiết
    $ws->setCellValue('A5', 'STT');
    foreach ($cols as $idx => $meta) {
        $ws->setCellValue($C($idx + 1) . '5', $meta[1]);
    }
    $ws->getRowDimension(5)->setRowHeight(34);
    foreach ($groups as $g) {
        $subRange = str_replace('4', '5', $g[0]);
        rpt_style_header($ws, $subRange, $g[3]);
    }
    // Nhấn màu tiêu đề cột Tổng công hưởng lương (K5)
    rpt_style_fill($ws, 'K5', 'A9D08E');

    // Đổ dữ liệu từ dòng 6
    $r0 = 6;
    $row = $r0;
    $stt = 1;
    foreach ($data as $d) {
        $ws->setCellValue("A$row", $stt++);
        $hasErr = (int)$d['error_count'] > 0;
        foreach ($cols as $idx => $meta) {
            $colL = $C($idx + 1);
            $k = $meta[0];
            $t = $meta[3];
            $val = isset($d[$k]) ? $d[$k] : '';
            if ($k === 'userid') {
                $ws->getCell("$colL$row")->setValueExplicit((string)$val, PHPExcel_Cell_DataType::TYPE_STRING);
            } elseif ($t === 'status') {
                $ws->setCellValue("$colL$row", strtoupper((string)$val) === 'LOCKED' ? 'Đã khóa' : 'Nháp');
            } elseif ($t === 'dec') {
                $ws->setCellValue("$colL$row", (float)$val);
            } elseif ($t === 'int' || $t === 'err') {
                $ws->setCellValue("$colL$row", (int)$val);
            } else {
                $ws->setCellValue("$colL$row", (string)$val);
            }
        }
        $ws->getRowDimension($row)->setRowHeight(20);
        if ($hasErr) {
            rpt_style_fill($ws, "A$row:{$lastCol}$row", 'FFD6D6');
            $ws->getStyle("T$row")->getFont()->setBold(true)->getColor()->setRGB('C00000');
        } else {
            if ($row % 2 === 1) rpt_style_fill($ws, "A$row:{$lastCol}$row", 'F9FAFC');
            rpt_style_fill($ws, "K$row", 'EBF5E6');
        }
        $row++;
    }

    if (count($data) === 0) {
        $ws->mergeCells("A$row:{$lastCol}$row");
        $ws->setCellValue("A$row", 'Không có dữ liệu tổng hợp cho kỳ này.');
        $ws->getStyle("A$row")->getFont()->setItalic(true)->getColor()->setRGB('666666');
        $ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $ws->getRowDimension($row)->setRowHeight(24);
        rpt_style_border($ws, "A{$r0}:{$lastCol}$row");
    } else {
        $lastData = $row - 1;
        // Dòng TỔNG CỘNG
        $ws->mergeCells("A$row:D$row");
        $ws->setCellValue("A$row", 'TỔNG CỘNG (' . count($data) . ' nhân viên)');
        $ws->setCellValue("E$row", '-');
        for ($ci = 5; $ci <= 19; $ci++) { // F..T
            $cl = $C($ci);
            $ws->setCellValue("$cl$row", "=SUM({$cl}{$r0}:{$cl}{$lastData})");
        }
        $ws->getRowDimension($row)->setRowHeight(24);
        $ws->getStyle("A$row:{$lastCol}$row")->getFont()->setBold(true)->setSize(10.5);
        rpt_style_fill($ws, "A$row:{$lastCol}$row", 'FFE699');
        rpt_style_border($ws, "A{$r0}:{$lastCol}$row");

        // Viền trên kép cho dòng Tổng cộng
        $ws->getStyle("A$row:{$lastCol}$row")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOUBLE);

        // Căn lề & định dạng số
        $ws->getStyle("A{$r0}:B{$lastData}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("A$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("E$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("C{$r0}:D{$lastData}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $ws->getStyle("E{$r0}:K{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $ws->getStyle("E{$r0}:K{$row}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');
        $ws->getStyle("K{$r0}:K{$row}")->getFont()->setBold(true);

        $ws->getStyle("L{$r0}:N{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $ws->getStyle("L{$r0}:N{$row}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0;"-"');

        $ws->getStyle("O{$r0}:S{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $ws->getStyle("O{$r0}:S{$row}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');

        $ws->getStyle("T{$r0}:T{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $ws->getStyle("T{$r0}:T{$row}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0;"-"');
        $ws->getStyle("U{$r0}:U{$row}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    }

    // Khu vực chữ ký cuối báo cáo
    $sigRow = $row + 2;
    $sigs = array(
        array('B', 'E', 'NGƯỜI LẬP BIỂU'),
        array('I', 'M', 'KIỂM TRA (NHÂN SỰ)'),
        array('P', 'T', 'PHÊ DUYỆT (GIÁM ĐỐC)'),
    );
    foreach ($sigs as $sg) {
        $ws->mergeCells("{$sg[0]}{$sigRow}:{$sg[1]}{$sigRow}");
        $ws->setCellValue("{$sg[0]}{$sigRow}", $sg[2]);
        $ws->getStyle("{$sg[0]}{$sigRow}")->getFont()->setBold(true);
        $ws->getStyle("{$sg[0]}{$sigRow}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $sub = $sigRow + 1;
        $ws->mergeCells("{$sg[0]}{$sub}:{$sg[1]}{$sub}");
        $ws->setCellValue("{$sg[0]}{$sub}", '(Ký, ghi rõ họ tên)');
        $ws->getStyle("{$sg[0]}{$sub}")->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('595959');
        $ws->getStyle("{$sg[0]}{$sub}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    }

    // Độ rộng cột cố định hợp lý
    $ws->getColumnDimension('A')->setWidth(5.5);
    foreach ($cols as $idx => $meta) {
        $ws->getColumnDimension($C($idx + 1))->setWidth($meta[2]);
    }

    // Cố định khung, bộ lọc & thiết lập trang in
    $ws->freezePane('E6');
    $ws->setAutoFilter("A5:{$lastCol}5");
    $ps = $ws->getPageSetup();
    $ps->setFitToWidth(1);
    $ps->setFitToHeight(0);
    $ps->setRowsToRepeatAtTopByStartAndEnd(1, 5);

    rpt_output($xl, sprintf('TongHopCong_%04d%02d.xlsx', $year, $month));
    return;
}

switch ($action) {
    case 'run':
        $res = RunMonthlyTimesheetSummary($year, $month, $deptId, $by, $userId);
        $res['locked'] = IsTimesheetPeriodLocked($first);
        mts_json($res);
        break;

    case 'lock':
    case 'unlock':
        SetTimesheetPeriodLock($year, $month, $action === 'lock', $by);
        $locked = IsTimesheetPeriodLocked($first);
        mts_json(array('success' => true, 'locked' => $locked,
            'msg' => $locked ? 'Đã khóa kỳ công.' : 'Đã mở khóa kỳ công.'));
        break;

    case 'preview':
    default:
        $cond = "s.period_year=$year AND s.period_month=$month"
              . " AND (u.terminatedate IS NULL OR u.terminatedate = '0000-00-00' OR u.terminatedate > '$first')"
              . ($deptId > 0 ? " AND s.departmentid=$deptId" : '') . ($userId !== '' ? " AND s.userid='" . DB_escape_string($userId) . "'" : '');
        $r = DB_query("SELECT s.*, u.realname, COALESCE(d.departmentname,'') AS departmentname
                       FROM tbl_monthly_timesheet_summary s
                       LEFT JOIN tblusers u ON u.userid=s.userid
                       LEFT JOIN tbldepartments d ON d.departmentid=s.departmentid
                       WHERE $cond ORDER BY d.departmentname, s.userid", $db);
        $rows = array();
        $errTotal = 0;
        while ($row = DB_fetch_array($r)) {
            $o = array();
            foreach ($row as $k => $v) if (!is_int($k)) $o[$k] = $v;
            $errTotal += (int)$row['error_count'];
            $rows[] = $o;
        }
        mts_json(array('success' => true, 'locked' => IsTimesheetPeriodLocked($first),
            'count' => count($rows), 'errors' => $errTotal, 'rows' => $rows));
        break;
}
?>
