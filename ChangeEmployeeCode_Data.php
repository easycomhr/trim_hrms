<?php
include_once('includes/session.inc');

$onDate = $_REQUEST['on_date'];
$empCode = $_REQUEST['employee_code'];

$sql = "SELECT realname FROM tblusers WHERE userid='$empCode'";
$result = DB_query($sql, $db);
$row = DB_fetch_array($result);

$fullName = $row['realname'];
$tmpName = explode(" ", convert_vi_to_en($fullName));
$shortName = $tmpName[count($tmpName)-1];

for($i = 0; $i < count($tmpName)-1; $i++){
	$tmp = substr($tmpName[$i], 0, 1);
	$shortName .= $tmp;
}

$shortName = strtoupper($shortName);
$shortDate = date('ymd', strtotime($onDate));
$newEmpCode = "$shortDate-$shortName";

$sql = "SET FOREIGN_KEY_CHECKS=0";
DB_query($sql, $db);

$sql = "UPDATE tbleducationhistory SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblemployeepositions SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblfamilyinfo SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblsalaryhistory SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserleaves SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserqualifications SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserskills SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserstatushistory SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserworkinghistory SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblovertimelist SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblshiftdurationcheck SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblshiftkeys SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblauditlogin SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblfinaltimesheet SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbldetailusersalarybymonthhistories SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbl_allowance_per_month SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserworkhours SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbluserinsurances SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbltimerecorderlog SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblreminder SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbllabourcontracts SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblemployeeactions SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblannexcontract SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tblannualleaves SET userid='$newEmpCode' WHERE userid='$empCode'";
DB_query($sql, $db);

$sql = "UPDATE tbl_salary_13th SET user_id='$newEmpCode' WHERE user_id='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbl_annual_increase SET user_id='$newEmpCode' WHERE user_id='$empCode'";
DB_query($sql, $db);
$sql = "UPDATE tbl_annual_by_month SET user_id='$newEmpCode' WHERE user_id='$empCode'";
DB_query($sql, $db);

$sql = "UPDATE tblusers SET userid='$newEmpCode', probationstart='$onDate' WHERE userid='$empCode'";
DB_query($sql, $db);

echo '{success:true, sql:"'.$sql.'"}';
?>