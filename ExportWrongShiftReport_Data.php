<?php
$pageSecurity = 1;
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$date = (isset($_REQUEST['date'])) ? $_REQUEST['date'] : '2010/04/10';

$objPHPExcel = new PHPExcel();
$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(74);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(1);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(1);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setHeader(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setFooter(0.5);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);

$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20.04);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(11.21);

$objPHPExcel->getActiveSheet()->mergeCells("A1:O1");
$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->setCellValue("A1", "Wrong Shift Attending");

$groupArray = array();
$groupIDArray = array();
$useridArray = array();
$index = 1;
$order = 0;

$sql = "SELECT DISTINCT tg.groupname, tu.groupid FROM tblusers tu, tblgroups tg
		WHERE tu.groupid = tg.groupid AND tu.userid IN (SELECT userid FROM tblshiftdurationcheck WHERE iodate = '$date')";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){
	$groupArray[$index] = $row['groupname'];
	$groupIDArray[$index] = $row['groupid'];
	$index++;
}
DB_free_result($result);

$index = 1;
$sql = "SELECT DISTINCT userid FROM tblshiftdurationcheck WHERE iodate='$date'";
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){
	$useridArray[$index] = $row['userid'];
	$index++;
}
DB_free_result($result);

$rowIndex = 4;

$groupTotal = 0;
$shiftTotal = 0;

for($index = 1; $index <= count($groupArray); $index++){

	$order = 1;
	$sqlCount = "SELECT COUNT(*) total FROM tblusers tu, tblshiftdurationcheck tsc, tblgroups tg".
				" WHERE tu.groupid = tg.groupid AND tu.userid = tsc.userid AND tsc.iodate = '$date' AND (tsc.late > 8 OR tsc.early > 8) AND tg.groupid = ".$groupIDArray[$index];
	$resultCount = DB_query($sqlCount, $db);
	$rowCount = DB_fetch_array($resultCount);

	$sql = "SELECT tu.userid, tu.realname, tsc.iodate, tsc.late, tsc.early".
			" FROM tblusers tu, tblshiftdurationcheck tsc, tblgroups tg".
			" WHERE tu.groupid = tg.groupid AND tu.userid = tsc.userid AND tsc.iodate = '$date' AND (tsc.late > 8 OR tsc.early > 8) AND tg.groupid = ".$groupIDArray[$index];
	$result = DB_query($sql, $db);
	$numrow = DB_num_rows($result);

	if(Num($rowCount['total']) != 0){

		$sql = "SELECT userid FROM tblusers WHERE groupid = ".$groupIDArray[$index];
		$resultUID = DB_query($sql, $db);
		$rowUID = DB_fetch_array($resultUID);
		DB_free_result($resultUID);
		$field = "d".substr($date, 8, 2);
		$sql = "SELECT $field FROM tblshiftkeys WHERE userid = '".$rowUID['userid']."' AND ofmonth=".substr($date, 5, 2)." AND ofyear=".substr($date, 0, 4);
		$resultShift = DB_query($sql, $db);
		$row = DB_fetch_array($resultShift);
		DB_free_result($resultShift);
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setSize(12);
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", "Shift");
		$objPHPExcel->getActiveSheet()->getStyle("B$rowIndex")->getFont()->setSize(12);
		$objPHPExcel->getActiveSheet()->getStyle("B$rowIndex")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->setCellValue("B$rowIndex", $row[$field]);
		
		$shiftTotal++;
		
		$rowIndex += 2;
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setSize(12);
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", "Group:");
		$objPHPExcel->getActiveSheet()->getStyle("B$rowIndex")->getFont()->setSize(12);
		$objPHPExcel->getActiveSheet()->getStyle("B$rowIndex")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->setCellValue("B$rowIndex", $groupArray[$index]);
		$rowIndex += 2;
		
		$groupTotal++;
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);

		$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle("A$rowIndex"), "B$rowIndex:I$rowIndex");
		$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", 'No.');
		$objPHPExcel->getActiveSheet()->setCellValue("B$rowIndex", 'Emp.ID');
		$objPHPExcel->getActiveSheet()->setCellValue("C$rowIndex", 'FullName');
		$objPHPExcel->getActiveSheet()->setCellValue("D$rowIndex", 'Date');
		$objPHPExcel->getActiveSheet()->setCellValue("E$rowIndex", 'Time In');
		$objPHPExcel->getActiveSheet()->setCellValue("F$rowIndex", 'Time Out');
		$objPHPExcel->getActiveSheet()->setCellValue("G$rowIndex", 'Late In');
		$objPHPExcel->getActiveSheet()->setCellValue("H$rowIndex", 'Out Early');
		$objPHPExcel->getActiveSheet()->setCellValue("I$rowIndex", 'Signature');
		$rowIndex++;

		while($row = DB_fetch_array($result)){
			
			$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", $order);
			$objPHPExcel->getActiveSheet()->getCell("B$rowIndex")->setValueExplicit($row['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValue("C$rowIndex", $row['realname']);
			$iodate = substr($row['iodate'], 8, 2).'/'.substr($row['iodate'], 5, 2).'/'.substr($row['iodate'], 0, 4);
			$objPHPExcel->getActiveSheet()->setCellValue("D$rowIndex", $iodate);
			$objPHPExcel->getActiveSheet()->setCellValue("G$rowIndex", $row['late']);
			$objPHPExcel->getActiveSheet()->setCellValue("H$rowIndex", $row['early']);

			$sqlInOut = "SELECT TIME(fromdatetime) timein, TIME(todatetime) timeout FROM tbluserworkhours WHERE userid = '".$row['userid']."' AND dateworked = '".$row['iodate']."'";
			$resultInOut = DB_query($sqlInOut, $db);
			$rowInOut = DB_fetch_array($resultInOut);
			DB_free_result($resultInOut);

			$objPHPExcel->getActiveSheet()->setCellValue("E$rowIndex", $rowInOut['timein']);
			$objPHPExcel->getActiveSheet()->setCellValue("F$rowIndex", $rowInOut['timeout']);
			$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex:B$rowIndex")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle("D$rowIndex:I$rowIndex")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
			$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex:I$rowIndex")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$rowIndex++;
			$order++;

		}

		$order--;
		$rowIndex++;
		$rowCountTotal = $rowIndex - 1;
		
	}

	DB_free_result($result);

}

$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setSize(12);
$objPHPExcel->getActiveSheet()->getStyle("A$rowIndex")->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle("A$rowIndex"), "A$rowIndex:I".($rowIndex+10));
$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", "Group Total: ");
$rowIndex++;
$objPHPExcel->getActiveSheet()->setCellValue("B$rowIndex", "Receiver");
$objPHPExcel->getActiveSheet()->setCellValue("D$rowIndex", "Checked by");
$objPHPExcel->getActiveSheet()->setCellValue("H$rowIndex", "Prepared");
$rowIndex+=2;
$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", "Đề nghị nhóm xác nhận và nộp lại ngày:");
$rowIndex++;
$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", "Shift Total: $shiftTotal");
$rowIndex++;
$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", 'Total wrong shift or sweeping: ');

$objPHPExcel->getActiveSheet()->setTitle('Wrong shift report');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("WrongShiftReport.xls");
?>