<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

if($action == 'getAllowance'){
	
	$sql = "SELECT * FROM tblallowancetypes ORDER BY allowancename";
	
	$result = DB_query($sql, $db);
	$num_row = DB_num_rows($result);
	
	if(Num($num_row) > 0){
		
		$data = "{success:true";
		$data .= ", 'results': $num_row";
		$data .= ", 'rows': [";
		
		while($row = DB_fetch_array($result)){
			
		 	$data .= sprintf("{ 'id': %d, 'allowancename': '%s', 'comment': '%s','is_tax': %d, 'is_ins': %d  },"
		 					,$row['allowancetypeid'], 
		 					$row['allowancename'],
		 					$row['comment'],
		 					$row['is_tax'],
							$row['is_ins']);
		}
		
		$data = substr($data, 0, strlen($data) -1);  
		$data .= ']}'; 
		echo $data;
		
	}else{
		
		$data = "{success:false, 'rows': []}";
		echo $data;
		
	}
}else if ($action == 'insert'){

	$sqlCheck = "SELECT * FROM tblallowancetypes";
	$resultCheck = DB_query($sqlCheck, $db);
	$numAllow = DB_num_rows($resultCheck);

	$sqlInsert = "INSERT INTO tblallowancetypes(allowancename, comment, is_tax) VALUES('New Allowance', '', 0)";
	$resultInsert = DB_query($sqlInsert, $db);
	
	$id = DB_Last_Insert_ID($db, 'tblallowancetypes', '');
	
	if($resultInsert){
		echo "{success: true, id: $id } ";
	}
	else {
		echo "{success: false }";
	}

}
elseif ($action == 'update'){
	
	$field = $_REQUEST['field'];
	$sqlUpdate = "UPDATE tblallowancetypes SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE allowancetypeid = ".$_REQUEST['id'];
	
	$resultUpdate = DB_query($sqlUpdate, $db);
	if($resultUpdate){
		echo "{success: true, sql: '".$sqlUpdate."'}";
	}
	else{
		echo "{success: false, sql: '".$sqlUpdate."'}";
	}
	
}elseif ($action == 'delete'){
	
	$sql = "DELETE FROM tblallowancetypes WHERE allowancetypeid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	
	if($result){
		echo "{success: true}";
	}
	else{
		echo "{success: false}";
	}
}

?>