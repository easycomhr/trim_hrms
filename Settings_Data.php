<?php

header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past
$pageSecurity = 3;
include_once('includes/session.inc');

//Table
$type = (isset($_REQUEST['type']) && $_REQUEST['type'] != '') ? $_REQUEST['type'] : '';
//Action to perform: get, insert, update, delete
$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$translate = translate("'EMPLOYEE_ID','ALREADY_EXIST','DOES_NOT_EXIST','THE_SHIFT_KEY_OF_EMPLOYEE_ID',
						'WORK_SHIFT_IS_BEING_USED_YOU_NOT_DELETE_IT','CAN_NOT_UPDATE_THE_SHIFT_ID_IS_ALREADY_EXISTS'",$_SESSION['language']);

if($action == 'status'){

	$data = "{success:true";

	$sql = 	" SELECT tbluserstatus.* FROM tbluserstatus";
	$result = DB_query($sql,$db);
	$num_row =	DB_num_rows($result);

	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result))
	{
		$data .= sprintf("{ 'id': %d, 'userstatus': '%s' },"
			, $row['userstatusid'],
			$row['userstatus']);
	}

	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';

	$data .= '}';
	echo $data;
	exit();

}elseif($action == 'get'){

	if($type == 'ottypes'){

		$data = "{success:true";
		$sqlCount = "SELECT Count(*) FROM tblovertime";
		$num_row = 0;
		$resultCount = DB_query($sqlCount,$db);
		$num_row =	DB_num_rows($resultCount);
		$data .= ", 'results': $num_row";
		$sqlSection = "SELECT * FROM tblovertime";
		$resultSection = DB_query($sqlSection, $db);
		$data .= ", 'rows': [";

		while($row = DB_fetch_array($resultSection))
		{
			$data .= sprintf("{'id': %d, 'overtimename': '%s', 'fromtime': '%s', 'totime': '%s', 'offtime': '%f', 'otvalueinpercent': '%lf', 'comment': '%s'},",
				$row['overtimeid'],
				$row['overtimename'],
				$row['fromtime'],
				$row['totime'],
				$row['offtime'],
				$row['otvalueinpercent'],
				$row['comment']);
		}
		$data .= "]";
		$data .="}";
		DB_free_result($resultCount);
		DB_free_result($resultSection);
		echo $data;

	}else{

		$master_data = PrepaireData($type);
		$where = BuildCondition($master_data['field_id']);

		if($type == 'users'){

			$where .= " AND userid NOT IN ('admin','tmadm')";

			if(isset($_REQUEST['userid']) && $_REQUEST['userid'] != ''){
				$where .= " AND userid like '". $_REQUEST['userid']. "%'";
			}

			if(isset($_REQUEST['realname']) && $_REQUEST['realname'] != ''){
				$where .= " AND realname like '". $_REQUEST['realname']."%'";
			}

			if(isset($_REQUEST['department_id']) && $_REQUEST['department_id'] != ''){
				$where .= " AND departmentid = '". $_REQUEST['department_id']."'";
			}
		}

		if($type == 'overtime'){
			$active = (isset($_REQUEST['active']) && $_REQUEST['active'] != '') ? $_REQUEST['active'] : '1';
			$where .= " AND active = '". $active ."'";
		}

		if($type=='shiftkeys'){

			if(isset($_REQUEST['userid']) && $_REQUEST['userid'] != ''){
				$where .= " AND us.userid like '". $_REQUEST['userid']. "%'";
			}

			if(isset($_REQUEST['department_id']) && Num($_REQUEST['department_id']) != 0){
				$where .= " AND us.departmentid = '". $_REQUEST['department_id']."'";
			}

			if(isset($_REQUEST['ofmonth']) && $_REQUEST['ofmonth'] != ''){
				$where .= " AND ofmonth = '". $_REQUEST['ofmonth']."'";
			}

			if(isset($_REQUEST['ofyear']) && $_REQUEST['ofyear'] != ''){
				$where .= " AND ofyear = '". $_REQUEST['ofyear']."'";
			}

		}elseif($type=='salaryperiods'){

			$get_all = (isset($_REQUEST['all']) && $_REQUEST['all'] != '') ? $_REQUEST['all'] : 0;

		}
		$data = "{success:true";

		$sql = "SELECT * FROM ". $master_data['table_name']. $where;

		if($type == 'overtime'){

			$sql = "SELECT overtimeid, overtimename, overtimename overtimename1,defaultflag,fromtime, totime, offtime, otvalueinpercent, active, comment FROM ". $master_data['table_name']. $where;
		}
		$sql_count = "SELECT count(*) total FROM ". $master_data['table_name']. $where;

		//Change sql statement
		if($type=='shiftkeys'){
			$sql = "SELECT shiftkeyid, sk.userid, realname name, departmentname department, d01, d02, d03, d04, d05, d06, d07, d08, d09, d10, d11, d12, d13, d14, d15, d16, d17, d18, d19, d20, d21, d22, d23, d24, d25, d26, d27, d28, d29, d30, d31, ofyear, ofmonth FROM tblshiftkeys sk INNER JOIN tblusers us ON sk.userid = us.userid LEFT JOIN tbldepartments dep ON us.departmentid = dep.departmentid " . $where;
			$sql_count = "SELECT count(*) total FROM tblshiftkeys sk INNER JOIN tblusers us ON sk.userid = us.userid LEFT JOIN tbldepartments dep ON us.departmentid = dep.departmentid ". $where;
		}

		$sort = !isset($_REQUEST['sort'])? '' : $_REQUEST['sort'];
		if($sort == '' && $master_data['field_id'] != null && $master_data['field_id'] != '')
			$sort = $master_data['field_id'];

		$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] != ''))? $_REQUEST['dir'] : 'ASC';

		if($type == 'users' && $sort == 'id'){
			$sort = 'userid';
		}

		if($type == 'salaryperiods'){
			$sort = 'fromdate';
			$dir = 'DESC';
		}

		if($sort != '')
			$sql .= " ORDER BY $sort $dir ";

		//echo $sql;
		if(isset($_REQUEST['limit']))
			$limit = $_REQUEST['limit'];

		if(isset($_REQUEST['start']))
			$start = $_REQUEST['start'];

		if(isset($start) && isset($limit))
			$sql .= " limit $start, $limit";

		//total record
		$num_row = 0;
		$result =  DB_query($sql_count,$db);

		if(isset($result)){
			$row = DB_fetch_array($result);
			if(isset($row) && isset($row['total']))
				$num_row = $row['total'];
		}

		$data .= ", 'results': $num_row";

		$data .= ", 'rows': [";
		$result =  DB_query($sql,$db);

		while($row = DB_fetch_array($result)){
			$data .= "{id:'". $row[$master_data['field_id']] ."',";//primary key
			//loop through field list to get data
			foreach($master_data['field_list'] as $field)
				$data .= $field . ":'" . addslashes($row[$field]). "',";
			$data = substr($data, 0, strlen($data) -1);
			$data .= '},';
		}

		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= ']';
		$data .= ",msg:\"$sql\"";
		$data .= '}';

		echo $data;
	}

}elseif($action == 'insert'){

	if($type == 'ottypes'){

		$sqlInsert = "INSERT INTO tblovertime(overtimename, offtime, otvalueinpercent, comment) VALUES ('NEW OTType', 0, 100, '')";
		$resultInsert = DB_query($sqlInsert,$db);
		$id = DB_Last_Insert_ID($db, 'tblovertime', '');

		if($resultInsert){
			echo "{success:true, id: '$id',";

		}else{
			echo '{success:false,';
		}
		echo 'sql:"'.$sqlInsert.'"}';

	}else{
		//default_value
		$master_data = PrepaireData($type);
		$resturn_result = array();

		if($type == 'shiftkeys'){

			$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : 0;
			$ofmonth = isset($_REQUEST['ofmonth']) ? $_REQUEST['ofmonth'] : date("m",time());
			$ofyear = isset($_REQUEST['ofyear']) ? $_REQUEST['ofyear'] : date("Y",time());
			$master_data['default_value'][0] = $userid; // index = 0 is userid
			$master_data['default_value'][35] = $ofmonth; // index = 35 is ofmonth
			$master_data['default_value'][34] = $ofyear; // index = 34 is ofyear
			$sql_check = "SELECT count(*) total FROM tblusers  where userid = '$userid'";
			$result = DB_query($sql_check,$db);

			if($result && $row = DB_fetch_array($result)){

				if(Num($row['total']) == 0){
					echo "{success:false, msg: '".$translate['EMPLOYEE_ID']." $userid ".$translate['DOES_NOT_EXIST']."'}";
					exit;
				}
			}
			$sql_check = "SELECT count(*) total FROM tblshiftkeys t where userid = '$userid' and ofyear = $ofyear and ofmonth = $ofmonth;";
			$result = DB_query($sql_check,$db);

			if($result && $row = DB_fetch_array($result)){

				if(Num($row['total']) > 0){
					echo "{success:false, msg: '".$translate['THE_SHIFT_KEY_OF_EMPLOYEE_ID']." $userid ".$translate['ALREADY_EXIST']." $ofmonth/$ofyear'}";
					exit;
				}
			}

		}elseif($type == 'workshifts'){

			$shiftid = 0; //Default value
			//Get max shiftID
			$sql = 'SELECT shiftid FROM tblworkshifts t order by shiftid desc limit 1;';
			$result =  DB_query($sql,$db);

			if($result && $row = DB_fetch_array($result)){
				$shiftid = $row['shiftid'];
			}
			//Increment $shiftid by 1
			$shiftid = Num($shiftid) +1;
			$master_data['default_value'] = array($shiftid,'New Shift Name', date("H:i:s",time()), date("H:i:s",time()), 0, 1, 1, 0,'','','', 0);
			$resturn_result['shiftid'] = $shiftid;
		}

		$sql = "INSERT INTO ". $master_data['table_name']. "(". join(",", $master_data['field_list']). ") VALUES('". join("','", $master_data['default_value']). "')";

		if($master_data['table_name'] != '')
			$result = DB_query($sql,$db);

		if($result){
			$resturn_result['success'] = true;
			$resturn_result['id'] = DB_Last_Insert_ID($db, $master_data['table_name'], '');

		}else{
			$resturn_result['success'] = false;
		}
		echo json_encode($resturn_result);
	}

}elseif($action == 'update'){

	$day = substr($_REQUEST['field'], 1, 2);
	$month = isset($_REQUEST['ofmonth']) ? $_REQUEST['ofmonth'] : '0';
	$_REQUEST['ofyear'] = isset($_REQUEST['ofyear']) ? $_REQUEST['ofyear'] : '0';
	$_REQUEST['userid'] = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';

	if((Num($day) + 0) >= 16 && (Num($day) + 0) <= 31){
		$month = Num($month) - 1;
	}
	if(strlen($month) == 1){
		$month = '0'.$month;

	}else{
		$month = $month;
	}
	$dateworked = $_REQUEST['ofyear'].'-'.$month.'-'.$day;
	$sql = "SELECT locked FROM tbluserworkhours WHERE userid='".$_REQUEST['userid']."' AND dateworked='$dateworked'";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);
	DB_free_result($result);

	if(Num($row['locked']) == 0){

		if($type == 'ottypes'){

			$field = $_REQUEST['field'];
			$sqlUpdate = "UPDATE tblovertime SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE overtimeid = ".$_REQUEST['id'];
			$resultUpdate = DB_query($sqlUpdate,$db);
			echo $sqlUpdate ;
			echo $field ;

			if($resultUpdate)
				echo '{success:true,id:'.DB_Last_Insert_ID($db, 'section_flag', '').', msg: '.json_encode($sqlUpdate).'}';

			else
				echo '{success:false, msg: '. $sqlUpdate. '}';

		}else{

			$master_data = PrepaireData($type);

			if($type == 'workshifts' && $_REQUEST['field'] == 'shiftid'){

				$sql = "SELECT count(*) total FROM ".$master_data['table_name']. " WHERE shiftid='".$_REQUEST['value']."' AND workshiftid <> '".$_REQUEST['id']."'";
				$result =  DB_query($sql,$db);

				if($result && $row = DB_fetch_array($result)){

					if(Num($row['total']) > 0){
						echo "{success:true, error: '".$translate['CAN_NOT_UPDATE_THE_SHIFT_ID_IS_ALREADY_EXISTS']."',msg:".json_encode($sql)."}";
						exit;
					}
				}
			}

			$sql = "UPDATE " . $master_data['table_name'] . " SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE " .$master_data['field_id'] . " = ".$_REQUEST['id'];

			if($master_data['table_name'] != '')
				$result = DB_query($sql,$db);

			else
				$result = false;

			if(!$result){
				echo "{success: false, msg:'$sql '}";

			}else{

				//if(strpos($_REQUEST['field'], 'd') == 0){
				if(preg_match('/d\d{2}/', $_REQUEST['field'])){

					$selected_date = substr($_REQUEST['field'], 1);
					$month = $_REQUEST['ofmonth'];
					$year = $_REQUEST['ofyear'];

					if(Num($selected_date) >15){
						$month = Num($month) -1;
					}

					if(Num($month) < 1){
						$month = 12;
						$year = Num($year) -1;
					}

					if(checkdate(Num($month), Num($selected_date), Num($year))){

						$on_date = $year.'-'.$month.'-'.$selected_date;
						NIDEC_GetOTByDefault($_REQUEST['userid'], $_REQUEST['value'], $on_date);
					}
				}
				echo "{success:true, msg:". json_encode($sql)."}";

			}
		}

	}else{
		echo "{success: false, msg: 'locked'}";
	}

}elseif($action == 'delete'){

	if($type == 'ottypes'){

		$sqlDelete = "DELETE FROM tblovertime WHERE overtimeid = ".$_REQUEST['id'];
		$resultDelete = DB_query($sqlDelete, $db);

		if($resultDelete)
			echo '{success}';

		else
			echo '{fail}';

	}else{

		$master_data = PrepaireData($type);
		$return_result = array();

		if($type == 'workshifts'){

			//Get shiftid
			$shift_id = -1000;
			$sql = "SELECT shiftid FROM tblworkshifts WHERE workshiftid='".$_REQUEST['id']."';";
			$result =  DB_query($sql,$db);
			if($result && $row = DB_fetch_array($result)){
				$shift_id = $row['shiftid'];
			}

			$sql = "DELETE FROM ". $master_data['table_name'] ." WHERE ". $master_data['field_id']. " = '".$_REQUEST['id']."'";
			$result = DB_query($sql,$db);
			$return_result['success'] = $result ? true : false;

		}else{

			if($type == 'users'){

				$userid = $_REQUEST['id'];
				$sql = "DELETE FROM tbleducationhistory WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblemployeepositions WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblfamilyinfo WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblsalaryhistory WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbluserleaves WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbluserqualifications WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbluserskills WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbluserstatushistory WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbluserworkinghistory WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblovertimelist WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblshiftdurationcheck WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblshiftkeys WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblauditlogin WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tblfinaltimesheet WHERE userid='$userid'";
				DB_query($sql, $db);
				$sql = "DELETE FROM tbldetailusersalarybymonthhistories WHERE userid='$userid'";
				DB_query($sql, $db);

				$return_result['msg'] = $userid;

			}else{

				$return_result['msg'] = $sql;

			}

			$sql = "DELETE FROM ". $master_data['table_name'] ." WHERE ". $master_data['field_id']. " = '".$_REQUEST['id']."'";
			$result = DB_query($sql,$db);

			$return_result['success'] = $result ? true : false;

		}

		echo json_encode($return_result);
	}

}elseif($action == 'detail'){
	//Only User

	$master_data = PrepaireData($type);
	$where = BuildCondition();

	if($type == 'users'){

		$not_work = isset($_REQUEST['not_work'])  ? $_REQUEST['not_work']: 0;

		$where .= " AND us.sys=0";

		if(Num($not_work) == 1){
			$where .= " AND (us.terminatedate!='0000-00-00' AND us.terminatedate IS NOT NULL AND us.terminatedate!='' AND us.terminatedate<='".date('Y-m-d')."')";
		}else{
			$where .= " AND (us.terminatedate='0000-00-00' OR us.terminatedate IS NULL OR us.terminatedate='' OR us.terminatedate>'".date('Y-m-d')."')";
		}

		$reqUserId = (isset($_REQUEST['userid']) && $_REQUEST['userid'] != '') ? $_REQUEST['userid'] : ((isset($_REQUEST['userid']) && $_REQUEST['userid'] != '') ? $_REQUEST['userid'] : '');
		if($reqUserId != ''){
			$where .= " AND us.userid LIKE '%". $reqUserId . "%'";
		}

		if(isset($_REQUEST['realname']) && $_REQUEST['realname'] != ''){
			$where .= " AND us.realname like '%". $_REQUEST['realname']."%'";
		}

		if(isset($_REQUEST['department_id']) && Num($_REQUEST['department_id']) != 0){
			$where .= " AND us.departmentid = '". $_REQUEST['department_id']."'";
		}
	}
	$data = "{success:true";

	$joinEp = "LEFT JOIN (SELECT ep1.* FROM tblemployeepositions ep1 INNER JOIN (SELECT userid, MAX(employeepositionid) AS max_id FROM tblemployeepositions GROUP BY userid) ep2 ON ep1.employeepositionid = ep2.max_id) ep ON us.userid = ep.userid";
	$sql = "SELECT us.userid, COALESCE(NULLIF(dp.departmentname, ''), dv.division) AS departmentname, us.birthdate, us.realname, us.nickname, cp.companyposition FROM tblusers us $joinEp LEFT JOIN tblcompanypositions cp ON ep.companypositionid = cp.companypositionid LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid LEFT JOIN tbldivisions dv ON us.divisionid = dv.divisionid ".  $where;
	$sql_count = "SELECT count(*) total  FROM tblusers us $joinEp LEFT JOIN tblcompanypositions cp ON ep.companypositionid = cp.companypositionid LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid LEFT JOIN tbldivisions dv ON us.divisionid = dv.divisionid ". $where;
	//Re-asign field name
	$master_data['field_list'] = array('departmentname', 'realname','birthdate', 'nickname', 'companyposition');
	//echo $sql;
	$sort = !isset($_REQUEST['sort'])? 'us.userid' : $_REQUEST['sort'];

	if($sort == 'id' || $sort == 'userid')
		$sort = 'us.userid';
	$dir = (isset($_REQUEST['dir']))? $_REQUEST['dir'] : 'ASC';

	if($sort != '')
		$sql .= " ORDER BY $sort $dir ";

	if(isset($_REQUEST['limit']))
		$limit = $_REQUEST['limit'];

	if(isset($_REQUEST['start']))
		$start = $_REQUEST['start'];

	if(isset($start) && isset($limit))
		$sql .= " limit $start, $limit";
	//total record
	$num_row = 0;
	$result =  DB_query($sql_count,$db);

	if(isset($result)){
		$row = DB_fetch_array($result);

		if(isset($row) && isset($row['total']))
			$num_row = $row['total'];
	}

	$data .= ", 'results': $num_row";

	$data .= ", 'rows': [";
	$result =  DB_query($sql,$db);

	while($row = DB_fetch_array($result)){
		$data .= "{id:'". $row[$master_data['field_id']] ."',";//primary key
		//loop through field list to get data

		foreach($master_data['field_list'] as $field)
			$data .= $field . ":'" . addslashes($row[$field]). "',";
		$data = substr($data, 0, strlen($data) -1);
		$data .= '},';
	}

	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';
	$data .= ",msg:" . json_encode($sql);
	$data .= '}';

	echo $data;

}elseif($action == 'debug'){

	$userid =  (isset($_REQUEST['userid']) && $_REQUEST['userid'] != '') ? $_REQUEST['userid'] : '-1';
	$date =  (isset($_REQUEST['date']) && $_REQUEST['date'] != '') ? $_REQUEST['date'] : '';

	$sql = "SELECT getUserData('$userid', '$date')";
	$result =  DB_query($sql,$db);

	if($row = DB_fetch_row($result)){
		echo isset($row[0]) ? $row[0] : '{}';

	}else{

		echo '{}';
	}

}elseif($action == 'getname'){

	$userid =  (isset($_REQUEST['userid']) && $_REQUEST['userid'] != '') ? $_REQUEST['userid'] : '-1';

	$sql = "SELECT realname FROM tblusers WHERE userid ='$userid' limit 1;";
	$result =  DB_query($sql,$db);
	$data = "{success:false, msg: '".$translate['EMPLOYEE_ID']." ".$translate['DOES_NOT_EXIST']."'}";

	if($row = DB_fetch_array($result)){

		$data = "{success:true";
		$data .= ", realname:".json_encode($row['realname']);
		$data .= "}";
	}
	echo $data;
	exit;

}if($action == 'getstatus'){

	$userid = (isset($_REQUEST['userid']) && $_REQUEST['userid'] != '') ? $_REQUEST['userid'] : '-1';

	$sql = "select userstatus from tbluserstatus ust left join tblusers us ON ust.userstatusid = us.userstatusid WHERE userid = '$userid' limit 1;";
	$result =  DB_query($sql,$db);
	$data = "{success:false, msg: '".$translate['EMPLOYEE_ID']." ".$translate['DOES_NOT_EXIST']."'}";

	if($row = DB_fetch_array($result)){
		$data = "{success:true";
		$data .= ", userstatus:".json_encode($row['userstatus']);
		$data .= "}";
	}
	echo $data;
	exit;
}

function PrepaireData($type){
	$table_name = '';
	$field_list = array();
	$default_value_list = array();
	$field_id = '';

	if(!isset($type) || $type == '')
		return array('table_name' => 'empty', 'field_list' => $field_list, 'field_id' => $field_id);

	switch($type){

		case 'offices':
			$table_name = 'tbloffices';
			$field_list = array('officename', 'office_code', 'notes');
			$default_value_list = array('New Office', '', '');
			$field_id = 'officeid';
			break;

		case 'countries':
			$table_name = 'tblcountries';
			$field_list = array('country', 'abbreviation', 'countryareacode');
			$default_value_list = array('New Country', '', '');
			$field_id = 'countryid';
			break;

		case 'skills':
			$table_name = 'tblskills';
			$field_list = array('skill', 'comment', 'allowance');
			$default_value_list = array('New Skill', '', 0);
			$field_id = 'skillid';
			break;

		case 'qualification':
			$table_name = 'tblqualifications';
			$field_list = array('qualification', 'comment');
			$default_value_list = array('New Qualification', '');
			$field_id = 'qualificationid';
			break;

		case 'contracttype':
			$table_name = 'tblcontracttypes';
			$field_list = array('contracttypename', 'comment');
			$default_value_list = array('Loại HĐ mới', '');
			$field_id = 'contracttypeid';
			break;

		case 'familyrelations':
			$table_name = 'tblfamilyrelations';
			$field_list = array('familyrelation', 'comment');
			$default_value_list = array('New Relation', '');
			$field_id = 'familyrelationid';
			break;

		case 'educationtypes':
			$table_name = 'tbleducationtypes';
			$field_list = array('educationtype', 'comment');
			$field_id = 'educationtypeid';
			$default_value_list = array('New Education', '');
			break;

		case 'levelgrades':
			$table_name = 'tbllevelgrades';
			$field_list = array('levelgrade', 'comment');
			$field_id = 'levelgradeid';
			$default_value_list = array('New Level', '');
			break;

		case 'userstatus':
			$table_name = 'tbluserstatus';
			$field_list = array('userstatusnumber', 'userstatus', 'notes');
			$default_value_list = array('0', 'Normal Working', '');
			$field_id = 'userstatusid';
			break;

		case 'salaryperiods':
			$table_name = 'tblsalaryperiods';
			$field_list = array('salaryperiodname', 'fromdate', 'todate', 'standardworkingday', 'is_month13', 'is_lock');
			$default_value_list = array(date("F",time()), date("Y-m-d",time()), date("Y-m-d",time()), '24', 0, 0);
			$field_id = 'salaryperiodid';
			break;

		case 'shiftkeys':
			$table_name = 'tblshiftkeys';
			$field_list = array('userid', 'name', 'department', 'd01', 'd02', 'd03', 'd04', 'd05', 'd06', 'd07', 'd08', 'd09', 'd10', 'd11', 'd12', 'd13', 'd14', 'd15', 'd16', 'd17', 'd18', 'd19', 'd20', 'd21', 'd22', 'd23', 'd24', 'd25', 'd26', 'd27', 'd28', 'd29', 'd30', 'd31', 'ofyear', 'ofmonth');
			$default_value_list = array('0', '0', '0', '0', '0', '0', '0', '0', '0','0', '0', '0', '0', '0', '0', '0', '0', '0','0', '0', '0', '0', '0', '0', '0', '0','0', '0', '0', '0', '0', '0', '0', '0', '0', '0');
			$field_id = 'shiftkeyid';
			break;

		case 'workshifts':
			$table_name = 'tblworkshifts';
			$field_list = array('shiftid','shiftname', 'workstart', 'workend', 'nightshift', 'defaultotearlyid', 'defaultotlateid', 'dayoff', 'color', 'lunch_start', 'lunch_end', 'active');
			$default_value_list = array(0, date("H:i:s",time()), date("H:i:s",time()), 0, 1, 1, '', 0, '','', '', 0);
			$field_id = 'workshiftid';
			break;

		case 'users':
			$table_name = 'tblusers';
			$field_list = array('departmentid', 'officeid', 'realname', 'nickname');
			$default_value_list = array('New workshift', '', '', '');
			$field_id = 'userid';
			break;

		case 'overtime':
			$table_name = 'tblovertime';
			$field_list = array('overtimename', 'overtimename1', 'defaultflag', 'fromtime', 'totime', 'offtime', 'comment');
			$default_value_list = array('New OverTime', '', '', '');
			$field_id = 'overtimeid';
			break;

		case 'leavetypes':
			$table_name = 'tblleavetypes';
			$field_list = array('leavetype' , 'paidrate', 'comment');
			$default_value_list = array('New LeveType', '0', '');
			$field_id = 'leavetypeid';
			break;

		case 'section':
			$table_name = 'tblsections';
			$field_list = array('sectionid', 'sectionname');
			$field_id = 'sectionid';
			break;

	}

	return array('table_name' => $table_name, 'field_list' => $field_list, 'field_id' => $field_id, 'default_value' => $default_value_list);
}

function BuildCondition($default_sort = null){
	$sort = !isset($_REQUEST['sort'])? '' : $_REQUEST['sort'];

	if($sort == '' && $default_sort != null && $default_sort != '')
		$sort = $default_sort;

	$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] != ''))? $_REQUEST['dir']: 'DESC';
	$filter = isset($_REQUEST['filter'])?$_REQUEST['filter']:'';

	$where = " 0 = 0 ";

	if(isset($_REQUEST['ofmonth']) && $_REQUEST['ofmonth'] != ''){
		$where .= ' AND ofmonth='. $_REQUEST['ofmonth'];
	}

	if(isset($_REQUEST['ofyear']) && $_REQUEST['ofyear'] != ''){
		$where .= ' AND ofyear='. $_REQUEST['ofyear'];
	}
	$qs = '';

	if (is_array($filter)){

		for ($i=0;$i<count($filter);$i++){

			switch($filter[$i]['data']['type']){

				case 'string' : $qs .= " AND ".$filter[$i]['field']." LIKE '%".$filter[$i]['data']['value']."%'"; Break;
				case 'list' :

					if (strstr($filter[$i]['data']['value'],',')){
						$fi = explode(',',$filter[$i]['data']['value']);
						for ($q=0;$q<count($fi);$q++){
							$fi[$q] = "'".$fi[$q]."'";
						}
						$filter[$i]['data']['value'] = implode(',',$fi);
						$qs .= " AND ".$filter[$i]['field']." IN (".$filter[$i]['data']['value'].")";

					}else{

						$qs .= " AND ".$filter[$i]['field']." = '".$filter[$i]['data']['value']."'";
					}

					break;
				case 'boolean' : $qs .= " AND ".$filter[$i]['field']." = ".($filter[$i]['data']['value']); Break;
				case 'numeric' :

					switch ($filter[$i]['data']['comparison']){
						case 'eq' : $qs .= " AND ".$filter[$i]['field']." = ".$filter[$i]['data']['value']; Break;
						case 'lt' : $qs .= " AND ".$filter[$i]['field']." < ".$filter[$i]['data']['value']; Break;
						case 'gt' : $qs .= " AND ".$filter[$i]['field']." > ".$filter[$i]['data']['value']; Break;
					}

					break;
				case 'date' :

					switch ($filter[$i]['data']['comparison']){
						case 'eq' : $qs .= " AND ".$filter[$i]['field']." = '".date('Y-m-d',strtotime($filter[$i]['data']['value']))."'"; Break;
						case 'lt' : $qs .= " AND ".$filter[$i]['field']." < '".date('Y-m-d',strtotime($filter[$i]['data']['value']))."'"; Break;
						case 'gt' : $qs .= " AND ".$filter[$i]['field']." > '".date('Y-m-d',strtotime($filter[$i]['data']['value']))."'"; Break;
					}
					break;
			}
		}
		$where .= $qs;
	}

	if ($sort != ""){
		//$where .= " ORDER BY ".$sort." ".$dir;
	}
	return ' WHERE ' . $where;
}

function CheckExists($table_name, $key_field, $key_value){
	global $db;
	$exist = false;
	$sql = "SELECT count(*) total FROM $table_name WHERE $key_field = '$key_value';";
	$result =  DB_query($sql,$db);

	if($result && $row = DB_fetch_array($result)){

		if(Num($row['total']) > 0)
			$exist = true;
	}
	return $exist;
}

?>