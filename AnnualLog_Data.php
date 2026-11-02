<?php
include_once('includes/session.inc');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$userId = (isset($_REQUEST['user_id']) && $_REQUEST['user_id'] != '') ? $_REQUEST['user_id'] : '';
$fromDate = (isset($_REQUEST['from_date']) && $_REQUEST['from_date'] != '') ? $_REQUEST['from_date'] : '';
$toDate = (isset($_REQUEST['to_date']) && $_REQUEST['to_date'] != '') ? $_REQUEST['to_date'] : '';

if($action == 'get'){

    $data = "{success:true";

    $where = "WHERE on_date BETWEEN '$fromDate' AND '$toDate' ";

    if($userId != ''){
        $where .= " AND user_id='$userId'";
    }

    $sql = 	" SELECT al.*, us.realname, us_created.realname as created_user_name ".
        "FROM tblannual_log al ".
        "LEFT JOIN tblusers us ON us.userid=al.user_id ".
        "LEFT JOIN tblusers us_created ON us_created.userid=al.created_user ".
        "$where";

    $result = DB_query($sql,$db);
    $num_row = DB_num_rows($result);
    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $createdUser = $row['created_user'] == 'admin' ? 'Admin' : $row['created_user_name'];
        $data .= sprintf("{'userid': '%s','engname':'%s','on_date': '%s','change_by': '%s','change_type': '%s', 'leave_id': %d, ".
                        "'annual_remain': '%s', 'annual_change': '%s', 'annual_after_change': '%s', 'created_user_name': '%s', 'created_at': '%s' },"
            , $row['user_id'],
            $row['realname'],
            $row['on_date'],
            $row['change_by'],
            $row['change_type'],
            $row['leave_id'],
            $row['annual_remain'],
            $row['annual_change'],
            $row['annual_after_change'],
            $createdUser,
            $row['created_at']);
    }
    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']}';
    echo $data;
    exit();

}

?>