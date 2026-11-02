<?php
$pageSecurity = 1;
include_once('includes/session.inc');
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

$type = (isset($_REQUEST['type']) && $_REQUEST['type'] != '') ? $_REQUEST['type'] : '';
$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

if($action == 'detail'){
						
	if($type == 'resource'){  
		$count = 0;
     	$where = '1=1';
        $resource= isset($_REQUEST['resource'])?$_REQUEST['resource']:'';
        $filename=isset($_REQUEST['filename'])?$_REQUEST['filename']:''; 

		if($resource != ''){
			$where .= " AND applicationresource = '".$_REQUEST['resource']."'";
		}
		if($filename != ''){			
			$where .= " AND filename = '".$_REQUEST['filename']."'";
		}

		$data = "{success:true";		
		$sql  = "SELECT * FROM tblapplicationresources 
				       	WHERE ".  $where.' ORDER BY applicationresource ASC';		
		$data .= ", 'rows': [";
		$result =  DB_query($sql,$db);
		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"applicationresourceid": "%s","applicationresource": "%s", "filename": "%s", "comment": "%s"},',
					 	                $row['applicationresourceid'],				
			                            $row['applicationresource'], 					 				
					 					$row['filename'], 
					 					$row['comment']
					 		);
			$count++;
		}	
		if($count != 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= ']';
		$data .= ",msg:" . json_encode($sql);
		$data .= '}';		
		echo $data;
		
	}
	
}elseif ($action == 'update'){
				    					
	$sql = "UPDATE tblapplicationresources SET `".$_REQUEST['field']."` = '".$_REQUEST['value']."' WHERE applicationresourceid = '".$_REQUEST['id']."'";
			
	$result = DB_query($sql,$db);
				
	if(!$result){
				
		echo '{success: false,msg: '. $sql. '}';
		exit;
		
	}else{
				
		echo '{success: true,msg: '. $sql. '}';
		exit;
		
	}	
	
}elseif ($action == 'insert'){
	
	$resource = isset($_REQUEST['resource'])?$_REQUEST['resource']:'';
	$filename = isset($_REQUEST['filename'])?$_REQUEST['filename']:'';

	$sql =	" SELECT applicationresourceid " .
			" FROM tblapplicationresources " .
			" WHERE (filename = '$filename') ";
	$result = DB_query($sql,$db);

	if (DB_num_rows($result) > 0){
		echo '{success: false, msg: "Exist"}';
		exit;
	}else{
		
		$sqlinsert = "INSERT INTO tblapplicationresources(`applicationresource`,`filename`,`imagename`,`comment`) VALUES('$resource','$filename','function.png','')";
		$result = DB_query($sqlinsert,$db);
		$id = DB_Last_Insert_ID($db,"tblapplicationresources",'applicationresourceid');
		if($result){				
			 echo '{success:true, msg: "'. $sqlinsert. '", applicationresourceid:"'.$id.'"}';
		}else{
			 echo '{success:false, msg: "'. $sqlinsert. '"}';
		}
	}
			
}elseif ($action == 'delete'){	
	
	$sql =	" SELECT * " .
				" FROM tblfunctionassignment " .
				" WHERE applicationresourceid =" . $_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	$foundRecordNo = DB_num_rows($result);
	
	if (Num($foundRecordNo) > 0) {
		echo '{success: false, msg:"found"}';
		exit;
	}else{
	    $sql = "DELETE FROM tblapplicationresources WHERE applicationresourceid = ".$_REQUEST['id'];
		$result = DB_query($sql,$db);
		if(!$result){
			echo '{success: false, msg:"'.$sql. '"}';
			exit;
		}else{
			echo '{success: true, msg:"' .$sql. '"}';
			exit;
		}	
	}		
}
	
?>
