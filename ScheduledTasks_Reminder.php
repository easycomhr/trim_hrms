<?php
include_once('config.php');
include_once('includes/UtilFunctions.inc');
$selectedDatabase = 'shoji';
$myFile = $TA_LOG_PATH;
date_default_timezone_set('Asia/Ho_Chi_Minh');

$db = mysqli_connect($host, $dbuser, $dbpassword, $selectedDatabase, $dbport);

if ($db) {
	mysqli_query($db,"SET NAMES 'utf8'");
	// keep the permissive SQL mode of the old MySQL server (newer servers enable STRICT / ONLY_FULL_GROUP_BY)
	mysqli_query($db,"SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
}

// PHP 8: mysqli_select_db(false) throws a TypeError -> check the connection first
if (!$db || !mysqli_select_db($db,$selectedDatabase)) {

	$stringData = "\n CAN NOT CONNECT TO DATABASE shimada ". date('Y-m-d H:i:s') . " \n";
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

$stringData = "\n BEGIN REMINDER \n";
writeLogToFile($myFile, $stringData);

$today = date('Y-m-d');

$sqlDay = "SELECT * FROM tblparameters WHERE confname='LaborContractReminder' OR confname='ProbationContractReminder'";
$resultDay = DB_query($sqlDay, $db);

$contractDay = 30;
$probationDay = 15;

while($rowDay = DB_fetch_array($resultDay)){

	if($rowDay['confname'] == 'LaborContractReminder'){
		$contractDay = $rowDay['confvalue'];
	}else{
		$probationDay = $rowDay['confvalue'];
	}

}

$baseContractDay = Date_Add_In_YMDFormat($today, $contractDay);
$baseProbationDay = Date_Add_In_YMDFormat($today, $probationDay);

//Reminder
$sqlContract = "SELECT lb.userid, lb.contractendday FROM tbllabourcontracts lb ".
	"LEFT JOIN tblusers us ON us.userid=lb.userid ".
	"WHERE lb.is_old=0 AND (terminatedate='0000-00-00' OR terminatedate>'$today') AND ".
	"contracttypeid<>3 AND ".
	"contractendday BETWEEN '$today' AND '$baseContractDay'";
$resultContract = DB_query($sqlContract, $db);

while($rowContract = DB_fetch_array($resultContract)){

	$userId = $rowContract['userid'];
	$contractEnd = $rowContract['contractendday'];

	$sqlCheck = "SELECT * FROM tblreminder ".
		"WHERE userid='$userId' AND remindertype=".$arrReminderTypeName['HĐLĐ hết hạn'].
		" AND applydate='$contractEnd'";
	$resultCheck = DB_query($sqlCheck, $db);

	if(DB_num_rows($resultCheck) == 0){
		writeReminder($userId, '070601-DIEUPTN', $contractEnd, $arrReminderTypeName['HĐLĐ hết hạn'], 1);
		writeReminder($userId, '110825-HOATTN', $contractEnd, $arrReminderTypeName['HĐLĐ hết hạn'], 1);
	}

}

$sqlContract = "SELECT lb.userid, lb.contractendday FROM tbllabourcontracts lb ".
	"LEFT JOIN tblusers us ON us.userid=lb.userid ".
	"WHERE lb.is_old=0 AND (terminatedate='0000-00-00' OR terminatedate>'$today') AND ".
	"contracttypeid=3 AND ".
	"contractendday BETWEEN '$today' AND '$baseProbationDay'";
$resultContract = DB_query($sqlContract, $db);

while($rowContract = DB_fetch_array($resultContract)){

	$userId = $rowContract['userid'];
	$contractEnd = $rowContract['contractendday'];

	$sqlCheck = "SELECT * FROM tblreminder ".
		"WHERE userid='$userId' AND remindertype=".$arrReminderTypeName['HĐLĐ hết hạn'].
		" AND applydate='$contractEnd'";
	$resultCheck = DB_query($sqlCheck, $db);

	if(DB_num_rows($resultCheck) == 0){
		writeReminder($userId, '070601-DIEUPTN', $contractEnd, $arrReminderTypeName['HĐLĐ hết hạn'], 1);
		writeReminder($userId, '110825-HOATTN', $contractEnd, $arrReminderTypeName['HĐLĐ hết hạn'], 1);
	}

}

$stringData .= "\n END REMINDER ". date('Y-m-d H:i:s') . ": \n \n";
$stringData .= "\n ----------------------------------------------------\n";
writeLogToFile($myFile, $stringData);

function writeReminder($userId, $owner, $applyDate, $reminderType, $sys){

	global $db;

	$sqlInsert = "INSERT INTO tblreminder(userid, owner, applydate, remindertype, sys) ".
		"VALUES('$userId','$owner','$applyDate', $reminderType, $sys)";

	DB_query($sqlInsert, $db);

}
?>
