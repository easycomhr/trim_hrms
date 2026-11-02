<?php
include_once('includes/session.inc');

$action = $_REQUEST['action'];
$type = $_REQUEST['type'] == '' ? 'annualLeave' : $_REQUEST['type'];;

$date = date("Y-m-d");
$userId = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$ofYear = isset($_REQUEST['salaryperiod_id']) ? $_REQUEST['salaryperiod_id'] : '';

$currentYear = substr($date, 0, 4);
$currentMonth = substr($date, 5, 2);

if($type == 'annualLeave'){

	if($action == 'get'){

		$sort = !isset($_REQUEST['sort'])? 'realname' : $_REQUEST['sort'];
		$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] == 'DESC'))? 'ASC' : 'DESC';

        if(empty($ofYear)){
            $ofYear = date('Y');
        }

        $sql  = "
            SELECT al.*, us.realname, us.terminatedate
            FROM `annual_leaves` al 
            INNER JOIN `tblusers` us ON us.userid = al.user_id
            WHERE `of_year` = '$ofYear'
        ";

        if(!empty($userId)){
            $sql .= " AND `user_id`='$userId' ";
        }

        $list = BaseService::getList($sql);

        echo json_encode(array(
            'success' => true,
            'results' => count($list),
            'rows' => $list,
        ), JSON_NUMERIC_CHECK);
        exit();

	}elseif($action == 'update'){

		$sql = "UPDATE tblannualleaves SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE annualleaveid = ".$_REQUEST['id'];
		$result = DB_query($sql, $db);
		echo '{success: true,id: \''.$_REQUEST['id'].'\', sql: "'.$sql.'"}';

	}

}elseif($type == 'users'){

	if($action == 'get'){

		$sessionUserID = $_SESSION['UserID'];
		$thisYear = date('Y');

		$sql_count =   "SELECT COUNT(*) total  FROM tblusers WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate>'$thisYear-01-01') ";

		$num_row = 0;
		$result =  DB_query($sql_count,$db);

		if(isset($result)){
			$row = DB_fetch_array($result);
			if(isset($row) && isset($row['total'])){
				$num_row = $row['total'];
			}
		}

		$data = "{success:true";
		$data .= ", 'results': $num_row";

		$sql = "SELECT * FROM tblusers WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate>'$thisYear-01-01') ";

		$result = DB_query($sql,$db);
		$num_row =	DB_num_rows($result);

		$data .= ", 'rows': [";
		$data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
				, "NONE",
				"None");

		while($row = DB_fetch_array($result)){
			$data .= sprintf("{ 'id': '%s', 'real_name': '%s'},"
					, $row['userid'],
					$row['userid'].' -- '. $row['realname']);
		}

		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= ']';
		$data .= ', sql:"'.$sql.'"}';
		echo $data;
	}
}
?>