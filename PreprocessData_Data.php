<?php
include_once('includes/session.inc');

$processBy = $_REQUEST['ProcessBy'];
$fromDate = $_REQUEST['FromDate'];
$toDate = $_REQUEST['ToDate'];

$isReadLog = (isset($_REQUEST['checkreadfile']) && $_REQUEST['checkreadfile'] == 'true') ? true : false;

$numberDates = Num(differenceDateTime($fromDate, $toDate)) / (60 * 60 * 24);

if ($isReadLog){
	for($i = 0; $i <= $numberDates; $i++){
		$date = Date_Add_In_YMDFormat($fromDate, $i);
		TimeRecorderLogScanner($date);
	}
}

if($processBy == 'Employee'){

	$employeeID = $_REQUEST['ID'];
	CreateWorkDayForOneUser($employeeID, $fromDate, $toDate);
	FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate, $employeeID);
	RecalculateShiftForMarkedRecords($fromDate, $toDate, $employeeID);

}else{

	$sql = "SELECT userid FROM tblusers WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate>'$fromDate')";
	$result = DB_query($sql, $db);

	while($row = DB_fetch_array($result)){

		$employeeID = $row['userid'];
		CreateWorkDayForOneUser($employeeID, $fromDate, $toDate);
		FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate, $employeeID);
		RecalculateShiftForMarkedRecords($fromDate, $toDate, $employeeID);

	}

}

echo '{success:true,sql:"'.$sql.'"}';
?>