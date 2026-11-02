<?php

$objPHPExcel = new PHPExcel();
$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(75);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.5);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.4);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.3);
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
    $offAddress = $row['address1'];
    $contractNo = $row['contractno'];
    $contractStartDay = date('d/m/Y', strtotime($row['contractstartday']));
    $contractEndDay = $row['contractendday'] != '0000-00-00' ? date('d/m/Y', strtotime($row['contractendday'])) : '';
    $perfect = 100000;

    $isHN = $officeId == $HN_OFFICE_ID;
    $isBD = $officeId == $BD_OFFICE_ID;

    $sqlGetSalaryHistory =  " SELECT * FROM `tblsalaryhistory`".
        " WHERE userid='$userId' AND applieddate<='".$row['contractstartday']."'".
        " ORDER BY applieddate DESC LIMIT 0,1";
    $resultGetSalaryHistory = DB_query($sqlGetSalaryHistory,$db);
    $recordGetSal = DB_fetch_array($resultGetSalaryHistory);

    $salary = isset($recordGetSal['salary']) ? CompatNumberFormat($recordGetSal['salary']) : '';


    $rIndex = Num($rowIndex) + 1;

    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":M".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(10);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, mb_strtoupper ($row['comp_name'], "UTF-8"));

    $objPHPExcel->getActiveSheet()->mergeCells("N".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("N".$rIndex, "   Cộng Hòa Xã Hội Chủ Nghĩa Việt Nam");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Số:  ".$contractNo);

    $objPHPExcel->getActiveSheet()->mergeCells("N".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("N".$rIndex, "   Độc Lập - Tự Do - Hạnh Phúc");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->mergeCells("N".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("N".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("N".$rIndex, "   ---o0o---");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->getRowDimension($rIndex)->setRowHeight(30.5);
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(22);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "HỢP ĐỒNG LAO ĐỘNG");

    $rIndex = Num($rIndex) + 3;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Chúng tôi");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Một bên là: ".$row['comp_name']." (gọi tắt là Công ty)");

    if($isHN){
        $rIndex++;
        $objPHPExcel->getActiveSheet()->setCellValue('D'.($rIndex), "Địa chỉ: Phòng 5, tầng 13, tòa nhà Harec, số 4A Láng Hạ, phường Thành Công, Quận Ba Đình, Hà Nội, Việt Nam");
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
    $call = Num($row['sex']) == 0 ? 'Bà' : 'Ông';
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Và một bên là: $call ".mb_strtoupper ($row['realname'], "UTF-8"));

    $rIndex++;
    $tmp = explode("-", $row['birthdate']);
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Sinh ngày $tmp[2] Tháng $tmp[1] Năm  $tmp[0]");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Địa chỉ thường trú: ".$row['homeaddress']);

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "CMND số: ".$row['idnumber']."  cấp ngày: ".$row['idissuedate']." tại: ".$row['idissueplace']);

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Với tư cách là Người lao động.");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Thỏa thuận ký kết hợp đồng lao động và cam kết làm đúng những điều khoản dưới đây:");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(15);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Điều 1: Thời hạn, mức lương và thời giờ làm việc");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "a.");

    if($contractEndDay != '' && $contractEndDay != '01/01/1970'){
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Loại hợp đồng lao động: ".$row['contracttypename']." từ ngày $contractStartDay đến ngày $contractEndDay");
    }else{
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Loại hợp đồng lao động: ".$row['contracttypename']." bắt đầu từ ngày $contractStartDay");
    }

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "b.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Chức danh chuyên môn: ".$row['companyposition']." - ".$row['departmentname']);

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
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Mức lương và phụ cấp:");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "•");
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Tiền lương Gross: $salary vnd /tháng ");


    $sqlAllowance = "SELECT ba.*, alt.is_ins, alt.allowancename FROM tblbasicallowances ba ".
        "LEFT JOIN tblallowancetypes alt ON alt.allowancetypeid=ba.allowancetypeid ".
        "WHERE ba.userid='$userId' AND ba.fromdate<='".$row['contractstartday']."' AND ba.amount>0 ".
        "AND (ba.todate IS NULL OR ba.todate='0000-00-00' OR ba.todate>'".$row['contractstartday']."')";

    $resultAllowance = DB_query($sqlAllowance, $db);

    $arrIns = array();
    $arrNotIns = array();
    $iIns = 0;
    $iNotIns = 0;
    while($rowAllowance = DB_fetch_array($resultAllowance)){

        if(Num($rowAllowance['is_ins']) == 1){
            $iIns++;
            $arrIns[$iIns]['name'] = $rowAllowance['allowancename'];
            $arrIns[$iIns]['amount'] = $rowAllowance['amount'];
        }else{
            $iNotIns++;
            $arrNotIns[$iNotIns]['name'] = $rowAllowance['allowancename'];
            $arrNotIns[$iNotIns]['amount'] = $rowAllowance['amount'];
        }
    }

    foreach($arrIns as $ins){
        $rIndex++;
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "•");
        $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Phụ cấp ".$ins['name'].": ".CompatNumberFormat($ins['amount'])." vnd/tháng");
    }

    if(count($arrNotIns) > 0){
        $rIndex++;
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "•");
        $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Các khoản chế độ và phúc lợi khác:");

        foreach($arrNotIns as $notIns){
            $rIndex++;
            $objPHPExcel->getActiveSheet()->setCellValue("H".$rIndex, "Tiền ".$notIns['name'].": ".CompatNumberFormat($notIns['amount'])." vnd/tháng");
        }
    }

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "•");
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Mức lương đóng BHXH- BHYT - BHTN là mức lương Gross và các khoản");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "phụ cấp, không bao gồm các khoản chế độ và phúc lợi nêu trên. Chia làm 2 phần như sau:");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "o");
    $objPHPExcel->getActiveSheet()->setCellValue("H".$rIndex, "Phần người lao động phải chịu BHXH: 8%, BHYT:1.5%, BHTN: 1%-> tổng cộng  10.5 %,");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("H".$rIndex, "sẽ trừ vào lương thực lãnh hàng tháng.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "o");
    $objPHPExcel->getActiveSheet()->setCellValue("H".$rIndex, "Phần công ty phải đóng cho người lao động BHXH:17.5%, BHYT:3%, BHTN: 1%-> tổng");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("H".$rIndex, "cộng : 21.5%");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "f.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Thuế Thu Nhập Cá Nhân (TNCN): Tất cả các khoản lương cơ bản, Phụ Cấp, Chế độ, Phúc Lợi, tiền");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "thưởng (nếu có): Người lao động phải chịu. Công ty sẽ chịu trách nhiệm khai báo thuế thu nhập cá");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "nhân cho Người lao động, thanh toán cho cơ quan quản lý Thuế và khấu trừ vào lương thực lãnh");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "của người lao động. Người lao động có trách nhiệm quyết toán thuế với cơ quan thuế.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "g.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Hình thức thanh toán: Tiền mặt hoặc chuyển khoản, trễ nhất ngày 05 tây hàng tháng");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(15);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Điều 2: Quyền lợi");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Người lao động sẽ được hưởng thêm một tháng lương vào dịp Tết Âm lịch ứng với trọn 12 tháng làm việc ở");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Công ty tính từ tháng 01. Nếu Người lao động làm việc chưa đủ 12 tháng thì sẽ được hưởng theo tỷ lệ");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "tính trên tổng số tháng làm việc trong năm.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Người lao động được hưởng thêm quyền lợi về gói bảo hiểm tai nạn 24/24 do công ty mua cho người lao động");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "kể từ ngày ký hợp đồng lao động chính thức.");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(15);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Điều 3: Trách nhiệm");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Sau khi được bổ nhiệm, người lao động sẽ phải thực hiện những trách nhiệm sau:");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "a.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Làm việc dưới sự điều hành của Ban Giám đốc và cấp quản lý trực tiếp những công việc liên quan đến");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "phạm vi công việc của bộ phận mình.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "b.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Thực hiện đúng các quy định của Công ty đối với quá trình hoạt động sản xuất kinh doanh, các qui định");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "và nguyên tắc về lao động, an toàn lao động");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(15);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Điều 4: Chấm dứt hợp đồng");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "a.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Hai bên thoả thuận rằng mỗi bên có thể chấm dứt Hợp đồng này bằng cách thông báo trước cho bên còn");
    $rIndex++;

    if(Num($row['contracttypeid']) == 4){ //vo thoi han
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "lại trước bốn mươi lăm (45) ngày.");
    }else{
        $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "lại trước ba mươi (30) ngày.");
    }

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "b.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Công ty có thể chấm dứt Hợp đồng với Người lao động mà không cần thông báo hoặc thanh toán (trừ");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "khi có yêu cầu của pháp luật) khi xảy ra những trường hợp sau đây:");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "i.");
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Người lao động đã có hành vi sai trái nghiêm trọng, xứng đáng bị sa thải theo luật định.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "ii.");
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Người lao động cố tình vi phạm những quy định hay những thỏa thuận được đề cập trong Hợp đồng");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "này; sao lãng trách nhiệm, hoặc bất cứ các công việc nào mà Công ty đã giao cho Người lao động; đã");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "được nhắc nhở, khiển trách mà vẫn vi phạm.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "iii.");
    $objPHPExcel->getActiveSheet()->setCellValue("G".$rIndex, "Người lao động đã có những hành vi làm cho bản thân hoặc Công ty mang tai tiếng, đã được nhắc");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "nhở, khiển trách mà vẫn vi phạm.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "c.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Sau khi chấm dứt Hợp đồng lao động này vì bất cứ lý do gì, Người lao động sẽ phải ngay lập tức trả lại");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "cho Công ty toàn bộ các loại tài liệu và các bản sao có liên quan đến sở hữu trí tuệ và công việc kinh");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "doanh của Công ty mà Người lao động đang nắm giữ hoặc trong tầm kiểm soát của Người lao động.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "d.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Toàn bộ các tài sản vật chất của Công ty hoặc các tài sản mà Công ty đứng tên trên hợp đồng mà Người");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "lao động đang nắm giữ sẽ phải ngay lập tức hoàn trả cho Công ty.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "e.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Từ thời điểm chấm dứt Hợp đồng, Người lao động sẽ không được quyền sử dụng tài sản trí tuệ của Công");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "ty dưới bất cứ hình thức nào.");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("E".$rIndex, "f.");
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "Điều khoản này sẽ được áp dụng trong thời gian sau ngày chấm dứt Hợp đồng và trong khi Công ty vẫn");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("F".$rIndex, "đang tiếp tục các hoạt động kinh doanh hiện có.");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->mergeCells("B".$rIndex.":U".$rIndex);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setSize(15);
    $objPHPExcel->getActiveSheet()->getStyle("B".$rIndex)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValue("B".$rIndex, "Điều 5: Các điều khoản chung");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Ngoài những điều khoản đã được quy định trong Hợp đồng lao động này, Người lao động ngay từ khi bắt đầu");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "làm việc ở Công ty sẽ phải tuân thủ các quy định và điều kiện làm việc đã có sẵn khác do Công ty  đặt ra để");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "quản lý toàn bộ các nhân viên của Công ty kể cả các luật lệ hay nguyên tắc nào khác mà Công ty đề ra sau đó.");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Người lao động cũng được thừa hưởng tất cả các quyền lợi vật chất (nếu có) đã có sẵn do công ty đặt ra cho");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "toàn bộ nhân viên của công ty, kể cả các quyền lợi sau đó được quy định như là 1 văn bản chung hoặc thỏa");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "ước lao động tập thể dành cho toàn thể nhân viên công ty.");

    $rIndex = Num($rIndex) + 2;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "Hợp đồng được lập làm hai (02) bản có sự đồng ý giữa 02 bên và có giá trị pháp lý như nhau. Mỗi bên giữ một");
    $rIndex++;
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "(1) bản.");


    $rIndex = Num($rIndex) + 3;
    $objPHPExcel->getActiveSheet()->mergeCells('D'.($rIndex).':I'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "NGƯỜI LAO ĐỘNG");

    $objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':U'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "ĐẠI DIỆN NGƯỜI SỬ DỤNG LAO ĐỘNG");

    $rIndex++;
    $objPHPExcel->getActiveSheet()->mergeCells('D'.($rIndex).':I'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getFont()->setItalic(true);
    $objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, "(Ký tên, ghi rõ họ tên)");

    $objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':U'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getFont()->setItalic(true);
    $objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "(Ký tên, đóng dấu)");

    $rIndex = Num($rIndex) + 5;
    $objPHPExcel->getActiveSheet()->mergeCells('D'.($rIndex).':I'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('D'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("D".$rIndex, mb_strtoupper ($row['realname'], "UTF-8"));

    $objPHPExcel->getActiveSheet()->mergeCells('O'.($rIndex).':U'.($rIndex));
    $objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('O'.($rIndex))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValue("O".$rIndex, "KANEDA KATSUNORI");

    $rowIndex = $rIndex;
    $objPHPExcel->getActiveSheet()->setBreak("A".($rowIndex), PHPExcel_Worksheet::BREAK_ROW);
    $objPHPExcel->getActiveSheet()->setBreak('V'.($rowIndex), PHPExcel_Worksheet::BREAK_COLUMN);
    $objPHPExcel->getActiveSheet()->getRowDimension($rowIndex)->setRowHeight(24.75);

}

$objPHPExcel->getActiveSheet()->setTitle('HDLD');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Hop_Dong_Lao_Dong_CNV.xls");
?>