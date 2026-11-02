<?php

header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$pageSecurity = 3;
include_once('includes/session.inc');
include_once('includes/ConnectDB_mysql.inc');
include_once('includes/UtilFunctions.inc');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$sessionID = $_SESSION['UserID'];

if($action == 'gethl'){
    $tmp = 0;
    $data = "{success:true";

    $sqlCount = "SELECT count(*) AS total FROM  tblgroupaction ";
    $num_row = 0;
    $resultCount = DB_query($sqlCount,$db);
    $num_row =	DB_fetch_array($resultCount);
    $data .= ", 'results': ".$num_row['total'];

    $where = '1=1';

    $sqlConfig = "SELECT * FROM tblgroupaction WHERE  ".$where. " ORDER BY groupname ASC ";
    $resultConfig = DB_query($sqlConfig, $db);
    $num_row =	DB_num_rows($resultConfig);
    $data .= ", 'rows': [";
    while($row = DB_fetch_array($resultConfig)){
        $data .= sprintf("{'groupactionid': '%d', 'groupname': '%s'},",
            $row['groupactionid'],
            $row['groupname']);

        $tmp++;
    }

    if($tmp != 0){
        $data = substr($data, 0, strlen($data) -1);
    }

    $data .= "]}";

    DB_free_result($resultCount);
    DB_free_result($resultConfig);
    echo $data;

}else if($action == 'getgroup'){

    $_REQUEST['name'] = isset($_REQUEST['name']) ? $_REQUEST['name'] : '';
    $tmp = 0;
    $data = "{success:true";

    $sqlCount = "SELECT count(*) AS total FROM  tblgroupaction ";
    $num_row = 0;
    $resultCount = DB_query($sqlCount,$db);
    $num_row =	DB_fetch_array($resultCount);
    $data .= ", 'results': ".$num_row['total'];

    $where = '1=1';

    if($_REQUEST['name'] != '' && $_REQUEST['name'] != null){
        $where .= " AND groupname LIKE '%".$_REQUEST['name']."%' ";
    }
    
    $sqlConfig = "SELECT * FROM tblgroupaction WHERE  ".$where. " ORDER BY groupname ASC ";
    $resultConfig = DB_query($sqlConfig, $db);
    $num_row =	DB_num_rows($resultConfig);
    $data .= ", 'rows': [";

    while($row = DB_fetch_array($resultConfig)){
        $data .= sprintf("{'groupactionid': '%d', 'groupname': '%s','comment':'%s'},",
            $row['groupactionid'],
            $row['groupname'],str_replace("\n", " ", $row['comment']));
        $tmp++;
    }

    if($tmp != 0){
        $data = substr($data, 0, strlen($data) -1);
    }

    $data .= "]}";

    DB_free_result($resultCount);
    DB_free_result($resultConfig);
    echo $data;
    
}elseif($action == 'rulelist'){

    $groupactionid = isset($_REQUEST['groupactionid'])?$_REQUEST['groupactionid']:'';
    $where = " ";
    $data = "{success:true, rows:[";

    $sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid IS NULL";
    $resultCount = DB_query($sqlCount, $db);
    $rowCount = DB_fetch_array($resultCount);
    DB_free_result($resultCount);

    $where = "epa.userid IS NULL";
    if($groupactionid != ''){
        $where .= " AND groupid=$groupactionid";
    }

    if(Num($rowCount['total']) == 0){

        $data .= "]}";

    }else{

        $sql = "SELECT epa.*, at.actionname, app.applicationresource, us.groupname ".
	            "FROM tblemployeeactions epa ".
	            "LEFT JOIN tblactions at ON epa.actionid=at.actionid ".
	            "LEFT JOIN tblgroupaction us ON epa.groupid = us.groupactionid ".
	            "LEFT JOIN tblapplicationresources app ON epa.applicationresourceid=app.applicationresourceid ".
	            "WHERE $where ".
	            "ORDER BY epa.groupid, applicationresource ASC";
        $result = DB_query($sql, $db);

        while($row = DB_fetch_array($result)){

            $data .= sprintf("{ 'id': '%d', 'groupid': '%s', 'actionid': '%s', 'applicationresourceid': '%s', 'comment': '%s', 'groupname': '%s'},"
                , $row['employeeactionid'],
                $row['groupid'],
                $row['actionid'] ? $row['actionid'] : '0',
                $row['applicationresourceid'] ? $row['applicationresourceid'] : '0',
                str_replace("\n", " ", $row['comment']),
                $row['groupname']);
            
        }

        if($data != "{success:true, rows:["){
        	$data = substr($data, 0, strlen($data)-1);
        }
        $data .= "]}";
        DB_free_result($result);

    }

    echo $data;
}
else if($action == 'insertgroup') {

    $sqlInsert = "INSERT INTO tblgroupaction (groupname,comment) VALUES ('','')";
    $resultInsert = DB_query($sqlInsert,$db);
    $id = DB_Last_Insert_ID($db, 'tblgroupaction', 'groupactionid');

    if($resultInsert) {
        echo "{success:true, id: '$id', ";
    }

    else {
        echo '{success:false, ';
    }
    echo 'sql:"'.$sqlInsert.'"}';


}else if($action == 'insertrule') {

    $groupid = $_REQUEST['groupid'];
    $sql = "INSERT INTO tblemployeeactions(groupid) VALUES ('$groupid')";
    DB_query($sql, $db);
    $companypos = '';
    $insertid = DB_Last_Insert_ID($db, 'tblemployeeactions', 'employeeactionid');

    $sqlGroup = "SELECT * FROM tblgroupaction WHERE groupactionid='$groupid' ";
    $resultGroup = DB_query($sqlGroup,$db);
    $rowGroup = DB_fetch_array($resultGroup);
    $groupname = $rowGroup['groupname'];

    echo '{success: true, sql: "'.$sql.'", msg: "success", id: '.$insertid.',compos:"'.$companypos.'",groupname:"'.$groupname.'"}';

}else if($action == 'updategroup') {
    $id = $_REQUEST['id'];
    $value = $_REQUEST['value'];
    $field = $_REQUEST['field'];
    $sqlSelect="SELECT groupname FROM tblgroupaction WHERE groupname = '".$_REQUEST['value']."' AND groupactionid !='".$_REQUEST['id']."'  ";
    $resultSelect = DB_query($sqlSelect, $db);
    $num =	DB_num_rows($resultSelect);
    if(Num($num) >0)
    {
        echo "{success:false,msg:'exit'}";

    }
    else{
        $field = $_REQUEST['field'];
        $sqlUpdate = "UPDATE tblgroupaction SET $field = '".$_REQUEST['value']."' WHERE groupactionid = '".$_REQUEST['id']."'";
        $resultUpdate = DB_query($sqlUpdate,$db);
        if($resultUpdate) {
            echo "{success:true,id:'".$_REQUEST['id']."', msg: ".json_encode($sqlUpdate)."}";exit;

        }else{

            echo '{success:false, msg: '. $sqlUpdate. '}';exit;
        }
    }


}else if($action == 'updateemployeegroup') {

    $userid = isset($_REQUEST['id'])?$_REQUEST['id']:'';
    $groupactionid = isset($_REQUEST['groupactionid'])?$_REQUEST['groupactionid']:'';
    $checked = isset($_REQUEST['checked'])?$_REQUEST['checked']:false;
    $groupid = '';
    if($checked=='true'){
        $groupid = $groupactionid;
    }else{
        $groupid = 0;
    }
    $sqlUpdate = "UPDATE tblusers SET groupactionid='$groupid' WHERE userid = '".$userid."'";
    $resultUpdate = DB_query($sqlUpdate,$db);
    if($resultUpdate) {

        echo "{success:true,id:'".$userid."', msg: ".json_encode($sqlUpdate)."}";exit;

    }else{

        echo '{success:false, msg: '. $sqlUpdate. '}';exit;
    }


}else if($action == 'updateRule') {

    $id = isset($_REQUEST['id'])?$_REQUEST['id']:'';
    $field = $_REQUEST['field'];
    $value = $_REQUEST['value'];
    $sqlUpdate = "UPDATE tblemployeeactions SET $field='$value' WHERE employeeactionid = '".$id."'";
    $resultUpdate = DB_query($sqlUpdate,$db);
    if($resultUpdate) {

        echo "{success:true,id:'".$id."', msg: ".json_encode($sqlUpdate)."}";exit;

    }else{

        echo '{success:false, msg: '. $sqlUpdate. '}';exit;
    }

}else if($action == 'deletegroup') {

    $groupID = '';
    $id = $_REQUEST['id'];
    //$id = substr($id, 0, strlen($id) -1);

    $sqlDelete = "DELETE FROM tblgroupaction WHERE groupactionid =".$id." ";
    $resultDelete = DB_query($sqlDelete, $db);

    if($resultDelete){
        $sqlUpdate = "UPDATE tblusers SET groupactionid='' WHERE groupactionid = ''";
        DB_query($sqlUpdate,$db);
        echo '{success:true,msg:"'.$sqlDelete.'"}';
    }else{
        echo '{success:false,msg:"'.$sqlDelete.'"}';
    }

}else if($action == 'deleteRule') {

    $id = $_REQUEST['id'];
    //$id = substr($id, 0, strlen($id) -1);

    $sqlDelete = "DELETE FROM tblemployeeactions WHERE employeeactionid =".$id." ";
    $resultDelete = DB_query($sqlDelete, $db);

    if($resultDelete){
        echo '{success:true,msg:"'.$sqlDelete.'"}';
    }else{
        echo '{success:false,msg:"'.$sqlDelete.'"}';
    }
}else if($action=='users'){

    $groupid = isset($_REQUEST['groupactionid'])?$_REQUEST['groupactionid']:'';
    $where = ' us.groupactionid = "'.$groupid.'" ';//Only show user in normal department
    if(isset($_REQUEST['realname']) && $_REQUEST['realname'] != ''){
        $where .= " AND firstname like '%". $_REQUEST['realname']."%' <> lastname like '%". $_REQUEST['realname']."%' ";
    }
    $active = false;
    $data = "{success:true";
    $sqlCount = "SELECT count(*) AS total FROM  tblusers WHERE groupactionid='$groupid' ";
    $num_row = 0;
    $resultCount = DB_query($sqlCount,$db);
    $num_row =	DB_fetch_array($resultCount);
    $data .= ", 'results': ".$num_row['total'];
    //
    $sql = "SELECT us.userid, us.firstname,us.lastname,us.realname, us.groupactionid FROM tblusers us  WHERE ".  $where.' ORDER BY RIGHT(us.userid,3) ASC';
    $data .= ", 'rows': [";
    $result =  DB_query($sql,$db);
    while($row = DB_fetch_array($result)){
        if($row['groupactionid']==$groupid){
            $active = true;
        }else{
            $active = false;
        }
        $data .= sprintf("{'userid': '%s', 'realname': '%s','groupactionid':'%s','active':'%s'},",
            $row['userid'],
            $row['lastname']." ".$row['firstname'],$row['groupactionid'],$active);
    }

    $data = substr($data, 0, strlen($data) -1);

    $data .= "]}";

    //DB_free_result($result);
    echo $data;
}






