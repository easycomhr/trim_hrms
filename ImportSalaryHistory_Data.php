<?php
include_once('includes/session.inc');
$uploaddir = 'tmp/';

// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));

if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
	echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
	exit;
}

//create hashTrFa
$hashTrFa = array('TRUE' => 1, 'FALSE' => 0, '1' => 1, '0' => 0);

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objReader = PHPExcel_IOFactory::createReader('Excel5');//use excel2007 for 2007 format
$objPHPExcel = $objReader->load($uploadfile);
$objPHPExcel->setActiveSheetIndex(0);
$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());

$dem = 0;
for ($j = 2; $j <= $numberRow; $j++){

	$userID = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();

	if($userID == ''){
		continue;
	}


	/*$userid = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();
	$annual = $objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue();

	$sql = "SELECT * FROM tblannualleaves WHERE userid='$userid' AND ofyear=2019";
	$result = DB_query($sql, $db);

	if(DB_num_rows($result) == 0){
		$sqlI = "INSERT INTO tblannualleaves(userid, ofyear, annual_remain, total_annual) ".
			"VALUES ('$userid', 2019, $annual, $annual)";
	}else{
		$sqlI = "UPDATE tblannualleaves SET annual_remain=$annual, total_annual=$annual ".
			"WHERE userid='$userid' AND ofyear=2019";
	}
	DB_query($sqlI, $db);


	$sql = "SELECT * FROM tbl_annual_by_month WHERE user_id='$userid' AND year=2019 AND month=1";
	$result = DB_query($sql, $db);

	if(DB_num_rows($result) == 0){
		$sqlI = "INSERT INTO tbl_annual_by_month(user_id, year, month, start_annual, end_annual) ".
			"VALUES ('$userid', 2019, 1, $annual, $annual)";
	}else{
		$sqlI = "UPDATE tbl_annual_by_month SET start_annual=$annual, end_annual=$annual ".
			"WHERE user_id='$userid' AND year=2019 AND month=1";
	}
	DB_query($sqlI, $db);

	$sql = "SELECT * FROM tbl_annual_by_month WHERE user_id='$userid' AND year=2019 AND month=2";
	$result = DB_query($sql, $db);

	if(DB_num_rows($result) == 0){
		$sqlI = "INSERT INTO tbl_annual_by_month(user_id, year, month, start_annual) ".
			"VALUES ('$userid', 2019, 2, $annual)";
	}else{
		$sqlI = "UPDATE tbl_annual_by_month SET start_annual=$annual ".
			"WHERE user_id='$userid' AND year=2019 AND month=2";
	}
	DB_query($sqlI, $db);*/


	/* Cong
	$userid = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();
	$ot150 = $objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue();
	$ot200 = $objPHPExcel->getActiveSheet()->getCell('D'.$j)->getvalue();
	$ot300 = $objPHPExcel->getActiveSheet()->getCell('E'.$j)->getvalue();
	$leave70 = $objPHPExcel->getActiveSheet()->getCell('F'.$j)->getvalue();
	$leave = $objPHPExcel->getActiveSheet()->getCell('G'.$j)->getvalue();

	$sql = "SELECT * FROM tblfinaltimesheet WHERE ofyear=2018 AND ofmonth=12 AND userid='$userid'";
	$result = DB_query($sql, $db);
	if(DB_num_rows($result) == 0){
		$sqlIn = "INSERT INTO tblfinaltimesheet(userid, ofyear, ofmonth, ot150hour, ot200hour, ot300hour, unpaidleave, paidleave70 )".
			"VALUES ('$userid', 2018, 12, $ot150, $ot200, $ot300, $leave, $leave70)";
	}*/

	/*$userid = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();
	$lunch = $objPHPExcel->getActiveSheet()->getCell('F'.$j)->getvalue();
	$senior = $objPHPExcel->getActiveSheet()->getCell('G'.$j)->getvalue();
	$home = $objPHPExcel->getActiveSheet()->getCell('H'.$j)->getvalue();
	$work = $objPHPExcel->getActiveSheet()->getCell('I'.$j)->getvalue();
	$phone = $objPHPExcel->getActiveSheet()->getCell('J'.$j)->getvalue();
	$trans = $objPHPExcel->getActiveSheet()->getCell('K'.$j)->getvalue();
	$dungmay = $objPHPExcel->getActiveSheet()->getCell('L'.$j)->getvalue();
	$nangnhoc = $objPHPExcel->getActiveSheet()->getCell('M'.$j)->getvalue();

	$date ="2018-11-01";
	$arrAmount = array(
		1 => $work,
		2 => $senior,
		3 => $trans,
		4 => $home,
		5 => $lunch,
		6 => $phone,
		7 => $dungmay,
		8 => $nangnhoc
	);


	for($i = 1; $i <= 8; $i++){

		if($arrAmount[$i] > 0){
			$sql = "INSERT INTO tblbasicallowances (userid, allowancetypeid, fromdate, amount) ".
				"VALUES ('$userid', $i, '$date', $arrAmount[$i])";
			DB_query($sql, $db);
		}

	}
	$dem ++;*/

	$userid = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();
	$salary = $objPHPExcel->getActiveSheet()->getCell('D'.$j)->getvalue();
	$applieddate = excel_date($objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue(), 'Y-m-d');

	$sql = " SELECT `h_insurance_included`,`s_insurance_included` FROM tblsalaryhistory WHERE userid='$userid' AND applieddate<>'$applieddate' ORDER BY applieddate DESC LIMIT 0,1";
	$result = DB_query($sql,$db);
	$row = DB_fetch_array($result);

	$h_insurance_included = isset($row['h_insurance_included']) ? $row['h_insurance_included'] : 0;
	$s_insurance_included = isset($row['s_insurance_included']) ? $row['s_insurance_included'] : 0;

	$sqlCheckExist = " SELECT COUNT(*) AS total FROM tblsalaryhistory WHERE userid='".$userid."' AND applieddate='$applieddate'";
	$resultCheckExist = DB_query($sqlCheckExist,$db);
	$rowCheckExist = DB_fetch_array($resultCheckExist);

	if (Num($rowCheckExist['total']) == 0 && $userid != ''){

		$sql = sprintf("insert into `tblsalaryhistory` (".
			"`userid`,`applieddate`,`salary`,`h_insurance_included`,`s_insurance_included`) ".
			" values(" .
			"'%s'" . //userid
			",'%s'" . //applieddate
			",'%d'" . //salary
			",'%d'" . //h_insurance_included
			",'%d')" , //s_insurance_included
			$userid, //userid
			$applieddate, //applieddate
			$salary, //salary
			$h_insurance_included, //h_insurance_included
			$s_insurance_included); //s_insurance_included

	}elseif($userid != ''){
		$sql = " UPDATE tblsalaryhistory SET ".
			" `salary`='$salary',".
			" `h_insurance_included`='$h_insurance_included',".
			" `s_insurance_included`='$s_insurance_included'".
			" WHERE userid='$userid' AND applieddate ='$applieddate'";
	}
	if (DB_query($sql,$db) && $userid != ''){
		$dem ++;
	}

}//end For

echo '{success:true, result:"'.$dem.'", msg:"'.$sql.'"}';
exit;

function excel_date($serial, $date_format){

	// Excel/Lotus 123 have a bug with 29-02-1900. 1900 is not a
	// leap year, but Excel/Lotus 123 think it is...
	if (Num($serial) == 60) {
		$day = 29;
		$month = 2;
		$year = 1900;

		//return sprintf('%02d/%02d/%04d', $month, $day, $year);
		return $this->_format_date($month, $day, $year, $date_format);
	}
	else if (Num($serial) < 60) {
		// Because of the 29-02-1900 bug, any serial date
		// under 60 is one off... Compensate.
		$serial++;
	}

	// Modified Julian to DMY calculation with an addition of 2415019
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
	//return sprintf('%02d/%02d/%04d', $month, $day, $year);
	return _format_date($month, $day, $year, $date_format);
}
//Return value in format
function _format_date($month, $day, $year, $format){
	$separator = stripos($format, '-') > 0 ? '-' : '/';
	$arr_format = preg_split('/-|\//', $format);
	//switch key and value [0 => 'Y', 1 => 'm', 2=> 'd'] --> ['Y' => 0, 'm' => 1, 'd' => 2]
	$arr_format = array_flip($arr_format);
	//change key to lower case
	$arr_format = array_change_key_case($arr_format, CASE_LOWER);
	$arr_format['y'] = $year;
	$arr_format['m'] = $month;
	$arr_format['d'] = $day;
	$ret_val = '';
	foreach($arr_format as $key => $value){
		//Adding pad for day or month. ex; 8 --> 08
		$ret_val .= str_pad($value, 2, '0', STR_PAD_LEFT) . $separator;
	}
	//Cut last separetor
	if(strlen($ret_val) > 1)
		$ret_val = substr($ret_val, 0, strlen($ret_val) - 1);
	return $ret_val;
}

function vn_to_str ($str){

	$unicode = array(

		'a'=>'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',

		'd'=>'đ',

		'e'=>'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',

		'i'=>'í|ì|ỉ|ĩ|ị',

		'o'=>'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',

		'u'=>'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',

		'y'=>'ý|ỳ|ỷ|ỹ|ỵ',

		'A'=>'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',

		'D'=>'Đ',

		'E'=>'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',

		'I'=>'Í|Ì|Ỉ|Ĩ|Ị',

		'O'=>'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',

		'U'=>'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',

		'Y'=>'Ý|Ỳ|Ỷ|Ỹ|Ỵ',

	);

	foreach($unicode as $nonUnicode=>$uni){

		$str = preg_replace("/($uni)/i", $nonUnicode, $str);

	}

	return $str;

}
?>