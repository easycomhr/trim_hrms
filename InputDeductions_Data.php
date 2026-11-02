<?php
	$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'deduction';
	$action = $_REQUEST['action'];
	$pageSecurity = 1;
	$realname = '';
	$date = date("Y-m-d");
	$currentYear = substr($date, 0, 4);
	$currentMonth = substr($date, 5, 2);
	include_once('includes/session.inc');
	
	if($type == 'user'){
		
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
		
	}elseif($type == 'deduction'){
		
		$date = date("Y-m-d");
		
		if($action == 'get'){
			
			$order = 1;
			$data = "{success:true";
			$sql = "SELECT COUNT(*) AS total FROM tblinputdeductions";
			$resultCount = DB_query($sql, $db);
			$rowCount = DB_fetch_array($resultCount);
			$data .= ", 'results': ".$rowCount['total'];
			
			if(Num($rowCount['total']) == 0){
				$data .= ", 'rows': []";
				$data .= '}';
				
			}else{
				
				$data .= ", 'rows': [";
				$sql = "SELECT * FROM tblinputdeductions, tblusers WHERE tblinputdeductions.userid = tblusers.userid AND tblinputdeductions.userid LIKE '%".$_REQUEST['userid']."%' ";
				$result = DB_query($sql, $db);
				
				while($row = DB_fetch_array($result)){
					
					$realname = $row['realname'];
					$data .= sprintf('{"id": %d, "order": %d, "inputdeductionid": %d, "ofyear": %d, "ofmonth": %d, "amount": %lf, "tax": %d, "note": "%s"},',
					 					$row['inputdeductionid'], 
					 					$order,
					 					$row['inputdeductionid'], 
					 					$row['ofyear'],
					 					$row['ofmonth'],
					 					$row['amount'],
					 					$row['tax'],
					 					$row['note']);
					 				$order++;	
				}
				$data .= "], realname: '$realname'}";
				DB_free_result($result);
			} 
			DB_free_result($resultCount);
			echo $data;
			
		}elseif($action == 'tax'){
			$sqlTax = "UPDATE tblinputdeductions SET tax = '".$_REQUEST['value']."' WHERE inputdeductionid = ".$_REQUEST['id'];
			$resultTax = DB_query($sqlTax, $db);

			if($resultTax){
				echo "{success: true}";
			}else{
				echo "{success: false}";
			}
		}elseif($action == 'update'){
			
			$sql = "UPDATE tblinputdeductions SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' WHERE inputdeductionid = ".$_REQUEST['id'];
			
			if(DB_query($sql, $db)){
				
				echo '{success: true,id: \''.$_REQUEST['id'].'\', sql: "'.$sql.'"}';
			
			}else{
				
				echo '{success: false, sql: "'.$sql.'"}';
			}
		
		}elseif($action == 'delete'){
			
			$sql = "DELETE FROM tblinputdeductions WHERE inputdeductionid = ".$_REQUEST['id'];
			DB_query($sql, $db);
			echo "{success: true}";
		
		}elseif($action == 'insert'){
		
			$sqlCheck = "SELECT COUNT(*) AS hasUser FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
			$resultCheck = DB_query($sqlCheck, $db);
			$rowCheck = DB_fetch_array($resultCheck);
			DB_free_result($resultCheck);
			
			if(Num($rowCheck['hasUser']) != 0){
				
				$sql = "SELECT COUNT(*) AS total FROM tblinputdeductions WHERE userid = '".$_REQUEST['userid']."'";
				$resultCount = DB_query($sql, $db);
				$rowCount = DB_fetch_array($resultCount);
				DB_free_result($resultCount);
				
				$sql = "SELECT realname FROM tblusers WHERE userid = '".$_REQUEST['userid']."'";
				$result = DB_query($sql, $db);
				$row = DB_fetch_array($result);
				
				$sql = "INSERT INTO tblinputdeductions(userid, ofyear, ofmonth, amount) VALUES('".$_REQUEST['userid']."', $currentYear, $currentMonth, 0)";
				$resultInsert = DB_query($sql, $db);
				$lastID = DB_Last_Insert_ID($db, 'tblinputdeductions', 'inputdeductionid');
				
				if($resultInsert){
					
					$order = Num($rowCount['total']) + 0 + 1;
					echo '{success: true,msg: "UserValid", order: "'.$order.'", id: \''.$lastID.'\', sql: "'.$sql.'", user: "'.$row['realname'].'"}';
				
				}else{
					
					echo '{success: false, sql: "'.$sql.'"}';
				}
			
			}else{
				
				echo "{success: false, msg: 'UserNotValid'}";
			}
		}
	}
?>