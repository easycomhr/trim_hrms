<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objPHPExcel = new PHPExcel();		
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);

$fromDate = $_REQUEST['from'];
$toDate = $_REQUEST['to'];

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
$border_all = array (
	'borders' => array (
		'top' => $border_thin,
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

$stt = 1;
$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$vietNameCol = $column[$stt++];
$deptCol = $column[$stt++];
$leaveDateCol = $column[$stt++];
$totalHourCol = $column[$stt++];
$kindOfLeaveCol = $column[$stt++];
$leaveStatusCol = $column[$stt++];
$remarkCol = $column[$stt++];

$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(6);
$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(17);
$objPHPExcel->getActiveSheet()->getColumnDimension($vietNameCol)->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension($leaveDateCol)->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension($totalHourCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($kindOfLeaveCol)->setWidth(26);
$objPHPExcel->getActiveSheet()->getColumnDimension($leaveStatusCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($remarkCol)->setWidth(20);

//header
$beginRow = 2;
$objPHPExcel->getActiveSheet()->mergeCells($noCol.$beginRow.":".$remarkCol.$beginRow);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setSize(15);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, 'Báo cáo nghỉ phép '. substr($fromDate, 8,2)."/".substr($fromDate, 5,2)."/".substr($fromDate, 0,4).' - '.substr($toDate, 8,2)."/".substr($toDate, 5,2)."/".substr($toDate, 0,4));
$beginRow++;
$beginRow++;

$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, 'Print : '.date('d/m/Y'));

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
$objPHPExcel->getActiveSheet()->setCellValue($vietNameCol.$beginRow, 'Họ và tên');
$objPHPExcel->getActiveSheet()->setCellValue($deptCol.$beginRow, 'Phòng ban');
$objPHPExcel->getActiveSheet()->setCellValue($leaveDateCol.$beginRow, 'Ngày nghỉ');
$objPHPExcel->getActiveSheet()->setCellValue($totalHourCol.$beginRow, 'Giờ nghỉ');
$objPHPExcel->getActiveSheet()->setCellValue($kindOfLeaveCol.$beginRow, 'Loại nghỉ');
$objPHPExcel->getActiveSheet()->setCellValue($leaveStatusCol.$beginRow, 'Tình trạng');
$objPHPExcel->getActiveSheet()->setCellValue($remarkCol.$beginRow, 'Ghi chú');
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$remarkCol.$beginRow);

$beginRow ++;
$total = 0;
$no = 1;

$sql =   "SELECT rl.*, us.realname, dp.departmentname, lt.leavetype  ".
	"FROM tbluserleaves rl ".
	"LEFT JOIN tblusers us ON us.userid=rl.userid ".
	"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".
	"LEFT JOIN tblleavetypes lt ON lt.leavetypeid=rl.leavetypeid ".
	"WHERE leavedate BETWEEN '$fromDate' AND '$toDate' ".
	"ORDER BY rl.userid, rl.leavedate DESC";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

while($record=DB_fetch_array($result)){

	$userid = $record['userid'];

	$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, $no);
	$objPHPExcel->getActiveSheet()->getCell($empIDCol.$beginRow)->setValueExplicit($record['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
	$objPHPExcel->getActiveSheet()->setCellValue($vietNameCol.$beginRow, $record['realname']);
	$objPHPExcel->getActiveSheet()->setCellValue($deptCol.$beginRow, $record['departmentname']);

	$objPHPExcel->getActiveSheet()->setCellValue($leaveDateCol.$beginRow, substr($record['leavedate'], 8,2)."/".substr($record['leavedate'], 5,2)."/".substr($record['leavedate'], 0,4));
	$objPHPExcel->getActiveSheet()->setCellValue($totalHourCol.$beginRow, $record['leaveamount']);
	$objPHPExcel->getActiveSheet()->setCellValue($kindOfLeaveCol.$beginRow, $record['leavetype']);

	if(Num($record['approved']) == 1){
		$objPHPExcel->getActiveSheet()->setCellValue($leaveStatusCol.$beginRow, 'Đã duyệt');
	}else{
		$objPHPExcel->getActiveSheet()->setCellValue($leaveStatusCol.$beginRow, '');
	}

	$objPHPExcel->getActiveSheet()->setCellValue($remarkCol.$beginRow, '');

	$beginRow++;
	$no++;

}

$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($leaveDateCol."7:".$leaveStatusCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol."6:".$remarkCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$objPHPExcel->getActiveSheet()->setTitle("Bao_cao_nghi_phep");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Bao_cao_nghi_phep.xls");
?>