<?php
	$pageSecurity = 1;
	include_once('includes/session.inc');
	$uploaddir = 'tmp/';
	
	// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));
	
	if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
		echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
		exit;
	}
	set_include_path(get_include_path().PATH_SEPARATOR.'includes/PHPExcel/Classes/');
	include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
	
	$objReader = PHPExcel_IOFactory::createReader('Excel5');
	$objPHPExcel = $objReader->load($uploadfile);
	$objPHPExcel->setActiveSheetIndex(0);
	$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());
	echo $numberRow;
	$sql = "SELECT allowancekindid FROM tblallowancekind WHERE allowancekind='Others Inflation A'";
	$result = DB_query($sql, $db);
	$rowkind = DB_fetch_array($result);
	DB_free_result($result);
	$allowancekind = $rowkind['allowancekindid'];
	$sql = "SELECT allowancekindid FROM tblallowancekind WHERE allowancekind='Others Inflation'";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);
	$kind = $row['allowancekindid'];
	DB_free_result($result);
	for($rowIndex = 3; $rowIndex <= $numberRow; $rowIndex++){
		$userid = $objPHPExcel->getActiveSheet()->getCell("B$rowIndex")->getValue();
		$sql = "SELECT allowanceemployeeid FROM tblallowanceemployee WHERE userid='$userid' AND allowancekindid=$kind";
		$result = DB_query($sql, $db);
		$rowID = DB_fetch_array($result);
		DB_free_result($result);
		
		$sql = "UPDATE tblallowanceemployee SET allowancekindid=$allowancekind WHERE allowanceemployeeid=".$rowID['allowanceemployeeid'];
		DB_query($sql, $db);
	}
	echo "{success: true, result: ".($numberRow)."}";
?>