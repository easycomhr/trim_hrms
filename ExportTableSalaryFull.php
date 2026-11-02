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
$month = $tmp[1];
$year = $tmp[0];
$fromDate = $row['fromdate'];
$toDate = $row['todate'];
$standardWorkingDay = $row['standardworkingday'];

$sqlParam = "SELECT * FROM tblparameters WHERE applieddate<='$toDate'";
$resultParam = DB_query($sqlParam,$db);
$param = array();

while($rowParam = DB_fetch_array($resultParam)){

    $sqlPA = "SELECT * FROM tblparameters WHERE confname='".$rowParam['confname']."' AND applieddate<='$toDate' ORDER BY applieddate DESC LIMIT 0,1";
    $resultPA = DB_query($sqlPA,$db);
    $rowPA = DB_fetch_array($resultPA);
    $param[$rowPA['confname']] = $rowPA['confvalue'];

}

$insuranceMax = $param['Max of SI'];
$maxInsuranceJ = $param['Max of UI'];

$PITDeductDependent = $param['PIT'];
$PITDeduction = $param['TaxDeduction'];

$socialInsurance = $param['EE_SIns'];
$healthInsurance = $param['EE_HIns'];
$empInsurance = $param['EE_JIns'];

$socialInsuranceComp = $param['ER_SIns'];
$healthInsuranceComp = $param['ER_HIns'];
$empInsuranceComp = $param['ER_JIns'];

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

$objWorkSheet->getPageSetup()->setScale(52);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A3);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
$objWorkSheet->getPageMargins()->setTop(0.2);
$objWorkSheet->getPageMargins()->setLeft(0.0);
$objWorkSheet->getPageMargins()->setRight(0.0);
$objWorkSheet->getPageMargins()->setBottom(0.5);
$objWorkSheet->getDefaultStyle()->getFont()->setName('Times New Roman');
$objWorkSheet->getDefaultStyle()->getFont()->setSize(10);

$objWorkSheet->getHeaderFooter()->setOddFooter('&RPAGE &P');
$objWorkSheet->getHeaderFooter()->setEvenFooter('&RPAGE &P');


$sqlAllowance = "SELECT * FROM tblallowancetypes WHERE allowancetypeid ORDER BY allowancename";
$resultAllowance = DB_query($sqlAllowance, $db);
$arrAllowance = array();
$arrAllowanceID = array();
$arrColumnAllow = array();

while($rowAllowance = DB_fetch_array($resultAllowance)){
    $arrAllowance[$rowAllowance['allowancetypeid']] = $rowAllowance['allowancename'];
    $arrAllowanceID[] = $rowAllowance['allowancetypeid'];
}

$cond = '';
$isHN = false;
if ($exportBy == 'EmployeeID'){
    $employeeID = isset($_REQUEST['employeeID'])?$_REQUEST['employeeID']:'';
    $cond .= " AND dusbmh.userid='$employeeID'";
}elseif($exportBy == 'Department'){
    $department = isset($_REQUEST['department'])?$_REQUEST['department']:'';
    $cond .= " AND dusbmh.department_id='$department'";
}elseif($exportBy == 'Office'){
    $officeId = isset($_REQUEST['office'])?$_REQUEST['office']:'';

    if(Num($officeId) == 1){
        $isHN = true;
        $cond .= " AND dusbmh.office_id='6'";
    }else{
        $cond .= " AND dusbmh.office_id<>'6'";
    }

}

$objWorkSheet->freezePane('E11');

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
$column[$stt++] = 'AA';
$column[$stt++] = 'AB';
$column[$stt++] = 'AC';
$column[$stt++] = 'AD';
$column[$stt++] = 'AE';
$column[$stt++] = 'AF';
$column[$stt++] = 'AG';
$column[$stt++] = 'AH';
$column[$stt++] = 'AI';
$column[$stt++] = 'AJ';
$column[$stt++] = 'AK';
$column[$stt++] = 'AL';
$column[$stt++] = 'AM';
$column[$stt++] = 'AN';
$column[$stt++] = 'AO';
$column[$stt++] = 'AP';
$column[$stt++] = 'AQ';
$column[$stt++] = 'AR';
$column[$stt++] = 'AS';
$column[$stt++] = 'AT';
$column[$stt++] = 'AU';
$column[$stt++] = 'AV';

$stt = 1;

$noCol = $column[$stt++];
$accCodeCol = $column[$stt++];
$empIDCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$genderCol = $column[$stt++];
$bankCol = $column[$stt++];
$basicIncomeCol = $column[$stt++];
$totalOTAmountCol = $column[$stt++];

foreach ($arrAllowanceID as $allowanceID){
    $arrColumnAllow[$allowanceID] = $column[$stt++];
}

$otherAllowanceCol = $column[$stt++];
$mealCol = $column[$stt++];
$totalIncomeCol = $column[$stt++];

$socialIns5Col = $column[$stt++];
$healthIns1Col = $column[$stt++];
$joblessIns1Col = $column[$stt++];
$totalInsCol = $column[$stt++];
$unionFeeCol = $column[$stt++];
$pitDeductionCol = $column[$stt++];
$pitDependantCol = $column[$stt++];

$totalUnpaidSalaryCol = $column[$stt++];
$taxableIncomeCol = $column[$stt++];
$taxCol = $column[$stt++];
$tax10Col = $column[$stt++];
$advanceCol = $column[$stt++];
$paymentAfterPITCol = $column[$stt++];
$paymentMethodCol = $column[$stt++];
$netPaymentCol = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(7);
$objWorkSheet->getColumnDimension($accCodeCol)->setWidth(11);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(15);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($genderCol)->setWidth(8);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(15);
$objWorkSheet->getColumnDimension($basicIncomeCol)->setWidth(14);
$objWorkSheet->getColumnDimension($totalOTAmountCol)->setWidth(10);

foreach ($arrColumnAllow as $col){
    $objWorkSheet->getColumnDimension($col)->setWidth(15);
}

$objWorkSheet->getColumnDimension($otherAllowanceCol)->setWidth(15);
$objWorkSheet->getColumnDimension($mealCol)->setWidth(15);
$objWorkSheet->getColumnDimension($totalIncomeCol)->setWidth(12);
$objWorkSheet->getColumnDimension($socialIns5Col)->setWidth(12);
$objWorkSheet->getColumnDimension($healthIns1Col)->setWidth(12);
$objWorkSheet->getColumnDimension($joblessIns1Col)->setWidth(12);
$objWorkSheet->getColumnDimension($totalInsCol)->setWidth(12);
$objWorkSheet->getColumnDimension($unionFeeCol)->setWidth(12);
$objWorkSheet->getColumnDimension($pitDeductionCol)->setWidth(12);
$objWorkSheet->getColumnDimension($pitDependantCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalUnpaidSalaryCol)->setWidth(12);
$objWorkSheet->getColumnDimension($taxableIncomeCol)->setWidth(12);
$objWorkSheet->getColumnDimension($taxCol)->setWidth(12);
$objWorkSheet->getColumnDimension($tax10Col)->setWidth(12);
$objWorkSheet->getColumnDimension($advanceCol)->setWidth(12);
$objWorkSheet->getColumnDimension($paymentAfterPITCol)->setWidth(12);
$objWorkSheet->getColumnDimension($paymentMethodCol)->setWidth(12);
$objWorkSheet->getColumnDimension($netPaymentCol)->setWidth(12);

$beginRow = 1;
//header
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'CÔNG TY TNHH VIỆT NAM TRIM MANUFACTURING');

$beginRow = 4;
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(24);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->setCellValue($noCol.$beginRow, 'BẢNG THANH TOÁN LƯƠNG '.$year);

$beginRow = 6;
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'THÁNG '.$month);
//end header

$beginRow = 8;

$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->mergeCells($noCol.$beginRow.":".$noCol.($beginRow+2));
$objWorkSheet->setCellValue($noCol.$beginRow, "番目\r\nSTT");
$objWorkSheet->mergeCells($accCodeCol.$beginRow.":".$accCodeCol.($beginRow+2));
$objWorkSheet->setCellValue($accCodeCol.$beginRow, "グループ\r\nNhóm");
$objWorkSheet->mergeCells($empIDCol.$beginRow.":".$empIDCol.($beginRow+2));
$objWorkSheet->setCellValue($empIDCol.$beginRow, "コード\r\nMã NV");
$objWorkSheet->mergeCells($fullNameCol.$beginRow.":".$fullNameCol.($beginRow+2));
$objWorkSheet->setCellValue($fullNameCol.$beginRow, "氏名\r\nHọ và tên");
$objWorkSheet->mergeCells($genderCol.$beginRow.":".$genderCol.($beginRow+2));
$objWorkSheet->setCellValue($genderCol.$beginRow, "性別\r\nGiới tính");
$objWorkSheet->mergeCells($bankCol.$beginRow.":".$bankCol.($beginRow+2));
$objWorkSheet->setCellValue($bankCol.$beginRow, "口座番号\r\nTài khoản ngân hàng");


$objWorkSheet->mergeCells($basicIncomeCol.$beginRow.":".$totalIncomeCol.($beginRow+1));
$objWorkSheet->setCellValue($basicIncomeCol.$beginRow, "給料と他金額\r\nTiền lương và các khoản thu nhập khác");


$objWorkSheet->setCellValue($basicIncomeCol.($beginRow+2), "給料\r\nLương căn bản");
$objWorkSheet->setCellValue($totalOTAmountCol.($beginRow+2), "残業\r\nTăng ca");

foreach ($arrAllowanceID as $allowanceID){
    $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].($beginRow+2), 'PC '.$arrAllowance[$allowanceID]);
}

$objWorkSheet->setCellValue($otherAllowanceCol.($beginRow+2), "他手当て\r\nPC khác");
$objWorkSheet->setCellValue($mealCol.($beginRow+2), "PC cơm OT");
$objWorkSheet->setCellValue($totalIncomeCol.($beginRow+2), "総収入\r\nTổng thu nhập");


$objWorkSheet->mergeCells($socialIns5Col.$beginRow.":".$totalInsCol.($beginRow+1));
$objWorkSheet->setCellValue($socialIns5Col.$beginRow, "労働者が政府に払う分\r\nCác khoản phải nộp theo quy định");


$objWorkSheet->setCellValue($socialIns5Col.($beginRow+2), "社会保険\r\nBHXH\r\n(8%)");
$objWorkSheet->setCellValue($healthIns1Col.($beginRow+2), "健康保険\r\nBHYT\r\n(1.5%)");
$objWorkSheet->setCellValue($joblessIns1Col.($beginRow+2), "失業保険\r\nBHTN\r\n(1%)");
$objWorkSheet->setCellValue($totalInsCol.($beginRow+2), "トータル\r\nTổng cộng\r\n(10.5%)");


$objWorkSheet->mergeCells($unionFeeCol.$beginRow.":".$advanceCol.$beginRow);
$objWorkSheet->setCellValue($unionFeeCol.$beginRow, "駆除される分　Các khoản khấu trừ");


$objWorkSheet->mergeCells($unionFeeCol.($beginRow+1).":".$unionFeeCol.($beginRow+2));
$objWorkSheet->setCellValue($unionFeeCol.($beginRow+1), "組合費\r\nĐoàn phí");

$objWorkSheet->mergeCells($pitDeductionCol.($beginRow+1).":".$pitDependantCol.($beginRow+1));
$objWorkSheet->setCellValue($pitDeductionCol.($beginRow+1), "Giảm trừ gia cảnh");

$objWorkSheet->setCellValue($pitDeductionCol.($beginRow+2), "自身\r\nBản thân");
$objWorkSheet->setCellValue($pitDependantCol.($beginRow+2), "属する人\r\nGia cảnh");

$objWorkSheet->mergeCells($totalUnpaidSalaryCol.($beginRow+1).":".$totalUnpaidSalaryCol.($beginRow+2));
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.($beginRow+1), "給与払わない休暇\r\nNghỉ không lương");

$objWorkSheet->mergeCells($taxableIncomeCol.($beginRow+1).":".$taxableIncomeCol.($beginRow+2));
$objWorkSheet->setCellValue($taxableIncomeCol.($beginRow+1), "課税所得\r\nThu Nhập Chịu Thuế");

$objWorkSheet->mergeCells($taxCol.($beginRow+1).":".$tax10Col.($beginRow+1));
$objWorkSheet->setCellValue($taxCol.($beginRow+1), "Thuế TNCN kỳ này PIT");

$objWorkSheet->setCellValue($taxCol.($beginRow+2), "所得税\r\nThường xuyên");
$objWorkSheet->setCellValue($tax10Col.($beginRow+2), "Không thường xuyên (10%)");

$objWorkSheet->mergeCells($advanceCol.($beginRow+1).":".$advanceCol.($beginRow+2));
$objWorkSheet->setCellValue($advanceCol.($beginRow+1), "先に1部払った\r\nTạm ứng");

$objWorkSheet->mergeCells($paymentAfterPITCol.$beginRow.":".$paymentAfterPITCol.($beginRow+2));
$objWorkSheet->setCellValue($paymentAfterPITCol.$beginRow, "手取り給与\r\nThu nhập sau khi trừ thuế Income after PIT");

$objWorkSheet->mergeCells($paymentMethodCol.$beginRow.":".$paymentMethodCol.($beginRow+2));
$objWorkSheet->setCellValue($paymentMethodCol.$beginRow, "Hình thức trả tiền");

$objWorkSheet->mergeCells($netPaymentCol.$beginRow.":".$netPaymentCol.($beginRow+2));
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "先に出した分を引いた後金額\r\nThực Nhận\r\nReal Income");

$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$netPaymentCol.($beginRow+2));

//print data
$beginRow += 3;
$num = 1;

$sql = " SELECT dusbmh.*, us.acc_code, us.taxcode, us.insurancenumber, us.sex, us.bankaccountnumber ".
    " FROM tbldetailusersalarybymonthhistories dusbmh".
    " LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
    " WHERE ofyear='".$year."' AND ofmonth='".$month."' $cond ".
    " ORDER BY us.probationstart ASC";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

$arrAcc = array();

while($record = DB_fetch_array($result)){

    $userId = $record['userid'];

    $objWorkSheet->getRowDimension($beginRow)->setRowHeight(32);

    $objWorkSheet->setCellValue($noCol.$beginRow, $num);
    $objWorkSheet->setCellValue($accCodeCol.$beginRow, $record['acc_code']);
    $objWorkSheet->setCellValue($empIDCol.$beginRow, $userId);
    $objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['username']);
    $objWorkSheet->setCellValue($genderCol.$beginRow, Num($record['sex']) == 0 ? 'Nữ' : 'Nam');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit($bankCol.$beginRow, $record['bankaccountnumber'],PHPExcel_Cell_DataType::TYPE_STRING);
    $objWorkSheet->setCellValue($basicIncomeCol.$beginRow, $record['salary']);
    $objWorkSheet->setCellValue($totalOTAmountCol.$beginRow, $record['total_ot_amount']);

    foreach ($arrAllowanceID as $allowanceID){

        $sqlAll = "SELECT * FROM tbl_allowance_per_month ".
            "WHERE ofyear='$year' AND ofmonth='$month' AND userid='$userId' AND allowance_id='$allowanceID'";
        $resultAll = DB_query($sqlAll, $db);
        $rowAll = DB_fetch_array($resultAll);

        $allowanceAmount = isset($rowAll['allowance_amount']) ? $rowAll['allowance_amount'] : 0;
        $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].$beginRow, $allowanceAmount);

    }

    $objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, $record['other_allowance']);
    $objWorkSheet->setCellValue($mealCol.$beginRow, $record['meal_ot_allowance']);
    $objWorkSheet->setCellValue($totalIncomeCol.$beginRow, $record['totalincome']);
    $objWorkSheet->setCellValue($socialIns5Col.$beginRow, $record['socialinspersonal']);
    $objWorkSheet->setCellValue($healthIns1Col.$beginRow, $record['healthinspersonal']);
    $objWorkSheet->setCellValue($joblessIns1Col.$beginRow, $record['joblessinspersonal']);
    $objWorkSheet->setCellValue($totalInsCol.$beginRow, Num($record['socialinspersonal']) + Num($record['healthinspersonal']) + Num($record['joblessinspersonal']));
    $objWorkSheet->setCellValue($unionFeeCol.$beginRow, $record['unionfee']);
    $objWorkSheet->setCellValue($pitDeductionCol.$beginRow, Num($record['is_pit10']) == 0 ? $PITDeduction : 0);
    $objWorkSheet->setCellValue($pitDependantCol.$beginRow, Num($record['is_pit10']) == 0 ? Num($record['numberofdependent']) * Num($PITDeductDependent) : 0);
    $objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, Num($record['unpaid_salary_amount']) + Num($record['unpaid_salary_amount30']) + Num($record['unpaid_salary_amount50']));
    $objWorkSheet->setCellValue($taxableIncomeCol.$beginRow, $record['taxableincome']);
    $objWorkSheet->setCellValue($taxCol.$beginRow, Num($record['is_pit10']) == 0 ? $record['tax'] : 0);
    $objWorkSheet->setCellValue($tax10Col.$beginRow, Num($record['is_pit10']) == 1 ? $record['tax'] : 0);
    $objWorkSheet->setCellValue($advanceCol.$beginRow, $record['advance']);
    $objWorkSheet->setCellValue($paymentAfterPITCol.$beginRow, $record['payment_after_pit']);
    $objWorkSheet->setCellValue($paymentMethodCol.$beginRow, $record['bankaccountnumber'] != '' ? 'CK' : 'TM');
    $objWorkSheet->setCellValue($netPaymentCol.$beginRow, $record['netpayment']);

    $num ++;
    $beginRow ++;
}

$objWorkSheet->getStyle($noCol.$beginRow.":".$netPaymentCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow.":".$netPaymentCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->mergeCells($noCol.$beginRow.":".$fullNameCol.$beginRow);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

$objWorkSheet->setCellValue($basicIncomeCol.$beginRow, "=SUM($basicIncomeCol"."11:$basicIncomeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalOTAmountCol.$beginRow, "=SUM($totalOTAmountCol"."11:$totalOTAmountCol".($beginRow-1).")");

foreach ($arrAllowanceID as $allowanceID){
    $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].$beginRow, "=SUM($arrColumnAllow[$allowanceID]"."11:$arrColumnAllow[$allowanceID]".($beginRow-1).")");
}

$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, "=SUM($otherAllowanceCol"."11:$otherAllowanceCol".($beginRow-1).")");
$objWorkSheet->setCellValue($mealCol.$beginRow, "=SUM($mealCol"."11:$mealCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, "=SUM($totalIncomeCol"."11:$totalIncomeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($socialIns5Col.$beginRow, "=SUM($socialIns5Col"."11:$socialIns5Col".($beginRow-1).")");
$objWorkSheet->setCellValue($healthIns1Col.$beginRow, "=SUM($healthIns1Col"."11:$healthIns1Col".($beginRow-1).")");
$objWorkSheet->setCellValue($joblessIns1Col.$beginRow, "=SUM($joblessIns1Col"."11:$joblessIns1Col".($beginRow-1).")");
$objWorkSheet->setCellValue($totalInsCol.$beginRow, "=SUM($totalInsCol"."11:$totalInsCol".($beginRow-1).")");
$objWorkSheet->setCellValue($unionFeeCol.$beginRow, "=SUM($unionFeeCol"."11:$unionFeeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($pitDeductionCol.$beginRow, "=SUM($pitDeductionCol"."11:$pitDeductionCol".($beginRow-1).")");
$objWorkSheet->setCellValue($pitDependantCol.$beginRow, "=SUM($pitDependantCol"."11:$pitDependantCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, "=SUM($totalUnpaidSalaryCol"."11:$totalUnpaidSalaryCol".($beginRow-1).")");
$objWorkSheet->setCellValue($taxableIncomeCol.$beginRow, "=SUM($taxableIncomeCol"."11:$taxableIncomeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($taxCol.$beginRow, "=SUM($taxCol"."11:$taxCol".($beginRow-1).")");
$objWorkSheet->setCellValue($tax10Col.$beginRow, "=SUM($tax10Col"."11:$tax10Col".($beginRow-1).")");
$objWorkSheet->setCellValue($advanceCol.$beginRow, "=SUM($advanceCol"."11:$advanceCol".($beginRow-1).")");
$objWorkSheet->setCellValue($paymentAfterPITCol.$beginRow, "=SUM($paymentAfterPITCol"."11:$paymentAfterPITCol".($beginRow-1).")");
$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "=SUM($netPaymentCol"."11:$netPaymentCol".($beginRow-1).")");

$objWorkSheet->getStyle($noCol."8:".$accCodeCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($genderCol."8:".$bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($basicIncomeCol."8:".$netPaymentCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');
$objWorkSheet->getStyle($noCol."8:".$netPaymentCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$beginRow += 5;
//SIGNATURE
$objWorkSheet->mergeCells($totalUnpaidSalaryCol.$beginRow.":".$taxCol.$beginRow);
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, "Người lập");

$objWorkSheet->mergeCells($totalUnpaidSalaryCol.($beginRow+1).":".$taxCol.($beginRow+1));
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.($beginRow+1), "Dương Thị Yến Trúc");

$objWorkSheet->mergeCells($advanceCol.$beginRow.":".$paymentMethodCol.$beginRow);
$objWorkSheet->setCellValue($advanceCol.$beginRow, "Ngày ".date('d')." tháng ".date('m')." năm ".date('Y'));

$objWorkSheet->mergeCells($advanceCol.($beginRow+1).":".$paymentMethodCol.($beginRow+1));
$objWorkSheet->setCellValue($advanceCol.($beginRow+1), "Tổng Giám Đốc");

$objWorkSheet->mergeCells($advanceCol.($beginRow+5).":".$paymentMethodCol.($beginRow+5));
$objWorkSheet->setCellValue($advanceCol.($beginRow+5), "Sato Junichi");

$objWorkSheet->getStyle($totalUnpaidSalaryCol.$beginRow.":".$paymentMethodCol.($beginRow+5))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);

//ACCOUNTING
$beginRow++;
$objPHPExcel->getActiveSheet()->setBreak("A".($beginRow), PHPExcel_Worksheet::BREAK_ROW);

$startBorder = $beginRow;
$textCol = $fullNameCol;
$accountCol = $genderCol;
$debitCol = $bankCol;
$creditCol = $basicIncomeCol;

$sqlAcc = "SELECT acc_code, SUM(totalincome) as totalincome, SUM(unpaid_salary_amount+unpaid_salary_amount30+unpaid_salary_amount50) as total_unpaid_salary, ".
    "SUM(socialinscompany) as total_sins, SUM(socialinspersonal) as socialinspersonal, ".
    "SUM(healthinscompany) as total_hins, SUM(healthinspersonal) as healthinspersonal, ".
    "SUM(joblessinscompany) as total_jins, SUM(joblessinspersonal) as joblessinspersonal, ".
    "SUM(IF(socialinscompany>0,salary_calc_ins,0)*2/100) as total_kpcd, SUM(unionfee) as unionfee, ".
    "SUM(tax) as tax ".
    "FROM tbldetailusersalarybymonthhistories dusbmh ".
    "WHERE ofyear='".$year."' AND ofmonth='".$month."' AND netpayment > 0 $cond GROUP BY acc_code";

$resultAcc = DB_query($sqlAcc, $db);
$arrAcc = array();
$totalTax = 0;
$totalUnion = 0;
$totalJIns = 0;
$totalHIns = 0;
$totalSIns = 0;

while($rowAcc = DB_fetch_array($resultAcc)){

    $arrAcc[$rowAcc['acc_code']]['totalincome'] = $rowAcc['totalincome'];
    $arrAcc[$rowAcc['acc_code']]['total_unpaid_salary'] = $rowAcc['total_unpaid_salary'];
    $arrAcc[$rowAcc['acc_code']]['total_sins'] = $rowAcc['total_sins'];
    $arrAcc[$rowAcc['acc_code']]['total_hins'] = $rowAcc['total_hins'];
    $arrAcc[$rowAcc['acc_code']]['total_jins'] = $rowAcc['total_jins'];
    $arrAcc[$rowAcc['acc_code']]['total_kpcd'] = $rowAcc['total_kpcd'];

    $totalSIns = Num($totalSIns) + Num($rowAcc['socialinspersonal']);
    $totalHIns = Num($totalHIns) + Num($rowAcc['healthinspersonal']);
    $totalJIns = Num($totalJIns) + Num($rowAcc['joblessinspersonal']);
    $totalUnion = Num($totalUnion) + Num($rowAcc['unionfee']);
    $totalTax = Num($totalTax) + Num($rowAcc['tax']);

}


$objWorkSheet->getStyle($accountCol.$beginRow.":".$creditCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->setCellValue($accountCol.$beginRow, "Account");
$objWorkSheet->setCellValue($debitCol.$beginRow, "Debit");
$objWorkSheet->setCellValue($creditCol.$beginRow, "Credit");
$beginRow++;

if($isHN && isset($arrAcc[642])){

    $sumSalPC64211 = Num($arrAcc[642]['totalincome']) - Num($arrAcc[642]['total_unpaid_salary']);
    $objWorkSheet->setCellValue($textCol.$beginRow, "Lương + PC");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64211");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSalPC64211);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $sumSalPC64211);
    $beginRow++;

    $sumSIns642 = $arrAcc[642]['total_sins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHXH");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64212");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalSIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3383");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumSIns642) + Num($totalSIns));
    $beginRow++;

    $sumHIns642 = $arrAcc[642]['total_hins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHYT");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64213");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumHIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalHIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3384");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumHIns642) + Num($totalHIns));
    $beginRow++;

    $sumJIns642 = $arrAcc[642]['total_jins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHTN");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64217");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumJIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalJIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3386");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumJIns642) + Num($totalJIns));
    $beginRow++;

    $sumKPCD642 = $arrAcc[642]['total_kpcd'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "KPCD");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64216");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumKPCD642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3382");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $sumKPCD642);
    $beginRow++;

    $objWorkSheet->setCellValue($textCol.$beginRow, "Đoàn phí trừ vào lương");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalUnion);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3382");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $totalUnion);
    $beginRow++;

//PIT
    $objWorkSheet->setCellValue($textCol.$beginRow, "PIT người VN");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalTax);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3335");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $totalTax);

}elseif(isset($arrAcc[622]) && isset($arrAcc[627]) && isset($arrAcc[641]) && isset($arrAcc[642])){

    $sumSalPC622 = Num($arrAcc[622]['totalincome']) - Num($arrAcc[622]['total_unpaid_salary']);
    $objWorkSheet->setCellValue($textCol.$beginRow, "Lương + PC");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "622");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSalPC622);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSalPC6271 = Num($arrAcc[627]['totalincome']) - Num($arrAcc[627]['total_unpaid_salary']);
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6271");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSalPC6271);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSalPC6411 = Num($arrAcc[641]['totalincome']) - Num($arrAcc[641]['total_unpaid_salary']);
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6411");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSalPC6411);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSalPC64211 = Num($arrAcc[642]['totalincome']) - Num($arrAcc[642]['total_unpaid_salary']);
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64211");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSalPC64211);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumSalPC622) + Num($sumSalPC6271) + Num($sumSalPC6411) + Num($sumSalPC64211));
    $beginRow++;

    $sumSIns622 = $arrAcc[622]['total_sins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHXH");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "622");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSIns622);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSIns627 = $arrAcc[627]['total_sins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6271");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSIns627);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSIns641 = $arrAcc[641]['total_sins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6411");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSIns641);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumSIns642 = $arrAcc[642]['total_sins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64212");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumSIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalSIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3383");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumSIns622) + Num($sumSIns627) + Num($sumSIns641) + Num($sumSIns642) + Num($totalSIns));
    $beginRow++;

//BHYT
    $sumHIns622 = $arrAcc[622]['total_hins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHYT");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "622");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumHIns622);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumHIns627 = $arrAcc[627]['total_hins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6271");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumHIns627);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumHIns641 = $arrAcc[641]['total_hins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6411");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumHIns641);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumHIns642 = $arrAcc[642]['total_hins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64213");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumHIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalHIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3384");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumHIns622) + Num($sumHIns627) + Num($sumHIns641) + Num($sumHIns642) + Num($totalHIns));
    $beginRow++;

//BHTN
    $sumJIns622 = $arrAcc[622]['total_jins'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "BHTN");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "622");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumJIns622);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumJIns627 = $arrAcc[627]['total_jins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6271");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumJIns627);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumJIns641 = $arrAcc[641]['total_jins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6411");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumJIns641);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumJIns642 = $arrAcc[642]['total_jins'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64217");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumJIns642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalJIns);
    $objWorkSheet->setCellValue($creditCol.$beginRow, '');
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3382");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumJIns622) + Num($sumJIns627) + Num($sumJIns641) + Num($sumJIns642) + Num($totalJIns));
    $beginRow++;

//KPCD
    $sumKPCD622 = $arrAcc[622]['total_kpcd'];
    $objWorkSheet->setCellValue($textCol.$beginRow, "KPCD");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "622");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumKPCD622);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumKPCD627 = $arrAcc[627]['total_kpcd'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6271");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumKPCD627);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumKPCD641 = $arrAcc[641]['total_kpcd'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "6411");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumKPCD641);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $sumKPCD642 = $arrAcc[642]['total_kpcd'];
    $objWorkSheet->setCellValue($accountCol.$beginRow, "64216");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $sumKPCD642);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3382");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, Num($sumKPCD622) + Num($sumKPCD627) + Num($sumKPCD641) + Num($sumKPCD642));
    $beginRow++;

//Union
    $objWorkSheet->setCellValue($textCol.$beginRow, "Đoàn phí trừ vào lương");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalUnion);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3382");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $totalUnion);
    $beginRow++;

//PIT
    $objWorkSheet->setCellValue($textCol.$beginRow, "PIT người VN");
    $objWorkSheet->setCellValue($accountCol.$beginRow, "3341");
    $objWorkSheet->setCellValue($debitCol.$beginRow, $totalTax);
    $objWorkSheet->setCellValue($creditCol.$beginRow, "");
    $beginRow++;

    $objWorkSheet->setCellValue($accountCol.$beginRow, "3335");
    $objWorkSheet->setCellValue($debitCol.$beginRow, '');
    $objWorkSheet->setCellValue($creditCol.$beginRow, $totalTax);

}


$objWorkSheet->getStyle($accountCol.$startBorder.":".$creditCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
$objWorkSheet->getStyle($debitCol.$startBorder.":".$creditCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');
$objWorkSheet->setTitle('Summary');


//SHEET 1
$sheet = 1;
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

$sqlAllowance = "SELECT * FROM tblallowancetypes ORDER BY allowancename";
$resultAllowance = DB_query($sqlAllowance, $db);
$arrAllowance = array();
$arrAllowanceID = array();
$arrColumnAllow = array();

while($rowAllowance = DB_fetch_array($resultAllowance)){
    $arrAllowance[$rowAllowance['allowancetypeid']] = $rowAllowance['allowancename'];
    $arrAllowanceID[] = $rowAllowance['allowancetypeid'];
}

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
$column[$stt++] = 'AA';
$column[$stt++] = 'AB';
$column[$stt++] = 'AC';
$column[$stt++] = 'AD';
$column[$stt++] = 'AE';
$column[$stt++] = 'AF';
$column[$stt++] = 'AG';
$column[$stt++] = 'AH';
$column[$stt++] = 'AI';
$column[$stt++] = 'AJ';
$column[$stt++] = 'AK';
$column[$stt++] = 'AL';
$column[$stt++] = 'AM';
$column[$stt++] = 'AN';
$column[$stt++] = 'AO';
$column[$stt++] = 'AP';
$column[$stt++] = 'AQ';
$column[$stt++] = 'AR';
$column[$stt++] = 'AS';
$column[$stt++] = 'AT';
$column[$stt++] = 'AU';
$column[$stt++] = 'AV';
$column[$stt++] = 'AW';
$column[$stt++] = 'AX';

$stt = 1;

$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$accCodeCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$genderCol = $column[$stt++];
$bankCol = $column[$stt++];
$taxCodeCol = $column[$stt++];
$insNumberCol = $column[$stt++];
$basicIncomeCol = $column[$stt++];
$workdaysCol = $column[$stt++];
$salPerDayCol = $column[$stt++];
$salPerHourCol = $column[$stt++];
$salPerMinCol = $column[$stt++];

foreach ($arrAllowanceID as $allowanceID){
    $arrColumnAllow[$allowanceID] = $column[$stt++];
}

$otherAllowanceCol = $column[$stt++];
$mealCol = $column[$stt++];
$totalAllowanceCol = $column[$stt++];
$ot150Col = $column[$stt++];
$ot150AmountCol = $column[$stt++];
$ot200Col = $column[$stt++];
$ot200AmountCol = $column[$stt++];
$ot300Col = $column[$stt++];
$ot300AmountCol = $column[$stt++];
$totalOTAmountCol = $column[$stt++];
$salToCalInsCol = $column[$stt++];
$socialIns5Col = $column[$stt++];
$healthIns1Col = $column[$stt++];
$joblessIns1Col = $column[$stt++];
$socialIns15Col = $column[$stt++];
$healthIns2Col = $column[$stt++];
$joblessIns1NCol = $column[$stt++];
$unpaidHourCol = $column[$stt++];
$unpaidSalCol = $column[$stt++];
$unpaidHour30Col = $column[$stt++];
$unpaidSal30Col = $column[$stt++];
$unpaidHour50Col = $column[$stt++];
$unpaidSal50Col = $column[$stt++];
$totalUnpaidSalaryCol = $column[$stt++];
$pitDeductionCol = $column[$stt++];
$pitDependantCol = $column[$stt++];
$totalSalarySIns = $column[$stt++];
$totalSalaryJIns = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(5);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(10);
$objWorkSheet->getColumnDimension($accCodeCol)->setWidth(10);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($genderCol)->setWidth(8);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(17);
$objWorkSheet->getColumnDimension($taxCodeCol)->setWidth(13);
$objWorkSheet->getColumnDimension($insNumberCol)->setWidth(13);
$objWorkSheet->getColumnDimension($basicIncomeCol)->setWidth(14);
$objWorkSheet->getColumnDimension($workdaysCol)->setWidth(10);
$objWorkSheet->getColumnDimension($salPerDayCol)->setWidth(12);
$objWorkSheet->getColumnDimension($salPerHourCol)->setWidth(10);
$objWorkSheet->getColumnDimension($salPerMinCol)->setWidth(12);

foreach ($arrColumnAllow as $col){
    $objWorkSheet->getColumnDimension($col)->setWidth(15);
}

$objWorkSheet->getColumnDimension($otherAllowanceCol)->setWidth(15);
$objWorkSheet->getColumnDimension($mealCol)->setWidth(15);
$objWorkSheet->getColumnDimension($totalAllowanceCol)->setWidth(15);
$objWorkSheet->getColumnDimension($ot150Col)->setWidth(14);
$objWorkSheet->getColumnDimension($ot150AmountCol)->setWidth(12);
$objWorkSheet->getColumnDimension($ot200Col)->setWidth(14);
$objWorkSheet->getColumnDimension($ot200AmountCol)->setWidth(12);
$objWorkSheet->getColumnDimension($ot300Col)->setWidth(14);
$objWorkSheet->getColumnDimension($ot300AmountCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalOTAmountCol)->setWidth(12);
$objWorkSheet->getColumnDimension($salToCalInsCol)->setWidth(12);
$objWorkSheet->getColumnDimension($socialIns5Col)->setWidth(12);
$objWorkSheet->getColumnDimension($healthIns1Col)->setWidth(12);
$objWorkSheet->getColumnDimension($joblessIns1Col)->setWidth(12);
$objWorkSheet->getColumnDimension($socialIns15Col)->setWidth(12);
$objWorkSheet->getColumnDimension($healthIns2Col)->setWidth(12);
$objWorkSheet->getColumnDimension($joblessIns1NCol)->setWidth(12);
$objWorkSheet->getColumnDimension($unpaidHourCol)->setWidth(11);
$objWorkSheet->getColumnDimension($unpaidSalCol)->setWidth(12);
$objWorkSheet->getColumnDimension($unpaidHour30Col)->setWidth(11);
$objWorkSheet->getColumnDimension($unpaidSal30Col)->setWidth(12);
$objWorkSheet->getColumnDimension($unpaidHour50Col)->setWidth(11);
$objWorkSheet->getColumnDimension($unpaidSal50Col)->setWidth(12);
$objWorkSheet->getColumnDimension($totalUnpaidSalaryCol)->setWidth(12);
$objWorkSheet->getColumnDimension($pitDeductionCol)->setWidth(12);
$objWorkSheet->getColumnDimension($pitDependantCol)->setWidth(12);
$objWorkSheet->getColumnDimension($totalSalarySIns)->setWidth(12);
$objWorkSheet->getColumnDimension($totalSalaryJIns)->setWidth(12);

$beginRow = 3;
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->mergeCells($noCol.$beginRow.":".$noCol.($beginRow+1));
$objWorkSheet->setCellValue($noCol.$beginRow, 'STT');
$objWorkSheet->mergeCells($empIDCol.$beginRow.":".$empIDCol.($beginRow+1));
$objWorkSheet->setCellValue($empIDCol.$beginRow, 'Mã NV');
$objWorkSheet->mergeCells($accCodeCol.$beginRow.":".$accCodeCol.($beginRow+1));
$objWorkSheet->setCellValue($accCodeCol.$beginRow, 'Nhóm KT');
$objWorkSheet->mergeCells($fullNameCol.$beginRow.":".$fullNameCol.($beginRow+1));
$objWorkSheet->setCellValue($fullNameCol.$beginRow, 'Họ và tên');
$objWorkSheet->mergeCells($genderCol.$beginRow.":".$genderCol.($beginRow+1));
$objWorkSheet->setCellValue($genderCol.$beginRow, 'Giới tính');
$objWorkSheet->mergeCells($bankCol.$beginRow.":".$bankCol.($beginRow+1));
$objWorkSheet->setCellValue($bankCol.$beginRow, "Tài khoản NH");
$objWorkSheet->mergeCells($taxCodeCol.$beginRow.":".$taxCodeCol.($beginRow+1));
$objWorkSheet->setCellValue($taxCodeCol.$beginRow, "MST Cá nhân");
$objWorkSheet->mergeCells($insNumberCol.$beginRow.":".$insNumberCol.($beginRow+1));
$objWorkSheet->setCellValue($insNumberCol.$beginRow, "Số sổ BH");
$objWorkSheet->mergeCells($basicIncomeCol.$beginRow.":".$basicIncomeCol.($beginRow+1));
$objWorkSheet->setCellValue($basicIncomeCol.$beginRow, "Lương cơ bản");
$objWorkSheet->mergeCells($workdaysCol.$beginRow.":".$workdaysCol.($beginRow+1));
$objWorkSheet->setCellValue($workdaysCol.$beginRow, "Hệ số ngày công");
$objWorkSheet->mergeCells($salPerDayCol.$beginRow.":".$salPerDayCol.($beginRow+1));
$objWorkSheet->setCellValue($salPerDayCol.$beginRow, "Tiền/ngày");
$objWorkSheet->mergeCells($salPerHourCol.$beginRow.":".$salPerHourCol.($beginRow+1));
$objWorkSheet->setCellValue($salPerHourCol.$beginRow, "Tiền/giờ");
$objWorkSheet->mergeCells($salPerMinCol.$beginRow.":".$salPerMinCol.($beginRow+1));
$objWorkSheet->setCellValue($salPerMinCol.$beginRow, "Tiền/phút");

$objWorkSheet->mergeCells(reset($arrColumnAllow).$beginRow.":".$totalAllowanceCol.$beginRow);
$objWorkSheet->setCellValue(reset($arrColumnAllow).$beginRow, "Các khoản phụ cấp");

foreach ($arrAllowanceID as $allowanceID){
    $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].($beginRow+1), 'Pc '.$arrAllowance[$allowanceID]);
}

$objWorkSheet->setCellValue($otherAllowanceCol.($beginRow+1), "Pc khác");
$objWorkSheet->setCellValue($mealCol.($beginRow+1), "Pc cơm OT");
$objWorkSheet->setCellValue($totalAllowanceCol.($beginRow+1), 'Tổng PC');

$objWorkSheet->mergeCells($ot150Col.$beginRow.":".$totalOTAmountCol.$beginRow);
$objWorkSheet->setCellValue($ot150Col.$beginRow, "Chi tiết tăng ca");

$objWorkSheet->setCellValue($ot150Col.($beginRow+1), 'OT phút/thường');
$objWorkSheet->setCellValue($ot150AmountCol.($beginRow+1), 'Tiền');
$objWorkSheet->setCellValue($ot200Col.($beginRow+1), 'OT phút/CN');
$objWorkSheet->setCellValue($ot200AmountCol.($beginRow+1), 'Tiền');
$objWorkSheet->setCellValue($ot300Col.($beginRow+1), 'OT phút/Lễ');
$objWorkSheet->setCellValue($ot300AmountCol.($beginRow+1), 'Tiền');
$objWorkSheet->setCellValue($totalOTAmountCol.($beginRow+1), 'Tổng OT');

$objWorkSheet->mergeCells($salToCalInsCol.$beginRow.":".$salToCalInsCol.($beginRow+1));
$objWorkSheet->setCellValue($salToCalInsCol.$beginRow, 'Tổng tiền lương đóng BHXH');

$objWorkSheet->mergeCells($socialIns5Col.$beginRow.":".$joblessIns1NCol.$beginRow);
$objWorkSheet->setCellValue($socialIns5Col.$beginRow, "Chi tiết bảo hiểm");

$objWorkSheet->setCellValue($socialIns5Col.($beginRow+1), "BHXH (8%)");
$objWorkSheet->setCellValue($healthIns1Col.($beginRow+1), "BHYT (1.5%)");
$objWorkSheet->setCellValue($joblessIns1Col.($beginRow+1), "BHTN (1%)");
$objWorkSheet->setCellValue($socialIns15Col.($beginRow+1), "BHXH (17.5%)");
$objWorkSheet->setCellValue($healthIns2Col.($beginRow+1), 'BHYT (3%)');
$objWorkSheet->setCellValue($joblessIns1NCol.($beginRow+1), 'BHTN (1%)');

$objWorkSheet->mergeCells($unpaidHourCol.$beginRow.":".$totalUnpaidSalaryCol.$beginRow);
$objWorkSheet->setCellValue($unpaidHourCol.$beginRow, "Chi tiết các khoản giảm trừ");

$objWorkSheet->setCellValue($unpaidHourCol.($beginRow+1), "Số giờ trừ lương");
$objWorkSheet->setCellValue($unpaidSalCol.($beginRow+1), "Số tiền khấu trừ");
$objWorkSheet->setCellValue($unpaidHour30Col.($beginRow+1), "Số giờ trừ 15% lương");
$objWorkSheet->setCellValue($unpaidSal30Col.($beginRow+1), "Số tiền khấu trừ 15%");
$objWorkSheet->setCellValue($unpaidHour50Col.($beginRow+1), "Số giờ trừ 50% lương");
$objWorkSheet->setCellValue($unpaidSal50Col.($beginRow+1), "Số tiền khấu trừ 50%");
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.($beginRow+1), 'Tổng khấu trừ');

$objWorkSheet->mergeCells($pitDeductionCol.$beginRow.":".$pitDependantCol.$beginRow);
$objWorkSheet->setCellValue($pitDeductionCol.$beginRow, "Chi tiết giảm trừ PIT");

$objWorkSheet->setCellValue($pitDeductionCol.($beginRow+1), 'Bản thân');
$objWorkSheet->setCellValue($pitDependantCol.($beginRow+1), 'Gia cảnh');

$objWorkSheet->mergeCells($totalSalarySIns.$beginRow.":".$totalSalarySIns.($beginRow+1));
$objWorkSheet->setCellValue($totalSalarySIns.$beginRow, 'Tổng tiền lương đóng BHXH');
$objWorkSheet->mergeCells($totalSalaryJIns.$beginRow.":".$totalSalaryJIns.($beginRow+1));
$objWorkSheet->setCellValue($totalSalaryJIns.$beginRow, 'Tổng tiền lương đóng BHTN');
$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$totalSalaryJIns.($beginRow+1));

//print data
$beginRow += 2;
$num = 1;
$cond = '';

if ($exportBy == 'EmployeeID'){
    $employeeID = isset($_REQUEST['employeeID'])?$_REQUEST['employeeID']:'';
    $cond .= " AND dusbmh.userid='$employeeID'";
}elseif($exportBy == 'Department'){
    $department = isset($_REQUEST['department'])?$_REQUEST['department']:'';
    $cond .= " AND dusbmh.department_id='$department'";
}elseif($exportBy == 'Office'){
    $officeId = isset($_REQUEST['office'])?$_REQUEST['office']:'';
    if(Num($officeId) == 1){
        $cond .= " AND dusbmh.office_id='6'";
    }else{
        $cond .= " AND dusbmh.office_id<>'6'";
    }
}

$sql = " SELECT dusbmh.*, us.acc_code, us.taxcode, us.insurancenumber, us.sex, us.bankaccountnumber ".
    " FROM tbldetailusersalarybymonthhistories dusbmh".
    " LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
    " WHERE ofyear='".$year."' AND ofmonth='".$month."' AND dusbmh.netpayment > 0 $cond ".
    " ORDER BY us.acc_code ASC, dusbmh.userid ASC";

$result = DB_query($sql,$db);
$rowcount = DB_num_rows($result);

while($record = DB_fetch_array($result)){

    $userId = $record['userid'];

    $objWorkSheet->setCellValue($noCol.$beginRow, $num);
    $objWorkSheet->setCellValue($empIDCol.$beginRow, $record['userid']);
    $objWorkSheet->setCellValue($accCodeCol.$beginRow, $record['acc_code']);
    $objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['username']);
    $objWorkSheet->setCellValue($genderCol.$beginRow, Num($record['sex']) == 0 ? 'Nữ' : 'Nam');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit($bankCol.$beginRow, $record['bankaccountnumber'],PHPExcel_Cell_DataType::TYPE_STRING);
    $objWorkSheet->setCellValue($taxCodeCol.$beginRow, $record['taxcode']);
    $objWorkSheet->setCellValue($insNumberCol.$beginRow, $record['insurancenumber']);
    $objWorkSheet->setCellValue($basicIncomeCol.$beginRow, $record['salary']);
    $objWorkSheet->setCellValue($workdaysCol.$beginRow, $record['base_workday']);
    $objWorkSheet->setCellValue($salPerDayCol.$beginRow, $record['salary_per_day']);
    $objWorkSheet->setCellValue($salPerHourCol.$beginRow, $record['salary_per_hour']);
    $objWorkSheet->setCellValue($salPerMinCol.$beginRow, $record['salary_per_min']);

    foreach ($arrAllowanceID as $allowanceID){

        $sqlAll = "SELECT * FROM tbl_allowance_per_month ".
            "WHERE ofyear='$year' AND ofmonth='$month' AND userid='$userId' AND allowance_id='$allowanceID'";
        $resultAll = DB_query($sqlAll, $db);
        $rowAll = DB_fetch_array($resultAll);

        $allowanceAmount = isset($rowAll['allowance_amount']) ? $rowAll['allowance_amount'] : 0;
        $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].$beginRow, $allowanceAmount);

    }

    $objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, $record['other_allowance']);
    $objWorkSheet->setCellValue($mealCol.$beginRow, $record['meal_ot_allowance']);
    $objWorkSheet->setCellValue($totalAllowanceCol.$beginRow, Num($record['other_allowance']) + Num($record['allowancetax']) + Num($record['allowanceuntax']) + Num($record['meal_ot_allowance']));

    $objWorkSheet->setCellValue($ot150Col.$beginRow, $record['ot150hour']);
    $objWorkSheet->setCellValue($ot150AmountCol.$beginRow, $record['ot150amount']);
    $objWorkSheet->setCellValue($ot200Col.$beginRow, $record['ot200hour']);
    $objWorkSheet->setCellValue($ot200AmountCol.$beginRow, $record['ot200amount']);
    $objWorkSheet->setCellValue($ot300Col.$beginRow, $record['ot300hour']);
    $objWorkSheet->setCellValue($ot300AmountCol.$beginRow, $record['ot300amount']);
    $objWorkSheet->setCellValue($totalOTAmountCol.$beginRow, $record['total_ot_amount']);

    if(Num($record['socialinscompany']) > 0){
        $objWorkSheet->setCellValue($salToCalInsCol.$beginRow, $record['salary_calc_ins']);
    }else{
        $objWorkSheet->setCellValue($salToCalInsCol.$beginRow, 0);
    }

    $objWorkSheet->setCellValue($socialIns5Col.$beginRow, $record['socialinspersonal']);
    $objWorkSheet->setCellValue($healthIns1Col.$beginRow, $record['healthinspersonal']);
    $objWorkSheet->setCellValue($joblessIns1Col.$beginRow, $record['joblessinspersonal']);
    $objWorkSheet->setCellValue($socialIns15Col.$beginRow, $record['socialinscompany']);
    $objWorkSheet->setCellValue($healthIns2Col.$beginRow, $record['healthinscompany']);
    $objWorkSheet->setCellValue($joblessIns1NCol.$beginRow, $record['joblessinscompany']);

    $objWorkSheet->setCellValue($unpaidHourCol.$beginRow, $record['unpaid_salary_hour']);
    $objWorkSheet->setCellValue($unpaidSalCol.$beginRow, $record['unpaid_salary_amount']);
    $objWorkSheet->setCellValue($unpaidHour30Col.$beginRow, $record['unpaid_salary_hour30']);
    $objWorkSheet->setCellValue($unpaidSal30Col.$beginRow, $record['unpaid_salary_amount30']);
    $objWorkSheet->setCellValue($unpaidHour50Col.$beginRow, $record['unpaid_salary_hour50']);
    $objWorkSheet->setCellValue($unpaidSal50Col.$beginRow, $record['unpaid_salary_amount50']);
    $objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, Num($record['unpaid_salary_amount']) + Num($record['unpaid_salary_amount30']) + Num($record['unpaid_salary_amount50']));

    $objWorkSheet->setCellValue($pitDeductionCol.$beginRow, $PITDeduction);
    $objWorkSheet->setCellValue($pitDependantCol.$beginRow, Num($record['numberofdependent']) * Num($PITDeductDependent));

    $objWorkSheet->setCellValue($totalSalarySIns.$beginRow, $record['salary_calc_ins'] > $insuranceMax ? $insuranceMax : $record['salary_calc_ins']);
    $objWorkSheet->setCellValue($totalSalaryJIns.$beginRow, $record['salary_calc_ins'] > $maxInsuranceJ ? $maxInsuranceJ : $record['salary_calc_ins']);

    $num ++;
    $beginRow ++;
}

$objWorkSheet->getStyle($noCol.$beginRow.":".$totalSalaryJIns.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow.":".$totalSalaryJIns.$beginRow)->getFont()->setBold(true);
$objWorkSheet->mergeCells($noCol.$beginRow.":".$fullNameCol.$beginRow);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

$objWorkSheet->setCellValue($basicIncomeCol.$beginRow, "=SUM($basicIncomeCol"."5:$basicIncomeCol".($beginRow-1).")");
$objWorkSheet->setCellValue($workdaysCol.$beginRow, "=SUM($workdaysCol"."5:$workdaysCol".($beginRow-1).")");
$objWorkSheet->setCellValue($salPerDayCol.$beginRow, "=SUM($salPerDayCol"."5:$salPerDayCol".($beginRow-1).")");
$objWorkSheet->setCellValue($salPerHourCol.$beginRow, "=SUM($salPerHourCol"."5:$salPerHourCol".($beginRow-1).")");
$objWorkSheet->setCellValue($salPerMinCol.$beginRow, "=SUM($salPerMinCol"."5:$salPerMinCol".($beginRow-1).")");

foreach ($arrAllowanceID as $allowanceID){
    $objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].$beginRow, "=SUM($arrColumnAllow[$allowanceID]"."5:$arrColumnAllow[$allowanceID]".($beginRow-1).")");
}

$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, "=SUM($otherAllowanceCol"."5:$otherAllowanceCol".($beginRow-1).")");
$objWorkSheet->setCellValue($mealCol.$beginRow, "=SUM($mealCol"."5:$mealCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalAllowanceCol.$beginRow, "=SUM($totalAllowanceCol"."5:$totalAllowanceCol".($beginRow-1).")");

$objWorkSheet->setCellValue($ot150Col.$beginRow, "=SUM($ot150Col"."5:$ot150Col".($beginRow-1).")");
$objWorkSheet->setCellValue($ot150AmountCol.$beginRow, "=SUM($ot150AmountCol"."5:$ot150AmountCol".($beginRow-1).")");
$objWorkSheet->setCellValue($ot200Col.$beginRow, "=SUM($ot200Col"."5:$ot200Col".($beginRow-1).")");
$objWorkSheet->setCellValue($ot200AmountCol.$beginRow, "=SUM($ot200AmountCol"."5:$ot200AmountCol".($beginRow-1).")");
$objWorkSheet->setCellValue($ot300Col.$beginRow, "=SUM($ot300Col"."5:$ot300Col".($beginRow-1).")");
$objWorkSheet->setCellValue($ot300AmountCol.$beginRow, "=SUM($ot300AmountCol"."5:$ot300AmountCol".($beginRow-1).")");
$objWorkSheet->setCellValue($totalOTAmountCol.$beginRow, "=SUM($totalOTAmountCol"."5:$totalOTAmountCol".($beginRow-1).")");

$objWorkSheet->setCellValue($salToCalInsCol.$beginRow, "=SUM($salToCalInsCol"."5:$salToCalInsCol".($beginRow-1).")");
$objWorkSheet->setCellValue($socialIns5Col.$beginRow, "=SUM($socialIns5Col"."5:$socialIns5Col".($beginRow-1).")");
$objWorkSheet->setCellValue($healthIns1Col.$beginRow, "=SUM($healthIns1Col"."5:$healthIns1Col".($beginRow-1).")");
$objWorkSheet->setCellValue($joblessIns1Col.$beginRow, "=SUM($joblessIns1Col"."5:$joblessIns1Col".($beginRow-1).")");
$objWorkSheet->setCellValue($socialIns15Col.$beginRow, "=SUM($socialIns15Col"."5:$socialIns15Col".($beginRow-1).")");
$objWorkSheet->setCellValue($healthIns2Col.$beginRow, "=SUM($healthIns2Col"."5:$healthIns2Col".($beginRow-1).")");
$objWorkSheet->setCellValue($joblessIns1NCol.$beginRow, "=SUM($joblessIns1NCol"."5:$joblessIns1NCol".($beginRow-1).")");

$objWorkSheet->setCellValue($unpaidHourCol.$beginRow, "=SUM($unpaidHourCol"."5:$unpaidHourCol".($beginRow-1).")");
$objWorkSheet->setCellValue($unpaidSalCol.$beginRow, "=SUM($unpaidSalCol"."5:$unpaidSalCol".($beginRow-1).")");
$objWorkSheet->setCellValue($unpaidHour30Col.$beginRow, "=SUM($unpaidHour30Col"."5:$unpaidHour30Col".($beginRow-1).")");
$objWorkSheet->setCellValue($unpaidSal30Col.$beginRow, "=SUM($unpaidSal30Col"."5:$unpaidSal30Col".($beginRow-1).")");
$objWorkSheet->setCellValue($unpaidHour50Col.$beginRow, "=SUM($unpaidHour50Col"."5:$unpaidHour50Col".($beginRow-1).")");
$objWorkSheet->setCellValue($unpaidSal50Col.$beginRow, "=SUM($unpaidSal50Col"."5:$unpaidSal50Col".($beginRow-1).")");
$objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, "=SUM($totalUnpaidSalaryCol"."5:$totalUnpaidSalaryCol".($beginRow-1).")");

$objWorkSheet->setCellValue($pitDeductionCol.$beginRow, "=SUM($pitDeductionCol"."5:$pitDeductionCol".($beginRow-1).")");
$objWorkSheet->setCellValue($pitDependantCol.$beginRow, "=SUM($pitDependantCol"."5:$pitDependantCol".($beginRow-1).")");

$objWorkSheet->setCellValue($totalSalarySIns.$beginRow, "=SUM($totalSalarySIns"."5:$totalSalarySIns".($beginRow-1).")");
$objWorkSheet->setCellValue($totalSalaryJIns.$beginRow, "=SUM($totalSalaryJIns"."5:$totalSalaryJIns".($beginRow-1).")");


$objWorkSheet->getStyle($noCol."5:".$accCodeCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($genderCol."5:".$insNumberCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($basicIncomeCol."5:".$totalSalaryJIns.$beginRow)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');
$objWorkSheet->getStyle($noCol."5:".$totalSalaryJIns.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$beginRow += 3;

$objWorkSheet->setTitle('Detail');
$objPHPExcel->setActiveSheetIndex(0);
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Payroll_".$month.$year.".xls");
?>