<?php
	include_once('includes/session.inc');
	$uploaddir = 'tmp/';

	$translate = translate("'DEPARTMENT','SECTION','TITLE','DIVISION','OFFICE','EDUCATION',
							'THE_LEVEL_GRADE_EDUCATION','LANGUAGE','THE_LEVEL_GRADE_LANGUAGE',
							'COMPANY_POSITION','DOES_NOT_EXIST_AT_USER'",$_SESSION['language']);
	
	// SECURITY: only Excel files may be uploaded, file name is sanitized (no .php upload / path traversal)
$uploadfile = SafeUploadPath($uploaddir, $_FILES['fileupload']['name'], array('xls', 'xlsx'));

	if($uploadfile === false || !move_uploaded_file($_FILES['fileupload']['tmp_name'], $uploadfile)){
		echo '{success:false, msg:'.json_encode($_FILES['fileupload']['name']).'}';
		exit;
	}
	set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
	include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
	$objReader = PHPExcel_IOFactory::createReader('Excel5');
	$objPHPExcel = $objReader->load($uploadfile);
	
	//Hash Department
	$hashDepartment = array();
	$sql = "SELECT * FROM tbldepartments";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$hashDepartment[$row['departmentname']] = $row['departmentid'];
	}
	DB_free_result($result);
	//End Hash Department
	
	//Hash Position
	$hashPosition = array();
	$sql = "SELECT * FROM tblcompanypositions";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$hashPosition[trim($row['companyposition'])] = $row['companypositionid'];
	}
	DB_free_result($result);
	//End Hash Posiotion
	
	//Hash Division
	$hashDivision = array();
	$sql = "SELECT * FROM tbldivisions";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$hashDivision[$row['division_code']] = $row['divisionid'];
	}
	DB_free_result($result);
	//End Hash Division
	
	//Hash Offices
	$hashOffices = array();
	$sql = "SELECT * FROM tbloffices";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$hashOffices[$row['office_code']] = $row['officeid'];
	}
	DB_free_result($result);
	//End Hash Offices
	
	//Hash Education
	$hashEducation = array();
	$sql = "SELECT * FROM tbleducationtypes";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$hashEducation[mb_strtoupper($row['educationtype'], 'UTF-8')] = $row['educationtypeid'];
	}
	DB_free_result($result);
	//End Hash Education
	
	$objPHPExcel->setActiveSheetIndex(0);
	$numberRow = count($objPHPExcel->getActiveSheet()->getRowDimensions());
	$count = 0;

	for($rowIndex = 2; $rowIndex <= $numberRow; $rowIndex++){
		
		$userID = trim($objPHPExcel->getActiveSheet()->getCell("A$rowIndex")->getValue());

		if($userID == ''){
			continue;
		}

		$realName = $objPHPExcel->getActiveSheet()->getCell("B$rowIndex")->getValue();
		$nickName = trim($objPHPExcel->getActiveSheet()->getCell("C$rowIndex")->getValue());
		$sex = trim($objPHPExcel->getActiveSheet()->getCell("D$rowIndex")->getValue());

		if($sex == 'Nam'){
			$sex = 1;
		}else{
			$sex = 0;
		}

		$employeeCardID = trim($objPHPExcel->getActiveSheet()->getCell("E$rowIndex")->getValue());
		$employeeCardID = $employeeCardID == '' ? $userID : str_pad($employeeCardID, 5, 0, STR_PAD_LEFT);

		$isOffice = trim($objPHPExcel->getActiveSheet()->getCell("F$rowIndex")->getValue());
		$isOffice = $isOffice == 'YES' ? 1 : 0;

		$joinDate = trim($objPHPExcel->getActiveSheet()->getCell("G$rowIndex")->getValue());

		if(is_numeric($joinDate)){
			$joinDate = $joinDate == '' ? $joinDate : excel_date($joinDate, 'Y-m-d');
		}else if($joinDate != ''){
			$tmp = explode("/", $joinDate);
			$joinDate = $tmp[2]."-".$tmp[1]."-".$tmp[0];
		}

		$probationEnd = trim($objPHPExcel->getActiveSheet()->getCell("H$rowIndex")->getValue());

		if(is_numeric($probationEnd)){
			$probationEnd = $probationEnd == '' ? $probationEnd : excel_date($probationEnd, 'Y-m-d');
		}else if($probationEnd != ''){
			$tmp = explode("/", $probationEnd);
			$probationEnd = $tmp[2]."-".$tmp[1]."-".$tmp[0];
		}

		$contractNo = trim($objPHPExcel->getActiveSheet()->getCell("I$rowIndex")->getValue());
		$contractType = trim($objPHPExcel->getActiveSheet()->getCell("J$rowIndex")->getValue());

		$contractStartDay = trim($objPHPExcel->getActiveSheet()->getCell("K$rowIndex")->getValue());
		$contractStartDay = $contractStartDay == '' ? $contractStartDay : excel_date($contractStartDay, 'Y-m-d');

		$contractEndDay = trim($objPHPExcel->getActiveSheet()->getCell("L$rowIndex")->getValue());
		$contractEndDay = $contractEndDay == '' ? $contractEndDay : excel_date($contractEndDay, 'Y-m-d');

        $officeID = $BD_OFFICE_ID;

		$division = trim($objPHPExcel->getActiveSheet()->getCell("N$rowIndex")->getValue());
		if($division != ''){
			if(isset($hashDivision[$division])){
				$divisionID = $hashDivision[$division];
			}else{
				echo "{success: false, msg: 'Bộ phận $division ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$departmentName = trim($objPHPExcel->getActiveSheet()->getCell("O$rowIndex")->getValue());
        $departmentName = mb_strtoupper($departmentName, 'UTF-8');

		if($departmentName != '' ){
			if(isset($hashDepartment[$departmentName])){
				$departmentID = $hashDepartment[$departmentName];
			}else{
				echo "{success: false, msg: 'Phòng ban $departmentName ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$position = trim($objPHPExcel->getActiveSheet()->getCell("P$rowIndex")->getValue());
		$position = mb_strtoupper($position, 'UTF-8');

		if($position != ''){
			if(isset($hashPosition[$position])){
				$positionID = $hashPosition[$position];
			}else{
				echo "{success: false, msg: 'Chức danh $position ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$officePhone = trim($objPHPExcel->getActiveSheet()->getCell("Q$rowIndex")->getValue());
		$mobilePhone = trim($objPHPExcel->getActiveSheet()->getCell("R$rowIndex")->getValue());
		$companyEmail = trim($objPHPExcel->getActiveSheet()->getCell("S$rowIndex")->getValue());
		$extension = trim($objPHPExcel->getActiveSheet()->getCell("T$rowIndex")->getValue());
		$homeAddress = trim($objPHPExcel->getActiveSheet()->getCell("U$rowIndex")->getValue());
		$tempAddress = trim($objPHPExcel->getActiveSheet()->getCell("V$rowIndex")->getValue());
		$homePhone = trim($objPHPExcel->getActiveSheet()->getCell("W$rowIndex")->getValue());
		$homePhone = $homePhone == 'Không' ? '' : $homePhone;
		$birthDay = trim($objPHPExcel->getActiveSheet()->getCell("X$rowIndex")->getValue());

		if(is_numeric($birthDay)){
			$birthDay = $birthDay == '' ? $birthDay : excel_date($birthDay, 'Y-m-d');
		}else if($birthDay != ''){
			$tmp = explode("/", $birthDay);
			$birthDay = $tmp[2]."-".$tmp[1]."-".$tmp[0];
		}

		$married = trim($objPHPExcel->getActiveSheet()->getCell("Y$rowIndex")->getValue());
		$married = $married == 'YES' ? 1 : 0;

		$religion = trim($objPHPExcel->getActiveSheet()->getCell("Z$rowIndex")->getValue());
		$birthPlace = trim($objPHPExcel->getActiveSheet()->getCell("AA$rowIndex")->getValue());

		$sInsNo = trim($objPHPExcel->getActiveSheet()->getCell("AB$rowIndex")->getValue());
		$hInsNo = trim($objPHPExcel->getActiveSheet()->getCell("AC$rowIndex")->getValue());
		$hHospital = trim($objPHPExcel->getActiveSheet()->getCell("AD$rowIndex")->getValue());

		$eduType = trim($objPHPExcel->getActiveSheet()->getCell("AE$rowIndex")->getValue());
        $eduType = mb_strtoupper($eduType, 'UTF-8');
		if($eduType != ''){
			if(isset($hashEducation[$eduType])){
				$eduTypeId = $hashEducation[$eduType];
			}else{
				echo "{success: false, msg: 'Loại học vấn $eduType ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$eduSchool = trim($objPHPExcel->getActiveSheet()->getCell("AF$rowIndex")->getValue());

		$idNumber = trim($objPHPExcel->getActiveSheet()->getCell("AG$rowIndex")->getValue());

		$idIssueDate = trim($objPHPExcel->getActiveSheet()->getCell("AH$rowIndex")->getValue());
		$idIssueDate = $idIssueDate == '' ? $idIssueDate : excel_date($idIssueDate, 'Y-m-d');

		$idIssuePlace = trim($objPHPExcel->getActiveSheet()->getCell("AI$rowIndex")->getValue());

		$ppNumber = trim($objPHPExcel->getActiveSheet()->getCell("AJ$rowIndex")->getValue());

		$ppIssueDate = trim($objPHPExcel->getActiveSheet()->getCell("AK$rowIndex")->getValue());
		$ppIssueDate = $ppIssueDate == '' ? $ppIssueDate : excel_date($ppIssueDate, 'Y-m-d');

		$ppExpiredDate = trim($objPHPExcel->getActiveSheet()->getCell("AL$rowIndex")->getValue());
		$ppExpiredDate = $ppExpiredDate == '' ? $ppExpiredDate : excel_date($ppExpiredDate, 'Y-m-d');

		$ppIssuePlace = trim($objPHPExcel->getActiveSheet()->getCell("AM$rowIndex")->getValue());

		$bankAccount = trim($objPHPExcel->getActiveSheet()->getCell("AN$rowIndex")->getValue());
		$bank = trim($objPHPExcel->getActiveSheet()->getCell("AO$rowIndex")->getValue());
		$taxCode = trim($objPHPExcel->getActiveSheet()->getCell("AP$rowIndex")->getValue());
		$accCode = trim($objPHPExcel->getActiveSheet()->getCell("AQ$rowIndex")->getValue());

		$sql = "SELECT COUNT(*) total FROM tblusers WHERE userid='$userID'";
		$result = DB_query($sql, $db);
		$row = DB_fetch_array($result);
		DB_free_result($result);

		if(Num($row['total']) == 0){
			
			$sql = "INSERT INTO tblusers(
									userid, 
									realname, 
									sex,
									nickname,
									employeecardid,
									is_office,
									probationstart,
									probationend,
									senior_date,
									officeid,
									divisionid,
									departmentid,
									office_phone,
									mobilephone,
									companyemail,
									extension,
									homeaddress,
									tempaddress, 
									homephone, 
									birthdate, 
									married,
									religion,
									birthplace, 
									insurancenumber,
									healthcareinsurancenumber,
									idnumber,
									idissuedate, 
									idissueplace,
									passportno,
									passportissuedate,
									passportexprieddate,
									passportissueplace,
									bankaccountnumber,
									bank,
									taxcode,
									acc_code
									)".
					" VALUES(   '$userID', 
								'$realName', 
								 $sex,
								'$nickName',
								'$employeeCardID',
								'$isOffice',
								'$joinDate',
								'$probationEnd',
								'$probationEnd',
								 $officeID,
								 $divisionID,
								 $departmentID,
								'$officePhone',
								'$mobilePhone',
								'$companyEmail',
								'$extension',
								'$homeAddress',
								'$tempAddress',
								'$homePhone',
								'$birthDay',
								'$married',
								'$religion',
								'$birthPlace',
								'$sInsNo',
								'$hInsNo',
								'$idNumber',
								'$idIssueDate',
								'$idIssuePlace',
								'$ppNumber',
								'$ppIssueDate',
								'$ppExpiredDate',
								'$ppIssuePlace',
								'$bankAccount',
								'$bank',
								'$taxCode',
								'$accCode')";

		}else{
			$sql = "UPDATE tblusers SET
									realname='$realName', 
									sex=$sex,
									nickname='$nickName',
									employeecardid='$employeeCardID',
									is_office='$employeeCardID',
									joindate='$joinDate',
									probationstart='$joinDate',
									probationend='$probationEnd',
									senior_date='$probationEnd',
									officeid='$officeID',
									divisionid='$divisionID',
									departmentid='$departmentID',
									office_phone='$officePhone',
									mobilephone='$mobilePhone',
									companyemail='$companyEmail',
									extension='$extension',
									homeaddress='$homeAddress',
									tempaddress='$tempAddress',
									homephone='$homePhone',
									birthdate='$birthDay',
									married='$married',
									religion='$religion',
									birthplace='$birthPlace',
									insurancenumber='$sInsNo',
									healthcareinsurancenumber='$hInsNo',
									idnumber='$idNumber',
									idissuedate='$idIssueDate',
									idissueplace='$idIssuePlace',
									passportno='$ppNumber',
									passportissuedate='$ppIssueDate',
									passportexprieddate='$ppExpiredDate',
									passportissueplace='$ppIssuePlace',
									bankaccountnumber='$bankAccount',
									bank='$bank',
									taxcode='$taxCode',
									acc_code='$accCode'
					WHERE userid='$userID'";
				
		}

		$result = DB_query($sql, $db);

		if($joinDate != ''){

			$sql = "SELECT COUNT(*) total FROM tbluserstatushistory WHERE userid='$userID' AND ondate='$joinDate'";
			$result = DB_query($sql, $db);
			$row = DB_fetch_array($result);
			DB_free_result($result);

			if(Num($row['total']) == 0){
				$sql = "INSERT INTO tbluserstatushistory(userid, ondate, userstatusid) VALUES('$userID', '$joinDate', $WORKING_STATUS_ID)";
				DB_query($sql, $db);
			}

		}

		if($contractNo != ''){
			
			$sql = "SELECT COUNT(*) total FROM tbllabourcontracts WHERE userid='$userID' AND contractno='$contractNo'";
			$result = DB_query($sql, $db);
			$row = DB_fetch_array($result);
			DB_free_result($result);
			
			if(Num($row['total']) == 0){
				$sql = "INSERT INTO tbllabourcontracts(userid, contractno, contractstartday, contractendday, workingterm) ".
					"VALUES('$userID', '$contractNo', '$contractStartDay', '$contractEndDay', '$contractType')";
				DB_query($sql, $db);
			}
			
		}

		if($sInsNo != ''){

			$sql = "SELECT COUNT(*) total FROM tbluserinsurances WHERE userid='$userID'";
			$result = DB_query($sql, $db);
			$row = DB_fetch_array($result);
			DB_free_result($result);

			if(Num($row['total']) == 0){
				$sql = "INSERT INTO tbluserinsurances(userid, insurancenumber, healthcareinsurancenumber, healthplace) ".
                    "VALUES('$userID', '$sInsNo', '$hInsNo', '$hHospital')";
				DB_query($sql, $db);
			}else{
                $sql = "UPDATE tbluserinsurances SET insurancenumber='$sInsNo', healthcareinsurancenumber='$hInsNo', healthplace='$hHospital' ".
                    "WHERE userid='$userID'";
                DB_query($sql, $db);
            }

		}

		if($eduType != '') {
			$sqlCheck = "SELECT userid FROM tbleducationhistory WHERE userid='$userID' AND educationtypeid='$eduTypeId'";
			$resultCheck = DB_query($sqlCheck, $db);

			if (DB_num_rows($resultCheck) == 0) {
				$sql = "INSERT INTO tbleducationhistory(userid, educationtypeid, place) " .
					"VALUES('$userID', '$eduTypeId', '$eduSchool')";
				DB_query($sql, $db);
			}
		}

		//Position
		if($positionID != ''){

			$sql = "SELECT COUNT(*) total FROM tblemployeepositions WHERE userid='$userID'";
			$result = DB_query($sql, $db);
			$rowPosition = DB_fetch_array($result);
			DB_free_result($result);
			if(Num($rowPosition['total']) == 0){
				$sql = "INSERT INTO tblemployeepositions(companypositionid, userid) VALUES ($positionID, '$userID')";
				DB_query($sql, $db);
			}
		}
		//End Posiotion
		$count++;
		
	}
	
	$totalRow = Num($numberRow) - 1;
	echo "{success: true, result: $count}";
	exit();
	
	function excel_date($serial, $date_format){
        
        if (Num($serial) == 60) {
            $day = 29;
            $month = 2;
            $year = 1900;
            
            return $this->_format_date($month, $day, $year, $date_format);
        }
        else if (Num($serial) < 60) {
            $serial++;
        }
        
        $l = Num($serial) + 68569 + 2415019;
        $n = floor(( 4 * Num($l) ) / 146097);
        $l = Num($l) - floor(( 146097 * Num($n) + 3 ) / 4);
        $i = floor(( 4000 * ( Num($l) + 1 ) ) / 1461001);
        $l = Num($l) - floor(( 1461 * Num($i) ) / 4) + 31;
        $j = floor(( 80 * Num($l) ) / 2447);
        $day = Num($l) - floor(( 2447 * Num($j) ) / 80);
        $l = floor(Num($j) / 11);
        $month = Num($j) + 2 - ( 12 * Num($l) );
        $year = 100 * ( Num($n) - 49 ) + Num($i) + Num($l);
        return _format_date($month, $day, $year, $date_format);
    }
    function _format_date($month, $day, $year, $format){
    	$separator = stripos($format, '-') > 0 ? '-' : '/';
    	$arr_format = preg_split('/-|\//', $format);
    	$arr_format = array_flip($arr_format);
    	$arr_format = array_change_key_case($arr_format, CASE_LOWER);
    	$arr_format['y'] = $year;
    	$arr_format['m'] = $month;
    	$arr_format['d'] = $day;
    	$ret_val = '';
    	foreach($arr_format as $key => $value){
    		$ret_val .= str_pad($value, 2, '0', STR_PAD_LEFT) . $separator;
    	}
    	if(strlen($ret_val) > 1)
    		$ret_val = substr($ret_val, 0, strlen($ret_val) - 1);
    	return $ret_val;
    }
?>