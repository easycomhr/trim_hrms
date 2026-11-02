<?php
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'get';


if($action == 'get'){

	$userId = isset($_REQUEST['user_id']) ? $_REQUEST['user_id'] : '';
	$userName = isset($_REQUEST['user_name']) ? $_REQUEST['user_name'] : '';

	$data = "{success:true";
	$cond = "WHERE 1=1";
	if($userId != ''){
		$cond .= " AND an.userid='$userId'";
	}else if($userName != ''){
		$cond .= " AND us.realname LIKE '%$userName%'";
	}else{
		exit();
	}

	$sql = 	" SELECT an.*, us.realname FROM tblannexcontract an ".
		"LEFT JOIN tblusers us ON us.userid=an.userid ".$cond;

	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);
	
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result)) 
	{
	 	$data .= sprintf("{ 'id': %d, 'userid': '%s', 'realname': '%s', 'annexcontractno': '%s', 'labourcontractid': '%s', 'comment': '%s', 'fromdate': '%s'},"
	 					, $row['annexcontractid'],
	 					$row['userid'],
	 					$row['realname'],
	 					$row['annexcontractno'],
	 					$row['labourcontractid'],
						$row['comment'], 
						$row['fromdate']);
	}
	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);  
	}
	$data .= ']';
		
	$data .= '}';
	echo $data;
	
}else if($action == 'contractno'){

	$userId = isset($_REQUEST['user_id']) ? $_REQUEST['user_id'] : '';

	$data = "{success:true";
	$data .= ", 'rows': [";

	$cond =  "WHERE 1=1";
	if($userId != ''){
		$cond .= " AND userid='$userId' ";
	}

	$sql = "SELECT * FROM tbllabourcontracts $cond ORDER BY contractstartday DESC";
	$result = DB_query($sql, $db);
		
	while($row = DB_fetch_array($result)){
		$data .= sprintf("{'id': '%s', 'name': '%s', 'contractstartday': '%s'},",
				$row['labourcontractid'],
				$row['contractno'],
				$row['contractstartday']);
	}
	DB_free_result($result);
	$data = substr($data, 0, strlen($data) -1);
	$data .= ']';
	$data .= '}';
	
	echo $data;
	
}
//Updat current data
elseif($action == 'update'){

	$table_name = 'tblannexcontract';
	$field_id = 'annexcontractid';
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];
	$annexContractNo = '';

	if($field == 'labourcontractid'){

		$sqlContract = "SELECT userid, contractno FROM tbllabourcontracts WHERE labourcontractid=".$value;
		$resultContract = DB_query($sqlContract, $db);
		$rowContract = DB_fetch_array($resultContract);

		$userId = $rowContract['userid'];
		$contractNo = $rowContract['contractno'];

		$sqlCheck = "SELECT MAX(SUBSTRING(annexcontractno, 1, 3)) AS max FROM tblannexcontract ".
			"WHERE labourcontractid=$value";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		$annexContractId = '001';

		if(Num($rowCheck['max']) > 0){
			$annexContractId = str_pad((Num($rowCheck['max'])+1), 3, 0, STR_PAD_LEFT);
		}

		$annexContractNo = $annexContractId."-PLHDLD-".$contractNo;

		$sql = "UPDATE tblannexcontract SET annexcontractno = '$annexContractNo' WHERE annexcontractid = ".$_REQUEST['id'];
		$result = DB_query($sql, $db);

	}
	
	$sql = "UPDATE $table_name SET $field = '$value' WHERE $field_id = ".$_REQUEST['id'];
	$result = DB_query($sql, $db);
		
	if(!$result){
		echo '{success:'. $sql. '}';
	}else{
		echo "{success:true, annexno: '$annexContractNo'}";
	}
}
//insert new data
elseif($action == 'insert'){

	$userId = isset($_REQUEST['user_id']) ? $_REQUEST['user_id'] : '';

	$sql = "SELECT userid, realname FROM tblusers WHERE userid='$userId'";
	$result = DB_query($sql, $db);

	if(DB_num_rows($result) == 0){
		echo '{success:false, msg: "Mã NV không tồn tại!"}';
		exit();
	}

	$row = DB_fetch_array($result);

	$sql = "INSERT INTO tblannexcontract(userid, fromdate) VALUES('".$userId."', '".date('Y-m-d')."')";
	$result = DB_query($sql, $db);
	
	if($result){
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tblannexcontract', '').', userid:"'.$row['userid'].'", realname:"'.$row['realname'].'"}';
	}else{

	}
		
}elseif($action == 'delete'){

		$sql = "DELETE FROM tblannexcontract WHERE annexcontractid = ".$_REQUEST['id'];
	
	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}

}else if($action == 'general'){

	$annexId = isset($_REQUEST['annex_id']) ? $_REQUEST['annex_id'] : '';

	for($i = 0; $i <= 1; $i++){

		$isIns = $i;

		$sql = 	" SELECT aa.*, ats.allowancename FROM tbl_annex_allowance aa ".
			"LEFT JOIN tblallowancetypes ats ON ats.allowancetypeid=aa.allowance_id ".
			" WHERE annex_id='$annexId' AND aa.is_ins=$isIns";
		$result = DB_query($sql,$db);

		if(DB_num_rows($result) == 0){

			$sqlAllow = "SELECT * FROM tblallowancetypes WHERE is_ins=$isIns";
			$resultAllow = DB_query($sqlAllow, $db);

			while($rowAllow = DB_fetch_array($resultAllow)){

				$allowId = $rowAllow['allowancetypeid'];
				$sqlInsert = "INSERT INTO tbl_annex_allowance (annex_id, allowance_id, is_ins) ".
					"VALUES ('$annexId', '$allowId', $isIns)";
				DB_query($sqlInsert, $db);
			}

			$sql = 	" SELECT aa.*, ats.allowancename FROM tbl_annex_allowance aa ".
				"LEFT JOIN tblallowancetypes ats ON ats.allowancetypeid=aa.allowance_id ".
				" WHERE annex_id='$annexId' AND aa.is_ins=$isIns";
			$result = DB_query($sql,$db);

		}

	}

	$data = "{success:true";

	$sql = 	" SELECT an.* FROM tblannexcontract an ".
		" WHERE annexcontractid='$annexId'";
	$result = DB_query($sql,$db);
	$row = DB_fetch_array($result);
	$isSalary = $row['is_salary'];
	$isAllowTax = $row['is_allowance_ins'];
	$isAllowUnTax = $row['is_allowance_non_ins'];
	$isOther = $row['is_other'];
	$num_row =	4;

	$data .= ", 'rows': [{'id': 'is_salary', 'name': 'Lương', 'is_check': $isSalary},".
		"{'id': 'is_allowance_ins', 'name': 'PC', 'is_check': $isAllowTax},".
		"{'id': 'is_allowance_non_ins', 'name': 'Chế độ và phúc lợi', 'is_check': $isAllowUnTax},".
		"{'id': 'is_other', 'name': 'Khác', 'is_check': $isOther}";

	$data .= ']';

	$data .= '}';
	echo $data;

}else if($action == 'allowance'){

	$annexId = isset($_REQUEST['annex_id']) ? $_REQUEST['annex_id'] : '';
	$isIns = isset($_REQUEST['is_ins']) ? $_REQUEST['is_ins'] : 1;

	$data = "{success:true";

	$sql = 	" SELECT aa.*, ats.allowancename FROM tbl_annex_allowance aa ".
			"LEFT JOIN tblallowancetypes ats ON ats.allowancetypeid=aa.allowance_id ".
			" WHERE annex_id='$annexId' AND aa.is_ins=$isIns";
		$result = DB_query($sql,$db);

		if(DB_num_rows($result) == 0){

			$sqlAllow = "SELECT * FROM tblallowancetypes WHERE is_ins=$isIns";
			$resultAllow = DB_query($sqlAllow, $db);

			while($rowAllow = DB_fetch_array($resultAllow)){

				$allowId = $rowAllow['allowancetypeid'];
				$sqlInsert = "INSERT INTO tbl_annex_allowance (annex_id, allowance_id, is_ins) ".
					"VALUES ('$annexId', '$allowId', $isIns)";
				DB_query($sqlInsert, $db);
			}

			$sql = 	" SELECT aa.*, ats.allowancename FROM tbl_annex_allowance aa ".
				"LEFT JOIN tblallowancetypes ats ON ats.allowancetypeid=aa.allowance_id ".
				" WHERE annex_id='$annexId' AND aa.is_ins=$isIns";
			$result = DB_query($sql,$db);

	}

	$num_row =	DB_num_rows($result);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'id': %d, 'allowance_name': '%s', 'is_check_allowance': %d},"
			, $row['id'],
			$row['allowancename'],
			$row['is_check_allowance']);
	}

	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';
	$data .= '}';
	echo $data;

}elseif($action == 'check_allowance'){

	$id = $_REQUEST['field'];
	$value = $_REQUEST['value'];
	$annexContractNo = '';

	$sql = "UPDATE tbl_annex_allowance SET is_check_allowance = '$value' WHERE id = ".$id;
	$result = DB_query($sql, $db);

	echo "{success:true}";

}elseif($action == 'other'){

	$annexId = isset($_REQUEST['annex_id']) ? $_REQUEST['annex_id'] : '';

	$data = "{success:true";

	$sql = 	" SELECT * FROM tbl_annex_other ao ".
		" WHERE annex_id='$annexId'";
	$result = DB_query($sql,$db);

	$num_row =	DB_num_rows($result);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'id': %d, 'other_content': '%s'},"
			, $row['id'],
			$row['other_content']);
	}

	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}

	$data .= ']';
	$data .= '}';
	echo $data;

}elseif($action == 'update_other'){

	$table_name = 'tbl_annex_other';
	$field_id = 'id';
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];

	$sql = "UPDATE $table_name SET $field = '$value' WHERE $field_id = ".$_REQUEST['id'];
	$result = DB_query($sql, $db);

	if(!$result){
		echo '{success:'. $sql. '}';
	}else{
		echo "{success:true}";
	}
}
//insert new data
elseif($action == 'insert_other'){

	$annexId = isset($_REQUEST['annex_id']) ? $_REQUEST['annex_id'] : '';

	$sql = "INSERT INTO tbl_annex_other(annex_id) VALUES('$annexId')";
	$result = DB_query($sql, $db);

	if($result){
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tbl_annex_other', '').'}';
	}else{

	}

}elseif($action == 'delete_other'){

	$sql = "DELETE FROM tbl_annex_other WHERE id = ".$_REQUEST['id'];

	$result = DB_query($sql,$db);
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}

}
?>
