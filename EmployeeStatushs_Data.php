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
				addslashes($row['note']));
		}

		$data = substr($data, 0, strlen($data) -1);
		$data .= ']}';
		echo $data;

	}else{

		$data = "{success:true, 'results': 0, 'rows': []}";
		echo $data;

	}

}elseif($action == 'update'){

	$id = isset($_REQUEST['id'])?$_REQUEST['id']:'';
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];

	$sql = "UPDATE tbluserstatushistory SET $field='$value' WHERE userstatushistoryid ='$id'; ";
	DB_query($sql, $db);

	if($field == 'userstatusid' || $field == 'ondate'){

		$sqlSelect = "SELECT * FROM tbluserstatushistory WHERE userstatushistoryid=".$id;
		$resultSelect = DB_query($sqlSelect, $db);
		$rowSelect = DB_fetch_array($resultSelect);

		if($rowSelect){
			$userId = $rowSelect['userid'];
			$sqlLatest = "SELECT * FROM tbluserstatushistory WHERE userid='$userId' ORDER BY ondate DESC, userstatushistoryid DESC LIMIT 1";
			$resLatest = DB_query($sqlLatest, $db);
			$rowLatest = DB_fetch_array($resLatest);
			if($rowLatest){
				$latestDate = $rowLatest['ondate'];
				$latestStatusId = $rowLatest['userstatusid'];
				if(Num($latestStatusId) == Num($TERMINATE_STATUS_ID)){
					$sql = "UPDATE tblusers SET terminatedate='$latestDate', userstatusid='$latestStatusId' WHERE userid='$userId'";
					DB_query($sql, $db);
				}else{
					$sql = "UPDATE tblusers SET terminatedate='0000-00-00', userstatusid='$latestStatusId' WHERE userid='$userId'";
					DB_query($sql, $db);
				}
			}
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
	$sqlSelect = "SELECT userid FROM tbluserstatushistory WHERE userstatushistoryid='$id'";
	$resSelect = DB_query($sqlSelect, $db);
	$rowSelect = DB_fetch_array($resSelect);
	$userId = $rowSelect ? $rowSelect['userid'] : '';

	$sql = "DELETE FROM tbluserstatushistory WHERE userstatushistoryid='$id' ";

	$result = DB_query($sql,$db);

	if($result && $userId != ''){
		$sqlLatest = "SELECT * FROM tbluserstatushistory WHERE userid='$userId' ORDER BY ondate DESC, userstatushistoryid DESC LIMIT 1";
		$resLatest = DB_query($sqlLatest, $db);
		$rowLatest = DB_fetch_array($resLatest);
		if($rowLatest && Num($rowLatest['userstatusid']) == Num($TERMINATE_STATUS_ID)){
			DB_query("UPDATE tblusers SET terminatedate='".$rowLatest['ondate']."', userstatusid='".$rowLatest['userstatusid']."' WHERE userid='$userId'", $db);
		}else{
			$newStatus = $rowLatest ? $rowLatest['userstatusid'] : $WORKING_STATUS_ID;
			DB_query("UPDATE tblusers SET terminatedate='0000-00-00', userstatusid='$newStatus' WHERE userid='$userId'", $db);
		}
	}

	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
	}else{
		echo '{success:true, msg: '. json_encode($sql). '}';
	}

}

?>