<?php

$pageSecurity = 1;
include_once('includes/session.inc');

$field_id = 'overtimelistid';
$field_list = array('userid', 'otdate', 'realname', 'overtimeearly', 'overtimeearlytypeid', 'overtimelate', 'overtimelatetypeid', 'fromdatetime', 'todatetime', 'approved');

$action 	= (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$fromdate	= isset($_REQUEST['fromdate'])?($_REQUEST['fromdate']):'';
$todate		= isset($_REQUEST['todate'])?($_REQUEST['todate']):'';
$userid		= isset($_REQUEST['userid'])?($_REQUEST['userid']):'';

if ($action == 'GetSalPer'){

	$data = "{success:true";

	$sql = 	" SELECT * " .
			" FROM tblsalaryperiods";
	$result = DB_query($sql,$db);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'salaryperiodid': %d, 'salaryperiodname': '%s', 'fromdate': '%s', 'todate': '%s'},"
		, $row['salaryperiodid'],
		$row['salaryperiodname'],
		$row['fromdate'],
		$row['todate']);
	}
	if($result){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';

	$data .= '}';
	echo $data;
}elseif($action == 'GetLeaveTime'){

	$data = "{success:true";

	$sql = 	" SELECT tblleavetypes.leavetypeid, tblleavetypes.leavetype" .
			" FROM tblleavetypes";
	$result = DB_query($sql,$db);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'leavetypeid': %d, 'leavetype': '%s'},",
		$row['leavetypeid'],
		$row['leavetype']);
	}
	if($result){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';

	$data .= '}';
	echo $data;
} elseif ($action == 'Find') {

	$data = "{success:true";

	if($userid != '')
	$sql = 	" SELECT tbluserleaves.*, tblusers.realname as fullname" .
				" FROM tbluserleaves, tblusers".
				" WHERE ((tbluserleaves.leavedate>='$fromdate' AND tbluserleaves.leavedate<='$todate') OR tbluserleaves.leavedate ='0000-00-00')".
				" AND tbluserleaves.userid=tblusers.userid ".
				" AND tbluserleaves.userid='$userid'".
				" ORDER BY tbluserleaves.leavedate";
	else
	$sql = 	" SELECT tbluserleaves.*, tblusers.realname as fullname" .
				" FROM tbluserleaves, tblusers".
				" WHERE ((tbluserleaves.leavedate>='$fromdate' AND tbluserleaves.leavedate<='$todate') OR tbluserleaves.leavedate ='0000-00-00')".
				" AND tbluserleaves.userid=tblusers.userid ".
				" ORDER BY tbluserleaves.leavedate";

	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	if ($result)
	DB_free_result($result);

	$limit = isset($_REQUEST['limit']) ? $_REQUEST['limit'] : 15;
	$start = isset($_REQUEST['start']) ? $_REQUEST['start'] : 0;

	$sql .= " limit $start, $limit";
	$result = DB_query($sql,$db);

	$data .= ", 'results': $num_row";
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$sqlSal = " SELECT salaryperiodname FROM tblsalaryperiods WHERE tblsalaryperiods.fromdate<='".$row['leavedate']."' AND tblsalaryperiods.todate>='".$row['leavedate']."'";
		$resultSal = DB_query($sqlSal,$db);
		$rowSal = DB_fetch_array($resultSal);
		$salPer = isset($rowSal['salaryperiodname'])?$rowSal['salaryperiodname']:'';
		$data .= sprintf("{ 'userleaveid': %d,'userid': %d,'realname': '%s' ,'salaryperiodname': '%s', 'leavedate': '%s', 'leavetypeid': '%s', 'leavefrom': '%s', 'leaveto': '%s', 'leaveamount': %d},"
		, $row['userleaveid'],
		$row['userid'],
		$row['fullname'],
		$salPer,
		$row['leavedate'],
		$row['leavetypeid'],
		$row['leavefrom'],
		$row['leaveto'],
		$row['leaveamount']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';

	$data .= ', sql: '.json_encode($sql).'}';
	echo $data;

}elseif($action == 'delete'){

	$sql = "DELETE FROM tbluserleaves WHERE userleaveid = ".$_REQUEST['id'];

	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: "false", msg:"'. $sql. '"}';
	}else{
		echo '{success:"true", msg: "'. $sql. '"}';
	}
}elseif($action == 'update'){

	$table_name = 'tbluserleaves';
	$field_id 	= 'userleaveid';

	if($_REQUEST['field']=='leavedate'){
		$sql = 	" SELECT count(*) total FROM tbluserleaves".
				" WHERE userid = '$userid' AND leavedate = '".$_REQUEST['value']."'";
		$result = DB_query($sql,$db);

		if($result && $row = DB_fetch_array($result)){
			if(Num($row['total']) > 0){
				echo "{success:false, msg: 'Duplicate leavedate on ".ConvertSQLDateToUserDate($_REQUEST['value']).". Please refresh to see that record'}";
				exit;
			}
		}
	}

	$sql = 	"UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['userleaveid'];

	$result = DB_query($sql,$db);

	if(!$result){
		echo '{success:'. $sql. '}';
	}else{
		echo "{success:true, msg: ".json_encode($sql)."}";
	}
}elseif($action == 'insert'){

	//Check user exist
	$sql = "SELECT realname FROM tblusers WHERE userid=$userid";
	$result = DB_query($sql,$db);
	
	if(DB_num_rows($result)==0){
		echo "{success:false, msg: 'Employee ID does not exist!'}";
		exit;
	};
	$row = DB_fetch_array($result);

	$sql = 	" SELECT count(*) total FROM tbluserleaves".
				" WHERE userid = '$userid' AND leavedate = '0000-00-00'";
	$result = DB_query($sql,$db);

	if($result && $rowld = DB_fetch_array($result)){
		if(Num($rowld['total']) > 0){
			echo "{success:false, msg: 'Must edit Leave Date before add new'}";
			exit;
		}
	}
	
	$sql = 	" INSERT INTO tbluserleaves(userid, realname, leavetypeid,leaveamount) ".
			" VALUES('$userid', '".$row['realname']."', 1, 8)";

	$result = DB_query($sql,$db);

	if($result){
		$userleaveid = DB_Last_Insert_ID($db, 'tbluserleaves', '');
	
		echo "{success:true,id:'$userleaveid', realname:'".$row['realname']."'}";
	}

	else
		echo "{success:false, msg: \"$sql\"}";

}

?>
