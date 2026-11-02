<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$translate = translate("'DOES_NOT_EXIST_AT_USER'",$_SESSION['language']);

if($action == 'update'){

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

    $where = '';

    if ( $approveBy == 'EmployeeID'){

        $where = " AND us.userid='$employeeID'";

    }elseif( $approveBy == 'Department'){

        $where = " AND us.departmentid='$department'";

    }

    $sql_user =  " SELECT us.* ".
        " FROM tblusers us ".
        " WHERE us.sys=0 AND is_foreigner=0 AND (us.terminatedate='0000-00-00' OR us.terminatedate>='$fromDate') AND us.probationstart<='$toDate' $where ";

    $list_users = BaseService::getList($sql_user);

    $sql_leave = "
        SELECT * 
        FROM `tbluserleaves` 
        WHERE `leavedate` >= '$fromDate' 
        AND `leavedate` <= '$toDate'
        AND approved = 1
    ";
    if($employeeID != ''){ $sql_leave .= " AND `userid`='$employeeID' "; }

    $list_leaves = BaseService::getList($sql_leave);

    $sql_userworkhours = " 
        SELECT * 
        FROM `tbluserworkhours` 
        WHERE `dateworked` >= '$fromDate' 
        AND `dateworked` <= '$toDate' 
     ";
    if($employeeID != ''){ $sql_userworkhours .= " AND `userid`='$employeeID' "; }
    $list_userworkhours = BaseService::getList($sql_userworkhours);

    $sql_overtimes = " 
        SELECT * 
        FROM `tblovertimelist`
        WHERE `otdate` >= '$fromDate' 
        AND `otdate` <= '$toDate'
     ";
    if($employeeID != ''){ $sql_overtimes .= " AND `userid`='$employeeID' "; }
    $list_overtimes = BaseService::getList($sql_overtimes);

    $sql_annual_leave = " SELECT * FROM `annual_leaves` WHERE `of_year` = '$ofYear' ";
    if($employeeID != ''){ $sql_annual_leave .= " AND `user_id`='$employeeID' "; }
    $list_annual_leave = BaseService::pluck($sql_annual_leave, 'remain', 'user_id');
		
	
    $sql_woman_leave = " SELECT * FROM `women_annual_leaves` WHERE `of_year` = '$ofYear' ";
    if($employeeID != ''){ $sql_woman_leave .= " AND `user_id`='$employeeID' "; }
    $list_woman_leave = BaseService::pluck($sql_woman_leave, 'remain', 'user_id');

    $sql_timesheet = " SELECT * FROM `timesheets` WHERE `ofyear` = '$ofYear' AND `ofmonth`='$ofMonth' ";
    if($employeeID != ''){ $sql_timesheet .= " AND `userid`='$employeeID' "; }
    $list_timesheet = BaseService::pluck($sql_timesheet, 'id', 'userid');

    $sql_holidays = " SELECT * FROM `tblholidays` WHERE year(holidaydate)='$ofYear' AND month(holidaydate) = '$ofMonth' ";
    $list_holidays = BaseService::pluck($sql_holidays, 'holidaydate');

    $sql_unexpected_leave_saturday = "
        SELECT count(*) as total 
        FROM `tblholidays`
        WHERE `holidaydate` >= '$fromDate' 
        AND `holidaydate` <= '$toDate'
		AND overtimeid=9
    ";

    $unexpected_leave_saturday = BaseService::first($sql_unexpected_leave_saturday);
    $total_unexpected_leave_saturday = isset($unexpected_leave_saturday['total']) ? $unexpected_leave_saturday['total'] : 0;

    $list_data = array();
    foreach ($list_users as $user){

        $total_leave = 0;
        foreach ($list_leaves as $user_leave){
            if(
                $user_leave['userid'] == $user['userid'] &&
                !in_array($user_leave['leavedate'], $list_holidays)
            ){
                $total_leave = Num($total_leave) + (Num($user_leave['leaveamount']) == 8 ? 1 : 0.5);
            }

        }

        $total_ot_meal = 0;
        $workdays = 0;
        foreach ($list_userworkhours as $user_workhour){
            if($user_workhour['userid'] == $user['userid']){
                $total_ot_meal = Num($total_ot_meal) + (Num($user_workhour['is_meal']) == 1 ? 1 : 0);

                if($user_workhour['fromdatetime'] != '0000-00-00 00:00:00'){
                    $workdays++;
                }


            }
        }

        $total_overtime = 0;
        $total_overtime_200 = 0;
        foreach ($list_overtimes as $overtime){
            if($overtime['userid'] == $user['userid']){
                $total_overtime = Num($total_overtime) + Num($overtime['totalovertime']);
            }
        }

        $child_allowance = 0;
        $annual_remain = isset($list_annual_leave[$user['userid']]) ? $list_annual_leave[$user['userid']] : 0;
        $woman_leave_remain = isset($list_woman_leave[$user['userid']]) ? $list_woman_leave[$user['userid']] : 0;


        $data = array(
            'userid'                => $user['userid'],
            'departmentid'          => $user['departmentid'],
            'ofmonth'               => $ofMonth,
            'ofyear'                => $ofYear,
            'workdays'              => $workdays,
            'ot_150_hours'          => $total_overtime,
            'ot_200_hours'          => $total_overtime_200,
            'ot_meal'               => $total_ot_meal,
            'child_allowance'       => $child_allowance,
            'total_leave'           => $total_leave,
            'annual_remain'         => $annual_remain,
            'woman_leave_remain'    => $woman_leave_remain,
            'unexpected_leave_saturday' => $total_unexpected_leave_saturday,
        );

        $id = isset($list_timesheet[$user['userid']]) ? $list_timesheet[$user['userid']] : null;
        if(!empty($id)){
            $data['id'] = $id;
        }

        $list_data[] = $data;
    }

    foreach ($list_data as $data){
        if(isset($data['id'])){
            DBService::table('timesheets')->update($data['id'], $data, 'id');
        }else{
            DBService::table('timesheets')->insert($data);
        }
    }


    echo "{success:true}";
    exit();

}



?>