<?php
include_once('includes/session.inc');

$year = isset($_REQUEST['year'])?$_REQUEST['year']:'';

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

$sheet = 0;
$objWorkSheet = $objPHPExcel->createSheet($sheet);

$objWorkSheet->getPageSetup()->setScale(100);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objWorkSheet->getPageMargins()->setTop(0.2);
$objWorkSheet->getPageMargins()->setLeft(0.0);
$objWorkSheet->getPageMargins()->setRight(0.0);
$objWorkSheet->getPageMargins()->setBottom(0.2);
$objWorkSheet->getDefaultStyle()->getFont()->setName('Times New Roman');
$objWorkSheet->getDefaultStyle()->getFont()->setSize(10);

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

$stt = 1;
$noCol = $column[$stt++];
$empIDCol = $column[$stt++];
$fullNameCol = $column[$stt++];
$posCol = $column[$stt++];
$addressCol = $column[$stt++];
$siNumberCol = $column[$stt++];
$idNumberCol = $column[$stt++];
$insStartDateCol = $column[$stt++];
$hiNumberCol = $column[$stt++];
$birthDayCol = $column[$stt++];
$genderCol = $column[$stt++];
$hiPlaceCol = $column[$stt++];
$salaryCol = $column[$stt++];
$allowance1Col = $column[$stt++];
$allowance2Col = $column[$stt++];
$allowance3Col = $column[$stt++];
$otherAllowanceCol = $column[$stt++];
$applyDateCol = $column[$stt++];
$siSalaryCol = $column[$stt++];
$hiSalaryCol = $column[$stt++];
$uiSalaryCol = $column[$stt++];
$otherSalaryCol = $column[$stt++];
$totalInsEECol = $column[$stt++];
$totalInsERCol = $column[$stt++];
$noteCol = $column[$stt++];

$objWorkSheet->getColumnDimension($noCol)->setWidth(7);
$objWorkSheet->getColumnDimension($empIDCol)->setWidth(10);
$objWorkSheet->getColumnDimension($fullNameCol)->setWidth(22);
$objWorkSheet->getColumnDimension($posCol)->setWidth(25);
$objWorkSheet->getColumnDimension($addressCol)->setWidth(65);
$objWorkSheet->getColumnDimension($siNumberCol)->setWidth(18);
$objWorkSheet->getColumnDimension($idNumberCol)->setWidth(18);
$objWorkSheet->getColumnDimension($insStartDateCol)->setWidth(18);
$objWorkSheet->getColumnDimension($hiNumberCol)->setWidth(18);
$objWorkSheet->getColumnDimension($birthDayCol)->setWidth(18);
$objWorkSheet->getColumnDimension($genderCol)->setWidth(10);
$objWorkSheet->getColumnDimension($hiPlaceCol)->setWidth(18);
$objWorkSheet->getColumnDimension($salaryCol)->setWidth(18);
$objWorkSheet->getColumnDimension($allowance1Col)->setWidth(18);
$objWorkSheet->getColumnDimension($allowance2Col)->setWidth(18);
$objWorkSheet->getColumnDimension($allowance3Col)->setWidth(18);
$objWorkSheet->getColumnDimension($otherAllowanceCol)->setWidth(18);
$objWorkSheet->getColumnDimension($applyDateCol)->setWidth(12);
$objWorkSheet->getColumnDimension($siSalaryCol)->setWidth(18);
$objWorkSheet->getColumnDimension($hiSalaryCol)->setWidth(18);
$objWorkSheet->getColumnDimension($uiSalaryCol)->setWidth(18);
$objWorkSheet->getColumnDimension($otherSalaryCol)->setWidth(18);
$objWorkSheet->getColumnDimension($totalInsEECol)->setWidth(18);
$objWorkSheet->getColumnDimension($totalInsERCol)->setWidth(15);
$objWorkSheet->getColumnDimension($noteCol)->setWidth(20);

$beginRow = 1;
//header
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'TÊN ĐƠN VỊ: CÔNG TY TNHH SHIMADA SHOJI (VIỆT NAM)');
$beginRow++;

$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_LEFT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'MÃ ĐƠN VỊ: YN0566Z');
$beginRow += 3;

$objWorkSheet->mergeCells($noCol.$beginRow.":".$noteCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, 'DANH SÁCH THAM GIA BHXH, BHYT, BHTN, BHTNLĐ-BNN');
$beginRow++;

$objWorkSheet->mergeCells($noCol.$beginRow.":".$noteCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setSize(12);
$objWorkSheet->setCellValue($noCol.$beginRow, "Năm $year");
$beginRow += 2;
//end header

$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setVertical(PHPExcel_Style_Alignment :: VERTICAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($noCol.$beginRow)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID) -> getStartColor() -> setRGB('C0C0C0');
$objWorkSheet->duplicateStyleArray($border_all, $noCol.$beginRow);

$objWorkSheet->mergeCells($noCol.$beginRow.":".$noCol.($beginRow+1));
$objWorkSheet->setCellValue($noCol.$beginRow, "STT");

$objWorkSheet->mergeCells($empIDCol.$beginRow.":".$empIDCol.($beginRow+1));
$objWorkSheet->setCellValue($empIDCol.$beginRow, "Mã NV");

$objWorkSheet->mergeCells($fullNameCol.$beginRow.":".$fullNameCol.($beginRow+1));
$objWorkSheet->setCellValue($fullNameCol.$beginRow, "Họ và tên");

$objWorkSheet->mergeCells($posCol.$beginRow.":".$posCol.($beginRow+1));
$objWorkSheet->setCellValue($posCol.$beginRow, "Chức danh");

$objWorkSheet->mergeCells($addressCol.$beginRow.":".$addressCol.($beginRow+1));
$objWorkSheet->setCellValue($addressCol.$beginRow, "Địa chỉ");

$objWorkSheet->mergeCells($siNumberCol.$beginRow.":".$siNumberCol.($beginRow+1));
$objWorkSheet->setCellValue($siNumberCol.$beginRow, "Mã số BHXH");

$objWorkSheet->mergeCells($idNumberCol.$beginRow.":".$idNumberCol.($beginRow+1));
$objWorkSheet->setCellValue($idNumberCol.$beginRow, "Số CMND");

$objWorkSheet->mergeCells($insStartDateCol.$beginRow.":".$insStartDateCol.($beginRow+1));
$objWorkSheet->setCellValue($insStartDateCol.$beginRow, "Ngày bắt đầu đóng BHXH");

$objWorkSheet->mergeCells($hiNumberCol.$beginRow.":".$hiNumberCol.($beginRow+1));
$objWorkSheet->setCellValue($hiNumberCol.$beginRow, "Số thẻ BHYT");

$objWorkSheet->mergeCells($birthDayCol.$beginRow.":".$birthDayCol.($beginRow+1));
$objWorkSheet->setCellValue($birthDayCol.$beginRow, "Ngày sinh");

$objWorkSheet->mergeCells($genderCol.$beginRow.":".$genderCol.($beginRow+1));
$objWorkSheet->setCellValue($genderCol.$beginRow, "Giới tính");

$objWorkSheet->mergeCells($hiPlaceCol.$beginRow.":".$hiPlaceCol.($beginRow+1));
$objWorkSheet->setCellValue($hiPlaceCol.$beginRow, "Nơi đăng kí KCB");

$objWorkSheet->mergeCells($salaryCol.$beginRow.":".$otherAllowanceCol.$beginRow);
$objWorkSheet->setCellValue($salaryCol.$beginRow, "Căn cứ đóng BHXH, BHYT, BHTN, BHTNLĐ-BNN");

$objWorkSheet->setCellValue($salaryCol.($beginRow+1), "Tiền lương tiền công");

$objWorkSheet->mergeCells($allowance1Col.($beginRow+1).":".$allowance3Col.($beginRow+1));
$objWorkSheet->setCellValue($allowance1Col.($beginRow+1), "Phụ cấp");

$objWorkSheet->setCellValue($otherAllowanceCol.($beginRow+1), "Khác");

$objWorkSheet->mergeCells($applyDateCol.$beginRow.":".$applyDateCol.($beginRow+1));
$objWorkSheet->setCellValue($applyDateCol.$beginRow, "Ngày áp dụng mức đóng");

$objWorkSheet->mergeCells($siSalaryCol.$beginRow.":".$siSalaryCol.($beginRow+1));
$objWorkSheet->setCellValue($siSalaryCol.$beginRow, "Tiền lương đóng BHXH");

$objWorkSheet->mergeCells($hiSalaryCol.$beginRow.":".$hiSalaryCol.($beginRow+1));
$objWorkSheet->setCellValue($hiSalaryCol.$beginRow, "Tiền lương đóng BHYT");

$objWorkSheet->mergeCells($uiSalaryCol.$beginRow.":".$uiSalaryCol.($beginRow+1));
$objWorkSheet->setCellValue($uiSalaryCol.$beginRow, "Tiền lương đóng BHTN");

$objWorkSheet->mergeCells($otherSalaryCol.$beginRow.":".$otherSalaryCol.($beginRow+1));
$objWorkSheet->setCellValue($otherSalaryCol.$beginRow, "Tiền lương đóng BHTNLĐ, BNN");

$objWorkSheet->mergeCells($totalInsEECol.$beginRow.":".$totalInsEECol.($beginRow+1));
$objWorkSheet->setCellValue($totalInsEECol.$beginRow, "BH NLĐ đóng");

$objWorkSheet->mergeCells($totalInsERCol.$beginRow.":".$totalInsERCol.($beginRow+1));
$objWorkSheet->setCellValue($totalInsERCol.$beginRow, "BH Công ty đóng");

$objWorkSheet->mergeCells($noteCol.$beginRow.":".$noteCol.($beginRow+1));
$objWorkSheet->setCellValue($noteCol.$beginRow, "Ghi chú");
$objWorkSheet->duplicateStyle($objWorkSheet->getStyle($noCol.$beginRow), $noCol.$beginRow.":".$noteCol.($beginRow+1));

//print data
$beginRow += 2;
$startSum = $beginRow;
$objWorkSheet->freezePane($addressCol.$startSum);
$num = 1;

$arrParam = getParameter("$year-12-31");

$rateSIns = $arrParam['EE_SIns'];
$rateHIns = $arrParam['EE_HIns'];
$rateJIns = $arrParam['EE_JIns'];

$rateSInsComp = $arrParam['ER_SIns'];
$rateHInsComp = $arrParam['ER_HIns'];
$rateJInsComp = $arrParam['ER_JIns'];

$maxSI = $arrParam['Max of SI'];
$maxUI = $arrParam['Max of UI'];

//Get Allowance
$sqlAllowance = "SELECT * FROM tblallowancetypes ORDER BY allowancename";
$resultAllowance = DB_query($sqlAllowance, $db);
$arrAllowanceID = array();

while($rowAllowance = DB_fetch_array($resultAllowance)){
	$arrAllowanceID[] = $rowAllowance['allowancetypeid'];
}
//End get allowance

//Get Status
$sqlStatus = "SELECT * FROM tbluserstatus";
$resultStatus = DB_query($sqlStatus, $db);
$arrStatusName = array();
$arrStatusName[0] = 'Thay đổi lương';

while($rowStatus = DB_fetch_array($resultStatus)){
	$arrStatusName[$rowStatus['userstatusid']] = $rowStatus['userstatus'];
}
//End get status

$sql = " SELECT us.*, cp.companyposition FROM tblusers us ".
	" LEFT JOIN tblemployeepositions ep ON ep.userid=us.userid ".
	" LEFT JOIN tblcompanypositions cp ON cp.companypositionid=ep.companypositionid ".
	" WHERE (us.terminatedate='0000-00-00' OR terminatedate>'$year-01-01') ORDER BY realname";
$result = DB_query($sql,$db);

while($record = DB_fetch_array($result)){

	$userId = $record['userid'];

	//getStatus
	$sqlStt = "SELECT * FROM tbluserstatushistory WHERE YEAR(ondate)=$year AND userid='$userId'";
	$resultStt = DB_query($sqlStt, $db);

	$arrDate = array();
	$arrStatus = array();

	while($rowStt = DB_fetch_array($resultStt)){
		$arrDate[] = $rowStt['ondate'];
		$arrStatus[$rowStt['ondate']]['current'] = $rowStt['userstatusid'];
		$arrStatus[$rowStt['ondate']]['old'] = $rowStt['userstatusidold'];
	}

	$sqlSalChange = "SELECT * FROM tblsalaryhistory WHERE YEAR(applieddate)=$year AND userid='$userId'";
	$resultSalChange = DB_query($sqlSalChange, $db);

	while($rowSalChange = DB_fetch_array($resultSalChange)){
		$arrDate[] = $rowSalChange['applieddate'];
		$arrStatus[$rowSalChange['applieddate']]['current'] = 0;
	}

	usort($arrDate, "date_sort");

	if(count($arrDate) > 0){
		foreach($arrDate as $sttDate){

			$sqlSal = "SELECT * FROM tblsalaryhistory WHERE userid='$userId' AND applieddate<'$sttDate' ORDER BY applieddate DESC LIMIT 0,1";
			$resultSal = DB_query($sqlSal, $db);
			$rowSal = DB_fetch_array($resultSal);

			$isSIns = Num($rowSal['s_insurance_included']) == 1 ? true : false;
			$isHIns = Num($rowSal['h_insurance_included']) == 1 ? true : false;
			$isJIns = Num($rowSal['unemp_insurance_included']) == 1 ? true : false;
			$salary = $rowSal['salary'];
			$salIns = $salary > $maxSI ? $maxSI : $salary;
			$salJIns = $salary > $maxUI ? $maxUI : $salary;

			if(!$isSIns && !$isHIns && !$isJIns){
				continue;
			}

			$sqlDate = "SELECT * FROM tbluserinsurances WHERE userid='$userId' AND sidate<'$sttDate' ORDER BY sidate DESC LIMIT 0,1";
			$resultDate = DB_query($sqlDate, $db);
			$rowDate = DB_fetch_array($resultDate);

			$arrAllowanceTax = array();
			$arrAllowanceUnTax = array();
			$sumAll = 0;
			//Get Allowance Array
			foreach ($arrAllowanceID as $allowanceID){

				$sqlGetAllowance =  " SELECT ba.*, at.is_tax, at.is_ins FROM `tblbasicallowances` ba ".
					"LEFT JOIN tblallowancetypes at ON at.allowancetypeid=ba.allowancetypeid ".
					" WHERE ba.allowancetypeid='".$allowanceID."' AND userid='$userId' AND fromdate<='$sttDate' AND is_ins=1".
					" ORDER BY fromdate DESC LIMIT 0,1 ";

				$resultGetAllowance = DB_query($sqlGetAllowance, $db);
				$recordGetAllow = DB_fetch_array($resultGetAllowance);

				$allowToDate = $recordGetAllow['todate'];

				if(Num(differenceDateTime($allowToDate, $sttDate)) <= 0 || empty($allowToDate)){
					$sumAll = Num($sumAll) + Num($recordGetAllow['amount']);
				}

			}

			$salIns = Num($salIns) + Num($sumAll);
			$salJIns = Num($salJIns) + Num($sumAll);
			$sumAll = Num($sumAll) == 0 ? '' : $sumAll;

			$objWorkSheet->setCellValue($noCol.$beginRow, $num);
			$objWorkSheet->setCellValue($empIDCol.$beginRow, $userId);
			$objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['realname']);
			$objWorkSheet->setCellValue($posCol.$beginRow, $record['companyposition']);
			$objWorkSheet->setCellValue($addressCol.$beginRow, $record['homeaddress']);
			$objWorkSheet->setCellValue($siNumberCol.$beginRow, $rowDate['insurancenumber']);
			$objWorkSheet->setCellValue($idNumberCol.$beginRow, $record['idnumber']);

			$siDate = $rowDate['sidate'] != '' && $rowDate['sidate'] != '0000-00-00' ? date('d/m/Y', strtotime($rowDate['sidate'])) : '';
			$objWorkSheet->setCellValue($insStartDateCol.$beginRow, $siDate);

			$objWorkSheet->setCellValue($hiNumberCol.$beginRow, $rowDate['healthcareinsurancenumber']);

			$birthDate = $record['birthdate'] != '' && $record['birthdate'] != '0000-00-00' ? date('d/m/Y', strtotime($record['birthdate'])) : '';
			$objWorkSheet->setCellValue($birthDayCol.$beginRow, $birthDate);
			$objWorkSheet->setCellValue($genderCol.$beginRow, Num($record['sex']) == 0 ? 'Nữ' : 'Nam');
			$objWorkSheet->setCellValue($hiPlaceCol.$beginRow, $rowDate['healthplace']);
			$objWorkSheet->setCellValue($salaryCol.$beginRow, $salary);
			$objWorkSheet->setCellValue($allowance1Col.$beginRow, $sumAll);
			$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, '');
			$objWorkSheet->setCellValue($applyDateCol.$beginRow, $sttDate);

			if($arrStatus[$sttDate]['current'] != $MATERNITY_STATUS_ID){
				$objWorkSheet->setCellValue($siSalaryCol.$beginRow, $salIns);
				$objWorkSheet->setCellValue($hiSalaryCol.$beginRow, $salIns);
				$objWorkSheet->setCellValue($uiSalaryCol.$beginRow, $salJIns);
				$objWorkSheet->setCellValue($otherSalaryCol.$beginRow, $salIns);
				$objWorkSheet->setCellValue($totalInsEECol.$beginRow, Num($salIns) * Num($rateSIns) + Num($salIns) * Num($rateHIns) + Num($salJIns) * Num($rateJIns));
				$objWorkSheet->setCellValue($totalInsERCol.$beginRow, Num($salIns) * Num($rateSInsComp) + Num($salIns) * Num($rateHInsComp) + Num($salJIns) * Num($rateJInsComp));
			}

			$objWorkSheet->setCellValue($noteCol.$beginRow, $arrStatusName[$arrStatus[$sttDate]['current']]);

			$num ++;
			$beginRow ++;

		}
	}else{
		$sqlSal = "SELECT * FROM tblsalaryhistory WHERE userid='$userId' AND applieddate<'$year-12-31' ORDER BY applieddate DESC LIMIT 0,1";
		$resultSal = DB_query($sqlSal, $db);
		$rowSal = DB_fetch_array($resultSal);

		$isSIns = Num($rowSal['s_insurance_included']) == 1 ? true : false;
		$isHIns = Num($rowSal['h_insurance_included']) == 1 ? true : false;
		$isJIns = Num($rowSal['unemp_insurance_included']) == 1 ? true : false;
		$salary = $rowSal['salary'];
		$salIns = $salary > $maxSI ? $maxSI : $salary;
		$salJIns = $salary > $maxUI ? $maxUI : $salary;

		if(!$isSIns && !$isHIns && !$isJIns){
			continue;
		}

		$sqlDate = "SELECT * FROM tbluserinsurances WHERE userid='$userId' AND sidate<'$year-12-31' ORDER BY sidate DESC LIMIT 0,1";
		$resultDate = DB_query($sqlDate, $db);
		$rowDate = DB_fetch_array($resultDate);

		$arrAllowanceTax = array();
		$arrAllowanceUnTax = array();
		$sumAll = 0;
		//Get Allowance Array
		foreach ($arrAllowanceID as $allowanceID){

			$sqlGetAllowance =  " SELECT ba.*, at.is_tax, at.is_ins FROM `tblbasicallowances` ba ".
				"LEFT JOIN tblallowancetypes at ON at.allowancetypeid=ba.allowancetypeid ".
				" WHERE ba.allowancetypeid='".$allowanceID."' AND userid='$userId' AND fromdate<='$year-12-31' AND is_ins=1".
				" ORDER BY fromdate DESC LIMIT 0,1 ";

			$resultGetAllowance = DB_query($sqlGetAllowance,$db);
			$recordGetAllow = DB_fetch_array($resultGetAllowance);

			$allowToDate = $recordGetAllow['todate'];

			if(Num(differenceDateTime($allowToDate, "$year-12-16")) <= 0 || empty($allowToDate)){
				$sumAll = Num($sumAll) + Num($recordGetAllow['amount']);
			}

		}

		$salIns = Num($salIns) + Num($sumAll);
		$salJIns = Num($salJIns) + Num($sumAll);
		$sumAll = Num($sumAll) == 0 ? '' : $sumAll;

		$objWorkSheet->setCellValue($noCol.$beginRow, $num);
		$objWorkSheet->setCellValue($empIDCol.$beginRow, $userId);
		$objWorkSheet->setCellValue($fullNameCol.$beginRow, $record['realname']);
		$objWorkSheet->setCellValue($posCol.$beginRow, $record['companyposition']);
		$objWorkSheet->setCellValue($addressCol.$beginRow, $record['homeaddress']);
		$objWorkSheet->setCellValue($siNumberCol.$beginRow, $rowDate['insurancenumber']);
		$objWorkSheet->setCellValue($idNumberCol.$beginRow, $record['idnumber']);

		$siDate = $rowDate['sidate'] != '' && $rowDate['sidate'] != '0000-00-00' ? date('d/m/Y', strtotime($rowDate['sidate'])) : '';
		$objWorkSheet->setCellValue($insStartDateCol.$beginRow, $siDate);

		$objWorkSheet->setCellValue($hiNumberCol.$beginRow, $rowDate['healthcareinsurancenumber']);

		$birthDate = $record['birthdate'] != '' && $record['birthdate'] != '0000-00-00' ? date('d/m/Y', strtotime($record['birthdate'])) : '';
		$objWorkSheet->setCellValue($birthDayCol.$beginRow, $birthDate);
		$objWorkSheet->setCellValue($genderCol.$beginRow, Num($record['sex']) == 0 ? 'Nữ' : 'Nam');
		$objWorkSheet->setCellValue($hiPlaceCol.$beginRow, $rowDate['healthplace']);
		$objWorkSheet->setCellValue($salaryCol.$beginRow, $salary);
		$objWorkSheet->setCellValue($allowance1Col.$beginRow, $sumAll);
		$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, '');
		$objWorkSheet->setCellValue($applyDateCol.$beginRow, '');
		$objWorkSheet->setCellValue($siSalaryCol.$beginRow, $salIns);
		$objWorkSheet->setCellValue($hiSalaryCol.$beginRow, $salIns);
		$objWorkSheet->setCellValue($uiSalaryCol.$beginRow, $salJIns);
		$objWorkSheet->setCellValue($otherSalaryCol.$beginRow, $salIns);
		$objWorkSheet->setCellValue($totalInsEECol.$beginRow, Num($salIns) * Num($rateSIns) + Num($salIns) * Num($rateHIns) + Num($salJIns) * Num($rateJIns));
		$objWorkSheet->setCellValue($totalInsERCol.$beginRow, Num($salIns) * Num($rateSInsComp) + Num($salIns) * Num($rateHInsComp) + Num($salJIns) * Num($rateJInsComp));
		$objWorkSheet->setCellValue($noteCol.$beginRow, '');

		$num ++;
		$beginRow ++;
	}

}

$objWorkSheet->mergeCells($noCol.$beginRow.":".$hiPlaceCol.$beginRow);
$objWorkSheet->getStyle($noCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_RIGHT);
$objWorkSheet->getStyle($noCol.$beginRow)->getFont()->setBold(true);
$objWorkSheet->setCellValue($noCol.$beginRow, 'Tổng cộng:');

$objWorkSheet->setCellValue($salaryCol.$beginRow, "=SUM(".$salaryCol.$startSum.":".$salaryCol.($beginRow-1).")");
$objWorkSheet->setCellValue($allowance1Col.$beginRow, "=SUM(".$allowance1Col.$startSum.":".$allowance1Col.($beginRow-1).")");
$objWorkSheet->setCellValue($allowance2Col.$beginRow, "=SUM(".$allowance2Col.$startSum.":".$allowance2Col.($beginRow-1).")");
$objWorkSheet->setCellValue($allowance3Col.$beginRow, "=SUM(".$allowance3Col.$startSum.":".$allowance3Col.($beginRow-1).")");
$objWorkSheet->setCellValue($otherAllowanceCol.$beginRow, "=SUM(".$otherAllowanceCol.$startSum.":".$otherAllowanceCol.($beginRow-1).")");
$objWorkSheet->setCellValue($siSalaryCol.$beginRow, "=SUM(".$siSalaryCol.$startSum.":".$siSalaryCol.($beginRow-1).")");
$objWorkSheet->setCellValue($hiSalaryCol.$beginRow, "=SUM(".$hiSalaryCol.$startSum.":".$hiSalaryCol.($beginRow-1).")");
$objWorkSheet->setCellValue($uiSalaryCol.$beginRow, "=SUM(".$uiSalaryCol.$startSum.":".$uiSalaryCol.($beginRow-1).")");
$objWorkSheet->setCellValue($otherSalaryCol.$beginRow, "=SUM(".$otherSalaryCol.$startSum.":".$otherSalaryCol.($beginRow-1).")");
$objWorkSheet->setCellValue($totalInsEECol.$beginRow, "=SUM(".$totalInsEECol.$startSum.":".$totalInsEECol.($beginRow-1).")");
$objWorkSheet->setCellValue($totalInsERCol.$beginRow, "=SUM(".$totalInsERCol.$startSum.":".$totalInsERCol.($beginRow-1).")");

$objWorkSheet->getStyle($noCol.$startSum.":".$empIDCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($siNumberCol.$startSum.":".$totalInsERCol.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($salaryCol.$startSum.":".$otherAllowanceCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
$objWorkSheet->getStyle($siSalaryCol.$startSum.":".$totalInsERCol.$beginRow)->getNumberFormat()->setFormatCode('#,##0');
$objWorkSheet->getStyle($noCol.$startSum.":".$noteCol.$beginRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

$objWorkSheet->setTitle('BienDongBaoHiem'.$year);
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save('BienDongBaoHiem'.$year.".xls");

function date_sort($a, $b) {
	return strtotime($a) - strtotime($b);
}
?>