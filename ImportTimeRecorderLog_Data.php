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
$objPHPExcel->setActiveSheetIndex(0);
$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());

$dem = 0;
for ($j = 2; $j <= $numberRow; $j++){

	$userId = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();
	$date = $objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue();

	if($userId == '' || $date == ''){
		continue;
	}

	if(is_numeric($date)){
		$date = excel_date($date, 'Y-m-d');
	}else{
		$tmp = explode("-", $date);
		$date = $tmp[2]."-".$tmp[1]."-".$tmp[0];
	}

	$timeIn = $objPHPExcel->getActiveSheet()->getCell('D'.$j)->getvalue();
	$timeIn = date('H:i:s',mktime(0,0,0)+86400*Num($timeIn));

	$timeOut = $objPHPExcel->getActiveSheet()->getCell('E'.$j)->getvalue();
	$timeOut = date('H:i:s',mktime(0,0,0)+86400*Num($timeOut));

	$sql = "SELECT * FROM tblusers WHERE userid='$userId'";
	$result = DB_query($sql, $db);

	if(DB_num_rows($result) == 0){
		continue;
	}else{

		$row = DB_fetch_array($result);
		$employeeCard = $row['employeecardid'];

		if($timeIn != ''){
			$sqlDel = "DELETE FROM tbltimerecorderlog ".
				"WHERE ondate='$date' AND userid='$userId' AND direction=1";
			DB_query($sqlDel, $db);

			$sqlIn = "INSERT INTO tbltimerecorderlog(userid,ondate,atdatetime,employeecardid,direction) " .
				"VALUES ('$userId','$date','$date $timeIn','$employeeCard', 1) ";
			DB_query($sqlIn, $db);
		}

		if($timeOut != ''){
			$sqlDel = "DELETE FROM tbltimerecorderlog ".
				"WHERE ondate='$date' AND userid='$userId' AND direction=2";
			DB_query($sqlDel, $db);

			$sqlIn = "INSERT INTO tbltimerecorderlog(userid,ondate,atdatetime,employeecardid,direction) " .
				"VALUES ('$userId','$date','$date $timeOut','$employeeCard', 2) ";
			DB_query($sqlIn, $db);
		}

		FindInOutTimeRecorderLogByWorkHourEmpty($date, $date, $userId);
		RecalculateShiftForMarkedRecords($date, $date, $userId);
		$dem++;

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