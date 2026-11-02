<?php
$fromDate = $ofYear."-01-01";
$toDate = $ofYear."-12-31";
$lastDay = (Num($ofYear) + 1)."-01-01";
$where = '';

if($approveBy == 'EmployeeID'){

	$where = " AND us.userid='$employeeID'";

}elseif($approveBy == 'Department'){

	$where = " AND us.departmentid='$department'";

}

$sql =  "SELECT us.*, posname.companypositionid, tbleave.total_leave, an.annualtransfer, an.total_annual, rs.rate FROM tblusers us ".

	"LEFT JOIN (SELECT SUM(ul.leaveamount) AS total_leave, ul.userid ".
	"FROM tbluserleaves ul ".
	"WHERE ul.leavedate BETWEEN '$fromDate' AND '$toDate' ".
	"GROUP BY ul.userid) tbleave ".
	"ON us.userid = tbleave.userid ".

	"LEFT JOIN ( SELECT ep.userid, ep.companypositionid, cp.companyposition ".
	"FROM tblemployeepositions ep, tblcompanypositions cp ".
	"WHERE ep.companypositionid=cp.companypositionid) posname ".
	"ON us.userid = posname.userid ".

	"LEFT JOIN tblannualleaves an ON an.userid=us.userid AND an.ofyear=$ofYear ".
	"LEFT JOIN tbl_rate_salary_13th rs ON rs.user_id=us.userid AND rs.year=$ofYear ".

	"WHERE us.sys=0 AND is_foreigner=0 AND (us.terminatedate='0000-00-00' OR us.terminatedate>='$fromDate') ".
	"AND us.probationstart<='$toDate' $where ";

$result = DB_query($sql, $db);

while($row = DB_fetch_array($result)){

	$userID = $row['userid'];
	$probationEnd = $row['senior_date'];
	$departmentId = $row['departmentid'];
	$officeId = $row['officeid'];
	$calcRateImport = Num($row['rate']) > 0 ? $row['rate'] : 0;

	$annualTransfer = $row['annualtransfer'];
	$totalAnnual = $row['total_annual'];

	$totalLeave = $row['total_leave'];

	$senior = monthCount($probationEnd, $lastDay);

	$sqlSal = " SELECT * FROM tblsalaryhistory sh ".
		" WHERE applieddate <='$ofYear-12-31' AND sh.userid='".$userID."'".
		" ORDER BY applieddate DESC LIMIT 0,1";
	$resultSal = DB_query($sqlSal, $db);
	$recordSal = DB_fetch_array($resultSal);

	$salary = isset($recordSal['salary']) ? $recordSal['salary'] : 0;

	$unpaidLeave = Num($totalLeave) - (Num($annualTransfer) * 8) - (Num($totalAnnual) * 8);
	$unpaidLeave = Num($unpaidLeave) < 0 ? 0 : $unpaidLeave;

	$monthsCalcSal = $unpaidLeave <= $maxLeaveHourPerYear ? $senior : Num($senior) - 1;

	if(Num($monthsCalcSal) >= 12){
		$calcRate = floor(Num($monthsCalcSal) / 12 - 1) * 0.1 + 1;
	}else{
		$calcRate = floor(Num($monthsCalcSal) / 12 * 100) / 100;
	}

	$calcRate = Num($calcRate) - Num($calcRateImport);

	$salary13Month = floor(Num($salary) * Num($calcRate));

	//DEPENDANT
	$sqlDependent = "SELECT COUNT(*) total FROM tblfamilyinfo ".
		"WHERE userid='$userID' AND tax=1 AND taxcodeeffectivedate<='$ofYear-12-15'";
	$resultDependent = DB_query($sqlDependent, $db);
	$rowDependent = DB_fetch_array($resultDependent);

	$numberOfDependent = isset($rowDependent['total']) ? $rowDependent['total'] : 0;
	//END DEPENDANT

	$PITDeductionAmount = Num($PITDeduction) + Num($numberOfDependent) * Num($PITDeductDependent);

	$PIT = Num($salary13Month) - Num($PITDeductionAmount);
	$PIT = Num($PIT) > 0 ? $PIT : 0;

	$taxAmount = 0;

	if (Num($PIT) > 0 && Num($PIT) <= 5000000){
		$taxAmount = Num($PIT) * 0.05;
	}elseif (Num($PIT) > 5000000 && Num($PIT) <= 10000000){
		$taxAmount = (Num($PIT) - 5000000)*0.1 + 250000;
	}elseif (Num($PIT) > 10000000 && Num($PIT) <= 18000000){
		$taxAmount = (Num($PIT) - 10000000)*0.15 + 750000;
	}elseif (Num($PIT) > 18000000 && Num($PIT) <= 32000000){
		$taxAmount = (Num($PIT) - 18000000)*0.2 + 1950000;
	}elseif (Num($PIT) > 32000000 && Num($PIT) <= 52000000){
		$taxAmount = (Num($PIT) - 32000000)*0.25 + 4750000;
	}elseif (Num($PIT) > 52000000 && Num($PIT) <= 80000000){
		$taxAmount = (Num($PIT) - 52000000)*0.3 + 9750000;
	}elseif (Num($PIT) > 80000000){
		$taxAmount = (Num($PIT) - 80000000)*0.35 + 18150000;
	}

	$netPayment = Num($salary13Month) - Num($taxAmount);

	if(Num($netPayment) > 0){

		$sqlCheckExist = "SELECT COUNT(*) AS total FROM tbl_salary_13th WHERE user_id='$userID' AND ofyear=$ofYear";
		$resultCheckExist = DB_query($sqlCheckExist,$db);
		$rowCheckExist = DB_fetch_array($resultCheckExist);

		if(Num($rowCheckExist['total']) == 0){

			$sql = " INSERT INTO `tbl_salary_13th` (".
				" `ofyear` , `user_id` , `office_id`, `department_id`, `salary`, `senior`, `total_leave`, `total_unpaid_leave`, ".
				" `annual_transfer`, `total_annual`, `month_count`, `calc_rate`, `calc_rate_import`, `total_income`, `tax`, `net_payment`)".
				" VALUES ( '$ofYear', '$userID', '$officeId', '$departmentId', '$salary', '$senior', '$totalLeave', '$unpaidLeave', ".
				" '$annualTransfer', '$totalAnnual', '$monthsCalcSal', '$calcRate', '$calcRateImport', '$salary13Month', '$taxAmount', '$netPayment')";

		}else{

			$sql = " UPDATE `tbl_salary_13th` SET `office_id`='$officeId', `department_id`='$departmentId', ".
				" `salary` = '$salary', senior='$senior', total_leave='$totalLeave', total_unpaid_leave='$unpaidLeave', ".
				" `annual_transfer` = '$annualTransfer', total_annual='$totalAnnual', month_count='$monthsCalcSal', ".
				" `calc_rate`='$calcRate', `calc_rate_import`='$calcRateImport', `total_income`='$salary13Month', `tax`='$taxAmount', `net_payment`='$netPayment' ".
				" WHERE user_id='$userID' AND ofyear=$ofYear";

		}

		DB_query($sql,$db);

	}

}

echo "{success:true}";
exit();
?>