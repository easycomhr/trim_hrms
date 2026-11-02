<?php
include_once('includes/session.inc');

$action = $_REQUEST['action'];

if($action == 'get') {

	$configName = isset($_REQUEST['confname']) ? $_REQUEST['confname'] : '';

	$data = "{success:true";
	$condition = '';
	if($_SESSION['UserID'] != 'admin'){
		$condition = ' AND sys=0';
	}

	$sqlCount = "SELECT count(*) AS total FROM tblparameters WHERE 1=1 $condition";
	$num_row = 0;
	$resultCount = DB_query($sqlCount,$db);
	$num_row =	DB_fetch_array($resultCount);
	$data .= ", 'results': ".$num_row['total'];
	$sqlConfig = "SELECT * FROM tblparameters WHERE confname LIKE '%".$configName."%' $condition ORDER BY confname";
	$resultConfig = DB_query($sqlConfig, $db);
	$num_row =	DB_num_rows($resultConfig);
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($resultConfig)){

		for($count = 0; $count < strlen($row['confvalue']); $count++) {
			if($row['confvalue'][$count] == '\'') {
				$row['confvalue'][$count] = ' ';
			}
		}
		$appliedDate = ($row['applieddate'] == '') ? '0000-00-00' : $row['applieddate'];
		$data .= sprintf("{'id': '%s', 'confname': '%s', 'confvalue': '%s', 'comment': '%s', 'applieddate': '%s'},",
			$row['confid'],
			$row['confname'],
			$row['confvalue'],
			$row['comment'],
			$appliedDate);
	}
	$data .= "]";
	$data .="}";

	echo $data;

} else if($action == 'insert') {

	$date = date('Y-m-d');
	$sqlInsert = "INSERT INTO tblparameters(confname, confvalue, comment, applieddate) VALUES ('NewConfigName', 'NewConfigValue', '', '$date')";
	$resultInsert = DB_query($sqlInsert,$db);
	$id = DB_Last_Insert_ID($db, 'tblconfig', 'confid');
	if($resultInsert) {
		echo "{success:true, id: $id,";
	}
	else {
		echo '{success:false, msg:';
	}
	echo 'sql:"'.$sqlInsert.'"}';

} else if($action == 'update') {

	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];

	$sqlUpdate = "UPDATE tblparameters SET ".$_REQUEST['field']." = '".$value."' WHERE confid = '".$_REQUEST['id']."'";
	$resultUpdate = DB_query($sqlUpdate,$db);

	if($resultUpdate) {
		if($_REQUEST['field'] == 'confname')
			echo "{success:true,id:'".$_REQUEST['value']."', msg: ".json_encode($sqlUpdate)."}";
		else
			echo "{success:true,id:'".$_REQUEST['id']."', msg: ".json_encode($sqlUpdate)."}";
	}
	else
		echo '{success:false, msg: '. $sqlUpdate. '}';

} else if($action == 'delete') {

	$sqlDelete = "DELETE FROM tblparameters WHERE confid = '".$_REQUEST['id']."'";
	$resultDelete = DB_query($sqlDelete, $db);
	if($resultDelete)
		echo '{success:true}';
	else
		echo '{success: fail}';

}
?>