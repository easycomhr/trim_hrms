<?php
	
$pageSecurity = 15;
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$field = isset($_REQUEST['comboskill']) ? $_REQUEST['comboskill'] : '';

if ($field != ''){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tblskills.*" .
			" FROM tblskills";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'skill': '%s' },"
	 					, $row['skillid'], 
	 					$row['skill']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
	exit();
}
//Get data
elseif($action == 'get'){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tbluserskills.*, tblskills.skill " .
			" FROM tbluserskills, tblskills ".
			" WHERE tbluserskills.skillid=tblskills.skillid AND tbluserskills.userid='$employeeID'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'skillid': '%s', 'skill': '%s', 'note': '%s'},"
	 					, $row['userskillid'], 
	 					$row['skillid'],
	 					$row['skill'], 
	 					$row['note']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
}
//Updat current data
elseif($action == 'update'){

	$table_name = 'tbluserskills';
	$field_id = 'userskillid';

	$sql = "UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	if($table_name != '')
		$result = DB_query($sql,$db);
	else
		$result = false;
	
	if(!$result){
		echo '{success:false, msg: '. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}
//insert new data
elseif($action == 'insert'){
	$table_name = 'tbluserskills';
	$sql = "INSERT INTO tbluserskills(userid, skillid, note) VALUES('".$employeeID."','1', '')";
	
	if($table_name != '')
		$result = DB_query($sql,$db);
	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, '').'}';
	else
		echo '{success:false, msg: '. json_encode($sql). '}';
}
//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tbluserskills WHERE userskillid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}

?>
