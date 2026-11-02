<?php
	$pageSecurity = 1;
	include_once ('includes/session.inc');
	set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
	include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
	
	$fromDate = (isset($_REQUEST['fromdate'])) ? $_REQUEST['fromdate'] : date('Y-m-d');
	$toDate = (isset($_REQUEST['todate'])) ? $_REQUEST['todate'] : date('Y-m-d'); 
	
	$objPHPExcel = new PHPExcel();
	$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(100);
	$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
	$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.5);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.5);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.5);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.5);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setHeader(0.5);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setFooter(0.5);
	$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
	$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);
	
	$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(9.14);
	$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24.85);
	$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
	$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(24.85);
	$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15.14);
	$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15.14);
	$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15.14);
	$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15.14);
	$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15.14);

	$objPHPExcel->getActiveSheet()->mergeCells('A1:I1');
	$objPHPExcel->getActiveSheet()->mergeCells('A2:I2');
	$objPHPExcel->getActiveSheet()->getStyle('A1:A2')->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A1:A2')->getFont()->setSize(14);
	$objPHPExcel->getActiveSheet()->getStyle('A1:A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	
	$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Báo cáo quẹt thẻ sai');
	
	$objPHPExcel->getActiveSheet()->getStyle('A3:I3')->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A3:I3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('A3:I3')->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

	$objPHPExcel->getActiveSheet()->setCellValue('A3', 'Mã NV');
	$objPHPExcel->getActiveSheet()->setCellValue('B3', "Họ và tên");
	$objPHPExcel->getActiveSheet()->setCellValue('C3', "Ngày");
	$objPHPExcel->getActiveSheet()->setCellValue('D3', 'Phòng ban');
	$objPHPExcel->getActiveSheet()->setCellValue('E3', 'Giờ vào');
	$objPHPExcel->getActiveSheet()->setCellValue('F3', 'Giờ ra');
	$objPHPExcel->getActiveSheet()->setCellValue('G3', 'Giờ vào thực tế');
	$objPHPExcel->getActiveSheet()->setCellValue('H3', 'Giờ ra thực tế');
	$objPHPExcel->getActiveSheet()->setCellValue('I3', 'Ghi chú');
	
	$sql = " SELECT uwh.userid, us.realname, uwh.dateworked, TIME(uwh.fromdatetime) AS fromtime, ".
			"TIME(fromdatetime_byrecorder) AS fromtimereal, ".
			"TIME(uwh.todatetime) AS totime, ".
			"TIME(todatetime_byrecorder) AS totimereal, ".
			"dpm.departmentname".
		   " FROM tbluserworkhours uwh ".
		   " INNER JOIN tblusers us ON uwh.userid=us.userid".
		   " LEFT JOIN tbldepartments dpm ON us.departmentid=dpm.departmentid".
		   " WHERE uwh.dateworked BETWEEN '$fromDate' AND '$toDate'".
		   " AND (uwh.fromdatetime_byrecorder='0000-00-00 00:00:00' OR uwh.todatetime_byrecorder='0000-00-00 00:00:00')".
		   " ORDER BY uwh.dateworked";
	$result = DB_query($sql,$db);
	$rowNumber = 4;
	while($row=DB_fetch_array($result)){

		if(date('w', strtotime($row['dateworked'])) != 0){
			$objPHPExcel->getActiveSheet()->getCell("A$rowNumber")->setValueExplicit($row['userid'], PHPExcel_Cell_DataType::TYPE_STRING);
			$objPHPExcel->getActiveSheet()->setCellValue("B$rowNumber", $row['realname']);
			$objPHPExcel->getActiveSheet()->setCellValue("C$rowNumber", date('d/m/Y', strtotime($row['dateworked'])));
			$objPHPExcel->getActiveSheet()->setCellValue("D$rowNumber", $row['departmentname']);
			$objPHPExcel->getActiveSheet()->setCellValue("E$rowNumber", $row['fromtime']);
			$objPHPExcel->getActiveSheet()->setCellValue("F$rowNumber", $row['totime']);
			$objPHPExcel->getActiveSheet()->setCellValue("G$rowNumber", $row['fromtimereal']);
			$objPHPExcel->getActiveSheet()->setCellValue("H$rowNumber", $row['totimereal']);
			$rowNumber ++;
		}

	}
	DB_free_result($result);

	$objPHPExcel->getActiveSheet()->getStyle("A4:I".($rowNumber-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

	
	$objPHPExcel->getActiveSheet()->setTitle('Quet_the_sai');
	$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
	$objWriter->save("Quet_the_sai.xls");
?>