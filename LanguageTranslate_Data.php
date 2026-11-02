<?php
$pageSecurity = 15;
include_once('includes/session.inc');
header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past

$type = (isset($_REQUEST['type']) && $_REQUEST['type'] != '') ? $_REQUEST['type'] : '';
$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

if($action == 'detail'){
						
	if($type == 'users'){  
		      
     	$where = '1=1';
        $userid= isset($_REQUEST['lantrans'])?$_REQUEST['lantrans']:'';
        
        
		if($userid!= ''){
			
			$where .= " AND tbllanguagetranslate.languagetranslatecode LIKE '". $_REQUEST['lantrans']. "%'";
			
		}
						   						
		$data = "{success:true";	
		$sql  = "SELECT * FROM tbllanguagetranslate WHERE " . $where.' ORDER BY languagetranslatecode ASC'; 	
		$data .= ", 'rows': [";
		$result =  DB_query($sql,$db);
		while($row = DB_fetch_array($result)){
			$data .= sprintf('{"languagetranslateid": "%s","languagetranslatecode": "%s", "en": "%s", "vn": "%s", "jp": "%s"},',
					 	                $row['languagetranslateid'],				
			                            $row['languagetranslatecode'], 					 				
					 					$row['en'], 
					 					$row['vn'],
					 					$row['jp']					 										 										 					
					 		);
		}	
		
		$data .= ']';
		$data .= ",msg:" . json_encode($sql);
		$data .= '}';		
		echo $data;
		
	}
	
}elseif ($action == 'update'){
	
	
	if ($_REQUEST['field'] == 'languagetranslatecode'){
        $sqlCheck = "SELECT COUNT(*) AS total FROM tbllanguagetranslate WHERE languagetranslatecode = '".$_REQUEST['value']."'";
		$resultCheck = DB_query($sqlCheck,$db);
		$rowCheck = DB_fetch_array($resultCheck);
		
		if (Num($rowCheck['total']) != 0){
			
			echo '{success:false, msg: "Duplicate"}';
			exit();	
			
		}
								
	}
				    					
	$sql = "UPDATE tbllanguagetranslate SET `".$_REQUEST['field']."` = '".$_REQUEST['value']."' WHERE languagetranslateid = '".$_REQUEST['id']."'";
			
	$result = DB_query($sql,$db);
				
	if(!$result){
				
		echo '{success: false, sql: "' . $sql. '"}';
		
	}else{
				
		echo '{success: true, sql: "' . $sql. '"}';
		
	}	
	
}elseif ($action == 'insert'){
	
	//if ($_REQUEST['lantrans']){		
		$sqlCheck = "SELECT COUNT(*) AS total FROM tbllanguagetranslate WHERE languagetranslatecode = '' ";
		$resultCheck = DB_query($sqlCheck,$db);
		$rowCheck = DB_fetch_array($resultCheck);
				
		if (Num($rowCheck['total']) != 0){	
					
			echo '{success: false, msg: "Duplicate"}';
			exit();	
						
		}					
		
 
	$lantrans= $_REQUEST['lantrans'];
	$sqlinsert = "INSERT INTO tbllanguagetranslate(`languagetranslatecode`,`en`,`vn`,`jp`) VALUES('','','','')";
	
	$result = DB_query($sqlinsert,$db);
	$id = DB_Last_Insert_ID($db,"tbllanguagetranslate",'languagetranslateid');	 
	
	if($result){				
				
		 echo '{success:true, languagetranslateid: "'.$id.'", msg: "'. $sqlinsert. '"}';
		 
	}else{			
		
		 echo '{success:false, msg: "'. $sqlinsert. '"}';
		 
	}	
			
}elseif ($action == 'delete'){	
	
    $sql = "DELETE FROM tbllanguagetranslate WHERE languagetranslateid = ".$_REQUEST['id'];	
	$result = DB_query($sql,$db);
	if(!$result){
	    	
	echo '{success: false, msg:'.$sql. '}';
		
	}else{
	    	
	echo '{success: true, msg:' .$sql. '}';
		
	}			
	    
}elseif ($action == 'translate'){	
	
   $where = '1=1';
   $userid= isset($_REQUEST['lantrans'])?$_REQUEST['lantrans']:'';
     
	if($userid!= ''){
		
		$where .= " AND tbllanguagetranslate.languagetranslatecode = '". $_REQUEST['lantrans']. "'";
		
	}
	
	$sqlCheck = "SELECT COUNT(*) AS total FROM tbllanguagetranslate WHERE ". $where ;
	$resultCheck =  DB_query($sqlCheck,$db);
	$rowCheck = DB_fetch_array($resultCheck);
	if(Num($rowCheck['total']) == 0){
		
		$sqlInsert = "INSERT INTO tbllanguagetranslate(`languagetranslatecode`,`en`,`vn`,`jp`) VALUES('". $_REQUEST['lantrans']. "','','','')";
		DB_query($sqlInsert,$db);
		
	}
					   						
	$data = "{success:true";	
	$sql  = "SELECT * FROM tbllanguagetranslate WHERE " . $where.' ORDER BY languagetranslatecode ASC'; 	
	$data .= ", 'rows': [";
	$result =  DB_query($sql,$db);
	while($row = DB_fetch_array($result)){
		$data .= sprintf('{"languagetranslateid": "%s","languagetranslatecode": "%s", "en": "%s", "vn": "%s", "jp": "%s"},',
				 	                $row['languagetranslateid'],				
		                            $row['languagetranslatecode'], 					 				
				 					$row['en'], 
				 					$row['vn'],
				 					$row['jp']					 										 										 					
				 		);
	}	
	
	$data .= ']';
	$data .= ",msg:" . json_encode($sql);
	$data .= '}';		
	echo $data;
	    
}
	
?>

