<?php
include_once('includes/session.inc');
include_once('TimeAttendanceService.php');

$processBy  = isset($_REQUEST['ProcessBy']) ? trim((string)$_REQUEST['ProcessBy']) : 'All';
$fromDate   = isset($_REQUEST['FromDate']) ? trim((string)$_REQUEST['FromDate']) : '';
$toDate     = isset($_REQUEST['ToDate']) ? trim((string)$_REQUEST['ToDate']) : '';
$employeeID = isset($_REQUEST['ID']) ? trim((string)$_REQUEST['ID']) : '';

$rawCheck = isset($_REQUEST['checkreadfile']) ? strtolower(trim((string)$_REQUEST['checkreadfile'])) : '';
$isReadLog = in_array($rawCheck, array('true', '1', 'on', 'yes'), true);

// Khi $isReadLog = true (tick "Lay du lieu may cham cong"):
//  Buoc 1: TimeAttendanceService::syncRawLogs() keo log tho tu SQL Server (HRM) -> ghi vao tbltimerecorderlog
//  Buoc 2: Xu ly cong (CreateWorkDay -> Match In/Out -> Recalculate Shift/OT/Late/Early/Leave)
$result = TimeAttendanceService::processAttendance($fromDate, $toDate, $processBy, $employeeID, $isReadLog);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($result);
?>
