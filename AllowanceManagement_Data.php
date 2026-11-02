<?php 
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$allowanceType = isset($_REQUEST['allowanceType']) ? $_REQUEST['allowanceType'] : '';
$condition = '';

if ($action == 'allowancetype'){

	$data = "{success:true";

	$sql = 	" SELECT * FROM tblallowancetypes ORDER BY allowancename";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'typeid': %d, 'typename': '%s' },"
		, $row['allowancetypeid'],
		$row['allowancename']);
	}
	if(Num($num_row) > 0){

		$data = substr($data, 0, strlen($data) -1);

	}
	$data .= ']';

	$data .= '}';
	echo $data;
	exit();

}else if($action == 'get'){
	
	$condition = '';
	
	if ($allowanceType != ''){
		$condition .= " AND allowancetypeid='$allowanceType'";
	}
		

    $sql =  "SELECT ba.*, us.realname FROM tblbasicallowances ba ".
    			"LEFT JOIN tblusers us ON us.userid=ba.userid ".
    		"WHERE ba.userid='$employeeID' $condition ORDER BY fromdate DESC";

	$num_row = 0;
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	if(Num($num_row) > 0){
		
		$data = "{success:true";
		$data .= ", 'results': $num_row";
		$data .= ", 'rows': [";
		
		while($row = DB_fetch_array($result)){
			
		 	$data .= sprintf("{ 'id': %d, 'userid': '%s','fullname': '%s', 'allowancetypeid': '%s', 'fromdate': '%s', 'todate': '%s','amount' : '%s','comment':'%s' },"
		 					,$row['basicallowanceid'], 
		 					$row['userid'],
		 					$row['realname'],
		 					$row['allowancetypeid'],
		 					$row['fromdate'],
		 					$row['todate'],
		 					$row['amount'],
		 					$row['comment']);
		}
		
		$data = substr($data, 0, strlen($data) -1);  
		$data .= ']}'; 
		echo $data;
		
	}else{
		
		$data = "{success:false, 'rows': []}";
		echo $data;
		
	}

}elseif($action == 'update'){
	
	$table_name = 'tblbasicallowances';
	$field_id = 'basicallowanceid';
	
	$sql = "UPDATE $table_name SET `".$_REQUEST['field']."` = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	DB_query($sql, $db);
	echo "{success:true, msg: \"$sql\"}";

}elseif($action == 'insert'){

		$table_name = 'tblbasicallowances';

        $today = date("Y-m-d");

        $sqlUser = " SELECT COUNT(*) AS total FROM tblusers WHERE userid='$employeeID'";
        $resultUser = DB_query($sqlUser,$db);
        $rowUser = DB_fetch_array($resultUser);
        
        if(Num($rowUser['total']) != 0){
        	
           $sql = "INSERT INTO tblbasicallowances(`userid`,`allowancetypeid`, `fromdate`,`amount`) VALUES('$employeeID','4','$today',0)";

           if($table_name != ''){
               $result = DB_query($sql,$db);
           }
           if($result){
                $id = DB_Last_Insert_ID($db, $table_name, '');
                echo '{success:true,id:'.$id.'}';
            }else{
                echo '{success:false, msg: "'. $sql. '"}';
            }
            
        }else{
            echo '{success:false, msg: "not exists"}';
        }

}elseif($action == 'delete'){
	
    $sql = "DELETE FROM tblbasicallowances WHERE basicallowanceid = ".$_REQUEST['id'];
	$result = DB_query($sql,$db);
	
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}
	
}

?>