<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$hashTrFa = array(1 => 'TRUE', 0 => 'FALSE');

$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$departmentId = isset($_REQUEST['departmentid']) ? $_REQUEST['departmentid'] : '';
$positionId = isset($_REQUEST['positionid']) ? $_REQUEST['positionid'] : '';
$condition = '';

$border_thin = array (
	'style' => PHPExcel_Style_Border :: BORDER_THIN,
);
$border_right = array (
	'borders' => array (
		'right' => $border_thin
	)
);
$border_left = array (
	'borders' => array (
		'left' => $border_thin
	)
);
$border_bottom = array (
	'borders' => array (
		'bottom' => $border_thin
	)
);
$beginRow = 1;

$cond = '';

if($employeeID != ''){

	$cond .= "AND sh.userid='$employeeID' ";

}else if($departmentId != ''){

	$cond .= "AND us.departmentid='$departmentId' ";

}else if($positionId != ''){

	$cond .= "AND us.positionid='$positionId' ";

}

$sql = "SELECT * FROM tblsalaryhistory sh ".
		"LEFT JOIN tblusers us ON us.userid=sh.userid ".
		"WHERE 1=1 " . $cond .
		"ORDER BY applieddate DESC";

$result = DB_query($sql, $db);
$num_row = DB_num_rows($result);

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator("Maarten Balliauw");
$objPHPExcel->getProperties()->setLastModifiedBy("Maarten Balliauw");
$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
$objPHPExcel->getProperties()->setCategory("Test result file");

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(10);

$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->mergeCells('A' . $beginRow . ':F' . $beginRow);
$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getFont()->setSize(16);
$objPHPExcel->getActiveSheet()->setCellValue('A' . $beginRow, 'Salary History');

$beginRow += 2;

$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setSize(14);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow), "B$beginRow:F$beginRow");

$objPHPExcel->getActiveSheet()->setCellValue("A$beginRow", 'Emp. ID');
$objPHPExcel->getActiveSheet()->setCellValue("B$beginRow", 'Real Name');
$objPHPExcel->getActiveSheet()->setCellValue("C$beginRow", 'App. Date');
$objPHPExcel->getActiveSheet()->setCellValue("D$beginRow", 'Salary');
$objPHPExcel->getActiveSheet()->setCellValue("E$beginRow", 'H.Ins');
$objPHPExcel->getActiveSheet()->setCellValue("F$beginRow", 'S.Ins');

$beginRow ++;
$index_data = $beginRow;

while ($row = DB_fetch_array($result)) {

	$objPHPExcel->getActiveSheet()->getCell("A$beginRow")->setValueExplicit($row['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
	$objPHPExcel->getActiveSheet()->setCellValue("B$beginRow", $row['realname']);
	$objPHPExcel->getActiveSheet()->setCellValue("C$beginRow", date('d-m-Y',strtotime($row['applieddate'])));
	$objPHPExcel->getActiveSheet()->setCellValue("D$beginRow", $row['salary']);
	$objPHPExcel->getActiveSheet()->setCellValue("E$beginRow", $hashTrFa[$row['h_insurance_included']]);
	$objPHPExcel->getActiveSheet()->setCellValue("F$beginRow", $hashTrFa[$row['s_insurance_included']]);
	
	$beginRow ++;
}

if ($beginRow > $index_data) {
	$objPHPExcel->getActiveSheet()->getStyle("D4:D".($beginRow-1))->getNumberFormat()->setFormatCode('#,##0');
	$objPHPExcel->getActiveSheet()->getStyle("A4:A".($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("C4:I".($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("A4:F".($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
}

$objPHPExcel->getActiveSheet()->setTitle('Salary History');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Salary_History.xls");
?>