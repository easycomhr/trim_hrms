<?php
$date_format = '%d/%m/%Y';
include_once('includes/session.inc');

$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';
$translate = translate("'EMPLOYEE_ID','DOES_NOT_EXIST','MONTH','HASNT_VALID_DAY_PLEASE_CHOICES_OTHER_MONTH','IS_INVALID',
						'DUPLICATE_OVERTIME_ON','PLEASE_REFRESH_TO_SEE_THAT_RECORD','DATE'",$_SESSION['language']);

if($action == 'insert'){

	$user_id = (isset($_REQUEST['user_id']) and ($_REQUEST['user_id'] != '')) ? $_REQUEST['user_id'] : '0';

	//Check user exist
	$sql = "SELECT realname FROM tblusers WHERE userid='$user_id'";
	$result = DB_query($sql,$db);

	if($result && $row = DB_fetch_array($result)){
		$realName = $row['realname'];
	} else {
		echo "{success:false, msg: '".$translate['EMPLOYEE_ID']."' '".$translate['DOES_NOT_EXIST']."'}";
		exit;
	}

	$date = '0000-00-00';

	$sql = "INSERT INTO tblshiftdurationcheck(userid, iodate) VALUES('$user_id', '$date')";
	$success = DB_query($sql, $db);

	$result = array();
	$result['real_name'] = $realName;
	$result['shiftdurationcheckid'] = DB_Last_Insert_ID($db, 'tblshiftdurationcheck', '');
	$result['success'] = true;

	echo json_encode($result);

}elseif($action == 'update'){

	$userid = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : 0;
	$id = isset($_REQUEST['shiftdurationcheckid']) ? $_REQUEST['shiftdurationcheckid'] : 0;
	$result = array();

	$sqlCheck = "SELECT * FROM tblshiftdurationcheck WHERE shiftdurationcheckid='$id'";
	$resultCheck = DB_query($sqlCheck, $db);
	$rowCheck = DB_fetch_array($resultCheck);

	$ioDate = $rowCheck['iodate'];

	if($ioDate != '0000-00-00' && getLocked($userid, $ioDate, $db)){
		echo "{success:false, msg: 'locked'}";
		return;
	}

	if($_REQUEST['field'] == 'iodate'){

		$ioDate = $_REQUEST['value'];

		$sqlCheck = "SELECT * FROM tblshiftdurationcheck WHERE userid='$userid' AND iodate='$ioDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if(DB_num_rows($resultCheck) != 0){
			echo "{success:false, msg: '".$translate['DATE']." ".date((isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y'),strtotime($ioDate))." ".$translate['IS_INVALID']." ".$translate['PLEASE_REFRESH_TO_SEE_THAT_RECORD']."'}";
			exit;
		}

	}else if($_REQUEST['field'] == 'violate_leave_id' && in_array($_REQUEST['value'], $ARR_VIOLATE_LEAVE_LIMITED)){

		$violateLeaveId = $_REQUEST['value'];
		$tmp = explode("-", $ioDate);

		$year = $tmp[0];
		$month = $tmp[1];
		$lastDay = getLastDayOfMonth($month, $year);

		$fromDate = "$year-$month-01";
		$toDate = "$year-$month-$lastDay";

		$sqlCheck = "SELECT COUNT(*) total FROM tblshiftdurationcheck WHERE userid='$userid' AND violate_leave_id=$violateLeaveId AND iodate BETWEEN '$fromDate' AND '$toDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if(Num($rowCheck['total']) > 0){
			echo "{success:false, msg: 'Chỉ được chọn 1 lần/tháng'}";
			exit;
		}

		$sqlCheck = "SELECT COUNT(*) total FROM tbluserleaves ".
			"WHERE userid='$userid' AND leavetypeid IN (14,15) AND leavedate BETWEEN '$fromDate' AND '$toDate'";
		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);

		if(Num($rowCheck['total']) > 0){
			echo "{success:false, msg: 'Chỉ được chọn 1 lần/tháng'}";
			exit;
		}

	}

	$sqlWork = "SELECT uwh.*, time(fromdatetime) fromtime ,time(todatetime) totime ,getShiftKey('$userid','$ioDate') AS shiftid ".
		" FROM tbluserworkhours uwh ".
		" WHERE userid='$userid' AND dateworked='$ioDate'";
	$resultWork = DB_query($sqlWork,$db);
	$rowWork = DB_fetch_array($resultWork);

	if(DB_num_rows($resultWork) == 0){
		$sql = "UPDATE tblshiftdurationcheck SET ".$_REQUEST['field']." = '".$_REQUEST['value']."' ".
			"WHERE shiftdurationcheckid =$id";

	}else{
		$sql = "UPDATE tblshiftdurationcheck SET ".$_REQUEST['field']." = '".$_REQUEST['value']."', ".
			"shiftid='".$rowWork['shiftid']."', shiftstart='".$rowWork['fromdatetime']."', shiftstart_calc='".$rowWork['fromdatetime']."',".
			"shiftend='".$rowWork['todatetime']."', shiftend_autocalc='".$rowWork['todatetime']."' ".
			"WHERE shiftdurationcheckid=$id";

	}

	DB_query($sql, $db);

	$result['shiftstart'] = $rowWork['fromtime'];
	$result['shiftend'] = $rowWork['totime'];
	$result['shiftid'] = $rowWork['shiftid'];
	$result['success'] = true;
	echo json_encode($result);

}elseif($action == 'delete'){

	$sql = "DELETE FROM tblshiftdurationcheck WHERE shiftdurationcheckid in (".$_REQUEST['id'] . ")";
	$result = DB_query($sql,$db);

	if(!$result){

		setLocked($_REQUEST['userid'],$_REQUEST['iodate'],true,$db);
		echo '{success: false, msg:'. $sql. '}';

	}else{
		echo "{success:true, msg: '$sql'}";
	}

}elseif($action == 'export'){

	set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
	require_once 'PHPExcel.php';
	require_once 'PHPExcel/RichText.php';
	include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

	$fromDate = isset($_REQUEST['from_date']) && $_REQUEST['from_date'] != '' ? $_REQUEST['from_date'] : '';
	$toDate = isset($_REQUEST['to_date']) && $_REQUEST['to_date'] != '' ? $_REQUEST['to_date'] : '';
	$employeeId = isset($_REQUEST['employee_id']) ? $_REQUEST['employee_id'] : '';
	$departmentId = isset($_REQUEST['department_id']) ? $_REQUEST['department_id'] : '';

	$condition = " WHERE iodate BETWEEN '$fromDate' AND '$toDate' ";

	if($employeeId != ''){
		$condition .= " AND us.userid='$employeeId'";
	}elseif($departmentId != '' && Num($departmentId) != 999){
		$condition .= " AND us.departmentid='$departmentId'";
	}

	$border_thin = array (
		'style' => PHPExcel_Style_Border :: BORDER_THIN,
	);

	$border_all = array (
		'borders' => array (
			'top' => $border_thin,
			'left' => $border_thin,
			'right' => $border_thin,
			'bottom' => $border_thin
		)
	);

	$objPHPExcel = new PHPExcel();
	$objPHPExcel->getProperties()->setCreator("VTM VIETNAM");
	$objPHPExcel->getProperties()->setLastModifiedBy("VTM VIET NAM");
	$objPHPExcel->getProperties()->setTitle("Office 2007 XLSX Test Document");
	$objPHPExcel->getProperties()->setSubject("Office 2007 XLSX Test Document");
	$objPHPExcel->getProperties()->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.");
	$objPHPExcel->getProperties()->setKeywords("office 2007 openxml php");
	$objPHPExcel->getProperties()->setCategory("Test result file");

	$objPHPExcel->getActiveSheet()->getPageSetup()->setScale(65);
	$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToHeight(10);
	$objPHPExcel->getActiveSheet()->getPageSetup()->setFitToWidth(21);
	$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setTop(0.2);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setLeft(0.0);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setRight(0.0);
	$objPHPExcel->getActiveSheet()->getPageMargins()->setBottom(0.2);
	$objPHPExcel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(17);
	$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setName('Times New Roman');
	$objPHPExcel->getActiveSheet()->getDefaultStyle()->getFont()->setSize(10);

	$stt = 1;
	$column = array();
	$column[$stt++] = 'A';
	$column[$stt++] = 'B';
	$column[$stt++] = 'C';
	$column[$stt++] = 'D';
	$column[$stt++] = 'E';
	$column[$stt++] = 'F';
	$column[$stt++] = 'G';
	$column[$stt++] = 'H';
	$column[$stt++] = 'I';
	$column[$stt++] = 'J';
	$column[$stt++] = 'K';
	$column[$stt++] = 'L';
	$column[$stt++] = 'M';
	$column[$stt++] = 'N';


	$stt = 1;
	$noCol = $column[$stt++];
	$empIDCol = $column[$stt++];
	$fullNameCol = $column[$stt++];
	$deptCol = $column[$stt++];
	$dateCol = $column[$stt++];
	$timeInCol = $column[$stt++];
	$timeOutCol = $column[$stt++];
	$shiftCol = $column[$stt++];
	$earlyCol = $column[$stt++];
	$lateCol = $column[$stt++];


	$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(7);
	$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($fullNameCol)->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($dateCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($timeInCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($timeOutCol)->setWidth(24);
	$objPHPExcel->getActiveSheet()->getColumnDimension($shiftCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($earlyCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($lateCol)->setWidth(18);

	$beginRow = 1;
	$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(40);
	$objPHPExcel->getActiveSheet()->mergeCells("$noCol$beginRow:$lateCol$beginRow");
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setSize(20);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "ĐI TRỄ VỀ SỚM");

	$beginRow ++;
	$startBorder = $beginRow;
	$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(30);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getFont()->setSize(9);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getFont()->setColor(new PHPExcel_Style_Color(PHPExcel_Style_Color::COLOR_RED));
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$lateCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

	$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "STT");
	$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", "Mã NV");
	$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", "Họ và tên");
	$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", "Phòng ban");
	$objPHPExcel->getActiveSheet()->setCellValue("$dateCol$beginRow", "Ngày");
	$objPHPExcel->getActiveSheet()->setCellValue("$timeInCol$beginRow", "Giờ vào");
	$objPHPExcel->getActiveSheet()->setCellValue("$timeOutCol$beginRow", "Giờ ra");
	$objPHPExcel->getActiveSheet()->setCellValue("$shiftCol$beginRow", "Ca làm việc");
	$objPHPExcel->getActiveSheet()->setCellValue("$earlyCol$beginRow", "Về sớm");
	$objPHPExcel->getActiveSheet()->setCellValue("$lateCol$beginRow", "Đi trễ");

	$sql = "SELECT sdc.* , getShiftkey(sdc.userid,iodate) AS shiftid, us.realname, dp.departmentname, ".
		"DATE_FORMAT(shiftstart, '%H:%i:%s') shiftstart, DATE_FORMAT(shiftend, '%H:%i:%s') shiftend ".
		"FROM tblshiftdurationcheck sdc ".
		"LEFT JOIN tblusers us ON us.userid=sdc.userid ".
		"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".$condition. " ORDER BY us.departmentid, us.realname, sdc.iodate";

	$beginRow++;
	$no = 1;
	$result = DB_query($sql, $db);

	while($row = DB_fetch_array($result)){

		$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", $no++);
		$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", $row['userid']);
		$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", $row['realname']);
		$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", $row['departmentname']);
		$objPHPExcel->getActiveSheet()->setCellValue("$dateCol$beginRow", date('d/m/Y', strtotime($row['iodate'])));
		$objPHPExcel->getActiveSheet()->setCellValue("$timeInCol$beginRow", $row['shiftstart'] == '00:00:00' ? '' : $row['shiftstart']);
		$objPHPExcel->getActiveSheet()->setCellValue("$timeOutCol$beginRow", $row['shiftend'] == '00:00:00' ? '' : $row['shiftend']);
		$objPHPExcel->getActiveSheet()->setCellValue("$shiftCol$beginRow", Num($row['shiftid']) == -1000 ? '' : $row['shiftid']);
		$objPHPExcel->getActiveSheet()->setCellValue("$earlyCol$beginRow", $row['early']);
		$objPHPExcel->getActiveSheet()->setCellValue("$lateCol$beginRow", $row['late']);
		$beginRow++;

	}
	$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$noCol.($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$lateCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

	$objPHPExcel->getActiveSheet()->setTitle('DI_TRE_VE_SOM');
	$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
	$objWriter->save("DI_TRE_VE_SOM.xls");

}else{

	$table_name = '';
	$sort = '';
	$field_list = array('userid', 'realname', 'iodate', 'shiftid', 'shiftstart', 'shiftend', 'early', 'late', 'violate_leave_id');
	$field_id = 'shiftdurationcheckid';

	$fromDate = isset($_REQUEST['from_date']) && $_REQUEST['from_date'] != '' ? $_REQUEST['from_date'] : '';
	$toDate = isset($_REQUEST['to_date']) && $_REQUEST['to_date'] != '' ? $_REQUEST['to_date'] : '';
	$userId = isset($_REQUEST['userid']) && $_REQUEST['userid'] != '' ? $_REQUEST['userid'] : '';
	$departmentId = isset($_REQUEST['department_id']) && $_REQUEST['department_id'] != '' ? $_REQUEST['department_id'] : '';

	$condition = " WHERE iodate BETWEEN '$fromDate' AND '$toDate' ";

	if($userId != ''){
		$condition .= " AND sdc.userid = '$userId'";
	}else if($departmentId != '' && Num($departmentId) != 999){
		$condition .= " AND us.departmentid = '$departmentId'";
	}

	$sort = !isset($_REQUEST['sort'])? 'iodate' : $_REQUEST['sort'];
	$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] != ''))? $_REQUEST['dir'] : 'DESC';

	if ($sort != "") {
		$condition .= " ORDER BY ".$sort." ".$dir;
	}

	$data = "{success:true";

	$sql = "SELECT sdc.* , getShiftkey(sdc.userid,iodate) AS shiftid, us.realname, ".
		"DATE_FORMAT(shiftstart, '%H:%i:%s') shiftstart, DATE_FORMAT(shiftend, '%H:%i:%s') shiftend ".
		"FROM tblshiftdurationcheck sdc ".
		"LEFT JOIN tblusers us ON us.userid=sdc.userid ".$condition;

	$sql_count = "SELECT count(*) total FROM tblshiftdurationcheck sdc ".
		"LEFT JOIN tblusers us ON us.userid=sdc.userid ".$condition;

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

	$totalCount = 0;

	while($row = DB_fetch_array($result)){

		$totalCount = Num($totalCount) + (Num($row['early']) + Num($row['late']));
		$data .= '{id:'. $row[$field_id] .',';//primary key
		//loop through field list to get data

		foreach($field_list as $field){
			$data .= $field . ":'" . addslashes($row[$field]). "',";
		}

		$data = substr($data, 0, strlen($data) -1);
		$data .= '},';
	}

	if(Num($num_row) > 0){
		$data = substr($data, 0, strlen($data) -1);
	}
	$data .= ']';
	$data .= ", 'msg': " .json_encode($sql) ."";
	$data .= ",total_count: '".$totalCount."'";
	$data .= '}';

	echo $data;
}
?>
