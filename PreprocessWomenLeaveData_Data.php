<?php
include_once('includes/session.inc');

global $WOMAN_LEAVE_TYPE_ID;

$processBy = isset($_REQUEST['ProcessBy']) ? $_REQUEST['ProcessBy'] : '';
$salaryPeriodId = isset($_REQUEST['SalaryPeriod']) ? $_REQUEST['SalaryPeriod'] : '';
$employeeID = isset($_REQUEST['ID']) ? $_REQUEST['ID'] : '';

$sqlSalaryPeriod = " SELECT * FROM `tblsalaryperiods` WHERE `salaryperiodid`=$salaryPeriodId ";
$salaryPeriod = BaseService::first($sqlSalaryPeriod);

$fromDate = isset($salaryPeriod['fromdate']) ? $salaryPeriod['fromdate'] : '';
$toDate = isset($salaryPeriod['todate']) ? $salaryPeriod['todate'] : '';

$objFromDate = new DateTime($fromDate);
$ofMonth = $objFromDate->format('m');
$ofYear = $objFromDate->format('Y');

$preMonth = Num($ofMonth) == 1 ? 12 : Num($ofMonth) - 1;
$preYear = Num($ofMonth) == 1 ? Num($ofYear) - 1 : $ofYear;

$first_day = $ofYear.'-01-01';
$lasted_day = $ofYear.'-12-31';

$sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE sex = 0 AND (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$fromDate') ";

$sqlLeaveHistoryPre = " SELECT * FROM `women_annual_leave_histories` WHERE of_month = '$preMonth' AND of_year = '$preYear' ";
$sqlLeaveHistory = " SELECT * FROM `women_annual_leave_histories` WHERE of_month = '$ofMonth' AND of_year = '$ofYear' ";
$sqlLeave = " SELECT * FROM `women_annual_leaves` WHERE of_year = '$ofYear' ";
$sqlUserLeave = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $WOMAN_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$first_day' AND leavedate <= '$lasted_day' ";
$sqlUserLeaveInMonth = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $WOMAN_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$fromDate' AND leavedate <= '$toDate' ";

if($employeeID != ""){
    $sqlLeaveHistoryPre .= " AND user_id = '$employeeID' ";
    $sqlLeaveHistory .= " AND user_id = '$employeeID' ";
    $sqlLeave .= " AND user_id = '$employeeID' ";
    $sqlUserLeave .= " AND userid = '$employeeID' ";
    $sqlUserLeaveInMonth .= " AND userid = '$employeeID' ";
    $sqlUser .= " AND userid = '$employeeID' ";
}

$sqlUserLeave .= " GROUP BY userid ";

$listLeaveHistoryPre = BaseService::convertKeyData($sqlLeaveHistoryPre, 'user_id');
$listLeaveHistory = BaseService::convertKeyData($sqlLeaveHistory, 'user_id');
$listLeave = BaseService::convertKeyData($sqlLeave, 'user_id');
$listUserLeave = BaseService::convertKeyData($sqlUserLeave, 'userid');
$listUserLeaveInMonth = BaseService::convertKeyData($sqlUserLeaveInMonth, 'userid');
$listUser = BaseService::getList($sqlUser);

$now = date('Y-m-d');
$current_day = date('d');

$count = 0;

foreach ($listUser as $user){

    $user_id = $user['userid'];
    $probation_start = $user['probationstart'];
    $objProbationStart = new DateTime($probation_start);
    $date_probationstart = (int)$objProbationStart->format('d');

    $leave_history_pre = isset($listLeaveHistoryPre[$user_id]) ? $listLeaveHistoryPre[$user_id] : null;
    $id = isset($listLeave[$user_id]['id']) ? $listLeave[$user_id]['id'] : null;

    if(empty($leave_history_pre)){
        $leave_history_pre = DBService::table('women_annual_leave_histories')->insert(array(
            'user_id' => $user_id,
            'of_year' => $preYear,
            'of_month' => $preMonth,
            'note' => 'Created by process',
        ));
    }

    $pre_amount = $leave_history_pre['amount'];
    $pre_remain = $leave_history_pre['remain'];

    /**
     * 0.1875 = 1.5/8
     * Mỗi tháng sẽ tăng thêm 1.5 giờ
     */
    //$total_increase = $date_probationstart <= $current_day ? 0.1875 : 0;
    $total_increase =  0.1875;
    $total_increase =  1.5;

    $total_leave_hours = isset($listUserLeave[$user_id]['total_leave_hours']) ? $listUserLeave[$user_id]['total_leave_hours'] : 0;
    $total_leave_amount = round(Num($total_leave_hours) / 8, 4);

    $total_leave_hours_in_month = isset($listUserLeaveInMonth[$user_id]['total_leave_hours']) ? $listUserLeaveInMonth[$user_id]['total_leave_hours'] : 0;
    $total_leave_amount_in_month = round(Num($total_leave_hours_in_month) / 8, 4);

    $leave_history = isset($listLeaveHistory[$user_id]) ? $listLeaveHistory[$user_id] : null;
	
    if(empty($leave_history)){
        $leave_history = DBService::table('women_annual_leave_histories')->insert(array(
            'user_id'       => $user_id,
            'of_year'       => $ofYear,
            'of_month'      => $ofMonth,
            'amount'        => Num($pre_remain) + $total_increase, // Lũy kế tháng hiện tại = tồn cuối tháng trước + tăng trong tháng
            'used_amount'   => $total_leave_amount_in_month,
            'remain'        => (Num($pre_remain) + $total_increase) - Num($total_leave_amount_in_month), // tồn cuối trong tháng = Lũy kế tháng hiện tại - số ngày đã dùng
            'note'          => 'Created by process',
        ));
    }else{
        $leave_history = DBService::table('women_annual_leave_histories')->update($leave_history['id'], array(
            'amount'        => Num($pre_remain) + $total_increase, // Lũy kế tháng hiện tại = tồn cuối tháng trước + tăng trong tháng
            'used_amount'   => $total_leave_amount_in_month,
            'remain'        => (Num($pre_remain) + $total_increase) - Num($total_leave_amount_in_month), // tồn cuối trong tháng = Lũy kế tháng hiện tại - số ngày đã dùng
            'updated_at'    => date('Y-m-d H:i:s')
        ), 'id');
    }

    $amount = Num($pre_amount) + $total_increase;
    $remain = Num($amount) - Num($total_leave_amount);
    
    if(!empty($id)){
        DBService::table('women_annual_leaves')->update($id, array(
            'amount'        => $amount,
            'remain'        => $remain,
            'used_amount'   => $total_leave_amount,
            'updated_at'    => date('Y-m-d H:i:s'),
        ), 'id');
    }else{
        DBService::table('women_annual_leaves')->insert(array(
            'user_id'       => $user_id,
            'of_year'       => $ofYear,
            'amount'        => $amount,
            'remain'        => $remain,
            'used_amount'   => $total_leave_amount,
        ));
    }

    $count++;

}

echo json_encode(array(
    'success' => true,
    'count' => $count,
), JSON_NUMERIC_CHECK);

?>