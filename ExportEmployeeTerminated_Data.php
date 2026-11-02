<?php
include_once ('includes/session.inc');
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objPHPExcel = new PHPExcel();		
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);

$fromdate = $_REQUEST['from'];
$todate = $_REQUEST['to'];

$fromdate = Date_Add_In_YMDFormat($fromdate, -1);
$todate = Date_Add_In_YMDFormat($todate, -1);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(8);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(22);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(22);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(22);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(22);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(22);
$objPHPExcel->getActiveSheet()->getStyle('A1:I2')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$objPHPExcel->getActiveSheet()->mergeCells('A1:I1');
$objPHPExcel->getActiveSheet()->getStyle('A1:I2')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A1:I2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$objPHPExcel->getActiveSheet()->duplicateStyle($objPHPExcel->getActiveSheet()->getStyle('A2'), 'B2:I2');

$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('4682B4');
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(16);
$objPHPExcel->getActiveSheet()->getStyle('A2:I2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('C0C0C0');
$objPHPExcel->getActiveSheet()->setCellValue('A1', "Danh sách nhân viên đã nghỉ việc từ ngày ".date('d/m/Y',strtotime($fromdate))." đến ".date('d/m/Y',strtotime($todate)));
$objPHPExcel->getActiveSheet()->setCellValue('A2', 'STT');
$objPHPExcel->getActiveSheet()->setCellValue('B2', 'Mã NV');
$objPHPExcel->getActiveSheet()->setCellValue('C2', 'Họ và tên');
$objPHPExcel->getActiveSheet()->setCellValue('D2', 'Bộ phận');
$objPHPExcel->getActiveSheet()->setCellValue('E2', 'Phòng ban');
$objPHPExcel->getActiveSheet()->setCellValue('F2', 'Ngày nghỉ việc');
$objPHPExcel->getActiveSheet()->setCellValue('G2', 'Ngày vào làm');
$objPHPExcel->getActiveSheet()->setCellValue('H2', 'Ghi chú');

$rowIndex = 3;
$sql = " SELECT tu.*, divi.division, td.departmentname  FROM tblusers tu ".
		"LEFT JOIN tbldivisions divi ON tu.divisionid=divi.divisionid  ".
		"LEFT JOIN tbldepartments td ON tu.departmentid=td.departmentid  ".
	   " WHERE terminatedate BETWEEN '$fromdate' AND '$todate'".
	   " GROUP BY tu.userid ORDER BY terminatedate DESC";

$result = DB_query($sql,$db);
$i = 1;

while($row = DB_fetch_array($result)){
	
	if($row['terminatedate'] == $row['probationstart']){
		continue;
	}
	
	$objPHPExcel->getActiveSheet()->setCellValue("A$rowIndex", $i);
	$objPHPExcel->getActiveSheet()->setCellValueExplicit("B$rowIndex", $row['userid'],PHPExcel_Cell_DataType::TYPE_STRING);
	$objPHPExcel->getActiveSheet()->setCellValue("C$rowIndex", $row['realname']);
	$objPHPExcel->getActiveSheet()->setCellValue("D$rowIndex", $row['division']);
	$objPHPExcel->getActiveSheet()->setCellValue("E$rowIndex", $row['departmentname']);
	$objPHPExcel->getActiveSheet()->setCellValue("F$rowIndex", date('d/m/Y',strtotime($row['terminatedate'])));
	$objPHPExcel->getActiveSheet()->setCellValue("G$rowIndex", date('d/m/Y',strtotime($row['probationstart'])));
	$rowIndex++;
	$i ++;
	
}
$rowIndex--;

$objPHPExcel->getActiveSheet()->getStyle("G3:H$rowIndex")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle("A3:B$rowIndex")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle("A3:I$rowIndex")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_HAIR);
$objPHPExcel->getActiveSheet()->setTitle('Danh_sach_NV_nghi_viec');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Danh_sach_NV_nghi_viec.xls");
?>