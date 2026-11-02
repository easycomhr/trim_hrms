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

$year = isset($_REQUEST['year']) ? $_REQUEST['year'] : '';

//read sheet 1
$objPHPExcel->setActiveSheetIndex(0);
$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());

$dem = 0;

$sql = "DELETE FROM tbl_rate_salary_13th WHERE year=$year";
DB_query($sql, $db);

for ($j = 2; $j <= $numberRow; $j++){

	$userId = $objPHPExcel->getActiveSheet()->getCell('A'.$j)->getvalue();

	if($userId == ''){
		continue;
	}

	$rate = $objPHPExcel->getActiveSheet()->getCell('B'.$j)->getvalue();

	$sqlCheck = "SELECT userid FROM tblusers WHERE userid='$userId'";
	$resultCheck = DB_query($sqlCheck, $db);

	if(DB_num_rows($resultCheck) == 0){
		$msg = "User ".$userid." ở dòng ".$j." không tồn tại";
		echo '{success:false, result:"'.$msg.'", msg:"'.$sql.'"}';
		exit;
	}

	$sql = "INSERT INTO tbl_rate_salary_13th(user_id, year, rate) VALUES('$userId',$year,$rate)";
	$result = DB_query($sql,$db);

	if ($result){
		$dem ++;
	}

}//end For

echo '{success:true, result:"'.$dem.'", msg:"'.$sql.'"}';
exit;

?>