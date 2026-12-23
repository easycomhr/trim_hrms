<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$qualification = isset($_REQUEST['comboqualification']) ? $_REQUEST['comboqualification'] : '';
$levelgrade = isset($_REQUEST['combolevelgrade']) ? $_REQUEST['combolevelgrade'] : '';

if ($qualification == 'qualificationname'){

	$data = "{success:true";
		 	
	$sql = 	" SELECT * FROM tblqualifications";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result)){
	 	$data .= sprintf('{ "id": %d, "qualification": "%s" },'
	 					, $row['qualificationid'], 
	 					$row['qualification']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
	exit();
}
elseif ($levelgrade == 'levelgradename'){

	$data = "{success:true";
		 	
	$sql = 	" SELECT * FROM tbllevelgrades";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result)){
	 	$data .= sprintf('{ "id": %d, "levelgrade": "%s" },'
	 					, $row['levelgradeid'], 
	 					$row['levelgrade']);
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
		 	
	$sql = 	" SELECT uq.*, q.qualification, lg.levelgrade " .
			" FROM tbluserqualifications uq LEFT JOIN tblqualifications q ON uq.qualificationid=q.qualificationid".
										"   LEFT JOIN tbllevelgrades lg ON uq.levelgradeid=lg.levelgradeid".
			" WHERE uq.userid='$employeeID'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf('{ "id": %d, "qualificationid": "%s", "qualification": "%s","levelgradeid": "%s", "levelgrade": "%s", "obtaineddate": "%s", "issued": "%s", "note": "%s" },'
	 					, $row['userqualificationid'], 
	 					$row['qualificationid'],
	 					$row['qualification'],
	 					$row['levelgradeid'],
	 					$row['levelgrade'], 
	 					$row['obtaineddate'], 
	 					$row['issued'],
	 					$row['note']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= '], sql: "'.$sql.'"';
		
	$data .= '}';
	echo $data;
}
//Updat current data
elseif($action == 'update'){

	$table_name = 'tbluserqualifications';
	$field_id = 'userqualificationid';

	$sql = 'UPDATE '.$table_name.' SET '.$_REQUEST['field'].' = "'.$_REQUEST['value'].'" WHERE '.$field_id.' = '.$_REQUEST['id'];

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

	$sql = 'INSERT INTO tbluserqualifications(userid, qualificationid, levelgradeid, obtaineddate, issued, note) VALUES("'.$employeeID.'","2", "1","'.date('Y-m-d').'", "","")';
	$result = DB_query($sql,$db);

	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tbluserqualifications', '').'}';
	else
		echo '{success:false, msg: '. json_encode($sql). '}';
}
//delete data
elseif($action == 'delete'){

	$sql = "DELETE FROM tbluserqualifications WHERE userqualificationid = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);

	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}

?>
