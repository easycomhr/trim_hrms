<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'holiday';
$ofYear= isset($_REQUEST['year']) ? $_REQUEST['year'] : '';

if($action == 'get'){
	
	if($type == 'ottype'){
		
		$data = "{success:true";
		$data .= ", 'rows': [";
		
		$sql = "SELECT * FROM tblovertime WHERE overtimeid IN (3,5, 9) ORDER BY overtimename";
		$result = DB_query($sql, $db);
		
		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"overtimeid": %d, "overtimename": "%s"},',
			 					$row['overtimeid'], 
			 					$row['overtimename']);
		}
		
		$data = substr($data, 0, strlen($data)-1);
		$data .= ']}';
		DB_free_result($result);
		
		echo $data;
		exit();
		
	}elseif($type == 'holiday'){
		
		$data = "{success:true";
		$data .= ", 'rows': [";
		
		$sql = "SELECT * FROM tblholidays WHERE YEAR(holidaydate)=$ofYear OR holidaydate='0000-00-00' ORDER BY holidaydate";
		$result = DB_query($sql, $db);

		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"id": %d, "holidaydate": "%s", "overtimeid": "%s"},',
			 					$row['holidayid'], 
			 					$row['holidaydate'], 
			 					$row['overtimeid']);
		}
		
		$data = substr($data, 0, strlen($data)-1);
		$data .= ']}';
		DB_free_result($result);

		echo $data;
		exit();
		
	}
	
}elseif($action == 'update'){
	
	if($_REQUEST['field'] == 'holidaydate'){
		
		$sqlCount = "SELECT COUNT(*) total FROM tblholidays WHERE holidaydate='".$_REQUEST['value']."'";
		$resultCount = DB_query($sqlCount, $db);
		$rowCount = DB_fetch_array($resultCount);
		DB_free_result($resultCount);
		if(Num($rowCount['total']) != 0){
			
			echo "{success: false, msg: 'Duplicate'}";
			
		}else{
			
			$sql = "UPDATE tblholidays SET ".$_REQUEST['field']."='".$_REQUEST['value']."' WHERE holidayid=".$_REQUEST['id'];
			DB_query($sql, $db);
			echo '{success: true, msg: "'.$sql.'"}';	
			
		}
		
	}else{
		
		$sql = "UPDATE tblholidays SET ".$_REQUEST['field']."='".$_REQUEST['value']."' WHERE holidayid=".$_REQUEST['id'];
		DB_query($sql, $db);
		echo '{success: true, msg: "'.$sql.'"}';	
	
	}
	
}elseif($action == 'delete'){
	
	$sql = "DELETE FROM tblholidays WHERE holidayid=".$_REQUEST['id'];
	DB_query($sql, $db);
	echo '{success: true, msg: "'.$sql.'"}';
	
}elseif($action == 'insert'){
	
	$sqlCheck = "SELECT COUNT(*) total FROM tblholidays WHERE holidaydate='0000-00-00'";
	$resultCheck = DB_query($sqlCheck, $db);
	$rowCheck = DB_fetch_array($resultCheck);
	DB_free_result($resultCheck);
	
	if(Num($rowCheck['total']) != 0){
		
		echo '{success: false, msg: "Duplicate"}';
		
	}else{
		
		$sql = "INSERT INTO tblholidays(holidaydate) VALUES('0000-00-00')";
		DB_query($sql, $db);
		$insertid = DB_Last_Insert_ID($db, 'tblholidays', 'holidayid');
		echo '{success: true, id: "'.$insertid.'", msg: "success"}';
		
	}
	
}
?>