<?php
include_once('includes/session.inc');
global $ANNUAL_LEAVE_TYPE_ID;
$uploaddir = 'tmp/';

$translate = translate("'DEPARTMENT','SECTION','TITLE','DIVISION','OFFICE','EDUCATION',
							'THE_LEVEL_GRADE_EDUCATION','LANGUAGE','THE_LEVEL_GRADE_LANGUAGE',
							'COMPANY_POSITION','DOES_NOT_EXIST_AT_USER'",$_SESSION['language']);

// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));

if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
    echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
    exit;
}
set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objReader = PHPExcel_IOFactory::createReader('Excel5');
$objPHPExcel = $objReader->load($uploadfile);

$objPHPExcel->setActiveSheetIndex(0);
$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());
$count = 0;

$rowIndex = 1;
$month = trim($objPHPExcel->getActiveSheet()->getCell("B$rowIndex")->getValue());
$year = trim($objPHPExcel->getActiveSheet()->getCell("D$rowIndex")->getValue());

if(empty($month)){
    echo "{success: false, msg: 'Tháng import không hợp lệ'}";
    exit();
}

if(empty($year)){
    echo "{success: false, msg: 'Năm import không hợp lệ'}";
    exit();
}

//Get total leave group by user
$lastDay = getLastDayOfMonth($month, $year);
$sqlCheck = "
        SELECT userid, SUM(leaveamount) as total_leave 
        FROM tbluserleaves 
        WHERE leavetypeid = $ANNUAL_LEAVE_TYPE_ID AND approved=1 AND leavedate BETWEEN '$year-$month-01' AND '$year-$month-$lastDay'
        GROUP BY userid
    ";

$arrLeave = BaseService::pluck($sqlCheck, 'total_leave', 'userid');

$sqlLeaveHistories = " SELECT * FROM `annual_leave_histories` WHERE `of_year` = '$year' AND `of_month`='$month' ";
$listLeaveHistories = BaseService::convertKeyData($sqlLeaveHistories, 'user_id');

$fromDate = $year.'-'.$month.'-01';
$toDate = $year.'-'.$month.'-'.$lastDay;

$sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$fromDate') AND userid <> 'admin' ";
$listUser = BaseService::convertKeyData($sqlUser, 'userid');

$current_day = date('d');

$data_sheets = array();

for($rowIndex = 3; $rowIndex <= $numberRow; $rowIndex++){

    $userID = trim($objPHPExcel->getActiveSheet()->getCell("B$rowIndex")->getValue());
    $startAnnual = (float) trim($objPHPExcel->getActiveSheet()->getCell("D$rowIndex")->getValue());

    $user = isset($listUser[$userID]) ? $listUser[$userID] : null;

    if(empty($user)){ continue; }

    $id = isset($listLeaveHistories[$userID]['id']) ? $listLeaveHistories[$userID]['id'] : null;

    $data_sheets[$rowIndex] = array(
        'id'                => $id,
        'user_id'           => $userID,
        'of_year'           => $year,
        'of_month'          => $month,
        'amount'            => $startAnnual,
    );

}

foreach ($data_sheets as $key => $item) {

    $id = isset($item['id']) ? $item['id'] : null;

    if(!empty($id)){
        unset($item['id']);
        DBService::table('annual_leave_histories')->update($id, array(
            'amount'            => 0,
            'amount_increase'   => 0,
            'used_amount'       => 0,
            'remain'            => 0,
        ));
        DBService::table('annual_leave_histories')->update($id, $item);
    }else{
        DBService::table('annual_leave_histories')->insert($item);
    }

}

$count = count($data_sheets);

$totalRow = Num($numberRow) - 1;
echo "{success: true, result: $count}";
exit();


?>