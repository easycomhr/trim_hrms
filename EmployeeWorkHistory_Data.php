<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';

//Get data
if($action == 'get'){
	$data = "{success:true";
	//Get work history 	
	$sql = " SELECT * " .
			" FROM tbluserworkinghistory ".
			" WHERE userid='".$employeeID."'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);

	
	$data .= ", 'rows': [";
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'companyname': '%s', 'companyaddress': '%s', 'position': '%s', 'lastsalary': %d, 'workfrom': '%s', 'workto': '%s', 'reasontoretire': '%s' },"
	 					, $row['userworkinghistoryid'], 
	 					$row['companyname'], 
	 					$row['companyaddress'], 
	 					$row['position'],
	 					$row['lastsalary'], 
	 					$row['workfrom'], 
	 					$row['workto'], 
	 					$row['reasontoretire']);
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
	$table_name = 'tbluserworkinghistory';
	$field_id = 'userworkinghistoryid';
	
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

		$table_name = 'tbluserworkinghistory';
		$sql = "INSERT INTO tbluserworkinghistory(userid, companyname, companyaddress, position, lastsalary, workfrom, workto, reasontoretire) VALUES('".$employeeID."','', '', '', 0, '0000-00-00', '0000-00-00', '')";
	
	if($table_name != '')
		$result = DB_query($sql,$db);
	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, '').'}';
	else
		echo '{success:false, msg: '. json_encode($sql). '}';
}
//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tbluserworkinghistory WHERE userworkinghistoryid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}

?>
