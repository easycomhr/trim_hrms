<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$deptId = (isset($_REQUEST['department_id'])) ? $_REQUEST['department_id'] : '';
$fromDate = (isset($_REQUEST['from'])) ? $_REQUEST['from'] : '2010/03/01';
$toDate = (isset($_REQUEST['to'])) ? $_REQUEST['to'] : '2010/03/10';
$from = substr($fromDate, 8, 2).'/'.substr($fromDate, 5, 2).'/'.substr($fromDate, 0, 4);
$to = substr($toDate, 8, 2).'/'.substr($toDate, 5, 2).'/'.substr($toDate, 0, 4);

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

$stt = 1;
$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$vietNameCol = $column[$stt++];
$deptCol = $column[$stt++];
$otDateCol = $column[$stt++];
$startTimeCol = $column[$stt++];
$EndTimeCol = $column[$stt++];
$actualOTCol = $column[$stt++];
$otNoteCol = $column[$stt++];
$statusCol = $column[$stt++];

$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(6);
$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension($vietNameCol)->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(25);
$objPHPExcel->getActiveSheet()->getColumnDimension($otDateCol)->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension($startTimeCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($EndTimeCol)->setWidth(12);
$objPHPExcel->getActiveSheet()->getColumnDimension($actualOTCol)->setWidth(13);
$objPHPExcel->getActiveSheet()->getColumnDimension($otNoteCol)->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension($statusCol)->setWidth(10);

//header
$beginRow = 2;
$objPHPExcel->getActiveSheet()->mergeCells($noCol.$beginRow.":".$statusCol.$beginRow);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setSize(15);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, 'OVERTIME REPORT '. substr($fromDate, 8,2)."/".substr($fromDate, 5,2)."/".substr($fromDate, 0,4).' - '.substr($toDate, 8,2)."/".substr($toDate, 5,2)."/".substr($toDate, 0,4));
$beginRow++;

$objPHPExcel->getActiveSheet()->mergeCells($noCol.$beginRow.":".$statusCol.$beginRow);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setSize(15);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);

$beginRow += 2;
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
$objPHPExcel->getActiveSheet()->setCellValue($otDateCol.$beginRow, 'Ngày');
$objPHPExcel->getActiveSheet()->setCellValue($startTimeCol.$beginRow, 'Giờ vào');
$objPHPExcel->getActiveSheet()->setCellValue($EndTimeCol.$beginRow, 'Giờ ra');
$objPHPExcel->getActiveSheet()->setCellValue($actualOTCol.$beginRow, 'Giờ OT');
$objPHPExcel->getActiveSheet()->setCellValue($otNoteCol.$beginRow, 'Ghi chú');
$objPHPExcel->getActiveSheet()->setCellValue($statusCol.$beginRow, 'Tình trạng');
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$statusCol.$beginRow);

$beginRow ++;
$total = 0;
$no = 1;

$cond = '';
if($deptId != ''){
	$cond = "AND us.departmentid=$deptId";
}

$sql =  "SELECT DISTINCT us.userid, us.realname, dp.departmentname ".
	"FROM tblusers us ".
	"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid WHERE us.sys=0 $cond ORDER BY us.userid";


$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);
$sumIndexActual = '';

while($record = DB_fetch_array($result)){

	$userid = $record['userid'];

	$sqlOT = "SELECT ot.* ,getShiftkey(ot.userid,ot.otdate) AS shiftid, ".
		"time(uh.fromdatetime) fromdatetime, time(uh.todatetime) todatetime ".
		"FROM tblovertimelist ot ".
		"INNER JOIN tblusers us ON ot.userid = us.userid ".
		"LEFT JOIN tbluserworkhours uh ON us.userid=uh.userid and ot.otdate = uh.dateworked ".
		"WHERE ot.totalovertime<>0 AND ot.userid='$userid' AND ot.otdate BETWEEN '$fromDate' AND '$toDate' ORDER BY ot.otdate";

	$resultOT = DB_query($sqlOT,$db);

	if(DB_num_rows($resultOT) > 0){

		$countOT = 0;
		$startSum = $beginRow;


		$objPHPExcel->getActiveSheet()->setCellValue($noCol.$beginRow, $no);
		$objPHPExcel->getActiveSheet()->getCell($empIDCol.$beginRow)->setValueExplicit($record['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
		$objPHPExcel->getActiveSheet()->setCellValue($vietNameCol.$beginRow, $record['realname']);
		$objPHPExcel->getActiveSheet()->setCellValue($deptCol.$beginRow, $record['departmentname']);

		while($recordOT = DB_fetch_array($resultOT)){

			$countOT++;

			$objPHPExcel->getActiveSheet()->setCellValue($otDateCol.$beginRow, substr($recordOT['otdate'], 8,2)."/".substr($recordOT['otdate'], 5,2)."/".substr($recordOT['otdate'], 0,4));
			$objPHPExcel->getActiveSheet()->setCellValue($startTimeCol.$beginRow, $recordOT['fromdatetime']);
			$objPHPExcel->getActiveSheet()->setCellValue($EndTimeCol.$beginRow, $recordOT['todatetime']);
			$objPHPExcel->getActiveSheet()->setCellValue($actualOTCol.$beginRow, $recordOT['totalovertime']);
			$objPHPExcel->getActiveSheet()->setCellValue($otNoteCol.$beginRow, $recordOT['comment']);

			if(Num($recordOT['approved']) == 1){
				$objPHPExcel->getActiveSheet()->setCellValue($statusCol.$beginRow, 'Approved');
			}else{
				$objPHPExcel->getActiveSheet()->setCellValue($statusCol.$beginRow, '');
			}

			$beginRow++;

		}

		if($countOT != 0){

			$objPHPExcel->getActiveSheet()->getStyle($EndTimeCol.$beginRow.":".$actualOTCol.$beginRow)->getFont()->setBold(true);
			$objPHPExcel->getActiveSheet()->getStyle($EndTimeCol.$beginRow.":".$actualOTCol.$beginRow)->getFont()->setSize(14);
			$objPHPExcel->getActiveSheet()->setCellValue($EndTimeCol.$beginRow, "Total: ");

			$objPHPExcel->getActiveSheet()->setCellValue($actualOTCol.$beginRow, "=SUM($actualOTCol$startSum:$actualOTCol".($startSum+$countOT-1).")");
			$sumIndexActual .= $actualOTCol.$beginRow.",";

		}

		$beginRow++;
		$no++;

	}


}

$beginRow++;
$sumIndexActual = substr($sumIndexActual, 0, strlen($sumIndexActual) -1);

$objPHPExcel->getActiveSheet()->setCellValue($EndTimeCol.$beginRow, "Total: ");

if($sumIndexActual != ''){
	$objPHPExcel->getActiveSheet()->setCellValue($actualOTCol.$beginRow, "=SUM($sumIndexActual)");
}

$objPHPExcel->getActiveSheet()->getStyle($EndTimeCol.$beginRow.":".$actualOTCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($EndTimeCol.$beginRow.":".$actualOTCol.$beginRow)->getFont()->setSize(14);
$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$deptCol.$beginRow)->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle($actualOTCol."7:".$actualOTCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0.00');
$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($otDateCol."7:".$actualOTCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle($noCol."7:".$statusCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$objPHPExcel->getActiveSheet()->setTitle("OT Detail");
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("OTDetail.xls");

?>