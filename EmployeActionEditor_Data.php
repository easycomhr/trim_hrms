<?php 
$pageSecurity = 1;
include_once('includes/session.inc');
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'empactions';
$employeeID = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$applicationresource = isset($_REQUEST['applicationresourceid']) ? $_REQUEST['applicationresourceid'] : '';

if($type == 'actions'){
	
	if($action == 'get'){
		
		$data = "{success:true, rows:[";
		$sql = "SELECT * FROM tblactions";
		
		$result = DB_query($sql, $db);
		while($row = DB_fetch_array($result)){
			
			$data .= sprintf("{ 'id': %d, 'name': '%s'},"
	 					, $row['actionid'], 
	 					$row['actionname']);
			
		}
		
		$data = substr($data, 0, strlen($data)-1);
		$data .= "]}";
		DB_free_result($result);
		
		echo $data;
	}
	
}elseif($type == 'resources'){
	
	if($action == 'get'){
		
		$data = "{success:true, rows:[";
		$sql = "SELECT * FROM tblapplicationresources ORDER BY applicationresource";
		
		$result = DB_query($sql, $db);
		while($row = DB_fetch_array($result)){
			$data .= sprintf("{ 'id': %d, 'name': '%s'},"
	 					, $row['applicationresourceid'], 
	 					$row['applicationresource']);
		}
		
		$data = substr($data, 0, strlen($data)-1);
		$data .= "]}";
		DB_free_result($result);
		
		echo $data;
		
	}
	
}else{
	
	if($action == 'get'){
		
		$data = "{success:true, rows:[";

		if($employeeID != ''){

			$cond = " WHERE epa.userid='$employeeID'";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='$employeeID'";

		}else if($applicationresource != ''){

			$cond = " WHERE epa.applicationresourceid='$applicationresource'";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions WHERE applicationresourceid='$applicationresource'";

		}else{

			$cond = " WHERE us.userstatusid <> 11 AND us.sys=0 AND epa.groupid=NULL";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions";

		}

		$resultCount = DB_query($sqlCount, $db);
		$rowCount = DB_fetch_array($resultCount);
		DB_free_result($resultCount);
		if(Num($rowCount['total'])==0){
			
			$data .= "]}";
			
		}else{

			$sql = "SELECT epa.employeeactionid, epa.userid, at.actionname, app.applicationresource, epa.comment, us.realname, cp.companyposition ".
				" FROM tblemployeeactions epa".
				" LEFT JOIN tblactions at ON epa.actionid=at.actionid".
				" LEFT JOIN tblusers us ON epa.userid = us.userid".
				" LEFT JOIN tblemployeepositions ep ON epa.userid = ep.userid ".
				" LEFT JOIN tblcompanypositions cp ON cp.companypositionid = ep.companypositionid ".
				" LEFT JOIN tblapplicationresources app ON epa.applicationresourceid=app.applicationresourceid".
				$cond.
				" ORDER BY epa.userid, applicationresource";

			$result = DB_query($sql, $db);
			while($row = DB_fetch_array($result)){
				
				$data .= sprintf("{ 'id': %d, 'userid': '%s', 'actionid': '%s', 'applicationresourceid': '%s', 'comment': '%s', 'realname': '%s','companyposition': '%s'},"
		 					, $row['employeeactionid'], 
		 					$row['userid'],
		 					$row['actionname'],
		 					$row['applicationresource'],
		 					$row['comment'],
		 					$row['realname'],
		 					$row['companyposition']);
				
			}
			
			$data = substr($data, 0, strlen($data)-1);
			$data .= "]}";
			DB_free_result($result);
		
		}
		
		echo $data;
	}elseif($action == 'find'){
		
		$data = "{success:true, rows:[";

		if($employeeID != ''){

			$cond = " WHERE epa.userid='$employeeID'";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='$employeeID'";

		}else if($applicationresource != ''){

			$cond = " WHERE epa.applicationresourceid='$applicationresource'";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions WHERE applicationresourceid='$applicationresource'";

		}else{

			$cond = " WHERE us.userstatusid <> 11 AND us.sys=0 AND epa.groupid=NULL";
			$sqlCount = "SELECT COUNT(*) total FROM tblemployeeactions";

		}

		$resultCount = DB_query($sqlCount, $db);
		$rowCount = DB_fetch_array($resultCount);
		DB_free_result($resultCount);
		if(Num($rowCount['total'])==0){
			
			$data .= "]}";
			
		}else{

			$sql = "SELECT epa.employeeactionid, epa.userid, at.actionname, app.applicationresource, epa.comment, us.realname, cp.companyposition ".
				" FROM tblemployeeactions epa".
				" LEFT JOIN tblactions at ON epa.actionid=at.actionid".
				" LEFT JOIN tblusers us ON epa.userid = us.userid".
				" LEFT JOIN tblemployeepositions ep ON epa.userid = ep.userid ".
				" LEFT JOIN tblcompanypositions cp ON cp.companypositionid = ep.companypositionid ".
				" LEFT JOIN tblapplicationresources app ON epa.applicationresourceid=app.applicationresourceid".
				$cond.
				" ORDER BY epa.userid, applicationresource";
			
			$result = DB_query($sql, $db);
			while($row = DB_fetch_array($result)){
				
				$data .= sprintf("{ 'id': %d, 'userid': '%s', 'actionid': '%s', 'applicationresourceid': '%s', 'comment': '%s', 'realname': '%s','companyposition': '%s'},"
		 					, $row['employeeactionid'], 
		 					$row['userid'],
		 					$row['actionname'],
		 					$row['applicationresource'],
		 					$row['comment'],
		 					$row['realname'],
		 					$row['companyposition']);
				
			}
			
			$data = substr($data, 0, strlen($data)-1);
			$data .= "]}";
			DB_free_result($result);
		}
		
		echo $data;
	}elseif($action == 'update'){

		$sqlGetDetails = "SELECT * FROM tblemployeeactions WHERE employeeactionid=".$_REQUEST['id'];
		$resultDetails = DB_query($sqlGetDetails, $db);
		$rowDetails = DB_fetch_array($resultDetails);
		DB_free_result($resultDetails);
		
		$userid = $rowDetails['userid'];
		$resourceId = $rowDetails['applicationresourceid'];
		
		if($_REQUEST['field'] == 'userid'){
			
			$sqlCheck = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='".$_REQUEST['value']."' AND applicationresourceid=$resourceId";
			$resultCheck = DB_query($sqlCheck, $db);
			$rowCheck = DB_fetch_array($resultCheck);
			DB_free_result($resultCheck);
			if(Num($rowCheck['total']) == 0){
				
				$sql = "UPDATE tblemployeeactions SET ".$_REQUEST['field']."='".$_REQUEST['value']."' WHERE employeeactionid=".$_REQUEST['id'];
				DB_query($sql, $db);
				echo '{success: true, sql: "'.$sql.'", msg: "success"}';
				
			}else{
				
				echo '{success: false, msg: "duplicate"}';
				
			}
			
		}elseif($_REQUEST['field'] == 'applicationresourceid'){
			
			$sqlCheck = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='$userid' AND applicationresourceid=".$_REQUEST['value'];
			$resultCheck = DB_query($sqlCheck, $db);
			$rowCheck = DB_fetch_array($resultCheck);
			DB_free_result($resultCheck);
			if(Num($rowCheck['total']) == 0){
				
				$sql = "UPDATE tblemployeeactions SET ".$_REQUEST['field']."='".$_REQUEST['value']."' WHERE employeeactionid=".$_REQUEST['id'];
				DB_query($sql, $db);
				echo '{success: true, sql: "'.$sql.'", msg: "success"}';
				
			}else{
				
				echo '{success: false, msg: "duplicate"}';
				
			}
			
		}else{
		
			$sql = "UPDATE tblemployeeactions SET ".$_REQUEST['field']."='".$_REQUEST['value']."' WHERE employeeactionid=".$_REQUEST['id'];
			DB_query($sql, $db);
			echo '{success: true, sql: "'.$sql.'"}';
			
		}
		
	}elseif($action == 'delete'){
		
		$sql = "DELETE FROM tblemployeeactions WHERE employeeactionid=".$_REQUEST['id'];
		DB_query($sql, $db);
		echo '{success: true, sql: "'.$sql.'"}';
		
	}elseif($action == 'insert'){
		
		$userid = $_REQUEST['userid'];
				
		$sqlCheckUser = "SELECT COUNT(*) AS total FROM tblusers WHERE userid='$userid' ";
		$resultCheckUser = DB_query($sqlCheckUser, $db);
		$rowCheckUser = DB_fetch_array($resultCheckUser);
		
		$sqluser = "SELECT realname FROM tblusers WHERE userid='$userid' ";
		$resultUser = DB_query($sqluser, $db);
		$rowUser = DB_fetch_array($resultUser);
		DB_free_result($resultCheckUser);
		if(Num($rowCheckUser['total']) == 0){
			
			echo "{success: false, msg: 'UserNotValid'}";
			
		}else{
			
			$sqlCheck = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='$userid' AND actionid IS NULL AND applicationresourceid IS NULL";
			$resultCheck = DB_query($sqlCheck, $db);
			$rowCheck = DB_fetch_array($resultCheck);
			DB_free_result($resultCheck);
			
			if(Num($rowCheck['total']) != 0){
				
				echo "{success: false, msg: 'Duplicate'}";
				
			}else{
												
				$realname = $rowUser['realname'];
				$sqlposid = "SELECT companypositionid FROM tblemployeepositions WHERE userid = '$userid'";
				$resultposid =  DB_query($sqlposid, $db);
				$rowposid = DB_fetch_array($resultposid);
				$companyposid = $rowposid['companypositionid'];
				DB_free_result($resultposid);
				
				$sqlpos = "SELECT companyposition FROM tblcompanypositions WHERE companypositionid = '$companyposid'";
				$resultpos =  DB_query($sqlpos, $db);
				$rowpos = DB_fetch_array($resultpos);
				$companypos = $rowpos['companyposition'];
				DB_free_result($resultpos);
								
				$sql = "INSERT INTO tblemployeeactions(userid) VALUES ('$userid')";
				DB_query($sql, $db);
				$insertid = DB_Last_Insert_ID($db, 'tblemployeeactions', 'employeeactionid');
				echo '{success: true, sql: "'.$sql.'", msg: "success", id: '.$insertid.',realname:"'.$realname.'",compos:"'.$companypos.'"}';
				
			}
			
		}
		
	}
	
}

?>