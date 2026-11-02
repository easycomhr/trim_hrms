<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$translate = translate("'DOES_NOT_EXIST_AT_USER'",$_SESSION['language']);

if($action == 'period'){

    $data = "{success:true";
    $data .= ", 'rows': [";
    $sql = "SELECT * FROM tblsalaryperiods ORDER BY fromdate DESC";
    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){
        $data .= sprintf('{"id": %d, "name": "%s", "fromdate": "%s", "todate": "%s"},',
            $row['salaryperiodid'],
            $row['salaryperiodname'],
            $row['fromdate'],
            $row['todate']);
    }
    DB_free_result($result);
    $data = substr($data, 0, strlen($data) -1);
    $data .= ']';
    $data .= '}';
    echo $data;
    exit();

}elseif($action == 'department'){

    $data = "{success:true";
    $data .= ", 'rows': [";
    $data .= "{'id': '', 'name': 'All'},";
    $sql = "SELECT * FROM tbldepartments ORDER BY departmentname";
    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){
        $data .= sprintf('{"id": %d, "name": "%s"},',
            $row['departmentid'],
            $row['departmentname']);
    }
    DB_free_result($result);
    $data = substr($data, 0, strlen($data) -1);
    $data .= ']';
    $data .= '}';
    echo $data;
    exit();

}else if($action == 'get'){

    $salPeriod = isset($_REQUEST['period']) ? $_REQUEST['period'] : '';
    $userId = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
    $departmentId = isset($_REQUEST['departmentid']) ? $_REQUEST['departmentid'] : '';

    $sqlPeriod = "SELECT is_lock, MONTH(todate) AS month, YEAR(todate) AS year FROM tblsalaryperiods WHERE salaryperiodid=$salPeriod";
    $resultPeriod = DB_query($sqlPeriod,$db);
    $rowPeriod = DB_fetch_array($resultPeriod);

    $isLock = Num($rowPeriod['is_lock']) == 1 ? true : false;
    $ofMonth = $rowPeriod['month'];
    $ofYear = $rowPeriod['year'];

    if($isLock){
        echo "{success:false, status:1}";
        exit;
    }

    $cond = '';
    if($userId != ''){
        $cond = "AND fts.userid='$userId'";
    }else if($departmentId != ''){
        $cond = "AND us.departmentid='$departmentId'";
    }

    $sql = "SELECT fts.*, us.realname, dp.departmentname FROM tblfinaltimesheet fts ".
        "LEFT JOIN tblusers us ON us.userid=fts.userid ".
        "LEFT JOIN tbldepartments dp ON us.departmentid=dp.departmentid ".
        "WHERE ofmonth=$ofMonth AND ofyear=$ofYear $cond";
    $result = DB_query($sql, $db);
    $num_row = DB_num_rows($result);

    $data = "{success:true";
    $data .= ", 'results': $num_row";
    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result)){
        $data .= sprintf("{ 'id': %d, 'userid': '%s', 'realname': '%s', 'departmentname': '%s', 'workdays': '%s',
                            'ot150hour': %d, 'ot200hour': '%s', 'ot300hour': '%s', 'otnewhour': '%s', 'nightshifthour': '%s',
                            'unpaidleave': '%s', 'paidleave': '%s', 'earlyhour': '%s', 'latehour': '%s'},"
            , $row['finaltimesheetid']
            , $row['userid']
            , $row['realname']
            , $row['departmentname']
            , $row['workdays']
            , $row['ot150hour']
            , $row['ot200hour']
            , $row['ot300hour']
            , $row['otnewhour']
            , $row['nightshifthour']
            , $row['unpaidleave']
            , $row['paidleave']
            , $row['earlyhour']
            , $row['latehour']);
    }

    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }

    $data .= ']';
    $data .= ', sql:"'.$sql.'"}';
    echo $data;
    exit;

}elseif($action == 'update_timesheet'){

    $table_name = 'tblfinaltimesheet';
    $field_id = 'finaltimesheetid';

    $sql = "UPDATE $table_name SET `".$_REQUEST['field']."` = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
    DB_query($sql, $db);
    echo "{success:true, msg: \"$sql\"}";

}else if($action == 'update'){

    $approveBy = isset($_REQUEST['ApproveBy']) ? $_REQUEST['ApproveBy'] : '';
    $salPeriod = isset($_REQUEST['salPeriod']) ? $_REQUEST['salPeriod'] : '';
    $employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
    $department = isset($_REQUEST['department']) ? $_REQUEST['department'] : '';

    $sql = "SELECT standardworkingday, fromdate, todate, MONTH(todate) AS month, YEAR(todate) AS year FROM tblsalaryperiods ".
        "WHERE salaryperiodid=$salPeriod";
    $result = DB_query($sql,$db);
    $row = DB_fetch_array($result);
    DB_free_result($result);

    $ofMonth = $row['month'];
    $ofMonthStr = str_pad($ofMonth, 2, 0, STR_PAD_LEFT);
    $ofYear = $row['year'];
    $lastDay = getLastDayOfMonth($ofMonth, $ofYear);
    $fromDate = $row['fromdate'];
    $toDate = $row['todate'];
    $standardWorkingDay = $row['standardworkingday'];

    // Begin List DayOff Shift
    $listDayOff = "(";
    $sql =	" SELECT shiftid, dayoff FROM tblworkshifts WHERE dayoff=1";
    $result = DB_query($sql,$db);

    while ($row = DB_fetch_array($result)){
        $listDayOff .= $row['shiftid'].",";
    }

    $listDayOff = substr($listDayOff, 0, strlen($listDayOff) - 1).")";

    if($result){
        @DB_free_result($result);
    }
    // End List Shift of DayOff

    $listUnpaidLeaveTypeID = "(0,";
    $listPaidLeaveTypeID = "(0,";
    $listLeaveType70ID = "(0,";
    $listLeaveType50ID = "(0,";

    $sqlLeaveType = "SELECT * FROM tblleavetypes";
    $resultLeaveType = DB_query($sqlLeaveType,$db);

    while ($row = DB_fetch_array($resultLeaveType)){

        if(Num($row['paidrate']) == 0){
            $listUnpaidLeaveTypeID .= $row['leavetypeid'].",";
        }
        if(Num($row['paidrate']) == 100){
            $listPaidLeaveTypeID .= $row['leavetypeid'].",";
        }
        if(Num($row['paidrate']) == 85){
            $listLeaveType70ID .= $row['leavetypeid'].",";
        }

        if(Num($row['paidrate']) == 50){
            $listLeaveType50ID .= $row['leavetypeid'].",";
        }

    }

    $listUnpaidLeaveTypeID = substr($listUnpaidLeaveTypeID,0,strlen($listUnpaidLeaveTypeID)-1).")";
    $listPaidLeaveTypeID = substr($listPaidLeaveTypeID,0,strlen($listPaidLeaveTypeID)-1).")";
    $listLeaveType70ID = substr($listLeaveType70ID,0,strlen($listLeaveType70ID)-1).")";
    $listLeaveType50ID = substr($listLeaveType50ID,0,strlen($listLeaveType50ID)-1).")";

    if($resultLeaveType){
        @DB_free_result($resultLeaveType);
    }

    //Get holiday
    $sqlHoliday = "SELECT * FROM tblholidays WHERE holidaydate BETWEEN '$fromDate' AND '$toDate'";
    $resultHoliday = DB_query($sqlHoliday, $db);
    $arrHoliday = array();

    while ($rowHoliday = DB_fetch_array($resultHoliday)){
        $arrHoliday[] = $rowHoliday['holidaydate'];
    }
    //End get holiday

    $where = '';

    if ( $approveBy == 'EmployeeID'){

        $where = " AND us.userid='$employeeID'";

    }elseif( $approveBy == 'Department'){

        $where = " AND us.departmentid='$department'";

    }

    $sql =  "SELECT us.userid, us.realname, us.sex, us.terminatedate, us.probationend, us.probationstart, ".
        "ot.ot150hour, ot.ot200hour, ot.ot300hour, ".
        "otold.ot150hourold, otold.ot200hourold, otold.ot300hourold, ".
        "pl.paidleave, plo.paidleaveold, upl.unpaidleave, uplo.unpaidleaveold, ".
        "pl70.paidleave70, plo70.paidleaveold70, pl50.paidleave50, plo50.paidleaveold50, ".
        "el.el_count,el.late,el.early, el_paid.late_paid, el_paid.early_paid, ".
        "wd.dayworks, wdold.dayworkold, meal.total_meal ".

        "FROM tblusers us ".

        "LEFT JOIN (SELECT otl.userid,".
        "SUM(IF(otl.overtimelatetypeid=1, otl.totalovertime,0)) AS ot150hour, ".
        "SUM(IF(otl.overtimelatetypeid=3, otl.totalovertime,0)) AS ot200hour, ".
        "SUM(IF(otl.overtimelatetypeid=5, otl.totalovertime,0)) AS ot300hour ".
        "FROM tblovertimelist otl ".
        "WHERE otl.otdate BETWEEN '$fromDate' AND '$toDate' ".
        "GROUP BY otl.userid) ot ".
        "ON us.userid = ot.userid ".

        "LEFT JOIN (SELECT otl.userid, ".
        "SUM(IF(otl.overtimelatetypeid=1, otl.totalovertime,0)) AS ot150hourold, ".
        "SUM(IF(otl.overtimelatetypeid=3, otl.totalovertime,0)) AS ot200hourold, ".
        "SUM(IF(otl.overtimelatetypeid=5, otl.totalovertime,0)) AS ot300hourold ".
        "FROM tblovertimelist otl ".
        "LEFT JOIN (SELECT userid, applieddate FROM tblsalaryhistory WHERE applieddate BETWEEN '$fromDate' AND '$toDate') sh ".
        "ON otl.userid = sh.userid ".
        "WHERE otl.otdate BETWEEN '$fromDate' AND '$toDate' AND otl.otdate < sh.applieddate ".
        "GROUP BY otl.userid) otold ".
        "ON us.userid = otold.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS unpaidleave, ul.userid ".
        "FROM tbluserleaves ul ".
        "WHERE ul.leavedate BETWEEN '$fromDate' AND '$toDate' AND ul.leavetypeid IN $listUnpaidLeaveTypeID AND approved=1 ".
        "GROUP BY ul.userid) upl ".
        "ON us.userid = upl.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS unpaidleaveold, ul.userid ".
        "FROM tbluserleaves ul LEFT JOIN tblsalaryhistory sh ON ul.userid = sh.userid ".
        "WHERE sh.applieddate BETWEEN '$fromDate' AND '$toDate' ".
        "AND ul.leavedate<sh.applieddate AND ul.leavedate BETWEEN '$fromDate' AND '$toDate' AND ul.leavetypeid IN $listUnpaidLeaveTypeID AND approved=1 ".
        "GROUP BY ul.userid) uplo ".
        "ON us.userid = uplo.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleave, ul.userid ".
        "FROM tbluserleaves ul ".
        "WHERE ul.leavedate <= '$toDate' AND ul.leavedate>='$fromDate' AND ul.leavetypeid IN $listPaidLeaveTypeID AND approved=1 ".
        "GROUP BY ul.userid) pl ".
        "ON us.userid = pl.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleaveold, ul.userid ".
        "FROM tbluserleaves ul LEFT JOIN tblsalaryhistory sh ON ul.userid = sh.userid ".
        "WHERE sh.applieddate BETWEEN '$fromDate' AND '$toDate' ".
        "AND ul.leavedate<sh.applieddate AND ul.leavedate BETWEEN '$fromDate' AND '$toDate' AND ul.leavetypeid IN $listPaidLeaveTypeID AND approved=1 ".
        "GROUP BY ul.userid) plo ".
        "ON us.userid = plo.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleave70, ul.userid ".
        "FROM tbluserleaves ul ".
        "WHERE ul.leavedate <= '$toDate' AND ul.leavedate>='$fromDate' AND ul.leavetypeid IN $listLeaveType70ID AND approved=1 ".
        "GROUP BY ul.userid) pl70 ".
        "ON us.userid = pl70.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleaveold70, ul.userid ".
        "FROM tbluserleaves ul LEFT JOIN tblsalaryhistory sh ON ul.userid = sh.userid ".
        "WHERE sh.applieddate BETWEEN '$fromDate' AND '$toDate' ".
        "AND ul.leavedate<sh.applieddate AND ul.leavedate BETWEEN '$fromDate' AND '$toDate' AND ul.leavetypeid IN $listLeaveType70ID AND approved=1 ".
        "GROUP BY ul.userid) plo70 ".
        "ON us.userid = plo70.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleave50, ul.userid ".
        "FROM tbluserleaves ul ".
        "WHERE ul.leavedate <= '$toDate' AND ul.leavedate>='$fromDate' AND ul.leavetypeid IN $listLeaveType50ID AND approved=1 ".
        "GROUP BY ul.userid) pl50 ".
        "ON us.userid = pl50.userid ".

        "LEFT JOIN ( SELECT SUM(ul.leaveamount) AS paidleaveold50, ul.userid ".
        "FROM tbluserleaves ul LEFT JOIN tblsalaryhistory sh ON ul.userid = sh.userid ".
        "WHERE sh.applieddate BETWEEN '$fromDate' AND '$toDate' ".
        "AND ul.leavedate<sh.applieddate AND ul.leavedate BETWEEN '$fromDate' AND '$toDate' AND ul.leavetypeid IN $listLeaveType50ID AND approved=1 ".
        "GROUP BY ul.userid) plo50 ".
        "ON us.userid = plo50.userid ".

        "LEFT JOIN ( SELECT userid, COUNT(iodate) AS el_count, SUM(late) AS late,SUM(early) AS early ".
        "FROM tblshiftdurationcheck ".
        "WHERE iodate<='$toDate' AND iodate>='$fromDate' ".
        "GROUP BY userid) el ".
        "ON us.userid = el.userid ".

        "LEFT JOIN ( SELECT userid, SUM(late) AS late_paid,SUM(early) AS early_paid ".
        "FROM tblshiftdurationcheck sdc ".
        "LEFT JOIN tbl_violate_leave vl ON vl.id=sdc.violate_leave_id ".
        "WHERE vl.is_unpaid=0 AND iodate<='$toDate' AND iodate>='$fromDate' ".
        "GROUP BY userid) el_paid ".
        "ON us.userid = el_paid.userid ".

        "LEFT JOIN ( SELECT sdc.userid,SUM(early) + SUM(late) AS lateearlyold, SUM(late) AS lateold,SUM(early) AS earlyold ".
        "FROM tblshiftdurationcheck sdc, tblsalaryhistory sh ".
        "WHERE sdc.userid = sh.userid AND sh.applieddate BETWEEN '$fromDate' AND '$toDate' ".
        "AND iodate < sh.applieddate AND iodate BETWEEN '$fromDate' AND '$toDate' ".
        "GROUP BY sdc.userid) elo ".
        "ON us.userid = elo.userid ".

        "LEFT JOIN ( SELECT COUNT(*) AS dayworks, userid ".
        "FROM tbluserworkhours ".
        "WHERE dateworked BETWEEN '$fromDate' AND '$toDate' AND getShiftKey(userid,dateworked) NOT IN $listDayOff ".
        "GROUP BY userid) wd ".
        "ON us.userid = wd.userid ".

        "LEFT JOIN ( SELECT COUNT(*) AS dayworkold, uwh.userid ".
        "FROM tbluserworkhours uwh, tblsalaryhistory sh ".
        "WHERE uwh.userid =sh.userid AND sh.applieddate BETWEEN '$fromDate' AND '$toDate' AND dateworked<sh.applieddate AND ".
        "`dateworked` BETWEEN '$fromDate' AND '$toDate' AND getShiftKey(uwh.userid,dateworked) NOT IN $listDayOff ".
        "GROUP BY uwh.userid) wdold ".
        "ON us.userid = wdold.userid ".

        "LEFT JOIN ( SELECT SUM(is_meal) AS total_meal, userid ".
        "FROM tbluserworkhours ".
        "WHERE dateworked BETWEEN '$fromDate' AND '$toDate' ".
        "GROUP BY userid) meal ".
        "ON us.userid = meal.userid ".

        "WHERE us.sys=0 AND is_foreigner=0 AND (us.terminatedate='0000-00-00' OR us.terminatedate>='$fromDate') AND us.probationstart<='$toDate' $where ";

    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){

        $userID = $row['userid'];
        $permanentDate = $row['probationend'];
        $isTerminate = 0;

        $ot150Hour = isset($row['ot150hour']) ? round(Num($row['ot150hour'])) : 0;
        $ot200Hour = isset($row['ot200hour']) ? round(Num($row['ot200hour'])) : 0; $ot300Hour = isset($row['ot300hour']) ? round(Num($row['ot300hour'])) : 0;

        $ot150Hour_old = isset($row['ot150hourold']) ? $row['ot150hourold'] : 0;
        $ot200Hour_old = isset($row['ot200hourold']) ? $row['ot200hourold'] : 0;
        $ot300Hour_old = isset($row['ot300hourold']) ? $row['ot300hourold'] : 0;

        $paidLeave = isset($row['paidleave']) ? $row['paidleave']: 0;
        $paidLeaveOld = isset($row['paidleaveold']) ? $row['paidleaveold']: 0;
        $unPaidLeave = isset($row['unpaidleave']) ? $row['unpaidleave']: 0;
        $unPaidLeaveOld = isset($row['unpaidleaveold']) ? $row['unpaidleaveold']: 0;
        $baseUnpaidLeave = $unPaidLeave;

        $paidLeave70 = isset($row['paidleave70']) ? $row['paidleave70']: 0;
        $paidLeaveOld70 = isset($row['paidleaveold70']) ? $row['paidleaveold70']: 0;

        $paidLeave50 = isset($row['paidleave50']) ? $row['paidleave50']: 0;
        $paidLeaveOld50 = isset($row['paidleaveold50']) ? $row['paidleaveold50']: 0;

        $latePaid = isset($row['late_paid']) ? $row['late_paid'] : 0;
        $earlyPaid = isset($row['early_paid']) ? $row['early_paid'] : 0;

        $late = isset($row['late']) ? $row['late'] : 0;
        $lateOld = isset($row['late']) ? $row['late'] : 0;

        $early = isset($row['early']) ? $row['early'] : 0;
        $earlyOld = isset($row['early']) ? $row['early'] : 0;

        $elCount = isset($row['el_count']) ? $row['el_count'] : 0;

        $late = Num($late) - Num($latePaid);
        $early = Num($early) - Num($earlyPaid);

        $paidLeave = Num($paidLeave) + (Num($latePaid) + Num($earlyPaid));

        $workDays = $row['dayworks'];
        $baseWorkDays = $workDays;
        $workDaysOld = $row['dayworkold'];

        if(Num($workDaysOld) > 0){
            $workDays = Num($standardWorkingDay) - Num($workDaysOld);
        }

        $mealDays = $row['total_meal'] ? $row['total_meal'] : 0;

        //GET STATUS
        $tmpDate = Date_Add_In_YMDFormat($toDate, 1);
        $sqlStatus = "SELECT * FROM tbluserstatushistory ".
            "WHERE userid='$userID' AND ondate<='$toDate' ".
            "ORDER BY ondate DESC LIMIT 0,2";

        $resultStatus = DB_query($sqlStatus,$db);
        $numStatus = DB_num_rows($resultStatus);
        $recordStatus = DB_fetch_array($resultStatus);

        $statusId = isset($recordStatus['userstatusid']) ? $recordStatus['userstatusid'] : 0;
        $statusFromDate = isset($recordStatus['ondate']) ? $recordStatus['ondate'] : 0;

        if(Num($numStatus) > 1){

            $recordStatusOld = DB_fetch_array($resultStatus);
            $statusIdOld = isset($recordStatusOld['userstatusid']) ? $recordStatusOld['userstatusid'] : 0;
            $statusDateOld = isset($recordStatusOld['ondate']) ? $recordStatusOld['ondate'] : 0;

        }else{

            $statusIdOld = 0;
            $statusDateOld = '';

        }

        if(in_array($statusId, $ARR_NORMAL_WORKING_STATUS_ID)){

            $leaveHourAddition = 0;

            if(Num(differenceDateTime($statusFromDate, $fromDate)) < 0 && Num(differenceDateTime($statusFromDate, $toDate)) >= 0){

                if(in_array($statusIdOld, $ARR_LONG_LEAVE_STATUS_ID) || Num($statusIdOld) == 0){

                    $numOfWorkingDay = countWorkingDay($statusFromDate, $lastDay, $ofMonth, $ofYear, $permanentDate, $userID);
                    $leaveHourAddition = (Num($standardWorkingDay) - Num($numOfWorkingDay)) * 8;
                    $leaveHourAddition = Num($leaveHourAddition) < 0 ? 0 : $leaveHourAddition;
                }

            }else{

                if(Num(differenceDateTime($toDate, $permanentDate)) > 0){

                    $leaveHourAddition = (Num($standardWorkingDay) - Num($workDays)) * 8;

                }else if(Num(differenceDateTime($permanentDate, $fromDate)) < 0 && Num(differenceDateTime($permanentDate, $toDate)) >= 0){

                    $tmp = explode('-', $permanentDate);
                    $probDay = countWorkingDay($fromDate, Num($tmp[2]) - 1, $ofMonth, $ofYear, $permanentDate, $userID);
                    $perDay = countWorkingDay($permanentDate, $lastDay, $ofMonth, $ofYear, $permanentDate, $userID);

                    if(Num($standardWorkingDay) - Num($perDay) - Num($probDay) > 0){
                        $leaveHourAddition = (Num($standardWorkingDay) - Num($perDay) - Num($probDay)) * 8;
                    }

                    /*$leaveHourAddition = ($standardWorkingDay - $baseWorkDays) * 8;

                     $tmp = explode("-", $permanentDate);
                     $dayCalc = $tmp[2];
                     $numOfHoliday = 0;

                     for($i = $dayCalc + 1; $i <= $lastDay; $i++){
                         $ofDay = str_pad($i, 2, 0, STR_PAD_LEFT);
                         if(in_array($ofYear."-".$ofMonthStr."-".$ofDay, $arrHoliday)){
                             $numOfHoliday++;
                         }
                     }

                     $leaveHourAddition -= $numOfHoliday * 8;*/

                }

            }

            $unPaidLeave = Num($unPaidLeave) + Num($leaveHourAddition);

        }else if(in_array($statusId, $ARR_TERMINATE_STATUS_ID) || in_array($statusId, $ARR_LONG_LEAVE_STATUS_ID)){

            if(Num(differenceDateTime($statusFromDate, $fromDate)) < 0 && Num(differenceDateTime($statusFromDate, $toDate)) >= 0 && !in_array($statusIdOld, $ARR_LONG_LEAVE_STATUS_ID)){

                $tmp = explode("-", $statusFromDate);

                $startCountDate = "$ofYear-$ofMonth-01";

                if(Num($statusIdOld) != 0 && in_array($statusIdOld, $ARR_NORMAL_WORKING_STATUS_ID) &&
                    Num(differenceDateTime($statusDateOld, $fromDate)) < 0 && Num(differenceDateTime($statusDateOld, $toDate)) > 0){
                    $startCountDate = $statusDateOld;
                }

                $numOfWorkingDay = countWorkingDay($startCountDate, Num($tmp[2]) -1, $ofMonth, $ofYear, $permanentDate, $userID);
                $leaveHourAddition = (Num($standardWorkingDay) - Num($numOfWorkingDay)) * 8;

                $unPaidLeave = Num($unPaidLeave) + Num($leaveHourAddition);

            }else{

                $isDelete = true;

                $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userID' AND ofyear='$ofYear'";
                $resultAnnual = DB_query($sqlAnnual,$db);
                $rowAnnual = DB_fetch_array($resultAnnual);

                if(DB_num_rows($resultAnnual) != 0){
                    if(Num($rowAnnual['ispaid']) == 0 || $rowAnnual['monthpaid'] == $ofMonth){
                        $annualLeaveRemain = $rowAnnual['actualbalance'];
                        if(Num($annualLeaveRemain) != 0){
                            $isDelete = false;
                            $unPaidLeave = Num($unPaidLeave) + (Num($standardWorkingDay) * 8);
                        }
                    }
                }

                if($isDelete){
                    $sql = "DELETE FROM tblfinaltimesheet WHERE userid='$userID' AND ofmonth=$ofMonth AND ofyear=$ofYear";
                    DB_query($sql, $db);

                    $sql = "DELETE FROM tbldetailusersalarybymonthhistories WHERE userid='$userID' AND ofmonth=$ofMonth AND ofyear=$ofYear";
                    DB_query($sql, $db);
                    continue;
                }

            }

            if(in_array($statusId, $ARR_TERMINATE_STATUS_ID)){
                $isTerminate = 1;
            }

        }

        $tmpDate = Date_Add_In_YMDFormat($toDate, 1);
        $sqlStatus = "SELECT * FROM tbluserstatushistory ".
            "WHERE userid='$userID' AND ondate='$tmpDate' AND userstatusid=9 ";

        $resultStatus = DB_query($sqlStatus,$db);
        $numStatus = DB_num_rows($resultStatus);

        if(Num($numStatus) > 0){
            $isTerminate = 1;
        }

        //CALCULATE YELLOW CARD FROM EARLY LATE
        $sqlCheck = "SELECT sdc.*, vl.is_dx_count FROM tblshiftdurationcheck sdc ".
            "LEFT JOIN tbl_violate_leave vl ON vl.id=sdc.violate_leave_id ".
            "WHERE sdc.userid='$userID' AND sdc.violate_leave_id IS NOT NULL AND sdc.iodate BETWEEN '$fromDate' AND '$toDate'";
        $resultCheck = DB_query($sqlCheck, $db);

        $perfectPoint = 0;
        $count_dx_el = 0;
        $count_notify = 0;

        while($rowCheck = DB_fetch_array($resultCheck)){
            $leaveId = $rowCheck['violate_leave_id'];

            if($rowCheck['is_dx_count']){ //DX
                $count_dx_el++;
            }

            if(Num($leaveId) == 3){ //Báo trước
                $count_notify++;
                if($count_notify > 1){
                    $perfectPoint++;
                }
            }

        }

        //CALCULATE YELLOW CARD FROM LEAVE
        $sqlCheck = "SELECT ul.leaveamount, ul.leavetypeid, lt.is_dx_count FROM tbluserleaves ul ".
            "LEFT JOIN tblleavetypes lt ON lt.leavetypeid=ul.leavetypeid ".
            "WHERE ul.userid='$userID' AND lt.is_perfect_affect=1 AND ul.approved=1 AND ul.leavedate BETWEEN '$fromDate' AND '$toDate'";
        $resultCheck = DB_query($sqlCheck, $db);

        $count_dx = 0;

        while($rowCheck = DB_fetch_array($resultCheck)){

            if($rowCheck['is_dx_count']){
                $count_dx++;
            }

            if(Num($rowCheck['leavetypeid']) != 4){

                if(Num($rowCheck['leavetypeid']) == 6 || Num($rowCheck['leavetypeid']) == 15){
                    if(Num($rowCheck['leaveamount']) == 4){
                        $perfectPoint++;
                    }else if(Num($rowCheck['leaveamount']) == 8){
                        $perfectPoint += 2;
                    }
                }
            }else{
                if(Num($rowCheck['leaveamount']) == 4){
                    $perfectPoint++;
                }else if(Num($rowCheck['leaveamount']) == 8){
                    $perfectPoint += 2;
                }
            }

        }

        $count_dx += $count_dx_el;

        if($count_dx == 3){
            $yellowCard = 1;
        }elseif($count_dx >= 4){
            $yellowCard = $count_dx - 3 + 1;
        }else{
            $yellowCard = 0;
        }

        $sqlCheckExist = "SELECT COUNT(*) AS total FROM tblfinaltimesheet WHERE userid='$userID' AND ofyear='$ofYear' AND ofmonth='$ofMonth'";
        $resultCheckExist = DB_query($sqlCheckExist,$db);
        $rowCheckExist = DB_fetch_array($resultCheckExist);

        if(Num($rowCheckExist['total']) == 0){

            $sql =  " INSERT INTO `tblfinaltimesheet` (".
                " `ofyear`, `ofmonth`, `userid`, `workdays`, `workdays_old`, ".
                " `ot150hour`, `ot200hour`, `ot300hour`, `ot150hour_old`, `ot200hour_old`, `ot300hour_old`, ".
                " `unpaidleave`, `unpaidleave_old`, `base_unpaid_leave`, `paidleave`, `paidleave_old`, `paidleave70`, `paidleaveold_70`, `paidleave_50`, `paidleaveold_50`, ".
                " `earlyhour`, `earlyhour_old`, `latehour`, `latehour_old`, `el_count`, `meal_days`, `yellow_card`, `perfect_point`, `is_terminate`) ".
                " VALUES (".
                " '$ofYear', '$ofMonth', '$userID', '$workDays', '$workDaysOld',".
                " '$ot150Hour', '$ot200Hour', '$ot300Hour', '$ot150Hour_old', '$ot200Hour_old', '$ot300Hour_old',".
                " '$unPaidLeave', '$unPaidLeaveOld', '$baseUnpaidLeave', '$paidLeave', '$paidLeaveOld', '$paidLeave70', '$paidLeaveOld70', '$paidLeave50', '$paidLeaveOld50',".
                "'$early', '$earlyOld', '$late' ,'$lateOld', $elCount, $mealDays, $yellowCard, $perfectPoint, $isTerminate)";

        }else{

            $sql =  " UPDATE `tblfinaltimesheet` SET".
                " `workdays` = '$workDays', `workdays_old` = '$workDaysOld', ".
                " `ot150hour` = '$ot150Hour', `ot200hour` = '$ot200Hour', `ot300hour` = '$ot300Hour', ".
                " `ot150hour_old` = '$ot150Hour_old', `ot200hour_old` = '$ot200Hour_old', `ot300hour_old` = '$ot300Hour_old', ".
                " `unpaidleave`='$unPaidLeave', `unpaidleave_old` = '$unPaidLeaveOld', `base_unpaid_leave` = '$baseUnpaidLeave', `paidleave70` = '$paidLeave70', `paidleaveold_70` = '$paidLeaveOld70', `paidleave_50` = '$paidLeave50', `paidleaveold_50` = '$paidLeaveOld50', ".
                " `paidleave` = '$paidLeave', `paidleave_old` = '$paidLeaveOld', `earlyhour` = '$early', `earlyhour_old` = '$earlyOld',".
                " `latehour` = '$late', `latehour_old` = '$lateOld', `el_count`=$elCount, `meal_days`=$mealDays, `yellow_card`=$yellowCard, `perfect_point`=$perfectPoint, `is_terminate`=$isTerminate ".
                " WHERE userid='$userID' AND ofyear='$ofYear' AND ofmonth='$ofMonth'";

        }

        DB_query($sql,$db);

    }

    echo "{success:true}";
    exit();

}

function countWorkingDay($fromDay, $lastDay, $month, $year, $permanentDate, $userId){
    global $arrHoliday;
    global $ARR_TERMINATE_STATUS_ID;
    global $ARR_LONG_LEAVE_STATUS_ID;
    global $db;
    $month = str_pad($month, 2, 0, STR_PAD_LEFT);

    $tmp = explode("-", $fromDay);
    $day = $tmp[2];

    $count = 0;

    for($i = $day; $i <= $lastDay; $i++){

        $i = str_pad($i, 2, 0, STR_PAD_LEFT);
        $tmpDate = "$year-$month-$i";

        $statusId = getCurrentStatus($userId, $tmpDate);

        if(!in_array($statusId, $ARR_TERMINATE_STATUS_ID) && !in_array($statusId, $ARR_LONG_LEAVE_STATUS_ID)){
            if(dayOfWeek($i, $month, $year) != 'Sun'){

                $count++;
                /*if(differenceDateTime($tmpDate, $permanentDate) > 0){

                    if(!in_array($tmpDate, $arrHoliday)){
                        $count++;
                    }else{
                        $sql = "SELECT * FROM tbluserworkhours WHERE userid='$userId' AND dateworked='$tmpDate'";
                        $result = DB_query($sql, $db);

                        if(DB_num_rows($result) > 0){
                            $row = DB_fetch_array($result);
                            if($row['fromdatetime'] != '0000-00-00 00:00:00' && $row['fromdatetime'] != '' && $row['todatetime'] != '0000-00-00 00:00:00' && $row['todatetime'] != ''){
                                $count++;
                            }
                        }
                    }

                }else{

                    $count++;

                }*/

            }
        }


    }

    return $count;

}

?>