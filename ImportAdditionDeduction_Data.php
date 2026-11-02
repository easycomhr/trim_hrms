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

$sqlDel = "DELETE FROM tblinputaddition WHERE ofmonth=$month AND ofyear=$year";
DB_query($sqlDel,$db);

$sqlDel = "DELETE FROM tblinputdeductions WHERE ofmonth=$month AND ofyear=$year";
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

	$amount = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();
	$tax = $objPHPExcel->getActiveSheet()->getCell('C'.$j)->getvalue();
	$tax = $tax == 'YES' ? 1 : 0;
	$note = $objPHPExcel->getActiveSheet()->getCell('D'.$j)->getvalue();

	$tableName = Num($amount) > 0 ? 'tblinputaddition' : 'tblinputdeductions';
	$amount = Num($amount) < 0 ? abs(Num($amount)) : $amount;

	$sql = "INSERT INTO $tableName(userid,ofmonth,ofyear,amount,tax,note) VALUES('$userId',$month,$year,$amount,$tax,'$note')";
	$result = DB_query($sql,$db);

	if ($result){
		$dem ++;
	}

}//end For

echo '{success:true, result:"'.$dem.'", msg:"'.$sql.'"}';
exit;

?>