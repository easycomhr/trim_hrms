<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';

if($action == 'get'){

	$sql =  " SELECT * FROM  tbluserstatushistory ".
		" WHERE userid='$employeeID' ".
		" ORDER BY ondate DESC";
	$num_row = 0;
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);

	if(Num($num_row) > 0){

		$data = "{success:true";
		$data .= ", 'results': $num_row";
		$data .= ", 'rows': [";

		while($row = DB_fetch_array($result)){

			$data .= sprintf("{ 'id': %d, 'userstatusid': '%s', 'userstatusidold': '%s', 'ondate': '%s', 'note': '%s'  },"
				,$row['userstatushistoryid'],
				$row['userstatusid'],
				$row['userstatusidold'],
				$row['ondate'],
				$row['note']);
		}

		$data = substr($data, 0, strlen($data) -1);
		$data .= ']}';
		echo $data;

	}else{

		$data = "{success:false, 'rows': []}";
		echo $data;

	}

}elseif($action == 'update'){

	$id = isset($_REQUEST['id'])?$_REQUEST['id']:'';
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];

	$sql = "UPDATE tbluserstatushistory SET $field='$value' WHERE userstatushistoryid ='$id'; ";
	DB_query($sql, $db);

	if(($field == 'userstatusid' && $value == $TERMINATE_STATUS_ID) || $field == 'ondate'){

		$sqlSelect = "SELECT * FROM tbluserstatushistory WHERE userstatushistoryid=".$id;
		$resultSelect = DB_query($sqlSelect, $db);
		$rowSelect = DB_fetch_array($resultSelect);

		$userId = $rowSelect['userid'];
		$onDate = $rowSelect['ondate'];
		$statusId = $rowSelect['userstatusid'];

		if($statusId == $TERMINATE_STATUS_ID){
			$sql = "UPDATE  tblusers SET terminatedate='$onDate' WHERE userid='$userId'";
			DB_query($sql, $db);
		}
	}
	echo "{success:true}";

}elseif($action == 'insert'){

	$sqlUser = " SELECT COUNT(*) AS total FROM tblusers WHERE userid='$employeeID'";
	$resultUser = DB_query($sqlUser,$db);
	$rowUser = DB_fetch_array($resultUser);

	if(Num($rowUser['total']) > 0){

		$date = date('Y-m-d');

		$sql_check = "SELECT userstatusid FROM tbluserstatushistory WHERE userid='$employeeID' ORDER BY ondate DESC LIMIT 0,1 ";
		$result_check = DB_query($sql_check,$db);
		$row_check = DB_fetch_array($result_check);

		$statusid = isset($row_check['userstatusid']) ? $row_check['userstatusid'] : $WORKING_STATUS_ID;

		$sql = "INSERT INTO  tbluserstatushistory(`userstatusid`,`userstatusidold`,`userid`, `ondate`) ".
			"VALUES ($WORKING_STATUS_ID, $statusid, '$employeeID', '$date')";
		$result = DB_query($sql,$db);

		$lastID = DB_Last_Insert_ID($db, 'tbluserstatushistory', '');

		if($result){
			echo "{success:true, id:'$lastID', oldstatus:'$statusid'}";
		}else{
			echo '{success:false, msg: "'. $sql. '"}';
		}

	}else{
		echo '{success:false, msg: "Employee is not exists!"}';
	}

}else if($action == 'delete'){

	$id = isset($_REQUEST['id'])?$_REQUEST['id']:'';
	$sql = "DELETE FROM tbluserstatushistory WHERE userstatushistoryid='$id' ";

	$result = DB_query($sql,$db);

	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}

}

?>