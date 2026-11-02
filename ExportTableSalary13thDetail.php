<?php
include_once('includes/session.inc');

$period = isset($_REQUEST['period'])?$_REQUEST['period']:'';
$exportBy = isset($_REQUEST['exportBy'])?$_REQUEST['exportBy']:'';

$sql = "SELECT * FROM tblsalaryperiods WHERE salaryperiodid='$period'";
$result = DB_query($sql, $db);
$row = DB_fetch_array($result);

$tmp = explode("-", $row['salaryperiodname']);
$month = 13;
$year = $tmp[0];

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/Writer/Excel2007.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';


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
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.2);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.2);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(12);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(30);
$beginRow = 1;

$cond = '';
$officeText = '';
$isBranch = '';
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
		$officeText = 'Tại Hà Nội';
		$isBranch = 'Chi nhánh';
	}else{
		$cond .= " AND office_id<>'6'";
		$officeText = 'Tại TPHCM';
		$isBranch = '';
	}
}

$sql = " SELECT s13th.*, us.acc_code, us.bankaccountnumber, us.realname FROM tbl_salary_13th s13th".
	" LEFT JOIN tblusers us ON us.userid=s13th.user_id ".
	" WHERE ofyear='".$year."' $cond ".
	" ORDER BY user_id";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

while($row = DB_fetch_array($result)){
	//header
	$userId = $row['user_id'];

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, "$isBranch Công ty TNHH Shimada Shoji (Việt Nam) $officeText");
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'MSNV:');

	$objPHPExcel->getActiveSheet()->getStyle('B'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('B'.$beginRow, $userId);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Tên NV:');

	$objPHPExcel->getActiveSheet()->getStyle('B'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('B'.$beginRow, $row['realname']);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('33FF33');
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, "BẢNG LƯƠNG THÁNG 13/$year");
	$beginRow += 5;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.":".'H'.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('CCCCFF');
	$beginRow++;

	$startBorder = $beginRow;
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Lương căn bản:');

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
	$objPHPExcel->getActiveSheet()->setCellValue('H'.$beginRow, $row['salary']);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Thâm niên:');

	$objPHPExcel->getActiveSheet()->setCellValue('H'.$beginRow, $row['senior']);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Tỷ lệ số năm:');

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow)->getNumberFormat()->setFormatCode('#,##0.00');
	$objPHPExcel->getActiveSheet()->setCellValue('H'.$beginRow, $row['calc_rate']);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Thuế TNCN:');

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
	$objPHPExcel->getActiveSheet()->setCellValue('H'.$beginRow, -Num($row['tax']));
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':H'.$beginRow)->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_DOTTED);
	$beginRow++;

	$endBorder = $beginRow;
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Thực lãnh:');

	$objPHPExcel->getActiveSheet()->getStyle('H'.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
	$objPHPExcel->getActiveSheet()->setCellValue('H'.$beginRow, $row['net_payment']);
	$objPHPExcel->getActiveSheet()->getStyle('H'.$startBorder.':H'.$endBorder)->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.":".'H'.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'F'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.":".'F'.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, 'Tổng thực lãnh:');

	$objPHPExcel->getActiveSheet()->mergeCells('G'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('G'.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
	$objPHPExcel->getActiveSheet()->getStyle('G'.$beginRow.":".'H'.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
	$objPHPExcel->getActiveSheet()->getStyle('G'.$beginRow)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->setCellValue('G'.$beginRow, $row['net_payment']);
	$beginRow += 3;

	$objPHPExcel->getActiveSheet()->mergeCells('F'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('F'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('F'.$beginRow, date('d M Y'));
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'B'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, "Người lập biểu");

	$objPHPExcel->getActiveSheet()->mergeCells('F'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('F'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('F'.$beginRow, "Tổng Giám Đốc");
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'B'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, "(Đã ký)");

	$objPHPExcel->getActiveSheet()->mergeCells('F'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('F'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('F'.$beginRow, "(Đã ký)");
	$beginRow++;

	$objPHPExcel->getActiveSheet()->mergeCells('A'.$beginRow.":".'B'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('A'.$beginRow, "Phan Thị Ngọc Diệu");

	$objPHPExcel->getActiveSheet()->mergeCells('F'.$beginRow.":".'H'.$beginRow);
	$objPHPExcel->getActiveSheet()->getStyle('F'.$beginRow)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('F'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue('F'.$beginRow, "KANEDA KATSUNORI");
	$beginRow += 4;

	$objPHPExcel->getActiveSheet()->setBreak("A".$beginRow, PHPExcel_Worksheet::BREAK_ROW);
	$objPHPExcel->getActiveSheet()->setBreak('W'.$beginRow, PHPExcel_Worksheet::BREAK_COLUMN);
	$beginRow++;
}

$objPHPExcel->getActiveSheet()->setTitle("Payslip13_$year");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Payslip13_$year.xls");
?>