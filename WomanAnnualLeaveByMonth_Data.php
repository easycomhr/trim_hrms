<?php
global $db;
$PageSecurity = 13;

include_once('includes/session.inc');
const TABLE = 'women_annual_leave_histories';

$action     = isset($_REQUEST['action']) && $_REQUEST['action'] != '' ? $_REQUEST['action'] : 'get';
$s_user_id  = isset($_REQUEST['s_user_id']) ? $_REQUEST['s_user_id'] : '';
$s_of_year  = isset($_REQUEST['s_of_year']) ? $_REQUEST['s_of_year'] : '';
$s_of_month = isset($_REQUEST['s_of_month']) ? $_REQUEST['s_of_month'] : '';
$start      = isset($_REQUEST['start']) ? $_REQUEST['start'] : 0;
$limit      = isset($_REQUEST['limit']) ? $_REQUEST['limit'] : 15;

if($action == 'get'){

    $sql        = "SELECT wal.*, us.realname FROM ".TABLE."  as wal LEFT JOIN `tblusers` us ON us.userid = wal.user_id WHERE 1 = 1 ";
    $sqlCount   = "SELECT count(*) as total FROM ".TABLE." WHERE 1 = 1 ";
    $conditions = '';
    if ($s_user_id != '') { $conditions .= " AND user_id LIKE '%$s_user_id%' "; }
    $conditions .= " AND of_year='$s_of_year' ";
    $conditions .= " AND of_month='$s_of_month' ";
    $sql      .= $conditions;
    $sqlCount .= $conditions;

    $sql .= " ORDER BY  id DESC ";

    echo BaseService::renderDataForGrid($sql, $sqlCount, $start, $limit);

}elseif($action == 'update'){

    $value  = $_REQUEST['value'];
    $id     = $_REQUEST['id'];
    $field  = $_REQUEST['field'];

    $params = array($field => $value);

    $sql = " UPDATE ".TABLE." SET `".$field."`='".$value."' WHERE id = $id ";

    $response = DB_query($sql, $db);

    if($response){
        $remain = calculateRemain($id);

        echo json_encode(array(
            'success' => true,
            'remain' => $remain,
            'id' => $id,
            'sql' => $sql,
            'params' => $params,
        ), JSON_NUMERIC_CHECK);

    }else{
        echo json_encode(array(
            'success' => false,
            'id' => $id,
            'sql' => $sql,
            'params' => $params,
            'message' => "Update data error",
        ), JSON_NUMERIC_CHECK);
    }
    exit();
}

function calculateRemain($id){
    global $db;

    $sql = "SELECT * FROM `women_annual_leave_histories`  WHERE id = $id ";
    $data = BaseService::first($sql);

    $amount = isset($data['amount']) ? $data['amount'] : 0;
    $used_amount = isset($data['used_amount']) ? $data['used_amount'] : 0;

    $remain = Num($amount) - Num($used_amount);

    $sql = " UPDATE ".TABLE." SET `remain`='".$remain."' WHERE id = $id ";
    DB_query($sql, $db);

    return $remain;

}

?>