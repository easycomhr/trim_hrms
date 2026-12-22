<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';

if($action == 'get'){
	
	$ofmonth = isset($_REQUEST['ofmonth']) ? $_REQUEST['ofmonth'] : date('m');
	$ofyear = isset($_REQUEST['ofyear']) ? $_REQUEST['ofyear'] : date('Y');
	$where = '';

	if ($ofyear != '')
		$where .= " AND YEAR(leavedate) = '".$ofyear."' ";
	if ($ofmonth != '')	
		$where .= " AND MONTH(leavedate) = '".$ofmonth."' ";

	$data = "{success:true";
		 	
	$sql = 	" SELECT ul.*, lt.leavetype FROM tbluserleaves ul ".
			" LEFT JOIN tblleavetypes lt ON lt.leavetypeid=ul.leavetypeid ".
			" WHERE ul.userid='$employeeID'".
			$where.
			" ORDER BY leavedate DESC";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'leavetypeid': '%s', 'leavedate': '%s', 'leavetype': '%s', 'leaveamount': '%s', 'comment': '%s', 'approved': '%s' },"
	 					, $row['userleaveid'], 
	 					$row['leavetypeid'],
	 					$row['leavedate'],
	 					$row['leavetype'],
	 					$row['leaveamount'],
	 					$row['comment'],
	 					$row['approved']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']}';
	echo $data;

}else if($action == 'update'){

	$sql = "UPDATE tbluserleaves SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE userleaveid = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);
	
	if(!$result){
		echo '{success:false, msg: '. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}

}else if($action == 'insert'){

	$onDate = date('Y-m-d');
	$annualLeaveId = isset($ANNUAL_LEAVE_ID) ? $ANNUAL_LEAVE_ID : (isset($ANNUAL_LEAVE_TYPE_ID) ? $ANNUAL_LEAVE_TYPE_ID : 1);
	$sql = "INSERT INTO tbluserleaves(userid, leavedate, leavetypeid, leaveamount) VALUES('".$employeeID."','$onDate', $annualLeaveId, 8)";
	$result = DB_query($sql,$db);

	if($result){
		echo '{success: true,id:'.DB_Last_Insert_ID($db, 'tbluserleaves', '').'}';
	}else{
		echo '{success: false, msg: '. json_encode($sql). '}';
	}

}
//delete data
elseif($action == 'delete'){

	$sql = "DELETE FROM tbluserleaves WHERE userleaveid = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);

	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success: true, msg: '. json_encode($sql). '}';
	}
}

?>
