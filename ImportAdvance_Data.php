<?php
include_once('includes/session.inc');
$uploaddir = 'tmp/';

// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));

if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
    echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
    exit;
}

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objReader = PHPExcel_IOFactory::createReader('Excel5');//use excel2007 for 2007 format
$objPHPExcel = $objReader->load($uploadfile);

$salPeriod = isset($_REQUEST['salaryperiod_id']) ? $_REQUEST['salaryperiod_id'] : '';
$tmp = explode("-", $salPeriod);
$year = $tmp[0];
$month = $tmp[1];

//read sheet 1
$objPHPExcel->setActiveSheetIndex(0);
$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());

$dem = 0;
/*
for ($j = 2; $j <= $numberRow; $j++){

	$userId = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();

	if($userId == ''){
		continue;
	}

	$endAnnual = $objPHPExcel->getActiveSheet()->getCell('J'.$j)->getvalue();
	$endAnnual = $endAnnual == '' ? 0 : $endAnnual;

	$addition = $objPHPExcel->getActiveSheet()->getCell('K'.$j)->getvalue();
	$addition = $addition == '' ? 0 : $addition;

	$actualAnnual = $objPHPExcel->getActiveSheet()->getCell('M'.$j)->getvalue();
	$actualAnnual = $actualAnnual == '' ? 0 : $actualAnnual;

	if($actualAnnual == 0){
		$totalAnnual = 0;
	}else{
		$totalAnnual = 12 + $addition;
	}

	$sqlCheck = "SELECT * FROM tblannualleaves ".
		"WHERE userid='$userId' AND ofyear=2021";
	$resultCheck = DB_query($sqlCheck, $db);

	if(DB_num_rows($resultCheck) == 0){
		$sql = "INSERT INTO tblannualleaves (userid, ofyear, annualtransfer, addition, annual_remain, total_annual) ".
			"VALUES('$userId', 2021, '$endAnnual', '$addition', '$actualAnnual', $totalAnnual)";

	}else{
		$sql = "UPDATE tblannualleaves SET annualtransfer=$endAnnual, addition=$addition, annual_remain=$actualAnnual, total_annual=$totalAnnual ".
			"WHERE userid='$userId' AND ofyear=2021";

	}

	//DB_query($sql, $db);

	$sqlCheck = "SELECT * FROM tbl_annual_by_month ".
		"WHERE user_id='$userId' AND year=2020 AND month=12";
	$resultCheck = DB_query($sqlCheck, $db);
	$rowCheck = DB_fetch_array($resultCheck);

	$end = $rowCheck['end_annual'];

	if($endAnnual != $end){
		echo $userId;die;
	}
	$sqlCheck = "SELECT * FROM tbl_annual_by_month ".
		"WHERE user_id='$userId' AND year=2021 AND month=1";
	$resultCheck = DB_query($sqlCheck, $db);

	if(DB_num_rows($resultCheck) == 0){
		$sql = "INSERT INTO tbl_annual_by_month (user_id, year, month, start_annual) ".
			"VALUES('$userId', 2021, 1, $actualAnnual)";
	}else{
		$sql = "UPDATE tbl_annual_by_month SET start_annual=$actualAnnual ".
			"WHERE user_id='$userId' AND year=2021 AND month=1";
	}

	DB_query($sql, $db);
	$dem++;*/

/*$realName = $objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue();

if($realName == ''){
    continue;
}

$sqlCheck = "SELECT userid FROM tblusers WHERE realname='$realName'";
$resultCheck = DB_query($sqlCheck, $db);

if(DB_num_rows($resultCheck) == 0){
    continue;
}else{
    $rowCheck = DB_fetch_array($resultCheck);
    $userId = $rowCheck['userid'];
}

$contractNo = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();
$fromDate = $objPHPExcel->getActiveSheet()->getCell('D'.$j)->getvalue();
$toDate = $objPHPExcel->getActiveSheet()->getCell('E'.$j)->getvalue();
$isOld = $objPHPExcel->getActiveSheet()->getCell('F'.$j)->getvalue();

if($fromDate == ''){
    continue;
}

if(is_numeric($fromDate)){
    $contractStart = excel_date($fromDate, 'Y-m-d');
}else{
    $contractStart = substr($fromDate, 6, 4)."-".substr($fromDate, 3, 2)."-".substr($fromDate, 0, 2);
}

$contractEnd = $toDate;
if($toDate != ''){
    if(is_numeric($toDate)){
        $contractEnd = excel_date($toDate, 'Y-m-d');
    }else{
        $contractEnd = substr($toDate, 6, 4)."-".substr($toDate, 3, 2)."-".substr($toDate, 0, 2);
    }
}

$contractTypeId = '';

if($contractEnd == ''){
    $contractTypeId = 4;
}else if($contractStart != '' && $contractEnd != ''){

    $tmpStart = explode("-", $contractStart);
    $tmpEnd = explode("-", $contractEnd);

    $year = 0;

    if($tmpEnd[0] > $tmpStart[0]){
        $contractTypeId = ($tmpEnd[0] - $tmpStart[0]);
    }else if($tmpEnd[0] == $tmpStart[0]){
        $contractTypeId = 1;
    }
}

if($isOld == 1){

    $sql = "INSERT INTO tbllabourcontracts (userid, contractno, contracttypeid, contractstartday, contractendday, is_old) ".
        "VALUES('$userId', '$contractNo', '$contractTypeId', '$contractStart', '$contractEnd', 1)";
    DB_query($sql, $db);
    $dem++;

}else{

    $date = $contractStart;
    $tmp = explode("-", $date);
    $curYear = $tmp[0];

    $isHN = true;

    if($isHN){
        $sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
            "WHERE is_old=0 AND contractno LIKE '%HN/$curYear-HDLD'";
    }else{
        $sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
            "WHERE is_old=0 AND contractno LIKE '%$curYear-HDLD' AND contractno NOT LIKE '%HN/$curYear-HDLD'";
    }

    $resultCheck = DB_query($sqlCheck, $db);
    $rowCheck = DB_fetch_array($resultCheck);
    $contractId = '001';

    if($rowCheck['max'] > 0){
        $contractId = str_pad(($rowCheck['max']+1), 3, 0, STR_PAD_LEFT);
    }

    $contractNo = $contractId;

    if($isHN){
        $contractNo .= "HN";
    }

    $contractNo .= "/$curYear-HDLD";

    $sql = "INSERT INTO tbllabourcontracts(`userid`, `contracttypeid`, `contractno`,`contractstartday`, `contractendday`, `is_old`) ".
        "VALUES('$userId', '$contractTypeId', '$contractNo', '$contractStart', '$contractEnd', 0)";
    $result = DB_query($sql, $db);
    $dem ++;
}

}*/
$sqlDel = "DELETE FROM tbladvance WHERE ofmonth=$month AND ofyear=$year";
DB_query($sqlDel,$db);

$dem = 0;
for ($j = 2; $j <= $numberRow; $j++){

    $userId = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();

    if($userId == ''){
        continue;
    }

    $sqlCheck = "SELECT userid FROM tblusers WHERE userid='$userId'";
    $resultCheck = DB_query($sqlCheck, $db);

    if(DB_num_rows($resultCheck) == 0){
        $msg = "User ".$userId." ở dòng ".$j." không tồn tại";
        echo '{success:false, result:"'.$msg.'", msg:"'.$sql.'"}';
        exit;
    }

    $advance = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();

    $sql = "INSERT INTO tbladvance(user_id,ofmonth,ofyear,advance) VALUES('$userId',$month,$year,$advance)";
    $result = DB_query($sql,$db);

    if ($result){
        $dem ++;
    }

}//end For

echo '{success:true, result:"'.$dem.'", msg:"'.$sql.'"}';
exit;

function excel_date($serial, $date_format){
    if (Num($serial) == 60) {
        $day = 29;
        $month = 2;
        $year = 1900;
        return $this->_format_date($month, $day, $year, $date_format);
    }
    else if (Num($serial) < 60) {
        $serial++;
    }
    $l = Num($serial) + 68569 + 2415019;
    $n = floor(( 4 * Num($l) ) / 146097);
    $l = Num($l) - floor(( 146097 * Num($n) + 3 ) / 4);
    $i = floor(( 4000 * ( Num($l) + 1 ) ) / 1461001);
    $l = Num($l) - floor(( 1461 * Num($i) ) / 4) + 31;
    $j = floor(( 80 * Num($l) ) / 2447);
    $day = Num($l) - floor(( 2447 * Num($j) ) / 80);
    $l = floor(Num($j) / 11);
    $month = Num($j) + 2 - ( 12 * Num($l) );
    $year = 100 * ( Num($n) - 49 ) + Num($i) + Num($l);
    return _format_date($month, $day, $year, $date_format);
}

function _format_date($month, $day, $year, $format){
    $separator = stripos($format, '-') > 0 ? '-' : '/';
    $arr_format = preg_split('/-|\//', $format);
    $arr_format = array_flip($arr_format);
    $arr_format = array_change_key_case($arr_format, CASE_LOWER);
    $arr_format['y'] = $year;
    $arr_format['m'] = $month;
    $arr_format['d'] = $day;
    $ret_val = '';
    foreach($arr_format as $key => $value){
        $ret_val .= str_pad($value, 2, '0', STR_PAD_LEFT) . $separator;
    }
    if(strlen($ret_val) > 1)
        $ret_val = substr($ret_val, 0, strlen($ret_val) - 1);
    return $ret_val;
}

?>