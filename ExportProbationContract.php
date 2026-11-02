<?php

$objPHPExcel = new PHPExcel();
$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(77);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.6);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setHeader(0.3);
$objPHPExcel->getActiveSheet()->getPageMargins()->setFooter(0.3);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(14);

$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(0.92);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(1.24);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(2.24);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(2.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(2.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(2.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(2.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(5.42);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(7.58);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(4.08);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(4.08);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(3.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(6.38);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(7.38);
$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(6.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(8.74);
$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(5.38);
$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(6.38);
$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(6.96);
$objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(5.91);
$objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.91);
$objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(6.53);
$objPHPExcel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(19);

$rowIndex = 1;
$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

	$userId = $row['userid'];
	$officeId = $row['officeid'];
	$isOffice = $row['is_office'];
	$offAddress = $row['address1'];
	$isHN = $officeId == $HN_OFFICE_ID;
	$isBD = $officeId == $BD_OFFICE_ID;

	$contractNo = $row['contractno'];
	$contractStartDay = date('d/m/Y', strtotime($row['contractstartday']));
	$contractEndDay = $row['contractendday'] != '0000-00-00' ? date('d/m/Y', strtotime($row['contractendday'])) : '';
	$perfect = 100000;

	$sqlGetSalaryHistory =  " SELECT * FROM `tblsalaryhistory`".
		" WHERE userid='$userId' AND applieddate<='".$row['contractstartday']."'".
		" ORDER BY applieddate DESC LIMIT 0,1";
	$resultGetSalaryHistory = DB_query($sqlGetSalaryHistory,$db);
	$recordGetSal = DB_fetch_array($resultGetSalaryHistory);

	$salary = isset($recordGetSal['salary']) ? CompatNumberFormat($recordGetSal['salary']) : '';

	$rIndex = Num($rowIndex) + 1;

	$objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":N".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(10);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, mb_strtoupper ($row['comp_name'], "UTF-8"));

	$objPHPExcel->getActiveSheet()->mergeCells("O".$rIndex.":T".$rIndex);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "   Cộng Hòa Xã Hội Chủ Nghĩa Việt Nam");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(13);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
	$objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Số:  ".$contractNo);

	$objPHPExcel->getActiveSheet()->mergeCells("O".$rIndex.":T".$rIndex);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "   Độc Lập - Tự Do - Hạnh Phúc");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->mergeCells("O".$rIndex.":T".$rIndex);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("O".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "   ---o0o---");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->getRowDimension($rIndex)->setRowHeight(30.5);
	$objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":T".$rIndex);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(22);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "HỢP ĐỒNG THỬ VIỆC");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Chúng tôi");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Một bên là: ".$row['comp_name']." (gọi tắt là Công ty)");

	if($isHN){
		$rIndex++;
		$objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Địa chỉ: Phòng 5, tầng 13, tòa nhà Harec, số 4A Láng Hạ, phường Thành Công, Quận Ba Đình, Hà Nội,");
		$rIndex++;
		$objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Việt Nam");
	}else{
		$rIndex++;
		$objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Địa chỉ: 28 VSIP, Đường số 3, KCN Việt Nam-Singapore, P.Bình Hòa,TP. Thuận An,T.Bình Dương (factory)");

		$rIndex++;
		$objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Và, 63 Phạm Ngọc Thạch, P.6, Quận 3, Tp Hồ Chí Minh (office)");
	}

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->setCellValue('F'.($rIndex), "Người đại diện: Ông KANEDA KATSUNORI ; Quốc tịch: Nhật Bản ; Năm sinh: 26/03/1968");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue('F'.($rIndex), "Số hộ chiếu: TK5838799  cấp ngày: 18/11/2011  tại: Nhật Bản ; Chức vụ: Tổng giám đốc");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue('F'.($rIndex), "Với tư cách là Người sử dụng lao động.");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Và một bên là: Ông/ Bà ".mb_strtoupper ($row['realname'], "UTF-8"));

	$rIndex++;
	$tmp = explode("-", $row['birthdate']);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Sinh ngày $tmp[2] Tháng $tmp[1] Năm  $tmp[0]");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Địa chỉ thường trú: ".$row['homeaddress']);

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "CMND số:  ".$row['idnumber']."   cấp ngày:  ".$row['idissuedate']."  tại:  ".$row['idissueplace']);

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Với tư cách là Người lao động.");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Thỏa thuận ký kết hợp đồng lao động và cam kết làm đúng những điều khoản dưới đây:");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setSize(15);
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Điều 1: Thời hạn, mức lương và thời giờ làm việc");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "a.");

	if($isOffice){
		$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Loại hợp đồng thử việc: Thời hạn 02 (hai) tháng từ ngày $contractStartDay đến $contractEndDay");
	}else{
		$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Loại hợp đồng thử việc: Thời hạn 01 (một) tháng từ ngày $contractStartDay đến $contractEndDay");
	}

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "b.");
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Chức danh chuyên môn: ".$row['companyposition']);

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "c.");
    if($isHN){
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Nơi làm việc: Phòng 5, tầng 13, tòa nhà Harec, số 4A Láng Hạ, phường Thành Công, Quận Ba Đình,");
        $rIndex++;
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Hà Nội.");
    }else{
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Nơi làm việc: Số 28 Vsip, Đường số 3, KCN Việt Nam – Singapore, P. Bình Hòa, TP Thuận An,");
        $rIndex++;
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Bình Dương.");
    }

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "d.");
    if($isBD){
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Ngày giờ làm việc: Từ 7h30 đến 16h15 từ thứ 2 đến thứ 6, và 01(một) ngày thứ 7 (bảy) trong tháng.");
    }else{
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Ngày giờ làm việc: Từ 8h đến 17h từ thứ 2 đến thứ 6, và 01(một) ngày thứ 7 (bảy) trong tháng.");
    }

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "e.");
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Mức lương: $salary vnd /tháng");

	$rIndex++;
	$sqlAllowance = "SELECT ba.*, alt.is_ins, alt.allowancename FROM tblbasicallowances ba ".
		"LEFT JOIN tblallowancetypes alt ON alt.allowancetypeid=ba.allowancetypeid ".
		"WHERE ba.userid='$userId' AND ba.fromdate='".$row['contractstartday']."' AND ba.allowancetypeid=5 AND ba.amount>0";
	$resultAllowance = DB_query($sqlAllowance, $db);

	$allowance = 0;
	if(DB_num_rows($resultAllowance) > 0){
		$rowAllowance = DB_fetch_array($resultAllowance);
		$allowance = $rowAllowance['amount'];
	}

	$next = 'f';
	if(Num($allowance) > 0){
		$next = 'g';
		$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "f.");
		$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Tiền cơm trưa: ".CompatNumberFormat($allowance)." vnd /tháng");
		$rIndex++;
	}

	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "$next.");
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Hình thức thanh toán: Tiền mặt hoặc chuyển khoản.");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setSize(15);
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Điều 2: Trách nhiệm");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Sau khi được bổ nhiệm, người lao động sẽ phải thực hiện những trách nhiệm sau:");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "a.");
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Làm việc dưới sự điều hành của Ban Giám đốc và cấp quản lý trực tiếp những công việc liên quan đến");
	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "phạm vi công việc của bộ phận mình.");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "b.");
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Thực hiện đúng các quy định của Công ty đối với quá trình hoạt động sản xuất kinh doanh, các qui");
	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "định và nguyên tắc về lao động, an toàn lao động");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setSize(15);
	$objPHPExcel->getActiveSheet()->getStyle("D".$rIndex)->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Điều 3: Các điều khoản chung");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Ngoài những điều khoản đã được quy định trong Hợp đồng lao động này, Người lao động ngay từ khi bắt đầu");
	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "làm việc ở Công ty sẽ phải tuân thủ các quy định và điều kiện làm việc đã có sẵn khác do Công ty  đặt ra để");
	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "quản lý toàn bộ các nhân viên của Công ty kể cả các luật lệ hay nguyên tắc nào khác mà Công ty đề ra sau đó.");

	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Hợp đồng được lập làm hai (02) bản có sự đồng ý giữa 02 bên và có giá trị pháp lý như nhau. Mỗi bên giữ");
	$rIndex++;
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "một (1) bản.");


	$rIndex = Num($rIndex) + 2;
	$objPHPExcel->getActiveSheet()->mergeCells('D'.($rIndex).':I'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "NGƯỜI LAO ĐỘNG");

	$objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':T'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "ĐẠI DIỆN NGƯỜI SỬ DỤNG LAO ĐỘNG");

	$rIndex++;
	$objPHPExcel->getActiveSheet()->mergeCells('D'.($rIndex).':I'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "(Ký tên, ghi rõ họ tên)");

	$objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':T'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getFont()->setItalic(true);
	$objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "(Ký tên, đóng dấu)");

	$rIndex = Num($rIndex) + 4;
	$objPHPExcel->getActiveSheet()->mergeCells('C'.($rIndex).':J'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('C'.($rIndex))->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('C'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("C".$rIndex, mb_strtoupper ($row['realname'], "UTF-8"));

	$objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':T'.($rIndex));
	$objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "KANEDA KATSUNORI");

	$rowIndex = $rIndex;
	$objPHPExcel->getActiveSheet()->setBreak("A".($rowIndex), PHPExcel_Worksheet::BREAK_ROW);
	$objPHPExcel->getActiveSheet()->setBreak('U'.($rowIndex), PHPExcel_Worksheet::BREAK_COLUMN);
	$objPHPExcel->getActiveSheet()->getRowDimension($rowIndex)->setRowHeight(24.75);

}

$objPHPExcel->getActiveSheet()->setTitle('HDTV');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Hop_Dong_Thu_Viec.xls");
?>