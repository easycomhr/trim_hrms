<?php
/**
 * TimesheetSummary.inc — Thư viện tính ký hiệu công ngày & tổng hợp công tháng (spec task_tong_hop_cong.md)
 *
 * Yêu cầu: đã include includes/session.inc (có $db, DB_query, DB_fetch_array, DB_escape_string...).
 * Nguồn: tbluserworkhours (+ tblworkshifts, getShiftKey()), tbluserleaves, tblleavetypes, tblholidays, tblovertimelist, tblovertime.
 * Đích : tbluserworkhours.attendance_symbol / error_flag, tbl_monthly_timesheet_summary, tbl_timesheet_period_lock.
 *
 * Ký hiệu công: X (đủ công), X/2 (nửa công), P (phép năm), P/2, PN (phép phụ nữ), L (lễ),
 *               KL (nghỉ không lương/không phép/vắng), CT (công tác), NP (nghỉ hưởng lương khác: cưới/tang/bù...),
 *               W (nghỉ tuần). Ngày lỗi quẹt thẻ (thiếu IN/OUT...) được xếp KL, chi tiết lỗi xem error_flag.
 */

if (!defined('TS_FULL_DAY_HOURS')) define('TS_FULL_DAY_HOURS', 8);
if (!defined('TS_MIN_FULL_WORK_HOURS')) define('TS_MIN_FULL_WORK_HOURS', 6.5); // >= => X
if (!defined('TS_MIN_HALF_WORK_HOURS')) define('TS_MIN_HALF_WORK_HOURS', 3);   // >= => X/2

function ts_valid_dt($v) {
    return !empty($v) && strpos($v, '0000-00-00') !== 0;
}

/** Kỳ công (tháng) đã khóa chưa? $date dạng Y-m-d */
function IsTimesheetPeriodLocked($date) {
    global $db;
    $y = (int)substr($date, 0, 4); $m = (int)substr($date, 5, 2);
    $r = @DB_query("SELECT locked FROM tbl_timesheet_period_lock WHERE period_year=$y AND period_month=$m", $db);
    if (!$r) return false;
    $row = DB_fetch_array($r);
    return $row && (int)$row['locked'] === 1;
}

/** Nhóm loại phép -> ký hiệu */
function ts_leave_symbol($leaveTypeId) {
    switch ((int)$leaveTypeId) {
        case 1: case 5: case 14: return 'P';
        case 20: return 'PN';
        case 3: case 4: case 6: case 25: return 'KL';
        case 8: return 'CT';
        default: return 'NP';
    }
}

/**
 * Tính ký hiệu công + cờ lỗi cho từng ngày trong khoảng, ghi vào tbluserworkhours.
 * Bỏ qua dòng locked=1, manual_edited=1 (trừ $overwriteManual) và các tháng đã khóa kỳ công.
 * @return array ('updated'=>n,'skipped_locked'=>n,'errors'=>n)
 */
function ComputeDailyAttendanceSymbols($fromDate, $toDate, $userID = '', $overwriteManual = false) {
    global $db;
    $stat = array('updated' => 0, 'skipped_locked' => 0, 'errors' => 0);
    $f = DB_escape_string($fromDate); $t = DB_escape_string($toDate);
    $cond = $userID !== '' ? "AND uwh.userid='" . DB_escape_string($userID) . "'" : '';

    // Ngày lễ
    $holidays = array();
    $r = DB_query("SELECT holidaydate FROM tblholidays WHERE holidaydate BETWEEN '$f' AND '$t'", $db);
    while ($row = DB_fetch_array($r)) $holidays[$row['holidaydate']] = true;

    // Phép (tổng giờ theo user+ngày+loại) — chỉ phép đã duyệt
    $leaves = array();
    $r = DB_query("SELECT userid, leavedate, leavetypeid, SUM(leaveamount) amt FROM tbluserleaves
                   WHERE leavedate BETWEEN '$f' AND '$t' AND (approved=1 OR approved IS NULL)
                   GROUP BY userid, leavedate, leavetypeid", $db);
    while ($row = DB_fetch_array($r)) $leaves[$row['userid']][$row['leavedate']][] = array((int)$row['leavetypeid'], (float)$row['amt']);

    $sql = "SELECT uwh.userworkhourid, uwh.userid, uwh.dateworked, uwh.fromdatetime, uwh.todatetime, uwh.locked, uwh.manual_edited,
                   us.terminatedate,
                   getShiftKey(uwh.userid, uwh.dateworked) AS shiftkey,
                   COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid) AS sid,
                   ws.dayoff, ws.workstart, ws.workend, ws.lunch_start, ws.lunch_end
            FROM tbluserworkhours uwh
            LEFT JOIN tblusers us ON us.userid = uwh.userid
            LEFT JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
            WHERE uwh.dateworked BETWEEN '$f' AND '$t' $cond";
    $r = DB_query($sql, $db);
    $today = date('Y-m-d');
    $updates = array();
    $lockCache = array();
    while ($row = DB_fetch_array($r)) {
        $date = $row['dateworked'];
        $ym = substr($date, 0, 7);
        if (!isset($lockCache[$ym])) $lockCache[$ym] = IsTimesheetPeriodLocked($date);
        if ($lockCache[$ym] || (int)$row['locked'] === 1 || ((int)$row['manual_edited'] === 1 && !$overwriteManual)) {
            $stat['skipped_locked']++;
            continue;
        }
        // Đã nghỉ việc (dateworked >= terminatedate): không xử lý công, xóa ký hiệu/lỗi nếu có
        if (ts_valid_dt($row['terminatedate']) && $date >= $row['terminatedate']) {
            $updates[] = array($row['userworkhourid'], '', '');
            continue;
        }
        $hasIn = ts_valid_dt($row['fromdatetime']);
        $hasOut = ts_valid_dt($row['todatetime']);
        // Ngày nghỉ: ca có dayoff=1; hoặc Chủ nhật mà chưa được xếp ca (getShiftKey = -1000 -> dòng công tạo sẵn với ca
        // hành chính shiftid=1) / không xác định được ca -> mặc định nghỉ tuần W, không tính KL.
        $noShiftKey = $row['shiftkey'] === null || (int)$row['shiftkey'] === -1000;
        $dayOff = ((int)$row['dayoff'] === 1) || (date('w', strtotime($date)) == 0 && ($row['dayoff'] === null || $noShiftKey));
        $symbol = ''; $err = '';

        // giờ làm thực tế
        $hours = 0;
        if ($hasIn && $hasOut) {
            $hours = (strtotime($row['todatetime']) - strtotime($row['fromdatetime'])) / 3600;
            if ($row['lunch_start'] && $row['lunch_end'] && $hours > 5) {
                $hours -= max(0, (strtotime($row['lunch_end']) - strtotime($row['lunch_start'])) / 3600);
            }
        }

        // Lỗi quẹt thẻ (bỏ qua ngày hôm nay/tương lai: có thể chưa quẹt ra hoặc đang làm ca đêm)
        if ($date >= $today) { /* chưa kết thúc ngày -> không đánh giá lỗi */ }
        elseif ($hasIn && !$hasOut) $err = 'MISSING_OUT';
        elseif (!$hasIn && $hasOut) $err = 'MISSING_IN';
        elseif ($hasIn && $hasOut && (strtotime($row['todatetime']) - strtotime($row['fromdatetime'])) < 3600) $err = 'MISSING_OUT'; // quẹt đôi liền nhau
        elseif ($hasIn && $hasOut && !$dayOff && $row['workstart'] && $row['workstart'] !== '00:00:00') {
            // Sai ca: giờ vào lệch > 4h so với giờ bắt đầu ca
            $diff = abs(strtotime($row['fromdatetime']) - strtotime($date . ' ' . $row['workstart'])) / 3600;
            if ($diff > 4) $err = 'WRONG_SHIFT';
        }

        // Ưu tiên: lỗi quẹt > phép > lễ > làm > nghỉ tuần > vắng
        $leaveHours = 0; $leaveSym = '';
        if (isset($leaves[$row['userid']][$date])) {
            foreach ($leaves[$row['userid']][$date] as $lv) {
                $leaveHours += $lv[1];
                if ($leaveSym === '' || $lv[1] > 0) $leaveSym = ts_leave_symbol($lv[0]);
            }
        }

        if ($err !== '' ) {
            // Không có đủ IN/OUT hợp lệ -> xếp vào nghỉ không lương KL (giữ error_flag để HR rà soát/giải trình)
            $symbol = 'KL';
        } elseif (isset($holidays[$date])) {
            $symbol = $hasIn && $hasOut ? 'X' : 'L';
        } elseif ($leaveSym !== '' && $leaveHours > 0) {
            if ($leaveHours < TS_FULL_DAY_HOURS && $hours >= TS_MIN_HALF_WORK_HOURS) {
                $symbol = 'X/2';          // nửa ngày làm + nửa ngày phép: phép tính riêng ở tổng hợp
            } elseif ($leaveHours < TS_FULL_DAY_HOURS && in_array($leaveSym, array('P', 'PN'))) {
                $symbol = $leaveSym . '/2';
            } else {
                $symbol = $leaveSym;
            }
        } elseif ($hasIn && $hasOut) {
            $symbol = $hours >= TS_MIN_FULL_WORK_HOURS ? 'X' : ($hours >= TS_MIN_HALF_WORK_HOURS ? 'X/2' : 'KL');
            if ($symbol === 'KL') $err = 'SHORT_HOURS';
        } elseif ($dayOff) {
            $symbol = 'W';
        } else {
            $symbol = $date < $today ? 'KL' : ''; // hôm nay chưa kết thúc -> để trống
        }
        if ($err !== '') $stat['errors']++;
        $updates[] = array($row['userworkhourid'], $symbol, $err);
    }
    foreach ($updates as $u) {
        $sym = $u[1] === '' ? 'NULL' : "'" . DB_escape_string($u[1]) . "'";
        $er = $u[2] === '' ? 'NULL' : "'" . DB_escape_string($u[2]) . "'";
        DB_query("UPDATE tbluserworkhours SET attendance_symbol=$sym, error_flag=$er WHERE userworkhourid=" . (int)$u[0], $db);
        $stat['updated']++;
    }
    return $stat;
}

/** Công chuẩn tháng = số ngày Thứ 2..Thứ 7 trong tháng - ngày lễ rơi vào T2..T7 */
function GetStandardWorkDays($year, $month) {
    global $db;
    $days = (int)date('t', strtotime("$year-$month-01"));
    $n = 0;
    for ($d = 1; $d <= $days; $d++) if (date('w', strtotime(sprintf('%04d-%02d-%02d', $year, $month, $d))) != 0) $n++;
    return $n;
}

/**
 * Chạy tổng hợp công tháng -> tbl_monthly_timesheet_summary.
 * @param int $deptId 0 = toàn công ty
 * @return array ('success','count','errors'(số ngày còn lỗi),'msg')
 */
function RunMonthlyTimesheetSummary($year, $month, $deptId = 0, $by = '', $userId = '') {
    global $db;
    $year = (int)$year; $month = (int)$month; $deptId = (int)$deptId;
    $first = sprintf('%04d-%02d-01', $year, $month);
    $last = date('Y-m-t', strtotime($first));
    if (IsTimesheetPeriodLocked($first)) {
        return array('success' => false, 'msg' => 'Kỳ công đã khóa, hãy mở khóa trước khi tổng hợp lại.');
    }
    $std = GetStandardWorkDays($year, $month);
    $byEsc = DB_escape_string($by);

    // đảm bảo ký hiệu công đã được tính
    ComputeDailyAttendanceSymbols($first, $last);

    $deptCond = $deptId > 0 ? "AND us.departmentid=$deptId" : '';
    $userCond = $userId !== '' ? "AND us.userid='" . DB_escape_string($userId) . "'" : '';
    // Bỏ nhân viên đã nghỉ việc trước/tại đầu kỳ công (terminatedate <= first) và các ngày >= terminatedate
    $termUserCond = "AND (us.terminatedate IS NULL OR us.terminatedate = '0000-00-00' OR us.terminatedate > '$first')";
    $termDayCond  = "AND (us.terminatedate IS NULL OR us.terminatedate = '0000-00-00' OR uwh.dateworked < us.terminatedate)";
    // Công ngày
    $sql = "SELECT uwh.userid, us.departmentid,
              SUM(CASE uwh.attendance_symbol WHEN 'X' THEN 1 WHEN 'X/2' THEN 0.5 ELSE 0 END) AS actual_days,
              SUM(uwh.attendance_symbol='L') AS holiday_days,
              SUM(uwh.attendance_symbol='KL') AS kl_days,
              SUM(uwh.attendance_symbol IN ('CT')) AS ct_days,
              SUM(uwh.attendance_symbol='NP') AS np_days,
              SUM(uwh.error_flag IS NOT NULL) AS err_cnt,
              SUM(uwh.attendance_symbol IN ('X','X/2') AND ws.nightshift=1 AND ws.workend < ws.workstart) AS night_days
            FROM tbluserworkhours uwh
            JOIN tblusers us ON us.userid=uwh.userid
            LEFT JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
            WHERE uwh.dateworked BETWEEN '$first' AND '$last' $deptCond $userCond $termUserCond $termDayCond
            GROUP BY uwh.userid, us.departmentid";
    $r = DB_query($sql, $db);
    $rows = array();
    while ($row = DB_fetch_array($r)) $rows[$row['userid']] = $row;

    // KL lẻ trong ngày (giờ không làm, không phép):
    //  - P/2, PN/2 (nghỉ phép một phần, phần còn lại không đi làm): (8 - giờ phép) / 8
    //  - X/2 không có phép (làm nửa ngày): 0.5; X/2 kèm phép không lương (3,4,6,25): giờ phép đó / 8
    $partialKL = array();
    $fd = (float)TS_FULL_DAY_HOURS;
    $r = DB_query("SELECT uwh.userid,
              SUM(CASE WHEN uwh.attendance_symbol IN ('P/2','PN/2') THEN ($fd - LEAST($fd, COALESCE(l.amt, $fd / 2))) / $fd
                       WHEN uwh.attendance_symbol = 'X/2' AND l.userid IS NULL THEN 0.5
                       WHEN uwh.attendance_symbol = 'X/2' THEN LEAST($fd, l.unpaid_amt) / $fd ELSE 0 END) AS kl
            FROM tbluserworkhours uwh
            LEFT JOIN (SELECT userid, leavedate, SUM(leaveamount) amt,
                              SUM(CASE WHEN leavetypeid IN (3,4,6,25) THEN leaveamount ELSE 0 END) unpaid_amt FROM tbluserleaves
                       WHERE leavedate BETWEEN '$first' AND '$last' AND (approved=1 OR approved IS NULL) AND leaveamount > 0
                       GROUP BY userid, leavedate) l ON l.userid = uwh.userid AND l.leavedate = uwh.dateworked
            WHERE uwh.dateworked BETWEEN '$first' AND '$last' AND uwh.attendance_symbol IN ('P/2','PN/2','X/2')
            GROUP BY uwh.userid", $db);
    while ($row = DB_fetch_array($r)) $partialKL[$row['userid']] = (float)$row['kl'];

    // Phép theo loại (giờ) trong tháng
    $leave = array();
    $r = DB_query("SELECT userid, leavetypeid, SUM(leaveamount) amt FROM tbluserleaves
                   WHERE leavedate BETWEEN '$first' AND '$last' AND (approved=1 OR approved IS NULL) GROUP BY userid, leavetypeid", $db);
    while ($row = DB_fetch_array($r)) $leave[$row['userid']][(int)$row['leavetypeid']] = (float)$row['amt'];

    // Late / early (phút) từ giờ vào/ra thực tế so với ca
    $late = array();
    $r = DB_query("SELECT uwh.userid,
        SUM(CASE WHEN uwh.fromdatetime > CONCAT(uwh.dateworked,' ',ws.workstart) AND ws.dayoff=0 THEN TIMESTAMPDIFF(MINUTE, CONCAT(uwh.dateworked,' ',ws.workstart), uwh.fromdatetime) ELSE 0 END) late_min,
        SUM(CASE WHEN uwh.fromdatetime > CONCAT(uwh.dateworked,' ',ws.workstart) AND ws.dayoff=0 THEN 1 ELSE 0 END) late_cnt,
        SUM(CASE WHEN uwh.todatetime < CONCAT(uwh.dateworked,' ',ws.workend) AND uwh.todatetime > uwh.fromdatetime AND ws.dayoff=0 THEN TIMESTAMPDIFF(MINUTE, uwh.todatetime, CONCAT(uwh.dateworked,' ',ws.workend)) ELSE 0 END) early_min
        FROM tbluserworkhours uwh
        JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
        WHERE uwh.dateworked BETWEEN '$first' AND '$last' AND uwh.attendance_symbol IN ('X','X/2')
          AND uwh.fromdatetime > '1970-01-01' AND uwh.todatetime > '1970-01-01'
        GROUP BY uwh.userid", $db);
    while ($row = DB_fetch_array($r)) $late[$row['userid']] = $row;

    // OT (phút) theo hệ số: tblovertimelist.overtimeearly/late + typeid -> tblovertime.otvalueinpercent
    $ot = array();
    $otSql = "SELECT otl.userid, ot.otvalueinpercent pct, ot.overtimeid tid, SUM(otl.mins) mins FROM (
                SELECT userid, otdate, overtimeearlytypeid typeid, overtimeearly mins FROM tblovertimelist WHERE overtimeearly>0 AND otdate BETWEEN '$first' AND '$last'
                UNION ALL
                SELECT userid, otdate, overtimelatetypeid typeid, overtimelate mins FROM tblovertimelist WHERE overtimelate>0 AND otdate BETWEEN '$first' AND '$last'
              ) otl JOIN tblovertime ot ON ot.overtimeid=otl.typeid GROUP BY otl.userid, ot.otvalueinpercent, ot.overtimeid";
    $r = DB_query($otSql, $db);
    while ($row = DB_fetch_array($r)) {
        $h = $row['mins'] / 60.0; $u = $row['userid']; $p = (int)$row['pct']; $tid = (int)$row['tid'];
        if (!isset($ot[$u])) $ot[$u] = array('150' => 0, '200' => 0, '300' => 0, 'night' => 0);
        if (in_array($tid, array(6, 7, 8))) $ot[$u]['night'] += $h;
        elseif ($p >= 300) $ot[$u]['300'] += $h;
        elseif ($p >= 200) $ot[$u]['200'] += $h;
        elseif ($p >= 150) $ot[$u]['150'] += $h;
    }

    DB_query("DELETE FROM tbl_monthly_timesheet_summary WHERE period_year=$year AND period_month=$month AND status<>'LOCKED'
              " . ($deptId > 0 ? "AND departmentid=$deptId" : '') . ($userId !== '' ? " AND userid='" . DB_escape_string($userId) . "'" : ''), $db);
    $n = 0; $errTotal = 0;
    foreach ($rows as $uid => $d) {
        $L = isset($leave[$uid]) ? $leave[$uid] : array();
        $paid = ((isset($L[1]) ? $L[1] : 0) + (isset($L[5]) ? $L[5] : 0) + (isset($L[14]) ? $L[14] : 0)) / TS_FULL_DAY_HOURS;
        $women = isset($L[20]) ? $L[20] : 0;
        $otherPaid = 0; foreach ($L as $tid => $amt) if (!in_array($tid, array(1, 5, 14, 20, 3, 4, 6, 25, 8))) $otherPaid += $amt / TS_FULL_DAY_HOURS;
        $unpaid = (float)$d['kl_days'] + (isset($partialKL[$uid]) ? $partialKL[$uid] : 0);
        $payable = (float)$d['actual_days'] + $paid + $women / TS_FULL_DAY_HOURS + (float)$d['holiday_days'] + (float)$d['ct_days'] + $otherPaid;
        $lt = isset($late[$uid]) ? $late[$uid] : array('late_min' => 0, 'late_cnt' => 0, 'early_min' => 0);
        $o = isset($ot[$uid]) ? $ot[$uid] : array('150' => 0, '200' => 0, '300' => 0, 'night' => 0);
        $errTotal += (int)$d['err_cnt'];
        $sqlIns = sprintf("INSERT INTO tbl_monthly_timesheet_summary
            (period_year,period_month,userid,departmentid,standard_work_days,actual_work_days,paid_leave_days,women_leave_hours,holiday_days,unpaid_leave_days,
             total_payable_days,total_late_minutes,total_early_minutes,total_late_count,ot_150_total,ot_200_total,ot_300_total,night_shift_total,night_ot_total,error_count,status,updated_at,updated_by)
            VALUES (%d,%d,'%s',%d,%.2f,%.2f,%.2f,%.2f,%.2f,%.2f,%.2f,%d,%d,%d,%.2f,%.2f,%.2f,%.2f,%.2f,%d,'DRAFT',NOW(),'%s')
            ON DUPLICATE KEY UPDATE departmentid=VALUES(departmentid),standard_work_days=VALUES(standard_work_days),actual_work_days=VALUES(actual_work_days),
              paid_leave_days=VALUES(paid_leave_days),women_leave_hours=VALUES(women_leave_hours),holiday_days=VALUES(holiday_days),unpaid_leave_days=VALUES(unpaid_leave_days),
              total_payable_days=VALUES(total_payable_days),total_late_minutes=VALUES(total_late_minutes),total_early_minutes=VALUES(total_early_minutes),total_late_count=VALUES(total_late_count),
              ot_150_total=VALUES(ot_150_total),ot_200_total=VALUES(ot_200_total),ot_300_total=VALUES(ot_300_total),night_shift_total=VALUES(night_shift_total),night_ot_total=VALUES(night_ot_total),
              error_count=VALUES(error_count),status='DRAFT',updated_at=NOW(),updated_by=VALUES(updated_by)",
            $year, $month, DB_escape_string($uid), (int)$d['departmentid'], $std, $d['actual_days'], $paid, $women, $d['holiday_days'], $unpaid,
            $payable, (int)$lt['late_min'], (int)$lt['early_min'], (int)$lt['late_cnt'], $o['150'], $o['200'], $o['300'], (float)$d['night_days'], $o['night'], (int)$d['err_cnt'], $byEsc);
        DB_query($sqlIns, $db);
        $n++;
    }
    return array('success' => true, 'count' => $n, 'errors' => $errTotal, 'msg' => "Đã tổng hợp $n nhân viên"); // ngày lỗi quẹt thẻ = không đi làm (KL), không thông báo riêng
}

/** Khóa / mở khóa kỳ công */
function SetTimesheetPeriodLock($year, $month, $lock, $by = '') {
    global $db;
    $year = (int)$year; $month = (int)$month; $lock = $lock ? 1 : 0; $byEsc = DB_escape_string($by);
    DB_query("INSERT INTO tbl_timesheet_period_lock (period_year,period_month,locked,locked_at,locked_by)
              VALUES ($year,$month,$lock,NOW(),'$byEsc')
              ON DUPLICATE KEY UPDATE locked=$lock, locked_at=NOW(), locked_by='$byEsc'", $db);
    DB_query("UPDATE tbl_monthly_timesheet_summary SET status='" . ($lock ? 'LOCKED' : 'DRAFT') . "', updated_at=NOW(), updated_by='$byEsc'
              WHERE period_year=$year AND period_month=$month", $db);
}
