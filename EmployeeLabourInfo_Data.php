<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$updateProb = isset($_REQUEST['UpdateProb']) ? $_REQUEST['UpdateProb'] : '';
$getProb = isset($_REQUEST['GetProb']) ? $_REQUEST['GetProb'] : '';
if ($getProb != ''){
	$data = "{success:true";
		 	
	$sql = 	" SELECT * FROM tblusers WHERE userid='$employeeID'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$sql = "SELECT insurancenumber, healthcareinsurancenumber FROM tbluserinsurances WHERE userinsuranceid = (SELECT MAX(userinsuranceid) FROM tbluserinsurances WHERE userid='$employeeID')";
	$resultInsurance = DB_query($sql, $db);
	$rowInsurance = DB_fetch_array($resultInsurance);
	DB_free_result($resultInsurance);
	$insuranceNo = $rowInsurance['insurancenumber'];
	$healthNo = $rowInsurance['healthcareinsurancenumber'];
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result)) 
	{
		
	 	$data .= sprintf("{ 'id': %d, 'probationstart': '%s', 'probationend': '%s','insurancenumber': '%s', 'healthcareinsurancenumber': '%s'},"
	 					, $row['userid'], 
	 					$row['probationstart'],
	 					$row['probationend'],
	 					$insuranceNo,
	 					$healthNo);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
}
elseif ($updateProb != ''){
	
	$probationstart = $_REQUEST['probationstart'];
	$probationend = $_REQUEST['probationend'];
	$socialnumber = $_REQUEST['socialnumber'];
	$healthnumber = $_REQUEST['healthnumber'];
	
	$table_name = 'tblusers';
	$field_id = 'userid';
	
	$sql = " UPDATE tblusers Set hiredate='".$probationstart."' WHERE userid='$employeeID'";
	DB_query($sql,$db);
	
	$sql = "SELECT MAX(userinsuranceid) userinsuranceid FROM tbluserinsurances WHERE userid='$employeeID'";
	$resultMaxInsID = DB_query($sql, $db);
	$rowMaxInsID = DB_fetch_array($resultMaxInsID);
	DB_free_result($resultMaxInsID);
	$insuraceID = isset($rowMaxInsID['userinsuranceid']) && $rowMaxInsID['userinsuranceid'] != '' ? $rowMaxInsID['userinsuranceid'] : 0; 
	
	if(Num($insuraceID) != 0){
		$sql = "UPDATE tbluserinsurances SET insurancenumber='$socialnumber', healthcareinsurancenumber='$healthnumber' WHERE userinsuranceid=$insuraceID";
		DB_query($sql, $db);
	}elseif($socialnumber != '' || $healthnumber != ''){
		$sql = "INSERT INTO tbluserinsurances(userid,insurancenumber,healthcareinsurancenumber) VALUES('$employeeID','$socialnumber','$healthnumber')";
	}
	$sql = "UPDATE $table_name SET probationstart = '".$probationstart."', probationend = '".$probationend."', insurancenumber = '".$socialnumber."', healthcareinsurancenumber = '".$healthnumber."' WHERE $field_id = '".$employeeID."'";
	$result = DB_query($sql,$db);

	
	if(!$result){
		echo '{success:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}
}
//Get data
elseif($action == 'get'){

	$data = "{success:true";
		 	
	$sql = 	" SELECT * FROM tbllabourcontracts WHERE userid='$employeeID'";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result)) 
	{
	 	$data .= sprintf("{ 'id': %d, 'contractno': '%s', 'workingterm': '%s','contractstartday': '%s', 'contractendday': '%s'},"
	 					, $row['labourcontractid'], 
	 					$row['contractno'],
	 					$row['workingterm'],
	 					$row['contractstartday'],
	 					$row['contractendday']);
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

	$table_name = 'tbllabourcontracts';
	$field_id = 'labourcontractid';

	$sql = "UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	if($table_name != '')
		$result = DB_query($sql,$db);
	else
		$result = false;
	
	if(!$result){
		echo '{success:'. $sql. '}';
	}else{
		echo "{success:true, msg: ".$sql."}";
	}
}
//insert new data
elseif($action == 'insert'){
	$sql = "INSERT INTO tbllabourcontracts(userid, contractno, workingterm, contractstartday, contractendday) VALUES('".$employeeID."','','', '$TO_DAY', '')";
	$result = DB_query($sql,$db);

	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tbllabourcontracts', '').'}';
	else
		echo '{success:false, msg: '. $sql. '}';
}
//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tbllabourcontracts WHERE labourcontractid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}
}elseif($action == 'update_ext'){

	$curDate = date('Y-m-d');
	$probationstart = $_REQUEST['probationstart'];
	$probationend = $_REQUEST['probationend'];
	$socialnumber = $_REQUEST['socialnumber'];
	$healthnumber = $_REQUEST['healthnumber'];

	$table_name = 'tblusers';
	$field_id = 'userid';

	$sql = "UPDATE $table_name SET probationstart = '".$probationstart."'";
	if($probationend){
		$sql .= ", probationend='".$probationend."'";
	}
	$sql .= ", insurancenumber='".$socialnumber."'";
	$sql .= ", healthcareinsurancenumber='".$healthnumber."'";

	$sql .= " WHERE $field_id = '".$employeeID."'";
	
	$result = DB_query($sql,$db);
	if($result){

		$sqlDate = "SELECT * FROM tbluserinsurances WHERE userid='$userId' ORDER BY sidate DESC LIMIT 0,1";
		$resultDate = DB_query($sqlDate, $db);

		if(DB_num_rows($resultDate) == 0){
			$rowDate = DB_fetch_array($resultDate);
			$fieldId = $rowDate['userinsuranceid'];
			$sql = "UPDATE tbluserinsurances SET insurancenumber='$socialnumber', healthcareinsurancenumber='$healthnumber' ".
				"WHERE userinsuranceid='$fieldId'";

			DB_query($sql, $db);
		}else{
			$sql = "INSERT INTO tbluserinsurances(userid, sidate, insurancenumber, healthcareinsurancenumber) ".
				"VALUES('".$_REQUEST['userid']."', '$curDate', '$socialnumber', '$healthnumber')";
			$result = DB_query($sql, $db);
		}

		echo '{success: true, msg:'. json_encode($sql) . '}';
	}else{
		echo '{success: false, msg:'. json_encode($sql) . '}';
	}
}

?>
