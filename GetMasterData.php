<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

if($action == 'getStatus'){

    $data = '{success: true, "rows": [';
    $sql = "SELECT * FROM tbluserstatus";
    $result = DB_query($sql, $db);
    while($row = DB_fetch_array($result)){
        $data .= sprintf('{"id": %d, "userstatus": "%s"},'
            , $row['userstatusid'],
            $row['userstatus']);
    }
    DB_free_result($result);
    $data = substr($data, 0, strlen($data)-1);
    $data .= "]}";
    echo $data;

}else if($action == 'getCurrentUser'){

    $preDay = Date_Add_In_YMDFormat(date('Y-m-d'), -60);

    $data = "{success:true";

    $sql = "SELECT * FROM tblusers WHERE (terminatedate='0000-00-00' OR terminatedate>'$preDay')";
    $result = DB_query($sql, $db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";
    $data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
        , "NONE",
        "None");

    while($row = DB_fetch_array($result)){
        $data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
            , $row['userid'],
            $row['userid'].' -- '. $row['realname']);
    }

    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';
    $data .= ', sql:"'.$sql.'"}';
    echo $data;

}else if ($action == 'getLeaveType'){

    $data = "{success:true";

    $sql = 	" SELECT * FROM tblleavetypes";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $data .= sprintf("{ 'id': %d, 'leavetype': '%s' },"
            , $row['leavetypeid'],
            $row['leavetype']);
    }
    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';

    $data .= '}';
    echo $data;
    exit();

}else if ($action == 'getViolateLeave'){

    $data = "{success:true";

    $sql = 	" SELECT * FROM tbl_violate_leave";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $data .= sprintf("{ 'id': %d, 'name': '%s' },"
            , $row['id'],
            $row['name']);
    }
    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';

    $data .= '}';
    echo $data;
    exit();

}else if ($action == 'getDepartment'){

    $data = "{success:true";

    $sql = 	" SELECT * FROM tbldepartments ORDER BY departmentname";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $data .= sprintf("{ 'id': %d, 'departmentname': '%s' },"
            , $row['departmentid'],
            $row['departmentname']);
    }
    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';

    $data .= '}';
    echo $data;
    exit();

}else if ($action == 'getOffice'){

    $data = "{success:true";

    $sql = 	" SELECT * FROM tbloffices ORDER BY officename";
    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";

    while($row = DB_fetch_array($result))
    {
        $data .= sprintf("{ 'id': %d, 'name': '%s' },"
            , $row['officeid'],
            $row['officename']);
    }
    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';

    $data .= '}';
    echo $data;
    exit();

}else if($action == 'getPeriod'){

    $data = "{success:true";
    $data .= ", 'rows': [";
    $sql = "SELECT * FROM tblsalaryperiods ORDER BY fromdate DESC";
    $resultPeriod = DB_query($sql,$db);

    while($rowPeriod = DB_fetch_array($resultPeriod)){
        $data .= sprintf("{'id': %d, 'salaryperiodname': '%s', 'fromdate': '%s', 'todate': '%s', 'standardworkingday' : '%s', 'is_month13': %d, 'is_lock': %d},",
            $rowPeriod['salaryperiodid'],
            $rowPeriod['salaryperiodname'],
            $rowPeriod['fromdate'],
            $rowPeriod['todate'],
            $rowPeriod['standardworkingday'],
            $rowPeriod['is_month13'],
            $rowPeriod['is_lock']);
    }
    DB_free_result($resultPeriod);
    $data .= ']';
    $data .= '}';
    $data = substr_replace($data, '', strlen($data)-3, 1);
    echo $data;

}else if($action == 'getUser'){

    $preday = Date_Add_In_YMDFormat(date('Y-m-d'),-60);

    $sql_count =   "SELECT COUNT(*) total  FROM tblusers ".
        "WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate>'$preday')";

    $num_row = 0;
    $result =  DB_query($sql_count,$db);

    if(isset($result)){
        $row = DB_fetch_array($result);
        if(isset($row) && isset($row['total'])){
            $num_row = $row['total'];
        }
    }

    $data = "{success:true";
    $data .= ", 'results': $num_row";

    $sql = "SELECT * FROM tblusers ".
        "WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate>'$preday')";

    $result = DB_query($sql,$db);
    $num_row =	DB_num_rows($result);

    $data .= ", 'rows': [";
    $data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
        , "NONE",
        "None");

    while($row = DB_fetch_array($result)){
        $data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
            , $row['userid'],
            $row['userid'].' -- '. $row['realname']);
    }

    if(Num($num_row) > 0){
        $data = substr($data, 0, strlen($data) -1);
    }
    $data .= ']';
    $data .= ', sql:"'.$sql.'"}';
    echo $data;
    exit();

}

?>