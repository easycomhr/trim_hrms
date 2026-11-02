<?php
include_once('includes/session.inc');

$period = isset($_REQUEST['period'])?$_REQUEST['period']:'';
$officeId = isset($_REQUEST['office'])?$_REQUEST['office']:'';
$exportBy = isset($_REQUEST['exportBy'])?$_REQUEST['exportBy']:'';

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/Writer/Excel2007.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$sql = "SELECT * FROM tblsalaryperiods WHERE salaryperiodid='$period'";
$result = DB_query($sql, $db);
$row = DB_fetch_array($result);

$tmp = explode("-", $row['salaryperiodname']);
$month = $tmp[1];
$year = $tmp[0];
$fromDate = $row['fromdate'];
$toDate = $row['todate'];
$standardWorkingDay = $row['standardworkingday'];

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

$sheet = 0;
$objWorkSheet = $objPHPExcel->createSheet($sheet);

$objWorkSheet->getPageSetup()->setScale(100);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objWorkSheet->getPageMargins()->setTop(0.2);
$objWorkSheet->getPageMargins()->setLeft(0.65);
$objWorkSheet->getPageMargins()->setRight(0.0);
$objWorkSheet->getPageMargins()->setBottom(0.2);
$objWorkSheet->getDefaultStyle()->getFont()->setName('Times New Roman');
$objWorkSheet->getDefaultStyle()->getFont()->setSize(10);

$stt = 1;
$column = array();

$column[$stt++] = 'A';
$column[$stt++] = 'B';
$column[$stt++] = 'C';
$column[$stt++] = 'D';
$column[$stt++] = 'E';
$column[$stt++] = 'F';

$stt = 1;

$noCol = $column[$stt++];
$officeCol = $column[$stt++];
$empIDCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$bankCol = $column[$stt++];
$netPaymentCol = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(8);
$objWorkSheet->getColumnDimension($officeCol)->setWidth(22);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(12);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(18);
$objWorkSheet->getColumnDimension($netPaymentCol)->setWidth(15);

$beginRow = 1;
//header
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Đơn vị');

$objWorkSheet->getStyle($officeCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($officeCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($officeCol.$beginRow)->getFont()->setSize(12);

if(Num($officeId) == 1){
	$objWorkSheet->setCellValue($officeCol.$beginRow, 'Chi nhánh công ty TNHH Shimada Shoji (Việt nam) tại Hà Nội');
}else{
	$objWorkSheet->setCellValue($officeCol.$beginRow, 'Công ty TNHH Shimada Shoji (Việt Nam)');
}

//end header

$beginRow = 6;
$objWorkSheet->mergeCells($noCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(14);
$objWorkSheet->setCellValue($noCol.$beginRow, 'DANH SÁCH LƯƠNG TẠI NGÂN HÀNG VIETCOMBANK');
$beginRow++;

$objWorkSheet->mergeCells($noCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(14);
$objWorkSheet->setCellValue($noCol.$beginRow, 'THÁNG '.$month."/".$year);

$beginRow = 10;
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->setCellValue($noCol.$beginRow, "STT");
$objWorkSheet->setCellValue($officeCol.$beginRow, "Khu vực");
$objWorkSheet->setCellValue($empIDCol.$beginRow, "Mã NV");
$objWorkSheet->setCellValue($fullNameCol.$beginRow, "Họ và tên");
$objWorkSheet->setCellValue($bankCol.$beginRow, "Số tài khoản");
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "Số tiền(VND)");
$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$netPaymentCol.$beginRow);

//print data
$beginRow++;
$num = 1;

$cond = '';

if(Num($officeId) == 1){
	$cond .= " AND dusbmh.office_id='6'";
}else if(Num($officeId) == 2){
	$cond .= " AND dusbmh.office_id<>'6'";
}

$sql = " SELECT dusbmh.*, us.bankaccountnumber, off.officename ".
	" FROM tbldetailusersalarybymonthhistories dusbmh".
	" LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
	" LEFT JOIN tbloffices off ON us.officeid=off.officeid ".
	" WHERE ofyear='".$year."' AND ofmonth='".$month."' AND dusbmh.netpayment > 0 AND us.bankaccountnumber<>'' $cond ".
	" ORDER BY off.officename, username";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

while($record = DB_fetch_array($result)){

	$userId = $record['userid'];

	$objWorkSheet->setCellValue($noCol.$beginRow, $num);
	$objWorkSheet->setCellValue($officeCol.$beginRow, $record['officename']);
	$objWorkSheet->setCellValue($empIDCol.$beginRow, $userId);
	$objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['username']);
	$objPHPExcel->getActiveSheet()->setCellValueExplicit($bankCol.$beginRow, $record['bankaccountnumber'],PHPExcel_Cell_DataType::TYPE_STRING);
	$objWorkSheet->setCellValue($netPaymentCol.$beginRow, $record['netpayment']);

	$num ++;
	$beginRow ++;
}

$objWorkSheet->mergeCells($noCol.$beginRow.":".$bankCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

$objWorkSheet->getStyle($netPaymentCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "=SUM(".$netPaymentCol."11:".$netPaymentCol.($beginRow-1).")");

$objWorkSheet->getStyle($noCol."11:".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($bankCol."11:".$netPaymentCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($netPaymentCol."11:".$netPaymentCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
$objWorkSheet->getStyle($noCol."11:".$netPaymentCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$beginRow += 2;

$objWorkSheet->mergeCells($bankCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->setCellValue($bankCol.$beginRow, 'Ngày '.date('d').' Tháng '.date('m').' Năm '.date('Y'));
$beginRow++;

$objWorkSheet->mergeCells($bankCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->setCellValue($bankCol.$beginRow, 'Tổng giám đốc');

$objWorkSheet->setTitle('VCB');

//SHEET 1
$sheet = 1;
$objWorkSheet = $objPHPExcel->createSheet($sheet);

$objWorkSheet->getPageSetup()->setScale(100);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objWorkSheet->getPageMargins()->setTop(0.2);
$objWorkSheet->getPageMargins()->setLeft(0.0);
$objWorkSheet->getPageMargins()->setRight(0.0);
$objWorkSheet->getPageMargins()->setBottom(0.2);
$objWorkSheet->getDefaultStyle()->getFont()->setName('Times New Roman');
$objWorkSheet->getDefaultStyle()->getFont()->setSize(10);

$stt = 1;
$column = array();

$column[$stt++] = 'A';
$column[$stt++] = 'B';
$column[$stt++] = 'C';
$column[$stt++] = 'D';
$column[$stt++] = 'E';
$column[$stt++] = 'F';

$stt = 1;

$noCol = $column[$stt++];
$officeCol = $column[$stt++];
$empIDCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$bankCol = $column[$stt++];
$netPaymentCol = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(8);
$objWorkSheet->getColumnDimension($officeCol)->setWidth(22);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(12);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(18);
$objWorkSheet->getColumnDimension($netPaymentCol)->setWidth(15);

$beginRow = 1;
//header
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Đơn vị');

$objWorkSheet->getStyle($empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($empIDCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($empIDCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($empIDCol.$beginRow, 'Công ty TNHH Shimada Shoji (Việt Nam)');
//end header

$beginRow = 6;
$objWorkSheet->mergeCells($noCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(14);
$objWorkSheet->setCellValue($noCol.$beginRow, 'DANH SÁCH LƯƠNG TIỀN MẶT');
$beginRow++;

$objWorkSheet->mergeCells($noCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(14);
$objWorkSheet->setCellValue($noCol.$beginRow, 'THÁNG '.$month."/".$year);

$beginRow = 10;
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->setCellValue($noCol.$beginRow, "STT");
$objWorkSheet->setCellValue($officeCol.$beginRow, "Khu vực");
$objWorkSheet->setCellValue($empIDCol.$beginRow, "Mã NV");
$objWorkSheet->setCellValue($fullNameCol.$beginRow, "Họ và tên");
$objWorkSheet->setCellValue($bankCol.$beginRow, "Số tài khoản");
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "Số tiền(VND)");
$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$netPaymentCol.$beginRow);

//print data
$beginRow++;
$num = 1;

$sql = " SELECT dusbmh.*, us.bankaccountnumber, off.officename ".
	" FROM tbldetailusersalarybymonthhistories dusbmh".
	" LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
	" LEFT JOIN tbloffices off ON us.officeid=off.officeid ".
	" WHERE ofyear='".$year."' AND ofmonth='".$month."' AND dusbmh.netpayment > 0 AND (us.bankaccountnumber='' OR us.bankaccountnumber IS NULL) $cond ".
	" ORDER BY off.officename, username";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

while($record = DB_fetch_array($result)){

	$userId = $record['userid'];

	$objWorkSheet->setCellValue($noCol.$beginRow, $num);
	$objWorkSheet->setCellValue($officeCol.$beginRow, $record['officename']);
	$objWorkSheet->setCellValue($empIDCol.$beginRow, $userId);
	$objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['username']);
	$objWorkSheet->setCellValue($netPaymentCol.$beginRow, $record['netpayment']);

	$num ++;
	$beginRow ++;
}

$objWorkSheet->mergeCells($noCol.$beginRow.":".$bankCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

if($num > 1){
	$objWorkSheet->getStyle($netPaymentCol.$beginRow)->getFont()->setBold(true);
	$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "=SUM(".$netPaymentCol."11:".$netPaymentCol.($beginRow-1).")");
}

$objWorkSheet->getStyle($noCol."11:".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($bankCol."11:".$netPaymentCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($netPaymentCol."11:".$netPaymentCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
$objWorkSheet->getStyle($noCol."11:".$netPaymentCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$beginRow += 2;

$objWorkSheet->mergeCells($bankCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->setCellValue($bankCol.$beginRow, 'Ngày '.date('d').' Tháng '.date('m').' Năm '.date('Y'));
$beginRow++;

$objWorkSheet->mergeCells($bankCol.$beginRow.":".$netPaymentCol.$beginRow);
$objWorkSheet->getStyle($bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->setCellValue($bankCol.$beginRow, 'Tổng giám đốc');

$objWorkSheet->setTitle('CASH');

$objPHPExcel->setActiveSheetIndex(0);

$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("SalaryToBank_".$month.$year.".xls");
?>