<?php 
include_once('includes/session.inc');

$salaryMatrix = isset($_REQUEST['SalaryMatrix']) ? $_REQUEST['SalaryMatrix'] : '';
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$employeeName = isset($_REQUEST['EmployeeName']) ? $_REQUEST['EmployeeName'] : '';
$dept = isset($_REQUEST['dept']) ? $_REQUEST['dept'] : '';
$condition = '';
//Get data
if($action == 'get'){
	
	if ($dept != '')
		$condition .= " AND sh.userid IN (SELECT userid FROM tblusers WHERE departmentid =$dept)";
			
	if ($employeeID != ''){

		$sql =  "SELECT sh.*, us.realname, cast(sh.userid as SIGNED ) id FROM tblsalaryhistory sh ".
			"LEFT JOIN tblusers us ON us.userid = sh.userid  ".
			"WHERE sh.userid='$employeeID' ".$condition.
			"ORDER BY sh.applieddate DESC ";
		
	}else if($employeeName != ''){

		$sql =  "SELECT sh.*, us.realname, cast(sh.userid as SIGNED ) id FROM tblsalaryhistory sh ".
			"LEFT JOIN tblusers us ON us.userid = sh.userid  ".
			"INNER JOIN (SELECT MAX(applieddate) AS maxdate, userid FROM tblsalaryhistory GROUP BY userid) mx ON sh.applieddate = mx.maxdate AND sh.userid=mx.userid ".
			"WHERE us.realname LIKE '%$employeeName%' ".$condition.
			"ORDER BY sh.userid ASC ";

	}else{

		$sql =  "SELECT sh.*, us.realname, cast(sh.userid as SIGNED ) id FROM tblsalaryhistory sh ".
			"LEFT JOIN tblusers us ON us.userid = sh.userid  ".
			"INNER JOIN (SELECT MAX(applieddate) AS maxdate, userid FROM tblsalaryhistory GROUP BY userid) mx ON sh.applieddate = mx.maxdate AND sh.userid=mx.userid ".
			"WHERE 1=1 ".$condition.
			"ORDER BY sh.userid ASC ";

	}

	$result = DB_query($sql,$db);
	$num_row = DB_num_rows($result);
	$data = "{success:true";
	$data .= ", 'results': $num_row";
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'id': %d, 'userid': '%s','realname': '%s', 'applieddate': '%s', 'salary': '%s', 'h_insurance_included' : '%s', 's_insurance_included' : '%s', 'is_calc_ins' : '%s', basicSal: '%s'},"
			, $row['salaryhistoryid'],
			$row['userid'],
			addslashes($row['realname']),
			$row['applieddate'],
			$row['salary'],
			$row['h_insurance_included'],
			$row['s_insurance_included'],
			$row['is_calc_ins'],
			$row['salary']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= '],sql:'.json_encode($sql).'}';
	echo $data;

}elseif($action == 'update'){
	
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];
	$id = $_REQUEST['id'];
	
	$sql = "SELECT * FROM tblsalaryhistory WHERE salaryhistoryid=$id";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);
	DB_free_result($result);
	
	$userid = $row['userid'];
	$appliedDate = $row['applieddate'];
	$amount = $row['salary'];
	
	if($field == 'applieddate'){
		
		$sql = "SELECT COUNT(*) total FROM tblsalaryhistory WHERE userid='$userid' AND applieddate='$value'";
		$result = DB_query($sql, $db);
		$row = DB_fetch_array($result);
		DB_free_result($result);
		
		if(Num($row['total'])!=0){
			
			echo "{success: false, msg: 'Duplicate'}";
			
		}else{
			
			$sql = "UPDATE tblsalaryhistory SET applieddate='$value' WHERE salaryhistoryid=$id";
			DB_query($sql, $db);
			echo "{success: true, salary: $amount}";
		}
		
	}else{
		
		$sql = "UPDATE tblsalaryhistory SET `$field`='$value' WHERE salaryhistoryid=$id";
		DB_query($sql, $db);
		echo "{success: true, salary: $amount}";
	}
}
//insert new data
elseif($action == 'insert'){

	$today = date('Y-m-d');
	$sql = "INSERT INTO tblsalaryhistory(`userid`, `applieddate`,`salary`) VALUES('$employeeID','$today',0)";
	$result = DB_query($sql,$db);

	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tblsalaryhistory', '').'}';
	else
		echo '{success:false, msg: '. json_encode($sql). '}';

}
//delete data
elseif($action == 'delete'){

		$sql = "DELETE FROM tblsalaryhistory WHERE salaryhistoryid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	
	if(!$result){
		
		echo '{success: false, msg:'. json_encode($sql). '}';
		
	}else{
		
		echo '{success:true, msg: '. json_encode($sql). '}';
	}
	
}elseif($action == 'getIndex'){

		$sql = "SELECT DISTINCT salaryindex FROM tblsalarymatrixdetail";
		$result = DB_query($sql,$db);
		$num_row = DB_num_rows($result);
		$data = "{success:true";
		$data .= ", 'rows': [";

		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf("{ 'index': %d},"
		 					, $row['salaryindex']);
		}
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= '],sql:'.json_encode($sql).'}';
		//$data .= ", 'sql': '".$sql."'}";
		echo $data;

}elseif($action == 'getRank'){

		$sql = "SELECT DISTINCT salaryrank FROM tblsalarymatrixdetail";
		$result = DB_query($sql,$db);
		$num_row = DB_num_rows($result);
		$data = "{success:true";
		$data .= ", 'rows': [";

		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf("{ 'rank': %d},"
		 					, $row['salaryrank']);
		}
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= '],sql:'.json_encode($sql).'}';
		//$data .= ", 'sql': '".$sql."'}";
		echo $data;

}elseif($action == 'getpos'){

	$data = "{success:true";
	$data .= ", 'rows': [";
	$sql = "SELECT * FROM tblcompanypositions";
	$result = DB_query($sql, $db);
	$num_row = DB_num_rows($result);

	while($row = DB_fetch_array($result)){

		$data .= sprintf("{ 'id': %d, 'companyposition': '%s'},"
		 					, $row['companypositionid'],
		 					addslashes($row['companyposition']));
	}
	DB_free_result($result);
	if(Num($num_row) > 0){
		$data = substr($data, 0,  strlen($data)-1);
	}
	$data .= ']}';
	echo $data;

}elseif($action == 'getdept'){

	$data = "{success:true";
	$data .= ", 'rows': [";
	$sql = "SELECT * FROM tbldepartments WHERE departmentname<>'System Admin'";
	$result = DB_query($sql, $db);
	$num_row = DB_num_rows($result);

	while($row = DB_fetch_array($result)){

		$data .= sprintf("{ 'id': %d, 'departmentname': '%s'},"
		 					, $row['departmentid'],
		 					addslashes($row['departmentname']));
	}
	DB_free_result($result);
	if(Num($num_row) > 0){
		$data = substr($data, 0,  strlen($data)-1);
	}
	$data .= ']}';
	echo $data;
}

?>