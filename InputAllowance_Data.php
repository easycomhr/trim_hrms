<?php
include_once('includes/session.inc');

$action = $_REQUEST['action'];
$type = '';
if($_REQUEST['type'] == ''){
	$type = 'inputAllowance';
}else{
	$type = $_REQUEST['type'];
}
$date = date("Y-m-d");
$currentYear = substr($date, 0, 4);
$currentMonth = substr($date, 5, 2);

if($type == 'inputAllowance'){

	if($action == 'get'){

		$order = 1;
		$data = "{success:true";
		$sql = "SELECT COUNT(*) AS total FROM tblinputaddition WHERE userid = '".$_REQUEST['userid']."'";
		$resultCount = DB_query($sql, $db);
		$rowCount = DB_fetch_array($resultCount);
		$data .= ", 'results': ".$rowCount['total'];

		if(Num($rowCount['total']) == 0){
			$data .= ", 'rows': []";
			$data .= '}';

		}else{

			$data .= ", 'rows': [";
			$sql = "SELECT * FROM tblinputaddition ia ".
				"LEFT JOIN tblusers us ON us.userid=ia.userid ".
				"WHERE ia.userid = '".$_REQUEST['userid']."' ";
			$result = DB_query($sql, $db);

			while($row = DB_fetch_array($result)){

				if(strlen($row['ofmonth']) == 1){
					$row['ofmonth'] = '0'.$row['ofmonth'];
				}

				$data .= sprintf('{"id": %d, "inputallowanceid": %d, "ofyear": %d, "ofmonth": "%s", "realname": "%s", "amount": %lf, "note": "%s", "tax": %d, "order": %d},',
									$row['inputallowanceid'],
									$row['inputallowanceid'],
									$row['ofyear'],
									$row['ofmonth'],
									$row['realname'],
									$row['amount'],
									$row['note'],
									$row['tax'],
									$order);
				$order++;
			}
			$data .= ']}';
			DB_free_result($result);
		}
		DB_free_result($resultCount);
		echo $data;

	}elseif($action == 'tax'){
		$sqlTax = "UPDATE tblinputaddition SET tax = '".$_REQUEST['value']."' WHERE inputallowanceid = ".$_REQUEST['id'];
		$resultTax = DB_query($sqlTax, $db);

		if($resultTax){
			echo "{success: true}";
		}else{
			echo "{success: false}";
		}
	}elseif($action == 'update'){

		$sql = "UPDATE tblinputaddition SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE inputallowanceid = ".$_REQUEST['id'];

		if(DB_query($sql, $db)){

			echo '{success: true,id: \''.$_REQUEST['id'].'\', sql: "'.$sql.'"}';

		}else{

			echo '{success: false, sql: "'.$sql.'"}';
		}

	}elseif($action == 'insert'){

		$sqlCheck = "SELECT COUNT(*) AS hasUser FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if(Num($rowCheck['hasUser']) != 0){

			$sql = "SELECT COUNT(*) AS total FROM tblinputaddition WHERE userid = '".$_REQUEST['userid']."'";
			$result = DB_query($sql, $db);
			$rowCount = DB_fetch_array($result);
			DB_free_result($result);
			$order = Num($rowCount['total']) + 0 + 1;
			$sql = "SELECT realname FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
			$result = DB_query($sql, $db);
			$row = DB_fetch_array($result);
			$sql = "INSERT INTO tblinputaddition(userid, amount, ofmonth, ofyear) VALUES('".$_REQUEST['userid']."', 0, $currentMonth, $currentYear)";
			$resultInsert = DB_query($sql, $db);
			$lastID = DB_Last_Insert_ID($db, 'tblinputaddition', 'inputallowanceid');

			if($resultInsert){

				echo '{success: true, order: '.$order.',msg: "UserValid", id: \''.$lastID.'\', sql: "'.$sql.'", user: "'.$row['realname'].'"}';

			}else{

				echo '{success: false, sql: "'.$sql.'"}';
			}

		}else{

			echo "{success: false, msg: 'UserNotValid'}";
		}

	}elseif($action == 'delete'){

		$sql = "DELETE FROM tblinputaddition WHERE inputallowanceid = ".$_REQUEST['id'];
		DB_query($sql, $db);
		echo "{success: true}";
	}

}elseif($type == 'month'){

	if($action == 'get'){

		$data = "{success:true";
		$data .= ", 'rows': [";

		for($month = 1; Num($month) <=12; $month++){

			if(strlen($month) == 1){

				$month = '0'.$month;

			}else{

				$month = $month;
			}
			$data .= sprintf("{'month': '%s', 'monthString': '%s'},", $month, $month);
		}

		$data .= "]}";
		echo $data;
	}

}elseif($type == 'year'){

	$data = "{success:true";
	$data .= ", 'rows': [";
	$data .= sprintf("{'year': %d},", Num($currentYear) + 1);

	for($year = 0; $year <=5; $year++){
			$data .= sprintf("{'year': %d},", Num($currentYear) - $year);
		}
	$data .= "]}";
	echo $data;

}elseif($type == 'user'){

	if($action == 'get'){

		$data = "{success:true";
		$sql = "SELECT realname FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
		$result = DB_query($sql, $db);

		$row = DB_fetch_array($result);
		$data .= sprintf(", realname: '%s'", $row['realname']);
		DB_free_result($result);
		$data.= "}";
		echo $data;
	}
}
?>