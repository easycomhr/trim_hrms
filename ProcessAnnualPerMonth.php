<?php
include_once ('includes/session.inc');

$month = (isset($_REQUEST['month'])) ? $_REQUEST['month'] : 0;
$year = (isset($_REQUEST['year'])) ? $_REQUEST['year'] : 0;
$lastDay = getLastDayOfMonth($month, $year);

$fromDate = "$year-$month-01";
$toDate = "$year-$month-$lastDay";

$nextMonth = Num($month) + 1;
$nextYear = $year;

if(Num($nextMonth) == 13){
    $nextMonth = 1;
    $nextYear++;
}

//CLEAR ANNUAL
if(Num($month) == 9){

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

            writeAnnualLog($userId, date('Y-m-d'), 'Annual Cut', 'Deduct', 0, $basicRemain, $annualCut, $annualRemain);

            //Update annual per month this month
            $sqlPer = "UPDATE tbl_annual_by_month SET start_annual=$annualRemain WHERE user_id='$userId' AND year=$year AND month=$month";
            DB_query($sqlPer, $db);
        }
    }
}

//UPDATE ANNUAL
$sql = "SELECT al.*, us.terminatedate FROM tblannualleaves al ".
    "LEFT JOIN tblusers us ON al.userid=us.userid ".
    "WHERE ofyear=$year AND (us.terminatedate='0000-00-00' OR us.terminatedate>'$toDate')";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

    $userId = $row['userid'];
    $remain = $row['annual_remain'];
    $terDate = $row['terminatedate'];

    if(Num(differenceDateTime($terDate, $fromDate)) <= 0 && Num(differenceDateTime($terDate, $toDate)) > 0){
        $sqlDel = "DELETE FROM tbl_annual_increase WHERE user_id='$userId' AND year=$year AND month=$month";
        DB_query($sqlDel, $db);
    }

    $sqlCheck = "SELECT SUM(leaveamount) as total_leave FROM tbluserleaves ".
        "WHERE leavetypeid IN $ANNUAL_LEAVE_TYPE AND approved=1 AND userid='$userId' ".
        "AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'";
    $resultCheck = DB_query($sqlCheck, $db);
    $rowCheck = DB_fetch_array($resultCheck);

    $leave = Num($rowCheck['total_leave']) / 8;

    $sqlPer = "SELECT * FROM tbl_annual_by_month WHERE user_id='$userId' AND year=$year AND month=$month";
    $resultPer = DB_query($sqlPer, $db);
    $rowPer = DB_fetch_array($resultPer);

    $startAnnual = $rowPer['start_annual'];

    $sqlIncrease = "SELECT * FROM tbl_annual_increase WHERE user_id='$userId' AND year=$year AND month=$month";
    $resultIncrease = DB_query($sqlIncrease, $db);
    $rowIncrease = DB_fetch_array($resultIncrease);

    $annualIncrease = $rowIncrease['annual_increase'];

    $annualRemain = Num($startAnnual) - Num($leave) + Num($annualIncrease);

    $sqlUp = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$year";
    DB_query($sqlUp, $db);

    if(Num($annualRemain) > 0){
        $sqlCheck = "SELECT SUM(leaveamount) as total_leave FROM tbluserleaves WHERE leavetypeid IN(6) AND approved=1 AND userid='$userId' AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'";
        $resultCheck = DB_query($sqlCheck, $db);
        $rowCheck = DB_fetch_array($resultCheck);

        if(Num($rowCheck['total_leave']) > 0){

            $sqlLeave = "SELECT * FROM tbluserleaves WHERE leavetypeid IN(6) AND approved=1 ".
                "AND userid='$userId' AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'";
            $resultLeave = DB_query($sqlLeave, $db);

            while($rowLeave = DB_fetch_array($resultLeave)){

                if($rowLeave['leaveamount'] <= Num($annualRemain) * 8){
                    $sqlUpdate = "UPDATE tbluserleaves SET leavetypeid=5 WHERE userleaveid=".$rowLeave['userleaveid'];
                    //DB_query($sqlUpdate, $db);

                    $annualRemain = Num($annualRemain) - (Num($rowLeave['leaveamount']) / 8);
                    $sqlUp = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$year";
                    //DB_query($sqlUp, $db);

                }
            }
        }
    }

    //UPDATE Annual this month
    $sqlUpdate = "UPDATE tbl_annual_by_month SET end_annual=$annualRemain WHERE user_id='$userId' AND month=$month AND year=$year";
    DB_query($sqlUpdate, $db);

    //ADD Annual next month

    $sqlCheck = "SELECT * FROM tbl_annual_by_month ".
        "WHERE user_id='$userId' AND month='$nextMonth' AND year='$nextYear'";
    $resultCheck = DB_query($sqlCheck, $db);

    if(DB_num_rows($resultCheck) <= 0){
        $sqlInsert = "INSERT INTO tbl_annual_by_month(user_id, month, year, start_annual) ".
            "VALUES ('$userId', $nextMonth, $nextYear, $annualRemain)";
        DB_query($sqlInsert, $db);
    }else{
        $sqlUpdate = "UPDATE tbl_annual_by_month SET start_annual=$annualRemain WHERE user_id='$userId' AND month=$nextMonth AND year=$nextYear";
        DB_query($sqlUpdate, $db);
    }

}

////ANNUAL PER DAY (FOR UNDER 12 months working)

$preYear = Num($year) - 1;

$startDate = $preYear."-".$month."-01";
$today = Date_Add_In_YMDFormat("$year-$month-$lastDay", 1);

$sql = "SELECT * FROM tblusers ".
    "WHERE probationend>='$startDate' AND (terminatedate='0000-00-00' OR terminatedate>'$today')";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

    $userId = $row['userid'];

    $joinDate = $row['probationstart'];

    if($joinDate == '0000-00-00' || $joinDate == ''){
        continue;
    }
    $tmpJoin = explode("-", $joinDate);

    if($row['probationend'] == '0000-00-00' || $row['probationend'] == ''){
        continue;
    }

    $probEnd = $row['probationend'];
    $tmpEnd = explode("-", $probEnd);

    $annualAdd = 0;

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

    //CASE START PERMANENT
    if((Num($dayEnd) == 1 && Num($monthEnd) == $nextMonth && $yearEnd == $nextYear) ||
        (Num($dayEnd) != 1 && $nextMonthEnd == $nextMonth && $nextYearEnd == $nextYear)){

        $tmp = Num($monthEnd) - Num($monthStart);
        $annualAdd = 1 + Num($tmp);

        if(Num($annualAdd) < 0){
            $annualAdd = Num($annualAdd) + 12;
        }

    }else if((Num($dayEnd) == 1 && Num($yearEnd) + 1 == $nextYear) ||
        (Num($dayEnd) != 1 && $nextMonthEnd == $nextMonth && Num($nextYearEnd) + 1 == $nextYear)){

        $annualAdd = 12 - Num($nextMonth) +1;

    }else{

        $annualAdd = 1;

    }

    $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' AND ofyear=$year";
    $resultAnnual = DB_query($sqlAnnual, $db);

    if(DB_num_rows($resultAnnual) > 0){

        $rowAnnual = DB_fetch_array($resultAnnual);

        $basicRemain = $rowAnnual['annual_remain'];
        $basicTotal = $rowAnnual['total_annual'];
        $annualRemain = Num($basicRemain) + Num($annualAdd);
        $annualTotal = Num($basicTotal) + Num($annualAdd);

        $sqlUpdate = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$year";
        //DB_query($sqlUpdate, $db);

    }else{

        $sqlInsert = "INSERT INTO tblannualleaves (userid, ofyear, annual_remain, total_annual) ".
            "VALUES ('$userId', $year, $annualAdd, $annualAdd)";
        DB_query($sqlInsert, $db);

    }

    $sqlCheck = "SELECT * FROM tbl_annual_increase ".
        "WHERE user_id='$userId' AND month='$nextMonth' AND year='$nextYear'";
    $resultCheck = DB_query($sqlCheck, $db);

    if(DB_num_rows($resultCheck) <= 0){
        $sqlLog = "INSERT INTO tbl_annual_increase (user_id, month, year, annual_increase) VALUES ('$userId', '$nextMonth', '$nextYear', $annualAdd)";
        DB_query($sqlLog, $db);
    }

}


echo "{success:true}";

?>