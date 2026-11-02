<?php
include_once ('includes/session.inc');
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

$objPHPExcel->getProperties()->setCreator("EASYCOM VIETNAM");
$objPHPExcel->getProperties()->setLastModifiedBy("EASYCOM VIET NAM");
$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
$objPHPExcel->getProperties()->setCategory("Test result file");

$objWorkSheet = $objPHPExcel->getActiveSheet();

$objWorkSheet->getPageSetup()->setScale(100);
$objWorkSheet->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);
$objWorkSheet->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
$objWorkSheet->getPageMargins()->setTop(0.2);
$objWorkSheet->getPageMargins()->setLeft(0.0);
$objWorkSheet->getPageMargins()->setRight(0.0);
$objWorkSheet->getPageMargins()->setBottom(0.2);
$objWorkSheet->getDefaultStyle()->getFont()->setName('Times New Roman');
$objWorkSheet->getDefaultRowDimension()->setRowHeight(18);
$objWorkSheet->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
$objWorkSheet->getDefaultStyle()->getFont()->setSize(10);
//$objWorkSheet->freezePane('F8');

$month = (isset($_REQUEST['month'])) ? $_REQUEST['month'] : '';
$year = (isset($_REQUEST['year'])) ? $_REQUEST['year'] : '';

$lastDay = getLastDayOfMonth($month, $year);

$fromDate = "$year-$month-01";
$toDate = "$year-$month-$lastDay";

$deptId = (isset($_REQUEST['departmentid'])) ? $_REQUEST['departmentid'] : '';
$userId = (isset($_REQUEST['employeeid'])) ? $_REQUEST['employeeid'] : '';

/*$sql = "SELECT fts.*, us.realname, us.probationstart, us.probationend, us.is_office, dp.departmentname, divi.division, abm.start_annual, abm.end_annual FROM tblfinaltimesheet fts ".
    "LEFT JOIN tblusers us ON us.userid = fts.userid ".
    "LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid ".
    "LEFT JOIN tbldivisions divi ON divi.divisionid = us.divisionid ".
    "LEFT JOIN tbl_annual_by_month abm ON abm.user_id = fts.userid AND abm.month=fts.ofmonth AND abm.year=fts.ofyear ".
    "WHERE fts.ofyear=$year AND fts.ofmonth=$month $condition ".
    "ORDER BY fts.userid ";

$result = DB_query($sql, $db);*/

$sql_leave_type = " SELECT * FROM tblleavetypes WHERE display_report = 1 ";
$list_leave_type = BaseService::getList($sql_leave_type);

$sql = "
    SELECT ts.*, us.realname, us.probationstart, us.probationend, us.is_office, dp.departmentname
    FROM timesheets ts
    LEFT JOIN tblusers us ON us.userid = ts.userid
    LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid
    LEFT JOIN tbldivisions divi ON divi.divisionid = us.divisionid
    WHERE ts.ofyear=$year AND ts.ofmonth=$month
";

if(!empty($userId)){ $sql .= " AND ts.userid='$userId' "; }
if(!empty($deptId)){ $sql .= " AND ts.departmentid='$deptId' "; }

$list = BaseService::getList($sql);

$sql_leave = "
        SELECT * 
        FROM `tbluserleaves` 
        WHERE `leavedate` >= '$fromDate' 
        AND `leavedate` <= '$toDate'
        AND approved = 1
    ";
if($userId != ''){ $sql_leave .= " AND `userid`='$userId' "; }

$list_leaves = BaseService::getList($sql_leave);

$sql_holidays = " SELECT * FROM `tblholidays` WHERE year(holidaydate)='$year' AND month(holidaydate) = '$month' ";
$list_holidays = BaseService::pluck($sql_holidays, 'holidaydate');

$salary_period_name = str_pad($month, 2, 0, STR_PAD_LEFT).'-'.$year;
$sql_period = "SELECT * FROM `tblsalaryperiods` WHERE salaryperiodname= '$salary_period_name'  ";
$salary_period = BaseService::first($sql_period);

$beginRow = 1;
$objWorkSheet->setCellValue('A'.($beginRow + 1), "BẢNG CHẤM CÔNG THÁNG $month/$year");
$objWorkSheet->setCellValue('A'.($beginRow + 2), "出勤明細表");
$objWorkSheet->setCellValue('B'.($beginRow + 3), "Công trong tháng");
$objWorkSheet->setCellValue('C'.($beginRow + 3), isset($salary_period['standardworkingday']) ? $salary_period['standardworkingday'] : 0);


$index_title = $beginRow + 4;
/**
 * Set title
 */

$list_columns = array(
    array('label' => 'A', 'width' => 5),
    array('label' => 'B', 'width' => 20),
    array('label' => 'C', 'width' => 24),
    array('label' => 'D', 'width' => 15),
    array('label' => 'E', 'width' => 32),
    array('label' => 'F', 'width' => 11),
    array('label' => 'G', 'width' => 10),
    array('label' => 'H', 'width' => 10),
    array('label' => 'I', 'width' => 10),
    array('label' => 'J', 'width' => 10),
    array('label' => 'K', 'width' => 10),
);

$objWorkSheet->setCellValue('A'.$index_title, 'STT');
$objWorkSheet->setCellValue('B'.($index_title), 'MÃ NV');
$objWorkSheet->setCellValue('C'.($index_title), 'HỌ TÊN');
$objWorkSheet->setCellValue('D'.($index_title), 'NGÀY VÀO LÀM');
$objWorkSheet->setCellValue('E'.($index_title), 'Bộ phận');
$objWorkSheet->setCellValue('F'.($index_title), 'Công thực tế (ngày)');
$objWorkSheet->setCellValue('G'.($index_title), 'Số giờ TC x1.5');
$objWorkSheet->setCellValue('H'.($index_title), 'Số giờ ngày CN x2');
$objWorkSheet->setCellValue('I'.($index_title), 'Số phần cơm TC');
$objWorkSheet->setCellValue('J'.($index_title), 'Chế độ cho NLĐ có con nhỏ dưới 1T (tiếng)');
$objWorkSheet->setCellValue('K'.($index_title), 'Số ngày nghỉ trong tháng');

$objWorkSheet->setCellValue('A'.($index_title + 1), '');
$objWorkSheet->setCellValue('B'.($index_title + 1), '');
$objWorkSheet->setCellValue('C'.($index_title + 1), '氏名');
$objWorkSheet->setCellValue('D'.($index_title + 1), '入社日');
$objWorkSheet->setCellValue('E'.($index_title + 1), '部署');
$objWorkSheet->setCellValue('F'.($index_title + 1), '勤務日数');
$objWorkSheet->setCellValue('G'.($index_title + 1), '残業時間');
$objWorkSheet->setCellValue('H'.($index_title + 1), '');
$objWorkSheet->setCellValue('I'.($index_title + 1), '残業食');
$objWorkSheet->setCellValue('J'.($index_title + 1), '');
$objWorkSheet->setCellValue('K'.($index_title + 1), '休暇');

$dynamic_column = 11;
$list_dynamic_columns = array();

foreach ($list_leave_type as $leave_type){
    $label = PHPExcel_Cell::stringFromColumnIndex($dynamic_column);

    $objWorkSheet->setCellValue($label.$index_title, $leave_type['leavetype']);

    $list_dynamic_columns[$leave_type['leavetypeid']] = $label;
    $list_columns[] = array('label' => $label, 'width' => 10, );

    $dynamic_column++;
}

// Nghỉ đột xuất thứ 7
$unexpected_leave_saturday = PHPExcel_Cell::stringFromColumnIndex($dynamic_column);

$col_annual_leave_remain = PHPExcel_Cell::stringFromColumnIndex($dynamic_column + 1);
$col_women_leave_remain = PHPExcel_Cell::stringFromColumnIndex($dynamic_column + 2);
$col_note = PHPExcel_Cell::stringFromColumnIndex($dynamic_column + 3);
$col_signature = PHPExcel_Cell::stringFromColumnIndex($dynamic_column + 4);

$objWorkSheet->setCellValue($unexpected_leave_saturday.$index_title, 'Nghỉ đột xuất thứ 7');
$objWorkSheet->setCellValue($col_annual_leave_remain.$index_title, 'Số ngày phép năm còn lại đến cuối T'.$month);
$objWorkSheet->setCellValue($col_women_leave_remain.$index_title, "Phép Phụ Nữ còn lại T$month (ngày)");
$objWorkSheet->setCellValue($col_note.$index_title, 'Ghi chú');
$objWorkSheet->setCellValue($col_signature.$index_title, 'Ký tên');

$list_columns[] = array('label' => $col_annual_leave_remain, 'width' => 10, );
$list_columns[] = array('label' => $col_women_leave_remain, 'width' => 10, );
$list_columns[] = array('label' => $col_note, 'width' => 20, );
$list_columns[] = array('label' => $col_signature, 'width' => 15, );

$begin_data = $index_title + 2;
foreach ($list as $key => $item){

    $objWorkSheet->setCellValue('A'.$begin_data, Num($key) + 1);
    $objWorkSheet->setCellValue('B'.($begin_data), $item['userid']);
    $objWorkSheet->setCellValue('C'.($begin_data), $item['realname']);
    $objWorkSheet->setCellValue('D'.($begin_data), $item['probationstart']);
    $objWorkSheet->setCellValue('E'.($begin_data), $item['departmentname']);
    $objWorkSheet->setCellValue('F'.($begin_data), $item['workdays']);
    $objWorkSheet->setCellValue('G'.($begin_data), $item['ot_150_hours']);
    $objWorkSheet->setCellValue('H'.($begin_data), $item['ot_200_hours']);
    $objWorkSheet->setCellValue('I'.($begin_data), $item['ot_meal']);
    $objWorkSheet->setCellValue('J'.($begin_data), $item['child_allowance']);
    $objWorkSheet->setCellValue('K'.($begin_data), $item['total_leave']);

    foreach ($list_leave_type as $leave_type){

        $total_leave = 0;
        foreach ($list_leaves as $user_leave){
            if(
                $user_leave['userid'] == $item['userid'] &&
                $user_leave['leavetypeid'] == $leave_type['leavetypeid'] &&
                !in_array($user_leave['leavedate'], $list_holidays)
            ){
                $total_leave = Num($total_leave) + (Num($user_leave['leaveamount']) == 8 ? 1 : 0.5);
            }

        }
        $label = $list_dynamic_columns[$leave_type['leavetypeid']];
        $objWorkSheet->setCellValue($label.$begin_data, $total_leave);

    }

    $objWorkSheet->setCellValue($unexpected_leave_saturday.$begin_data, $item['unexpected_leave_saturday']);
    $objWorkSheet->setCellValue($col_annual_leave_remain.$begin_data, $item['annual_remain']);
    $objWorkSheet->setCellValue($col_annual_leave_remain.$begin_data, $item['annual_remain']);
    $objWorkSheet->setCellValue($col_women_leave_remain.$begin_data, $item['woman_leave_remain']);

    $begin_data++;


}

$last_column = $col_signature;
$last_row = $begin_data - 1;

/**
 * Format template
 */

$objWorkSheet->mergeCells('A'.($beginRow + 1).":".$last_column.($beginRow + 1));
$objWorkSheet->mergeCells('A'.($beginRow + 2).":".$last_column.($beginRow + 2));

$title_range = 'A' . ($index_title).':'.$last_column.($index_title + 1);
$objWorkSheet->getStyle($title_range)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle('A'.($beginRow + 1).':A'.($beginRow + 2))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment :: HORIZONTAL_CENTER);
$objWorkSheet->getStyle($title_range)->getAlignment()->setWrapText(true);
$objWorkSheet->getStyle($title_range)->getFont()->setBold(true);
$objWorkSheet->getStyle('A'.$beginRow.':C'.($beginRow + 3))->getFont()->setBold(true);
$objWorkSheet->getRowDimension($index_title)->setRowHeight(76);
$objWorkSheet->getRowDimension($beginRow + 1)->setRowHeight(30);

foreach ($list_columns as $column){
    $objWorkSheet->getColumnDimension($column['label'])->setWidth($column['width']);
}

$borderStyleArray = array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'), // Black color
        ),
    ),
);

$objWorkSheet->getStyle('A'.($beginRow + 1))->getFont()->setSize(16);
// Apply the border style to the range
$objWorkSheet->getStyle('A' . ($index_title).':'.$last_column.($last_row))->applyFromArray($borderStyleArray);
$objWorkSheet->getStyle('B' . ($beginRow + 3).':C'.($beginRow + 3))->applyFromArray($borderStyleArray);

$objWorkSheet->getStyle('F'.$begin_data.":".$col_women_leave_remain.$last_row)->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00;"-"');

$objWorkSheet->setTitle('BCC');
$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
$objWriter->save("Tong_hop_cong.xls");

?>