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

const TABLE = 'tbluserleaves';

$highestRow = $objWorksheet->getHighestRow();

$sqlUser = " SELECT userid FROM `tblusers` WHERE 1=1 ";
$listUser = BaseService::pluck($sqlUser, 'userid', 'userid');

$sqlLeaveType = " SELECT leavetypeid, leavetype FROM `tblleavetypes` WHERE 1=1 ";
$listLeaveType = BaseService::pluck($sqlLeaveType, 'leavetypeid', 'leavetype');

$dem = 0;
$listData = array();
$updated_at = date('Y-m-d H:i:s');
for ($j = 2; $j <= Num($highestRow); $j++){

    $user_id        = trim($objWorksheet->getCell('A'.$j)->getvalue());
    $leavedate      = trim($objWorksheet->getCell('C'.$j)->getvalue());
    $leavetype      = trim($objWorksheet->getCell('E'.$j)->getvalue());
    $leaveamount    = trim($objWorksheet->getCell('D'.$j)->getvalue());
    $approved       = trim($objWorksheet->getCell('F'.$j)->getvalue());
    $comment        = trim($objWorksheet->getCell('G'.$j)->getvalue());

    $leavetypeid = isset($listLeaveType[$leavetype]) ? $listLeaveType[$leavetype] : null;

    if(!isset($listUser[$user_id]) || empty($leavetypeid) || empty($leavedate)){
        continue;
    }

    $leavedate = BaseService::excel_date($leavedate, 'Y-m-d');

    $userLeave = DBService::table(TABLE)->findByParams(array(
        'userid' => $user_id,
        'leavetypeid' => $leavetypeid,
        'leavedate' => $leavedate,
    ));


    $id = isset($userLeave['userleaveid']) ? $userLeave['userleaveid'] : null;

    $dataRow = array(
        'userid'        => $user_id,
        'leavedate'     => $leavedate,
        'leavetypeid'   => $leavetypeid,
        'leaveamount'   => $leaveamount,
        'approved'      => $approved,
        'comment'       => $comment,
    );

    if(!empty($id)){
        $dataRow['userleaveid'] = $id;
        $dataRow['updated_at'] = $updated_at;
    }
    $listData[] = $dataRow;

}


if(count($listData) == 0){
    echo '{success:false, msg:"All data in file are wrong"}';
    exit;
}

$num_updated = 0;
$num_inserted = 0;

global $ANNUAL_LEAVE_TYPE_ID;
global $WOMAN_LEAVE_TYPE_ID;

foreach ($listData as $key => $item){
    $id = isset($item['userleaveid']) ? $item['userleaveid'] : '';
    $leavetypeid = $item['leavetypeid'];
    if(!empty($id)){
        $num_updated++;
        unset($item['userleaveid']);
        DBService::table(TABLE)->update(
            $id,
            $item,
            'userleaveid'
        );
    }else{
        $num_inserted++;
        DBService::table(TABLE)->insert($item);
        /**
         * Calculate Annual leave
         */
        if($leavetypeid == $ANNUAL_LEAVE_TYPE_ID){

        }

        /**
         * Calculate Woman leave
         */

        if($leavetypeid == $WOMAN_LEAVE_TYPE_ID){

        }

    }

}

echo json_encode(array(
    'success'       => true,
    'num_inserted'  => $num_inserted,
    'num_updated'   => $num_updated,
), JSON_NUMERIC_CHECK);

exit;

?>