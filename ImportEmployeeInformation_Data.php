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
	include_once 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';
	$objReader = PHPExcel_IOFactory::createReaderForFile($uploadfile);
	if (method_exists($objReader, 'setReadDataOnly')) {
		$objReader->setReadDataOnly(true);
	}
	$objPHPExcel = $objReader->load($uploadfile);
	
	//Hash Department
	$hashDepartment = array();
	$sql = "SELECT * FROM tbldepartments";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$deptNameKey = mb_strtolower(trim((string)$row['departmentname']), 'UTF-8');
		$deptCodeKey = mb_strtolower(trim((string)$row['departmentcode']), 'UTF-8');
		if($deptNameKey != '') $hashDepartment[$deptNameKey] = $row['departmentid'];
		if($deptCodeKey != '') $hashDepartment[$deptCodeKey] = $row['departmentid'];
	}
	DB_free_result($result);
	//End Hash Department
	
	//Hash Position
	$hashPosition = array();
	$sql = "SELECT * FROM tblcompanypositions";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$posNameKey = mb_strtolower(preg_replace('/\s+/u', ' ', trim((string)$row['companyposition'])), 'UTF-8');
		$posCodeKey = mb_strtolower(trim((string)$row['position_code']), 'UTF-8');
		if($posNameKey != '') $hashPosition[$posNameKey] = $row['companypositionid'];
		if($posCodeKey != '') $hashPosition[$posCodeKey] = $row['companypositionid'];
	}
	DB_free_result($result);
	//End Hash Position
	
	//Hash Division
	$hashDivision = array();
	$sql = "SELECT * FROM tbldivisions";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$divNameKey = mb_strtolower(preg_replace('/\s+/u', ' ', trim((string)$row['division'])), 'UTF-8');
		$divCodeKey = mb_strtolower(trim((string)$row['division_code']), 'UTF-8');
		if($divNameKey != '') $hashDivision[$divNameKey] = $row['divisionid'];
		if($divCodeKey != '') $hashDivision[$divCodeKey] = $row['divisionid'];
	}
	DB_free_result($result);
	//End Hash Division
	
	//Hash Offices
	$hashOffices = array();
	$sql = "SELECT * FROM tbloffices";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$offCodeKey = mb_strtolower(trim((string)$row['office_code']), 'UTF-8');
		$offNameKey = mb_strtolower(trim((string)$row['officename']), 'UTF-8');
		if($offCodeKey != '') $hashOffices[$offCodeKey] = $row['officeid'];
		if($offNameKey != '') $hashOffices[$offNameKey] = $row['officeid'];
	}
	DB_free_result($result);
	//End Hash Offices
	
	//Hash Education
	$hashEducation = array();
	$sql = "SELECT * FROM tbleducationtypes";
	$result = DB_query($sql,$db);
	while($row=DB_fetch_array($result)){
		$eduKey = mb_strtolower(trim((string)$row['educationtype']), 'UTF-8');
		if($eduKey != '') $hashEducation[$eduKey] = $row['educationtypeid'];
	}
	DB_free_result($result);
	//End Hash Education

	$cardByName = array(
		'nguyễn thị thu thảo' => '3',
		'lê văn kế' => '4',
		'huỳnh thị mai' => '11',
		'nguyễn thị nhung' => '44',
		'hoàng thị thanh minh' => '45',
		'đoàn ngọc hân' => '47',
		'lường thị thu phương' => '52',
		'đỗ thị kim mỹ' => '53',
		'trần thị kim thoa' => '56',
		'ngô cẩm hằng' => '57',
		'hoàng thị xuân' => '71',
		'phan thị thảo sương' => '77',
		'lê thị xuân' => '79',
		'trần thị dung' => '88',
		'huỳnh ngọc mai' => '94',
		'phạm thị diệu' => '98',
		'hoàng đức thành' => '99',
		'lý thị bích trâm' => '100',
		'đỗ thị tuyết nhi' => '101',
		'đặng thị nhàng' => '103',
		'dương thị bình' => '105',
		'nguyễn hoài thương' => '106',
		'ksơr hờ nguyên' => '107'
	);

	$objPHPExcel->setActiveSheetIndex(0);
	$sheet = $objPHPExcel->getActiveSheet();
	$numberRow = $sheet->getHighestRow();
	$count = 0;

	$headerA = mb_strtoupper(trim((string)$sheet->getCell("A1")->getValue()), 'UTF-8');
	$headerD = mb_strtoupper(trim((string)$sheet->getCell("D1")->getValue()), 'UTF-8');
	$headerE = mb_strtoupper(trim((string)$sheet->getCell("E1")->getValue()), 'UTF-8');
	$isEmployeesXlsxFormat = (
		mb_strpos($headerD, 'MÃ NV') !== false ||
		mb_strpos($headerA, 'TK HẠCH TOÁN') !== false ||
		mb_strpos($headerE, 'HỌ VÀ TÊN') !== false
	);

	for($rowIndex = 2; $rowIndex <= $numberRow; $rowIndex++){
		if($isEmployeesXlsxFormat){
			// Định dạng chuẩn file tmp/ta_data/employees.xlsx (15 cột A..O)
			$accCode      = trim((string)$sheet->getCell("A$rowIndex")->getValue());
			$resType      = trim((string)$sheet->getCell("B$rowIndex")->getValue());
			$contractType = trim((string)$sheet->getCell("C$rowIndex")->getValue());
			$userID       = trim((string)$sheet->getCell("D$rowIndex")->getValue());
			$realName     = trim((string)$sheet->getCell("E$rowIndex")->getValue());

			if($userID == '' || $realName == ''){
				continue;
			}

			$birthDay = parse_import_date($sheet->getCell("F$rowIndex")->getValue());
			if($birthDay == '') $birthDay = '0000-00-00';

			$sexRaw = mb_strtolower(trim((string)$sheet->getCell("G$rowIndex")->getValue()), 'UTF-8');
			$nameLower = mb_strtolower($realName, 'UTF-8');
			if($sexRaw == 'nam' || ($sexRaw == '' && (mb_strpos($nameLower, 'văn ') !== false || mb_strpos($nameLower, 'đức ') !== false))){
				$sex = 1;
			}else{
				$sex = 0;
			}

			$joinDate = parse_import_date($sheet->getCell("H$rowIndex")->getValue());
			if($joinDate == '') $joinDate = '0000-00-00';

			$signDate = parse_import_date($sheet->getCell("I$rowIndex")->getValue());
			$probationStart = $joinDate;
			$probationEnd   = ($signDate != '' && $signDate != '0000-00-00') ? $signDate : $probationStart;
			$seniorDate     = $probationEnd;

			$divisionRaw  = trim((string)$sheet->getCell("J$rowIndex")->getValue());
			$divisionNorm = preg_replace('/^(?:BP|PB)\.\s*/iu', '', preg_replace('/\s+/u', ' ', $divisionRaw));
			$divisionID   = '';
			if($divisionNorm != ''){
				$divKey = mb_strtolower($divisionNorm, 'UTF-8');
				if(isset($hashDivision[$divKey])){
					$divisionID = $hashDivision[$divKey];
				}else{
					$divEsc  = DB_escape_string($divisionNorm);
					$divCode = DB_escape_string(mb_strtoupper(mb_substr($divisionNorm, 0, 6, 'UTF-8'), 'UTF-8'));
					DB_query("INSERT INTO tbldivisions (division_code, division, directorname, companyid, phonenumber, faxnumber, note) VALUES ('$divCode', '$divEsc', '', '', '', '', '')", $db);
					$divisionID = DB_Last_Insert_ID($db, 'tbldivisions', 'divisionid');
					$hashDivision[$divKey] = $divisionID;
				}
			}

			$positionRaw  = trim((string)$sheet->getCell("K$rowIndex")->getValue());
			$positionNorm = preg_replace('/\s+/u', ' ', $positionRaw);
			if(mb_strtolower($positionNorm, 'UTF-8') == 'công nhân kiểm hàng'){
				$positionNorm = 'Công nhân kiểm hàng';
			}
			$positionID = '';
			if($positionNorm != ''){
				$posKey = mb_strtolower($positionNorm, 'UTF-8');
				if(isset($hashPosition[$posKey])){
					$positionID = $hashPosition[$posKey];
				}else{
					$posEsc  = DB_escape_string($positionNorm);
					$posCode = 'CD' . str_pad(count($hashPosition) + 1, 2, '0', STR_PAD_LEFT);
					DB_query("INSERT INTO tblcompanypositions (companyposition, position_code, notes) VALUES ('$posEsc', '$posCode', NULL)", $db);
					$positionID = DB_Last_Insert_ID($db, 'tblcompanypositions', 'companypositionid');
					$hashPosition[$posKey] = $positionID;
				}
			}

			$taxCode     = trim((string)$sheet->getCell("L$rowIndex")->getValue());
			$idNumber    = $taxCode;
			$sInsNo      = trim((string)$sheet->getCell("M$rowIndex")->getValue());
			$bankAccount = trim((string)$sheet->getCell("N$rowIndex")->getValue());
			$cardRaw     = trim((string)$sheet->getCell("O$rowIndex")->getValue());

			$divLower = mb_strtolower($divisionNorm, 'UTF-8');
			$posLower = mb_strtolower($positionNorm, 'UTF-8');
			$isOffice = (in_array($divLower, array('tổng vụ', 'bán hàng', 'kế toán')) || in_array($posLower, array('quản lý bán hàng & sản xuất', 'trợ lý quản lý sản xuất'))) ? 1 : 0;

			$noteStr = ($resType != '' || $contractType != '') ? "Cư trú: $resType | HĐ: $contractType" : "";

			$sqlCheckUser = "SELECT userid, employeecardid FROM tblusers WHERE userid='" . DB_escape_string($userID) . "'";
			$resCheckUser = DB_query($sqlCheckUser, $db);
			$existingUser = DB_fetch_array($resCheckUser);
			DB_free_result($resCheckUser);

			if($cardRaw !== ''){
				$employeeCardID = $cardRaw;
			}elseif($existingUser && trim((string)$existingUser['employeecardid']) != ''){
				$employeeCardID = trim((string)$existingUser['employeecardid']);
			}elseif(isset($cardByName[$nameLower])){
				$employeeCardID = $cardByName[$nameLower];
			}elseif(preg_match('/^NV0*(\d+)$/i', $userID, $mCard)){
				$employeeCardID = $mCard[1];
			}else{
				$employeeCardID = $userID;
			}

			$divSqlVal        = ($divisionID !== '' && $divisionID !== null) ? (int)$divisionID : "NULL";
			$statusFromSqlVal = ($probationStart != '' && $probationStart != '0000-00-00') ? "'" . DB_escape_string($probationStart) . "'" : "NULL";
			$userIDEsc        = DB_escape_string($userID);
			$realNameEsc      = DB_escape_string($realName);
			$cardEsc          = DB_escape_string($employeeCardID);
			$taxEsc           = DB_escape_string($taxCode);
			$accEsc           = DB_escape_string($accCode);
			$idNumEsc         = DB_escape_string($idNumber);
			$bankAccEsc       = DB_escape_string($bankAccount);
			$sInsEsc          = DB_escape_string($sInsNo);
			$noteEsc          = DB_escape_string($noteStr);

			if(!$existingUser){
				$sql = "INSERT INTO tblusers(
							userid, departmentid, divisionid, officeid, groupid, groupactionid,
							taxcode, acc_code, password, realname, nickname, nationality, religion,
							married, sex, picturesize, birthdate, birthplace, idnumber,
							idissuedate, idissueplace, passportno, passportissuedate, passportexprieddate,
							passportissueplace, hiredate, employeecardid, employeecode, homeaddress,
							tempaddress, extension, mobilephone, homephone, office_phone, companyemail,
							privateemail, joindate, probationstart, probationend, senior_date,
							terminatedate, terminatedatereg, userstatusid, statusfromdate,
							bankaccountnumber, bank, bankbranch, insurancenumber, healthcareinsurancenumber,
							sidate, fullaccess, pagesize, modulesallowed, blocked, displayrecordsmax,
							theme, language, onmousemove, sys, countryid, is_foreigner, is_office,
							is_lunch_allow, menusystem, flag, notes, is_have_baby
						) VALUES (
							'$userIDEsc', NULL, $divSqlVal, NULL, NULL, NULL,
							'$taxEsc', '$accEsc', NULL, '$realNameEsc', '', NULL, '',
							0, $sex, 0, '$birthDay', '', '$idNumEsc',
							'0000-00-00', '', '', '0000-00-00', '0000-00-00',
							'', '0000-00-00', '$cardEsc', '$userIDEsc', '',
							'', '', '', '', '', '',
							NULL, '$joinDate', '$probationStart', '$probationEnd', '$seniorDate',
							'0000-00-00', '0000-00-00', $WORKING_STATUS_ID, $statusFromSqlVal,
							'$bankAccEsc', '', '', '$sInsEsc', '',
							'0000-00-00', 1, 'A4', '', 0, 0,
							'theme_ultimate', 'vn', 2, 0, 170, 0, $isOffice,
							1, 'horizontal', 0, '$noteEsc', 0
						)";
			}else{
				$sql = "UPDATE tblusers SET
							realname='$realNameEsc',
							sex=$sex,
							employeecardid='$cardEsc',
							employeecode='$userIDEsc',
							is_office=$isOffice,
							joindate='$joinDate',
							probationstart='$probationStart',
							probationend='$probationEnd',
							senior_date='$seniorDate',
							divisionid=$divSqlVal,
							birthdate='$birthDay',
							insurancenumber='$sInsEsc',
							idnumber='$idNumEsc',
							bankaccountnumber='$bankAccEsc',
							taxcode='$taxEsc',
							acc_code='$accEsc',
							userstatusid=$WORKING_STATUS_ID,
							statusfromdate=$statusFromSqlVal,
							countryid=170,
							notes='$noteEsc'
						WHERE userid='$userIDEsc'";
			}
			DB_query($sql, $db);

			// Cập nhật lịch sử trạng thái làm việc (tbluserstatushistory)
			$stDate = ($probationStart != '' && $probationStart != '0000-00-00') ? $probationStart : '2025-10-01';
			$sqlStCheck = "SELECT COUNT(*) total FROM tbluserstatushistory WHERE userid='$userIDEsc' AND userstatusid=$WORKING_STATUS_ID";
			$resStCheck = DB_query($sqlStCheck, $db);
			$rowStCheck = DB_fetch_array($resStCheck);
			DB_free_result($resStCheck);
			if(Num($rowStCheck['total']) == 0){
				DB_query("INSERT INTO tbluserstatushistory(userid, ondate, userstatusid, note) VALUES('$userIDEsc', '$stDate', $WORKING_STATUS_ID, 'Làm việc bình thường')", $db);
			}else{
				DB_query("UPDATE tbluserstatushistory SET ondate='$stDate', note='Làm việc bình thường' WHERE userid='$userIDEsc' AND userstatusid=$WORKING_STATUS_ID", $db);
			}

			// Cập nhật chức danh (tblemployeepositions)
			if($positionID != ''){
				$effDate = ($probationStart != '' && $probationStart != '0000-00-00') ? $probationStart : '2025-10-01';
				$posCommentEsc = DB_escape_string($positionNorm);
				$sqlPosCheck = "SELECT COUNT(*) total FROM tblemployeepositions WHERE userid='$userIDEsc'";
				$resPosCheck = DB_query($sqlPosCheck, $db);
				$rowPosition = DB_fetch_array($resPosCheck);
				DB_free_result($resPosCheck);
				if(Num($rowPosition['total']) == 0){
					DB_query("INSERT INTO tblemployeepositions(effecteddate, companypositionid, userid, comment) VALUES ('$effDate', " . (int)$positionID . ", '$userIDEsc', '$posCommentEsc')", $db);
				}else{
					DB_query("UPDATE tblemployeepositions SET effecteddate='$effDate', companypositionid=" . (int)$positionID . ", comment='$posCommentEsc' WHERE userid='$userIDEsc'", $db);
				}
			}

			// Cập nhật bảo hiểm (tbluserinsurances) nếu có số BHXH
			if($sInsNo != ''){
				$sqlInsCheck = "SELECT COUNT(*) total FROM tbluserinsurances WHERE userid='$userIDEsc'";
				$resInsCheck = DB_query($sqlInsCheck, $db);
				$rowInsCheck = DB_fetch_array($resInsCheck);
				DB_free_result($resInsCheck);
				if(Num($rowInsCheck['total']) == 0){
					DB_query("INSERT INTO tbluserinsurances(userid, insurancenumber, healthcareinsurancenumber, healthplace) VALUES('$userIDEsc', '$sInsEsc', '', '')", $db);
				}else{
					DB_query("UPDATE tbluserinsurances SET insurancenumber='$sInsEsc' WHERE userid='$userIDEsc'", $db);
				}
			}

			$count++;
			continue;
		}

		// Định dạng cũ (43 cột A..AQ)
		$userID = trim((string)$sheet->getCell("A$rowIndex")->getValue());

		if($userID == ''){
			continue;
		}

		$divisionID   = '';
		$departmentID = '';
		$positionID   = '';
		$eduTypeId    = '';

		$realName = trim((string)$sheet->getCell("B$rowIndex")->getValue());
		$nickName = trim((string)$sheet->getCell("C$rowIndex")->getValue());
		$sex = trim((string)$sheet->getCell("D$rowIndex")->getValue());

		if(mb_strtolower($sex, 'UTF-8') == 'nam'){
			$sex = 1;
		}else{
			$sex = 0;
		}

		$employeeCardID = trim((string)$sheet->getCell("E$rowIndex")->getValue());
		$employeeCardID = $employeeCardID == '' ? $userID : str_pad($employeeCardID, 5, '0', STR_PAD_LEFT);

		$isOffice = trim((string)$sheet->getCell("F$rowIndex")->getValue());
		$isOffice = $isOffice == 'YES' ? 1 : 0;

		$joinDate = parse_import_date($sheet->getCell("G$rowIndex")->getValue());
		$probationEnd = parse_import_date($sheet->getCell("H$rowIndex")->getValue());

		$contractNo = trim((string)$sheet->getCell("I$rowIndex")->getValue());
		$contractType = trim((string)$sheet->getCell("J$rowIndex")->getValue());

		$contractStartDay = parse_import_date($sheet->getCell("K$rowIndex")->getValue());
		$contractEndDay = parse_import_date($sheet->getCell("L$rowIndex")->getValue());

		$officeID = $BD_OFFICE_ID;

		$division = trim((string)$sheet->getCell("N$rowIndex")->getValue());
		if($division != ''){
			$divKey = mb_strtolower(preg_replace('/\s+/u', ' ', $division), 'UTF-8');
			if(isset($hashDivision[$divKey])){
				$divisionID = $hashDivision[$divKey];
			}else{
				echo "{success: false, msg: 'Bộ phận $division ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$departmentName = trim((string)$sheet->getCell("O$rowIndex")->getValue());
		if($departmentName != '' ){
			$deptKey = mb_strtolower($departmentName, 'UTF-8');
			if(isset($hashDepartment[$deptKey])){
				$departmentID = $hashDepartment[$deptKey];
			}else{
				echo "{success: false, msg: 'Phòng ban $departmentName ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$position = trim((string)$sheet->getCell("P$rowIndex")->getValue());
		if($position != ''){
			$posKey = mb_strtolower(preg_replace('/\s+/u', ' ', $position), 'UTF-8');
			if(isset($hashPosition[$posKey])){
				$positionID = $hashPosition[$posKey];
			}else{
				echo "{success: false, msg: 'Chức danh $position ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$officePhone = trim((string)$sheet->getCell("Q$rowIndex")->getValue());
		$mobilePhone = trim((string)$sheet->getCell("R$rowIndex")->getValue());
		$companyEmail = trim((string)$sheet->getCell("S$rowIndex")->getValue());
		$extension = trim((string)$sheet->getCell("T$rowIndex")->getValue());
		$homeAddress = trim((string)$sheet->getCell("U$rowIndex")->getValue());
		$tempAddress = trim((string)$sheet->getCell("V$rowIndex")->getValue());
		$homePhone = trim((string)$sheet->getCell("W$rowIndex")->getValue());
		$homePhone = $homePhone == 'Không' ? '' : $homePhone;
		$birthDay = parse_import_date($sheet->getCell("X$rowIndex")->getValue());

		$married = trim((string)$sheet->getCell("Y$rowIndex")->getValue());
		$married = $married == 'YES' ? 1 : 0;

		$religion = trim((string)$sheet->getCell("Z$rowIndex")->getValue());
		$birthPlace = trim((string)$sheet->getCell("AA$rowIndex")->getValue());

		$sInsNo = trim((string)$sheet->getCell("AB$rowIndex")->getValue());
		$hInsNo = trim((string)$sheet->getCell("AC$rowIndex")->getValue());
		$hHospital = trim((string)$sheet->getCell("AD$rowIndex")->getValue());

		$eduType = trim((string)$sheet->getCell("AE$rowIndex")->getValue());
		if($eduType != ''){
			$eduKey = mb_strtolower($eduType, 'UTF-8');
			if(isset($hashEducation[$eduKey])){
				$eduTypeId = $hashEducation[$eduKey];
			}else{
				echo "{success: false, msg: 'Loại học vấn $eduType ".$translate['DOES_NOT_EXIST_AT_USER']." $userID'}";
				exit();
			}
		}

		$eduSchool = trim((string)$sheet->getCell("AF$rowIndex")->getValue());
		$idNumber = trim((string)$sheet->getCell("AG$rowIndex")->getValue());
		$idIssueDate = parse_import_date($sheet->getCell("AH$rowIndex")->getValue());
		$idIssuePlace = trim((string)$sheet->getCell("AI$rowIndex")->getValue());
		$ppNumber = trim((string)$sheet->getCell("AJ$rowIndex")->getValue());
		$ppIssueDate = parse_import_date($sheet->getCell("AK$rowIndex")->getValue());
		$ppExpiredDate = parse_import_date($sheet->getCell("AL$rowIndex")->getValue());
		$ppIssuePlace = trim((string)$sheet->getCell("AM$rowIndex")->getValue());
		$bankAccount = trim((string)$sheet->getCell("AN$rowIndex")->getValue());
		$bank = trim((string)$sheet->getCell("AO$rowIndex")->getValue());
		$taxCode = trim((string)$sheet->getCell("AP$rowIndex")->getValue());
		$accCode = trim((string)$sheet->getCell("AQ$rowIndex")->getValue());

		$divSqlVal  = ($divisionID !== '') ? (int)$divisionID : "NULL";
		$deptSqlVal = ($departmentID !== '') ? (int)$departmentID : "NULL";
		$offSqlVal  = ($officeID !== '') ? (int)$officeID : "NULL";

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
									joindate,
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
								'$joinDate',
								'$probationEnd',
								'$probationEnd',
								 $offSqlVal,
								 $divSqlVal,
								 $deptSqlVal,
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
									is_office='$isOffice',
									joindate='$joinDate',
									probationstart='$joinDate',
									probationend='$probationEnd',
									senior_date='$probationEnd',
									officeid=$offSqlVal,
									divisionid=$divSqlVal,
									departmentid=$deptSqlVal,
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
			}else{
				$sql = "UPDATE tblemployeepositions SET companypositionid=$positionID WHERE userid='$userID'";
				DB_query($sql, $db);
			}
		}
		//End Position
		$count++;
	}
	
	echo "{success: true, result: $count}";
	exit();

	function parse_import_date($raw){
		$val = trim((string)$raw);
		if($val === '' || $val === '0000-00-00'){
			return '';
		}
		if(is_numeric($val)){
			return excel_date($val, 'Y-m-d');
		}
		if(preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $val, $m)){
			return sprintf('%04d-%02d-%02d', (int)$m[3], (int)$m[2], (int)$m[1]);
		}
		if(preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $val, $m)){
			return sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
		}
		return '';
	}
	
	function excel_date($serial, $date_format){
        
        if (Num($serial) == 60) {
            $day = 29;
            $month = 2;
            $year = 1900;
            
            return _format_date($month, $day, $year, $date_format);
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
