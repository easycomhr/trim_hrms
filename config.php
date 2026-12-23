<?php

//DefaultLanguage to use for the login screen and the setup of new users - the users language selection will override
$DefaultLanguage = 'vn';

// Whether to display the demo login and password or not on the login screen
$allow_demo_mode = false;

// Enable blocking user after 5 times of failed logon
$blocking_too_many_failed_login = false;

$Version = '1.05';
//$server = 'nidechr';
// Connection information for the database
// $host is the computer ip address or name where the database is located
// assuming that the web server is also the sql server
$host = '127.0.0.1';
//The type of db server being used - currently only postgres or mysql
$dbType = 'mysql';
//$dbType = 'mssql';
// sql user & password

$dbuser = 'root';
//$dbuser = 'sa';
$dbpassword = '';
//$dbpassword = '1';
$dbport = '3308';

// Time Attendance SQL Server connection (ZK / BioTime - HRM)
$TA_SQL_SERVER   = 'localhost\\SQLEXPRESS';
$TA_SQL_PORT     = '1433';
$TA_SQL_DATABASE = 'HRM';
$TA_SQL_USER     = 'access';
$TA_SQL_PASSWORD = 'access';
//$dbport= '1433';

$DefaultCompany = 'trim';

//The maximum time that a login session can be idle before automatic logout
//time is in seonds  3600 seconds in an hour
$SessionLifeTime = 3600;

//The maximum time that a script can execute for before the web-server should terminate it
$MaximumExecutionTime = 2 * 3600;

// which encryption function should be used
$CryptFunction = 'sha1'; // SHA1 Hash

// END OF USER CONFIGURABLE VARIABLES


/*The $rootpath is used in most scripts to tell the script the installation details of the files.

NOTE: In some windows installation this command doesn't work and the administrator must set this to 
the path of the installation manually:
eg. if the files are under the webserver root directory then rootpath =''; 
if they are under timesheet then timesheet is the rootpath - notice no additional slashes are necessary.
*/

$rootpath = dirname($_SERVER['PHP_SELF']);
if ($rootpath == '/' or $rootpath == '\\') {
	$rootpath = '';
}

$autoAddWorkingDay = true;

/* Report all errors except E_NOTICE
This is the default value set in php.ini for most installations but just to be sure it is forced here
turning on NOTICES destroys things */

//error_reporting (E_ALL & ~E_NOTICE);

// This is the full path to which you put the folder containing downloadable files
$ROOT_FOLDER = 'E:\\www\\Apache2.2\\htdocs\\';

$PHOTO_PATH = 'tmp/images/';

//Click to edit 1, double click 2
$ClickToEdit = 1;
$salaryCalcDebug = 0;

//1: single select, 0: multiple select
$SingleSelect = 0;

$captcha = false;

$urlAfterLogout = "/trim";

$isTranslate = false;
$isVertical = false;

// PHP 8.3 migration helpers (Num(), SafeUploadPath(), ...)
require_once(dirname(__FILE__) . DIRECTORY_SEPARATOR . "includes" . DIRECTORY_SEPARATOR . "CompatFunctions.php");

// Optional: list of database (company) names that may be selected at login.
// $AllowedCompanies = array('trim');

/* PHP 8.3 / SECURITY settings
 - errors must never be displayed in the browser: they break the JSON / Excel responses
   and disclose paths and SQL to the user. They are written to log/php_errors.log instead.
 - PHP 8 reports many former notices as warnings, deprecations are only relevant for developers. */
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', dirname(__FILE__) . DIRECTORY_SEPARATOR . 'log' . DIRECTORY_SEPARATOR . 'php_errors.log');
if (function_exists('date_default_timezone_set') && !ini_get('date.timezone')) {
	date_default_timezone_set('Asia/Ho_Chi_Minh');
}
/* Make sure there is nothing - not even spaces after this last ?> */
?>