<?php
include_once('config.php');
include_once('includes/UtilFunctions.inc');
include_once('BaseService.php');
$selectedDatabase = 'trim';
$myFile = $ANNUAL_LOG_PATH;
date_default_timezone_set('Asia/Ho_Chi_Minh');

$db = mysqli_connect($host, $dbuser, $dbpassword, $selectedDatabase, $dbport);

if ($db) {
	mysqli_query($db,"SET NAMES 'utf8'");
	// keep the permissive SQL mode of the old MySQL server (newer servers enable STRICT / ONLY_FULL_GROUP_BY)
	mysqli_query($db,"SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");
}

// PHP 8: mysqli_select_db(false) throws a TypeError -> check the connection first
if (!$db || !mysqli_select_db($db,$selectedDatabase)) {

	$stringData = "\n CAN NOT CONNECT TO DATABASE trim ". date('Y-m-d H:i:s') . " \n";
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
$stringData .= "\n BEGIN process annual per month ". date('Y-m-d H:i:s') . ": \n";
writeLogToFile($myFile, $stringData);

$today = date('Y-m-d');
//$today = '2020-03-01';
$tmpDate = explode("-", $today);
$year = $tmpDate[0];
$month = $tmpDate[1];
$day = $tmpDate[2];

$preYear = $year;
$preMonth = Num($month) - 1;
if(Num($preMonth) == 0){
	$preMonth = 12;
	$preYear--;
}

//UPDATE ANNUAL LOG PER MONTH
$sql = "SELECT * FROM tblannualleaves WHERE ofyear=$year";
$result = DB_query($sql, $db);

//Check
$sqlAnnualByMonth = "SELECT * FROM tbl_annual_by_month WHERE year=$year AND month=$month ";
$arrInfoByMonth = BaseService::pluck($sqlAnnualByMonth, 'id', 'user_id');

while($row = DB_fetch_array($result)){

	$userId = $row['userid'];
	$basicRemain = $row['annual_remain'];

	//ADD Annual this month
    if(isset($arrInfoByMonth[$userId])) {
        $sqlActionByMonth = "UPDATE tbl_annual_by_month SET start_annual=$basicRemain WHERE id = '$arrInfoByMonth[$userId]'";
    } else {
        $sqlActionByMonth = "INSERT INTO tbl_annual_by_month(user_id, month, year, start_annual) ".
            "VALUES ('$userId', $month, $year, $basicRemain)";
    }

	DB_query($sqlActionByMonth, $db);

	//UPDATE Annual pre month
	$sqlUpdate = "UPDATE tbl_annual_by_month SET end_annual=$basicRemain WHERE user_id='$userId' AND month=$preMonth AND year=$preYear";
	DB_query($sqlUpdate, $db);

}


//ANNUAL PER DAY (FOR UNDER 12 months working)
if(Num($preMonth) == 12){
	$startDate = (Num($year)-1)."-01-01";
}else{
	$startDate = (Num($year)-1)."-".$preMonth."-01";
}

$sql = "SELECT * FROM tblusers WHERE probationend>='$startDate' AND (terminatedate='0000-00-00' || terminatedate>'$today')";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

	$userId = $row['userid'];
	$joinDate = $row['probationstart'];

	if($joinDate == '0000-00-00' || $joinDate == ''){
		continue;
	}
	$tmpJoin = explode("-", $joinDate);

    //Check thử có thời gian kết thúc thử việc không
	$probEnd = Date_Add_In_YMDFormat($row['probationend'], -1);
	if($probEnd == '0000-00-00' || $probEnd == ''){
		continue;
	}
	$tmpEnd = explode("-", $probEnd);

	$annualAdd = 0;

    //Thời gian thử việc chưa kết thúc
	if(Num(differenceDateTime($today, $probEnd)) > 0){
		continue;
	}

	$dayEnd = $tmpEnd[2];
	$monthEnd = $tmpEnd[1];
	$yearEnd = $tmpEnd[0];

	$monthStart = $tmpJoin[1];

	if(Num($monthEnd) + 1 == 13){
		$nextMonthEnd = 1;
		$nextYearEnd = Num($yearEnd) + 1;
	}else{
		$nextMonthEnd = Num($monthEnd) + 1;
		$nextYearEnd = $yearEnd;
	}


    //$monthStart = 10
    //$monthEnd = 12, $dayEnd = 1, $yearEnd = 2023

    //$monthEnd = 12, $dayEnd = 12, $yearEnd = 2023

//    01/08/2024 || 01/12/2023

	//CASE START PlERMANENT
	if((Num($dayEnd) == 1 && $monthEnd == $month && $yearEnd == $year) || (Num($dayEnd) != 1 && $nextMonthEnd == Num($month) && $nextYearEnd == $year)){

		$tmp = Num($monthEnd) - Num($monthStart);//2
		$annualAdd = 1 + Num($tmp); // 3

		if(Num($annualAdd) < 0){
			$annualAdd = Num($annualAdd) + 12;
		}

	}else if((Num($dayEnd) == 1 && Num($yearEnd) + 1 == $year) || (Num($dayEnd) != 1 && $nextMonthEnd == Num($month) && Num($nextYearEnd) + 1 == $year)){

		$annualAdd = 12 - Num($month) + 1;

	}else{

		$annualAdd = 1;

	}

    if (Num($row['sex']) == 0) {
        $annualAdd = (Num($annualAdd) * (1 + 1.5/8));
    }


	$sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' ORDER BY ofyear DESC LIMIT 0,1";
	$resultAnnual = DB_query($sqlAnnual, $db);

	if(DB_num_rows($resultAnnual) > 0){

		$rowAnnual = DB_fetch_array($resultAnnual);

		$ofYear = $rowAnnual['ofyear'];
		$basicRemain = $rowAnnual['annual_remain'];
		$basicTotal = $rowAnnual['total_annual'];
		$annualRemain = Num($basicRemain) + Num($annualAdd);
		$annualTotal = Num($basicTotal) + Num($annualAdd);

		$sqlUpdate = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$ofYear";
		echo $userId."---".$annualAdd."</br>";
		DB_query($sqlUpdate, $db);
		writeAnnualLog($userId, $today, 'Annual Increase', 'Add', $rowAnnual['annualleaveid'], $basicRemain, $annualAdd, $annualRemain);

	}else{

		$sqlInsert = "INSERT INTO tblannualleaves (userid, ofyear, annual_remain, total_annual) ".
			"VALUES ('$userId', $ofYear, $annualAdd, $annualAdd)";
		DB_query($sqlInsert, $db);
		echo $userId."---".$annualAdd."---insert"."</br>";
		writeAnnualLog($userId, $today, 'Annual Increase', 'Add', 0, 0, $annualAdd, $annualAdd);

	}

	$sqlLog = "INSERT INTO tbl_annual_increase (user_id, month, year, annual_increase) VALUES ('$userId', '$month', '$year', $annualAdd)";
	DB_query($sqlLog, $db);

}

//CLEAR ANNUAL
if($month == '09'){
	$sqlAnnual = "SELECT * FROM tblannualleaves WHERE ofyear=$year AND total_annual>=12";
	$resultAnnual = DB_query($sqlAnnual, $db);

	while($rowAnnual = DB_fetch_array($resultAnnual)){

		$userId = $rowAnnual['userid'];
		$basicRemain = $rowAnnual['annual_remain'];
		$totalAnnual = $rowAnnual['total_annual'];

		if($basicRemain > $totalAnnual){
			$annualRemain = $totalAnnual;
			$annualCut = Num($basicRemain) - Num($totalAnnual);

			$sqlUpdate = "UPDATE tblannualleaves SET annual_remain='$annualRemain' ".
				"WHERE userid='$userId' AND ofyear=$year";
			DB_query($sqlUpdate, $db);

			writeAnnualLog($userId, $today, 'Annual Cut', 'Deduct', 0, $basicRemain, $annualCut, $annualRemain);
		}

	}

}

$stringData .= "\n END process annual per month ". date('Y-m-d H:i:s') . ": \n \n";
$stringData .= "\n ----------------------------------------------------\n";
writeLogToFile($myFile, $stringData);
?>
