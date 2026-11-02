<?php
include_once('includes/session.inc');

$period = isset($_REQUEST['period'])?$_REQUEST['period']:'';
$exportBy = isset($_REQUEST['exportBy'])?$_REQUEST['exportBy']:'';

$sql = "SELECT * FROM tblsalaryperiods WHERE salaryperiodid='$period'";
$result = DB_query($sql, $db);
$row = DB_fetch_array($result);

$tmp = explode("-", $row['salaryperiodname']);
$month = $tmp[1];
$year = $tmp[0];
$fromDate = $row['fromdate'];
$toDate = $row['todate'];
$standardWorkingDay = $row['standardworkingday'];

$sqlAllowance = "SELECT * FROM tblallowancetypes WHERE allowancetypeid NOT IN (3,4) ORDER BY allowancename";
$resultAllowance = DB_query($sqlAllowance, $db);
$arrAllowance = array();
$arrAllowanceID = array();
$arrColumnAllow = array();

while($rowAllowance = DB_fetch_array($resultAllowance)){
    $arrAllowance[$rowAllowance['allowancetypeid']] = $rowAllowance['allowancename'];
    $arrAllowanceID[] = $rowAllowance['allowancetypeid'];
}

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

$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(100);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.2);
$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.0);
$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.2);
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(12);

$curRow = 1;

$cond = '';
$isHN = false;
$isAll = false;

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
}else{
    $isAll = true;
}

if($isAll){
    $start = 0;
    $end = 1;
}else{
    $start = 0;
    $end = 0;
}

for($j = $start; $j <= $end; $j++){

    $beginRow = $curRow;
    $title = 'Salary_Slip';
    $objWorkSheet = $objPHPExcel->createSheet($j);

    $objWorkSheet->getColumnDimension('A')->setWidth(10);
    $objWorkSheet->getColumnDimension('B')->setWidth(12);
    $objWorkSheet->getColumnDimension('C')->setWidth(20);
    $objWorkSheet->getColumnDimension('D')->setWidth(20);
    $objWorkSheet->getColumnDimension('E')->setWidth(15);

    if($isAll){
        if($j == 0){
            $title = 'HANOI';
            $condition = $cond." AND dusbmh.office_id='6'";
        }else{
            $title = 'VSIP_HCM';
            $condition = $cond." AND dusbmh.office_id<>'6'";
        }
    }else{
        $condition = $cond;
    }

    $sql = " SELECT dusbmh.*, us.acc_code, us.taxcode, us.insurancenumber, us.sex, us.bankaccountnumber, dp.departmentname ".
        " FROM tbldetailusersalarybymonthhistories dusbmh".
        " LEFT JOIN tblusers us ON us.userid=dusbmh.userid ".
        " LEFT JOIN tbldepartments dp ON dp.departmentid=dusbmh.department_id ".
        " WHERE ofyear='".$year."' AND ofmonth='".$month."' AND dusbmh.netpayment > 0 $condition ".
        " ORDER BY department_id, username";

    $result = DB_query($sql, $db);

    while($row = DB_fetch_array($result)){
        //header
        $userId = $row['userid'];

        $objWorkSheet->getStyle('A'.$beginRow)->getFont()->setBold(true);
        if($isHN){
            $objWorkSheet->setCellValue('A'.$beginRow, 'Chi nhánh công ty TNHH Shimada Shoji (Việt nam) tại Hà Nội');
        }else{
            $objWorkSheet->setCellValue('A'.$beginRow, 'Công Ty TNHH Shimada Shoji (Việt nam)');
        }
        $beginRow++;

        $objWorkSheet->setCellValue('A'.$beginRow, 'Địa chỉ: 28, Đường số 3, KCN Việt Nam - Singapore, Thuận An, BD');
        $beginRow++;

        $objWorkSheet->setCellValue('A'.$beginRow, 'MST: 3700726730');
        $beginRow += 2;

        $objWorkSheet->mergeCells('A'.$beginRow.":".'E'.$beginRow);
        $objWorkSheet->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
        $objWorkSheet->getStyle('A'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('A'.$beginRow, 'Phiếu lương '.$year);
        $beginRow++;

        $objWorkSheet->mergeCells('A'.$beginRow.":".'E'.$beginRow);
        $objWorkSheet->getStyle('A'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
        $objWorkSheet->getStyle('A'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('A'.$beginRow, $month.'/'.$year);
        $beginRow += 2;

        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setSize(12);
        $objWorkSheet->setCellValue('B'.$beginRow, 'Họ và tên');

        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setSize(12);
        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('C'.$beginRow, $row['username']);
        $beginRow++;

        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setSize(12);
        $objWorkSheet->setCellValue('B'.$beginRow, 'Mã nhân viên');

        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('C'.$beginRow, $row['userid']);
        $beginRow++;

        $objWorkSheet->setCellValue('B'.$beginRow, 'TK ngân hàng');

        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setSize(12);
        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValueExplicit('C'.$beginRow, $row['bankaccountnumber'],PHPExcel_Cell_DataType::TYPE_STRING);
        $beginRow++;

        $objWorkSheet->setCellValue('B'.$beginRow, 'Bộ phận');

        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setSize(12);
        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('C'.$beginRow, $row['departmentname']);
        $beginRow += 2;

        $objWorkSheet->mergeCells('A'.$beginRow.":".'E'.$beginRow);
        $objWorkSheet->getStyle('A'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('A'.$beginRow, 'CHI TIẾT THU NHẬP');
        $beginRow += 2;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Hình thức nhận lương:');
        $objWorkSheet->getStyle('E'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_RIGHT);
        $objWorkSheet->setCellValue('E'.$beginRow, $row['bankaccountnumber'] != '' ? 'CK' : 'TM');
        $beginRow += 2;

        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
        $objWorkSheet->setCellValue('B'.$beginRow, 'Thu nhập');
        $startNumberFormat = $beginRow;
        $beginRow++;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Lương GROSS');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['salary']);
        $startSumIncome = $beginRow;
        $beginRow++;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Lương ngoài giờ');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['total_ot_amount']);
        $beginRow++;

        foreach ($arrAllowanceID as $allowanceID){

            $sqlAll = "SELECT * FROM tbl_allowance_per_month ".
                "WHERE ofyear='$year' AND ofmonth='$month' AND userid='$userId' AND allowance_id='$allowanceID'";
            $resultAll = DB_query($sqlAll, $db);
            $rowAll = DB_fetch_array($resultAll);

            $allowanceAmount = isset($rowAll['allowance_amount']) ? $rowAll['allowance_amount'] : 0;

            $objWorkSheet->setCellValue('C'.$beginRow, 'Phụ cấp '.$arrAllowance[$allowanceID]);
            $objWorkSheet->setCellValue('E'.$beginRow, $allowanceAmount);
            $beginRow++;

        }


        $objWorkSheet->setCellValue('C'.$beginRow, 'Phụ cấp khác');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['other_allowance']);

        $beginRow++;
        $objWorkSheet->setCellValue('C'.$beginRow, 'Phụ cấp ăn tăng ca');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['meal_ot_allowance']);

        $endSumIncome = $beginRow;
        $beginRow++;

        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
        $objWorkSheet->setCellValue('B'.$beginRow, 'Các khoản khấu trừ');
        $beginRow++;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Đoàn phí');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['unionfee']);
        $startSumDeduct = $beginRow;
        $beginRow++;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Nghỉ không lương');
        $objWorkSheet->setCellValue('E'.$beginRow, Num($row['unpaid_salary_amount']) + Num($row['unpaid_salary_amount30']));
        $beginRow++;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Thuế thu nhập');
        $objWorkSheet->setCellValue('D'.$beginRow, 'Thường xuyên');
        $objWorkSheet->setCellValue('D'.($beginRow+1), 'Không thường xuyên (10%)');
        $objWorkSheet->setCellValue('E'.$beginRow, Num($row['is_pit10']) == 0 ? $row['tax'] : 0);
        $objWorkSheet->setCellValue('E'.($beginRow+1), Num($row['is_pit10']) == 1 ? $row['tax'] : 0);
        $beginRow += 2;

        $objWorkSheet->setCellValue('C'.$beginRow, 'Tạm ứng');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['advance']);
        $beginRow++;

        $objWorkSheet->getStyle('C'.$beginRow)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
        $objWorkSheet->setCellValue('C'.$beginRow, 'Các khoản bảo hiểm từ người lao động');
        $beginRow++;

        $objWorkSheet->setCellValue('D'.$beginRow, '8% Bảo hiểm xã hội');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['socialinspersonal']);
        $beginRow++;

        $objWorkSheet->setCellValue('D'.$beginRow, '1.5% Bảo hiểm y tế');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['healthinspersonal']);
        $beginRow++;

        $objWorkSheet->setCellValue('D'.$beginRow, '1% Bảo hiểm thất nghiệp');
        $objWorkSheet->setCellValue('E'.$beginRow, $row['joblessinspersonal']);
        $endSumDeduct = $beginRow;
        $beginRow++;

        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
        $objWorkSheet->setCellValue('B'.$beginRow, 'Thu nhập thực lãnh');

        $objWorkSheet->getStyle('E'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->getStyle('B'.$beginRow)->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
        $objWorkSheet->setCellValue('E'.$beginRow, $row['netpayment']);
        $endNumberFormat = $beginRow;
        $beginRow += 2;

        $objWorkSheet->getStyle('E'.$startNumberFormat.":".'E'.$endNumberFormat)->getNumberFormat()->setFormatCode('#,##0;-#,##0;"-"');

        //SUM
        $objWorkSheet->setCellValue('E'.($startSumIncome-1), "=SUM(E$startSumIncome:E$endSumIncome)");
        $objWorkSheet->setCellValue('E'.($startSumDeduct-1), "=SUM(E$startSumDeduct:E$endSumDeduct)");

        $objWorkSheet->getStyle('D'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
        $objWorkSheet->getStyle('D'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('D'.$beginRow, date('d M Y'));
        $beginRow++;

        $objWorkSheet->getStyle('D'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
        $objWorkSheet->getStyle('D'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('D'.$beginRow, "Phòng nhân sự");
        $beginRow++;

        $objWorkSheet->getStyle('D'.$beginRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
        $objWorkSheet->getStyle('D'.$beginRow)->getFont()->setBold(true);
        $objWorkSheet->setCellValue('D'.$beginRow, "Đã lập");

        $objWorkSheet->setBreak("A".$beginRow, PHPExcel_Worksheet::BREAK_ROW);
        $objWorkSheet->setBreak('W'.$beginRow, PHPExcel_Worksheet::BREAK_COLUMN);
        $beginRow++;

    }

    $objWorkSheet->setTitle($title);
}

$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Payslip$month$year.xls");
?>