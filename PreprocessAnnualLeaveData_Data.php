<?php
include_once('includes/session.inc');

global $ANNUAL_LEAVE_TYPE_ID;

$processBy = isset($_REQUEST['ProcessBy']) ? $_REQUEST['ProcessBy'] : '';
$salaryPeriodId = isset($_REQUEST['SalaryPeriod']) ? $_REQUEST['SalaryPeriod'] : '';
$employeeID = isset($_REQUEST['ID']) ? $_REQUEST['ID'] : '';

$result = BaseService::processAnnualLeave($salaryPeriodId, $employeeID);

if(!$result['success']){
    echo json_encode(array(
        'success' => false,
        'message' => $result['message'],
    ), JSON_NUMERIC_CHECK);
    exit();
}
$count = $result['count'];

echo json_encode(array(
    'success' => true,
    'count' => $count,
), JSON_NUMERIC_CHECK);
exit();
?>