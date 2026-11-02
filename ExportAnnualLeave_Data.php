<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$border_thin = array(
	'style' => PHPExcel_Style_Border::BORDER_THIN,
);
$border_left = array (
	'border' => array (
		'left' => $border_thin
	)
);
$border_right = array(
	'border' => array(
		'right' => $border_thin
	)
);
$border_bottom = array(
	'border' => array(
		'bottom' => $border_thin
	)
);
$beginRow = 1;
$userID = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$period = isset($_REQUEST['period']) ? $_REQUEST['period'] : '';

$tmp = explode("-", $period);
$year = $tmp[0];
$month = $tmp[1];
$lastDay = getLastDayOfMonth($month, $year);

$cond = '';
if($userID != ''){
	$cond = " AND userid='$userID'";
}

$sql = "SELECT us.*, dp.departmentname FROM tblusers us ".
	"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".
	"WHERE us.sys=0 AND (us.terminatedate='0000-00-00' OR us.terminatedate>'$year-$month-01') $cond ORDER BY userid";

$result = DB_query($sql, $db);
$num_row = DB_num_rows($result);

$objPHPExcel = new PHPExcel();

$objPHPExcel->getProperties()->setCreator("Maarten Balliauw");
$objPHPExcel->getProperties()->setLastModifiedBy("Maarten Balliauw");
$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
$objPHPExcel->getProperties()->setCategory("Test result file");

$objPHPExcel->getActiveSheet()->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

/* $objPHPExcel->getActiveSheet()->getProtection()->setSheet(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSelectLockedCells(true);
$objPHPExcel->getActiveSheet()->getProtection()->setSelectUnlockedCells(true); */

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(7);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(30);

$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->mergeCells("A$beginRow:L$beginRow");
$objPHPExcel->getActiveSheet()->getStyle('A' . $beginRow)->getFont()->setSize(16);
$objPHPExcel->getActiveSheet()->setCellValue('A' . $beginRow, "REPORT ANNUAL LEAVE IN $month/$year");

$beginRow += 2;

$objPHPExcel->getActiveSheet()->getStyle("A$beginRow:I$beginRow")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow), "B$beginRow:H$beginRow");
$objPHPExcel->getActiveSheet()->setCellValue("A$beginRow", 'No.');
$objPHPExcel->getActiveSheet()->setCellValue("B$beginRow", 'Mã NV');
$objPHPExcel->getActiveSheet()->setCellValue("C$beginRow", 'Họ và tên');
$objPHPExcel->getActiveSheet()->setCellValue("D$beginRow", 'Phòng ban');
$objPHPExcel->getActiveSheet()->setCellValue("E$beginRow", 'Tổng');
$objPHPExcel->getActiveSheet()->setCellValue("F$beginRow", 'Đầu kì');
$objPHPExcel->getActiveSheet()->setCellValue("G$beginRow", 'Nghỉ PN trong kì(d)');
$objPHPExcel->getActiveSheet()->setCellValue("H$beginRow", 'Nghỉ KL trong kì(d)');
$objPHPExcel->getActiveSheet()->setCellValue("I$beginRow", 'Cuối kì');
$objPHPExcel->getActiveSheet()->setCellValue("J$beginRow", 'PN hiện tại');
$objPHPExcel->getActiveSheet()->setCellValue("K$beginRow", 'Ngày vào làm');
$objPHPExcel->getActiveSheet()->setCellValue("L$beginRow", 'Notes');
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':'.'L'.$beginRow)->getAlignment()->setWrapText(true);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':'.'L'.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A'.$beginRow.':'.'L'.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB("ffff33");

$beginRow ++;
$objPHPExcel->getActiveSheet()->freezePane('D'.$beginRow);
$index_data = $beginRow;
$index = 1;

while ($row = DB_fetch_array($result)) {

	$userId = $row['userid'];

	$objPHPExcel->getActiveSheet()->setCellValue("A$beginRow", $index++);
	$objPHPExcel->getActiveSheet()->setCellValue("B$beginRow", $userId);
	$objPHPExcel->getActiveSheet()->setCellValue("C$beginRow", $row['realname']);
	$objPHPExcel->getActiveSheet()->setCellValue("D$beginRow", $row['departmentname']);


	$sqlAnnual = "SELECT * FROM tblannualleaves WHERE userid='$userId' AND ofyear=$year";
	$resultAnnual = DB_query($sqlAnnual, $db);
	$rowAnnualCur = DB_fetch_array($resultAnnual);

	$sqlAnnual = "SELECT * FROM tbl_annual_by_month WHERE user_id='$userId' AND year=$year AND month=$month";
	$resultAnnual = DB_query($sqlAnnual, $db);
	$rowAnnualMonth = DB_fetch_array($resultAnnual);

	$sqlLeave = "SELECT * FROM tbluserleaves WHERE userid='$userId' AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'";
	$resultLeave = DB_query($sqlLeave, $db);

	$annualLeave = 0;
	$unpaidLeave = 0;

	while($rowLeave = DB_fetch_array($resultLeave)){
		if(in_array($rowLeave['leavetypeid'], $ARR_ANNUAL_LEAVE_TYPE)){
			$annualLeave = Num($annualLeave) + (Num($rowLeave['leaveamount'])/8);
		}else if(in_array($rowLeave['leavetypeid'], $ARR_UNPAID_LEAVE_TYPE)){
			$unpaidLeave = Num($unpaidLeave) + (Num($rowLeave['leaveamount'])/8);
		}
	}

	$objPHPExcel->getActiveSheet()->setCellValue("E$beginRow", $rowAnnualCur['total_annual']);
	$objPHPExcel->getActiveSheet()->setCellValue("F$beginRow", $rowAnnualMonth['start_annual']);
	$objPHPExcel->getActiveSheet()->setCellValue("G$beginRow", $annualLeave);
	$objPHPExcel->getActiveSheet()->setCellValue("H$beginRow", $unpaidLeave);
	$objPHPExcel->getActiveSheet()->setCellValue("I$beginRow", $rowAnnualMonth['end_annual']);
	$objPHPExcel->getActiveSheet()->setCellValue("J$beginRow", $rowAnnualCur['annual_remain']);

	if($row['probationstart']==''){
		$objPHPExcel->getActiveSheet()->setCellValue("K$beginRow", '');
	}else{
		$objPHPExcel->getActiveSheet()->setCellValue("K$beginRow", date("d/m/Y", strtotime($row['probationstart'])));
	}

	$objPHPExcel->getActiveSheet()->setCellValue("L$beginRow", $row['notes']);
	$objPHPExcel->getActiveSheet()->getStyle("A$beginRow:L$beginRow")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
	$objPHPExcel->getActiveSheet()->getStyle("B$beginRow:D$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
	$objPHPExcel->getActiveSheet()->getStyle("A$beginRow:A$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("E$beginRow:K$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("L$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

	$beginRow++;

}

$beginRow--;
$objPHPExcel->getActiveSheet()->setTitle("REPORT ANNUAL LEAVE");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("ReportAnnual$month-$year.xls");
?>