<?php
	
$pageSecurity = 15;
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$education = isset($_REQUEST['comboeducation']) ? $_REQUEST['comboeducation'] : '';
$levelgrade = isset($_REQUEST['combolevelgrade']) ? $_REQUEST['combolevelgrade'] : '';

if ($education != ''){

	$data = "{success:true";
		 	
	$sql = 	" SELECT * FROM tbleducationtypes";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ', "rows": [';
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf('{ "id": %d, "educationtype": "%s" },'
	 					, $row['educationtypeid'], 
	 					$row['educationtype']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
	exit();
}
elseif ($levelgrade != ''){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tbllevelgrades.*" .
			" FROM tbllevelgrades";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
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
		 	
	$sql = 	" SELECT edh.*, et.educationtype, lg.levelgrade FROM tbleducationhistory edh ".
			" LEFT JOIN  tbleducationtypes et ON et.educationtypeid=edh.educationtypeid ".
			" LEFT JOIN  tbllevelgrades lg ON lg.levelgradeid=edh.levelgradeid ".
			" WHERE edh.userid='$employeeID'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf('{ "id": %d, "educationtypeid": "%s", "educationtype": "%s","levelgradeid": "%s", "levelgrade": "%s", "fromdate": "%s", "todate": "%s", "place": "%s"},'
	 					, $row['educationhistoryid'], 
	 					$row['educationtypeid'],
	 					$row['educationtype'],
	 					$row['levelgradeid'],
	 					$row['levelgrade'], 
	 					$row['fromdate'], 
	 					$row['todate'],
	 					$row['place']);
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

	$table_name = 'tbleducationhistory';
	$field_id = 'educationhistoryid';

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

	$table_name = 'tbleducationhistory';
	$sql = "INSERT INTO tbleducationhistory(userid, educationtypeid, levelgradeid, fromdate, todate, place) VALUES('".$employeeID."','1', '1','0000-00-00', '0000-00-00', '')";

	if($table_name != '')

	$result = DB_query($sql,$db);

	if($result)

		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, '').', msg: '.json_encode($sql).'}';

	else
	
		echo '{success:false, msg: '. json_encode($sql). '}';
}

//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tbleducationhistory WHERE educationhistoryid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
}

?>
