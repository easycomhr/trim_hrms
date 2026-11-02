<?php

// PHP 8.1+ changed the default mysqli error mode to throw mysqli_sql_exception.
// The application checks errors itself (DB_error_no), so restore the classic behaviour.
mysqli_report(MYSQLI_REPORT_OFF);

$db = @mysqli_connect($host,$dbuser,$dbpassword,$_SESSION['DatabaseName'],(int)$dbport);

if ( !$db ) {
	echo '<br/>' . _('The configuration in the file config.php for the database user name and password do not provide the information required to connect to the database server');
	unset($_SESSION['DatabaseName']);
	exit;
}
mysqli_set_charset($db, 'utf8');
mysqli_query($db,"SET NAMES 'utf8'");
// Newer MySQL/MariaDB servers (shipped with PHP 8 stacks) enable STRICT_TRANS_TABLES / ONLY_FULL_GROUP_BY by default.
// The application SQL was written for the permissive mode of the old server, keep that mode for this connection.
mysqli_query($db,"SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");

if (!mysqli_select_db($db,$_SESSION['DatabaseName'])) {
	echo '<br/>' . _('The company name entered does not correspond to a database on the database server specified in the config.php configuration file. Try logging in with a different company name');
	echo '<br><a href="index.php">' . _('Back to login page') . '</a>';
	unset($_SESSION['DatabaseName']);
	exit;
}

require_once ('includes/MiscFunctions.php');

//DB wrapper functions to change only once for whole application
// NOTE (PHP 8): mysqli_* functions throw TypeError when they receive FALSE instead of a result/connection
// (PHP 5.6 only raised a warning). All wrappers below therefore check their argument first and
// return the same value PHP 5.6 effectively returned in that case.

function DB_query ($sql,&$conn,$errorMessage='',$debugMessage= '',$transaction=false,$trapErrors=true){

	global $debug;
	
	if (!($conn instanceof mysqli)) {
		return false;
	}
	
	mysqli_query($conn,"SET NAMES 'utf8'");
	$result=mysqli_query($conn,$sql);
	
	if ($debugMessage == '') {
		$debugMessage = _('The SQL that failed was');
	}
	
	if (Num(DB_error_no($conn)) != 0){
		$errNo = DB_error_no($conn);
		switch (Num($errNo)) {
			case 2006:
				$errMsg = 'You have not set or set too small the directive max_allowed_packet in configuration file of MySQL';
				break;
			default:
				$errMsg = DB_error_msg($conn);
				break;
		}
		
		if($trapErrors==true){
			if ($trapErrors){
				require_once('includes/xheader.inc');
			}
			
			prnMsg($errorMessage . '<br>Error Number = ' . $errNo . '. ' . $errMsg,'error', _('Database Error'));
		
			if (Num($debug)==1){
				prnMsg($debugMessage . "<br>$sql<br>",'error',_('Database SQL Failure'));
			}
		
			if ($transaction){
				$sql = 'rollback';
				DB_query($sql,$conn);
				if (Num(DB_error_no($conn)) !=0){
					prnMsg(_('Error Rolling Back Transaction'), '', _('Database Rollback Error') );
				}
			}
		
			include_once('includes/xfooter.inc');
			return false;
			exit;
		}
	}
	
	return $result;

}


function DB_Effected_row($conn){
	if (!($conn instanceof mysqli)) {
		return 0;
	}
	return mysqli_affected_rows($conn);
}

function DB_fetch_row(&$resultIndex){

	if (!($resultIndex instanceof mysqli_result)) {
		return null;
	}
	$rowPointer=mysqli_fetch_row($resultIndex);
	return $rowPointer;
}

function DB_fetch_array(&$resultIndex) {

	if (!($resultIndex instanceof mysqli_result)) {
		return null;
	}
	$rowPointer=mysqli_fetch_array($resultIndex);
	return $rowPointer;
}

function DB_fetch_assoc(&$resultIndex) {

	if (!($resultIndex instanceof mysqli_result)) {
		return null;
	}
	$rowPointer=mysqli_fetch_assoc($resultIndex);
	return $rowPointer;
}

function DB_data_seek(&$resultIndex,$record) {
	if (!($resultIndex instanceof mysqli_result)) {
		return false;
	}
	return mysqli_data_seek($resultIndex,(int)$record);
}

function DB_free_result(&$resultIndex){
	if ($resultIndex instanceof mysqli_result) {
		mysqli_free_result($resultIndex);
	}
	unset($resultIndex);
}

function DB_num_rows(&$resultIndex){
	if (!($resultIndex instanceof mysqli_result)) {
		return 0;
	}
	return mysqli_num_rows($resultIndex);
}

function DB_error_no (&$conn){
	if (!($conn instanceof mysqli)) {
		return 0;
	}
	return mysqli_errno($conn);
}

function DB_error_msg(&$conn){
	if (!($conn instanceof mysqli)) {
		return '';
	}
	return mysqli_error($conn);
}

function DB_Last_Insert_ID(&$conn,$table, $fieldname){
	if (!($conn instanceof mysqli)) {
		return 0;
	}
	return mysqli_insert_id($conn);
}

function DB_escape_string($string){
	global $db;
	return mysqli_real_escape_string($db,(string)$string);
}


function INTERVAL($val, $Inter){
		global $dbtype;
		return "\n".'INTERVAL ' . $val . ' '. $Inter."\n";
}

function MySQLFullVersion(&$resultIndex) {
	$sql = " SELECT VERSION() AS mysqlversion";
	$result = DB_query($sql,$resultIndex);
	$myrow = DB_fetch_array($result);
	$version = $myrow['mysqlversion'];
	if( $result ) {
		DB_free_result($result);
	}
	return $version;
}

function MySQLMainVersion(&$resultIndex) {
	$mysqlversion=MySQLFullVersion($resultIndex);
	$i=strpos($mysqlversion,'.');
	$mysqlversion = substr($mysqlversion,0,Num($i));
	return $mysqlversion;
}

?>
