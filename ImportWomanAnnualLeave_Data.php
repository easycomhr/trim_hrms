<?php

$PageSecurity = 1;
include_once('includes/session.inc');
$uploaddir = 'tmp/';

// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));

if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
	echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
	exit;
}

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
$objReader = PHPExcel_IOFactory::createReader('Excel5');//use excel2007 for 2007 format
$objPHPExcel = $objReader->load($uploadfile);
$objPHPExcel->setActiveSheetIndex(0);
$objWorksheet = $objPHPExcel->getActiveSheet();

const TABLE = 'women_annual_leave_histories';

$highestRow = $objWorksheet->getHighestRow();

$sqlWoman = " SELECT userid FROM `tblusers` WHERE sex=0 ";
$listWoman = BaseService::pluck($sqlWoman, 'userid', 'userid');

$of_year = trim($objWorksheet->getCell('B1')->getvalue());
$of_month = trim($objWorksheet->getCell('D1')->getvalue());

$sql = " 
    SELECT *
    FROM `".TABLE."` 
    WHERE of_year = '$of_year'
    AND of_month = '$of_month'
 ";

$list = BaseService::convertKeyData($sql, 'user_id');

$dem = 0;
$listData = array();
$updated_at = date('Y-m-d H:i:s');
for ($j = 2; $j <= Num($highestRow); $j++){

    $user_id        = trim($objWorksheet->getCell('A'.$j)->getvalue());
    // PHP 8: round('') throws a TypeError, Num() converts like PHP 5.6 did
    $amount         = round(Num(trim($objWorksheet->getCell('C'.$j)->getvalue())), 4);
    $used_amount    = round(Num(trim($objWorksheet->getCell('D'.$j)->getvalue())), 4);
    $remain         = round(Num(trim($objWorksheet->getCell('E'.$j)->getvalue())), 4);

    if(!isset($listWoman[$user_id])){
        continue;
    }

    $id = isset($list[$user_id]['id']) ? $list[$user_id]['id'] : null;

    $dem++;
    if(!empty($id)){
        DBService::table(TABLE)->update(
            $id,
            array(
                'amount'      => $amount,
                'used_amount' => $used_amount,
                'remain'      => $remain,
                'updated_at'  => $updated_at,
            ), 'id');
    }else{
        DBService::table(TABLE)->insert(
            array(
                'user_id'     => $user_id,
                'of_year'     => $of_year,
                'of_month'     => $of_month,
                'amount'      => $amount,
                'used_amount' => $used_amount,
                'remain'      => $remain,
                'updated_at'  => $updated_at,
            ));
    }

}

if($dem == 0){
    echo '{success:false, msg:"All data in file are wrong"}';
    exit;
}

echo '{success:true, result:"'.$dem.'"}';
exit;

?>