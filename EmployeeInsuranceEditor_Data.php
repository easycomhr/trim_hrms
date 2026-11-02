<?php
$action = $_REQUEST['action'];
include_once('includes/session.inc');
$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$userName = isset($_REQUEST['username']) ? $_REQUEST['username'] : '';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'insurance';

if($type == 'user'){
	
	if($action == 'get'){
		
		$data = "{success:true";
			$sql = "SELECT realname FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
			$result = DB_query($sql, $db);
			$row = DB_fetch_array($result);
			$data .= sprintf(", realname: '%s'", $row['realname']);
			DB_free_result($result);
			$data.= "}";
			echo $data;
	}
	
}elseif($type == 'insurance'){
	
	if($action == 'get'){
		$data = "{success:true";
		$data .= ", 'rows': [";
		
		if($userid != ''){
			
			$sql = "SELECT ui.*, us.realname, us.idnumber, us.terminatedate FROM tbluserinsurances ui ".
				"LEFT JOIN tblusers us ON us.userid = ui.userid WHERE ui.userid='$userid'";
		
		}else if($userName != '') {

			$sql = "SELECT ui.*, us.realname, us.idnumber, us.terminatedate FROM tbluserinsurances ui ".
				"LEFT JOIN tblusers us ON us.userid = ui.userid WHERE us.realname LIKE '%$userName%'";

		}else{

				$sql = "SELECT ui.*, us.realname, us.userid, us.idnumber, us.terminatedate FROM tbluserinsurances ui ".
					"INNER JOIN (SELECT MAX(sidate) AS maxdate, userid FROM tbluserinsurances GROUP BY userid) mx ON ui.sidate = mx.maxdate AND ui.userid=mx.userid ".
					"LEFT JOIN tblusers us ON us.userid = ui.userid";

		}
		
		$result = DB_query($sql, $db);
		
		while($row = DB_fetch_array($result)){
			
			$siNo = $row['insurancenumber']=='0' ? '' : $row['insurancenumber'];
			$terdate = ($row['terminatedate'] == '') ? '0000-00-00' : $row['terminatedate'];
			$data .= sprintf("{'id': %d, 'insurancenumber': '%s', 'sidate': '%s', 'siplace': '%s', 'healthcareinsurancenumber': '%s', 'healthplace': '%s', userid: '%s', realname: '%s', idnumber: '%s', terminatedate: '%s'},",
				$row['userinsuranceid'],
				$siNo,
				$row['sidate'],
				$row['siplace'],
				$row['healthcareinsurancenumber'],
				$row['healthplace'],
				$row['userid'],
				$row['realname'],
				$row['idnumber'],
				$terdate);
			}
		$data .= ']';
		$data .= '}';
		
		if(DB_num_rows($result) != 0){
			$data = substr_replace($data, '', strlen($data)-3, 1);
		}
		DB_free_result($result);
		echo $data;
	
	}elseif($action == 'update'){
		
		$sql = "UPDATE tbluserinsurances SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE userinsuranceid = ".$_REQUEST['id'];
		$result = DB_query($sql, $db);


		$sqlUI = "SELECT * FROM tbluserinsurances WHERE userinsuranceid = ".$_REQUEST['id'];
		$resultUI = DB_query($sqlUI, $db);
		$rowUI = DB_fetch_array($resultUI);

		$userId = $rowUI['userid'];
		$siDate = $rowUI['sidate'];

		$sqlDate = "SELECT * FROM tbluserinsurances WHERE userid='$userId' AND sidate>='$date' ORDER BY sidate DESC LIMIT 0,1";
		$resultDate = DB_query($sqlDate, $db);

		if(DB_num_rows($resultDate) == 0){
			$rowDate = DB_fetch_array($resultDate);
			$siNum = $rowDate['insurancenumber'];
			$hiNum = $rowDate['healthcareinsurancenumber'];
			$sql = "UPDATE tblusers SET insurancenumber='$siNum', healthcareinsurancenumber='$hiNum' WHERE userid='$userId'";
			DB_query($sql, $db);
		}

		if($result){
			echo '{success: true,id: "'.$_REQUEST['id'].'", sql: "'.$sql.'"}';
		}else{
			echo '{success: false, sql: "'.$sql.'"}';
		}
		
	}elseif($action == 'delete'){
		
		$sql = "DELETE FROM tbluserinsurances WHERE userinsuranceid = ".$_REQUEST['id'];
		$result = DB_query($sql, $db);
		
		if($result){
			echo "{success:true, sql: '$sql'}";
		}else{
			echo "{success:false, sql: '$sql'}";
		}
		
	}elseif($action == 'insert'){
		
		$currDate = date('Y-m-d');

		$sql = "SELECT realname, idnumber, terminatedate FROM tblusers WHERE userid='".$_REQUEST['userid']."'";
		$result = DB_query($sql, $db);
		$row = DB_fetch_array($result);
		DB_free_result($result);

		if(isset($_REQUEST['userid']) && $_REQUEST['userid'] != ''){
			
			$sql = "INSERT INTO tbluserinsurances(userid, sidate) VALUES('".$_REQUEST['userid']."', '$currDate')";
			$result = DB_query($sql, $db);
			$lastID = DB_Last_Insert_ID($db, 'tbluserinsurances', 'userinsuranceid');
			
			if($result){
				
				$userid = $_REQUEST['userid'];
				$realname = $row['realname'];
				$idnumber = $row['idnumber'];
				$terminatedate = $row['terminatedate'];

				echo "{success: true, id: $lastID, sql: \"$sql\", userid: '$userid', realname: '$realname', idnumber: '$idnumber', terminatedate: '$terminatedate'}";
			
			}else{
				echo "{success: false, sql: \"$sql'\"}";
			}
		
		}
	}
}
?>