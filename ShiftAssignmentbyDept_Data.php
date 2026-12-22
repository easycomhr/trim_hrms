<?php
include_once('includes/session.inc');
include_once('includes/TimesheetSummary.inc');

/** Đánh dấu dòng đã sửa tay (manual_edited=1) và tính lại ký hiệu công / cờ lỗi cho dòng đó. */
if(!function_exists('RefreshEditedRow')){
function RefreshEditedRow($userID, $onDate, $db){
	$u = DB_escape_string($userID); $d = DB_escape_string($onDate);
	DB_query("UPDATE tbluserworkhours SET manual_edited=1 WHERE userid='$u' AND dateworked='$d'", $db);
	ComputeDailyAttendanceSymbols($onDate, $onDate, $userID, true);
	$r = DB_query("SELECT attendance_symbol, error_flag FROM tbluserworkhours WHERE userid='$u' AND dateworked='$d' LIMIT 1", $db);
	$row = DB_fetch_array($r);
	return array('attendance_symbol' => $row ? (string)$row['attendance_symbol'] : '', 'error_flag' => $row ? (string)$row['error_flag'] : '', 'manual_edited' => 1);
}
}

$type = (isset($_REQUEST['type'])) ? $_REQUEST['type'] : 'shift';
$translate = translate("'THE_COMMIT_DATABASE_TRANSACTION_FAILED'",$_SESSION['language']);

if($type == 'shift'){

	$field_id = 'userworkhourid';
	$field_list = array('userid', 'dateworked', 'fromdatetime', 'todatetime', 'shiftid', 'realname', 'locked', 'totalovertime', 'is_meal', 'attendance_symbol', 'error_flag', 'manual_edited');
	$action = (isset($_REQUEST['action']) and ($_REQUEST['action'] != '')) ? $_REQUEST['action'] : 'get';

	if($action == 'get'){

		$flag = 'true';
		$currDate = date('Y-m-d');
		$data = "{success:true";
		$condition = " AND (us.terminatedate='0000-00-00' OR us.terminatedate>'$currDate') ";

		$sort = !isset($_REQUEST['sort'])? 'otdate' : $_REQUEST['sort'];
		$dir = (isset($_REQUEST['dir']) and ($_REQUEST['dir'] == 'ASC'))? 'DESC' : 'ASC';

		$fromdate = (isset($_REQUEST['fromdate'])) ? $_REQUEST['fromdate'] : '00-00-0000';
		$todate = (isset($_REQUEST['todate'])) ? $_REQUEST['todate'] : '00-00-0000';
		$fromdate = substr($fromdate, 6, 4).'-'.substr($fromdate, 3, 2).'-'.substr($fromdate, 0, 2);
		$todate = substr($todate, 6, 4).'-'.substr($todate, 3, 2).'-'.substr($todate, 0, 2);

		if(isset($_REQUEST['userid']) && $_REQUEST['userid'] != ''){
			$condition .= " AND uwh.userid='".$_REQUEST['userid']."'";
		}elseif(isset($_REQUEST['department_id']) && Num($_REQUEST['department_id']) != 999){
			$condition .= " AND us.departmentid='".$_REQUEST['department_id']."'";
		}

		// Bộ lọc Trạng thái lỗi
		$errorStatus = isset($_REQUEST['error_status']) ? $_REQUEST['error_status'] : 'ALL';
		$joinWs = '';
		if($errorStatus == 'MISSING'){
			$condition .= " AND uwh.error_flag IN ('MISSING_IN','MISSING_OUT')";
		}elseif($errorStatus == 'LATE_EARLY'){
			$joinWs = " LEFT JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid) ";
			$condition .= " AND (uwh.error_flag = 'SHORT_HOURS' OR (uwh.fromdatetime > '1970-01-01' AND uwh.todatetime > uwh.fromdatetime AND ws.workstart IS NOT NULL AND ws.workstart <> '00:00:00' AND IFNULL(ws.dayoff,0)=0 AND uwh.error_flag IS NULL".
				" AND (uwh.fromdatetime > CONCAT(uwh.dateworked,' ',ws.workstart) OR uwh.todatetime < CONCAT(uwh.dateworked,' ',ws.workend))))";
		}elseif($errorStatus == 'WRONG_SHIFT'){
			$condition .= " AND uwh.error_flag = 'WRONG_SHIFT'";
		}elseif($errorStatus == 'HAS_OT'){
			$condition .= " AND ot.totalovertime > 0";
		}

		$sql = "SELECT uwh.locked, uwh.userworkhourid, uwh.userid, uwh.dateworked, uwh.attendance_symbol, uwh.error_flag, uwh.manual_edited, ".
			"time(uwh.fromdatetime) fromdatetime, time(uwh.todatetime) todatetime, ".
			"us.realname, ot.totalovertime, getShiftKey(uwh.userid, uwh.dateworked) as shiftid, uwh.is_meal ".
			" FROM tbluserworkhours uwh ".
			" LEFT JOIN tblusers us ON uwh.userid = us.userid ".
			" LEFT JOIN tblovertimelist ot ON ot.otdate = uwh.dateworked AND ot.userid = uwh.userid ".
			$joinWs.
			" WHERE uwh.dateworked BETWEEN '$fromdate' AND '$todate' $condition";
		if ($sort != "") {
			$sql .= " ORDER BY ".$sort." ".$dir;
		}

		$result =  DB_query($sql,$db);
		$num_row = DB_num_rows($result);

		$result =  DB_query($sql,$db);
		$data .= ", 'results': $num_row";

		$data .= ", 'rows': [";

		while($row = DB_fetch_array($result)){

			$data .= "{id:'". $row[$field_id] ."',";//primary key

			foreach($field_list as $field){
				$data .= $field . ":'" . addslashes($row[$field]). "',";
			}

			$flag = 'true';

			$data = substr($data, 0, strlen($data) -1);
			$data .= ', flagcolor: \''.$flag.'\'},';

		}

		if(Num($num_row) > 0){
			$data = substr($data, 0, strlen($data) -1);
		}
		$data .= ']';
		$data .= '}';
		echo $data;

	}elseif($action == 'update'){

		// Chặn sửa khi kỳ công đã khóa
		$periodDate = isset($_REQUEST['dateworked']) ? $_REQUEST['dateworked'] : '';
		if($periodDate != '' && IsTimesheetPeriodLocked($periodDate)){
			echo json_encode(array('success' => false, 'period_locked' => true, 'msg' => 'Kỳ công '.substr($periodDate, 5, 2).'/'.substr($periodDate, 0, 4).' đã khóa, không thể sửa công ngày. Hãy mở khóa kỳ công ở [B4] Tổng hợp công tháng.'));
			exit;
		}

		if($_REQUEST['field'] == 'locked'){

			$sql = "UPDATE tbluserworkhours SET locked=".$_REQUEST['value']." WHERE userworkhourid=".$_REQUEST['id'];
			DB_query($sql, $db);
			echo "{success: true, msg:'$sql'}";

		}else{

			$search_date = $_REQUEST['dateworked'];
			$userID = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : 0;

			//Update shiftkey	
			if($_REQUEST['field'] == 'shiftid'){
				$year = isset($_REQUEST['year']) ? $_REQUEST['year'] : 0;
				$month = isset($_REQUEST['month']) ? $_REQUEST['month'] : 0;
				$day = isset($_REQUEST['day']) ? $_REQUEST['day'] : 0;
				$shiftID = isset($_REQUEST['value']) ? $_REQUEST['value'] : 0;

				$field = 'd'.str_pad($day, 2, '0');

				//check exist shiftkey
				$sql_check = "SELECT shiftkeyid FROM tblshiftkeys WHERE userid='$userID' AND ofyear= $year AND ofmonth=$month";
				$result = DB_query($sql_check,$db);

				if(DB_num_rows($result) > 0  ){
					$row = DB_fetch_array($result);
					$sqlShift = "UPDATE tblshiftkeys SET $field = $shiftID ".
						"WHERE userid = '$userID' AND ofyear=$year AND ofmonth=$month;";
				}else{
					$sqlShift = "INSERT INTO tblshiftkeys(userid, ofyear, ofmonth, $field) ".
						"VALUES('$userID', $year, $month, $shiftID);";
				}

				$result = DB_query($sqlShift, $db);

				$sql =	" UPDATE tbluserworkhours SET shiftid= '".$_REQUEST['value']."' WHERE userworkhourid  = " . $_REQUEST['id'];
				$result = DB_query($sql, $db);

				$result = GetOTByDefault($userID, $shiftID, $search_date);
				$result['success'] = true;
				$result['search_date'] = $search_date;
				$result = array_merge($result, RefreshEditedRow($userID, $search_date, $db));

				$flag = 'true';
				$result['msg'] = $sql . '; '. $sqlShift;
				$result['flagcolor'] = $flag;
				echo json_encode($result);

				setLocked($userID, $_REQUEST['dateworked'], true, $db);

			}else{

				$onDate = isset($_REQUEST['dateworked']) ? $_REQUEST['dateworked'] : '';
				$field = isset($_REQUEST['field']) ? $_REQUEST['field'] : '';
				$value = isset($_REQUEST['value']) ? $_REQUEST['value'] : '';
				$shiftID = isset($_REQUEST['shift_id']) ? $_REQUEST['shift_id'] : '';
				$userID = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : 0;
				$onDateTime = $onDate." ".$value;
				$otDetail = array();

				$sql = "UPDATE tbluserworkhours SET $field='$onDateTime' WHERE userworkhourid = ".$_REQUEST['id'];
				$success = DB_query($sql, $db);

				if($shiftID != ''){
					$result = GetOTByDefault($userID, $shiftID, $search_date);
				}

				$refresh = RefreshEditedRow($userID, $onDate, $db);

				setLocked($userID, $onDate, true, $db);

				$result['success'] = $success;
				$result['msg'] = $sql;
				$result = array_merge($result, $refresh);

				echo json_encode($result);

			}
		}

	}elseif($action == 'getlog'){

		$userID = $_REQUEST['userid'];
		$onDate = $_REQUEST['ondate'];

		$field_id = 'timerecorderlogid';
		$field_list = array('ondate', 'direction', 'attime');
		$data = "{success:true";
		$condition = ' WHERE direction <> 0 ';

		if(isset($userID) && $userID != ''){
			$condition .= " AND userid = '".$userID. "'";
		}
		if(isset($onDate) && $onDate != ''){
			$condition .= " AND ondate ='".$onDate. "'";
		}

		$sql = 'SELECT timerecorderlogid, ondate, TIME(atdatetime) as attime, direction FROM tbltimerecorderlog '. $condition;
		$sql .= " ORDER BY attime ASC";

		$num_row = 0;

		$result =  DB_query($sql,$db);
		$num_row = DB_num_rows($result);
		$data .= ", 'results': $num_row";

		$data .= ", 'rows': [";


		while($row = DB_fetch_array($result)){
			$data .= "{id:'". $row[$field_id] ."',";//primary key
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
		$data .= ',msg:"' .addslashes($sql). '"';
		$data .= '}';

		echo $data;
	}else if($action == 'export'){

		set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
		require_once 'PHPExcel.php';
		require_once 'PHPExcel/RichText.php';
		include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

		$fromDate = (isset($_REQUEST['from_date'])) ? $_REQUEST['from_date'] : '00-00-0000';
		$toDate = (isset($_REQUEST['to_date'])) ? $_REQUEST['to_date'] : '00-00-0000';
		$fromDate = substr($fromDate, 6, 4).'-'.substr($fromDate, 3, 2).'-'.substr($fromDate, 0, 2);
		$toDate = substr($toDate, 6, 4).'-'.substr($toDate, 3, 2).'-'.substr($toDate, 0, 2);

		$employeeId = isset($_REQUEST['employee_id']) ? $_REQUEST['employee_id'] : '';
		$departmentId = isset($_REQUEST['department_id']) ? $_REQUEST['department_id'] : '';

		$condition = " AND us.userstatusid<>$TERMINATE_STATUS_ID ";

		if($employeeId != ''){
			$condition .= " AND uwh.userid='$employeeId'";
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
		$otCol = $column[$stt++];
		$mealCol = $column[$stt++];


		$objPHPExcel->getActiveSheet()->getColumnDimension($noCol)->setWidth(7);
		$objPHPExcel->getActiveSheet()->getColumnDimension($empIDCol)->setWidth(20);
		$objPHPExcel->getActiveSheet()->getColumnDimension($fullNameCol)->setWidth(25);
		$objPHPExcel->getActiveSheet()->getColumnDimension($deptCol)->setWidth(20);
		$objPHPExcel->getActiveSheet()->getColumnDimension($dateCol)->setWidth(20);
		$objPHPExcel->getActiveSheet()->getColumnDimension($timeInCol)->setWidth(18);
		$objPHPExcel->getActiveSheet()->getColumnDimension($timeOutCol)->setWidth(24);
		$objPHPExcel->getActiveSheet()->getColumnDimension($shiftCol)->setWidth(18);
		$objPHPExcel->getActiveSheet()->getColumnDimension($otCol)->setWidth(18);
		$objPHPExcel->getActiveSheet()->getColumnDimension($mealCol)->setWidth(18);

		$beginRow = 1;
		$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(40);
		$objPHPExcel->getActiveSheet()->mergeCells("$noCol$beginRow:$mealCol$beginRow");
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getFont()->setSize(20);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow")->getAlignment()->setWrapText(true);
		$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "CHẤM CÔNG TỔNG HỢP");

		$beginRow ++;
		$startBorder = $beginRow;
		$objPHPExcel->getActiveSheet()->getRowDimension($beginRow)->setRowHeight(30);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getFont()->setSize(9);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getFont()->setColor(new PHPExcel_Style_Color(PHPExcel_Style_Color::COLOR_RED));
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getAlignment()->setWrapText(true);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle("$noCol$beginRow:$mealCol$beginRow")->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

		$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", "STT");
		$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", "Mã NV");
		$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", "Họ và tên");
		$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", "Phòng ban");
		$objPHPExcel->getActiveSheet()->setCellValue("$dateCol$beginRow", "Ngày");
		$objPHPExcel->getActiveSheet()->setCellValue("$timeInCol$beginRow", "Giờ vào");
		$objPHPExcel->getActiveSheet()->setCellValue("$timeOutCol$beginRow", "Giờ ra");
		$objPHPExcel->getActiveSheet()->setCellValue("$shiftCol$beginRow", "Ca làm việc");
		$objPHPExcel->getActiveSheet()->setCellValue("$otCol$beginRow", "Giờ tăng ca");
		$objPHPExcel->getActiveSheet()->setCellValue("$mealCol$beginRow", "OT cơm");

		$sql = "SELECT uwh.locked, uwh.userworkhourid, uwh.userid, uwh.dateworked, dp.departmentname, uwh.is_meal, ".
			"time(uwh.fromdatetime) fromdatetime, time(uwh.todatetime) todatetime, ".
			"us.realname, ot.totalovertime, getShiftKey(uwh.userid, uwh.dateworked) as shiftid ".
			" FROM tbluserworkhours uwh ".
			" LEFT JOIN tblusers us ON uwh.userid = us.userid ".
			" LEFT JOIN tbldepartments dp ON us.departmentid = dp.departmentid ".
			" LEFT JOIN tblovertimelist ot ON ot.otdate = uwh.dateworked AND ot.userid = uwh.userid ".
			" WHERE uwh.dateworked BETWEEN '$fromDate' AND '$toDate' $condition ORDER BY us.departmentid, us.realname, uwh.dateworked ";

		$beginRow++;
		$no = 1;
		$result = DB_query($sql, $db);

		while($row = DB_fetch_array($result)){

			$objPHPExcel->getActiveSheet()->setCellValue("$noCol$beginRow", $no++);
			$objPHPExcel->getActiveSheet()->setCellValue("$empIDCol$beginRow", $row['userid']);
			$objPHPExcel->getActiveSheet()->setCellValue("$fullNameCol$beginRow", $row['realname']);
			$objPHPExcel->getActiveSheet()->setCellValue("$deptCol$beginRow", $row['departmentname']);
			$objPHPExcel->getActiveSheet()->setCellValue("$dateCol$beginRow", date('d/m/Y', strtotime($row['dateworked'])));
			$objPHPExcel->getActiveSheet()->setCellValue("$timeInCol$beginRow", $row['fromdatetime'] == '00:00:00' ? '' : $row['fromdatetime']);
			$objPHPExcel->getActiveSheet()->setCellValue("$timeOutCol$beginRow", $row['todatetime'] == '00:00:00' ? '' : $row['todatetime']);
			$objPHPExcel->getActiveSheet()->setCellValue("$shiftCol$beginRow", Num($row['shiftid']) == -1000 ? '' : $row['shiftid']);
			$objPHPExcel->getActiveSheet()->setCellValue("$otCol$beginRow", $row['totalovertime']);
			$objPHPExcel->getActiveSheet()->setCellValue("$mealCol$beginRow", $row['is_meal'] ? 'Có' : '');
			$beginRow++;

		}
		$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$noCol.($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle($dateCol.$startBorder.":".$mealCol.($beginRow-1))->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		$objPHPExcel->getActiveSheet()->getStyle($noCol.$startBorder.":".$mealCol.($beginRow-1))->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

		$objPHPExcel->getActiveSheet()->setTitle('CHAM_CONG_TONG_HOP');
		$objWriter = PHPExcel_IOFactory :: createWriter($objPHPExcel, 'Excel5');
		$objWriter->save("CHAM_CONG_TONG_HOP.xls");
	}

}
?>
