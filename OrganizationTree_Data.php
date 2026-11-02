<?php
$pageSecurity = 1;
include_once('includes/session.inc');

//echo json_encode($nodes);


$node = (isset($_REQUEST['node']) and ($_REQUEST['node'] != '')) ? $_REQUEST['node'] : '0';
$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

$real_data = explode ('/', $node);

$len = count($real_data);
$nodes = array();


if($action == 'get'){
	//Root
	if(Num($len) == 1){
		$sql = 	" SELECT * FROM tbldivisions ";
		$result = DB_query($sql,$db);
		while($row = DB_fetch_array($result)){
			 $nodes[] = array('text'=> $row['division'] , 'id'=>$real_data[0].'/'.$row['divisionid'], 'cls'=>'folder');
		}
	}elseif(Num($len) == 2){
		//division is selected, get all department
		$sql = 	" SELECT * FROM tbldepartments WHERE sys=0 AND divisionid ='".$real_data[1]."'";
		$result = DB_query($sql,$db);
		
		while($row = DB_fetch_array($result)){
			 $nodes[] = array('text'=> $row['departmentname'] , 'id'=> '0/'.$real_data[1].'/'.$row['departmentid'], 'cls'=>'folder');
		}
	}elseif(Num($len) == 3){
		//department
		$sql = 	"SELECT userid, realname FROM tblusers t WHERE departmentid = '".$real_data[2]."'";
        $not_work = isset($_REQUEST['not_work'])  ? $_REQUEST['not_work']: 0;
        $status = isset($_SESSION['NotWorkUserStatusID']) ? $_SESSION['NotWorkUserStatusID'] : 9;
        if(Num($not_work) == 1){
            $sql .= " AND (userstatusid IN (". $status . "))";
        }else{
            $sql .= " AND (userstatusid NOT IN (". $status . "))";
        }
        $sql .= ' ORDER BY userid';
		$result = DB_query($sql,$db);
		
		while($row = DB_fetch_array($result)){
			 $nodes[] = array('text'=> $row['userid'] . ' - '. $row['realname'] , 'id'=> '0/'.$real_data[1].'/'.$real_data[2].'/'.$row['userid'], 'cls'=>'file', 'leaf'=>true);
		}
	}
	//$nodes[] = $sql;
	echo json_encode($nodes);
}elseif($action == 'update'){
	$source = (isset($_REQUEST['source']) and ($_REQUEST['source'] != '')) ? $_REQUEST['source'] : '0';
	$target = (isset($_REQUEST['target']) and ($_REQUEST['target'] != '')) ? $_REQUEST['target'] : '0';
	//split taget
	$taget_new = explode ('/', $target);
	//split source
	$source_new = explode ('/', $source);
	//split userid from taget
	if(count($source_new) >=3 && Num($taget_new) >=2){
		$userid = $source_new[3];
		$department_id = $source_new[2];
		$new_department_id = $taget_new[2];
		$sql = "UPDATE tblusers SET departmentid='" . $new_department_id . "' WHERE departmentid='" . $department_id . "' AND userid='" . $userid . "'";
		
		$result = DB_query($sql,$db);
		echo "{success: true, msg: ".json_encode($sql)."}";	
	}else{
		echo "{success: false, msg: ".json_encode('Invalid action')."}";	
	}
	
}

?>