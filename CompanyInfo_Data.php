<?php
$pageSecurity = 1;
include_once('includes/session.inc');

$CoyName = isset($_REQUEST['companyname'])?$_REQUEST['companyname']:'';
$CompanyNumber = isset($_REQUEST['officialname'])? $_REQUEST['officialname']:'';
$RegOffice1 = isset($_REQUEST['add1'])? $_REQUEST['add1']:'';
$RegOffice2 = isset($_REQUEST['add2'])? $_REQUEST['add2']:'';
$RegOffice3 = isset($_REQUEST['add3'])? $_REQUEST['add3']:'';
$RegOffice4 = isset($_REQUEST['add4'])? $_REQUEST['add4']:'';
$RegOffice5 = isset($_REQUEST['add5'])? $_REQUEST['add5']:'';
$RegOffice6 = isset($_REQUEST['add6'])? $_REQUEST['add6']:'';
$Telephone = isset($_REQUEST['telephonenumber'])?$_REQUEST['telephonenumber']:'';
$Fax = isset($_REQUEST['facsimilenumber'])?$_REQUEST['facsimilenumber']:'';
$Email = isset($_REQUEST['email'])?$_REQUEST['email']:'';

$sql =	" UPDATE tblcompanies SET " .
				" coyname='" . $CoyName . "'" .
				" ,companynumber = '" . $CompanyNumber . "'" .
				" ,regoffice1='" . $RegOffice1 . "'" .
				" ,regoffice2='" . $RegOffice2 . "'" .
				" ,regoffice3='" . $RegOffice3 . "'" .
				" ,regoffice4='" . $RegOffice4 . "'" .
				" ,regoffice5='" . $RegOffice5 . "'" .
				" ,regoffice6='" . $RegOffice6 . "'" .
				" ,telephone='" . $Telephone . "'" .
				" ,fax='" . $Fax . "'" .
				" ,email='" . $Email . "'" .
				" WHERE (coycode=1) ";

$result = DB_query($sql, $db);
if($result){
	
	echo '{success: true, msg: "ok"}';		
	exit;
	
}else{
	
	echo '{success: false}';
	exit;
	
}


?>