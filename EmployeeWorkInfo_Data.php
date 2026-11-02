<?php
$pageSecurity = 15;
include_once('includes/session.inc');
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$field = isset($_REQUEST['combogroup'])? $_REQUEST['combogroup'] : '';

if ($field != ''){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tblgroups.*" .
			" FROM tblgroups ORDER BY groupname";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'group_name': '%s' },"
	 					, $row['groupid'], 
	 					$row['groupname']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
	exit();
}

elseif($action == 'get'){

	$data = "{success:true";
		 	
	$sql = 	" SELECT tblgrouphistory.*, tblgroups.groupname " .
			" FROM tblgrouphistory, tblgroups ".
			" WHERE tblgrouphistory.groupid=tblgroups.groupid AND tblgrouphistory.userid='$employeeID'".
			" ORDER BY fromdate DESC";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";
	
	while($row = DB_fetch_array($result))
	{
	 	$data .= sprintf("{ 'id': %d, 'groupid': '%s', 'groupname': '%s', 'fromdate': '%s', 'todate': '%s' },"
	 					, $row['grouphistoryid'], 
	 					$row['groupid'],
	 					$row['groupname'], 
	 					$row['fromdate'], 
	 					$row['todate']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
}

elseif($action == 'update'){
	
	$table_name = 'tblgrouphistory';
	$field_id = 'grouphistoryid';

	$sql = "UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);

	$sqlUpdateUser = "UPDATE tblusers SET groupid = (SELECT groupid FROM tblgrouphistory WHERE userid = '".$_REQUEST['EmployeeID']."' ORDER BY todate DESC LIMIT 0,1) WHERE userid = '".$_REQUEST['EmployeeID']."'";
	$resultUpdateUser = DB_query($sqlUpdateUser, $db);

	if(!$result){
		echo '{success:false}';
	}else{
		echo '{success:true, msg: "'.$sql.'"}';
	}

}

elseif($action == 'insert'){
	$table_name = 'tblgrouphistory';
	
	$sqlTMP = "UPDATE tblusers SET groupid=1 WHERE userid='$employeeID'";
	$result = DB_query($sqlTMP,$db);
	
	$sql = "INSERT INTO tblgrouphistory(userid, groupid, fromdate, todate) VALUES('".$employeeID."','1', '0000-00-00', '0000-00-00')";
	$result = DB_query($sql,$db);

	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, 'grouphistoryid').'}';
	else
		echo '{success:false, msg: '. $sql. '}';
}
elseif($action == 'delete'){

	$sql = "DELETE FROM tblgrouphistory WHERE grouphistoryid = ".$_REQUEST['id'];
	DB_query($sql,$db);
	
	$sqlTMP = "SELECT grouphistoryid,fromdate FROM tblgrouphistory WHERE userid='$employeeID' ORDER BY todate DESC LIMIT 0,1";
	$resultTMP = DB_query($sqlTMP,$db);
	$rowTMP = DB_fetch_array($resultTMP);
	$fromDate = $rowTMP['fromdate'];
	
	$groupHistoryID = $rowTMP['grouphistoryid'];
	
	$sqlTMP = "UPDATE tblgrouphistory SET todate='9999/12/31' WHERE grouphistoryid=$groupHistoryID";
	DB_query($sqlTMP,$db);
	
	$sqlTMP = " SELECT groupid FROM tblgrouphistory WHERE grouphistoryid=$groupHistoryID";
	$resultTMP = DB_query($sqlTMP,$db);
	$rowTMP = DB_fetch_array($resultTMP);
	
	$groupid = $rowTMP['groupid'];
	
	$sqlTMP = "UPDATE tblusers SET groupid=$groupid WHERE userid='$employeeID'";
	$result = DB_query($sqlTMP,$db);
	
	$toDate = '9999/12/31';
	$sqlGet = "SELECT * FROM tblschedules WHERE groupid = ".$groupid." AND scheduledate BETWEEN '$fromDate' AND '$toDate'";

	$resultGet = DB_query($sqlGet,$db);
	while($rows = DB_fetch_array($resultGet)) {
		
		$date = $rows['scheduledate'];
		
		if(!getLocked($_REQUEST['EmployeeID'], $date, $db)){
		
			$shiftid = $rows['shiftid'];
			$dateArray = explode('-', $date); // PHP 8: split() was removed
			$day = Num($dateArray[2]) + 0;
			$month = Num($dateArray[1]) + 0;
			$year = $dateArray[0];
			if(Num($day) >= 16 && Num($day) <=31){
				$monthTMP = Num($month) + 1;
				if(Num($monthTMP) == 13){
					$monthTMP = 1;
					$yearTMP = $year ++;
				}else{
					$yearTMP = $year;
				}
			}else{
				$monthTMP = $month;
				$yearTMP = $year;
			}
			if(Num($day) < 10){
				$d = 'd0'.$day;
			}else{
				$d = 'd'.$day;
			}
			
			$sqlCheckExist = "SELECT count(*) AS total FROM tblshiftkeys WHERE userid = '".$_REQUEST['EmployeeID']."' AND ofyear = $yearTMP AND ofmonth = $monthTMP";
			$resultCheckExist = DB_query($sqlCheckExist, $db);
			$rowCheckExist = DB_fetch_array($resultCheckExist);
			if(Num($rowCheckExist['total']) != 0){
				$sql = "UPDATE tblshiftkeys SET $d = $shiftid WHERE userid = '".$_REQUEST['EmployeeID']."' AND ofyear = $yearTMP AND ofmonth = $monthTMP";
			}else{
				$sql = "INSERT INTO tblshiftkeys(userid, $d, ofyear, ofmonth) VALUES ('".$_REQUEST['EmployeeID']."', $shiftid, $yearTMP, $monthTMP)";
			}
			DB_query($sql,$db);
			
			NIDEC_GetOTByDefault($_REQUEST['EmployeeID'], $shiftid, $date);
		}
	}
		
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sqlGet}";
	}
}

?>
