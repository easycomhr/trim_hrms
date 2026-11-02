<?php
include_once('includes/session.inc');
$action = $_REQUEST['action'];
$sessionUserId = $_SESSION['UserID'];

if($action == 'get'){
		
	$data = "{success:true";

	$cond = "is_read=0 ";

	if($sessionUserId == 'admin'){
		$cond .= "AND re.sys=1 ";
	}else{
		$cond .= "AND re.owner='$sessionUserId' ";
	}

	$sqlCount = "SELECT COUNT(*) AS total FROM tblreminder re WHERE $cond";
	$resultCount = DB_query($sqlCount, $db);
	$rowCount = DB_fetch_array($resultCount);
	
	$data .= ", 'results': ".$rowCount['total'];
	
	$sqlModule = "SELECT re.*, us.realname FROM tblreminder re ".
				 "LEFT JOIN tblusers us ON us.userid=re.userid ".
				 "WHERE $cond ORDER BY applydate DESC";
	$resultModule = DB_query($sqlModule, $db);

	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($resultModule)){
		$data .= sprintf("{ 'id': %d, 'userid': '%s', 'realname': '%s', 'remindertype': '%s', 'applydate': '%s', 'is_read': %d},",
				$row['reminderid'],
				$row['userid'],
				$row['realname'],
				$arrReminderTypeId[$row['remindertype']],
				$row['applydate'],
				$row['is_read']);
	}
	$data .= ']';
	$data .= '}';
	$data = substr_replace($data, '', strlen($data)-3, 1);
	
	DB_free_result($resultModule);
	DB_free_result($resultCount);
	echo $data;
	
}else if($action == 'read' || $action == 'read_all'){

	$sql = "UPDATE tblreminder SET is_read=1 WHERE reminderid IN(".$_REQUEST['id'].")";
	$result = DB_query($sql, $db);
	echo "{success:true}";

}
	
?>