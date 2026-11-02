<?php
$pageSecurity = 1;
include_once('includes/session.inc');

$store = isset($_REQUEST['store']) ? $_REQUEST['store'] : '';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$feild = isset($_REQUEST['comboskill']) ? $_REQUEST['comboskill'] : '';

if ($store == 'YES'){
	$data = "{success:true";
		 	
	$sql = 	" SELECT *" .
			" FROM tbldepartments".
			" ORDER BY departmentname";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf('{"departmentid": %d, "departmentname": "%s"},'
	 					, $row['departmentid'], 
	 					$row['departmentname']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
	$data .= '}';
	echo $data;
	exit();
}
?>