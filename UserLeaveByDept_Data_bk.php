<?php
include_once('includes/session.inc');

$field_id = 'userleaveid';
$field_list = array('userid', 'realname', 'register_date', 'leavedate', 'leaveamount', 'leavetypeid');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'userleave';
$translate = translate("'EMPLOYEE_ID','DOES_NOT_EXIST','ALREADY_EXIST'",$_SESSION['language']);

if($action == 'get'){

	if($type == 'userleave'){

		$data = "{success:true";
		$condition = BuildCondition();
		$sort = !isset($_REQUEST['sort'])? 'leavedate' : $_REQUEST['sort'];
		$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] == 'DESC'))? 'ASC' : 'DESC';

		$sql = 'SELECT ul.*, lt.leavetype, us.realname FROM tbluserleaves ul INNER JOIN tblusers us ON ul.userid = us.userid INNER JOIN tblleavetypes lt ON ul.leavetypeid = lt.leavetypeid'. $condition;
		$sql_count = 'SELECT count(*) total FROM tbluserleaves ul INNER JOIN tblusers us ON ul.userid = us.userid '. $condition;

		if ($sort != "") {
			$sql .= " ORDER BY ".$sort." ".$dir;
		}
		if(isset($_REQUEST['limit']))
			$limit = $_REQUEST['limit'];

		if(isset($_REQUEST['start']))
			$start = $_REQUEST['start'];

		if(isset($start) && isset($limit))

			$num_row = 0;
		$result =  DB_query($sql_count,$db);

		if(isset($result)){

			$row = DB_fetch_array($result);
			if(isset($row) && isset($row['total']))
				$num_row = $row['total'];
		}

		$data .= ", 'results': $num_row";

		$data .= ", 'rows': [";
		$result =  DB_query($sql,$db);

		while($row = DB_fetch_array($result)){
			$data .= "{id:". json_encode($row[$field_id]) .",";//primary key
			//loop through field list to get data
			foreach($field_list as $field){
				$data .= $field . ":" . json_encode($row[$field]). ",";
			}

			$approved = getapproved($row['userid'], $row['leavedate'], $db);
			$data .= "approved: '$approved',";
			$data = substr($data, 0, strlen($data) -1);
			$data .= '},';
		}
		if($num_row > 0){

			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= ']';
		$data .= ',msg:' .json_encode($sql);
		$data .= '}';

		echo $data;

	}elseif($type == 'leavetype'){

		$data = "{success:true";
		$data .= ", 'rows': [";

		$sql = "SELECT * FROM tblleavetypes ORDER BY leavetype";
		$result = DB_query($sql, $db);

		while($row = DB_fetch_array($result)){
			$data .= sprintf("{'id': %d, 'name': '%s'},",
				$row['leavetypeid'],
				$row['leavetype']);
		}
		DB_free_result($result);
		$data = substr($data, 0, strlen($data) -1);
		$data .= ']';
		$data .= '}';

		echo $data;
		exit();

	}elseif($type == 'department'){

		$data = "{success:true";
		$data .= ", 'rows': [";
		$data .= "{'id': '0', 'name': 'Department...'},";
		$data .= "{'id': '1', 'name': 'All'},";
		$sql = "SELECT * FROM tbldepartments WHERE sys=0 ORDER BY departmentname";
		$result = DB_query($sql, $db);

		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"id": %d, "name": "%s"},',
				$row['departmentid'],
				$row['departmentname']);
		}
		DB_free_result($result);
		$data = substr($data, 0, strlen($data) -1);
		$data .= ']';
		$data .= '}';
		echo $data;
		exit();

	}elseif($type == 'period'){

		$data = "{success:true";
		$data .= ", 'rows': [";
		$sql = "SELECT * FROM tblsalaryperiods";
		$result = DB_query($sql, $db);

		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"id": %d, "name": "%s", "fromdate": "%s", "todate": "%s"},',
				$row['salaryperiodid'],
				$row['salaryperiodname'],
				$row['fromdate'],
				$row['todate']);
		}
		DB_free_result($result);
		$data = substr($data, 0, strlen($data) -1);
		$data .= ']';
		$data .= '}';
		echo $data;
		exit();
	}

}elseif($action == 'update'){

	$sqlCheck = "SELECT * FROM tbluserleaves WHERE $field_id = ".$_REQUEST['id'];
	$resultCheck = DB_query($sqlCheck, $db);
	$rowCheck = DB_fetch_array($resultCheck);

	if($rowCheck['approved'] == 1){
		echo "{success: false, msg: 'locked'}";
	}

	$leaveDate = $rowCheck['leavedate'];

	if($_REQUEST['field'] == 'leavetypeid' && in_array($_REQUEST['value'], $ARR_LEAVE_LIMITED)){

		$leaveTypeId = $_REQUEST['value'];
		$tmp = explode("-", $leaveDate);

		$year = $tmp[0];
		$month = $tmp[1];
		$lastDay = getLastDayOfMonth($month, $year);

		$fromDate = "$year-$month-01";
		$toDate = "$year-$month-$lastDay";

		$sqlCheck = "SELECT COUNT(*) total FROM tblshiftdurationcheck ".
			"WHERE userid='$userid' AND violate_leave_id IN $VIOLATE_LEAVE_LIMITED AND iodate BETWEEN '$fromDate' AND '$toDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if($rowCheck['total'] > 0){
			echo "{success:false, msg: 'limited'}";
			exit;
		}

		$sqlCheck = "SELECT COUNT(*) total FROM tbluserleaves ".
			"WHERE userid='$userid' AND leavetypeid IN $LEAVE_LIMITED AND leavedate BETWEEN '$fromDate' AND '$toDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if($rowCheck['total'] > 0){
			echo "{success:false, msg: 'limited'}";
			exit;
		}

	}

	$sql = "UPDATE tbluserleaves SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE " . $field_id . " = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);

	if(!$result){
		echo "{success: false, msg:" . json_encode($sql) ."}";
	}else{
		echo "{success: true, msg:" . json_encode($sql) ."}";
	}
}elseif($action == 'insert'){

	$user_id = (isset($_REQUEST['user_id']) and ($_REQUEST['user_id'] != '')) ? $_REQUEST['user_id'] : '0';
	$today = '0000-00-00';
	$currentDate = date('Y-m-d');

	//Check user exist
	$sql = "SELECT count(*) AS total FROM tblusers WHERE userid = '$user_id'";
	$result = DB_query($sql,$db);

	if($result && $row = DB_fetch_array($result)){
		if($row['total'] == 0){
			echo "{success:false, msg: '".$translate['EMPLOYEE_ID']." ".$translate['DOES_NOT_EXIST']."'}";
			exit;
		}
	}

	$sql = "INSERT INTO tbluserleaves(userid, register_date, leavedate, leavetypeid, leaveamount) VALUES('$user_id', '$currentDate', '$today', 4, 8)";
	$result = DB_query($sql,$db);

	if($result){

		$userLeaveId = DB_Last_Insert_ID($db, 'tbluserleaves', '');
		$sql = "SELECT realname FROM tblusers WHERE userid = '$user_id'";
		$result1 = DB_query($sql,$db);
		$user_real_name = '';
		$row = DB_fetch_array($result1);

		if(isset($row) && isset($row['realname'])){
			$user_real_name = $row['realname'];
		}

		echo '{success: true,id:' . $userLeaveId . ', realname:'.json_encode($user_real_name).',leavedate:"'.$today.'", leavetypeid: 4}';

	}else{

		echo "{success:false, msg: ". json_encode($sql)."}";

	}

}elseif($action == 'delete'){

	$sqlCheck = "SELECT * FROM tbluserleaves WHERE $field_id = ".$_REQUEST['id'];
	$resultCheck = DB_query($sqlCheck, $db);
	$rowCheck = DB_fetch_array($resultCheck);

	if($rowCheck['approved'] == 1){
		echo "{success: false, msg: 'locked'}";
	}else{
		$sql = " DELETE FROM tbluserleaves WHERE userleaveid=".$_REQUEST['id'];
		DB_query($sql, $db);
	}

	echo "{success: true, msg:". json_encode($sql). "}";

}elseif($action == 'approved' || $action == 'approvedall'){

	$arrError = setapproved($_REQUEST['id'], $_REQUEST['value'], $db);

	if(count($arrError) > 0){

		$msg = "{success: false, ";

		foreach($arrError AS $key => $value){

			$msg .= "$key: [";

			foreach($value AS $v){
				$userName = $v['name'];
				$date = date('d/m/Y', strtotime($v['date']));

				$msg .= "{name:'$userName', date: '$date'},";
			}

			$msg = substr($msg, 0, strlen($msg) -1);
			$msg .= "],";

		}

		$msg = substr($msg, 0, strlen($msg) -1);
		$msg .= "}";
		echo $msg;
		exit;

	}

	echo "{success: true, msg: 'success'}";
	exit;

}

function getapproved($userID, $date, $db){

	$sql = "SELECT approved FROM tbluserleaves WHERE userid='$userID' AND leavedate = '$date'";
	$result = DB_query($sql,$db);
	$row = DB_fetch_array($result);

	if($result){
		DB_free_result($result);
	}

	return $row['approved'];
}

function setapproved($id, $approved, $db){

	global $ARR_ANNUAL_LEAVE_TYPE;
	global $ARR_UNCALC_MAX_LEAVE;
	$arrError = array();

	$sql = "SELECT ul.*, us.departmentid FROM tbluserleaves ul ".
		"LEFT JOIN tblusers us ON us.userid=ul.userid ".
		"WHERE ul.userleaveid IN ($id)";
	$result = DB_query($sql, $db);

	if($approved){

		while($row = DB_fetch_array($result)){

			$leaveId = $row['userleaveid'];
			$userId = $row['userid'];
			$deptId = $row['departmentid'];
			$applyDate = $row['leavedate'];
			$leaveTypeId = $row['leavetypeid'];
			$leaveAmount = $row['leaveamount'] == 8 ? 1 : 0.5;

			if(!in_array($leaveTypeId, $ARR_UNCALC_MAX_LEAVE)){
				$sqlDept = "SELECT COUNT(*) total FROM tblusers ".
					"WHERE departmentid=$deptId AND (terminatedate='0000-00-00' OR terminatedate>'$applyDate')";
				$resultDept = DB_query($sqlDept, $db);
				$rowDept = DB_fetch_array($resultDept);

				$countDept = $rowDept['total'];
				$maxLeave = 999;

				if($countDept <= 10){
					$maxLeave = 1;
				}else if($countDept <= 15){
					$maxLeave = 2;
				}else if($countDept <= 20){
					$maxLeave = 3;
				}else if($countDept <= 25){
					$maxLeave = 4;
				}else if($countDept <= 30){
					$maxLeave = 5;
				}else if($countDept <= 35){
					$maxLeave = 6;
				}else if($countDept <= 40){
					$maxLeave = 7;
				}

				$sqlCheck = "SELECT COUNT(userid) as total_leave FROM tbluserleaves ".
					"WHERE leavedate='$applyDate' AND approved=1 AND userid<>'$userId'";
				$resultCheck = DB_query($sqlCheck, $db);
				$rowCheck = DB_fetch_array($resultCheck);

				$currentLeave = $rowCheck['total_leave'];

				if($currentLeave > $maxLeave){
					$arrError['over_leave'][] = array('name' => $userId, 'date' => $applyDate);
				}
			}

			if(in_array($leaveTypeId, $ARR_ANNUAL_LEAVE_TYPE)){

				$sqlAnnual = "SELECT al.* , us.terminatedate FROM tblannualleaves al ".
					"INNER JOIN (SELECT MAX(ofyear) AS maxyear, userid FROM tblannualleaves GROUP BY userid) tmp ".
					"ON tmp.maxyear = al.ofyear AND tmp.userid = al.userid ".
					"LEFT JOIN tblusers us ON us.userid = al.userid ".
					"WHERE al.userid='$userId'";
				$resultAnnual = DB_query($sqlAnnual,$db);
				$rowAnnual = DB_fetch_array($resultAnnual);

				$ofYear = $rowAnnual['ofyear'];
				$annualRemain = $rowAnnual['annual_remain'] != '' ? $rowAnnual['annual_remain'] : 0;
				$basicRemain = $annualRemain;
				$annualLeave = $rowAnnual['annualleave'];
				$actualbalance = $rowAnnual['actualbalance'];
				$terminateDate = $rowAnnual['terminatedate'];

				$annualLeaveAdd = $leaveAmount;

				if($annualLeaveAdd > $annualRemain){
					$arrError['not_enough'][] = array('name' => $userId, 'date' => $applyDate);
					continue;
				}

				$annualLeave += $annualLeaveAdd;
				$annualRemain = $annualRemain - $annualLeaveAdd;

				if($terminateDate != '0000-00-00'){

					$actualbalance -= $annualLeaveAdd;

					$sqlUpdate = "UPDATE tblannualleaves SET ".
						"annualleave='$annualLeave', annual_remain='$annualRemain', actualbalance='$actualbalance', terminatedate='$terminateDate' ".
						"WHERE userid='$userId' AND ofyear='$ofYear'";

				}else{

					$sqlUpdate = "UPDATE tblannualleaves SET ".
						"annualleave='$annualLeave', annual_remain='$annualRemain' ".
						"WHERE userid='$userId' AND ofyear='$ofYear'";

				}

				DB_query($sqlUpdate, $db);
				writeAnnualLog($userId, $applyDate, 'Approve Leave', 'Deduct', $leaveId, $basicRemain, $annualLeaveAdd, $annualRemain);

			}

			$sql = "UPDATE tbluserleaves SET approved = 1 WHERE userid = '$userId' AND leavedate = '$applyDate'";
			DB_query($sql,$db);

			$sql = "UPDATE tbluserworkhours SET locked=1 WHERE userid='$userId' AND dateworked='$applyDate'";
			DB_query($sql,$db);

		}

	}else{

		while($row = DB_fetch_array($result)){

			$leaveId = $row['userleaveid'];
			$userId = $row['userid'];
			$applyDate = $row['leavedate'];
			$leaveTypeId = $row['leavetypeid'];
			$leaveAmount = $row['leaveamount'] == 8 ? 1 : 0.5;

			if(in_array($leaveTypeId, $ARR_ANNUAL_LEAVE_TYPE)){

				$sqlAnnual = "SELECT al.* , us.terminatedate FROM tblannualleaves al ".
					"INNER JOIN (SELECT MAX(ofyear) AS maxyear, userid FROM tblannualleaves GROUP BY userid) tmp ".
					"ON tmp.maxyear = al.ofyear AND tmp.userid = al.userid ".
					"LEFT JOIN tblusers us ON us.userid = al.userid ".
					"WHERE al.userid='$userId'";
				$resultAnnual = DB_query($sqlAnnual,$db);
				$rowAnnual = DB_fetch_array($resultAnnual);

				$ofYear = $rowAnnual['ofyear'];
				$annualRemain = $rowAnnual['annual_remain'] != '' ? $rowAnnual['annual_remain'] : 0;
				$basicRemain = $annualRemain;
				$annualLeave = $rowAnnual['annualleave'];
				$actualbalance = $rowAnnual['actualbalance'];
				$terminateDate = $rowAnnual['terminatedate'];

				$annualLeaveAdd = $leaveAmount;
				$annualLeave -= $annualLeaveAdd;
				$annualRemain += $annualLeaveAdd;

				if($terminateDate != '0000-00-00'){

					$actualbalance += $annualLeaveAdd;

					$sqlUpdate = "UPDATE tblannualleaves SET ".
						"annualleave='$annualLeave', annual_remain='$annualRemain', actualbalance='$actualbalance', terminatedate='$terminateDate' ".
						"WHERE userid='$userId' AND ofyear='$ofYear'";

				}else{

					$sqlUpdate = "UPDATE tblannualleaves SET ".
						"annualleave='$annualLeave', annual_remain='$annualRemain' ".
						"WHERE userid='$userId' AND ofyear='$ofYear'";

				}

				DB_query($sqlUpdate, $db);
				writeAnnualLog($userId, $applyDate, 'Un-approve Leave', 'Add', $leaveId, $basicRemain, $annualLeaveAdd, $annualRemain);

			}

			$sql = "UPDATE tbluserleaves SET approved = 0 WHERE userid = '$userId' AND leavedate = '$applyDate'";
			DB_query($sql,$db);

		}

	}

	return $arrError;
}

function BuildCondition(){

	$departmentId = $_REQUEST['departmentid'];
	$userId = $_REQUEST['userid'];
	$fromDate = $_REQUEST['fromdate'];
	$toDate = $_REQUEST['todate'];
	$where = " WHERE ul.leavedate BETWEEN '$fromDate' AND '$toDate' ";

	if($userId != ''){
		$where .= " AND ul.userid = '$userId'";
	}else if($departmentId != '' && $departmentId != 999){
		$where .= " AND us.departmentid = $departmentId";
	}

	return $where;
}

?>