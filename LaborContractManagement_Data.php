<?php 
include_once('includes/session.inc');

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$employeeID = isset($_REQUEST['EmployeeID']) ? $_REQUEST['EmployeeID'] : '';
$condition = '';
//Get data

if($action == 'get'){

	$employeeName = isset($_REQUEST['EmployeeName']) ? $_REQUEST['EmployeeName'] : '';
	$laborDeptId = isset($_REQUEST['LaborDeptId']) ? $_REQUEST['LaborDeptId'] : '';
	$laborTypeId = isset($_REQUEST['LaborTypeId']) ? $_REQUEST['LaborTypeId'] : '';
	$statusId = isset($_REQUEST['StatusId']) ? $_REQUEST['StatusId'] : 0;
	$nowDay = date('Y-m-d');

	if ($employeeID != ''){

		$cond ="WHERE lc.userid='$employeeID' ";

		$sql =  "SELECT lc.*, us.realname, dp.departmentname FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid  ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid  ".
			$cond.
			"ORDER BY lc.contractstartday DESC ";
		
	}else{

		$cond = "WHERE 1=1 ";

		if($employeeName != '') {
			$cond .= " AND us.realname LIKE '%$employeeName%' ";
		}

		if($laborDeptId != '' && Num($laborDeptId) != 999){
			$cond .= " AND us.departmentid='$laborDeptId' ";
		}

		if($laborTypeId != ''){
			$cond .= " AND lc.contracttypeid='$laborTypeId' ";
		}

		if(Num($statusId) != 0){
			if(Num($statusId) == 1){
				$cond .= " AND (us.terminatedate='0000-00-00' OR us.terminatedate>'$nowDay') ";
			}else{
				$cond .= " AND (us.terminatedate<>'0000-00-00' AND us.terminatedate<='$nowDay') ";
			}
		}

		$sql =  "SELECT lc.*, us.realname, dp.departmentname FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid  ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid  ".
			"INNER JOIN (SELECT MAX(contractstartday) AS maxdate, userid FROM tbllabourcontracts GROUP BY userid) mx
				ON lc.contractstartday = mx.maxdate AND lc.userid=mx.userid ".
			$cond.
			"ORDER BY lc.contractstartday DESC ";

	}

	$result = DB_query($sql,$db);
	$num_row = DB_num_rows($result);

	$data = "{success:true";
	$data .= ", 'results': $num_row";
	$data .= ", 'rows': [";

	while($row = DB_fetch_array($result)){

		if($row['contractendday'] == '0000-00-00'){
			$row['contractendday'] = '';
		}

		$data .= sprintf("{ 'id': %d, 'userid': '%s', 'realname': '%s', 'departmentname': '%s', 'contractno': '%s', 'workingterm': '%s','contractstartday': '%s', 'contractendday': '%s','contracttypeid': '%d','comment': '%s'},"
			, $row['labourcontractid'],
			$row['userid'],
			$row['realname'],
			$row['departmentname'],
			$row['contractno'],
			$row['workingterm'],
			$row['contractstartday'],
			$row['contractendday'],
			$row['contracttypeid'],
			$row['comment']);
	}

	$totalAll = '';
	$totalActive = '';
	$totalTerminate = '';

	if(Num($statusId) != 0){
		if(Num($statusId) == 1){
			$totalActive = $num_row;
		}else{
			$totalTerminate = $num_row;
		}
	}else{
		$totalAll = $num_row;

		$condActive = $cond." AND (us.terminatedate='0000-00-00' OR us.terminatedate>'$nowDay') ";

		$sqlCount =  "SELECT lc.*, us.realname, dp.departmentname FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid  ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid  ".
			"INNER JOIN (SELECT MAX(contractstartday) AS maxdate, userid FROM tbllabourcontracts GROUP BY userid) mx
				ON lc.contractstartday = mx.maxdate AND lc.userid=mx.userid ".$condActive;
		$resultCount = DB_query($sqlCount, $db);
		$totalActive = DB_num_rows($resultCount);

		$condTerminate = $cond." AND (us.terminatedate<>'0000-00-00' AND us.terminatedate<='$nowDay') ";

		$sqlCount =  "SELECT lc.*, us.realname, dp.departmentname FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid  ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid  ".
			"INNER JOIN (SELECT MAX(contractstartday) AS maxdate, userid FROM tbllabourcontracts GROUP BY userid) mx
				ON lc.contractstartday = mx.maxdate AND lc.userid=mx.userid ".$condTerminate;
		$resultCount = DB_query($sqlCount, $db);
		$totalTerminate = DB_num_rows($resultCount);
	}

	$data = substr($data, 0, strlen($data) -1);
	$data .= '],sql:'.json_encode($sql).'';
	$data .= ",total: '".$num_row."',total_active: '".$totalActive."',total_terminate: '".$totalTerminate."'}";
	echo $data;

}elseif($action == 'update'){
	
	$field = $_REQUEST['field'];
	$value = $_REQUEST['value'];
	$id = $_REQUEST['id'];
	$contractNo = '';
	$contractInfo = '';

	$sql = "UPDATE tbllabourcontracts SET `$field`='$value' WHERE labourcontractid=$id";
	DB_query($sql, $db);

	$sql = "SELECT * FROM tbllabourcontracts WHERE labourcontractid=$id";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);

	$userId = $row['userid'];
	$contractEnd = $row['contractendday'];
	$contractStart = $row['contractstartday'];
	$tmpStart = explode("-", $contractStart);
	$tmpEnd = explode("-", $contractEnd);

	$baseContractTypeId = $row['contracttypeid'];

	if($field == 'contractstartday'){

		$tmp = explode("-", $contractStart);
		$curYear = $tmp[0];

		$sqlUser = "SELECT officeid, realname FROM tblusers WHERE userid='$userId'";
		$resultUser = DB_query($sqlUser, $db);
		$rowUser = DB_fetch_array($resultUser);

		$isHN = $rowUser['officeid'] == $HN_OFFICE_ID ? true : false;

		if($isHN){
			$sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
				"WHERE is_old=0 AND contractno LIKE '%HN/$curYear-HDLD' AND labourcontractid<>$id";
		}else{
			$sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
				"WHERE is_old=0 AND contractno LIKE '%$curYear-HDLD' AND contractno NOT LIKE '%HN/$curYear-HDLD' AND labourcontractid<>$id";
		}

		$resultCheck = DB_query($sqlCheck, $db);
		$rowCheck = DB_fetch_array($resultCheck);
		$contractId = '001';

		if(Num($rowCheck['max']) > 0){
			$contractId = str_pad((Num($rowCheck['max'])+1), 3, 0, STR_PAD_LEFT);
		}

		$contractNo = $contractId;

		if($isHN){
			$contractNo .= "HN";
		}

		$contractNo .= "/$curYear-HDLD";

		$sql = "UPDATE tbllabourcontracts SET `contractno`='$contractNo' WHERE labourcontractid=$id";
		DB_query($sql, $db);

	}

	if(($field == 'contractstartday' || $field == 'contractendday') && Num($baseContractTypeId) != 3){

		$sql = "SELECT * FROM tbllabourcontracts WHERE userid='$userId' AND contractstartday<'$contractStart'";
		$result = DB_query($sql, $db);
		$countContract = DB_num_rows($result) + 1;

		$contractInfo = "Lần $countContract";

		$workingTerm = '';
		$year = 0;

		if($contractEnd == '' || $contractEnd == '0000-00-00'){
			$workingTerm = 'Vô thời hạn';
		}else if($contractStart != '' && $contractStart != '0000-00-00'){
			if($tmpEnd[0] > $tmpStart[0]){

				if($tmpEnd[1] >= $tmpStart[1]){
					$count = Num($tmpEnd[0]) - Num($tmpStart[0]);
					if(Num($tmpEnd[1]) - Num($tmpStart[1]) == 11){
						$count++;
					}

					$workingTerm = $count." năm";
				}else{

					if(Num($tmpEnd[0]) - Num($tmpStart[0]) > 1){
						$count = Num($tmpEnd[0]) - Num($tmpStart[0]);
						$workingTerm = $count." năm";
					}else{
						$count = (12 - Num($tmpStart[1])) + Num($tmpEnd[1]);

						if(Num($tmpStart[2]) == 1 && $tmpEnd[2] == getLastDayOfMonth($tmpEnd[1], $tmpEnd[0])){
							$count++;
						}

						$workingTerm = $count." tháng";
					}

				}
			}else if($tmpEnd[0] == $tmpStart[0]){
				if(Num($tmpEnd[1]) - Num($tmpStart[1]) == 11){
					$workingTerm = "1 năm";
				}else{
					$count = Num($tmpEnd[1]) - Num($tmpStart[1]);

					if(Num($tmpStart[2]) == 1 && $tmpEnd[2] == getLastDayOfMonth($tmpEnd[1], $tmpEnd[0])){
						$count++;
					}

					$workingTerm = $count." tháng";
				}
			}
		}

		if($contractStart != ''){
			$year = $tmpStart[0];
		}

		if($workingTerm == 'Vô thời hạn'){ //Indefinite
			$contractInfo = "Lần 3";
			$contractTypeId = 2;
		}else{
			$contractTypeId = 1;
		}

		$contractInfo .= " ($workingTerm) $year";

		$sqlUpdate = "UPDATE tbllabourcontracts SET workingterm='$contractInfo', contracttypeid='$contractTypeId' WHERE labourcontractid=$id";
		DB_query($sqlUpdate, $db);

	}

	echo "{success: true, new_contract: '".$contractNo."', contract_info: '".$contractInfo."'}";
	exit();

}
//insert new data
elseif($action == 'insert'){

	$userId = $_REQUEST['user_id'];
	$today = date('Y-m-d');
	$now = explode("-", $today);
	$curYear = $now[0];

	$sqlUser = "SELECT us.officeid, us.realname, dp.departmentname FROM tblusers us ".
		"LEFT JOIN tbldepartments dp ON dp.departmentid=us.departmentid ".
		"WHERE us.userid='$userId'";
	$resultUser = DB_query($sqlUser, $db);

	if(DB_num_rows($resultUser) == 0){
		echo '{success:false, msg: "Mã NV không tồn tại!"}';
		exit();
	}

	$rowUser = DB_fetch_array($resultUser);
	$isHN = Num($rowUser['officeid']) == 6 ? true : false;
	$realName = $rowUser['realname'];
	$department = $rowUser['departmentname'];

	if($isHN){
		$sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
			"WHERE is_old=0 AND contractno LIKE '%HN/$curYear-HDLD'";
	}else{
		$sqlCheck = "SELECT MAX(SUBSTRING(contractno, 1, 3)) AS max FROM tbllabourcontracts ".
			"WHERE is_old=0 AND contractno LIKE '%$curYear-HDLD' AND contractno NOT LIKE '%HN/$curYear-HDLD'";
	}

	$resultCheck = DB_query($sqlCheck,$db);
	$rowCheck = DB_fetch_array($resultCheck);
	$contractId = '001';

	if(Num($rowCheck['max']) > 0){
		$contractId = str_pad((Num($rowCheck['max'])+1), 3, 0, STR_PAD_LEFT);
	}

	$contractNo = $contractId;

	if($isHN){
		$contractNo .= "HN";
	}

	$contractNo .= "/$curYear-HDLD";

	$sql = "INSERT INTO tbllabourcontracts(`userid`, `contracttypeid`, `contractno`,`contractstartday`) VALUES('$userId','1', '$contractNo', '$today')";
	$result = DB_query($sql,$db);

	if($result)
		echo '{success:true,id:'.DB_Last_Insert_ID($db, 'tbllabourcontracts', '').', contract_no: "'.$contractNo.'", user_id: "'.$userId.'", real_name: "'.$realName.'", department: "'.$department.'"}';
	else
		echo '{success:false, msg: "'. $sql. '"}';

}
//delete data
elseif($action == 'delete'){

	$sql = "DELETE FROM tbllabourcontracts WHERE labourcontractid = ".$_REQUEST['id'];
	$result = DB_query($sql, $db);
	
	if(!$result){
		echo '{success: false, msg:'. $sql. '}';
	}else{
		echo "{success:true, msg: $sql}";
	}
	
}else if($action == 'contracttype'){

	$data = "{success:true";
	$data .= ", 'rows': [";

	$sql = "SELECT * FROM tblcontracttypes ORDER BY contracttypeid";
	$result = DB_query($sql, $db);

	while($row = DB_fetch_array($result)){
		$data .= sprintf("{'id': '%s', 'name': '%s'},",
			$row['contracttypeid'],
			$row['contracttypename']);
	}
	DB_free_result($result);
	$data = substr($data, 0, strlen($data) -1);
	$data .= ']';
	$data .= '}';

	echo $data;

}else if($action == 'export'){

	set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
	require_once 'PHPExcel.php';
	require_once 'PHPExcel/RichText.php';
	include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

	$employeeName = isset($_REQUEST['EmployeeName']) ? $_REQUEST['EmployeeName'] : '';
	$laborDeptId = isset($_REQUEST['LaborDeptId']) ? $_REQUEST['LaborDeptId'] : '';
	$laborTypeId = isset($_REQUEST['LaborTypeId']) ? $_REQUEST['LaborTypeId'] : '';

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
	$contractNoCol = $column[$stt++];
	$contractTypeCol = $column[$stt++];
	$infoCol = $column[$stt++];
	$startDateCol = $column[$stt++];
	$endDateCol = $column[$stt++];
	$noteCol = $column[$stt++];
	$statusCol = $column[$stt++];


	$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(7);
	$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($fullNameCol)->setWidth(25);
	$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($contractNoCol)->setWidth(20);
	$objPHPExcel->getActiveSheet()->getColumnDimension($contractTypeCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($infoCol)->setWidth(24);
	$objPHPExcel->getActiveSheet()->getColumnDimension($startDateCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($endDateCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($noteCol)->setWidth(18);
	$objPHPExcel->getActiveSheet()->getColumnDimension($statusCol)->setWidth(18);

	$beginRow = 1;
	$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(40);
	$objPHPExcel->getActiveSheet()->mergeCells("$noCol$beginRow:$statusCol$beginRow");
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setSize(20);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "Quản lý HĐLĐ");

	$beginRow ++;
	$startBorder = $beginRow;
	$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(30);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getFont()->setSize(9);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getFont()->setColor(new PHPExcel_Style_Color(PHPExcel_Style_Color::COLOR_RED));
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getAlignment()->setWrapText(true);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$statusCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

	$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "STT");
	$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", "Mã NV");
	$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", "Họ và tên");
	$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", "Phòng ban");
	$objPHPExcel->getActiveSheet()->setCellValue("$contractNoCol$beginRow", "Số HĐ");
	$objPHPExcel->getActiveSheet()->setCellValue("$contractTypeCol$beginRow", "Loại HĐ");
	$objPHPExcel->getActiveSheet()->setCellValue("$infoCol$beginRow", "Thông tin");
	$objPHPExcel->getActiveSheet()->setCellValue("$startDateCol$beginRow", "Ngày bắt đầu");
	$objPHPExcel->getActiveSheet()->setCellValue("$endDateCol$beginRow", "Ngày kết thúc");
	$objPHPExcel->getActiveSheet()->setCellValue("$noteCol$beginRow", "Ghi chú");
	$objPHPExcel->getActiveSheet()->setCellValue("$statusCol$beginRow", "Tình trạng");

	if ($employeeID != ''){

		$sql =  "SELECT lc.*, us.realname, us.terminatedate, dp.departmentname, ct.contracttypename FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid  ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid  ".
			"LEFT JOIN tblcontracttypes ct ON ct.contracttypeid = lc.contracttypeid  ".
			"WHERE lc.userid='$employeeID' ".
			"ORDER BY lc.contractstartday DESC ";

	}else{

		$cond = "WHERE 1=1 ";

		if($employeeName != '') {
			$cond .= " AND us.realname LIKE '%$employeeName%' ";
		}

		if($laborDeptId != '' && Num($laborDeptId) != 999){
			$cond .= " AND us.departmentid='$laborDeptId' ";
		}

		if($laborTypeId != ''){
			$cond .= " AND lc.contracttypeid='$laborTypeId' ";
		}

		$sql =  "SELECT lc.*, us.realname, us.terminatedate, dp.departmentname, ct.contracttypename FROM tbllabourcontracts lc ".
			"LEFT JOIN tblusers us ON us.userid = lc.userid ".
			"LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid ".
			"LEFT JOIN tblcontracttypes ct ON ct.contracttypeid = lc.contracttypeid ".
			"INNER JOIN (SELECT MAX(contractstartday) AS maxdate, userid FROM tbllabourcontracts GROUP BY userid) mx
				ON lc.contractstartday = mx.maxdate AND lc.userid=mx.userid ".
			$cond.
			"ORDER BY lc.contractstartday DESC ";

	}

	$beginRow++;
	$no = 1;
	$result = DB_query($sql, $db);

	while($row = DB_fetch_array($result)){

		$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", $no++);
		$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", $row['userid']);
		$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", $row['realname']);
		$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", $row['departmentname']);
		$objPHPExcel->getActiveSheet()->setCellValue("$contractNoCol$beginRow", $row['contractno']);
		$objPHPExcel->getActiveSheet()->setCellValue("$infoCol$beginRow", $row['workingterm']);
		$objPHPExcel->getActiveSheet()->setCellValue("$contractTypeCol$beginRow", $row['contracttypename']);

		if($row['contractstartday'] != '' && $row['contractstartday'] != '0000-00-00'){
			$startDate = date('d/m/Y', strtotime($row['contractstartday']));
		}else{
			$startDate = '';
		}

		if($row['contractendday'] != '' && $row['contractendday'] != '0000-00-00'){
			$endDate = date('d/m/Y', strtotime($row['contractendday']));
		}else{
			$endDate = '';
		}

		$objPHPExcel->getActiveSheet()->setCellValue("$startDateCol$beginRow", $startDate);
		$objPHPExcel->getActiveSheet()->setCellValue("$endDateCol$beginRow", $endDate);
		$objPHPExcel->getActiveSheet()->setCellValue("$noteCol$beginRow", $row['comment']);

		$status = '';
		if($row['terminatedate'] != '0000-00-00' && $row['terminatedate'] != '' && differenceDateTime($row['terminatedate'], date('Y-m-d') > 0)){
			$status = 'Nghỉ việc';
		}

		$objPHPExcel->getActiveSheet()->setCellValue("$statusCol$beginRow", $status);
		$beginRow++;

	}
	$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$noCol.($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$statusCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

	$objPHPExcel->getActiveSheet()->setTitle('QLHD');
	$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
	$objWriter->save("QLHD.xls");

}

?>