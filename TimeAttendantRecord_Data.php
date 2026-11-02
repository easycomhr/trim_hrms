<?php
include_once('includes/session.inc');
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

if($action == 'get'){
		      
        $findBy = isset($_REQUEST['findBy']) ? $_REQUEST['findBy'] : 'All';
        $value = isset($_REQUEST['value']) ? $_REQUEST['value'] : ''; 
        $formDate =  isset($_REQUEST['fromDate'])?$_REQUEST['fromDate']:'';
        $toDate = isset($_REQUEST['toDate'])?$_REQUEST['toDate']:''; 
        
        if($findBy == 'EmployeeID'){
        	
        	$where = " tr.userid = '$value' AND tr.ondate >= '$formDate' AND tr.ondate <= '$toDate'";
        	
        }elseif($findBy == 'EmployeeCardID'){
        	
        	$where = " tr.employeecardid = '$value' AND tr.ondate >= '$formDate' AND tr.ondate <= '$toDate'";
        	
        }else{
        	
        	$where = " tr.ondate >= '$formDate' AND tr.ondate <= '$toDate' ";
        	 
        }
        		   						
		$data = "{success:true";		
		$sql  = "SELECT tr.ondate, TIME(tr.atdatetime) as attime, tr.employeecardid, IF(tr.direction = 1 ,'In','Out') direction, tr.userid, us.realname
				 FROM tbltimerecorderlog tr
				 LEFT JOIN tblusers us ON tr.userid = us.userid	
				 WHERE ". $where ." ORDER BY ondate ASC, atdatetime ASC";
		
		$sql_count = "SELECT COUNT(*) AS total FROM tbltimerecorderlog tr
					 LEFT JOIN tblusers us ON tr.userid = us.userid	
					 WHERE ". $where;
		
		if(isset($_REQUEST['limit'])){
			$limit = $_REQUEST['limit'];
		}
		
		if(isset($_REQUEST['start'])){
			$start = $_REQUEST['start'];
		}
		
		if(isset($start) && isset($limit)){
			$sql .= " limit $start, $limit";
		}
		
		$num_row = 0;
		$result = DB_query($sql_count,$db);
		
		if(isset($result)){
			$row = DB_fetch_array($result);
				
			if(isset($row) && isset($row['total']))
			$num_row = $row['total'];
		}
		
		$data .= ", 'results': $num_row";
		
		$data .= ", 'rows': [";

		$result =  DB_query($sql,$db);
	    while($row = DB_fetch_array($result)){
			
			$data .= sprintf('{"ondate": "%s","attime": "%s", "employeecardid": "%s", "direction": "%s", "realname": "%s", "userid": "%s"},',
					 	                $row['ondate'],				
			                            $row['attime'], 					 				
					 					$row['employeecardid'], 
					 					$row['direction'],
										$row['realname'],
										$row['userid']
					 		);
			
		}	
		
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		
		$data .= ']';
		$data .= ",msg:" . json_encode($sql);
		$data .= '}';		
		echo $data;
}
	
?>
