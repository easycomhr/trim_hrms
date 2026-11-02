<?php
	$action = $_REQUEST['action'];
	$type = $_REQUEST['type'];
	$pageSecurity = 1;
	include_once('includes/session.inc');
	if($type == 'module'){
		
		$sqlMaxOrderModule = "SELECT MAX(displayorder) AS maxorder FROM tblapplicationmodules";
		$resultMaxOrderModule = DB_query($sqlMaxOrderModule, $db);
		$rowMaxModule = DB_fetch_array($resultMaxOrderModule);
		
		if($action == 'get'){
			
			$data = "{success:true";
			$sqlCount = "SELECT count(*) AS total FROM tblapplicationmodules";
			$resultCount = DB_query($sqlCount, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			$sqlModule = "SELECT * FROM tblapplicationmodules ORDER BY displayorder ";
			$resultModule = DB_query($sqlModule,$db);
			$data .= ", 'rows': [";
			while($row = DB_fetch_array($resultModule)){
			 	$data .= sprintf("{ 'id': %d, 'applicationmodule': '%s', 'sys': %d, 'hidden': %d, 'displayorder': %d,'imagename' : '%s', 'comment': '%s', 'maxorder': %d},",
			 					$row['applicationmoduleid'], 
			 					$row['applicationmodule'],
			 					$row['sys'],
			 					$row['hidden'],
			 					$row['displayorder'],
			 					$row['imagename'],
			 					$row['comment'],
								$rowMaxModule['maxorder']);
			}
			$data .= ']';
			$data .= '}';
			$data = substr_replace($data, '', strlen($data)-3, 1);
			DB_free_result($resultModule);
			DB_free_result($resultCount);
			echo $data;
		}elseif($action == 'update'){
			
			$sqlUpdate = "UPDATE tblapplicationmodules SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE applicationmoduleid = ".$_REQUEST['id'];
			$resultUpdate = DB_query($sqlUpdate, $db);
			
			if($resultUpdate){

				echo '{success:true,id:'.DB_Last_Insert_ID($db, 'section_flag', '').', msg: '.json_encode($sqlUpdate).'}';
				unset($resultUpdate);
			
			}else{
				echo '{success:false, msg: '. $sqlUpdate. '}';
				
			}
			
		}elseif($action == 'delete'){
			
			$sqlDelete = "DELETE FROM tblapplicationmodules WHERE applicationmoduleid = ".$_REQUEST['id'];
			DB_query($sqlDelete, $db);
			echo "{success:true}";
			
		}elseif($action == 'insert'){
			$sqlInsert = "INSERT INTO tblapplicationmodules(applicationmodule, displayorder) VALUES ('New Application Module', ".(Num($rowMaxModule['maxorder']) + 1). ")";
			$resultInsert = DB_query($sqlInsert, $db);
			
			$id = DB_Last_Insert_ID($db, 'tblapplicationmodules', 'applicationmoduleid');
			$rowMaxModule['maxorder'] = Num($rowMaxModule['maxorder']) + 1;
			
			if($resultInsert) {
				
				echo "{success:true, id: $id, maxorder: ".$rowMaxModule['maxorder']."}";	
				unset($resultInsert);
				
			}else {

				echo '{success:false}';	
			
			}
		}
		DB_free_result($resultMaxOrderModule);
	}elseif($type == 'function') {
		$sqlMaxOrderFunctionGroup = "SELECT MAX(displayorder) AS maxorder FROM tblapplicationfunctiongroups WHERE applicationmoduleid = ".$_REQUEST['applicationmoduleid'];
		$resultMaxOrderFunctionGroup = DB_query($sqlMaxOrderFunctionGroup, $db);
		$rowMaxFuntionGroup = DB_fetch_array($resultMaxOrderFunctionGroup);
		
		if($action == 'get'){
			$data = "{success:true";
			$moduleID = $_REQUEST['applicationmoduleid'];
			$sqlCount = "SELECT count(*) AS total FROM tblapplicationfunctiongroups WHERE applicationmoduleid = ".$moduleID;
			$resultCount = DB_query($sqlCount, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			if(Num($rowCount['total']) == 0){
				$data .= ", 'rows': []";
				$data .= '}';
			}else{
				$data .= ", 'rows': [";
				$sqlFunctionGroup = "SELECT * FROM tblapplicationfunctiongroups WHERE applicationmoduleid = '".$moduleID."' ORDER BY displayorder ";
				$resultFunctionGroup = DB_query($sqlFunctionGroup,$db);
				
				while($row = DB_fetch_array($resultFunctionGroup))
				{
				 	$data .= sprintf("{'id': %d, 'applicationmoduleid': %d, 'applicationfunctiongroup': '%s', 'displayorder': %d, 'imagefile': '%s', 'maxorderGroup': %d, 'Action': '%s'},",
				 					$row['applicationfunctiongroupid'], 
				 					$row['applicationmoduleid'],
				 					$row['applicationfunctiongroup'], 
				 					$row['displayorder'],
				 					$row['imagefile'],
				 					$rowMaxFuntionGroup['maxorder'],
				 					"Edit");
				}
				$data .= ']';
				$data .= '}';
				$data = substr_replace($data, '', strlen($data)-3, 1);
				DB_free_result($resultFunctionGroup);
			}
			DB_free_result($resultCount);
			echo $data;
		
		}elseif($action == 'update'){
			
			$sqlUpdate = "UPDATE tblapplicationfunctiongroups SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE applicationfunctiongroupid = ".$_REQUEST['id'];
			$resultUpdate = DB_query($sqlUpdate, $db);
			
			if($resultUpdate){
				
				echo '{success:true,id:'.$_REQUEST['id'].', msg: '.json_encode($sqlUpdate).'}';
				unset($resultUpdate);
				
			}else{

				echo '{success:false, msg: '. $sqlUpdate. '}';
			
			}
		}elseif($action == 'insert'){
			
			$sqlInsert = "INSERT INTO tblapplicationfunctiongroups(applicationmoduleid, applicationfunctiongroup, displayorder) VALUES (".$_REQUEST['applicationmoduleid'].", 'New Function Group', ".(Num($rowMaxFuntionGroup['maxorder'])+1).")";
			$resultInsert = DB_query($sqlInsert, $db);
			$id = DB_Last_Insert_ID($db, 'tblapplicationmodules', 'applicationmoduleid');
			
			if($resultInsert) {

				echo "{success:true, id: $id, maxorderGroup: ".(Num($rowMaxFuntionGroup['maxorder'])+1)."}";	
				unset($resultUpdate);
			
			}else {

				echo '{success:false}';	
			
			}
		}elseif($action == 'delete'){
			
			$sqlDelete = "DELETE FROM tblapplicationfunctiongroups WHERE  applicationfunctiongroupid = ".$_REQUEST['id'];
			DB_query($sqlDelete, $db);
			echo "{success:true}";
		
		}
		DB_free_result($resultMaxOrderFunctionGroup);
	}elseif($type == 'functionassign'){
		
		$sqlMaxOrderFunction = "SELECT MAX(displayorder) AS maxorder FROM tblfunctionassignment WHERE applicationfunctiongroupid = '".$_REQUEST['applicationfunctiongroupid']."'";		
		$resultMaxOrderFunction = DB_query($sqlMaxOrderFunction, $db);
		$rowMaxOrderFunction = DB_fetch_array($resultMaxOrderFunction);
		
		if($action == 'get'){
			
			$data = "{success:true";
			$sqlCount = "SELECT count(*) AS total FROM tblfunctionassignment WHERE applicationfunctiongroupid = ".$_REQUEST['applicationfunctiongroupid'];
			$resultCount = DB_query($sqlCount, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			$data .= ", 'applicationfunctiongroupid': ".$_REQUEST['applicationfunctiongroupid'];
			if(Num($rowCount['total']) == 0){

				$data .= ", 'rows': []";
				$data .= '}';
			
			}else{

				$data .= ", 'rows': [";
				
				$sqlFunction = "SELECT * FROM tblfunctionassignment tb, tblapplicationresources tr WHERE tb.`applicationresourceid` = tr.applicationresourceid AND tb.applicationfunctiongroupid = ".$_REQUEST['applicationfunctiongroupid']. "  ORDER BY tr.applicationresource " ;
				$resultFunction = DB_query($sqlFunction,$db);
				
				while($row = DB_fetch_array($resultFunction))
				{
					
				 	$data .= sprintf("{ 'id': %d, 'applicationresourceid': '%s - %s', 'displayorder': %d, 'comment': '%s', 'maxorderFunction': %d, applicationfunctiongroupid: %d,imagename: '%s'},",
				 					$row['functionassignmentid'], 
				 					$row['applicationresource'],
				 					$row['filename'], 
				 					$row['displayorder'],
				 					$row['comment'],
				 					$rowMaxOrderFunction['maxorder'],
				 					$row['applicationfunctiongroupid'],
				 					$row['imagename']);
				
				}
				
				DB_free_result($resultFunction);
				$data .= ']';
				$data .= '}';
				$data = substr_replace($data, '', strlen($data)-3, 1);
			
			}
			DB_free_result($resultCount);
			echo $data;
		}elseif($action == 'update'){
			if($_REQUEST['field'] == 'applicationresourceid'){
				
				$value = $_REQUEST['value'];
				$arrayValue = explode('-', $value);
				$filename = str_replace(' ', '', $arrayValue[count($arrayValue) - 1]);
				$sqlUpdate = "UPDATE tblfunctionassignment SET ".$_REQUEST['field']." = (SELECT applicationresourceid FROM tblapplicationresources WHERE filename = '$filename') WHERE functionassignmentid = ".$_REQUEST['id'];
			
			}else if($_REQUEST['field'] == 'imagename'){
				
				$sql = "SELECT applicationresourceid FROM tblfunctionassignment WHERE functionassignmentid = ".$_REQUEST['id'];
				$result = DB_query($sql,$db);
				$row = DB_fetch_array($result);
				DB_free_result($result);
				$sqlUpdate = "UPDATE tblapplicationresources SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE applicationresourceid = ".$row['applicationresourceid'];
				
			}else{
				
				$sqlUpdate = "UPDATE tblfunctionassignment SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE functionassignmentid = ".$_REQUEST['id'];
			
			}
			$resultUpdate = DB_query($sqlUpdate, $db);
			
			if($resultUpdate){
				
				echo '{success:true, groupid: "'.$_REQUEST['applicationfunctiongroupid'].'"
				, id:'.DB_Last_Insert_ID($db, 'tblfunctionassignment', 'functionassignmentid').', msg: '.json_encode($sqlUpdate).'}';
				unset($resultUpdate);
			
			}else{
				
				echo '{success:false, msg: '. $sqlUpdate. '}';
			
			}
		}elseif($action == 'delete'){
			
			$sqlDelete = "DELETE FROM tblfunctionassignment WHERE  functionassignmentid = ".$_REQUEST['id'];
			DB_query($sqlDelete, $db);
			echo "{success:true}";
		
		}elseif($action == 'insert'){
			
			$sqlInsert = "INSERT INTO tblfunctionassignment(applicationfunctiongroupid, applicationresourceid, displayorder) VALUES (".$_REQUEST['applicationfunctiongroupid'].", 169, ".(Num($rowMaxOrderFunction['maxorder'])+1).")";
			$resultInsert = DB_query($sqlInsert, $db);
			$id = DB_Last_Insert_ID($db, 'tblfunctionassignment', 'applicationmoduleid');
			
			if($resultInsert) {

				echo "{success:true, id: $id, maxorderFunction: ".(Num($rowMaxOrderFunction['maxorder'])+1)."}";	
				
			}else {

				echo '{success:false}';
					
			}
		}
		DB_free_result($resultMaxOrderFunction);
	}elseif($type == 'resource'){
		
		if($action == 'get'){
			
			$data = "{success:true";
			$sqlCount = "SELECT count(*) AS total FROM tblapplicationresources";
			$resultCount = DB_query($sqlCount, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			$data .= ", 'rows': [";
			
			$sqlModule = "SELECT * FROM tblapplicationresources";
			$resultModule = DB_query($sqlModule,$db);
			
			while($row = DB_fetch_array($resultModule))
			{
				
			 	$data .= sprintf("{'id': %d, applicationresourceid: %d,'imagename':'%s', 'applicationresource': '%s - %s'},",
			 					$row['applicationresourceid'], 
			 					$row['applicationresourceid'], 
			 					$row['imagename'],
			 					$row['applicationresource'],	 					
			 					$row['filename']);
			 					
			}
			DB_free_result($resultModule);
			DB_free_result($resultCount);
			$data .= ']';
			$data .= '}';
			$data = substr_replace($data, '', strlen($data)-3, 1);
			echo $data;
			
		}
	}elseif($type == 'image'){
		
		if($action == 'get'){
			
			$data = "{success:true";
			$sqlCount = "SELECT count(*) AS total FROM tblapplicationfunctiongroups";
			$resultCount = DB_query($sqlCount, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			$data .= ", 'rows': [";
			
			$sqlImage = "SELECT DISTINCT(imagefile) FROM tblapplicationfunctiongroups";
			$resultImage = DB_query($sqlImage,$db);
			
			while($row = DB_fetch_array($resultImage))
			{
			 	$data .= sprintf("{'id': '%s', 'imagefile': '%s'},",
			 					$row['imagefile'],
			 					$row['imagefile']);
			 					
			}
			DB_free_result($resultImage);
			DB_free_result($resultCount);
			$data .= ']';
			$data .= '}';
			$data = substr_replace($data, '', strlen($data)-3, 1);
			echo $data;
			
		}elseif($action == 'module'){
									
			$dir = 'css/images/module';
			$module = read_all_files($dir);
			echo $module;	
					
		}elseif($action == 'group_function'){
										
			$dir = 'css/images/group_function';
			$group_function = read_all_files($dir);
			echo $group_function;
			
			
		}elseif($action == 'function'){
										
			$dir = 'css/images/function';
			$function = read_all_files($dir);
			echo $function;
			
		}
		
	}
	
	function read_all_files($root = '.'){
		$link = $root.'/';
		$data = "{success:true";
		$data .= ", 'rows': [";
		$files  = array();
		$directories  = array();
		$last_letter  = $root[strlen($root)-1];
		$root  = ($last_letter == '\\' || $last_letter == '/') ? $root : $root.DIRECTORY_SEPARATOR;
			
		$directories[]  = $root;
			
		while (sizeof($directories)) {
			$dir  = array_pop($directories);
			if ($handle = opendir($dir)) {
				while (false !== ($file = readdir($handle))) {
					if ($file == '.' || $file == '..') {
						continue;
					}
	
					$file1  = $dir.$file;
	
					if (is_file($file1)) {
						$file2 = $file;
						$files[] = $file2;
						if($file2!='Thumbs.db'){
							$data .= sprintf("{ 'imagename': '%s','dir':'%s'},",
							$file2,$link.$file2);
						}
					}
				}
				closedir($handle);
			}
		}
			
		$data .= ']';
		$data .= '}';
		$data = substr_replace($data, '', strlen($data)-3, 1);
		//return $files;
		return $data;
			
	}	
	
?>