<?php
$pageSecurity = 1;
include_once('includes/session.inc');

$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$dbid = isset($_REQUEST['dbid']) ? $_REQUEST['dbid'] : '';
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

date_default_timezone_set('Asia/Ho_Chi_Minh');
$now = date('Y-m-d H:i:s');

if($action == 'getListGroup') {

	$data = "{success:true";

	$sqlConfig = "SELECT groupactionid, groupname FROM tblgroupaction ";
	$resultConfig = DB_query($sqlConfig, $db);
	$num_row =	DB_num_rows($resultConfig);

	$data .= ", 'results': ".$num_row;
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($resultConfig)){
		$data .= sprintf("{'id': '%s','groupname': '%s'},",
		$row['groupactionid'],
		$row['groupname']
		);
	}
	
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	
	$data .= "]}";
	echo $data;
			
}else if($action == 'update'){
	
	$username = isset($_REQUEST['username']) ? $_REQUEST['username'] : '';
	$modulesallowed = isset($_REQUEST['modulesallowed']) ? $_REQUEST['modulesallowed'] : '';
	$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
	$groupid = isset($_REQUEST['groupid']) ? $_REQUEST['groupid'] : '';
	$password = isset($_REQUEST['password'])? $_REQUEST['password'] : '';

	if($password != ''){
		$newpassword = CryptPass($password);
		$sqlMF = " UPDATE tblusers SET password='".$newpassword."' WHERE userid='".$userid."'";
		DB_query($sqlMF,$db);
	}

	if($groupid != '' && is_numeric($groupid)){
		$sqlMF = " UPDATE tblusers SET groupactionid='$groupid' WHERE userid='$userid'";
		DB_query($sqlMF,$db);
	}

	echo '{success:"true"}';
	exit;
	
}
?>