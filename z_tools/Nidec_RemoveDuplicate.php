<?php
//-------------------------------------------------------------------------------------------
// Coded by: 	Tran Hong Quang - email: quangth@vtm.co.jp
// Purpose of tool: During migrating NIDEC HR database, when append new employee, we create again 
//					Division, Department which have been created in the previous migraing. 
//					
//					This file to move new employees to right department, division, then remove duplicate
//					divisions, departments.
//
//-------------------------------------------------------------------------------------------
include_once('config.php');
include_once('includes/UtilFunctions.inc');

$dbDatabase = 'nidechr';
$db = mysqli_connect($host,$dbuser,$dbpassword,$dbDatabase,$dbport) or die("Couldn't connect to database server");
mysqli_query($db,"SET NAMES 'utf8'");
mysqli_select_db($db,$dbDatabase) or die("Couldn't connect to database $dbDatabase");


function DB_query($sql,&$conn,$errorMessage='',$debugMessage= '',$transaction=false,$TrapErrors=true){
	$debug = 1;
	
	mysqli_query($conn,"SET NAMES 'utf8'");
	$result=mysqli_query($conn,$sql);
	
	if ($debugMessage == '') {
		$debugMessage = _('The SQL that failed was');
	}
	
	if (DB_error_no($conn) != 0){
		$errNo = DB_error_no($conn);
		switch ($errNo) {
			case 2006:
				$errMsg = 'You have not set or set too small the directive max_allowed_packet in configuration file of MySQL';
				break;
			default:
				$errMsg = DB_error_msg($conn);
				break;
		}
		
		if($TrapErrors==true){
			
			echo $errorMessage . '<br>Error Number = ' . $errNo . '. ' . $errMsg;
		
			if ($debug==1){
				echo $debugMessage. "<br>$sql<br>";
			}
		
			if ($transaction){
				$sql = 'rollback';
				DB_query($sql,$conn);
				if (DB_error_no($conn)!=0){
					echo 'Error Rolling Back Transaction';
				}
			}

			exit;
		}
	}
	
	return $result;

}

function DB_Effected_row($conn){
	return mysqli_affected_rows($conn);
}

function DB_fetch_row(&$resultIndex) {

	$rowPointer=mysqli_fetch_row($resultIndex);
	return $rowPointer;
}

function DB_fetch_array(&$resultIndex) {

	$rowPointer=mysqli_fetch_array($resultIndex);
	return $rowPointer;
}

function DB_data_seek(&$resultIndex,$record) {
	mysqli_data_seek($resultIndex,$record);
}

function DB_free_result(&$resultIndex){
	mysqli_free_result($resultIndex);
	unset($resultIndex);
}

function DB_num_rows(&$resultIndex){
	return mysqli_num_rows($resultIndex);
}

function DB_error_no(&$conn){
	return mysqli_errno($conn);
}

function DB_error_msg(&$conn){
	return mysqli_error($conn);
}

function DB_Last_Insert_ID(&$conn,$table,$fieldname){
	return mysqli_insert_id($conn);
}

function MoveOneDivision($db,$divisionName){
	$anyError = false;
	DB_query('BEGIN',$db,'','',true);
	
	$sql =	' SELECT divisionid ' .
			' FROM tbldivisions ' .
			" WHERE division = '$divisionName' " .
			" ORDER BY divisionid ";
	
	$division_result = DB_query($sql,$db,'','',true);
	
	if ($division_result) {
		// Get the ID of the first one.
		$division_row = DB_fetch_array($division_result);
		$mainDivisionID = $division_row['divisionid'];
	
		while($division_row = DB_fetch_array($division_result)){
			$divisionID = $division_row['divisionid'];
			
			// All department of duplicate devision
			$sql =	" SELECT departmentid, departmentname " .
					" FROM tbldepartments " .
					" WHERE (divisionid = $divisionID) ";
			$department_result = DB_query($sql,$db,'','',true);
			
			if ($department_result) {
				while($department_row = DB_fetch_array($department_result)){
					$departmentID = $department_row['departmentid'];
					$departmentName = $department_row['departmentname'];
					
					// Get DepartmentID which has the same name, that we should move all Users of this department to.
					$sql =	" SELECT departmentid " .
							" FROM tbldepartments " .
							" WHERE (divisionid = $mainDivisionID) AND (departmentname='$departmentName') ";
					$result = DB_query($sql,$db,'','',true);
					if ($result) {
						$myrow = DB_fetch_array($result);
						$mainDepartmentID = $myrow['departmentid'];
						if( $result ) {
							DB_free_result($result);
						}
					} else {
						$anyError = true;
					}
					
					if (isset($mainDepartmentID) and (is_numeric($mainDepartmentID))){
						// Update staff
						$sql =	" UPDATE tblusers SET departmentid = $mainDepartmentID " .
								" WHERE (departmentid = $departmentID) ";
						$result = DB_query($sql,$db,'','',true);
					} else {
						$anyError = true;
					}
					
					// Delete duplicate Departments
					$sql =	" DELETE FROM tbldepartments " .
							" WHERE (departmentid = $departmentID) ";
					$result = DB_query($sql,$db,'','',true);
				} // while($department_row
				
				if( $department_result ) {
					DB_free_result($department_result);
				}
											
			} else {
				$anyError = true;
				echo ' Can not get department of devisionID = ' . $divisionID . '<br/>';
			}
			
			// Delete duplicate division
			$sql =	" DELETE FROM tbldivisions " .
					" WHERE (divisionid = $divisionID) "; echo $sql . '<br/>';
			$result = DB_query($sql,$db,'','',true);
						
		} // while($division_row 
	
		if( $division_result ) {
			DB_free_result($division_result);
		}
	} else {
		$anyError = true;
	} // if ($division_result) {
	
	if (!$anyError){
		DB_query('COMMIT',$db);
	}
} // MoveOneDivision

MoveOneDivision($db,'PART-PRODUCTION');		// 1
MoveOneDivision($db,'GA');					// 2
MoveOneDivision($db,'QA-2');				// 3
MoveOneDivision($db,'ACCOUNTING');			// 4
MoveOneDivision($db,'PRODUCTION');			// 5
MoveOneDivision($db,'ISO');					// 6
MoveOneDivision($db,'PRO-ENGINEERING');		// 7
MoveOneDivision($db,'BUSINESS-ADMIN');		// 8
MoveOneDivision($db,'QA-1');				// 9
MoveOneDivision($db,'PRO.CONTROL');			// 10
MoveOneDivision($db,'OKAYA');				// 11
MoveOneDivision($db,'MEINAN');				// 12
MoveOneDivision($db,'SDC');					// 13
MoveOneDivision($db,'PRODUCTION CONTROL');	// 14
MoveOneDivision($db,'HAMAGUCHI');			// 15
MoveOneDivision($db,'PROCUREMENT');			// 16
MoveOneDivision($db,'SYSTEM');				// 17
MoveOneDivision($db,'ENGINEERING');			// 18
MoveOneDivision($db,'VDC');					// 19
MoveOneDivision($db,'PRO-ASSEMBLY');		// 20



?>
