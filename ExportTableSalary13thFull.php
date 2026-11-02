<?php
include_once('includes/session.inc');

$period = isset($_REQUEST['period'])?$_REQUEST['period']:'';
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
$month = 13;
$year = $tmp[0];
$nextYear = Num($year) + 1;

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

$objWorkSheet->getPageSetup()->setScale(55);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A3);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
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
$column[$stt++] = 'G';
$column[$stt++] = 'H';
$column[$stt++] = 'I';
$column[$stt++] = 'J';
$column[$stt++] = 'K';
$column[$stt++] = 'L';
$column[$stt++] = 'M';
$column[$stt++] = 'N';
$column[$stt++] = 'O';
$column[$stt++] = 'P';
$column[$stt++] = 'Q';
$column[$stt++] = 'R';
$column[$stt++] = 'S';
$column[$stt++] = 'T';
$column[$stt++] = 'U';
$column[$stt++] = 'V';
$column[$stt++] = 'W';
$column[$stt++] = 'X';
$column[$stt++] = 'Y';
$column[$stt++] = 'Z';

$stt = 1;
$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$accCodeCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$bankCol = $column[$stt++];
$salaryCol = $column[$stt++];
$seniorCol = $column[$stt++];
$totalLeaveCol = $column[$stt++];
$transferAnnualCol = $column[$stt++];
$totalAnnualCol = $column[$stt++];
$totalUnpaidCol = $column[$stt++];
$monthCountCol = $column[$stt++];
$calcRateImportCol = $column[$stt++];
$calcRateCol = $column[$stt++];
$totalIncomeCol = $column[$stt++];
$taxCol = $column[$stt++];
$netPaymentCol = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(7);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(10);
$objWorkSheet->getColumnDimension($accCodeCol)->setWidth(11);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(15);
$objWorkSheet->getColumnDimension($salaryCol)->setWidth(15);
$objWorkSheet->getColumnDimension($seniorCol)->setWidth(12);
$objWorkSheet->getColumnDimension($transferAnnualCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalAnnualCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalUnpaidCol)->setWidth(12);
$objWorkSheet->getColumnDimension($monthCountCol)->setWidth(12);
$objWorkSheet->getColumnDimension($calcRateImportCol)->setWidth(12);
$objWorkSheet->getColumnDimension($calcRateCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalIncomeCol)->setWidth(12);
$objWorkSheet->getColumnDimension($taxCol)->setWidth(12);
$objWorkSheet->getColumnDimension($netPaymentCol)->setWidth(12);

$beginRow = 1;
//header
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Công Ty TNHH Shimada Shoji( Việt nam)');

$beginRow++;
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(24);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->setCellValue($noCol.$beginRow, 'TIỀN LƯƠNG THÁNG 13 NĂM '.$year);
//end header

$beginRow += 2;
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->setCellValue($noCol.$beginRow, "STT\r\n(1)");
$objWorkSheet->setCellValue($empIDCol.$beginRow, "Mã NV\r\n(2)");
$objWorkSheet->setCellValue($accCodeCol.$beginRow, "Nhóm\r\n(3)");
$objWorkSheet->setCellValue($fullNameCol.$beginRow, "Họ và tên\r\n(4)");
$objWorkSheet->setCellValue($bankCol.$beginRow, "Số TK\r\n(5)");
$objWorkSheet->setCellValue($salaryCol.$beginRow, "Lương căn bản\r\n(6)");
$objWorkSheet->setCellValue($seniorCol.$beginRow, "Thâm niên\r\n01/01/$nextYear\r\n(7)");
$objWorkSheet->setCellValue($totalLeaveCol.$beginRow, "Tổng giờ nghỉ trong năm\r\n(8)");
$objWorkSheet->setCellValue($transferAnnualCol.$beginRow, "Ngày phép đầu kì\r\n(9)");
$objWorkSheet->setCellValue($totalAnnualCol.$beginRow, "Ngày phép trong kì\r\n(10)");
$objWorkSheet->setCellValue($totalUnpaidCol.$beginRow, "Tổng nghỉ ngoài phép\r\n(11)");
$objWorkSheet->setCellValue($monthCountCol.$beginRow, "Số tháng được tính lương T13\r\n(12)");
$objWorkSheet->setCellValue($calcRateImportCol.$beginRow, "Tỉ lệ chênh lệch\r\n(13)");
$objWorkSheet->setCellValue($calcRateCol.$beginRow, "Tỉ lệ tính lương T13\r\n(14)");
$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, "Số tiền\r\n(15)");
$objWorkSheet->setCellValue($taxCol.$beginRow, "Thuế\r\n(16)");
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "Thực nhận\r\n(17)");
$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$netPaymentCol.$beginRow);

//print data
$beginRow++;
$num = 1;
$cond = '';

if ($exportBy == 'EmployeeID'){
	$employeeID = isset($_REQUEST['employeeID'])?$_REQUEST['employeeID']:'';
	$cond .= " AND userid='$employeeID'";
}elseif($exportBy == 'Department'){
	$department = isset($_REQUEST['department'])?$_REQUEST['department']:'';
	$cond .= " AND department_id='$department'";
}elseif($exportBy == 'Office'){
	$officeId = isset($_REQUEST['office'])?$_REQUEST['office']:'';

	if(Num($officeId) == 1){
		$cond .= " AND office_id='6'";
	}else{
		$cond .= " AND office_id<>'6'";
	}

}

$sql = " SELECT s13th.*, us.acc_code, us.bankaccountnumber, us.realname FROM tbl_salary_13th s13th".
	" LEFT JOIN tblusers us ON us.userid=s13th.user_id ".
	" WHERE ofyear='".$year."' $cond ".
	" ORDER BY user_id";

$result = DB_query($sql,$db);

while($record = DB_fetch_array($result)){

	$userId = $record['user_id'];

	$objWorkSheet->setCellValue($noCol.$beginRow, $num);
	$objPHPExcel->getActiveSheet()->setCellValueExplicit($empIDCol.$beginRow, $userId,PHPExcel_Cell_DataType::TYPE_STRING);
	$objWorkSheet->setCellValue($accCodeCol.$beginRow, $record['acc_code']);
	$objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['realname']);
	$objPHPExcel->getActiveSheet()->setCellValueExplicit($bankCol.$beginRow, $record['bankaccountnumber'],PHPExcel_Cell_DataType::TYPE_STRING);
	$objWorkSheet->setCellValue($salaryCol.$beginRow, $record['salary']);
	$objWorkSheet->setCellValue($seniorCol.$beginRow, $record['senior']);
	$objWorkSheet->setCellValue($totalLeaveCol.$beginRow, $record['total_leave']);
	$objWorkSheet->setCellValue($transferAnnualCol.$beginRow, $record['annual_transfer']);
	$objWorkSheet->setCellValue($totalAnnualCol.$beginRow, $record['total_annual']);
	$objWorkSheet->setCellValue($totalUnpaidCol.$beginRow, $record['total_unpaid_leave']);
	$objWorkSheet->setCellValue($monthCountCol.$beginRow, $record['month_count']);
	$objWorkSheet->setCellValue($calcRateImportCol.$beginRow, $record['calc_rate_import']);
	$objWorkSheet->setCellValue($calcRateCol.$beginRow, $record['calc_rate']);
	$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, $record['total_income']);
	$objWorkSheet->setCellValue($taxCol.$beginRow, $record['tax']);
	$objWorkSheet->setCellValue($netPaymentCol.$beginRow, $record['net_payment']);

	$num ++;
	$beginRow ++;

}

$objWorkSheet->getStyle($noCol.$beginRow.":".$netPaymentCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow.":".$netPaymentCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->mergeCells($noCol.$beginRow.":".$bankCol.$beginRow);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

$objWorkSheet->setCellValue($salaryCol.$beginRow, "=SUM($salaryCol"."5:$salaryCol".($beginRow-1).")");
$objWorkSheet->setCellValue($seniorCol.$beginRow, "=SUM($seniorCol"."5:$seniorCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalLeaveCol.$beginRow, "=SUM($totalLeaveCol"."5:$totalLeaveCol".($beginRow-1).")");
$objWorkSheet->setCellValue($transferAnnualCol.$beginRow, "=SUM($transferAnnualCol"."5:$transferAnnualCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalAnnualCol.$beginRow, "=SUM($totalAnnualCol"."5:$totalAnnualCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalUnpaidCol.$beginRow, "=SUM($totalUnpaidCol"."5:$totalUnpaidCol".($beginRow-1).")");
$objWorkSheet->setCellValue($monthCountCol.$beginRow, "=SUM($monthCountCol"."5:$monthCountCol".($beginRow-1).")");
$objWorkSheet->setCellValue($calcRateImportCol.$beginRow, "=SUM($calcRateImportCol"."5:$calcRateImportCol".($beginRow-1).")");
$objWorkSheet->setCellValue($calcRateCol.$beginRow, "=SUM($calcRateCol"."5:$calcRateCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, "=SUM($totalIncomeCol"."5:$totalIncomeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($taxCol.$beginRow, "=SUM($taxCol"."5:$taxCol".($beginRow-1).")");
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "=SUM($netPaymentCol"."5:$netPaymentCol".($beginRow-1).")");

$objWorkSheet->getStyle($noCol."5:".$accCodeCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($bankCol."5:".$bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($salaryCol."5:".$netPaymentCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');
$objWorkSheet->getStyle($calcRateImportCol."5:".$calcRateImportCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0.00;-#,##0.00;"-"');
$objPHPExcel->getActiveSheet()->getStyle($calcRateCol."5:".$calcRateCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0.00');
$objWorkSheet->getStyle($noCol."5:".$netPaymentCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$objWorkSheet->setTitle("Thang13-$year");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Thang13-$year.xls");
?>