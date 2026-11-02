<?php

// Has been optimized string marker

/**
 * is_time() returns true if given string is in correct Time-Format HHH:MM:SS
 *
 * @param string time
 * @return bool is_time
 *
 * @uses preg_match()
 * @ref link: http://www.phpclasses.org/browse/file/6329.html
 * @version 1.0.1
 * @changed 1.0.1 - accepts now more then 24 hours in Time-String
 *
 */
function is_time($time){
    // accepts HHHH:MM:SS, e.g. 23:59:30 or 12:30 or 120:17
    if (!preg_match('/^(\-)?[0-9]{1,4}:[0-9]{1,2}(:[0-9]{1,2})?$/', $time)){
        return false;
    }

    return true;

} // is_time


/**
 * is_date() - date validation and parsing functions
 *
 * These functions refer to the config variable defining the date format
 * The date format is defined in SystemParameters called DefaultDateFormat
 * this can be a string either 'd/m/Y' for UK/Australia/New Zealand dates or
 * 'm/d/Y' for US/Canada format dates
 *
 */
function is_date($DateEntry) {
    $DateEntry =Trim($DateEntry);

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    } elseif (strlen($DateEntry)==6) {
        $Date_Array[0]= substr($DateEntry,0,2);
        $Date_Array[1]= substr($DateEntry,2,2);
        $Date_Array[2]= substr($DateEntry,4,2);
    } elseif (strlen($DateEntry)==8) {
        $Date_Array[0]= substr($DateEntry,0,2);
        $Date_Array[1]= substr($DateEntry,2,2);
        $Date_Array[2]= substr($DateEntry,4,4);
    } else {
        return 0; // Not a date.
    }

    if ((int)$Date_Array[2] > 9999) {
        return 0;
    }

    if (is_long((int)$Date_Array[0]) and is_long((int)$Date_Array[1]) and is_long((int)$Date_Array[2])) {
        if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
            if (checkdate((int)$Date_Array[1],(int)$Date_Array[0],(int)$Date_Array[2])){
                return 1;
            } else {
                return 0;
            }
        } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y'){

            if (checkdate((int)$Date_Array[0],(int)$Date_Array[1],(int)$Date_Array[2])){
                return 1;
            } else {
                return 0;
            }
        } else { /*Can't be in an appropriate DefaultDateFormat */
            return 0;
        }
    }else { // End if all numeric inputs
        return 0;
    }

} // End of is_date function



/**
 * MonthAndYearFromSQLDate() - return Month-Year of input date variable
 *
 * @param string $DateEntry - the input string to get "Month-Year" string
 * @return string MonthAndYearFromSQLDate
 *
 */
function MonthAndYearFromSQLDate($DateEntry) {

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (strlen($Date_Array[2])>4) {
        $Date_Array[2]= substr($Date_Array[2],0,2);
    }

    return ucfirst(date('F Y', mktime(0,0,0, (int)$Date_Array[1],(int)$Date_Array[2],(int)$Date_Array[0])));

} // MonthAndYearFromSQLDate



function MonthAndYearFormNomal($DateEntry) {

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (strlen($Date_Array[2])>4) {
        $Date_Array[2]= substr($Date_Array[2],0,2);
    }

    return ucfirst(date('Y-m', mktime(0,0,0, (int)$Date_Array[1],(int)$Date_Array[2],(int)$Date_Array[0])));

}



/**
 * mktimeSQLDate() - return point of time in format of Php from MySQL Date Time-format input variable
 *
 * @param string $DateEntry - the input string to transform to Php-support time format
 * @return point of time of Php-support format
 *
 */
function MonthAndYearFromPeriod($yourperiodno,$db){
    $sql =	" SELECT lastdate_in_period " .
        " FROM tblperiods " .
        " WHERE (periodno = $yourperiodno)";
    $result = DB_query($sql,$db);

    if (DB_num_rows($result)!=0) {
        $myrow = DB_fetch_array($result);
        $lastdate=$myrow['lastdate_in_period'];
    }

    if( $result ) {
        DB_free_result($result);
    }

    return MonthAndYearFromSQLDate($lastdate);
}



/**
 * mktimeSQLDate() - return point of time in format of Php from MySQL Date Time-format input variable
 *
 * @param string $DateEntry - the input string to transform to Php-support time format
 * @return point of time of Php-support format
 *
 */
function mktimeSQLDate($DateEntry) {

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    } elseif (strpos($DateEntry,'.')) {
        $Date_Array = explode('.',$DateEntry);
    } else {
        //echo 'Got wrong DateEntry = ' . $DateEntry . '<br/>';
        return '';
    }

    if (strlen($Date_Array[2])>4) {
        $Date_Array[2]= substr($Date_Array[2],0,2);
    }

    return mktime(0,0,0, (int)$Date_Array[1],(int)$Date_Array[2],(int)$Date_Array[0]);

} // mktimeSQLDate



/**
 * getDateOrTimeFromSQLDateTime() - return point of time or date in Php-support format
 *
 * @author quangth	- email: quangth@vtm.co.jp
 * @description
 * - More general than mktimeSQLDate. But I prefer keeping mktimeSQLDate for compatibility
 *
 * - Return time point in format of Php from MySQL Date Time-format input variable
 * or
 * - Return time part only from MySQL Date Time-format input variable
 *
 */
function getDateOrTimeFromSQLDateTime($DateEntry,$getTimeStuff=0) {

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (strlen($Date_Array[2])>4) {
        $TimeStuff = trim(substr($Date_Array[2],2));
        $Date_Array[2]= substr($Date_Array[2],0,2); /* Chop off the time stuff */
    }

    if ($getTimeStuff) {
        return $TimeStuff;
    } else {
        return mktime(0,0,0, (int)$Date_Array[1],(int)$Date_Array[2],(int)$Date_Array[0]);
    }

} // getDateOrTimeFromSQLDateTime



/**
 * ConvertSQLDateToUserDate() - For MySQL dates are in the format YYYY-mm-dd. This function is used to
 * convert it into user-selected date format
 *
 * @param string $DateEntry - the date in MySQL Date format
 * @param bool $includeTimeStuff - default value is false. This is flag variable to return or not
 * 			time part of $DateEntry
 * @return string date in user-selected date format
 *
 */
function ConvertSQLDateToUserDate($DateEntry,$includeTimeStuff=0) {
    if ((!isset($DateEntry)) or ($DateEntry=='')){
        return '';
    }

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (isset($Date_Array[2]) and (strlen($Date_Array[2])>4)) {
        $TimeStuff = substr($Date_Array[2],2);
        $Date_Array[2]= substr($Date_Array[2],0,2); /*chop off the time stuff */
    }

    if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
        $ConvertedDate = $Date_Array[2] . '/' . $Date_Array[1] . '/' . $Date_Array[0];
    } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y'){
        $ConvertedDate = $Date_Array[1] . '/' . $Date_Array[2] . '/' . $Date_Array[0];
    }

    if ($includeTimeStuff) {
        $ConvertedDate = $ConvertedDate . ' ' . $TimeStuff;
    }

    return $ConvertedDate;

} // End function ConvertSQLDateToUserDate



/**
 * Convert to fixed date of MMDDYYYY for using with Javascript
 *
 */
function ConvertSQLDateMMDDYYYY($DateEntry,$includeTimeStuff=0) {

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (strlen($Date_Array[2])>4) {
        $TimeStuff = substr($Date_Array[2],2);
        $Date_Array[2]= substr($Date_Array[2],0,2); /*chop off the time stuff */
    }

    $ConvertedDate = $Date_Array[1] . '/' . $Date_Array[2] . '/' . $Date_Array[0];


    if ($includeTimeStuff) {
        $ConvertedDate = $ConvertedDate . ' ' . $TimeStuff;
    }

    return $ConvertedDate;

} // End function ConvertSQLDateToUserDate



/**
 * Format_Date():
 * - doesn't change the format of input date, just change Year from 2 digits to 4 digits if year has only 2 digit.
 * - work only if the last part of $DateEntry is Year part.
 *
 * The function is not used anywhere in the application. Just keep it
 *
 * Modified date: 22th April 2007
 *
 */
function Format_Date($DateEntry) {

    $DateEntry =trim($DateEntry);

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    } elseif (strlen($DateEntry)==6) {
        $Date_Array[0]= substr($DateEntry,0,2);
        $Date_Array[1]= substr($DateEntry,2,2);
        $Date_Array[2]= substr($DateEntry,4,2);
    } elseif (strlen($DateEntry)==8) {
        $Date_Array[0]= substr($DateEntry,0,2);
        $Date_Array[1]= substr($DateEntry,2,2);
        $Date_Array[2]= substr($DateEntry,4,4);
    }

    // To modify assumption in 2030

    if ((int)$Date_Array[2] <60) {
        $Date_Array[2] = '20' . $Date_Array[2];
    } elseif (((int)$Date_Array[2] >59) and ((int)$Date_Array[2]<100)){
        $Date_Array[2] = '19' . $Date_Array[2];
    } elseif ((int)$Date_Array[2] >9999) {
        return 0;
    }

    if (is_long((int)$Date_Array[0]) and is_long((int)$Date_Array[1]) and is_long((int)$Date_Array[2])) {
        if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
            if (checkdate((int)$Date_Array[1],(int)$Date_Array[0],(int)$Date_Array[2])){
                return $Date_Array[0]. '/' . $Date_Array[1] . '/' . $Date_Array[2];
            }
        } elseif ($_SESSION['DefaultDateFormat']='m/d/Y'){
            if (checkdate((int)$Date_Array[0],(int)$Date_Array[1],(int)$Date_Array[2]))							{
                return $Date_Array[0] . '/' . $Date_Array[1] . '/' . $Date_Array[2];
            }
        } // End if check date
    } else { // End if all numeric inputs
        return 0;
    }
} // End of Format_Date





/**
 * ConvertUserDateToSQLDate() - Takes a date in a the format specified in $_SESSION['DefaultDateFormat']
 *	and converts to a yyyy-mm-dd format
 *
 * @param string $DateEntry - input date
 *
 * Modified Date: 22th April 2007
 *
 */
function ConvertUserDateToSQLDate($DateEntry,$includeTimeStuff=0) {
    $DateEntry = trim($DateEntry);

    if ($includeTimeStuff){
        $pos = strrpos($DateEntry, ' ');
        if ($pos === false) { // note: three equal signs
            $timeStuff = '';
        } else {
            $timeStuff = substr($DateEntry,Num($pos));
            $DateEntry = trim(substr($DateEntry,0,Num($pos)));
        }
    }

    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    } elseif (strlen($DateEntry)==6) {
        $Date_Array[0]= substr($DateEntry,0,2);
        $Date_Array[1]= substr($DateEntry,2,2);
        $Date_Array[2]= substr($DateEntry,4,2);
    } elseif (strlen($DateEntry)==8) {
        $Date_Array[0]= substr($DateEntry,0,4);
        $Date_Array[1]= substr($DateEntry,4,2);
        $Date_Array[2]= substr($DateEntry,6,2);
    }


    // To modify assumption in 2030

    if ((int)$Date_Array[2] <60) {
        $Date_Array[2] = '20'. $Date_Array[2];
    } elseif ((int)$Date_Array[2] >59 and (int)$Date_Array[2] <100) {
        $Date_Array[0] = '19'. $Date_Array[2];
    } elseif ((int)$Date_Array[2] >9999) {
        return 0;
    }

    if (isset($_SESSION['DefaultDateFormat'])){
        if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
            $sqlDate = $Date_Array[2] . '-' . $Date_Array[1] . '-' . $Date_Array[0];
        } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y') {
            $sqlDate = $Date_Array[2] . '-' . $Date_Array[0] . '-' . $Date_Array[1];
        }
    } else {
        $sqlDate = $Date_Array[2] . '-' . $Date_Array[1] . '-' . $Date_Array[0];
    }

    if ($includeTimeStuff){
        return $sqlDate . $timeStuff;
    } else {
        return $sqlDate;
    }
} // End of function ConvertUserDateToSQLDate



/**
 * Date1GreaterThanDate2($Date1, $Date2) - Returns 1 true if Date1 is greater than Date 2
 *
 * @param string $Date1 - the date value in user-selected date format
 * @param string $Date2 - the date value in user-selected date format
 *
 */
function Date1GreaterThanDate2 ($Date1, $Date2) {

    $Date1 = trim($Date1);
    $Date2 = trim($Date2);
    $Date1_array = explode('/', $Date1);
    $Date2_array = explode('/', $Date2);

    /*Try to make the year of each date comparable - if one date is specified as just
    2 characters and the other >2 then take the last 2 characters of the other date only */
    if (strlen($Date1_array[2])>2 AND strlen($Date2_array[2])==2){
        $Date1_array[2] = substr($Date1_array[2], strlen($Date1_array[2])-2);
    }
    if (strlen($Date2_array[2])>2 AND strlen($Date1_array[2])==2){
        $Date2_array[2] = substr($Date2_array[2], strlen($Date2_array[2])-2);
    }

    /*The 2 element of the array will be the year in either d/m/Y or m/d/Y formats */

    if ((Num($Date1_array[2]) - Num($Date2_array[2])) >0){
        return 1;
    } elseif ((Num($Date1_array[2]) - Num($Date2_array[2])) ==0){

        /*The 0 and 1 elements of the array are switched depending on the format used */

        if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
            if ( (Num($Date1_array[1]) -  Num($Date2_array[1])) >0){
                return 1;
            } elseif ((Num($Date1_array[1]) - Num($Date2_array[1]))==0){
                if ((Num($Date1_array[0]) -  Num($Date2_array[0]))>0){
                    return 1;
                }
            }

        } elseif ($_SESSION['DefaultDateFormat'] =='m/d/Y'){
            if ((Num($Date1_array[0]) - Num($Date2_array[0]))>0){
                return 1;
            } elseif ((Num($Date1_array[0]) - Num($Date2_array[0]))==0){
                if ((Num($Date1_array[1]) - Num($Date2_array[1]))>0){
                    return 1;
                }
            }
        }
    }

    return 0;
}



/**
 * DateAdd ($DateToAddTo,$PeriodString,$NumberPeriods) - return the date which was added by period of time specified
 * 			by $PeriodString,$NumberPeriods
 *
 * @param string $DateToAddTo - the date take to add period of time. It should be in user-selected date format
 * @param string $PeriodString - specify the unit of $NumberPeriods.
 * @param integer $NumberPeriods - the number of period to add to $DateToAddTo
 *
 */
function DateAdd($DateToAddTo,$PeriodString,$NumberPeriods){

    $Date_array = explode('/', trim($DateToAddTo));
    if ($_SESSION['DefaultDateFormat']=='d/m/Y'){

        switch ($PeriodString) {
            case 'd': //Days
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[1],(int)$Date_array[0]+Num($NumberPeriods) ,(int)$Date_array[2]));
                break;
            case 'w': //weeks
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[1],(int)$Date_array[0]+(Num($NumberPeriods)*7),(int)$Date_array[2]));
                break;
            case 'm': //months
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[1]+Num($NumberPeriods),(int)$Date_array[0],(int)$Date_array[2]));
                break;
            case 'y': //years
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[1],(int)$Date_array[0],(int)$Date_array[2]+Num($NumberPeriods)));
                break;
            default:
                return 0;
        }
    } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y'){

        switch ($PeriodString) {
            case 'd':
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[0],(int)$Date_array[1]+Num($NumberPeriods),(int)$Date_array[2]));
                break;
            case 'w':
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[0],(int)$Date_array[1]+(Num($NumberPeriods)*7),(int)$Date_array[2]));
                break;
            case 'm':
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[0]+Num($NumberPeriods),(int)$Date_array[1],(int)$Date_array[2]));
                break;
            case 'y':
                return date($_SESSION['DefaultDateFormat'],mktime(0,0,0, (int)$Date_array[0],(int)$Date_array[1],(int)$Date_array[2]+Num($NumberPeriods)));
                break;
            default:
                return 0;
        }
    }
} // DateAdd



/**
 * $day has format of yyyy-mm-dd
 * return in format of  yyyy-mm-dd
 *
 */
function Date_Add_In_YMDFormat($day,$toadd) {
    $tmp = explode('-',$day);									// $tmp[0] Year, $tmp[1] Month, $tmp[2] Day
    $newDate = CompatMktime(0,0,0,$tmp[1],Num($tmp[2])+($toadd),$tmp[0]);
    return CompatDate('Y-m-d',$newDate);
} // Date_Add_In_YMDFormat



/**
 * $day has format of yyyy-mm-dd hh:mm:ss
 * return in format of  yyyy-mm-dd
 *
 */
function Hour_Add($fullDateTime,$hourToAdd) {
    $dayPart = GetDateOrTimePart($fullDateTime,true);
    $timePart = GetDateOrTimePart($fullDateTime,false);

    $arrDay = explode('-',$dayPart);								// $arrDay[0] Year, $arrDay[1] Month, $arrDay[2] Day
    $arrTime = explode(':',$timePart);								// $arrTime[0] Hour, $arrTime[1] Minute, $arrTime[2] Second
    $newDateTime = CompatMktime(Num($arrTime[0])+($hourToAdd),$arrTime[1],$arrTime[2],$arrDay[1],$arrDay[2],$arrDay[0]);
    return CompatDate('Y-m-d H:i:s',$newDateTime);
}



/**
 * DateDiff ($Date1, $Date2, $Period) - return the difference between two input date in unit defined by $Period
 *
 * @param string $Date1, $Date2 - Expects dates in the format specified in $_SESSION['DefaultDateFormat']
 * @param string $Period - period can be one of 'd','w','y','m'
 *
 * Note: months are assumed to be 30 days and years 365.25 days This only works
 * provided that both dates are after 1970. Also only works for dates up to the year 2035 ish
 *
 */
function DateDiff ($Date1, $Date2, $period) {
    $Date1 = trim($Date1);
    $Date2 = trim($Date2);
    $Date1_array = explode('/', $Date1);
    $Date2_array = explode('/', $Date2);

    if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
        $Date1_Stamp = mktime(0,0,0, (int)$Date1_array[1],(int)$Date1_array[0],(int)$Date1_array[2]);
        $Date2_Stamp = mktime(0,0,0, (int)$Date2_array[1],(int)$Date2_array[0],(int)$Date2_array[2]);
    } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y'){
        $Date1_Stamp = mktime(0,0,0, (int)$Date1_array[0],(int)$Date1_array[1],(int)$Date1_array[2]);
        $Date2_Stamp = mktime(0,0,0, (int)$Date2_array[0],(int)$Date2_array[1],(int)$Date2_array[2]);
    }
    $Difference = Num($Date1_Stamp) - Num($Date2_Stamp);

    /* Difference is the number of seconds between each date negative if Date 2 > Date 1 */

    switch ($period) {
        case 'd':
            return (int) (Num($Difference)/(24*60*60));
            break;
        case 'w':
            return (int) (Num($Difference)/(24*60*60*7));
            break;
        case 'm':
            return (int) (Num($Difference)/(24*60*60*30));
            break;
        case 's':
            return $Difference;
            break;
        case 'y':
            return (int) (Num($Difference)/(24*60*60*365.25));
            break;
        default:
            return 0;
    }
} // DateDiff


/**
 * Both $date1, $date2 mus have format of yyyy-mm-dd
 *
 * Return the number of day between date1 and date2 (date1-date2)
 */
function Date_Diff_In_YMDFormat($date1, $date2) {
    $date1 = trim($date1);
    $date2 = trim($date2);
    $arrDate1 = explode('-', $date1);
    $arrDate2 = explode('-', $date2);


    $date1_Stamp = mktime(0,0,0, (int)$arrDate1[1],(int)$arrDate1[2],(int)$arrDate1[0]);
    $date2_Stamp = mktime(0,0,0, (int)$arrDate2[1],(int)$arrDate2[2],(int)$arrDate2[0]);

    $difference = Num($date1_Stamp) - Num($date2_Stamp);

    return (int) (Num($difference)/(24*60*60));
} // Date_Diff_In_YMDFormat



/**
 * GetPeriod ($TransDate, &$db) - Gets the period for a transaction from the date entered from the period table -
 * 	if the date entered is out of range monthly periods are inserted as necessary and
 * 		the correct, newly inserted period returned
 *
 * 	Dates are parsed using the DefaultDateFormat string
 *
 */
function GetPeriod($TransDate, $db,$debugInfo='') {
    $forDebug = $TransDate;

    if (strpos($TransDate,'/')){
        $Date_array = explode('/', $TransDate);
    } elseif (strpos($TransDate,'-')){
        $Date_array = explode('-', $TransDate);
    } else {
        echo '<br/>' . _('Dates must be entered in the format') . ' ' . $_SESSION['DefaultDateFormat'] . _('. While GetPeriod got') . ' ' . "'$TransDate'. Debug Info = $debugInfo";
        exit;
    }

    if ((int)$Date_array[2] <60) {
        $Date_array[2] = '20'. $Date_array[2];
    } elseif (((int)$Date_array[2]>59) and ((int)$Date_array[2]<100)) {
        $Date_array[2] = '19'. $Date_array[2];
    }

    if ($_SESSION['DefaultDateFormat']=='d/m/Y'){
        $TransDate = CompatMktime(0,0,0,$Date_array[1],$Date_array[0],$Date_array[2]);
    } elseif ($_SESSION['DefaultDateFormat']=='m/d/Y'){
        $TransDate = CompatMktime(0,0,0,$Date_array[0],$Date_array[1],$Date_array[2]);
    }

    $MonthAfterTransDate = CompatMktime(0,0,0,CompatDate('m',$TransDate)+1,CompatDate('d',$TransDate),CompatDate('Y',$TransDate));

    $getPrdSQL =	" SELECT periodno " .
        " FROM tblperiods " .
        " WHERE lastdate_in_period < '" . CompatDate('Y-m-d', $MonthAfterTransDate) . "' AND lastdate_in_period >= '" . CompatDate('Y-m-d', $TransDate) . "'";

    $errMsg = _('An error occurred in retrieving the period number');
    $getPrdResult = DB_query($getPrdSQL,$db,$errMsg);

    if (DB_num_rows($getPrdResult)==0) {
        /*The date entered does not fall between currently defined period ranges.
        Need to insert some new periods */
        if($getPrdResult){
            DB_free_result($getPrdResult);
        }

        $getPrdSQL = 	" SELECT MAX(lastdate_in_period) AS max_lastdate_in_period, MAX(periodno) AS max_periodno" .
            " FROM tblperiods";
        $getPrdResult = DB_query($getPrdSQL,$db);
        $myrow = DB_fetch_array($getPrdResult);

        $Date_array = explode('-', $myrow['max_lastdate_in_period']);

        $lastPeriodEnd = CompatMktime(0,0,0,Num($Date_array[1])+1,0,$Date_array[0]);
        $lastPeriodNo = $myrow['max_periodno'];

        if($getPrdResult){
            DB_free_result($getPrdResult);
        }

        if (Num(DateDiff(CompatDate($_SESSION['DefaultDateFormat'],$TransDate), CompatDate($_SESSION['DefaultDateFormat'], $lastPeriodEnd),'d'))>0){
            /*Then the date entered is after the currently defined period */

            $rangeInDate = DateDiff(CompatDate($_SESSION['DefaultDateFormat'], $TransDate), date($_SESSION['DefaultDateFormat']),'d');
            if (Num($rangeInDate)>730){
                $logContent = "$forDebug was called to create PeriodNo from the page " . $_SERVER['PHP_SELF'];
                $syslog_sql =	" INSERT INTO tblsystemlog (content) " .
                    " VALUES ('" . $logContent . "')";
                DB_query($syslog_sql, $db);
            }
            $rangeInDate = DateDiff(CompatDate($_SESSION['DefaultDateFormat'], $TransDate), CompatDate($_SESSION['DefaultDateFormat'], $lastPeriodEnd),'d');
            while (Num($rangeInDate)>0){

                /* The date of the last period added is less than the transaction date */

                $monthOfLastPeriod = CompatDate('m', $lastPeriodEnd);
                If (Num($monthOfLastPeriod) ==12) {
                    $lastPeriodEnd =  mktime(0,0,0,2,0,CompatDate('Y',$lastPeriodEnd)+1);
                } else {
                    $lastPeriodEnd = CompatMktime(0,0,0,(Num($monthOfLastPeriod) +2),0,CompatDate('Y',$lastPeriodEnd));
                }

                $lastPeriodNo = Num($lastPeriodNo) + 1;

                $getPrdSQL = ' INSERT INTO tblperiods (periodno, lastdate_in_period) VALUES (' . $lastPeriodNo . ", '" . CompatDate('Y-m-d', $lastPeriodEnd) . "')";
                $errMsg = _('An error occurred in adding a new period number');
                DB_query($getPrdSQL, $db, $errMsg);

                $rangeInDate = DateDiff(CompatDate($_SESSION['DefaultDateFormat'], $TransDate), CompatDate($_SESSION['DefaultDateFormat'], $lastPeriodEnd),'d');
            }
            return $lastPeriodNo;

        } else {
            /* then the transactions date must be before periods have been created for need to insert periods before currently defined periods */

            $getPrdSQL =	" SELECT MIN(lastdate_in_period) AS min_lastdate_in_period, MIN(periodno) AS min_periodno" .
                " FROM tblperiods";
            $errMsg = _('An error occurred in getting the first period number in the database');
            $getPrdResult = DB_query($getPrdSQL,$db);

            $myrow = DB_fetch_array($getPrdResult);

            $Date_array = explode('-', $myrow['min_lastdate_in_period']);

            $firstPeriodEnd = CompatMktime(0,0,0,Num($Date_array[1])+1,0,$Date_array[0]);
            $firstPeriodNo = $myrow['min_periodno'];

            if($getPrdResult){
                DB_free_result($getPrdResult);
            }

            while (Num(DateDiff(CompatDate($_SESSION['DefaultDateFormat'], $TransDate), CompatDate($_SESSION['DefaultDateFormat'], $firstPeriodEnd), 'd'))<0){

                /* The date of the first period is after the transaction date */

                $firstPeriodEnd = CompatMktime(0,0,0, CompatDate('m',$firstPeriodEnd), 0, CompatDate('Y',$firstPeriodEnd));

                $firstPeriodNo = Num($firstPeriodNo) - 1;
                $getPrdSQL = " INSERT INTO tblperiods (periodno, lastdate_in_period) VALUES (" . $firstPeriodNo . ", '" . CompatDate('Y/m/d', $firstPeriodEnd) . "')";
                $errMsg = _('An error occurred in inserting tblperiods before the first period to accomodate back dated transactions');
                DB_query($getPrdSQL,$db, $errMsg);

            }
            return Num($firstPeriodNo) + 1 ;
        } /* End of logic for dates before currently defined periods */
    } else {

        /* The date is in a range currently defined by period numbers */
        $myrow = DB_fetch_array($getPrdResult);
        $periodNo = $myrow['periodno'];

        if($getPrdResult){
            DB_free_result($getPrdResult);
        }

        return $periodNo;

    }

} /* End of get period function */




/**
 * getLatestDateInPeriod
 *
 * @author  Diep Hoang Linh	- email: linhdh@vtm.co.jp
 * @param   number $periodNo
 * @param   connection $db
 * @return  array of yyyy,mm,dd
 * @access  public
 * @date    Jul 13, 2006 11:30:36 AM
 * Note: 	- getLastDateInPeriod returns date in MySQL format which is the last date of the given period
 * 			- Difference from getLastDateInPeriod a bit. getLastDateInPeriod return array which its order is MySQL Dateformat,
 * 			while getLastDateInPeriod returns exactly MySQL Dateformat
 *
 */
function getLatestDateInPeriod($periodNo, $db) {
    $date_array = null;
    $sql =	" SELECT lastdate_in_period " .
        " FROM tblperiods " .
        " WHERE (periodno = $periodNo)";
    $result = DB_query($sql,$db);

    if (DB_num_rows($result)!=0) {

        $myrow = DB_fetch_array($result);
        $date_array = explode('-', $myrow['lastdate_in_period']);
    }

    if( $result ) {
        DB_free_result($result);
    }

    return $date_array;

} /* End of get latestdateinperiod function */



/**
 * getFirstDateInPeriod
 *
 * @author  QuangTH	-	email: quangth@vtm.co.jp
 * @param   number $periodNo
 * @param   connection $db
 * @return  sring of yyyy-mm-01
 * @access  public
 * @date    Jan 07, 2007 11:30:36 AM
 */
function getFirstDateInPeriod($periodNo, $db) {
    $date_array = null;
    $sql =	" SELECT lastdate_in_period " .
        " FROM tblperiods " .
        " WHERE (periodno = $periodNo) ";
    $result = DB_query($sql,$db);

    if (DB_num_rows($result)!=0) {
        $myrow = DB_fetch_array($result);
        $date_array = explode('-', $myrow['lastdate_in_period']);
    }

    if( $result ) {
        DB_free_result($result);
    }

    // $date_array is array which has [0] -> yyyy
    //								  [1] -> mm
    //								  [2] -> dd
    return $date_array[0] . '-' . $date_array[1] . '-01';

} /* End of getFirstDateInPeriod function */





/**
 * getLastDateInPeriod
 *
 * @author  Quang Tran Hong	-	email: quangth@vtm.co.jp
 * @param   number $periodNo
 * @param   connection $db
 * @return  MySQL Date format, the last date of the input period. The format is yyyy-mm-dd
 * @access  public
 * @date    Jul 13, 2006 11:30:36 AM
 * Note:	This function is just a bit different compared with getLatestDateInPeriod.
 *			This funciton return MySQL Dateformat, while getLatestDateInPeriod return array which its order is MySQL Dateformat
 */
function getLastDateInPeriod($periodNo, $db) {
    $date_array = null;
    $sql =	" SELECT lastdate_in_period " .
        " FROM tblperiods " .
        " WHERE (periodno = $periodNo) ";
    $result = DB_query($sql,$db);

    if (DB_num_rows($result)!=0) {
        $myrow = DB_fetch_array($result);
        $lastdate = $myrow['lastdate_in_period'];
    }

    if( $result ) {
        DB_free_result($result);
    }

    return $lastdate;

} /* End of getLastDeteInPeriod function */



/**
 * getReportMonth()
 * return an array of year-months in between 2 month-year input variables
 * for example, if you input is ("2006","02","2007","01") you will get array of 2006-02, 2006-03,...2007-01
 *
 * @author    linhdh	-	email: linhdh@vtm.co.jp
 * @param     $fromYear
 * @param     $fromMonth
 * @param     $toYear
 * @param     $toMonth
 * @return    array of Year-Month in input range
 * @date      2006/03/29 17:49:22
 *
 */
function getReportMonth($fromYear, $fromMonth, $toYear, $toMonth){
    $month_list=array();

    $to_date = $toYear . '-' . stringPadding($toMonth, 2, '0'); // Adding '0' to have fixed length, for example: 200603

    $year = $fromYear;
    $month = $fromMonth;
    $flag = true;
    while ($flag){
        $from_date = $year . '-' . stringPadding($month, 2, '0');
        $month_list[] = $from_date;

        if ($from_date < $to_date){
            if (Num($month) == 12){
                $month = 1;
                $year = Num($year) + 1;
            }else{
                $month++;
            }
        }else{
            $flag = false;
        }

    }

    return $month_list;

}  // getReportMonth




/**
 * getReportPeriod
 *
 * @author    linhdh	-	email: linhdh@vtm.co.jp
 * @param     $fromYear
 * @param     $fromMonth
 * @param     $toYear
 * @param     $toMonth
 * @return    array of 4 elements: fromYear-fromMonth, toYear-toMonth, fromYear, toYear
 * @date      2006/03/29 17:49:22
 *
 */
function getReportPeriod($fromYear, $fromMonth, $toYear, $toMonth){
    $month_list=array();

    $from_date = $fromYear . '-' . stringPadding($fromMonth, 2, '0');
    $month_list[] = $from_date;

    $to_date = $toYear . '-' . stringPadding($toMonth, 2, '0');
    $month_list[] = $to_date;

    $month_list[] = $fromYear;
    $month_list[] = $toYear;

    return $month_list;

} // getReportPeriod



/**
 * getReportPreviousPeriod
 *
 * @author  linh
 * @param   string $monthList, which is created by getReportPeriod or this function as well
 * @return  string
 * @access  public
 * @date    Jul 14, 2006 12:05:45 PM
 */
function getReportPreviousPeriod($monthList){
    $monthListLastYear = array();

    // From year
    $pos = strpos($monthList[0], '-');
    $fromYear = substr($monthList[0], 0, Num($pos));
    $fromMonth = substr($monthList[0], Num($pos)+1);
    $fromYear = Num($fromYear) - 1;
    $monthListLastYear[] = $fromYear . '-' . $fromMonth;

    // To year
    $pos = strpos($monthList[1], '-');
    $toYear = substr($monthList[1], 0, Num($pos));
    $toMonth = substr($monthList[1], Num($pos)+1);
    $toYear = Num($toYear) - 1;
    $monthListLastYear[] = $toYear . '-' . $toMonth;

    $monthListLastYear[] = $fromYear;
    $monthListLastYear[] = $toYear;

    return $monthListLastYear;

} // getReportPreviousPeriod



/**
 * getThisMonthOfLastYear
 *
 * @author  linh
 * @param   string $monthYear
 * @return  string, format of Year-month.
 * @access  public
 * @date    Jul 14, 2006 12:05:45 PM
 *
 *
 */
function getThisMonthOfLastYear($monthYear){
    $pos = strpos($monthYear, '-');
    $year = substr($monthYear, 0, Num($pos));
    $month = substr($monthYear, Num($pos)+1);

    $year = Num($year) - 1;

    return $year . '-' . $month;

} // getThisMonthOfLastYear



/**
 * stringPadding
 *
 * @author  linh
 * @param   string $target
 * @param   int $length
 * @param   char $token
 * @return  $sb
 * @access  public
 * @date    Jul 14, 2006 8:47:43 AM
 */
function stringPadding($target, $length, $token){
    if($length <= strlen($target))
        return $target;

    $sb = '';
    for($i=0; $i<Num($length)-strlen($target); $i++)
        $sb = $sb . $token;

    $sb = $sb . $target;
    return $sb;

} // stringPadding




/**
 * convertMonthYearToString
 *
 * @author  linh
 * @param   string $monthYear
 * @return  string
 * @access  public
 * @date    Jul 14, 2006 12:05:45 PM
 *
 */
function convertMonthYearToString($monthYear){
    $monthArray = array('','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');
    $pos = strpos($monthYear, '-');
    $year = substr($monthYear, 0, Num($pos));
    $month = substr($monthYear, Num($pos)+1);
    if (Num($month) < 1 || Num($month) > 12){
        $month = 1;
    }

    return $monthArray[(int)$month] . '-' . $year;

} // convertMonthYearToString



/**
 * convert number in Minute to hh:mm
 *
 * @author  QuangTH	-	email: quangth@vtm.co.jp
 * @email: quangth@vtm.co.jp
 * @param   int $number (Unit is minute)
 * @return  string
 * @access  public
 * @date    Dec 19, 2006
 *
 */
function Number2HHMM($number){
    if (is_numeric($number)){
        if ((Num($number)>24) or (Num($number)<0)) { // Do not support converting duration which is over 24 hours
            return '00:00:00';
        }
    } else {
        return 'error';
    }
    $hh=floor(Num($number));
    $hh=Num($hh)<10?'0' . $hh:$hh;

    $mm=round((Num($number) - Num($hh))*60);
    $mm=Num($mm)<10?'0' . $mm:$mm;

    return $hh . ':' . $mm;

} // Number2HHMM



/**
 * Convert a number int second unit into the format of HHMMSS;
 *
 * Copied from http://snipplr.com/view/4688/convert-seconds-to-hhmmss/
 */
function Sec2HHMMSS($sec, $padHours = false) {
    $hms = '';

    // there are 3600 seconds in an hour, so if we
    // divide total seconds by 3600 and throw away
    // the remainder, we've got the number of hours

    $hours = intval(intval($sec) / 3600);

    // add to $hms, with a leading 0 if asked for
    $hms .= ($padHours)?str_pad($hours, 2, '0', STR_PAD_LEFT) . ':':$hours . ':';

    // dividing the total seconds by 60 will give us
    // the number of minutes, but we're interested in
    // minutes past the hour: to get that, we need to
    // divide by 60 again and keep the remainder
    $minutes = intval((Num($sec) / 60) % 60);

    // then add to $hms (with a leading 0 if needed)
    $hms .= str_pad($minutes, 2, '0', STR_PAD_LEFT). ':';

    // seconds are simple - just divide the total
    // seconds by 60 and keep the remainder
    $seconds = intval(Num($sec) % 60);

    // add to $hms, again with a leading 0 if needed
    $hms .= str_pad($seconds, 2, '0', STR_PAD_LEFT);

    return $hms;
}



/**
 * convert hh:mm to number
 *
 * @author  QuangTH	-	email: quangth@vtm.co.jp
 * @email: quangth@vtm.co.jp
 * @param   string $hhmm
 * @return  number
 * @access  public
 * @date    Dec 19, 2006
 *
 */
function HHMM2Number($hhmm){
    $hhmm=explode(':',$hhmm);

    if (is_numeric($hhmm[0]) and is_numeric($hhmm[1])) {
        return (float)(Num($hhmm[0]) + (float)round((Num($hhmm[1])/60),4));
    } else {
        return 'error';
    }

} // HHMM2Number



/**
 * convert Return MySQL Date Format of the first day of the month
 *
 * @author  QuangTH
 * @email:  quangth@vtm.co.jp
 * @param   string $DateEntry , format of yyyy-mm-dd
 * @return  string - the first day of the month in mySQL format (format of yyyy-mm-dd).
 * @access  public
 * @date    Dec 19, 2006
 *
 */
function CreateTheFirstDayOfTheMonthFromSQLDate($DateEntry) {
    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    if (strlen($Date_Array[2])>4) {
        $Date_Array[2]= substr($Date_Array[2],0,2);
    }

    return $Date_Array[0] . '-' . $Date_Array[1] . '-1';

} // CreateTheFirstDayOfTheMonthFromSQLDate



/**
 * convert Return MySQL Date Format of the last day of the month
 *
 * @author  QuangTH
 * @email:  quangth@vtm.co.jp
 * @param   string $DateEntry , format of yyyy-mm-dd
 * @return  string - the last day of the month in mySQL format (format of yyyy-mm-dd).
 * @access  public
 * @date    Jan 15, 2007
 * Note: Use mktime to create a timestamp one month into the future, but one
 *  day less.  Also make the time for almost midnight, so it can be
 *  used as an 'end of month' boundary
 */
function LastDayOfTheMonth($DateEntry) {
    if (strpos($DateEntry,'/')) {
        $Date_Array = explode('/',$DateEntry);
    } elseif (strpos($DateEntry,'-')) {
        $Date_Array = explode('-',$DateEntry);
    }

    return date('Y-m-d',CompatMktime(23, 59, 59, Num($Date_Array[1]) + 1, 0, $Date_Array[0]));

} // LastDayOfTheMonth



/**
 * Convert User-selected date format to the date format accepted by calendar lib (java script)
 * @author Tran Hong Quang	-	email: quangth@vtm.co.jp
 * @param 	$string User-selected date format
 *
 */
function DateFormatForCalendar(){
    $user_selected_date_format = $_SESSION['DefaultDateFormat'];
    switch ($user_selected_date_format) {
        case 'd/m/Y':
            $cal_date_format = 'dd/MM/yyyy';
            break;
        case 'm/d/Y':
            $cal_date_format = 'MM/dd/yyyy';
            break;
        default:
            $cal_date_format = $_SESSION['DefaultDateFormat'];
    }

    return $cal_date_format;

} // DateFormatForCalendar



/**
 * To create date condition for querying. Depend on availability of $fromdate and $todate so that
 * equal, greather or lesser comparation statement will be created.
 *
 * @author nhanva		-	email: nhanva@vtm.co.jp
 * @modifier quangth	-	email: quangth@vtm.co.jp
 * @param	string $field 			- this variable contains the field name of table, field much have type of date.
 * 			string $fromdate 		- the date in user-selected date format
 * 			string $todate			- the date in user-selected date format
 * 			string $startCondition	-	True means this function will create whole/independent condtion, False means this function will create a part of condition, so that need adding AND keyword
 * 			string $dateInUserFormat-	True if the input date is in user-date format, then need to convert to MySQL Date format.
 *
 */
function GetSearchDate($field,$fromDate='',$toDate='',$startCondition = false,$dateInUserFormat = true,$timeIncluded = false){
    $retVal = '';

    if ($timeIncluded){
        $dateTimeFormat = '%Y-%m-%d %H:%i:%s';
    } else {
        $dateTimeFormat = '%Y-%m-%d';
    }

    if (strlen($fromDate) ==0 and strlen($toDate)==0){
        $retVal = " (DATE_FORMAT(" . $field . ",'%Y-%m-%d') = " . ($timeIncluded?"NOW()":"CURRENT_DATE()") . ") ";

    } elseif (strlen($fromDate) >0 and strlen($toDate)>0){
        $retVal = " ((DATE_FORMAT(" . $field . ",'%Y-%m-%d') >= '" . ($dateInUserFormat?ConvertUserDateToSQLDate($fromDate):$fromDate) . "') AND (DATE_FORMAT(" . $field . ",'%Y-%m-%d') <= '" . ($dateInUserFormat?ConvertUserDateToSQLDate($toDate):$toDate) . "')) ";

    } elseif(strlen($fromDate) >0){
        $retVal = " (DATE_FORMAT(" . $field . ",'%Y-%m-%d') >= '" . ($dateInUserFormat?ConvertUserDateToSQLDate($fromDate):$fromDate) . "') ";

    } elseif(strlen($toDate) >0){
        $retVal = " (DATE_FORMAT(" . $field . ",'%Y-%m-%d') <= '" . ($dateInUserFormat?ConvertUserDateToSQLDate($toDate):$toDate) . "') ";
    }

    if((strlen($retVal) > 0) and ($startCondition == false)){
        $retVal = " AND " . $retVal;
    }

    return $retVal;

} // GetSearchDate



/**
 *  Get duration in second between $firstTime and $lastTime
 *
 * Usage :
 *	echo timeDiff("2002-04-16 10:00:00","2002-03-16 18:56:32");
 *
 *  Link: http://www.weberdev.com/get_example-3307.html
 *
 */
function timeDiff($firstTime,$lastTime){
    // convert to unix timestamps
    $firstTime=strtotime($firstTime);
    $lastTime=strtotime($lastTime);

    // perform subtraction to get the difference (in seconds) between times
    $timeDiff=Num($lastTime)-Num($firstTime);

    return $timeDiff;
} // timeDiff


/**
 *
 * Get duration between $fromDateTime and $toDateTime
 *
 * Usage :
 *	differenceDateTime("2002-04-16 10:00:00","2002-03-16 18:56:32");
 *	differenceDateTime("2002-04-16","2002-03-16");
 * 	differenceDateTime("10:00:00","18:56:32");
 *  lanhdv@vtm.co.jp
 *
 */
function differenceDateTime($fromDateTime,$toDateTime){

    $fromDateTime = str_replace("'","",$fromDateTime);
    $toDateTime = str_replace("'","",$toDateTime);

    $tmp = explode(' ',$fromDateTime);

    if(strlen($tmp[0]) == 8){

        $tmp[1] = $tmp[0];
        $tmp[0] = "0000-00-00";

    }

    $tmp0 = explode('-',$tmp[0]);

    if(!isset($tmp0[1])){

        $tmp0 = explode('/',$tmp[0]);

    }

    if(!isset($tmp[1])){

        $tmp[1] = "00:00:00";

    }

    $tmp1 = explode(':',$tmp[1]);

    $year = isset($tmp0[0]) ? (int)$tmp0[0] : 0;
    $month= isset($tmp0[1]) ? (int)$tmp0[1] : 0;
    $date = isset($tmp0[2]) ? (int)$tmp0[2] : 0 ;

    $hour   = isset($tmp1[0]) ? (int)$tmp1[0] : 0;
    $minute = isset($tmp1[1]) ? (int)$tmp1[1] : 0;
    $second = isset($tmp1[2]) ? (int)$tmp1[2] : 0;

    $from = CompatGmmktime($hour,$minute,$second,$month,$date,$year);

    $tmp = explode(' ',$toDateTime);

    if(strlen($tmp[0]) == 8){

        $tmp[1] = $tmp[0];
        $tmp[0] = "0000-00-00";

    }

    $tmp0 = explode('-',$tmp[0]);

    if(!isset($tmp0[1])){

        $tmp0 = explode('/',$tmp[0]);

    }

    if (!isset($tmp[1])){

        $tmp[1] = "00:00:00";

    }

    $tmp1 = explode(':',$tmp[1]);

    $year = isset($tmp0[0]) ? (int)$tmp0[0] : 0;
    $month= isset($tmp0[1]) ? (int)$tmp0[1] : 0;
    $date = isset($tmp0[2]) ? (int)$tmp0[2] : 0;

    $hour   = isset($tmp1[0]) ? (int)$tmp1[0] : 0;
    $minute = isset($tmp1[1]) ? (int)$tmp1[1] : 0;
    $second = isset($tmp1[2]) ? (int)$tmp1[2] : 0;

    $to = CompatGmmktime($hour,$minute,$second,$month,$date,$year);

    return Num($to) - Num($from);
}

/**
 *
 * Get number of month between $fromDate and $toDate
 *
 * Usage :
 *	differenceMonthYear("dd/mm/yyyy","dd/mm/yyyy");
 *	differenceMonthYear("dd-mm-yyyy","dd-mm-yyyy");
 *  lanhdv@vtm.co.jp
 *
 */

function differenceMonth($fromDate, $toDate){

    $tmp = explode("-", $fromDate);

    if(count($tmp) == 1){

        $tmp = explode("/", $fromDate);

    }

    if(Num($tmp[2]) > 1970){

        $fromMonth = $tmp[1];
        $fromYear = $tmp[2];

    }else{

        $fromMonth = $tmp[1];
        $fromYear = $tmp[0];

    }



    $tmp = explode("-", $toDate);

    if(count($tmp) == 1){

        $tmp = explode("/", $toDate);

    }

    if(Num($tmp[2]) > 1970){

        $toMonth = $tmp[1];
        $toYear = $tmp[2];

    }else{

        $toMonth = $tmp[1];
        $toYear = $tmp[0];

    }

    if ($toMonth < $fromMonth){

        $toMonth = Num($toMonth) + 12;
        $toYear --;

    }

    return (Num($toMonth) - Num($fromMonth)) + (Num($toYear) - Num($fromYear));

}

/**
 *  Get duration in second between $firstTime and $lastTime
 *
 * Usage :
 *	echo timeDiff("2002-04-16 10:00:00","2002-03-16 18:56:32");
 *
 *  Link: http://www.weberdev.com/get_example-3307.html
 *
 */
function timeRDiff($lastTime,$firstTime){
    // convert to unix timestamps
    $firstTime=strtotime($firstTime);
    $lastTime=strtotime($lastTime);

    // perform subtraction to get the difference (in seconds) between times
    $timeDiff=Num($lastTime)-Num($firstTime);

    return $timeDiff;
} // timeRDiff



/**
 * This function return a Date part or Time part of full date time variable
 *
 */
function GetDateOrTimePart($dateTimeEntry,$getDate=true){
    $pos = strrpos($dateTimeEntry, ' ');
    if ($pos === false) { // note: three equal signs
        $timeStuff = '';
        $dateStuff = $dateTimeEntry;
    } else {
        $timeStuff = trim(substr($dateTimeEntry,Num($pos)));
        $dateStuff = trim(substr($dateTimeEntry,0,Num($pos)));
    }
    if ($getDate){
        return $dateStuff;
    } else {
        return $timeStuff;
    }
} // GetDateOrTimePart



/**
 * Return the last day of month
 *
 */
function getLastDayOfMonth($month, $year){
    return idate('d', mktime(0, 0, 0, ((int)$month + 1), 0, (int)$year));
} // getLastDayOfMonth


/**
 *  Look loke MySQL then same name function
 */
function time_to_sec($time) {
    $hours = substr($time, 0, -6);
    $minutes = substr($time, -5, 2);
    $seconds = substr($time, -2);

    return (int)$hours * 3600 + (int)$minutes * 60 + (int)$seconds;
} // time_to_sec



/**
 * Look loke MySQL then same name function
 *
 */
function sec_to_time($seconds) {
    $hours = floor(Num($seconds) / 3600);
    $minutes = floor(Num($seconds) % 3600 / 60);
    $seconds = Num($seconds) % 60;

    return sprintf("%d:%02d:%02d", $hours, $minutes, $seconds);
} // sec_to_time

?>