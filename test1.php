<?php
include_once('includes/session.inc');
header('Content-Type: text/html; charset=utf-8');

$sql = "SELECT * FROM tblovertimelist WHERE otdate BETWEEN '2021-07-01' AND '2021-07-15'";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){
	$userId = $row['userid'];
	$totalOT = $row['totalovertime'];
	$date = $row['otdate'];

	if($totalOT >= 120){
		$sql = "UPDATE tbluserworkhours SET is_meal=1 WHERE userid='$userId' AND dateworked='$date'";
	}else{
		$sql = "UPDATE tbluserworkhours SET is_meal=0 WHERE userid='$userId' AND dateworked='$date'";
	}
	DB_query($sql, $db);

}
/*
$app = new COM("Excel.Application") or Die ("Did not connect");
echo "Loaded Excel, version {$app->Version}\n";

$file = 'D:\xampp\htdocs\nidecvietnam_2\tmp\Bangchamcong.xlsx';
$workbooks = $app->Workbooks->open($file);
echo "open <br>";
$app->DisplayAlerts = 0;
$workbooks->Password = '1234';
echo "pss<br>"; //$workbooks->Saveas($file);
$newfile = 'D:\xampp\htdocs\nidecvietnam_2\tmp\Bangchamcong1.xlsx';
$workbooks->Saveas($newfile);
echo "save<br>";
$workbooks->Close();
$app->Quit;
*/


/*
$today = date('Y-m-d');
$today = '2020-04-01';
$tmpDate = explode("-", $today);
$year = $tmpDate[0];
$month = $tmpDate[1];
$day = $tmpDate[2];

$preYear = $year;
$preMonth = $month - 1;
if($preMonth == 0){
	$preMonth = 12;
	$preYear--;
}

$preMonth = str_pad($preMonth, 2, 0, STR_PAD_LEFT);

//ANNUAL PER DAY (FOR UNDER 12 months working)
if($preMonth == 12){
	$startDate = ($year-1)."-01-01";
}else{
	$startDate = ($year-1)."-".$preMonth."-01";
}

$sql = "SELECT * FROM tblusers WHERE probationend>'$startDate' AND (terminatedate='0000-00-00' || terminatedate>'$today')";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

	$userId = $row['userid'];
	$joinDate = $row['probationstart'];

	if($joinDate == '0000-00-00' || $joinDate == ''){
		continue;
	}
	$tmpJoin = explode("-", $joinDate);

	$probEnd = $row['probationend'];
	if($probEnd == '0000-00-00' || $probEnd == ''){
		continue;
	}
	$tmpEnd = explode("-", $probEnd);

	$annualAdd = 0;

	if(differenceDateTime($today, $probEnd) > 0){
		continue;
	}

	$dayEnd = $tmpEnd[2];
	$monthEnd = $tmpEnd[1];
	$yearEnd = $tmpEnd[0];

	$monthStart = $tmpJoin[1];

	if($monthEnd + 1 == 13){
		$nextMonthEnd = 1;
		$nextYearEnd = $yearEnd + 1;
	}else{
		$nextMonthEnd = $monthEnd + 1;
		$nextYearEnd = $yearEnd;
	}

	//CASE START PERMANENT
	if(($dayEnd == 1 && $monthEnd == $month && $yearEnd == $year) || ($dayEnd != 1 && $nextMonthEnd == $month && $nextYearEnd == $year)){

		$tmp = $monthEnd - $monthStart;
		$annualAdd = 1 + $tmp;

		if($annualAdd < 0){
			$annualAdd += 12;
		}

	}else if(($dayEnd == 1 && $monthEnd == $month && $yearEnd + 1 == $year) || ($dayEnd != 1 && $nextMonthEnd == $month && $nextYearEnd + 1 == $year)){

		$annualAdd = 12 - $month + 1;

	}else{

		$annualAdd = 1;

	}

	$sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' ORDER BY ofyear DESC LIMIT 0,1";
	$resultAnnual = DB_query($sqlAnnual, $db);

	if(DB_num_rows($resultAnnual) > 0){

		$rowAnnual = DB_fetch_array($resultAnnual);

		$ofYear = $rowAnnual['ofyear'];
		$basicRemain = $rowAnnual['annual_remain'];
		$basicTotal = $rowAnnual['total_annual'];
		$annualRemain = $basicRemain + $annualAdd;
		$annualTotal = $basicTotal + $annualAdd;

		$sqlUpdate = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$ofYear";
		echo $userId."---".$annualAdd."</br>";
		//DB_query($sqlUpdate, $db);
		//writeAnnualLog($userId, $today, 'Annual Increase', 'Add', $rowAnnual['annualleaveid'], $basicRemain, $annualAdd, $annualRemain);

	}else{

		$sqlInsert = "INSERT INTO tblannualleaves (userid, ofyear, annual_remain, total_annual) ".
			"VALUES ('$userId', $ofYear, $annualAdd, $annualAdd)";
		//DB_query($sqlInsert, $db);
		echo $userId."---".$annualAdd."---insert"."</br>";
		//writeAnnualLog($userId, $today, 'Annual Increase', 'Add', 0, 0, $annualAdd, $annualAdd);

	}

	$sqlLog = "INSERT INTO tbl_annual_increase (user_id, month, year, annual_increase) VALUES ('$userId', '$month', '$year', $annualAdd)";
	//DB_query($sqlLog, $db);

}*/

echo "ok";die;
?>
