<?php
include_once('config.php');
include_once('constant.php');
include_once('BaseService.php');
include_once('DBService.php');
include_once('includes/DateFunctions.inc');
include_once('includes/UtilFunctionsSchedule.inc');
$selectedDatabase = 'trim';

date_default_timezone_set('Asia/Ho_Chi_Minh');

global $host;
global $dbuser;
global $dbpassword;
global $dbport;
global $TA_LOG_PATH;
$myFile = $TA_LOG_PATH;

$host = "localhost";
$dbuser = "root";
$dbpassword = "%TRIM%";
$dbport = 3306;

$db = mysqli_connect($host, $dbuser, $dbpassword, $selectedDatabase, $dbport);

if ($db) {
	mysqli_query($db,"SET NAMES 'utf8'");
	// keep the permissive SQL mode of the old MySQL server (newer servers enable STRICT / ONLY_FULL_GROUP_BY)
	mysqli_query($db,"SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
}

// PHP 8: mysqli_select_db(false) throws a TypeError -> check the connection first
if (!$db || !mysqli_select_db($db,$selectedDatabase)) {

	$stringData = "\n CAN NOT CONNECT TO DATABASE TRIM ". date('Y-m-d H:i:s') . " \n";
	writeLogToFile($myFile, $stringData);
	exit;

}


function DB_query ($sql,&$conn,$errorMessage='',$debugMessage= '',$transaction=false){
	global $debug;

	mysqli_query($conn,"SET NAMES 'utf8'");
	$result=mysqli_query($conn,$sql);

	if ($debugMessage == '') {
		$debugMessage = _('The SQL that failed was');
	}

	if (Num(DB_error_no($conn)) != 0){
		$errNo = DB_error_no($conn);
		switch (Num($errNo)) {
			case 2006:
				$errMsg = 'You have not set or set too small the directive max_allowed_packet in configuration file of MySQL';
				break;
			default:
				$errMsg = DB_error_msg($conn);
				break;
		}

		if ($transaction){
			DB_query('rollback',$conn);
		}
		exit;
	}
	return $result;
}


function DB_Effected_row($conn){
	return mysqli_affected_rows($conn);
}

function DB_fetch_row(&$resultIndex) {

	$rowPointer=($resultIndex instanceof mysqli_result) ? mysqli_fetch_row($resultIndex) : null; // PHP 8: no TypeError on failed query
	return $rowPointer;
}

function DB_fetch_array(&$resultIndex) {

	$rowPointer=($resultIndex instanceof mysqli_result) ? mysqli_fetch_array($resultIndex) : null; // PHP 8: no TypeError on failed query
	return $rowPointer;
}

function DB_fetch_assoc(&$resultIndex) {

	$rowPointer=($resultIndex instanceof mysqli_result) ? mysqli_fetch_assoc($resultIndex) : null; // PHP 8: no TypeError on failed query
	return $rowPointer;
}

function DB_data_seek(&$resultIndex,$record) {
	if ($resultIndex instanceof mysqli_result) {
		mysqli_data_seek($resultIndex,(int)$record);
	}
}

function DB_free_result(&$resultIndex){
	if ($resultIndex instanceof mysqli_result) {
		mysqli_free_result($resultIndex);
	}
	unset($resultIndex);
}

function DB_num_rows(&$resultIndex){
	return ($resultIndex instanceof mysqli_result) ? mysqli_num_rows($resultIndex) : 0;
}

function DB_error_no(&$conn){
	return mysqli_errno($conn);
}

function DB_error_msg(&$conn){
	return mysqli_error($conn);
}

function DB_Last_Insert_ID(&$conn,$table,$fieldname){
	return mysqli_insert_id($conn);
}

function DB_escape_string($string){
	global $db;
	return mysqli_escape_string($db,$string);
}


/////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////
$stringData = "\n ----------------------------------------------------\n";
$stringData .= "\n BEGIN process data per day ". date('Y-m-d H:i:s') . ": \n";
writeLogToFile($myFile, $stringData);

$date = Date_Add_In_YMDFormat(date('Y-m-d'), -1);
$numOfDay = 1;
PreCreateWorkDay($date,$numOfDay);

$stringData = "\n CREATE WORK DAY ". ": \n";
writeLogToFile($myFile, $stringData);

$date = Date_Add_In_YMDFormat(date('Y-m-d'), -2);
TimeRecorderLogScanner($date);

$date = Date_Add_In_YMDFormat(date('Y-m-d'), -1);
TimeRecorderLogScanner($date);

$date = date('Y-m-d');
TimeRecorderLogScanner($date);

$fromDate = Date_Add_In_YMDFormat(date('Y-m-d'), -2);
$toDate = Date_Add_In_YMDFormat(date('Y-m-d'), 0);

$stringData = "\n BEGIN map TA \n";
writeLogToFile($myFile, $stringData);

FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate);

$stringData = "\n END map TA \n";
$stringData .= "\n BEGIN calculate OT, Leave, late/early \n";
writeLogToFile($myFile, $stringData);

RecalculateShiftForMarkedRecords($fromDate, $toDate);

$stringData = "\n END calculate OT, Leave, late/early \n";
$stringData .= "\n END HCM process data per day ". date('Y-m-d H:i:s') . ": \n \n";
writeLogToFile($myFile, $stringData);

$today = date('Y-m-d');
$tmp = explode("-", $today);

if($tmp[1] == '09' && $tmp[2] == '01'){
	$sqlAnnual = "SELECT * FROM tblannualleaves WHERE ofyear=".$tmp[0];
	$resultAnnual = DB_query($sql, $db);

	while($rowAnnual = DB_fetch_array($resultAnnual)){

		$userId = $rowAnnual['userid'];
		$basicRemain = $rowAnnual['annual_remain'];

		if(Num($basicRemain) > 12){
			$annualRemain = 12;

			$sqlUpdate = "UPDATE tblannualleaves SET annual_remain='$annualRemain' ".
				"WHERE userid='$userId' AND ofyear=".$tmp[0];
			DB_query($sqlUpdate, $db);

			writeAnnualLog($userId, $today, 'Annual Cut', 'Deduct', 0, $basicRemain, 0, $annualRemain);
		}

	}

}
?>
