<?php

$pageSecurity = 1;
include_once('includes/session.inc');

$type = '';

if(isset($_REQUEST['type']))	
	$type = $_REQUEST['type'];

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$translate = translate("'YOUR_FILE_WAS_NOT_UPLOADED_PLEASE_TRY_AGAIN','IMAGE_SUCCESFULLY_UPLOADED','CANNOT_DELETE_THIS_SECTION',
						'CANNOT_DELETE_THIS_POSITION','CANNOT_DELETE_THIS_DIVISION',
						'CANNOT_DELETE_THIS_GROUP','CANNOT_DELETE_THIS_DEPARTMENT'",$_SESSION['language']);

//Get data
if($action == 'get'){
	$data = "{success:true";
	//Get group
	 if($type == 'groups'){

        $sql_count = " SELECT count(*) total  FROM tblgroups ";
        $num_row = 0;
        $result =  DB_query($sql_count,$db);
        
        if(isset($result)){
            $row = DB_fetch_array($result);
            
            if(isset($row) && isset($row['total']))
                $num_row = $row['total'];
        }

        $data .= ", 'results': $num_row";

	 	$sql = 	" SELECT * " .
				" FROM tblgroups ".
	 			" ORDER BY groupno, groupname ASC ";
		$result = DB_query($sql,$db);
		$num_row =	DB_num_rows($result);
	
		$data .= ", 'rows': [";
		
		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf("{ 'id': %d, 'groupno': '%s', 'groupname': '%s', 'description': '%s' },"
		 					, $row['groupid'], 
		 					$row['groupno'], 
		 					$row['groupname'], 
		 					$row['description']);
		}
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);  
		}
		$data .= ']';
		
	 }elseif($type == 'positions'){
	 	
        $sql_count = " SELECT count(*) total  FROM tblcompanypositions ";
        $num_row = 0;
        $result =  DB_query($sql_count,$db);
        
        if(isset($result)){
            $row = DB_fetch_array($result);
            
            if(isset($row) && isset($row['total']))
                $num_row = $row['total'];
        }

        $data .= ", 'results': $num_row";

	 	$sql = "SELECT * FROM tblcompanypositions ORDER BY position_code";
		$result = DB_query($sql, $db);
		$num_row =	DB_num_rows($result);
		
		$data .= ", 'rows': [";
		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf("{ 'id': %d, 'companyposition': '%s', 'position_code': '%s'},"
		 					, $row['companypositionid'], 
		 					$row['companyposition'], 
		 					$row['position_code']);
		}

		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);  
		}
		$data .= ']';
	 
	 }elseif($type == 'divisions'){
          //total record use for paging
        $sql_count = 	" SELECT count(*) total  FROM tbldivisions ";
        $num_row = 0;
        $result =  DB_query($sql_count,$db);
        
        if(isset($result)){
            $row = DB_fetch_array($result);
            
            if(isset($row) && isset($row['total']))
                $num_row = $row['total'];
        }

        $data .= ", 'results': $num_row";

	 	$sql = 	" SELECT * FROM tbldivisions ".
	 			" ORDER BY division ASC";

		$result = DB_query($sql,$db);
		$num_row =	DB_num_rows($result);
		
		$data .= ", 'rows': [";
		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf('{ "id": %d, "division": "%s", "division_code": "%s", "note": "%s"},'
		 					, $row['divisionid'], 
		 					$row['division'], 
		 					$row['division_code'],
		 					$row['note']);
		}
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);  
		}
		$data .= ']';
	 
	 }elseif($type == 'sections'){
        //total record use for paging
        $sql_count = " SELECT count(*) total  FROM tblsections" ;
        $num_row = 0;
        $result =  DB_query($sql_count,$db);
        
        if(isset($result)){
            $row = DB_fetch_array($result);
            
            if(isset($row) && isset($row['total']))
                $num_row = $row['total'];
        }

        $data .= ", 'results': $num_row";

	 	$sql = 	" SELECT * " .
				" FROM tblsections  ORDER BY section, sectionname ASC ";
		$result = DB_query($sql,$db);
		$num_row =	DB_num_rows($result);
		
		$data .= ", 'rows': [";
		while($row = DB_fetch_array($result))
		{
		 	$data .= sprintf('{ "id": %d, "section": "%s", "sectionname": "%s"},'
		 					, $row['sectionid'], 
		 					$row['section'], 
		 					$row['sectionname']);
		}
		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);  
		}
		$data .= ']';
		
	 }elseif($type == 'settlement'){
	 	
	 	$sql_count = 	" SELECT count(*) total  FROM tbldepartments WHERE departmentname NOT IN ('System Admin') ";
        $num_row = 0;
        $result =  DB_query($sql_count,$db);
        
        if(isset($result)){
            $row = DB_fetch_array($result);
            
            if(isset($row) && isset($row['total']))
                $num_row = $row['total'];
        }

        $data .= ", 'results': $num_row";
	 	
	 	$sql = "SELECT * FROM tbldepartments WHERE departmentname NOT IN('System Admin') ORDER BY departmentcode , departmentname ASC";
	 	$result = DB_query($sql,$db);
	 	$data .= ", 'rows': [";
	 	
		while($row = DB_fetch_array($result)){
		 	$data .= sprintf('{ "id": %d, "departmentname": "%s", "departmentcode": "%s","is_round_ot_1h": %d},'
		 					, $row['departmentid'], 
		 					$row['departmentname'],
		 					$row['departmentcode'],
		 					$row['is_round_ot_1h']);
		}
		$data = substr($data, 0, strlen($data)-1);
		$data .= ']';
	 }
	$data .= ', sql:"'.$sql.'"}';
	echo $data;
}
//Updat current data
elseif($action == 'update'){
	$table_name = '';
	$field_id = 'groupid';
	
	if($type == 'group'){
		$table_name = 'tblgroups';
		$field_id = 'groupid';
		
	}elseif($type == 'positions'){
		$table_name = 'tblcompanypositions';
		$field_id = 'companypositionid';
	}
	elseif($type == 'divisions'){
		$table_name = 'tbldivisions';
		$field_id = 'divisionid';
		
	}elseif($type == 'sections'){
		$table_name = 'tblsections';
		$field_id = 'sectionid';
		
	}elseif($type == 'settlement'){
		$table_name = 'tbldepartments';
		$field_id = 'departmentid';
	}
	$sql = "UPDATE $table_name SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE $field_id = ".$_REQUEST['id'];
	
	if($table_name != '')
		$result = DB_query($sql,$db);
	
	else
		$result = false;
	
	if(!$result){
		echo '{success:'. $sql. '}';
		
	}else{
		echo "{success:true, msg: $sql}";
	}
}
//insert new data
elseif($action == 'insert'){
	$table_name = '';
	
	if($type == 'group'){
		
		$table_name = 'tblgroups';
		$sql = "INSERT INTO tblgroups(groupno, groupname, description) VALUES('New group', '', '')";
		
	}elseif($type == 'positions'){
		
		$table_name = 'tblcompanypositions';
		$sql = "INSERT INTO tblcompanypositions(companyposition, position_code) VALUES('New Position', '0')";
		
	}elseif($type == 'divisions'){
		
		$table_name = 'tbldivisions';
		$sql = "INSERT INTO tbldivisions(division, directorname, companyid, phonenumber, faxnumber, note) VALUES('New Department', '', '', '', '', '')";
	}
	elseif($type == 'sections'){
		
		$table_name = 'tblsections';
		$sql = "INSERT INTO tblsections(section,sectionname) VALUES('New Section', 'New Section Name')";
		
	}elseif($type == 'settlement'){
		
		$table_name = 'tbldepartments';
		$sql = "INSERT INTO tbldepartments(departmentname,departmentcode) VALUES('New Department Name', 'New Department')";
		$field_id = 'departmentid';
	}
	
	if($table_name != '')
		$result = DB_query($sql,$db);
	
	if($result)
	
		echo '{success:true,id:'.DB_Last_Insert_ID($db, $table_name, '').', msg: "'.$sql.'"}';
	
	else
	
		echo '{success:false, msg: '. $sql. '}';
}
//delete data
elseif($action == 'delete'){
	
	if($type == 'group'){
		
		$sql_check = "select count(*) total from tblgrouphistory where groupid=".$_REQUEST['id'];
		$msg = $translate['CANNOT_DELETE_THIS_GROUP'];
		$sql = "DELETE FROM tblgroups WHERE groupid = ".$_REQUEST['id'];
		
	}elseif($type == 'positions'){
		
		$sql_check = "select count(*) total from tblemployeepositions where companypositionid=".$_REQUEST['id'];
		$msg = $translate['CANNOT_DELETE_THIS_POSITION'];
		$sql = "DELETE FROM tblcompanypositions WHERE companypositionid = ".$_REQUEST['id'];
	
	}elseif($type == 'divisions'){
		
		$sql_check = "SELECT count(*) total FROM tbldepartments where divisionid=".$_REQUEST['id'];
		$msg = $translate['CANNOT_DELETE_THIS_DIVISION'];
		$sql = "DELETE FROM tbldivisions WHERE divisionid = ".$_REQUEST['id'];
		
	}elseif($type == 'sections'){
		
		$sql = "DELETE FROM tblsections WHERE sectionid = ".$_REQUEST['id'];
		
	}elseif($type == 'settlement'){
		
		$sql_check = "SELECT COUNT(*) total FROM tblusers WHERE departmentid=".$_REQUEST['id'];
		$msg = $translate['CANNOT_DELETE_THIS_DEPARTMENT'];
		$sql = "DELETE FROM tbldepartments WHERE departmentid = ".$_REQUEST['id'];
	}
	
	if(isset($sql_check)){
		$result = DB_query($sql_check,$db);
		
		if($result && $row = DB_fetch_array($result)){
			
	 		if(Num($row['total']) > 0){
	 			echo "{success:false, msg: '$msg'}";
	 			exit;
	 		}
	 	}
	}
	$result = DB_query($sql,$db);
	
	if(!$result){
		echo '{success: false, msg:'. json_encode($sql). '}';
		
	}else{
		
		echo "{success:true, msg: ".json_encode($sql)."}";
	}
	
}elseif($action == 'upload'){
	//Get posted file's name
	$name = $_FILES['image']['name'];
	$success = false;
	$msg = $translate['YOUR_FILE_WAS_NOT_UPLOADED_PLEASE_TRY_AGAIN'];
	$uploaddir = 'tmp/images/';
	//check image type
	
	// PHP 8: eregi() was removed. SECURITY: also check the extension and the real image content
	$uploadfile = SafeUploadPath($uploaddir, $_FILES['image']['name'], array('jpg', 'jpeg', 'png', 'gif', 'bmp'));
	if(preg_match('#image/#i', $_FILES['image']['type']) && $uploadfile !== false && @getimagesize($_FILES['image']['tmp_name']) !== false){
		//Upload image
		
		if(move_uploaded_file($_FILES['image']['tmp_name'], $uploadfile)){
			$success = true;
			$msg = $translate['IMAGE_SUCCESFULLY_UPLOADED'];
			
		}else{
			//$msg = print_r($_FILES);
			$msg = $uploadfile;
		}
	}
	echo "{success: '$success', msg: '$msg'}";
}

?>
