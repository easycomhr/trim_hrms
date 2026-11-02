<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$objPHPExcel = new PHPExcel();
$fromDate = (isset($_REQUEST['from'])) ? $_REQUEST['from'] : '';
$toDate = (isset($_REQUEST['to'])) ? $_REQUEST['to'] : '';

$border_thin = array (
	'style' => PHPExcel_Style_Border :: BORDER_THIN,

);

$border_dot = array (
	'style' => PHPExcel_Style_Border :: BORDER_HAIR,

);

$border_all = array (
	'borders' => array (
		'top' => $border_thin,
		'left' => $border_thin,
		'right' => $border_thin,
		'bottom' => $border_thin
	)
);

$border_LRB_D = array (
	'borders' => array (
		'left' => $border_thin,
		'right' => $border_thin,
		'bottom' => $border_dot
	)
);

$border_LRB_T = array (
	'borders' => array (
		'left' => $border_thin,
		'right' => $border_thin,
		'bottom' => $border_thin
	)
);

$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator("VTM VIETNAM");
$objPHPExcel->getProperties()->setLastModifiedBy("VTM VIET NAM");
$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
$objPHPExcel->getProperties()->setCategory("Test result file");

$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(100);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A3);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.2);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.2);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);

$stt = 1;
$column = array();

$column[$stt++] = 'A';
$column[$stt++] = 'B';
$column[$stt++] = 'C';
$column[$stt++] = 'D';
$column[$stt++] = 'E';
$column[$stt++] = 'F';
$column[$stt++] = 'G';
$column[$stt++] = 'H';
$column[$stt++] = 'I';
$column[$stt++] = 'J';
$column[$stt++] = 'K';
$column[$stt++] = 'L';
$column[$stt++] = 'M';
$column[$stt++] = 'N';
$column[$stt++] = 'O';

$stt = 1;
$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$realNameCol = $column[$stt++];
$deptCol = $column[$stt++];
$workDateCol = $column[$stt++];
$shiftInCol = $column[$stt++];
$actualInCol = $column[$stt++];
$lateInHourCol = $column[$stt++];
$shiftOutCol = $column[$stt++];
$actualOutCol = $column[$stt++];
$earlyOutHourCol = $column[$stt++];
$remarkCol = $column[$stt++];

$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(6);
$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension($realNameCol)->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension($workDateCol)->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension($shiftInCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($actualInCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($lateInHourCol)->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension($shiftOutCol)->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension($actualOutCol)->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension($earlyOutHourCol)->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension($remarkCol)->setWidth(10);

//header
$beginRow = 2;
$objPHPExcel->getActiveSheet()->mergeCells($noCol.$beginRow.":".$remarkCol.$beginRow);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setSize(15);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, 'Danh Sách Đi Trễ Về Sớm Từ '. substr($fromDate, 8,2)."/".substr($fromDate, 5,2)."/".substr($fromDate, 0,4).' Đến '.substr($toDate, 8,2)."/".substr($toDate, 5,2)."/".substr($toDate, 0,4));
$beginRow++;
$beginRow++;
//end header

$beginRow++;
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objPHPExcel->getActiveSheet()->duplicateStyleArray($border_all, $noCol.$beginRow);
$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, 'STT');
$objPHPExcel->getActiveSheet()->setCellValue($empIDCol.$beginRow, 'Mã NV');
$objPHPExcel->getActiveSheet()->setCellValue($realNameCol.$beginRow, 'Họ tên');
$objPHPExcel->getActiveSheet()->setCellValue($deptCol.$beginRow, 'Phòng ban');
$objPHPExcel->getActiveSheet()->setCellValue($workDateCol.$beginRow, 'Ngày');
$objPHPExcel->getActiveSheet()->setCellValue($shiftInCol.$beginRow, 'Giờ vào ca');
$objPHPExcel->getActiveSheet()->setCellValue($actualInCol.$beginRow, 'Giờ vào thực tế');
$objPHPExcel->getActiveSheet()->setCellValue($lateInHourCol.$beginRow, 'Vào trễ');
$objPHPExcel->getActiveSheet()->setCellValue($shiftOutCol.$beginRow, 'Giờ ra ca');
$objPHPExcel->getActiveSheet()->setCellValue($actualOutCol.$beginRow, 'Giờ ra thực tế');
$objPHPExcel->getActiveSheet()->setCellValue($earlyOutHourCol.$beginRow, 'Về sớm');
$objPHPExcel->getActiveSheet()->setCellValue($remarkCol.$beginRow, 'Ghi chú');
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$remarkCol.$beginRow);

$beginRow++;
$total = 0;
$no = 1;
$getEmployeeID = '';
$employeeID = '';
$isFirst = true;

$sql =  "SELECT sdc.userid, us.realname, dp.departmentname, sdc.iodate, DATE_FORMAT( shiftstart, '%H:%i:%s') shiftstart, ".
	"DATE_FORMAT( shiftend, '%H:%i:%s') shiftend, getShiftkey(sdc.userid,iodate) AS shiftid, early, late ".
	"FROM tblshiftdurationcheck sdc ".
	"INNER JOIN tbluserworkhours uwh ON sdc.userid = uwh.userid AND sdc.iodate = uwh.dateworked ".
	"INNER JOIN tblusers us ON us.userid=sdc.userid ".
	"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".
	"WHERE sdc.iodate BETWEEN '$fromDate' AND '$toDate' ORDER BY sdc.userid, sdc.iodate ASC";

$result = DB_query($sql,$db);

while($record = DB_fetch_array($result)){

	$sqlShift = "SELECT * FROM tblworkshifts WHERE shiftid='".$record['shiftid']."'";
	$resultShift = DB_query($sqlShift,$db);
	$recordShift = DB_fetch_array($resultShift);

	$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, $no);
	$objPHPExcel->getActiveSheet()->setCellValue($empIDCol.$beginRow, $record['userid']);
	$objPHPExcel->getActiveSheet()->setCellValue($realNameCol.$beginRow, $record['realname']);
	$objPHPExcel->getActiveSheet()->setCellValue($deptCol.$beginRow, $record['departmentname']);

	$objPHPExcel->getActiveSheet()->setCellValue($workDateCol.$beginRow, substr($record['iodate'], 8,2)."/".substr($record['iodate'], 5,2)."/".substr($record['iodate'], 0,4));
	$objPHPExcel->getActiveSheet()->setCellValue($shiftInCol.$beginRow, $recordShift['workstart']);
	$objPHPExcel->getActiveSheet()->setCellValue($actualInCol.$beginRow, $record['shiftstart']);
	$objPHPExcel->getActiveSheet()->setCellValue($lateInHourCol.$beginRow, $record['late']);
	$objPHPExcel->getActiveSheet()->setCellValue($shiftOutCol.$beginRow, $recordShift['workend']);
	$objPHPExcel->getActiveSheet()->setCellValue($actualOutCol.$beginRow, $record['shiftend']);
	$objPHPExcel->getActiveSheet()->setCellValue($earlyOutHourCol.$beginRow, $record['early']);
	$objPHPExcel->getActiveSheet()->setCellValue($remarkCol.$beginRow, '');

	$beginRow++;
	$no++;

}

$objPHPExcel->getActiveSheet()->getStyle($noCol."6:".$remarkCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->getStyle($noCol."6:".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($workDateCol."6:".$actualInCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($shiftOutCol."6:".$actualOutCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);

$objPHPExcel->getActiveSheet()->setTitle("Missing Hours");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("MissingHours.xls");

?>