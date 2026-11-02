<?php

// SECURITY: the database name must never be taken blindly from the request (the login form does not post this field).
// Only names listed in $AllowedCompanies (config.php, optional) are accepted, and only safe characters are allowed.
if(isset($_POST['CompanyNameField'])){
	
	$requestedCompany = str_replace(" ", "_", (string)$_POST['CompanyNameField']);
	$allowedCompanyList = (isset($AllowedCompanies) && is_array($AllowedCompanies)) ? $AllowedCompanies : array($DefaultCompany);
	if (preg_match('/^[A-Za-z0-9_]+$/', $requestedCompany) && in_array($requestedCompany, $allowedCompanyList, true)) {
		$_SESSION['DatabaseName'] = $requestedCompany;
	} else {
		$_SESSION['DatabaseName'] = $DefaultCompany;
	}
	
}elseif(!isset($_SESSION['DatabaseName'])){
	
	$_SESSION['DatabaseName'] = $DefaultCompany;
	
}
	
include_once 'includes/ConnectDB_' . basename($dbType) . '.inc';

?>
