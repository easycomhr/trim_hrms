<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$family = isset($_REQUEST['combofamily']) ? $_REQUEST['combofamily'] : '';


if ($family != ''){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tblfamilyrelations .*" .
			" FROM tblfamilyrelations ";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'familyrelation': '%s' },"
	 					, $row['familyrelationid'], 
	 					$row['familyrelation']);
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
		 	
	$sql = 	" SELECT tblfamilyinfo.*, tblfamilyrelations.familyrelation" .
			" FROM tblfamilyinfo, tblfamilyrelations".
			" WHERE tblfamilyinfo.familyrelationid=tblfamilyrelations.familyrelationid".
			" AND tblfamilyinfo.userid='$employeeID'";
	
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'familyrelationid': '%s', 'familyrelation': '%s','nameofrelatives': '%s', 'birthday': '%s', tax: %d, notes:'%s', taxcodeeffectivedate:'%s'},"
	 					, $row['familyinfoid'], 
	 					$row['familyrelationid'],
	 					$row['familyrelation'],
	 					$row['nameofrelatives'],
	 					$row['birthday'], 
	 					$row['tax'],
	 					$row['notes'],
	 					$row['taxcodeeffectivedate']);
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
	
	$table_name = 'tblfamilyinfo';
	$field_id = 'familyinfoid';
		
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

elseif($action == 'approved'){

	$table_name = 'tblfamilyinfo';
	$field_id = 'familyinfoid';
	$sql = "UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	$result = DB_query($sql, $db);

	echo "{success: true}";
}

//insert new data
elseif($action == 'insert'){
	
	$table_name = 'tblfamilyinfo';
	$sql = "INSERT INTO tblfamilyinfo(userid, familyrelationid, nameofrelatives, birthday, carrier, tax) VALUES('".$employeeID."','1', '','0000-00-00', '', 1)";
	
	if($table_name != '')
	
		$result = DB_query($sql,$db);
	
	if($result)
	
		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, '').', msg: '.json_encode($sql).'}';
	
	else
	
		echo '{success:false, msg: '. json_encode($sql). '}';
}
//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tblfamilyinfo WHERE familyinfoid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	
	if(!$result){
		
		echo '{success: false, msg:'. json_encode($sql). '}';
		
	}else{
		
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}

?>
