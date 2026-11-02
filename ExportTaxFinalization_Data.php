<?php
include_once('includes/session.inc');

$year = isset($_REQUEST['year'])?$_REQUEST['year']:'';
$exportBy = isset($_REQUEST['exportBy'])?$_REQUEST['exportBy']:'';

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
require_once 'PHPExcel.php';
require_once 'PHPExcel/Writer/Excel2007.php';
require_once 'PHPExcel/RichText.php';
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$sqlParam = "SELECT DISTINCT confname FROM tblparameters WHERE applieddate<='$year-12-31'";
$resultParam = DB_query($sqlParam,$db);
$param = array();

while($rowParam = DB_fetch_array($resultParam)){

	$sqlPA = "SELECT * FROM tblparameters WHERE confname='".$rowParam['confname']."' AND applieddate<='$year-12-31' ORDER BY applieddate DESC LIMIT 0,1";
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

$stt = 1;

$noCol = $column[$stt++];
$monthCol = $column[$stt++];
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
$objWorkSheet->getColumnDimension($monthCol)->setWidth(8);
$objWorkSheet->getColumnDimension($accCodeCol)->setWidth(11);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(10);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(25);
$objWorkSheet->getColumnDimension($genderCol)->setWidth(8);
$objWorkSheet->getColumnDimension($bankCol)->setWidth(15);
$objWorkSheet->getColumnDimension($basicIncomeCol)->setWidth(14);
$objWorkSheet->getColumnDimension($totalOTAmountCol)->setWidth(10);

foreach ($arrColumnAllow as $col){
	$objWorkSheet->getColumnDimension($col)->setWidth(15);
}

$objWorkSheet->getColumnDimension($otherAllowanceCol)->setWidth(15);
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
$objWorkSheet->setCellValue($noCol.$beginRow, 'Công Ty TNHH Shimada Shoji( Việt nam)');

$beginRow = 4;
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(24);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->setCellValue($noCol.$beginRow, 'BẢNG QUYẾT TOÁN THUẾ '.$year);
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
$objWorkSheet->mergeCells($monthCol.$beginRow.":".$monthCol.($beginRow+2));
$objWorkSheet->setCellValue($monthCol.$beginRow, "Tháng");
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

for($month = 1; $month <= 12; $month++){

	$beginSum = $beginRow;

	$sql = " SELECT dusbmh.*, us.acc_code, us.taxcode, us.insurancenumber, us.sex, us.bankaccountnumber ".
		" FROM tbldetailusersalarybymonthhistories dusbmh".
		" LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
		" WHERE ofyear='".$year."' AND ofmonth='".$month."' AND dusbmh.netpayment > 0 $cond ".
		" ORDER BY us.acc_code ASC, dusbmh.userid ASC";

	$result = DB_query($sql,$db);

	if(DB_num_rows($result) == 0){
		continue;
	}

	$arrAcc = array();

	while($record = DB_fetch_array($result)){

		$userId = $record['userid'];

		$objWorkSheet->setCellValue($noCol.$beginRow, $num);
		$objWorkSheet->setCellValue($monthCol.$beginRow, $month);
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
		$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, $record['totalincome']);
		$objWorkSheet->setCellValue($socialIns5Col.$beginRow, $record['socialinspersonal']);
		$objWorkSheet->setCellValue($healthIns1Col.$beginRow, $record['healthinspersonal']);
		$objWorkSheet->setCellValue($joblessIns1Col.$beginRow, $record['joblessinspersonal']);
		$objWorkSheet->setCellValue($totalInsCol.$beginRow, Num($record['socialinspersonal']) + Num($record['healthinspersonal']) + Num($record['joblessinspersonal']));
		$objWorkSheet->setCellValue($unionFeeCol.$beginRow, $record['unionfee']);
		$objWorkSheet->setCellValue($pitDeductionCol.$beginRow, Num($record['is_pit10']) == 0 ? $PITDeduction : 0);
		$objWorkSheet->setCellValue($pitDependantCol.$beginRow, Num($record['is_pit10']) == 0 ? Num($record['numberofdependent']) * Num($PITDeductDependent) : 0);
		$objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, Num($record['unpaid_salary_amount']) + Num($record['unpaid_salary_amount30']));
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

	$objWorkSheet->setCellValue($basicIncomeCol.$beginRow, "=SUM($basicIncomeCol"."$beginSum:$basicIncomeCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($totalOTAmountCol.$beginRow, "=SUM($totalOTAmountCol"."$beginSum:$totalOTAmountCol".($beginRow-1).")");

	foreach ($arrAllowanceID as $allowanceID){
		$objWorkSheet->setCellValue($arrColumnAllow[$allowanceID].$beginRow, "=SUM($arrColumnAllow[$allowanceID]"."$beginSum:$arrColumnAllow[$allowanceID]".($beginRow-1).")");
	}

	$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, "=SUM($otherAllowanceCol"."$beginSum:$otherAllowanceCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($totalIncomeCol.$beginRow, "=SUM($totalIncomeCol"."$beginSum:$totalIncomeCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($socialIns5Col.$beginRow, "=SUM($socialIns5Col"."$beginSum:$socialIns5Col".($beginRow-1).")");
	$objWorkSheet->setCellValue($healthIns1Col.$beginRow, "=SUM($healthIns1Col"."$beginSum:$healthIns1Col".($beginRow-1).")");
	$objWorkSheet->setCellValue($joblessIns1Col.$beginRow, "=SUM($joblessIns1Col"."$beginSum:$joblessIns1Col".($beginRow-1).")");
	$objWorkSheet->setCellValue($totalInsCol.$beginRow, "=SUM($totalInsCol"."$beginSum:$totalInsCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($unionFeeCol.$beginRow, "=SUM($unionFeeCol"."$beginSum:$unionFeeCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($pitDeductionCol.$beginRow, "=SUM($pitDeductionCol"."$beginSum:$pitDeductionCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($pitDependantCol.$beginRow, "=SUM($pitDependantCol"."$beginSum:$pitDependantCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($totalUnpaidSalaryCol.$beginRow, "=SUM($totalUnpaidSalaryCol"."$beginSum:$totalUnpaidSalaryCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($taxableIncomeCol.$beginRow, "=SUM($taxableIncomeCol"."$beginSum:$taxableIncomeCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($taxCol.$beginRow, "=SUM($taxCol"."$beginSum:$taxCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($tax10Col.$beginRow, "=SUM($tax10Col"."$beginSum:$tax10Col".($beginRow-1).")");
	$objWorkSheet->setCellValue($advanceCol.$beginRow, "=SUM($advanceCol"."$beginSum:$advanceCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($paymentAfterPITCol.$beginRow, "=SUM($paymentAfterPITCol"."$beginSum:$paymentAfterPITCol".($beginRow-1).")");
	$objWorkSheet->setCellValue($netPaymentCol.$beginRow, "=SUM($netPaymentCol"."$beginSum:$netPaymentCol".($beginRow-1).")");

	$objWorkSheet->getStyle($noCol."$beginSum:".$accCodeCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objWorkSheet->getStyle($genderCol."$beginSum:".$bankCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
	$objWorkSheet->getStyle($basicIncomeCol."$beginSum:".$netPaymentCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');
	$objWorkSheet->getStyle($noCol."$beginSum:".$netPaymentCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

	$beginRow ++;
	$num = 1;
}

$objWorkSheet->setTitle('Quyet_toan_thue_'.$year);
$objPHPExcel->setActiveSheetIndex(0);
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Quyet_toan_thue_".$year.".xls");
?>