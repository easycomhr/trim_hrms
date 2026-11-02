<?php
include_once('includes/session.inc');
$type = (isset($_REQUEST['type'])) ? $_REQUEST['type'] : 'OT';
$translate = translate("'EMPLOYEE_ID','DOES_NOT_EXIST','DATE','IS_INVALID','PLEASE_REFRESH_TO_SEE_THAT_RECORD'",$_SESSION['language']);

$field_id = 'overtimelistid';
$field_list = array('userid', 'otdate', 'realname', 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime','shiftid', 'totalovertime', 'totalovertime_autocal', 'approved');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

if($action == 'get'){

	$flagColor = 'true';
	$data = "{success:true";
	$condition = BuildCondition();
	$sort = !isset($_REQUEST['sort'])? 'otdate' : $_REQUEST['sort'];
	$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] == 'ASC'))? 'DESC' : 'ASC';

	$totalApproveOT = 0;
	$totalBaseOT = 0;
	$totalCount = 0;

	$sql = " SELECT ot.*, us.realname, time(uh.fromdatetime) fromdatetime, time(uh.todatetime) todatetime, ".
		"getShiftKey(ot.userid, ot.otdate) shiftid ".
		" FROM tblovertimelist ot INNER JOIN tblusers us ON ot.userid = us.userid ".
		" LEFT JOIN tbluserworkhours uh ON us.userid = uh.userid and ot.otdate = uh.dateworked ". $condition;

	if ($sort != "") {
		$sql .= " ORDER BY ".$sort." ".$dir;
	}

	$result =  DB_query($sql,$db);
	$num_row = DB_num_rows($result);

	if(Num($num_row) > 0){
		$data .= ", 'rows': [";
		$result =  DB_query($sql,$db);
		while($row = DB_fetch_array($result)){
			$totalCount++;
			$totalApproveOT = Num($totalApproveOT) + Num($row['totalovertime']);
			$totalBaseOT = Num($totalBaseOT) + Num($row['totalovertime_autocal']);

			$data .= "{id:'". $row[$field_id] ."',";//primary key
			foreach($field_list as $field){
				$data .= $field . ":'" . addslashes($row[$field]). "',";
			}
			$data = substr($data, 0, strlen($data) -1);
			$data .= '},';
		}

		$data = substr($data, 0, strlen($data) -1);

		$data .= ']';
		$data .= ',msg:"' .addslashes($sql). '"';
		$data .= ",total_count: '".$totalCount."'";
		$data .= ",total_approve_ot: '".$totalApproveOT."'";
		$data .= ",total_base_ot: '".$totalBaseOT."'";
		$data .= '}';

	}else{

		$data .= ", 'rows': []";
		$data .= ",msg:" . json_encode($sql);
		$data .= '}';

	}
	echo $data;
	exit();

}elseif($action == 'update'){

	$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : 0;
	$otDate = isset($_REQUEST['otdate']) ? $_REQUEST['otdate'] : 0;
	$result = array();

	if($_REQUEST['field'] == 'otdate'){

		$otDate = $_REQUEST['value'];

		if(getLocked($_REQUEST['userid'],$otDate,$db)){
			echo "{success:false, msg: 'locked'}";
			return;
		}

		$sqlCheck = "SELECT * FROM tblovertimelist WHERE userid='$userid' AND otdate='$otDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if(DB_num_rows($resultCheck) > 0){
			echo "{success:false, msg: 'Trùng ngày Overtime'}";
			exit;
		}

	}

	$sqlWork = "SELECT userworkhourid, time(fromdatetime) fromdatetime ,time(todatetime) todatetime ,getShiftKey('$userid','$otDate') AS shiftid FROM tbluserworkhours WHERE userid='$userid' AND dateworked='$otDate'";
	$resultWork = DB_query($sqlWork,$db);
	$rowWork = DB_fetch_array($resultWork);

	$result['fromdatetime'] = $rowWork['fromdatetime'];
	$result['todatetime'] = $rowWork['todatetime'];
	$result['shiftid'] = $rowWork['shiftid'];

	$sql = "UPDATE tblovertimelist SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE " . $field_id . " = ".$_REQUEST['id'].';';
	$success = DB_query($sql,$db);

	$result['success'] = true;

	echo json_encode($result);

}elseif($action == 'insert'){

	$user_id = (isset($_REQUEST['user_id']) and ($_REQUEST['user_id'] != '')) ? $_REQUEST['user_id'] : '0';

	//Check user exist
	$sql = "SELECT realname FROM tblusers WHERE userid = '$user_id'";
	$result = DB_query($sql,$db);

	if($result && $row = DB_fetch_array($result)){
		$realname = $row['realname'];
	}else{
		echo "{success:false, msg: '".$translate['EMPLOYEE_ID']."' '".$translate['DOES_NOT_EXIST']."'}";
		exit;
	}

	$insertDate = "0000-00-00";

	$sql = "INSERT INTO tblovertimelist(userid, otdate, totalovertime, overtimeearlytypeid, totalovertime_autocal, overtimelatetypeid) VALUES('$user_id', '$insertDate' , 0, 1, 0, 1)";
	$success = DB_query($sql, $db);

	if($success){
		$result = array();
		$result['realname'] = $realname;
		$result['totalovertime'] = 0;
		$result['earlytypeid'] = 1;
		$result['timelate'] = 0;
		$result['latetypeid'] = 1;
		$result['overtimelistid'] = DB_Last_Insert_ID($db, 'tblovertimelist', 'overtimelistid');
		$result['ondate'] = $insertDate;
		$result['success'] = $success;

		echo json_encode($result);
	}else{
		echo "{success:false, msg: '".$translate['DATE']." ".date((isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y'),strtotime($insertDate))." ".$translate['IS_INVALID']." ".$translate['PLEASE_REFRESH_TO_SEE_THAT_RECORD']."'}";
		exit;
	}

}elseif($action == 'delete'){

	if(getLocked($_REQUEST['userid'],$_REQUEST['otdate'],$db)){
		echo "{success:false, msg: 'locked'}";
		return;
	}

	$id = (isset($_REQUEST['id']) and ($_REQUEST['id'] != '')) ? $_REQUEST['id'] : 0;
	$success = false;

	if(Num($id) !=0){

		$sql =	" DELETE FROM tblovertimelist WHERE overtimelistid =$id AND approved=0";
		$result = DB_query($sql, $db);

		$success = true;

		setLocked($_REQUEST['userid'],$_REQUEST['otdate'],true,$db);

	}
	echo "{success:$success}";

}elseif($action == 'approved'){

	$value = (isset($_REQUEST['value']) and ($_REQUEST['value'] != '')) ? $_REQUEST['value'] : 0;
	$sql = "UPDATE tblovertimelist SET approved=$value WHERE overtimelistid=".$_REQUEST['id'];
	DB_query($sql, $db);

	echo "{success: true'}";
}

function BuildCondition(){
		$where = " WHERE 0 = 0 ";
		
		if(isset($_REQUEST['department_id']) && Num($_REQUEST['department_id']) != 999){
			$where .= " AND us.departmentid = '". $_REQUEST['department_id']."'";
		}
		
		if(isset($_REQUEST['userid']) && $_REQUEST['userid'] != ''){
			$where .= " AND us.userid = '". $_REQUEST['userid']. "'";
		}
		
		if(isset($_REQUEST['fromdate']) && $_REQUEST['fromdate'] != ''){
			$where .= " AND ot.otdate >='". $_REQUEST['fromdate']. "'";
		}
		
		if(isset($_REQUEST['todate']) && $_REQUEST['todate'] != ''){
			$where .= " AND ot.otdate <= '". $_REQUEST['todate']. "'";
		}
		
		return $where;
	 }
?>
