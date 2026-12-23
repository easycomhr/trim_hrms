<?php
include_once('includes/session.inc');

$processBy = isset($_REQUEST['ProcessBy']) ? $_REQUEST['ProcessBy'] : 'All';
$fromDate  = isset($_REQUEST['FromDate']) ? $_REQUEST['FromDate'] : '';
$toDate    = isset($_REQUEST['ToDate']) ? $_REQUEST['ToDate'] : '';
$employeeID = isset($_REQUEST['ID']) ? trim($_REQUEST['ID']) : '';
$isReadLog = (isset($_REQUEST['checkreadfile']) && $_REQUEST['checkreadfile'] == 'true') ? true : false;

$result = AttendanceService::processTAData($fromDate, $toDate, $processBy, $employeeID, $isReadLog);

if (!$result['success']) {
    echo json_encode(array(
        'success' => false,
        'msg'     => $result['message'],
        'message' => $result['message'],
    ), JSON_NUMERIC_CHECK);
    exit();
}

echo json_encode(array(
    'success'       => true,
    'count'         => $result['count'],
    'scanned_logs'  => $result['scanned_logs'],
    'inserted_logs' => $result['inserted_logs'],
    'sql'           => $result['sql'],
), JSON_NUMERIC_CHECK);
exit();
?>

