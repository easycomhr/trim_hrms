<?php
include_once ('includes/session.inc');

set_include_path(get_include_path() . PATH_SEPARATOR . 'includes/PHPExcel/Classes/');
include 'includes/PHPExcel/Classes/PHPExcel/IOFactory.php';

$fromDate = (isset($_REQUEST['from_date'])) ? $_REQUEST['from_date'] : '';
$toDate = (isset($_REQUEST['to_date'])) ? $_REQUEST['to_date'] : '';
$employeeID = (isset($_REQUEST['user_id'])) ? $_REQUEST['user_id'] : '';
$departmentId = (isset($_REQUEST['department_id'])) ? $_REQUEST['department_id'] : '';
$contractID = isset($_REQUEST['contract_id']) ? $_REQUEST['contract_id'] : '';
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';
$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '';
$annexContractID = isset($_REQUEST['annexContractID']) ? $_REQUEST['annexContractID'] : '';

$condition = '';

if($employeeID != ''){
	$condition = " AND us.userid='$employeeID'";
}else if($departmentId != ''){
	$condition = " AND us.departmentid='$departmentId'";
}

$sql = "SELECT us.*, labour.*, ct.contracttypename, dp.departmentname, cp.companyposition, off.address1, off.comp_name ".
	" FROM tblusers us ".
	" LEFT JOIN tblemployeepositions ep ON ep.userid=us.userid ".
	" LEFT JOIN tblcompanypositions cp ON ep.companypositionid=cp.companypositionid ".
	" LEFT JOIN tbldepartments dp ON us.departmentid=dp.departmentid ".
	" LEFT JOIN tbloffices off ON us.officeid=off.officeid ".
	" LEFT JOIN tbllabourcontracts labour ON us.userid=labour.userid ".
	" LEFT JOIN tblcontracttypes ct ON ct.contracttypeid=labour.contracttypeid ";

if(Num($contractID) == 1){

	if($type == 'definite'){
		$condition .= " AND labour.contracttypeid=1";
	}else if($type == 'indefinite'){
		$condition .= " AND labour.contracttypeid=2";
	}else{
		$condition .= " AND labour.contracttypeid<>$PROBATION_CONTRACT_ID ";
	}

	$cond = " WHERE labour.contractstartday BETWEEN '$fromDate' AND '$toDate' $condition GROUP BY us.userid ";
	$sql .= $cond;
	include_once('ExportPermanentContract.php');

}else if(Num($contractID) == 2){

	$cond = " WHERE labour.contracttypeid=$PROBATION_CONTRACT_ID $condition AND labour.contractstartday BETWEEN '$fromDate' AND '$toDate'  GROUP BY us.userid ";
	$sql .= $cond;
	include_once('ExportProbationContract.php');

}else if(Num($contractID) == 3){

	$sql = "SELECT us.*, labour.*, an.*, ct.contracttypename, dp.departmentname, cp.companyposition, off.address1, off.comp_name ".
		" FROM tblusers us ".
		" LEFT JOIN tbloffices off ON us.officeid=off.officeid ".
		" LEFT JOIN tblemployeepositions ep ON ep.userid=us.userid ".
		" LEFT JOIN tblcompanypositions cp ON ep.companypositionid=cp.companypositionid ".
		" LEFT JOIN tbldepartments dp ON us.departmentid=dp.departmentid ".
		" LEFT JOIN tbllabourcontracts labour ON us.userid=labour.userid ".
		" LEFT JOIN tblcontracttypes ct ON ct.contracttypeid=labour.contracttypeid ".
		" LEFT JOIN tblannexcontract an ON an.userid = us.userid ";

	$cond = " WHERE an.fromdate BETWEEN '$fromDate' AND '$toDate' $condition GROUP BY us.userid ";
	$sql .= $cond;
	include_once('ExportAnnexContract.php');

}


?>