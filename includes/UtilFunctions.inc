<?php

include_once('constant.php');
include_once('BaseService.php');
include_once('DBService.php');

if (!function_exists('GetPeriod')){
    include_once('DateFunctions.inc');
}


/*
 * $lang is en or vn or jp
 */
function translate($langCode, $lang){

    global $db;
    $translate = array();

    $sql = "SELECT languagetranslatecode, $lang FROM tbllanguagetranslate WHERE languagetranslatecode IN ($langCode)";
    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){

        $translate[$row['languagetranslatecode']] = $row[$lang];

    }

    return $translate;

}

function showErrorPermission($admin,$groupid,$filename){
    $flag = false;

    if(Num($admin) == 1){
        $flag=1;
    }else{
        if(Num($admin)!=1 && Num($groupid)==0){
            $flag = false;
        }else{
            $check = getPermissionGroup($groupid,$filename);
            if(Num($check)==0){
                $flag = 0;
            }else{
                $flag = 1;
            }
        }

        if(Num($flag)==0){
            $title = _('Error Permission');
            echo '<br/><br><center>';
            prnMsg(_('You do not have permission to use this function'),'INFORMATION');
            echo '</center>';

            include_once('includes/xfooter.inc');
            exit();
        }
    }

}

function getAuthorizationGroup($fileName){

    global $db;
    $authorization = Array();

    $sql = "SELECT actionname FROM tblapplicationresources ar, tblactions a, tblemployeeactions ea WHERE a.actionid = ea.actionid AND ar.applicationresourceid = ea.applicationresourceid AND ar.filename='$fileName' AND ea.groupid = '".$_SESSION['groupAction']."' ";
    $result = DB_query($sql, $db);
    $countResult = DB_num_rows($result);
    $row = DB_fetch_array($result);
    @DB_free_result($result);

    if(Num($_SESSION['IsSysAdmin']) != 1 && Num($countResult) == 0){
        echo '<br/><br>';
        prnMsg(_('You do not have permission to use this function'),'INFORMATION');
        include_once('includes/xfooter.inc');
        exit();
    }

    if(Num($_SESSION['IsSysAdmin']) == 1 || $row['actionname'] == 'All Permision'){

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = true;

    }elseif($row['actionname'] == 'Approval'){

        $authorization['ReadOnly'] = true;
        $authorization['Approval'] = true;

    }elseif($row['actionname'] == 'Modify'){

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = false;

    }elseif($row['actionname'] == 'Read Only'){

        $authorization['ReadOnly'] = true;
        $authorization['Approval'] = false;

    }
    else{

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = true;
    }


    return $authorization;

}

function getPermissionGroup($groupid,$filename){
    global $db;
    $funcId = getApplicationResources($filename);

    $sql =  " SELECT COUNT(*) AS total FROM tblemployeeactions".
        " WHERE groupid='$groupid' AND applicationresourceid='$funcId' ";

    $result = DB_query($sql,$db);
    $row = DB_fetch_array($result);

    if(Num($row['total']) != 0){
        return 1;
    }else{
        return 0;
    }
}

function getApplicationResources($filename){
    global $db;
    $sql = " SELECT * FROM tblapplicationresources".
        " WHERE filename='$filename' ";

    $result = DB_query($sql,$db);
    $row = DB_fetch_array($result);
    if($row){
        return $row['applicationresourceid'];
    }else{
        return '';
    }
}

/**
 * LogMe() - save what you want to log into tblsystemlog
 * @author	Tran Hong Quang	-	email: quangth@vtm.co.jp
 * @param string $msg	- the message you want to save
 *
 */
function LogMe($db,$msg,$searchableKey=''){
    if ($searchableKey!=''){
        $sql =	" SELECT systemlogid FROM tblsystemlog WHERE searchablekey='$searchableKey'";

        $result = DB_query($sql,$db);
        $ret = DB_num_rows($result);
        if($result) {
            @DB_free_result($result);
        }
        if (Num($ret)>0){
            return; // This kind of record has been added
        }
    }

    if (mb_strlen($msg,'UTF-8')>250){
        $msg = substr($msg,0,250);  // The field length is 300. Reserve for some ' may add
    }
    $msg = DB_escape_string($msg);	// $msg formed by coding, not directly from user input, so that quote_smart won't effect
    // for example, quote_smart detect that magic_quotes_gpc is on, the quote_smart won't do
    // anything because it expect Php did
    if ($searchableKey==''){
        $sql = " INSERT INTO tblsystemlog (content) VALUES ('$msg')";
    } else {
        $sql = " INSERT INTO tblsystemlog (content,searchablekey) VALUES ('$msg','$searchableKey')";
    }
    $result=DB_query($sql,$db);
    // No need to execute	@DB_free_result($result);

} // LogMe

/**
 * Thanks to Gavin Sharp for this regular expression to test validity of email addresses
 *
 */
function IsEmailAddress($TestEmailAddress){
    if (function_exists('preg_match')){
        if(preg_match("/^(([A-Za-z0-9]+_+)|([A-Za-z0-9]+\-+)|([A-Za-z0-9]+\.+)|([A-Za-z0-9]+\++))*[A-Za-z0-9]+@((\w+\-+)|(\w+\.))*\w{1,63}\.[a-zA-Z]{2,6}$/", $TestEmailAddress)){
            return true;
        } else {
            return false;
        }
    } else {
        if (strlen($TestEmailAddress)>5 AND Num(strstr($TestEmailAddress,'@'))>2 AND (Num(strstr($TestEmailAddress,'.co'))>3 OR Num(strstr($TestEmailAddress,'.org'))>3 OR Num(strstr($TestEmailAddress,'.net'))>3 OR Num(strstr($TestEmailAddress,'.edu'))>3 OR Num(strstr($TestEmailAddress,'.biz'))>3)){
            return true;
        } else {
            return false;
        }
    }
} // IsEmailAddress



/**
 * GetFileName - return only the file name of full path and file name
 * @author	quangth			-	email: quangth@vtm.co.jp
 * @param	$fullFilePath	- the full path including file name. For example /uts/includes/abc.php
 *
 * note: the separator must be /
 * 		 in case $fullFilePath is only the file name, the function is still working correct.
 *
 */
function GetFileName($fullFilePath){
    preg_match('/[^\/]+$/', $fullFilePath, $matches);
    if (is_array($matches) and isset($matches[0])){
        return $matches[0];
    } else {
        return '';
    }
} // GetFileName

/**
 * Goal:	- Read all content of file, line by line
 * 			- Parse and write data to
 */
function TimeRecorderLogScanner($date) {

    global $db;
    global $TA_LOG_PATH;
    global $selectedDatabase;
   

    $logFilePath = 'C:\Program Files (x86)\MitaProV2\\';

    $fileName = $logFilePath . 'MITACOACCESS.mdb';
    $stringData = "";

    if(!file_exists($fileName)){
        $myFile = "E:\\xampp\\htdocs\\trim\\log\\LogProcess.txt";
        $fh = fopen($myFile, 'a') or die("can't open file office");
        $stringData = "\n Can not open file  \n";
        fwrite($fh, $stringData);
        fclose($fh);
        //exit();
        echo '{success:false,msg:"Can not read database file at '.$fileName.'"}';die;
    }

    $db_access = odbc_connect("DRIVER={Microsoft Access Driver (*.mdb)}; DBQ=$fileName", "ADODB.Connection", "Wse@2021!#$", SQL_CUR_USE_ODBC);

    $sqlAccess = "SELECT C.MaChamCong, C.NgayCham, FORMAT(C.GioCham,'hh:mm:ss') AS ATTIME ".
        "FROM CheckInOut C ".
        "WHERE FORMAT(C.GioCham,'yyyy-mm-dd')='$date' ".
        "ORDER BY C.GioCham";

    $resultAccess = odbc_exec($db_access,$sqlAccess);

    $count = 0;

	$sqlUser = "SELECT userid, employeecardid FROM tblusers ".
        "WHERE  (terminatedate='0000-00-00' OR terminatedate>='$date') AND probationstart<='$date' ".
        "ORDER BY probationstart DESC ";
    $listUser = BaseService::pluck($sqlUser, 'userid', 'employeecardid');

    $sqlTALog = " SELECT * FROM `tbltimerecorderlog` WHERE `ondate`='$date' ";
    $listTALogDB = BaseService::pluck($sqlTALog, 'timerecorderlogid', 'atdatetime');

    $listTALog = array();
    while($row = odbc_fetch_array($resultAccess)){
        $cardId = $row['MaChamCong'];
        $onDate = $date;
        $direction = 1; //No in out
        $time = $onDate.' '.$row['ATTIME'];

        $listTALog[] = array(
            'employeecardid' => $cardId,
            'ondate' => $onDate,
            'direction' => $direction,
            'atdatetime' => $time,
        );

    }

    $list = array();
    foreach ($listTALog as $key => $item){
        $userid = isset($listUser[$item['employeecardid']]) ? $listUser[$item['employeecardid']] : null;
        $id = isset($listTALogDB[$item['atdatetime']]) ? $listTALogDB[$item['atdatetime']] : null;
        if(empty($cardId) || !empty($id)){continue;}
        $item['userid'] = $userid;
        $list[] = $item;
    }
	
    foreach ($list as $key => $item){
        DBService::table('tbltimerecorderlog')->insert($item);
    }
    $count = count($list);
	
	/*
    while($row = odbc_fetch_array($resultAccess)){

        //$cardId = str_pad($row['MaChamCong'], 5, '0',STR_PAD_LEFT);
        $cardId = $row['MaChamCong'];
        $onDate = $date;
        $direction = 1; //No in out
        //$time = is_object($row['ATTIME']) ? $row['ATTIME']->format('Y-m-d H:i:s') : '';
        $time = $row['ATTIME'];
        $time = $onDate.' '.$row['ATTIME'];

        $sqlUser = "SELECT userid FROM tblusers ".
            "WHERE employeecardid='$cardId' AND (terminatedate='0000-00-00' OR terminatedate>='$onDate') AND probationstart<='$onDate' ".
            "ORDER BY probationstart DESC LIMIT 0,1";
        $resultUser = DB_query($sqlUser, $db);

        if(DB_num_rows($resultUser) <= 0){
            continue;
        }

        $rowUser = DB_fetch_array($resultUser);
        $userId = $rowUser['userid'];

        $sqlCheck = "SELECT COUNT(*) AS total FROM tbltimerecorderlog ".
            "WHERE ondate='$onDate' AND employeecardid='$cardId' AND atdatetime='$time' AND direction=$direction";
        $resultCheck = DB_query($sqlCheck,$db);
        $rowCheck = DB_fetch_array($resultCheck);

        if($rowCheck['total'] == 0){

            $sqlIn = "INSERT INTO tbltimerecorderlog(userid,ondate,atdatetime,employeecardid,direction) " .
                "VALUES ('$userId','$onDate','$time','$cardId', $direction) ";

            mysqli_query($db,"SET NAMES 'utf8'");
            $result = mysqli_query($db,$sqlIn, MYSQLI_USE_RESULT);

            if ($result){
                $count ++;
            }

        }

    }
	*/

    //write log for scan
    $myFile = $TA_LOG_PATH;
    $fh = fopen($myFile, 'a') or die("can't open file");
    $stringData .= "\n $selectedDatabase $date: Scaned $count record \n";
    fwrite($fh, $stringData);
    fclose($fh);
    //end write log for scan

    unset($sql);
    unset($result);
    unset($count);

}

/**
 *  NIDEC wants to implement this rule
 * - The first In of day - add to In
 * - The first Out of day but there is In before - add to Out
 * - The first Out of day, no In before, and this Out before 8:00:00 - add to Out of previous day.
 *
 * Goal: This function scan tbluserworkhours for empty In/Out and look for relevant record from tbltimerecorderlog
 *
 * Ref: NIDEC_GeneralFindInOutTimeRecorderLog
 */
function FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate, $employeeID=''){
    global $db;
    global $ARR_SHIFT_BY_OFFICE;
    global $DAY_OFF_SHIFT_ID;
    global $HOLIDAY_SHIFT_ID;
    global $DRIVER_BD_POS_ID;
    global $DRIVER_SHIFT_ID;
    global $BD_OFFICE_ID;

    $cond = '';
    if($employeeID != ''){
        $cond = "AND userid='$employeeID'";
    }

    //Get list staff woman have take care baby
    $sqlTakeCareBaby = "SELECT userid FROM tblusers WHERE sex = 0 AND is_have_baby=1";
    $arrUserIds = BaseService::pluck($sqlTakeCareBaby, 'userid');

    //Get data inc
    //$sqlInc = " SELECT user_id, date FROM tbl_annual_increase_baby WHERE (date BETWEEN '$fromDate' AND '$toDate') ";
    //$results = BaseService::getList($sqlInc);
    $dataIncBaby = array();
    //foreach ($results as $temp) {
    //    $dataIncBaby[$temp['user_id'].'_'.$temp['date']] = $temp['increament_hour'];
    //}

    $sql =	" SELECT * FROM tbluserworkhours " .
        " WHERE (dateworked BETWEEN '$fromDate' AND '$toDate') $cond" .
        " ORDER BY dateworked ";

    $result = DB_query($sql,$db);
	//echo $sql;die;
    while ($row = DB_fetch_array($result)) {

        $tableId = $row['userworkhourid'];
        $userID = $row['userid'];
        $onDate = $row['dateworked'];
        $isLock = Num($row['locked']) == 1 ? true : false;
        $posId = getPos($userID);

        if($isLock || isTerminateOnDate($userID, $onDate)){
            continue;
        }

        // In record
        $sqlIn =" SELECT atdatetime AS indatetime FROM tbltimerecorderlog " .
            " WHERE userid='$userID' AND ondate='$onDate'" .
            " ORDER BY atdatetime ASC LIMIT 0,1 ";
        $resultIn = DB_query($sqlIn,$db);
        $rowIn = DB_fetch_array($resultIn);

        $inDateTime = isset($rowIn['indatetime']) ? $rowIn['indatetime'] : '';

        // Out record
        $sqlOut =	" SELECT atdatetime AS outdatetime FROM tbltimerecorderlog " .
            " WHERE userid='$userID' AND ondate='$onDate'" .
            " ORDER BY atdatetime DESC LIMIT 0,1 ";
        $resultOut = DB_query($sqlOut,$db);
        $rowOut = DB_fetch_array($resultOut);

        $outDateTime = isset($rowOut['outdatetime']) ? $rowOut['outdatetime'] : '';

		
		
        if($outDateTime == $inDateTime){
            $outDateTime = '';
        }

        $sql = "UPDATE tbluserworkhours SET fromdatetime='$inDateTime', fromdatetime_byrecorder='$inDateTime', ".
            "todatetime='$outDateTime', todatetime_byrecorder='$outDateTime' ".
            "WHERE userworkhourid=$tableId ";
        DB_query($sql,$db);

        //Check workhour of employee
        $timeIn   = new DateTime($inDateTime);
        $timeOut  = new DateTime($outDateTime);
        $interval = $timeIn->diff($timeOut);
        $workHour = (int) $interval->format("%H");
        $workHourActual = (int) $interval->format("%H:%i");
        if (in_array($userID, $arrUserIds) && Num($workHour) >= 8 && !isset($dataIncBaby[$userID.'_'.$onDate])) {
            $sqlInc = "INSERT INTO `tbl_annual_increase_baby`(`user_id`,`increament_hour`,`date`,`work_hour`) VALUES ('$userID',1,'$onDate','$workHourActual')";
            DB_query($sqlInc, $db);
        }

        //Setting Shift and time
        /*$sqlOff = "SELECT officeid FROM tblusers WHERE userid='$userID'";
        $resultOff = DB_query($sqlOff, $db);
        $rowOff = DB_fetch_array($resultOff);*/

        $shiftID = $ARR_SHIFT_BY_OFFICE[$BD_OFFICE_ID];
        $shiftID = $posId == $DRIVER_BD_POS_ID ? $DRIVER_SHIFT_ID : $shiftID;
        $shiftID = $shiftID != '' ? $shiftID : 1;

        $tmp = explode("-", $onDate);
        $d = $tmp[2];
        $m = Num($tmp[1]) + 0;
        $y = Num($tmp[0]) + 0;

        $shiftID = isWeekDate($onDate, 'SUN') ? $DAY_OFF_SHIFT_ID : $shiftID;

        $sqlHoliday = "SELECT * FROM tblholidays WHERE holidaydate='$onDate'";
        $resultHoliday = DB_query($sqlHoliday, $db);
        $isHoliday = DB_num_rows($resultHoliday) == 0 ? false : true;
        $otTypeHoliday = 0;

        if($isHoliday){
            $rowHoliday = DB_fetch_array($resultHoliday);
            $otTypeHoliday = $rowHoliday['overtimeid'];
        }

        if(Num($otTypeHoliday) == 5){
            $shiftID = $HOLIDAY_SHIFT_ID;
        }else if(Num($otTypeHoliday) != 0){
            $shiftID = $DAY_OFF_SHIFT_ID;
        }

        /*if($shiftID != $HOLIDAY_SHIFT_ID && $shiftID != $DAY_OFF_SHIFT_ID){

            if($posId == 20){
                $sqlShift = "SELECT * FROM tblworkshifts WHERE shiftid=$shiftID";
                $resultShift = DB_query($sqlShift, $db);
                $rowShift = DB_fetch_array($resultShift);

                $startTime = $onDate." ".$rowShift['workstart'];
                $endTime = $onDate." ".$rowShift['workend'];

                $sql = "UPDATE tbluserworkhours SET fromdatetime='$startTime', fromdatetime_byrecorder='$startTime', ".
                    "todatetime='$endTime', todatetime_byrecorder='$endTime' ".
                    "WHERE userworkhourid=$tableId ";

                DB_query($sql,$db);
            }

        }*/
        $sqlCheckExist = "SELECT COUNT(*) AS total FROM tblshiftkeys WHERE userid='$userID' AND ofmonth='$m' and ofyear='$y'";
        $resultCheckExist = DB_query($sqlCheckExist, $db);
        $rowCheckExist = DB_fetch_array($resultCheckExist);

        if(Num($rowCheckExist['total']) == 0){

            $sqlCreateShift = "INSERT INTO `tblshiftkeys`(`userid`,`ofmonth`,`ofyear`,`d$d`) VALUES ('$userID','$m','$y','$shiftID')";

        }else{

            $sqlCreateShift = "UPDATE tblshiftkeys SET d$d='$shiftID' WHERE userid='$userID' AND ofmonth='$m' and ofyear='$y'";

        }
        DB_query($sqlCreateShift, $db);

    }

} // FindInOutTimeRecorderLogByWorkHourEmpty



/*
 * This function will re-calculate only marked records of tbluserworkhours
 *
 */
function RecalculateShiftForMarkedRecords($fromDate, $toDate, $userID=''){
    global $db;
    global $CLEANER_POS_ID;
    global $MATERNITY_STATUS_ID;
    global $ARR_LONG_LEAVE_STATUS_ID;
    global $ARR_ANNUAL_LEAVE_TYPE;

    $cond = $userID != '' ? "AND userid='$userID'" : '';

    $sql =	" SELECT userid, dateworked, getShiftKey(userid,dateworked) AS shiftkey " .
        " FROM tbluserworkhours " .
        " WHERE (dateworked BETWEEN '$fromDate' AND '$toDate') $cond".
        " ORDER BY dateworked";

    $result = DB_query($sql,$db);

    while ($row = DB_fetch_array($result)) {

        $userID = $row['userid'];
        $shiftID = $row['shiftkey'];
        $onDate = $row['dateworked'];
        $statusId = getCurrentStatus($userID, $onDate);

        $month = getDmy($onDate, 1);
        $year = getDmy($onDate, 0);

        if(getLocked($userID, $onDate, $db)){
            continue;
        }

        if(isTerminateOnDate($userID, $onDate) || !isWorkingOnDate($userID, $onDate) || isForeigner($userID) || getPos($userID) == $CLEANER_POS_ID || in_array($statusId, $ARR_LONG_LEAVE_STATUS_ID)){

            $sql = "DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate'";
            DB_query($sql, $db);
            CalculateAnnual($userID, $month, $year, 'RECALC_SHIFT_DELETE');
            continue;

        }

        // If have not shift for this user then create it
        // Begin Create Shift
        if(Num($shiftID) == -1000){
            $sqlCreateShift = "INSERT INTO tblshiftkeys(userid,ofmonth,ofyear) VALUES('$userID','$month','$year')";
            DB_query($sqlCreateShift,$db);

            $shiftID = 1;
        }
        // End Create Shift
        GetOTByDefault($userID, $shiftID, $onDate);

    }

} // RecalculateShiftForMarkedRecords

/**
 *
 *
 *
 */
function OverTimeCalculation($userID,$shiftID,$onDate,$shiftStartTime,$shiftEndTime,$defaultOTEarlyID,$defaultOTLateID,$fromDateTime,$toDateTime,$dayOffShift){
    global $db;
    global $DRIVER_SG_POS_ID;
    global $DRIVER_BD_POS_ID;
    global $ARR_SHIFT_BY_OFFICE;
    global $DRIVER_SHIFT_ID;
    global $AFTER_MATERNITY_STATUS_ID;
    global $BD_OFFICE_ID;

    $constRoundedOT = 959; // Half an hour.
    $otLate = 0;
    $otEarly = 0;
    $otLateID = $defaultOTLateID;
    $otEarlyID = $defaultOTEarlyID;
    $totalOT = 0;

    $posId = getPos($userID);
    $isDriver = $posId == $DRIVER_SG_POS_ID || $posId == $DRIVER_BD_POS_ID ? true : false;

    $isRoundOT = isRoundOT1h($userID);

    /*$sqlOff = "SELECT officeid FROM tblusers WHERE userid='$userID'";
    $resultOff = DB_query($sqlOff, $db);
    $rowOff = DB_fetch_array($resultOff);*/

    $baseShiftId = $ARR_SHIFT_BY_OFFICE[$BD_OFFICE_ID];
    $baseShiftId = $posId == $DRIVER_BD_POS_ID ? $DRIVER_SHIFT_ID : $baseShiftId;
    $baseShiftId = $baseShiftId != '' ? $baseShiftId : 1;

    $retOT['earlytypeid'] = $otEarlyID;
    $retOT['timeearly'] = $otEarly;
    $retOT['latetypeid'] = $otLateID;
    $retOT['timelate'] = $otLate;
    $retOT['totalOT'] = $totalOT;

    if(getLocked($userID, $onDate, $db)){
        return $retOT;
    }

    $toTime = GetDateOrTimePart($toDateTime, false);
    $fromTime = GetDateOrTimePart($fromDateTime, false);

    if($dayOffShift){

        if ($toDateTime != '' && $toTime != '00:00:00' && $fromDateTime != '' && $fromTime != '00:00:00'){

            $sqlShift = "SELECT * FROM tblworkshifts WHERE shiftid=$baseShiftId";
            $resultShift = DB_query($sqlShift, $db);
            $rowShift = DB_fetch_array($resultShift);

            $shiftStartDateTime = $onDate." ".$rowShift['workstart'];

            $tmp = explode(":", $rowShift['workend']);
            $maxShiftEndTime = (Num($tmp[0]) + 4).":".$tmp[1];
            $shiftEndDateTime = $onDate." ".$maxShiftEndTime;

            $lunchStart = $rowShift['lunch_start'];
            $lunchEnd = $rowShift['lunch_end'];
            $diffLunch = differenceDateTime($lunchStart, $lunchEnd);

            if($fromDateTime < $shiftStartDateTime){
                $fromDateTime = $shiftStartDateTime;
            }

            if($toDateTime > $shiftEndDateTime){
                $toDateTime = $shiftEndDateTime;
            }

            if($fromDateTime < $onDate.' '.$lunchStart){

                if($toDateTime < $onDate.' '.$lunchStart){

                    $otLate = differenceDateTime($fromDateTime, $toDateTime);
                }else if ($toDateTime >= $onDate.' '.$lunchStart && $toDateTime <= $onDate.' '.$lunchEnd){

                    $otLate = differenceDateTime($fromDateTime, $onDate.' '.$lunchStart);
                }else{

                    $otLate = differenceDateTime($fromDateTime, $toDateTime);
                    $otLate = Num($otLate) - Num($diffLunch);
                }
            }else if($fromDateTime >= $onDate.' '.$lunchStart && $fromDateTime <= $onDate.' '.$lunchEnd){

                if($toDateTime >= $onDate.' '.$lunchStart && $toDateTime <= $onDate.' '.$lunchEnd){

                    $otLate = 0;
                }else if($toDateTime >= $onDate.' '.$lunchEnd){

                    $otLate = differenceDateTime($onDate.' '.$lunchEnd, $toDateTime);
                }
            }else if($fromDateTime >= $onDate.' '.$lunchEnd){

                $otLate = differenceDateTime($fromDateTime, $toDateTime);
            }

            if($isRoundOT){
                if (Num($otLate) >= 3600){
                    $otLate = (Num($otLate)-(Num($otLate) % 3600))/60;
                }else{
                    $otLate = 0;
                }
            }else{
                $otLate = floor(Num($otLate) / 60);
                $otLate = Num($otLate) > 0 ? $otLate : 0;
            }

            $totalOT = $otEarly + Num($otLate);

        }

    }else{

        if ($toDateTime != '' && $toTime != '00:00:00' && $fromDateTime != '' && $fromTime != '00:00:00'){

            //AFTER MATERNITY
            /*$statusId = getCurrentStatus($userID, $onDate);
            if($statusId == $AFTER_MATERNITY_STATUS_ID){
               $tmp = explode(':', $shiftEndTime);
               $newTime = $tmp[0] - 1;
               $shiftEndTime = "$newTime:".$tmp[1].":00";
            }*/

            $shiftEndDateTime = "$onDate $shiftEndTime";
            $otLate = differenceDateTime($shiftEndDateTime, $toDateTime);

            if($isRoundOT){
                if (Num($otLate) >= 3600){
                    $otLate = (Num($otLate)-(Num($otLate) % 3600))/60;
                }else{
                    $otLate = 0;
                }
            }else{
                if(Num($otLate) > $constRoundedOT || $isDriver){
                    $otLate = floor(Num($otLate) / 60);
                }else{
                    $otLate = 0;
                }
            }

            $otLate = Num($otLate) > 0 ? $otLate : 0;

            if($posId == $DRIVER_SG_POS_ID && Num(differenceDateTime($fromTime, $shiftStartTime)) > 0){
                $otLate = Num($otLate) + 60;
            }

            $totalOT = $otEarly + Num($otLate);

        }

        if(Num($totalOT) > 240 && !$isDriver){
            $totalOT = 240;
        }

    }

    if(Num($totalOT) > 0){

        // Insert OT if not yet there
        $sql =	" SELECT * FROM tblovertimelist WHERE userid='$userID' AND otdate='$onDate'";
        $result = DB_query($sql, $db);
        $otRecordCounter = DB_num_rows($result);

        if(Num($otRecordCounter) == 0){

            $sql =	" INSERT INTO tblovertimelist(userid,otdate,overtimeearly,overtimeearly_autocalc,overtimeearlytypeid,".
                "overtimeearlytypeid_autocalc,overtimelate,overtimelate_autocalc,overtimelatetypeid,overtimelatetypeid_autocalc, ".
                "totalovertime, totalovertime_autocal,approved) " .
                " VALUES ('$userID','$onDate','$otEarly','$otEarly',$otEarlyID,$otEarlyID,'$otLate','$otLate',$otLateID,$otLateID, $totalOT, $totalOT, 1) ";
            DB_query($sql,$db);
            $retOT['overtimelistid'] = DB_Last_Insert_ID($db, 'tblovertimelist', '');

        }else{

            $sql =	" UPDATE tblovertimelist SET overtimeearly='$otEarly',overtimeearly_autocalc='$otEarly', ".
                "overtimeearlytypeid=$otEarlyID,overtimeearlytypeid_autocalc=$otEarlyID,overtimelate='$otLate', ".
                "overtimelate_autocalc='$otLate',overtimelatetypeid=$otLateID,overtimelatetypeid_autocalc=$otLateID, ".
                "totalovertime = $totalOT, totalovertime_autocal=$totalOT, approved=1 " .
                " WHERE userid='$userID' AND otdate='$onDate'";
            DB_query($sql,$db);


        }

    }else{
        $sql =	" DELETE FROM tblovertimelist WHERE userid='$userID' AND otdate='$onDate'";
        DB_query($sql,$db);
    }

    if(Num($totalOT) >= 120){
        $isMeal = 1;
    }else{
        $isMeal = 0;
    }

    $sql =	" UPDATE tbluserworkhours SET is_meal=$isMeal WHERE userid='$userID' AND dateworked='$onDate'";
    DB_query($sql,$db);

    $retOT['earlytypeid'] = $otEarlyID;
    $retOT['timeearly'] = $otEarly;
    $retOT['latetypeid'] = $otLateID;
    $retOT['timelate'] = $otLate;
    $retOT['totalOT'] = $totalOT;
    return $retOT;

} // OverTimeCalculation




/**
 * HR rule of NIDEC: Coming late or leave early - salary be deducted
 *
 * Step 1: Get In/Out by TimeRecorder of within-day Shift
 * Step 2: Get In/Out by TimeRecorder for OverNight Shift
 *
 * This function returns total early+late that was deducted to ZERO in case of "After Maternity". So that OT Calculation can be done correctly
 *
 * Note: timeDiff($firstTime,$lastTime) = $lastTime - $firstTime
 *
 */
function EarlyLateCalculation($userID,$shiftID,$onDate,$shiftStartTime,$shiftEndTime,$fromDateTime,$toDateTime){
    global $db;
    global $AFTER_MATERNITY_STATUS_ID;
    global $ARR_ANNUAL_LEAVE_TYPE;

    $exitEarly = 0;
    $goInLate = 0;
    $month = getDmy($onDate, 1);
    $year = getDmy($onDate, 0);

    if($fromDateTime == '' || $fromDateTime == '0000-00-00 00:00:00' || $toDateTime == '' || $toDateTime == '0000-00-00 00:00:00'){
        $sql =	" DELETE FROM tblshiftdurationcheck WHERE iodate='$onDate' AND userid='$userID'";
        DB_query($sql, $db);
        return 0;
    }

    $sqlShift = "SELECT * FROM tblworkshifts WHERE shiftid=$shiftID";
    $resultShift = DB_query($sqlShift, $db);
    $rowShift = DB_fetch_array($resultShift);

    $lunchStart = $rowShift['lunch_start'];
    $lunchEnd = $rowShift['lunch_end'];
    $diffLunch = differenceDateTime($lunchStart, $lunchEnd);

    $maxEarlyLateHour = (Num(differenceDateTime($shiftStartTime, $shiftEndTime)) - Num($diffLunch)) / 3600;

    $inDate = GetDateOrTimePart($fromDateTime, true);
    $outDate = GetDateOrTimePart($toDateTime, true);

    $shiftEndDateTime = $onDate . ' ' . $shiftEndTime;
    $shiftStartDateTime = $onDate . ' ' . $shiftStartTime;

    // Check Exit Early
    $diffTime = differenceDateTime($toDateTime,$shiftEndDateTime);

    if (Num($diffTime) > 0) {

        $toTime = GetDateOrTimePart($toDateTime, false);

        if ($toTime < $lunchStart) {
            $exitEarly = differenceDateTime($outDate . ' ' . $toTime, $shiftEndDateTime);
            $exitEarly = Num($exitEarly) - Num($diffLunch);
        } else if ($toTime >= $lunchStart && $toTime <= $lunchEnd) {
            $exitEarly = differenceDateTime($outDate . ' ' . $lunchEnd, $shiftEndDateTime);
        } else {
            $exitEarly = differenceDateTime($outDate . ' ' . $toTime, $shiftEndDateTime);
        }

        if(Num($exitEarly) >= 60){

            $tmpEarly = ceil(Num($exitEarly) / 3600);

            if(Num($exitEarly) % 3600 < 60 && Num($exitEarly) % 3600 > 0){
                $exitEarly = Num($tmpEarly) - 1;
            }else{
                $exitEarly = $tmpEarly;
            }

            $exitEarly = Num($exitEarly) > $maxEarlyLateHour ? $maxEarlyLateHour : $exitEarly;
        }else{
            $exitEarly = 0;
        }

    }

    // Check Go-In late
    $diffTime = differenceDateTime($shiftStartDateTime, $fromDateTime);

    if (Num($diffTime) > 0){

        $fromTime = GetDateOrTimePart($fromDateTime, false);

        if($fromTime < $lunchStart){
            $goInLate = differenceDateTime($shiftStartDateTime, $inDate .' ' . $fromTime);
        }else if($fromTime >= $lunchStart && $fromTime <= $lunchEnd){
            $goInLate = differenceDateTime($shiftStartDateTime,$inDate .' '.$lunchStart);
        }else{
            $goInLate = differenceDateTime($shiftStartDateTime,$inDate .' ' . $fromTime);
            $goInLate = Num($goInLate) - Num($diffLunch);
        }

        if(Num($goInLate) >= 60){
            $tmpLate = ceil(Num($goInLate) / 3600);

            if(Num($goInLate) % 3600 < 60 && Num($goInLate) % 3600 > 0){
                $goInLate = Num($tmpLate) - 1;
            }else{
                $goInLate = $tmpLate;
            }

            $goInLate = Num($goInLate) > $maxEarlyLateHour ? $maxEarlyLateHour : $goInLate;
        }else{
            $goInLate = 0;
        }

    }

    //AFTER MATERNITY
    $statusId = getCurrentStatus($userID, $onDate);
    if($statusId == $AFTER_MATERNITY_STATUS_ID){
        if(Num($exitEarly) > 0){
            $exitEarly--;
        }else if(Num($goInLate) > 0){
            $goInLate--;
        }
    }

    if (Num($exitEarly) > 0 || Num($goInLate) > 0){

        $sqlLeave = "SELECT SUM(leaveamount) as total_leave FROM tbluserleaves ".
            "WHERE leavedate='$onDate' AND userid='$userID' AND approved=1 AND sysmarker=0";
        $resultLeave = DB_query($sqlLeave,$db);
        $rowLeave = DB_fetch_array($resultLeave);
        $leaveAmount = $rowLeave['total_leave'];

        if(Num($leaveAmount) > 0){

            if(Num($exitEarly) > 0){
                if($leaveAmount >= $exitEarly){
                    $leaveAmount = Num($leaveAmount) - Num($exitEarly);
                    $exitEarly = 0;
                }else{
                    $exitEarly = Num($exitEarly) - Num($leaveAmount);
                    $leaveAmount = 0;
                }
            }

            if(Num($goInLate) > 0 && Num($leaveAmount) > 0){
                if($leaveAmount >= $goInLate){
                    $goInLate = 0;
                }else{
                    $goInLate = Num($goInLate) - Num($leaveAmount);
                }
            }

        }

        if(Num($exitEarly) == 4 || Num($exitEarly) == 8){
            transferEarlyLateToAnnualLeave($userID, $onDate, $exitEarly, 1);
            $exitEarly = 0;
        }else{
            $sql = "DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1 AND is_early=1";
            DB_query($sql, $db);
            CalculateAnnual($userID, $month, $year, 'EARLY_DELETE');
        }

        if(Num($goInLate) == 4 || Num($goInLate) == 8){
            transferEarlyLateToAnnualLeave($userID, $onDate, $goInLate, 0);
            $goInLate = 0;
        }else{
            $sql = "DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1 AND is_late=1";
            DB_query($sql, $db);
            CalculateAnnual($userID, $month, $year, 'LATE_DELETE');
        }

        if (Num($exitEarly) > 0 || Num($goInLate) > 0){

            $sql =	"SELECT * FROM tblshiftdurationcheck WHERE iodate='$onDate' AND userid='$userID'";
            $result = DB_query($sql, $db);

            if (DB_num_rows($result) == 0){

                $sql =	" INSERT INTO tblshiftdurationcheck (iodate,userid,shiftid,shiftstart,shiftend,early,late,sysmarker) " .
                    " VALUES('$onDate','$userID',$shiftID,'$fromDateTime','$toDateTime',$exitEarly,$goInLate,1)";
                DB_query($sql, $db);

            } else {

                $sql =	" UPDATE tblshiftdurationcheck SET shiftid=$shiftID,shiftstart='$fromDateTime',shiftend='$toDateTime',early=$exitEarly,late=$goInLate " .
                    " WHERE iodate='$onDate' AND userid='$userID'";
                DB_query($sql, $db);

            }

        }else{
            $sql =	"DELETE FROM tblshiftdurationcheck WHERE iodate='$onDate' AND userid='$userID'";
            DB_query($sql, $db);
        }

    } else {

        $sql =	"DELETE FROM tblshiftdurationcheck WHERE iodate='$onDate' AND userid='$userID'";
        DB_query($sql, $db);

        $sql = "DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1 AND (is_early=1 OR is_late=1)";
        DB_query($sql, $db);

        CalculateAnnual($userID, $month, $year, 'EL_CALC_DELETE');

    }

} // EarlyLateCalculation

//Calculate Annual
function CalculateAnnual($userId, $month, $year, $note = ''){

    global $db;
    global $ANNUAL_LEAVE_TYPE;

    $lastDay = getLastDayOfMonth($month, $year);
    $sql = "SELECT al.userid, al.terminatedate, al.annual_remain, abm.start_annual, ai.annual_increase, us.probationend FROM tblannualleaves al ".
        "LEFT JOIN tblusers us ON us.userid=al.userid ".
        "LEFT JOIN tbl_annual_by_month abm ON abm.user_id=al.userid AND abm.year=al.ofyear AND abm.month=$month ".
        "LEFT JOIN tbl_annual_increase ai ON ai.user_id=al.userid AND ai.year=al.ofyear AND ai.month=$month ".
        "WHERE al.userid='$userId' AND al.ofyear=$year";
    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){

        $userId = $row['userid'];
        $remain = $row['annual_remain'];
        $terminateDate = $row['terminatedate'];
        $permanentDate = $row['probationend'];
        $startAnnual = $row['start_annual'];
        $annualIncrease = $row['annual_increase'];

        $sqlCheck = "SELECT SUM(leaveamount) as total_leave FROM tbluserleaves ".
            "WHERE leavetypeid IN $ANNUAL_LEAVE_TYPE AND approved=1 AND userid='$userId' AND ".
            "leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'";
        $resultCheck = DB_query($sqlCheck, $db);
        $rowCheck = DB_fetch_array($resultCheck);

        $leave = Num($rowCheck['total_leave']) / 8;

        $annualRemain = Num($startAnnual) - Num($leave) + Num($annualIncrease);

        if($annualRemain != Num($remain)){

            if(Num($annualRemain) > 0){
                $sqlLeave = "SELECT * FROM tbluserleaves WHERE leavetypeid IN(6) AND approved=1 ".
                    "AND userid='$userId' AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-31'";
                $resultLeave = DB_query($sqlLeave, $db);

                while($rowLeave = DB_fetch_array($resultLeave)){

                    if($rowLeave['leaveamount'] <= Num($annualRemain)*8){
                        $sqlUpdate = "UPDATE tbluserleaves SET leavetypeid=5 WHERE userleaveid=".$rowLeave['userleaveid'];
                        DB_query($sqlUpdate, $db);

                        $annualRemain = Num($annualRemain) - (Num($rowLeave['leaveamount']) / 8);
                    }

                }
            }

            $sqlUp = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE userid='$userId' AND ofyear=$year";
            DB_query($sqlUp, $db);

            $isTerminate = 0;
            if($terminateDate != '0000-00-00') {

                $isTerminate = 1;
                $tmpEnd = explode("-", $permanentDate);
                $testDate = (Num($tmpEnd[0])+1)."-".$tmpEnd[1]."-".$tmpEnd[2];

                if(Num(differenceDateTime($terminateDate, $testDate)) < 0){ //If over 12 months

                    $dateTMP = explode("-", $terminateDate);
                    $ofMonthAnnual = $dateTMP[1];
                    $ofYearAnnual = $dateTMP[0];
                    $ofDayAnnual = $dateTMP[2];

                    $annualDeduct = 12 - Num($ofMonthAnnual);

                    if($ofDayAnnual != getLastDayOfMonth($ofMonthAnnual, $ofYearAnnual)){
                        $annualDeduct++;
                    }

                    $actualBalance = Num($annualRemain) - Num($annualDeduct);

                    $sqlUp = "UPDATE tblannualleaves SET actualbalance=$actualBalance WHERE userid='$userId' AND ofyear=$year";
                    DB_query($sqlUp, $db);

                }

            }

            writeAnnualLog($userId, date('Y-m-d'), $note, 'Calculate', 0, $remain, $isTerminate, $annualRemain);

        }

    }

}

function reCalcAnnual($userId, $onDate, $leaveInfo){
    global $db;

    $tmp = explode("-", $onDate);
    $ofYear = $tmp[0];

    //UPDATE ANNUAL
    $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' AND ofyear=$ofYear";
    $resultAnnual = DB_query($sqlAnnual, $db);
    $rowAnnual = DB_fetch_array($resultAnnual);

    $annualId = $rowAnnual['annualleaveid'];
    $basicRemain = $rowAnnual['annual_remain'] == '' ? 0 : $rowAnnual['annual_remain'];
    $annualRemain = $basicRemain;

    $leaveDays = Num($leaveInfo['leaveamount']) == 8 ? 1 : 0.5;
    if($annualId != ''){
        $annualRemain = Num($annualRemain) + Num($leaveDays);
        $sqlAnnual = "UPDATE tblannualleaves SET annual_remain=$annualRemain WHERE annualleaveid=$annualId";
        DB_query($sqlAnnual, $db);
        writeAnnualLog($userId, $onDate, 'reCalcAnnual Function', 'Add', 0, $basicRemain, $leaveDays, $annualRemain);
    }

}

function transferEarlyLateToAnnualLeave($userId, $onDate, $earlyLate, $isEarly = 0){
    global $db;
    global $UNEXPECTED_ANNUAL_LEAVE_ID;
    global $UNEXPECTED_LEAVE_ID;

    $earlyLateDays = Num($earlyLate) == 8 ? 1 : 0.5;
    $sysMarker = 1;
    $month = getDmy($onDate, 1);
    $year = getDmy($onDate, 0);

    //UPDATE ANNUAL
    $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' AND ofyear=$year";
    $resultAnnual = DB_query($sqlAnnual, $db);
    $rowAnnual = DB_fetch_array($resultAnnual);

    $annualRemain = $rowAnnual['annual_remain'] == '' ? 0 : $rowAnnual['annual_remain'];

    if($isEarly){

        $sqlCheck =	" SELECT * FROM tbluserleaves WHERE userid='$userId' AND leavedate='$onDate' AND is_early=1";
        $resultCheck = DB_query($sqlCheck, $db);
        $recordCount = DB_num_rows($resultCheck);

        if (Num($recordCount) == 0){

            $leaveTypeId = $UNEXPECTED_ANNUAL_LEAVE_ID;
            if($annualRemain < $earlyLateDays){
                $leaveTypeId = $UNEXPECTED_LEAVE_ID;
            }

            $sql =	" INSERT INTO tbluserleaves (userid, leavedate, leavetypeid, leaveamount, sysmarker, is_early, comment, approved) " .
                " VALUES ('$userId','$onDate', $leaveTypeId, $earlyLate, $sysMarker, 1, 'Chuyển từ về sớm', 1)";

        }else{

            $rowCheck = DB_fetch_array($resultCheck);
            $leaveDays = Num($rowCheck['leaveamount']) == 8 ? 1 : 0.5;
            $leaveTypeId = $rowCheck['leavetypeid'];

            if(Num($annualRemain) + Num($leaveDays) >= $earlyLateDays && $leaveTypeId == $UNEXPECTED_ANNUAL_LEAVE_ID){

                $sql =	" UPDATE tbluserleaves SET leaveamount=$earlyLate, leavetypeid=$UNEXPECTED_ANNUAL_LEAVE_ID ".
                    "WHERE userid='$userId' AND leavedate='$onDate' AND is_early=1";

            }else{

                $sql =	" UPDATE tbluserleaves SET leaveamount=$earlyLate, leavetypeid=$UNEXPECTED_LEAVE_ID ".
                    "WHERE userid='$userId' AND leavedate='$onDate' AND is_early=1";

            }

        }

        DB_query($sql, $db);

    }else{

        $sqlCheck =	" SELECT * FROM tbluserleaves WHERE userid='$userId' AND leavedate='$onDate' AND is_late=1";
        $resultCheck = DB_query($sqlCheck, $db);
        $recordCount = DB_num_rows($resultCheck);

        if (Num($recordCount) == 0){

            $leaveTypeId = $UNEXPECTED_ANNUAL_LEAVE_ID;
            if($annualRemain < $earlyLateDays){
                $leaveTypeId = $UNEXPECTED_LEAVE_ID;
            }

            $sql =	" INSERT INTO tbluserleaves (userid, leavedate, leavetypeid, leaveamount, sysmarker, is_late, comment, approved) " .
                " VALUES ('$userId','$onDate', $leaveTypeId, $earlyLate, $sysMarker, 1, 'Chuyển từ đi trễ', 1)";

        }else{

            $rowCheck = DB_fetch_array($resultCheck);
            $leaveDays = Num($rowCheck['leaveamount']) == 8 ? 1 : 0.5;
            $leaveTypeId = $rowCheck['leavetypeid'];

            if(Num($annualRemain) + Num($leaveDays) >= $earlyLateDays && $leaveTypeId == $UNEXPECTED_ANNUAL_LEAVE_ID){

                $sql =	"UPDATE tbluserleaves SET leaveamount=$earlyLate, leavetypeid=$UNEXPECTED_ANNUAL_LEAVE_ID ".
                    "WHERE userid='$userId' AND leavedate='$onDate' AND is_late=1";

            }else{

                $sql =	" UPDATE tbluserleaves SET leaveamount=$earlyLate, leavetypeid=$UNEXPECTED_LEAVE_ID ".
                    "WHERE userid='$userId' AND leavedate='$onDate' AND is_late=1";

            }

        }

        DB_query($sql, $db);
        CalculateAnnual($userId, $month, $year);

    }

}
/**
 * HR rule of NIDEC: Missing In or Out time recorder log will be temporarily added to Leave table.
 *
 *
 */
function LeaveCalculation($userID, $onDate, $fromDateTime, $toDateTime){
    global $db;
    global $UNEXPECTED_LEAVE_ID;
    global $UNEXPECTED_ANNUAL_LEAVE_ID;

    if(getLocked($userID, $onDate, $db)){
        return;
    }

    $sysMarker = 1;
    $workingHour = 8;

    $toTime = GetDateOrTimePart($toDateTime, false);
    $fromTime = GetDateOrTimePart($fromDateTime, false);

    $month = getDmy($onDate, 1);
    $year = getDmy($onDate, 0);

    $sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userID' AND ofyear=$year";
    $resultAnnual = DB_query($sqlAnnual, $db);
    $rowAnnual = DB_fetch_array($resultAnnual);

    $annualRemain = $rowAnnual['annual_remain'];

    $sqlLeave = "SELECT SUM(leaveamount) as total_leave FROM tbluserleaves WHERE leavedate='$onDate' AND userid='$userID' AND approved=1 AND sysmarker=0";
    $resultLeave = DB_query($sqlLeave,$db);
    $rowLeave = DB_fetch_array($resultLeave);
    $leaveHour = $rowLeave['total_leave'];

    $leaveHour = $workingHour - Num($leaveHour);
    $leaveTypeId = $UNEXPECTED_LEAVE_ID;

    if(($fromTime == '00:00:00' || $toTime == '00:00:00') && Num($leaveHour) > 0){

        CalculateAnnual($userID, $month, $year, 'LEAVE_CALC');

        $sql =	"SELECT * FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1";
        $result = DB_query($sql, $db);
        $recordCount = DB_num_rows($result);

        if (Num($recordCount) == 0){

            if(Num($leaveHour) == 8 || Num($leaveHour) == 4){
                $leaveDays = Num($leaveHour) == 8 ? 1 : 0.5;

                if($annualRemain >= $leaveDays){
                    $leaveTypeId = $UNEXPECTED_ANNUAL_LEAVE_ID;
                }/*else if($annualRemain == 0.5){
                    $sql =	" INSERT INTO tbluserleaves(userid, leavedate, leavetypeid, leaveamount, sysmarker, approved) " .
                        " VALUES ('$userID', '$onDate', $UNEXPECTED_ANNUAL_LEAVE_ID, 4, $sysMarker, 1)";
                    DB_query($sql, $db);
                    $leaveHour -= 4;
                }*/

            }

            $sql =	" INSERT INTO tbluserleaves(userid,leavedate,leavetypeid,leaveamount,sysmarker, approved) " .
                " VALUES ('$userID','$onDate', $leaveTypeId, $leaveHour, $sysMarker, 1)";

        }else{

            $lastestId = 0;

            if(Num($leaveHour) == 8 || Num($leaveHour) == 4) {
                $leaveDays = Num($leaveHour) == 8 ? 1 : 0.5;

                if($annualRemain >= $leaveDays){
                    $leaveTypeId = $UNEXPECTED_ANNUAL_LEAVE_ID;
                }/*else if($annualRemain == 0.5){

					$row = DB_fetch_array($result);
					if($recordCount > 1){
						$sql = "DELETE FROM tbluserleaves WHERE userleaveid=".$row['userleaveid'];
						DB_query($sql, $db);
					}

                    $sql =	" INSERT INTO tbluserleaves(userid, leavedate, leavetypeid, leaveamount, sysmarker, approved) " .
                        " VALUES ('$userID', '$onDate', $UNEXPECTED_ANNUAL_LEAVE_ID, 4, $sysMarker, 1)";
                    DB_query($sql, $db);
					$lastestId = DB_Last_Insert_ID($db, 'tbluserleaves', '');
                    $leaveHour -= 4;
                }*/

            }

            $sql = " UPDATE tbluserleaves SET leaveamount=$leaveHour, leavetypeid=$leaveTypeId ".
                " WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1";

        }

        DB_query($sql, $db);

    }else{

        $sql =	"DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate' AND sysmarker=1 AND is_early=0 AND is_late=0";
        DB_query($sql, $db);

    }

    CalculateAnnual($userID, $month, $year, 'LEAVE_CALC');

} // LeaveCalculation


/**
 * Nidec want to create empty work day for one user
 *
 *
 */

function CreateWorkDayForOneUser($employeeID,$fromDate,$toDate){

    global $db;

    $numOfDay = Num(differenceDateTime($fromDate,$toDate))/(60*60*24);
    $defaultShiftKeyID = 1;

    for ($i = 0; $i <= $numOfDay; $i++) {

        $onDate = Date_Add_In_YMDFormat($fromDate, $i);

        if(isTerminateOnDate($employeeID, $onDate)){
            continue;
        }

        $sql =	" SELECT userworkhourid FROM tbluserworkhours " .
            " WHERE userid='$employeeID' AND dateworked='$onDate'";
        $workHourResult = DB_query($sql,$db);

        if (DB_num_rows($workHourResult) == 0){
            $sql =	" INSERT INTO tbluserworkhours (userid,dateworked,shiftid) " .
                " VALUES ('$employeeID','$onDate',$defaultShiftKeyID)";
            DB_query($sql,$db);
        }

        if( $workHourResult ) {
            @DB_free_result($workHourResult);
        }

    }
}

/**
 * Nidec want to create empty work day for all working staff.
 *
 *
 */
function PreCreateWorkDay($startDay, $numOfDay){
    global $db;

    $defaultShiftKeyID = 1;

    for ($i = 0; $i <= Num($numOfDay); $i++) {

        $sql = "SELECT userid FROM tblusers WHERE sys=0";
        $result = DB_query($sql, $db);

        while($row = DB_fetch_array($result)){

            $employeeID = $row['userid'];

            $sql =	" SELECT userworkhourid FROM tbluserworkhours " .
                " WHERE userid='$employeeID' AND dateworked=DATE_ADD('$startDay',INTERVAL $i DAY) LIMIT 0,1 ";

            $workHourResult = DB_query($sql,$db);

            if (DB_num_rows($workHourResult) == 0){
                $sql =	" INSERT INTO tbluserworkhours (userid,dateworked,shiftid) " .
                    " VALUES ('$employeeID',DATE_ADD('$startDay',INTERVAL $i DAY), $defaultShiftKeyID)";

                DB_query($sql,$db);
            }

            if( $workHourResult ) {
                @DB_free_result($workHourResult);
            }

        }

    } // for
} //PreCreateWorkDay


/**
 * To used in Shift Key Assignment which is used by Team leader.
 *
 * Step 1: Get In/Out by TimeRecorder of within-day Shift
 * Step 2: Get In/Out by TimeRecorder for OverNight Shift
 *
 * Note: Auto adjust OUT to within the same day with dateworked if the Shift is within-a-day. Check the flag $outAdjust
 *
 * Ref: - This function is called from Shift Assigment (ShiftAssignmentbyDept.php).
 * 		- There is nearly the same function which is NIDEC_CalcAWorkDay, which is called in Shift Key (ShiftKeyTab.php)
 *
 */
function GetOTByDefault($userID, $shiftID, $onDate){

    global $db;
    global $ARR_ANNUAL_LEAVE_TYPE;
    $retOT = array();

    if(isForeigner($userID)){
        return $retOT;
    }

    $sqlShift =	" SELECT * FROM tblworkshifts WHERE shiftid=$shiftID";
    $resultShift = DB_query($sqlShift, $db);
    $rowShift = DB_fetch_array($resultShift);

    $shiftStartTime = $rowShift['workstart'];
    $shiftEndTime = $rowShift['workend'];
    $defaultOTEarlyID = $rowShift['defaultotearlyid'];
    $defaultOTLateID = $rowShift['defaultotlateid'];
    $dayOffShift = $rowShift['dayoff'];

    $sqlTime = "SELECT * FROM tbluserworkhours WHERE userid='$userID' AND dateworked='$onDate'";
    $resultTime = DB_query($sqlTime, $db);
    $rowTime = DB_fetch_array($resultTime);

    $fromDateTime = $rowTime['fromdatetime'];
    $toDateTime = $rowTime['todatetime'];

    if ($dayOffShift){

        $retOT = OverTimeCalculation($userID,$shiftID,$onDate,$shiftStartTime,$shiftEndTime,$defaultOTEarlyID,$defaultOTLateID,$fromDateTime,$toDateTime,$dayOffShift);

        $sql = "DELETE FROM tbluserleaves WHERE userid='$userID' AND leavedate='$onDate'";
        DB_query($sql, $db);

        $sql =	" DELETE FROM tblshiftdurationcheck WHERE iodate='$onDate' AND userid='$userID'";
        DB_query($sql,$db);

        $month = getDmy($onDate, 1);
        $year = getDmy($onDate, 0);
        CalculateAnnual($userID, $month, $year, 'DAYOFF_DELETE');

    } else {

        $retOT = OverTimeCalculation($userID,$shiftID,$onDate,$shiftStartTime,$shiftEndTime,$defaultOTEarlyID,$defaultOTLateID,$fromDateTime,$toDateTime,$dayOffShift);
        EarlyLateCalculation($userID,$shiftID,$onDate,$shiftStartTime,$shiftEndTime,$fromDateTime,$toDateTime);
        LeaveCalculation($userID,$onDate,$fromDateTime,$toDateTime);

    }

    return $retOT;
} // GetOTByDefault


/**
 * Goal: Convert All Unicode Vietnamese language into ASCII 128 Vietnamese language
 *
 */
function UnsignedVietnamese($cs){
    $signedVietnamese=array('à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă',
        'ằ','ắ','ặ','ẳ','ẵ','è','é','ẹ','ẻ','ẽ','ê','�?'
    ,'ế','ệ','ể','ễ',
        'ì','í','ị','ỉ','ĩ',
        'ò','ó','�?','�?','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ'
    ,'�?','ớ','ợ','ở','ỡ',
        'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
        'ỳ','ý','ỵ','ỷ','ỹ',
        'đ',
        'À','�?','Ạ','Ả','Ã','Â','Ầ','Ấ','Ậ','Ẩ','Ẫ','Ă'
    ,'Ằ','Ắ','Ặ','Ẳ','Ẵ',
        'È','É','Ẹ','Ẻ','Ẽ','Ê','Ề','Ế','Ệ','Ể','Ễ',
        'Ì','�?','Ị','Ỉ','Ĩ',
        'Ò','Ó','Ọ','Ỏ','Õ','Ô','Ồ','�?','Ộ','Ổ','Ỗ','Ơ'
    ,'Ờ','Ớ','Ợ','Ở','Ỡ',
        'Ù','Ú','Ụ','Ủ','Ũ','Ư','Ừ','Ứ','Ự','Ử','Ữ',
        'Ỳ','�?','Ỵ','Ỷ','Ỹ',
        '�?');
    $unsignedVietnamese=array('a','a','a','a','a','a','a','a','a','a','a'
    ,'a','a','a','a','a','a',
        'e','e','e','e','e','e','e','e','e','e','e',
        'i','i','i','i','i',
        'o','o','o','o','o','o','o','o','o','o','o','o'
    ,'o','o','o','o','o',
        'u','u','u','u','u','u','u','u','u','u','u',
        'y','y','y','y','y',
        'd',
        'A','A','A','A','A','A','A','A','A','A','A','A'
    ,'A','A','A','A','A',
        'E','E','E','E','E','E','E','E','E','E','E',
        'I','I','I','I','I',
        'O','O','O','O','O','O','O','O','O','O','O','O'
    ,'O','O','O','O','O',
        'U','U','U','U','U','U','U','U','U','U','U',
        'Y','Y','Y','Y','Y',
        'D');
    return str_replace($signedVietnamese,$unsignedVietnamese,$cs);
} // UnsignedVietnamese


/**
 * set_time_limit can not work with safe-mode=On in php.ini
 *
 * This function come over that problem by checking Safe-mode first.
 *
 */
function anymode_set_time_limit($limit) {
    if (!get_cfg_var('safe_mode')) {
        set_time_limit($limit);
    }
} // anymode_set_time_limit

function getDmy($onDate, $i){
    $tmp = explode("-", $onDate);
    return $tmp[$i];
}

function getLocked($userID, $dateworked, $db){

    $sql = "SELECT locked FROM tbluserworkhours WHERE userid='$userID' AND dateworked='$dateworked'";
    $result = DB_query($sql,$db);
    $row = DB_fetch_array($result);

    return isset($row['locked']) && $row['locked'] != '' ? $row['locked'] : 0;
}

function setLocked($userID, $onDate, $lock, $db){

    if($lock){
        $sql = "UPDATE tbluserworkhours SET locked=1 WHERE userid='$userID' AND dateworked='$onDate'";
        DB_query($sql,$db);
    }else{
        $sql = "UPDATE tbluserworkhours SET locked=0 WHERE userid='$userID' AND dateworked='$onDate'";
        DB_query($sql,$db);
    }

}

function getCurrentStatus($userId, $onDate){
    global $db;

    $sql = "SELECT userstatusid FROM tbluserstatushistory ".
        "WHERE userid='$userId' AND ondate<='$onDate' ORDER BY ondate DESC LIMIT 0,1";
    $result = DB_query($sql, $db);
    $row = DB_fetch_array($result);

    return $row['userstatusid'];
}

function getBrowser(){

    $u_agent = $_SERVER['HTTP_USER_AGENT'];
    $ub = '';

    if(preg_match('/MSIE/i',$u_agent)){

        $ub = "IE";

    }elseif(preg_match('/Firefox/i',$u_agent)){

        $ub = "MF";

    }elseif(preg_match('/Safari/i',$u_agent)){

        $ub = "AS";

    }elseif(preg_match('/Chrome/i',$u_agent)){

        $ub = "GC";

    }elseif(preg_match('/Flock/i',$u_agent)){

        $ub = "Flock";

    }elseif(preg_match('/Opera/i',$u_agent)){

        $ub = "Opera";

    }elseif(preg_match('/Netscape/i',$u_agent)){

        $ub = "Netscape";

    }

    return $ub;
}

function curPageURL(){

    $pageURL = 'http';

    $pageURL .= "://";

    if ($_SERVER["SERVER_PORT"] != "80") {

        $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];

    } else {

        $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];

    }

    return $pageURL;
}

function getAuthorization($fileName){

    global $db;
    $authorization = Array();

    $sql = "SELECT actionname FROM tblapplicationresources ar, tblactions a, tblemployeeactions ea WHERE a.actionid = ea.actionid AND ar.applicationresourceid = ea.applicationresourceid AND ar.filename='$fileName' AND ea.userid = '".$_SESSION['UserID']."' ";
    $result = DB_query($sql, $db);
    $countResult = DB_num_rows($result);
    $row = DB_fetch_array($result);
    @DB_free_result($result);

    if(Num($_SESSION['IsSysAdmin']) != 1 && Num($countResult) == 0){

        echo '<br/><br>';
        prnMsg(_('You do not have permission to use this function'),'INFORMATION');
        include_once('includes/xfooter.inc');
        exit();

    }

    if(Num($_SESSION['IsSysAdmin']) == 1 || $row['actionname'] == 'All Permision'){

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = true;

    }elseif($row['actionname'] == 'Approval'){

        $authorization['ReadOnly'] = true;
        $authorization['Approval'] = true;

    }elseif($row['actionname'] == 'Modify'){

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = false;

    }elseif($row['actionname'] == 'Read Only'){

        $authorization['ReadOnly'] = true;
        $authorization['Approval'] = false;

    }else{

        $authorization['ReadOnly'] = false;
        $authorization['Approval'] = true;

    }

    return $authorization;

}

function isWeekDate($onDate, $d){

    $dayArr = array('SAT' => 6, 'SUN' => 0, 'MON' => 1, 'TUE' => 2, 'WED' => 3, 'THU' => 4, 'FRI' => 5);

    if(date('w', strtotime($onDate)) == $dayArr[$d]){
        return true;
    }

    return false;
}

function isTerminateOnDate($userId, $onDate){
    global $db;

    $sql = "SELECT * FROM tblusers ".
        "WHERE userid='$userId' AND (terminatedate='0000-00-00' OR terminatedate>'$onDate')";
    $result = DB_query($sql, $db);

    return DB_num_rows($result) == 0 ? true : false;
}

function isWorkingOnDate($userId, $onDate){
    global $db;

    $sql = "SELECT * FROM tblusers ".
        "WHERE userid='$userId' AND probationstart<='$onDate'";
    $result = DB_query($sql, $db);

    return DB_num_rows($result) > 0 ? true : false;
}

function isForeigner($userId){
    global $db;

    $sql = "SELECT is_foreigner FROM tblusers WHERE userid='$userId'";
    $result = DB_query($sql, $db);
    $row = DB_fetch_array($result);

    return Num($row['is_foreigner']) == 1 ? true : false;
}

function getPos($userId){
    global $db;

    $sql = "SELECT companypositionid FROM tblemployeepositions WHERE userid='$userId'";
    $result = DB_query($sql, $db);
    $row = DB_fetch_array($result);

    return $row['companypositionid'];
}

function isRoundOT1h($userId){
    global $db;

    $sql = "SELECT dp.is_round_ot_1h FROM tblusers us ".
        "LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".
        "WHERE us.userid='$userId'";
    $result = DB_query($sql, $db);
    $row = DB_fetch_array($result);

    return Num($row['is_round_ot_1h']) == 1 ? true : false;
}

function getParameter($date){
    global $db;

    $sql = "SELECT * FROM tblparameters WHERE applieddate<='$date' ORDER BY applieddate DESC";
    $result = DB_query($sql, $db);
    $arrParam = array();
    $arrParamCheck = array();

    while($row = DB_fetch_array($result)){
        if(!in_array($row['confname'], $arrParamCheck)){
            $arrParamCheck[] = $row['confname'];
            $arrParam[$row['confname']] = $row['confvalue'];
        }
    }

    return $arrParam;
}

function writeLogToFile($filePath, $content){
    $fh = fopen($filePath, 'a') or die("can't open file");
    fwrite($fh, $content);
    fclose($fh);
}

function dayOfWeek($day,$month,$year){

    $jd = cal_to_jd(CAL_GREGORIAN,$month,$day,$year);
    $day = jddayofweek($jd,0);
    $thu = '';
    switch(Num($day))
    {
        case 0:
            $thu="Sun";
            break;
        case 1:
            $thu="Mon";
            break;
        case 2:
            $thu="Tue";
            break;
        case 3:
            $thu="Wed";
            break;
        case 4:
            $thu="Thu";
            break;
        case 5:
            $thu="Fri";
            break;
        case 6:
            $thu="Sat";
            break;
    }
    return $thu;

}

function writeAnnualLog($userId, $onDate, $changeBy, $changeType, $leaveId, $annualRemain, $annualChange, $annualAfterChange){

    global $db;

    $sessionUserId = isset($_SESSION['UserID']) ? $_SESSION['UserID'] : 'Auto';
    $sql = "INSERT INTO tblannual_log(user_id, on_date, change_by, change_type, leave_id, annual_remain, annual_change, annual_after_change, created_user) ".
        "VALUES('$userId', '$onDate', '$changeBy', '$changeType', '$leaveId', '$annualRemain','$annualChange', '$annualAfterChange', '$sessionUserId')";

    DB_query($sql, $db);

}

function getAnnualByMonthArray($month, $year){

    global $db;

    $sqlAnnual = "SELECT * FROM tbl_annual_by_month WHERE month=$month AND year=$year";
    $resultAnnual = DB_query($sqlAnnual, $db);
    $arrAnnual = array();

    while($rowAnnual = DB_fetch_array($resultAnnual)){
        $arrAnnual[$rowAnnual['user_id']]['start_annual'] = $rowAnnual['start_annual'];
        $arrAnnual[$rowAnnual['user_id']]['end_annual'] = $rowAnnual['end_annual'];
    }

    return $arrAnnual;

}

function getBaseShift($userId){

    global $db;
    global $ARR_SHIFT_BY_OFFICE;
    global $DRIVER_BD_POS_ID;
    global $DRIVER_SHIFT_ID;

    //Setting Shift and time
    $sqlOff = "SELECT officeid FROM tblusers WHERE userid='$userId'";
    $resultOff = DB_query($sqlOff, $db);
    $rowOff = DB_fetch_array($resultOff);

    $posId = getPos($userId);

    $shiftID = $ARR_SHIFT_BY_OFFICE[$rowOff['officeid']];
    $shiftID = $posId == $DRIVER_BD_POS_ID ? $DRIVER_SHIFT_ID : $shiftID;
    $shiftID = $shiftID != '' ? $shiftID : 1;

    return $shiftID;

}

function monthCount($fromDate, $toDate){

    $ts1 = strtotime($fromDate);
    $ts2 = strtotime($toDate);

    $year1 = CompatDate('Y', $ts1);
    $year2 = CompatDate('Y', $ts2);

    $month1 = CompatDate('m', $ts1);
    $month2 = CompatDate('m', $ts2);

    $day1 = CompatDate('d', $ts1);
    $day2 = CompatDate('d', $ts2);

    $diff = ((Num($year2) - Num($year1)) * 12) + (Num($month2) - Num($month1));

    if($day2 < $day1){
        $diff--;
    }

    return $diff;

}

function convert_vi_to_en($str) {
    $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
    $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
    $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
    $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
    $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
    $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
    $str = preg_replace("/(đ)/", 'd', $str);
    $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
    $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
    $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
    $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
    $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
    $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
    $str = preg_replace("/(Đ)/", 'D', $str);
    return $str;
}

function pr($return) {
    echo "<pre>";
    print_r($return);
    echo "</pre>";
}
?>