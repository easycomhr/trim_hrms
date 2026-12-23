<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

/**
 * Đảm bảo bảng tbl_timesheet_summary luôn tồn tại trong Database
 */
function ensureTimesheetSummaryTable($db)
{
    $sqlCreate = "
    CREATE TABLE IF NOT EXISTS `tbl_timesheet_summary` (
      `id` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'Khóa chính tự tăng',
      `salaryperiodid` INT(11) DEFAULT NULL COMMENT 'ID kỳ lương (tblsalaryperiods.salaryperiodid)',
      `ofyear` SMALLINT(6) NOT NULL COMMENT 'Năm tổng hợp công (VD: 2026)',
      `ofmonth` TINYINT(4) NOT NULL COMMENT 'Tháng tổng hợp công (1..12)',
      `fromdate` DATE DEFAULT NULL COMMENT 'Từ ngày của kỳ công',
      `todate` DATE DEFAULT NULL COMMENT 'Đến ngày của kỳ công',
      `userid` VARCHAR(20) NOT NULL COMMENT 'Col E (5): Mã NV',
      `realname` VARCHAR(100) DEFAULT NULL COMMENT 'Col F (6): Họ và tên',
      `birthday` DATE DEFAULT NULL COMMENT 'Col G (7): Ngày sinh',
      `sex` VARCHAR(10) DEFAULT NULL COMMENT 'Col H (8): Giới tính',
      `join_date` DATE DEFAULT NULL COMMENT 'Col I (9): Ngày bắt đầu vào làm',
      `contract_date` DATE DEFAULT NULL COMMENT 'Col J (10): Ngày ký HĐ',
      `departmentid` INT(11) DEFAULT NULL COMMENT 'ID Bộ phận',
      `department_name` VARCHAR(100) DEFAULT NULL COMMENT 'Col K (11): Tên Bộ phận',
      `positionid` INT(11) DEFAULT NULL COMMENT 'ID Chức vụ',
      `position_name` VARCHAR(100) DEFAULT NULL COMMENT 'Col L (10): Tên Chức vụ',
      `tax_code` VARCHAR(30) DEFAULT NULL COMMENT 'Col M (11): MST TNCN',
      `social_insurance_no` VARCHAR(30) DEFAULT NULL COMMENT 'Col N (12): Số BHXH',
      `bank_account` VARCHAR(50) DEFAULT NULL COMMENT 'Col O (11): Số tài khoản NH',
      `acc_code` VARCHAR(20) DEFAULT NULL COMMENT 'Col B (2): Tài khoản hạch toán',
      `total_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DM (45): Tổng ngày công trong tháng',
      `unpaid_personal_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DN (46): Việc cá nhân / Nghỉ việc (KL)',
      `maternity_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DO (47): Thai sản (TS)',
      `postpartum_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DP (46): Nghỉ dưỡng sức sau sinh (DS)',
      `sick_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DQ (47): Phép bệnh (PB)',
      `total_unpaid_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DR (48): Tổng nghỉ KL+TS+PB',
      `holiday_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DS (48): Phép lễ hưởng lương (PL)',
      `annual_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DT (48): Phép năm (PN)',
      `women_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DU (49): Phép phụ nữ (PPN)',
      `wedding_funeral_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DV (49): PC/PT hưởng lương',
      `paid_saturday_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DW (49): T7 hưởng lương',
      `total_paid_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DX (50): Tổng ngày nghỉ hưởng lương',
      `normal_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DY (50): HC đủ 8h',
      `under_8h_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DZ (50): Dưới 8h',
      `night_shift_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col EA (51): Ca đêm',
      `total_actual_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col EB (51): Tổng ngày công thực tế',
      `work_weekend_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EC (51): Làm việc ngày nghỉ T7, CN 200%',
      `work_holiday_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ED (52): Làm việc ngày Lễ 200%',
      `ot_normal_150_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EE (52): Tăng ca ngày thường 150%',
      `ot_sunday_300_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EF (52): Tăng ca ngày Chủ Nhật 300%',
      `ot_holiday_300_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EG (53): Tăng ca ngày Lễ 300%',
      `night_shift_30_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EH (53): Phụ cấp ca đêm 30%',
      `ot_night_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EI (53): Tăng ca ca đêm 200%',
      `ot_night_sunday_270_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EJ (54): Tăng ca ca đêm CN 270%',
      `ot_night_holiday_390_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EK (54): Tăng ca ca đêm Lễ 390%',
      `total_ot_meals` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EL (54): Tổng phần cơm tăng ca',
      `ot_meals_normal` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EM (55): Cơm tăng ca',
      `ot_meals_weekend_holiday` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EN (55): Cơm ngày nghỉ T7, CN / Lễ',
      `ot_meals_adjustment` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EO (55): Điều chỉnh cơm',
      `weekend_transport_days` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EP (56): Xăng ngày nghỉ',
      `annual_leave_remain` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EQ (56): Phép năm còn lại cuối tháng',
      `women_leave_remain_days` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ER (57): Ngày phép PPN còn lại cuối tháng',
      `women_leave_remain_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ES (58): Giờ phép PPN còn lại cuối tháng',
      `diligence_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Col ET (59): Chuyên cần (1: Đạt, 0: Không)',
      `signature` VARCHAR(100) DEFAULT NULL COMMENT 'Col EU (60): Kí tên',
      `note` VARCHAR(255) DEFAULT NULL COMMENT 'Col EV (61): Ghi chú',
      `is_locked` TINYINT(1) NOT NULL DEFAULT '0',
      `updated_by` VARCHAR(20) DEFAULT NULL,
      `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uk_period_user` (`ofyear`, `ofmonth`, `userid`),
      KEY `idx_salaryperiod` (`salaryperiodid`),
      KEY `idx_department` (`departmentid`),
      KEY `idx_userid` (`userid`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    DB_query($sqlCreate, $db);
}

ensureTimesheetSummaryTable($db);

if ($action == 'period') {
    $rows = array();
    $sql = "SELECT * FROM tblsalaryperiods ORDER BY fromdate DESC";
    $result = DB_query($sql, $db);
    while ($row = DB_fetch_array($result)) {
        $rows[] = array(
            'id'                 => (int)$row['salaryperiodid'],
            'salaryperiodname'   => $row['salaryperiodname'],
            'fromdate'           => $row['fromdate'],
            'todate'             => $row['todate'],
            'standardworkingday' => $row['standardworkingday'],
            'is_lock'            => (int)$row['is_lock'],
        );
    }
    echo json_encode(array('success' => true, 'results' => count($rows), 'rows' => $rows));
    exit();
}

if ($action == 'department') {
    $rows = array(array('id' => '', 'departmentname' => 'All'));
    $sql = "SELECT * FROM tbldepartments ORDER BY departmentname";
    $result = DB_query($sql, $db);
    while ($row = DB_fetch_array($result)) {
        $rows[] = array(
            'id'             => (int)$row['departmentid'],
            'departmentname' => $row['departmentname'],
        );
    }
    echo json_encode(array('success' => true, 'rows' => $rows));
    exit();
}

if ($action == 'get') {
    $salPeriodId  = isset($_REQUEST['SalaryPeriodID']) ? (int)$_REQUEST['SalaryPeriodID'] : 0;
    $fromDate     = isset($_REQUEST['FromDate']) ? trim($_REQUEST['FromDate']) : '';
    $toDate       = isset($_REQUEST['ToDate']) ? trim($_REQUEST['ToDate']) : '';
    $processBy    = isset($_REQUEST['ProcessBy']) ? trim($_REQUEST['ProcessBy']) : 'All';
    $employeeID   = isset($_REQUEST['ID']) ? trim($_REQUEST['ID']) : '';
    $departmentID = isset($_REQUEST['DepartmentID']) ? trim($_REQUEST['DepartmentID']) : '';

    $ofMonth = 0;
    $ofYear  = 0;

    if ($salPeriodId > 0) {
        $resP = DB_query("SELECT MONTH(todate) AS m, YEAR(todate) AS y FROM tblsalaryperiods WHERE salaryperiodid = $salPeriodId", $db);
        if ($rowP = DB_fetch_array($resP)) {
            $ofMonth = (int)$rowP['m'];
            $ofYear  = (int)$rowP['y'];
        }
    }
    if (($ofMonth == 0 || $ofYear == 0) && !empty($toDate)) {
        $ts = strtotime($toDate);
        if ($ts) {
            $ofMonth = (int)date('n', $ts);
            $ofYear  = (int)date('Y', $ts);
        }
    }

    $where = " WHERE 1=1 ";
    if ($ofYear > 0 && $ofMonth > 0) {
        $where .= " AND s.ofyear = $ofYear AND s.ofmonth = $ofMonth ";
    }
    if ($processBy == 'Employee' && $employeeID !== '') {
        $empEsc = DB_escape_string($employeeID);
        $where .= " AND s.userid = '$empEsc' ";
    } elseif ($processBy == 'Department' && $departmentID !== '') {
        $deptEsc = (int)$departmentID;
        $where .= " AND s.departmentid = $deptEsc ";
    }

    $sql = "SELECT s.* FROM tbl_timesheet_summary s $where ORDER BY s.userid ASC";
    $result = DB_query($sql, $db);
    $rows = array();
    while ($row = DB_fetch_array($result)) {
        $rows[] = array(
            'id'                        => (int)$row['id'],
            'salaryperiodid'            => (int)$row['salaryperiodid'],
            'ofyear'                    => (int)$row['ofyear'],
            'ofmonth'                   => (int)$row['ofmonth'],
            'fromdate'                  => $row['fromdate'],
            'todate'                    => $row['todate'],
            'userid'                    => $row['userid'],
            'realname'                  => $row['realname'],
            'birthday'                  => ($row['birthday'] && $row['birthday'] != '0000-00-00') ? date('d/m/Y', strtotime($row['birthday'])) : '',
            'sex'                       => $row['sex'],
            'join_date'                 => ($row['join_date'] && $row['join_date'] != '0000-00-00') ? date('d/m/Y', strtotime($row['join_date'])) : '',
            'contract_date'             => ($row['contract_date'] && $row['contract_date'] != '0000-00-00') ? date('d/m/Y', strtotime($row['contract_date'])) : '',
            'departmentid'              => (int)$row['departmentid'],
            'department_name'           => $row['department_name'],
            'positionid'                => (int)$row['positionid'],
            'position_name'             => $row['position_name'],
            'tax_code'                  => $row['tax_code'],
            'social_insurance_no'       => $row['social_insurance_no'],
            'bank_account'              => $row['bank_account'],
            'acc_code'                  => $row['acc_code'],
            'total_work_days'           => (float)$row['total_work_days'],
            'unpaid_personal_leave'     => (float)$row['unpaid_personal_leave'],
            'maternity_leave'           => (float)$row['maternity_leave'],
            'postpartum_leave'          => (float)$row['postpartum_leave'],
            'sick_leave'                => (float)$row['sick_leave'],
            'total_unpaid_leave'        => (float)$row['total_unpaid_leave'],
            'holiday_leave'             => (float)$row['holiday_leave'],
            'annual_leave'              => (float)$row['annual_leave'],
            'women_leave'               => (float)$row['women_leave'],
            'wedding_funeral_leave'     => (float)$row['wedding_funeral_leave'],
            'paid_saturday_leave'       => (float)$row['paid_saturday_leave'],
            'total_paid_leave'          => (float)$row['total_paid_leave'],
            'normal_work_days'          => (float)$row['normal_work_days'],
            'under_8h_work_days'        => (float)$row['under_8h_work_days'],
            'night_shift_days'          => (float)$row['night_shift_days'],
            'total_actual_work_days'    => (float)$row['total_actual_work_days'],
            'work_weekend_200_hours'    => (float)$row['work_weekend_200_hours'],
            'work_holiday_200_hours'    => (float)$row['work_holiday_200_hours'],
            'ot_normal_150_hours'       => (float)$row['ot_normal_150_hours'],
            'ot_sunday_300_hours'       => (float)$row['ot_sunday_300_hours'],
            'ot_holiday_300_hours'      => (float)$row['ot_holiday_300_hours'],
            'night_shift_30_hours'      => (float)$row['night_shift_30_hours'],
            'ot_night_200_hours'        => (float)$row['ot_night_200_hours'],
            'ot_night_sunday_270_hours' => (float)$row['ot_night_sunday_270_hours'],
            'ot_night_holiday_390_hours'=> (float)$row['ot_night_holiday_390_hours'],
            'total_ot_meals'            => (float)$row['total_ot_meals'],
            'ot_meals_normal'           => (float)$row['ot_meals_normal'],
            'ot_meals_weekend_holiday'  => (float)$row['ot_meals_weekend_holiday'],
            'ot_meals_adjustment'       => (float)$row['ot_meals_adjustment'],
            'weekend_transport_days'    => (float)$row['weekend_transport_days'],
            'annual_leave_remain'       => (float)$row['annual_leave_remain'],
            'women_leave_remain_days'   => (float)$row['women_leave_remain_days'],
            'women_leave_remain_hours'  => (float)$row['women_leave_remain_hours'],
            'diligence_status'          => (int)$row['diligence_status'],
            'signature'                 => $row['signature'],
            'note'                      => $row['note'],
        );
    }

    echo json_encode(array(
        'success' => true,
        'results' => count($rows),
        'rows'    => $rows,
    ));
    exit();
}

if ($action == 'update_field') {
    $id    = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
    $field = isset($_REQUEST['field']) ? trim($_REQUEST['field']) : '';
    $value = isset($_REQUEST['value']) ? $_REQUEST['value'] : '';

    $allowedFields = array(
        'unpaid_personal_leave', 'maternity_leave', 'postpartum_leave', 'sick_leave',
        'holiday_leave', 'annual_leave', 'women_leave', 'wedding_funeral_leave', 'paid_saturday_leave',
        'normal_work_days', 'under_8h_work_days', 'night_shift_days',
        'work_weekend_200_hours', 'work_holiday_200_hours', 'ot_normal_150_hours', 'ot_sunday_300_hours',
        'ot_holiday_300_hours', 'night_shift_30_hours', 'ot_night_200_hours', 'ot_night_sunday_270_hours', 'ot_night_holiday_390_hours',
        'ot_meals_normal', 'ot_meals_weekend_holiday', 'ot_meals_adjustment', 'weekend_transport_days',
        'annual_leave_remain', 'women_leave_remain_days', 'women_leave_remain_hours',
        'diligence_status', 'signature', 'note'
    );

    if ($id <= 0 || !in_array($field, $allowedFields, true)) {
        echo json_encode(array('success' => false, 'message' => 'Invalid field or ID'));
        exit();
    }

    $valEsc = DB_escape_string($value);
    $userEsc = isset($_SESSION['UserID']) ? DB_escape_string($_SESSION['UserID']) : '';

    DB_query("UPDATE tbl_timesheet_summary SET `$field` = '$valEsc', updated_by = '$userEsc' WHERE id = $id", $db);

    // Tự động tính lại các cột tổng phụ thuộc (DR, DX, EB, DM, EL)
    $sqlRecalc = "
        UPDATE tbl_timesheet_summary
        SET
            total_unpaid_leave = unpaid_personal_leave + maternity_leave + postpartum_leave + sick_leave,
            total_paid_leave = holiday_leave + annual_leave + women_leave + wedding_funeral_leave + paid_saturday_leave,
            total_actual_work_days = normal_work_days + under_8h_work_days + night_shift_days,
            total_work_days = (holiday_leave + annual_leave + women_leave + wedding_funeral_leave + paid_saturday_leave)
                            + (normal_work_days + under_8h_work_days + night_shift_days),
            total_ot_meals = ot_meals_normal + ot_meals_weekend_holiday + ot_meals_adjustment
        WHERE id = $id
    ";
    DB_query($sqlRecalc, $db);

    $resRow = DB_query("SELECT * FROM tbl_timesheet_summary WHERE id = $id", $db);
    $updatedRow = DB_fetch_array($resRow);

    echo json_encode(array(
        'success' => true,
        'row'     => array(
            'total_unpaid_leave'     => (float)$updatedRow['total_unpaid_leave'],
            'total_paid_leave'       => (float)$updatedRow['total_paid_leave'],
            'total_actual_work_days' => (float)$updatedRow['total_actual_work_days'],
            'total_work_days'        => (float)$updatedRow['total_work_days'],
            'total_ot_meals'         => (float)$updatedRow['total_ot_meals'],
        )
    ));
    exit();
}

if ($action == 'process') {
    $salPeriodId  = isset($_REQUEST['SalaryPeriodID']) ? (int)$_REQUEST['SalaryPeriodID'] : 0;
    $fromDate     = isset($_REQUEST['FromDate']) ? trim($_REQUEST['FromDate']) : '';
    $toDate       = isset($_REQUEST['ToDate']) ? trim($_REQUEST['ToDate']) : '';
    $processBy    = isset($_REQUEST['ProcessBy']) ? trim($_REQUEST['ProcessBy']) : 'All';
    $employeeID   = isset($_REQUEST['ID']) ? trim($_REQUEST['ID']) : '';
    $departmentID = isset($_REQUEST['DepartmentID']) ? trim($_REQUEST['DepartmentID']) : '';
    $syncFinal    = (isset($_REQUEST['sync_final_timesheet']) && $_REQUEST['sync_final_timesheet'] == 'true');
    $recalcLeave  = (isset($_REQUEST['recalc_leave_remain']) && $_REQUEST['recalc_leave_remain'] == 'true');

    if ($salPeriodId > 0 && (empty($fromDate) || empty($toDate))) {
        $resP = DB_query("SELECT fromdate, todate FROM tblsalaryperiods WHERE salaryperiodid = $salPeriodId", $db);
        if ($rowP = DB_fetch_array($resP)) {
            $fromDate = $rowP['fromdate'];
            $toDate   = $rowP['todate'];
        }
    }

    if (empty($fromDate) || empty($toDate)) {
        echo json_encode(array('success' => false, 'message' => 'Vui lòng chọn khoảng ngày FromDate - ToDate.'));
        exit();
    }

    $ofMonth = (int)date('n', strtotime($toDate));
    $ofYear  = (int)date('Y', strtotime($toDate));

    if ($salPeriodId <= 0) {
        $resP = DB_query("SELECT salaryperiodid FROM tblsalaryperiods WHERE MONTH(todate) = $ofMonth AND YEAR(todate) = $ofYear LIMIT 1", $db);
        if ($rowP = DB_fetch_array($resP)) {
            $salPeriodId = (int)$rowP['salaryperiodid'];
        }
    }

    // 1. Lấy danh sách ca ngày nghỉ và ca đêm
    $dayOffShifts = array();
    $nightShifts  = array();
    $resShifts = DB_query("SELECT shiftid, dayoff, nightshift, workstart, workend FROM tblworkshifts", $db);
    while ($rShift = DB_fetch_array($resShifts)) {
        if ((int)$rShift['dayoff'] === 1) {
            $dayOffShifts[(int)$rShift['shiftid']] = true;
        }
        // Ca đêm thật phải qua nửa đêm (giờ ra < giờ vào); tránh cờ nightshift đặt nhầm cho ca hành chính
        if ((int)$rShift['nightshift'] === 1 && (int)$rShift['dayoff'] === 0 && $rShift['workend'] < $rShift['workstart']) {
            $nightShifts[(int)$rShift['shiftid']] = true;
        }
    }

    // 2. Lấy danh sách ngày lễ và ngày nghỉ Thứ 7 hưởng lương (overtimeid = 9)
    $holidaysNormal   = array();
    $holidaysSaturday = array();
    $resHol = DB_query("SELECT holidaydate, overtimeid FROM tblholidays WHERE holidaydate BETWEEN '$fromDate' AND '$toDate'", $db);
    while ($rHol = DB_fetch_array($resHol)) {
        if ((int)$rHol['overtimeid'] === 9) {
            $holidaysSaturday[$rHol['holidaydate']] = true;
        } else {
            $holidaysNormal[$rHol['holidaydate']] = true;
        }
    }

    // 3. Lấy danh sách nhân viên cần tổng hợp
    $whereUser = " WHERE us.sys = 0 AND us.is_foreigner = 0 AND (us.terminatedate = '0000-00-00' OR us.terminatedate >= '$fromDate') AND us.probationstart <= '$toDate' ";
    if ($processBy == 'Employee' && $employeeID !== '') {
        $empEsc = DB_escape_string($employeeID);
        $whereUser .= " AND us.userid = '$empEsc' ";
    } elseif ($processBy == 'Department' && $departmentID !== '') {
        $deptEsc = (int)$departmentID;
        $whereUser .= " AND us.departmentid = $deptEsc ";
    }

    $sqlUsers = "
        SELECT
            us.*,
            dp.departmentname,
            cp.companypositionid AS pos_id,
            cp.companyposition AS pos_name,
            lc.contractstartday
        FROM tblusers us
        LEFT JOIN tbldepartments dp ON dp.departmentid = us.departmentid
        LEFT JOIN (
            SELECT ep1.userid, ep1.companypositionid
            FROM tblemployeepositions ep1
            INNER JOIN (
                SELECT userid, MAX(effecteddate) AS max_date
                FROM tblemployeepositions
                GROUP BY userid
            ) ep2 ON ep1.userid = ep2.userid AND ep1.effecteddate = ep2.max_date
        ) ep ON ep.userid = us.userid
        LEFT JOIN tblcompanypositions cp ON cp.companypositionid = ep.companypositionid
        LEFT JOIN (
            SELECT userid, MAX(contractstartday) AS contractstartday
            FROM tbllabourcontracts
            GROUP BY userid
        ) lc ON lc.userid = us.userid
        $whereUser
        ORDER BY us.userid ASC
    ";
    $listUsers = BaseService::getList($sqlUsers);

    // 4. Lấy dữ liệu nghỉ phép đã duyệt trong kỳ
    $sqlLeaves = "
        SELECT ul.*, lt.paidrate, lt.leavetype
        FROM tbluserleaves ul
        LEFT JOIN tblleavetypes lt ON lt.leavetypeid = ul.leavetypeid
        WHERE ul.leavedate BETWEEN '$fromDate' AND '$toDate'
          AND ul.approved = 1
    ";
    $listLeaves = BaseService::getList($sqlLeaves);
    $leavesByUser = array();
    foreach ($listLeaves as $lv) {
        $leavesByUser[$lv['userid']][] = $lv;
    }

    // 5. Lấy dữ liệu giờ công trong kỳ
    $sqlWorkHours = "
        SELECT *
        FROM tbluserworkhours
        WHERE dateworked BETWEEN '$fromDate' AND '$toDate'
    ";
    $listWorkHours = BaseService::getList($sqlWorkHours);
    $workHoursByUser = array();
    foreach ($listWorkHours as $wh) {
        $workHoursByUser[$wh['userid']][] = $wh;
    }

    // 6. Lấy dữ liệu tăng ca trong kỳ
    $sqlOvertimes = "
        SELECT *
        FROM tblovertimelist
        WHERE otdate BETWEEN '$fromDate' AND '$toDate'
    ";
    $listOvertimes = BaseService::getList($sqlOvertimes);
    $overtimesByUser = array();
    foreach ($listOvertimes as $ot) {
        $overtimesByUser[$ot['userid']][] = $ot;
    }

    // 7. Lấy dữ liệu phép năm & phép phụ nữ còn lại
    $annualRemainMap = BaseService::pluck("SELECT userid, remain FROM annual_leaves WHERE of_year = '$ofYear'", 'remain', 'userid');
    $tblAnnualRemainMap = BaseService::pluck("SELECT userid, annual_remain FROM tblannualleaves WHERE ofyear = '$ofYear'", 'annual_remain', 'userid');
    $womenRemainMap  = BaseService::pluck("SELECT userid, remain FROM women_annual_leaves WHERE of_year = '$ofYear'", 'remain', 'userid');

    $updatedBy = isset($_SESSION['UserID']) ? DB_escape_string($_SESSION['UserID']) : 'admin';
    $processedCount = 0;

    foreach ($listUsers as $user) {
        $uid = $user['userid'];

        // Khởi tạo các chỉ tiêu theo đúng 7 nhóm cột trên ảnh
        $unpaidPersonalLeave = 0.0; // DN (KL)
        $maternityLeave      = 0.0; // DO (TS)
        $postpartumLeave     = 0.0; // DP (DS)
        $sickLeave           = 0.0; // DQ (PB)

        $holidayLeave        = 0.0; // DS (PL)
        $annualLeave         = 0.0; // DT (PN)
        $womenLeave          = 0.0; // DU (PPN)
        $weddingFuneralLeave = 0.0; // DV (PC/PT)
        $paidSaturdayLeave   = 0.0; // DW (T7)

        $normalWorkDays      = 0.0; // DY (HC)
        $under8hWorkDays     = 0.0; // DZ (Dưới 8h)
        $nightShiftDays      = 0.0; // EA (Ca đêm)

        $workWeekend200Hours    = 0.0; // EC
        $workHoliday200Hours    = 0.0; // ED
        $otNormal150Hours       = 0.0; // EE
        $otSunday300Hours       = 0.0; // EF
        $otHoliday300Hours      = 0.0; // EG
        $nightShift30Hours      = 0.0; // EH
        $otNight200Hours        = 0.0; // EI
        $otNightSunday270Hours  = 0.0; // EJ
        $otNightHoliday390Hours = 0.0; // EK

        $otMealsNormal         = 0.0; // EM
        $otMealsWeekendHoliday = 0.0; // EN
        $otMealsAdjustment     = 0.0; // EO
        $weekendTransportDays  = 0.0; // EP

        // Tổng hợp ngày nghỉ từ tbluserleaves (quy đổi giờ -> ngày / 8)
        $leaveHoursByDate = array();
        $userLeaves = isset($leavesByUser[$uid]) ? $leavesByUser[$uid] : array();
        foreach ($userLeaves as $lv) {
            $lDate   = $lv['leavedate'];
            $lTypeId = (int)$lv['leavetypeid'];
            $lHours  = (float)$lv['leaveamount'];
            $lDays   = $lHours / 8.0;
            $lName   = mb_strtolower((string)$lv['leavetype'], 'UTF-8');

            if (!isset($leaveHoursByDate[$lDate])) {
                $leaveHoursByDate[$lDate] = 0.0;
            }
            $leaveHoursByDate[$lDate] += $lHours;

            if ($lTypeId === 1) {
                $annualLeave += $lDays;
            } elseif ($lTypeId === 20) {
                $womenLeave += $lDays;
            } elseif ($lTypeId === 9 || $lTypeId === 11) {
                $weddingFuneralLeave += $lDays;
            } elseif ($lTypeId === 24) {
                $paidSaturdayLeave += $lDays;
            } elseif ($lTypeId === 22 || $lTypeId === 23) {
                $holidayLeave += $lDays;
            } elseif ($lTypeId === 25 || strpos($lName, 'bệnh') !== false || strpos($lName, 'ốm') !== false) {
                $sickLeave += $lDays;
            } elseif (strpos($lName, 'thai sản') !== false) {
                $maternityLeave += $lDays;
            } elseif (strpos($lName, 'dưỡng sức') !== false) {
                $postpartumLeave += $lDays;
            } elseif ((int)$lv['paidrate'] === 0 || $lTypeId === 3 || $lTypeId === 4) {
                $unpaidPersonalLeave += $lDays;
            } else {
                $holidayLeave += $lDays;
            }
        }

        // Cộng ngày nghỉ Thứ 7 hưởng lương từ tblholidays (overtimeid = 9) nếu chưa có trong tbluserleaves
        if ($paidSaturdayLeave == 0 && count($holidaysSaturday) > 0) {
            $paidSaturdayLeave += count($holidaysSaturday);
        }

        // Cộng ngày lễ hưởng lương từ tblholidays
        foreach ($holidaysNormal as $hDate => $_true) {
            $dow = (int)date('w', strtotime($hDate));
            if ($dow !== 0) { // Không phải Chủ nhật
                $holidayLeave += 1.0;
            }
        }

        // Tổng hợp giờ công thực tế & phần cơm từ tbluserworkhours
        $userWHs = isset($workHoursByUser[$uid]) ? $workHoursByUser[$uid] : array();
        foreach ($userWHs as $wh) {
            $dWorked = $wh['dateworked'];
            $shiftId = (int)$wh['shiftid'];
            $hasInOut = (
                !empty($wh['fromdatetime']) && $wh['fromdatetime'] != '0000-00-00 00:00:00' &&
                !empty($wh['todatetime']) && $wh['todatetime'] != '0000-00-00 00:00:00' &&
                $wh['fromdatetime'] != $wh['todatetime']
            );

            $isHoliday = isset($holidaysNormal[$dWorked]);
            $isDayOffShift = isset($dayOffShifts[$shiftId]);
            $isNightShift = isset($nightShifts[$shiftId]);

            if ((int)$wh['is_meal'] === 1) {
                if ($isHoliday || $isDayOffShift) {
                    $otMealsWeekendHoliday += 1.0;
                } else {
                    $otMealsNormal += 1.0;
                }
            }

            if (!$hasInOut) {
                continue;
            }

            if ($isHoliday || $isDayOffShift) {
                $weekendTransportDays += 1.0;
                continue;
            }

            $leaveHoursToday = isset($leaveHoursByDate[$dWorked]) ? $leaveHoursByDate[$dWorked] : 0.0;
            if ($leaveHoursToday >= 8.0) {
                continue;
            }

            if ($isNightShift) {
                if ($leaveHoursToday > 0) {
                    $under8hWorkDays += max(0.0, (8.0 - $leaveHoursToday) / 8.0);
                } else {
                    $nightShiftDays += 1.0;
                }
            } else {
                if ($leaveHoursToday > 0) {
                    $under8hWorkDays += max(0.0, (8.0 - $leaveHoursToday) / 8.0);
                } else {
                    $normalWorkDays += 1.0;
                }
            }
        }

        // Tổng hợp giờ tăng ca từ tblovertimelist
        $userOTs = isset($overtimesByUser[$uid]) ? $overtimesByUser[$uid] : array();
        foreach ($userOTs as $ot) {
            $otHours = (float)$ot['totalovertime'];
            $otType  = (int)$ot['overtimelatetypeid'];
            $ot30    = (float)$ot['overtime_30'];

            if ($ot30 > 0) {
                $nightShift30Hours += $ot30;
            }

            if ($otHours <= 0) {
                continue;
            }

            if ($otType === 1) {
                $otNormal150Hours += $otHours;
            } elseif ($otType === 3) {
                $workWeekend200Hours += $otHours;
            } elseif ($otType === 5) {
                if (isset($holidaysNormal[$ot['otdate']])) {
                    $otHoliday300Hours += $otHours;
                } else {
                    $otSunday300Hours += $otHours;
                }
            } elseif ($otType === 6) {
                $otNight200Hours += $otHours;
            } elseif ($otType === 7) {
                $otNightSunday270Hours += $otHours;
            } elseif ($otType === 8) {
                $otNightHoliday390Hours += $otHours;
            }
        }

        // Tính các cột Tổng theo đúng công thức Excel Sheet 4
        $totalUnpaidLeave    = $unpaidPersonalLeave + $maternityLeave + $postpartumLeave + $sickLeave;
        $totalPaidLeave      = $holidayLeave + $annualLeave + $womenLeave + $weddingFuneralLeave + $paidSaturdayLeave;
        $totalActualWorkDays = $normalWorkDays + $under8hWorkDays + $nightShiftDays;
        $totalWorkDays       = $totalPaidLeave + $totalActualWorkDays;
        $totalOtMeals        = $otMealsNormal + $otMealsWeekendHoliday + $otMealsAdjustment;

        // Phép năm còn lại (EQ)
        $annualRemain = 0.0;
        if (isset($annualRemainMap[$uid])) {
            $annualRemain = (float)$annualRemainMap[$uid];
        } elseif (isset($tblAnnualRemainMap[$uid])) {
            $annualRemain = (float)$tblAnnualRemainMap[$uid];
        }

        // Phép phụ nữ còn lại (ER: Ngày bội số 0.5, ES: Giờ lẻ < 4h) theo đúng công thức Sheet 5 'PHEP PHU NU'
        $womenRemainDays  = 0.0;
        $womenRemainHours = 0.0;
        if ((int)$user['sex'] === 0) { // Nữ
            $rawWomenRemain = isset($womenRemainMap[$uid]) ? (float)$womenRemainMap[$uid] : 0.0;
            // Nếu women_annual_leaves lưu theo đơn vị ngày (ví dụ 0.75 ngày = 6 giờ) hoặc giờ
            $totalWomenHours = ($rawWomenRemain <= 5.0 && fmod($rawWomenRemain, 0.5) != 0.0) ? ($rawWomenRemain * 8.0) : $rawWomenRemain;
            if ($totalWomenHours >= 4.0) {
                $womenRemainDays  = floor($totalWomenHours / 4.0) * 0.5;
                $womenRemainHours = max(0.0, $totalWomenHours - ($womenRemainDays * 8.0));
            } else {
                $womenRemainDays  = 0.0;
                $womenRemainHours = max(0.0, $totalWomenHours);
            }
        }

        // Chuyên cần (ET): 1 nếu không nghỉ không lương/phép bệnh và thuộc khối hưởng chuyên cần
        $diligenceStatus = ($totalUnpaidLeave == 0 && (int)$user['is_office'] === 0) ? 1 : 0;

        // Thông tin hành chính
        $sexLabel     = ((int)$user['sex'] === 0) ? 'Nữ' : 'Nam';
        $birthDate    = (!empty($user['birthdate']) && $user['birthdate'] != '0000-00-00') ? $user['birthdate'] : null;
        $joinDate     = (!empty($user['probationstart']) && $user['probationstart'] != '0000-00-00') ? $user['probationstart'] : ((!empty($user['joindate']) && $user['joindate'] != '0000-00-00') ? $user['joindate'] : null);
        $contractDate = (!empty($user['contractstartday']) && $user['contractstartday'] != '0000-00-00') ? $user['contractstartday'] : ((!empty($user['hiredate']) && $user['hiredate'] != '0000-00-00') ? $user['hiredate'] : $joinDate);
        $deptId       = (int)$user['departmentid'];
        $deptName     = isset($user['departmentname']) ? $user['departmentname'] : '';
        $posId        = isset($user['pos_id']) ? (int)$user['pos_id'] : 0;
        $posName      = isset($user['pos_name']) ? $user['pos_name'] : '';
        $taxCode      = isset($user['taxcode']) ? $user['taxcode'] : '';
        $insNo        = isset($user['insurancenumber']) ? $user['insurancenumber'] : '';
        $bankAcc      = isset($user['bankaccountnumber']) ? $user['bankaccountnumber'] : '';
        $accCode      = !empty($user['acc_code']) ? $user['acc_code'] : (isset($user['dept_acc_code']) ? $user['dept_acc_code'] : '');

        $uidEsc      = DB_escape_string($uid);
        $nameEsc     = DB_escape_string($user['realname']);
        $sexEsc      = DB_escape_string($sexLabel);
        $deptNameEsc = DB_escape_string($deptName);
        $posNameEsc  = DB_escape_string($posName);
        $taxEsc      = DB_escape_string($taxCode);
        $insEsc      = DB_escape_string($insNo);
        $bankEsc     = DB_escape_string($bankAcc);
        $accEsc      = DB_escape_string($accCode);
        $birthSql    = $birthDate ? "'$birthDate'" : "NULL";
        $joinSql     = $joinDate ? "'$joinDate'" : "NULL";
        $contractSql = $contractDate ? "'$contractDate'" : "NULL";

        $sqlUpsert = "
            INSERT INTO tbl_timesheet_summary (
                salaryperiodid, ofyear, ofmonth, fromdate, todate,
                userid, realname, birthday, sex, join_date, contract_date,
                departmentid, department_name, positionid, position_name,
                tax_code, social_insurance_no, bank_account, acc_code,
                total_work_days,
                unpaid_personal_leave, maternity_leave, postpartum_leave, sick_leave, total_unpaid_leave,
                holiday_leave, annual_leave, women_leave, wedding_funeral_leave, paid_saturday_leave, total_paid_leave,
                normal_work_days, under_8h_work_days, night_shift_days, total_actual_work_days,
                work_weekend_200_hours, work_holiday_200_hours, ot_normal_150_hours, ot_sunday_300_hours,
                ot_holiday_300_hours, night_shift_30_hours, ot_night_200_hours, ot_night_sunday_270_hours, ot_night_holiday_390_hours,
                total_ot_meals, ot_meals_normal, ot_meals_weekend_holiday, ot_meals_adjustment, weekend_transport_days,
                annual_leave_remain, women_leave_remain_days, women_leave_remain_hours,
                diligence_status, updated_by
            ) VALUES (
                $salPeriodId, $ofYear, $ofMonth, '$fromDate', '$toDate',
                '$uidEsc', '$nameEsc', $birthSql, '$sexEsc', $joinSql, $contractSql,
                $deptId, '$deptNameEsc', $posId, '$posNameEsc',
                '$taxEsc', '$insEsc', '$bankEsc', '$accEsc',
                $totalWorkDays,
                $unpaidPersonalLeave, $maternityLeave, $postpartumLeave, $sickLeave, $totalUnpaidLeave,
                $holidayLeave, $annualLeave, $womenLeave, $weddingFuneralLeave, $paidSaturdayLeave, $totalPaidLeave,
                $normalWorkDays, $under8hWorkDays, $nightShiftDays, $totalActualWorkDays,
                $workWeekend200Hours, $workHoliday200Hours, $otNormal150Hours, $otSunday300Hours,
                $otHoliday300Hours, $nightShift30Hours, $otNight200Hours, $otNightSunday270Hours, $otNightHoliday390Hours,
                $totalOtMeals, $otMealsNormal, $otMealsWeekendHoliday, $otMealsAdjustment, $weekendTransportDays,
                $annualRemain, $womenRemainDays, $womenRemainHours,
                $diligenceStatus, '$updatedBy'
            )
            ON DUPLICATE KEY UPDATE
                salaryperiodid = VALUES(salaryperiodid),
                fromdate = VALUES(fromdate),
                todate = VALUES(todate),
                realname = VALUES(realname),
                birthday = VALUES(birthday),
                sex = VALUES(sex),
                join_date = VALUES(join_date),
                contract_date = VALUES(contract_date),
                departmentid = VALUES(departmentid),
                department_name = VALUES(department_name),
                positionid = VALUES(positionid),
                position_name = VALUES(position_name),
                tax_code = VALUES(tax_code),
                social_insurance_no = VALUES(social_insurance_no),
                bank_account = VALUES(bank_account),
                acc_code = VALUES(acc_code),
                total_work_days = VALUES(total_work_days),
                unpaid_personal_leave = VALUES(unpaid_personal_leave),
                maternity_leave = VALUES(maternity_leave),
                postpartum_leave = VALUES(postpartum_leave),
                sick_leave = VALUES(sick_leave),
                total_unpaid_leave = VALUES(total_unpaid_leave),
                holiday_leave = VALUES(holiday_leave),
                annual_leave = VALUES(annual_leave),
                women_leave = VALUES(women_leave),
                wedding_funeral_leave = VALUES(wedding_funeral_leave),
                paid_saturday_leave = VALUES(paid_saturday_leave),
                total_paid_leave = VALUES(total_paid_leave),
                normal_work_days = VALUES(normal_work_days),
                under_8h_work_days = VALUES(under_8h_work_days),
                night_shift_days = VALUES(night_shift_days),
                total_actual_work_days = VALUES(total_actual_work_days),
                work_weekend_200_hours = VALUES(work_weekend_200_hours),
                work_holiday_200_hours = VALUES(work_holiday_200_hours),
                ot_normal_150_hours = VALUES(ot_normal_150_hours),
                ot_sunday_300_hours = VALUES(ot_sunday_300_hours),
                ot_holiday_300_hours = VALUES(ot_holiday_300_hours),
                night_shift_30_hours = VALUES(night_shift_30_hours),
                ot_night_200_hours = VALUES(ot_night_200_hours),
                ot_night_sunday_270_hours = VALUES(ot_night_sunday_270_hours),
                ot_night_holiday_390_hours = VALUES(ot_night_holiday_390_hours),
                total_ot_meals = VALUES(total_ot_meals),
                ot_meals_normal = VALUES(ot_meals_normal),
                ot_meals_weekend_holiday = VALUES(ot_meals_weekend_holiday),
                weekend_transport_days = VALUES(weekend_transport_days),
                annual_leave_remain = VALUES(annual_leave_remain),
                women_leave_remain_days = VALUES(women_leave_remain_days),
                women_leave_remain_hours = VALUES(women_leave_remain_hours),
                diligence_status = VALUES(diligence_status),
                updated_by = VALUES(updated_by)
        ";
        DB_query($sqlUpsert, $db);

        // Đồng bộ sang bảng timesheets nếu chọn sync
        if ($syncFinal) {
            $resTs = DB_query("SELECT id FROM timesheets WHERE ofyear = $ofYear AND ofmonth = $ofMonth AND userid = '$uidEsc' LIMIT 1", $db);
            $tsData = array(
                'userid'                    => $uid,
                'departmentid'              => $deptId,
                'ofmonth'                   => $ofMonth,
                'ofyear'                    => $ofYear,
                'workdays'                  => $totalActualWorkDays,
                'ot_150_hours'              => $otNormal150Hours,
                'ot_200_hours'              => $workWeekend200Hours + $otNight200Hours,
                'ot_meal'                   => $totalOtMeals,
                'total_leave'               => $totalPaidLeave + $totalUnpaidLeave,
                'annual_remain'             => $annualRemain,
                'woman_leave_remain'        => $womenRemainDays + ($womenRemainHours / 8.0),
                'unexpected_leave_saturday' => $paidSaturdayLeave,
            );
            if ($rowTs = DB_fetch_array($resTs)) {
                DBService::table('timesheets')->update($rowTs['id'], $tsData, 'id');
            } else {
                DBService::table('timesheets')->insert($tsData);
            }
        }

        $processedCount++;
    }

    echo json_encode(array(
        'success' => true,
        'count'   => $processedCount,
        'ofyear'  => $ofYear,
        'ofmonth' => $ofMonth,
    ));
    exit();
}
?>
