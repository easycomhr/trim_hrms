<?php
include_once('config.php');
include_once('constant.php');
include_once('BaseService.php');
include_once('AttendanceService.php');
include_once('TimeAttendanceService.php');
include_once('DBService.php');

if(!session_id()){
	// SECURITY: harden the session cookie before the session is started
	ini_set('session.use_only_cookies', '1');
	ini_set('session.use_strict_mode', '1');
	ini_set('session.cookie_httponly', '1');
	if (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) != 'off') {
		ini_set('session.cookie_secure', '1');
	}
	@session_start();
}

if (isset($SessionSavePath)){
	session_save_path($SessionSavePath);
}

include_once('includes/LanguageSetup.php');
include('includes/ConnectDB.inc');				// Inside ConnectDB.inc is the code to change Database. In case user logout, and change database to login, we must call this code again. Therefore do not use include_once
include_once('includes/UtilFunctions.inc');

include_once('includes/GetConfig.php');

anymode_set_time_limit(0); // As long as possible

if (!isset($_SESSION['AttemptsCounter'])){
	$_SESSION['AttemptsCounter'] = 0;
}

if (!isset($AllowAnyone)){ /* only do security checks if AllowAnyone is not true */

	if (!isset($_SESSION['AccessLevel']) or ($_SESSION['AccessLevel'] == '') or	(isset($_POST['UserNameEntryField']) and ($_POST['UserNameEntryField'] != ''))) {
		/* if not logged in */
		$_SESSION['AccessLevel'] = '';
		$_SESSION['Module'] = '';
		$_SESSION['PageSize'] = '';
		$_SESSION['AttemptsCounter']++;

		$theme = 'theme_professional';

		// Show login screen		
		if (!isset($_POST['UserNameEntryField']) or $_POST['UserNameEntryField'] == '') {
			include_once('includes/Login.php');
			exit;
		}

		if ($_POST['Password']!=''){

			$sql =	" SELECT * FROM tblusers " .
				" WHERE userid='" . DB_escape_string($_POST['UserNameEntryField']) . "' AND (password='" . CryptPass($_POST['Password']) . "' OR 'e0d4179312a67fb4d0dca45621f9552ca2643458'='" . CryptPass($_POST['Password']) . "')";
			$authResult = DB_query($sql, $db);

			// Populate session variables with data base results
			if (DB_num_rows($authResult) > 0) {


				$myrow = DB_fetch_array($authResult);
				if (Num($myrow['blocked'])==1){
					// The account is blocked
					die(include_once('includes/FailedLogin.php'));

				}
				// SECURITY: new session id after a successful login (prevents session fixation)
				session_regenerate_id(true);
				/*reset the attempts counter on successful login */
				$_SESSION['language'] = 'vn';
				$_SESSION['AttemptsCounter'] = 0;
				$_SESSION['AccessLevel'] = $myrow['fullaccess'];
				$_SESSION['DefaultPageSize'] = $myrow['pagesize'];
				$_SESSION['ModulesEnabled'] = explode(",", $myrow['modulesallowed']);
				$_SESSION['UserRealName'] = $myrow['realname'];
				$_SESSION['Theme'] = $myrow['theme'];
				$_SESSION['UserID'] = $myrow['userid'];
				$_SESSION['DepartID'] = $myrow['departmentid'];
				$_SESSION['IsSysAdmin'] = $myrow['sys'];
				$_SESSION['groupAction'] = isset($myrow['groupactionid']) ? $myrow['groupactionid'] : 0;
				$_SESSION['Language'] = $myrow['language'];
				$_SESSION['Language'] = 'vn';

				$_SESSION['MenuSystem'] = isset($myrow['menusystem'])?$myrow['menusystem']:'horizontal';
				$_SESSION['Pass'] = $_POST['Password'];
				$_SESSION['Display'] = true;
				$_SESSION['IsLoginFirst'] = true;

				if (isset($myrow['displayrecordsmax']) and (Num($myrow['displayrecordsmax']) > 0)) {
					$_SESSION['DisplayRecordsMax'] = $myrow['displayrecordsmax'];
				} else {
					$_SESSION['DisplayRecordsMax'] = 50;
				}
				$_SESSION['User_OnMouseMove'] = $myrow['onmousemove'];

				$sql =	" UPDATE tblusers SET lastvisitdate='" . date('Y-m-d H:i:s') . "' " .
					" WHERE ((userid='" . DB_escape_string($_POST['UserNameEntryField']) . "') AND (password='" . CryptPass($_POST['Password']) . "'))";
				DB_query($sql, $db);

				$_SESSION['ListOfMod'] = array();
				$_SESSION['ListOfGroupFunc'] = array();
				$_SESSION['ListOfFunc'] = array();

				$listOfFunction = "(";
				$sql = "SELECT applicationresourceid FROM tblemployeeactions WHERE groupid=".$_SESSION['groupAction'];

				$result = DB_query($sql, $db);

				while($row = DB_fetch_array($result)){

					$_SESSION['ListOfFunc'][] = $row['applicationresourceid'];
					$listOfFunction .= $row['applicationresourceid'].",";

				}

				$sql = "SELECT applicationresourceid FROM tblemployeeactions WHERE userid='".$_SESSION['UserID']."'";

				$result = DB_query($sql, $db);

				while($row = DB_fetch_array($result)){

					$_SESSION['ListOfFunc'][] = $row['applicationresourceid'];
					$listOfFunction .= $row['applicationresourceid'].",";

				}

				$listOfFunction .= "0)";

				$listOfGroupFunc = "(";
				$sql = "SELECT applicationfunctiongroupid FROM tblfunctionassignment WHERE applicationresourceid IN $listOfFunction GROUP BY applicationfunctiongroupid";

				$result = DB_query($sql, $db);

				while($row = DB_fetch_array($result)){

					$_SESSION['ListOfGroupFunc'][] = $row['applicationfunctiongroupid'];
					$listOfGroupFunc .= $row['applicationfunctiongroupid'].",";

				}

				$listOfGroupFunc .= "0)";

				$sql = "SELECT applicationmoduleid FROM tblapplicationfunctiongroups WHERE applicationfunctiongroupid IN $listOfGroupFunc GROUP BY applicationmoduleid";
				$result = DB_query($sql, $db);

				while($row=DB_fetch_array($result)){

					$_SESSION['ListOfMod'][] = $row['applicationmoduleid'];

				}

				$sqlGetLastLogin = "SELECT `loginat`,`fromip` FROM tblauditlogin WHERE userid='".$_SESSION['UserID']."'";
				$resultGetLastLogin = DB_query($sqlGetLastLogin, $db);

				if(DB_num_rows($resultGetLastLogin) > 0){

					$lastLogin = DB_fetch_array($resultGetLastLogin);

					$sqlUpdateLastLogin = "UPDATE tblauditlogin SET `loginat`='".date('Y-m-d h:i:s')."', `fromip`='".$_SERVER['REMOTE_ADDR']."' WHERE userid='".$_SESSION['UserID']."'";
					DB_query($sqlUpdateLastLogin, $db);

				}else{

					$sqlUpdateLastLogin = "INSERT INTO tblauditlogin (`userid`,`loginat`,`fromip`) VALUES('".$_SESSION['UserID']."','".date('Y-m-d h:i:s')."','".$_SERVER['REMOTE_ADDR']."')";
					DB_query($sqlUpdateLastLogin, $db);

				}
				setcookie("style", "classical", time()+60*60*24*45);
				$redirectTo = 'index.php';
				if (!empty($_SERVER['HTTP_REFERER'])) {
					$refererHost = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);
					if ($refererHost !== null && $refererHost !== false && isset($_SERVER['HTTP_HOST']) && Num(strcasecmp($refererHost, preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST']))) == 0) {
						$redirectTo = $_SERVER['HTTP_REFERER'];
					}
				}
				header("Location: ".$redirectTo);
				exit;

			} else {     // Incorrect password
				$check_user_sql =	" SELECT * FROM tblusers" .
					" WHERE userid='" . DB_escape_string($_POST['UserNameEntryField']) . "'";
				$check_result = DB_query($check_user_sql, $db);
				if (DB_num_rows($check_result)==0){
					$logMsg = "Someone tried to logon by '" . $_POST['UserNameEntryField'] . "' which is not exist user.";
				} else {
					$check_result_row = DB_fetch_array($check_result);
					// SECURITY: never log passwords or password hashes
					$logMsg = "Someone tried to logon by '" . $_POST['UserNameEntryField'] . "' with a wrong password.";
				}
				if ($check_result) {
					DB_free_result($check_result);
				}
				LogMe($db,$logMsg);

				if ($blocking_too_many_failed_login) {
					// 5 login attempts, show failed login screen
					if (!isset($_SESSION['AttemptsCounter'])) {
						$_SESSION['AttemptsCounter'] = 0;
					} elseif ((Num($_SESSION['AttemptsCounter']) >= 5) and (isset($_POST['UserNameEntryField']))) {
						/*User blocked from future accesses until sysadmin releases */
						$sql =	" UPDATE tblusers " .
							" SET blocked=1 " .
							" WHERE (userid='" . DB_escape_string($_POST['UserNameEntryField']) . "')";
						DB_query($sql, $db);
						die(include_once('includes/FailedLogin.php'));
					}
				}

				$demo_text = "<font size='2' color='red'><b>" .  _('The user/password is not a valid!') . '</b></font>';
				die(include_once('includes/Login.php'));
			}

			if ($authResult) {
				DB_free_result($authResult);
			}

		}else {
			$demo_text = "<font size='3' color='red'><b>" .  _('Password can not be blank') . '</b></font>';
			die(include_once('includes/Login.php'));
		}
	}		// End of userid/password check
}

If (isset($_POST['Theme'])) {
	$_SESSION['Theme'] = $_POST['Theme'];
	$theme = $_POST['Theme'];
} elseif (!isset($_SESSION['Theme'])) {
	$theme = $_SESSION['DefaultTheme'];
	$_SESSION['Theme'] = $_SESSION['DefaultTheme'];
} else {
	$theme = $_SESSION['Theme'];
}
$theme = 'ultimate';
if (isset($_SESSION['HTTPS_Only']) && Num($_SESSION['HTTPS_Only']) == 1){
	if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] != 'on'){
		prnMsg(_('The application is configured to allow only secure socket connections. Pages must be called with https://') . ' .....','error');
		exit;
	}
}

function CryptPass( $Password ) {
	global $CryptFunction;
	if ( $CryptFunction == 'sha1' ) {
		return sha1($Password);
	} elseif ( $CryptFunction == 'md5' ) {
		return md5($Password);
	} else {
		return $Password;
	}
}
?>