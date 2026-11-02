<?php

// Titles and screen header
// Needs the file config.php loaded where the variables are defined for
//  $rootpath
//  $title - should be defined in the page this file is included with

$_SESSION['STARTTIME']=microtime(true);

if (!headers_sent()){
	header('Content-type: text/html; charset=' . _('UTF-8'));
}

$translate = translate("'MAIN_MENU','ARE_YOU_SURE_YOU_WISH_TO_LOGOUT','LOGOUT','VERTICAL_TREE_VIEW_MENU',".
	"'THE_BEST_IN_CLASS_HUMAN_RESOURCE_SOLUTION'",$_SESSION['language']);

$urlTMP = explode("/", $_SERVER['REQUEST_URI']);
$filename = $urlTMP[count($urlTMP)-1];
$sessionUserId = $_SESSION['UserID'];

echo "<!DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN'>";

echo '<HTML>';
echo '<HEAD>';
$title = isset($title)?$title:'';
echo '<TITLE>' . $title . '</TITLE>';
echo "<link rel='shortcut icon' href='css/favicon.ico'>";
echo "<link rel='icon' href='css/favicon.ico'>";
echo '<meta name="google-site-verification" content="7N96QPsAjo-2gZVxX2HgxaognXforVr248OH4g2ryxk"/>';
echo '<meta name="keywords" content="HR software, Payroll, Payroll software, Timesheet, Timesheet software, Human Resource Management System, Human Resource Managemetn System, phần mềm quản lý nhân sự, phần mềm tính lương, phần mềm chấm công, Phần mềm quản lý nhân sự - chấm công - tính lương, French speaking, English speaking, Japanese speaking" />';
echo '<meta name="description" content="As Professional & Trusted software company in Vietnam, we are providing world-class business management softare like Payroll, Timesheet, HRIS, Accounting, ERP. Live Demo http://www.vtm-vn.com/easycom" />';
echo "<meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>";
echo "<link href='css/" . $_SESSION['Theme'] . "/background.css' rel='stylesheet' type='text/css'>";
echo "<link href='css/" . $_SESSION['Theme'] . "/default.css' rel='stylesheet' type='text/css'>";
echo "<link href='css/" . $_SESSION['Theme'] . "/calendar.css' rel='stylesheet' type='text/css'>";

$hidden = '';
if($filename == 'EmployeeActionList.php'){
	$hidden = 'hidden';
}

if($hidden == ''){
	echo "<link href='css/ext-all.css' rel='stylesheet' type='text/css'>";
	echo "<script type='text/javascript' src='js/ext-base.js'></script>";
	echo "<script type='text/javascript' src='js/ext-all.js'></script>";
	echo "<script type='text/javascript' src='js/ReminderEditor.js'></script>";

	if($sessionUserId == 'admin'){
		$cond = "sys=1 ";
	}else{
		$cond = "owner='$sessionUserId' ";
	}

	$sql = "SELECT COUNT(*) total FROM tblreminder WHERE $cond AND is_read=0";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);

	if(Num($row['total']) != 0 && $_SESSION['IsLoginFirst'] == true){

		echo "<script type='text/javascript'>showReminder();</script>";
		$_SESSION['IsLoginFirst'] = false;

	}
}

echo "<link href='css/tabs.css' rel='stylesheet' type='text/css'>";
echo "<script src='js/common.js'></script>";
echo "<script src='js/calendar.js'></script>";
echo "<script src='js/date.js'></script>";
echo "<link href='css/showhint.css' rel='stylesheet' type='text/css'>";
echo "<script src='js/showhint.js'></script>";

include_once('js_constant.php');

echo "</HEAD>";

echo "<DIV id='calendarDate' style='VISIBILITY: hidden; POSITION: absolute; BACKGROUND-COLOR: white; layer-background-color: white'></DIV>";

echo '<BODY>';
echo "<TABLE class='callout_main' cellpadding='0' cellspacing='0' ID='entirebrowser'>";
echo '<TR>'; // Table ID="header", TR#01
echo "<TD colspan='2' rowspan='2'>"; // Table ID="header", TR#01, TD#01
echo "<TABLE class='main_page' rowspan='right' cellpadding='0' cellspacing='0' ID='mainpage' width='100%'>";
echo '<TR>'; // Table ID="mainpage", TR#01
echo '<TD align="center">'; // Table ID="mainpage", TR#01, TD#01
echo "<TABLE width='100%' border='1' cellpadding='0' cellspacing='0' ID='header'>";
echo '<TR>';
echo "<TD class='quick_menu'>";

if (isset($title) and (substr($title,0,4) != 'Help')) {
	echo "<TABLE width='100%' cellpadding='0' cellspacing='0'>";
	echo '<TR>';
	echo "<td class='quick_menu_left' style='padding-bottom:2px !important;'><IMG SRC='" . $rootpath . "/css/theme_" . $theme . "/images/vtm.png' width='30' height='15' alt=''></td>";
	echo "<TD align='left' width='100%' class='quick_menu_left' style='border-left:none !important;'>";
	$rootpath = isset($rootpath)?$rootpath:'';
	$theme = isset($theme)?$theme:'';
	echo  $_SESSION['CompanyRecord']['coyname'] . ": <a href='" . $rootpath . "/UserSetting.php?" . "'>" . $_SESSION['UserRealName'] . "</a>";
	echo '</TD>';

	if($isTranslate){
		if($_SESSION['language'] == 'en'){
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="English" id="language_en" style="color:#FF6600;" href="javascript:changelanguage(\'en\')"><img src="css/United.png" /></A></TD>';
		}else{
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="English" id="language_en" href="javascript:changelanguage(\'en\')"><img src="css/United.png" /></A></TD>';
		}
		echo '<TD class="quick_menu_right">&nbsp|&nbsp</TD>';
		if($_SESSION['language'] == 'jp'){
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="日本語" id="language_jp" style="color:#FF6600;" href="javascript:changelanguage(\'jp\')"><img src="css/Japan.png" /></A></TD>';
		}else{
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="日本語" id="language_jp" href="javascript:changelanguage(\'jp\')"><img src="css/Japan.png" /></A></TD>';
		}
		echo '<TD class="quick_menu_right">&nbsp|&nbsp</TD>';
		if($_SESSION['language'] == 'vn'){
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="Tiếng Việt" id="language_vn" style="color:#FF6600;" href="javascript:changelanguage(\'vn\')"><img src="css/Vietnam.png" /></A></TD>';
		}else{
			echo '<TD class="quick_menu_right" style="white-space: nowrap;"><A title="Tiếng Việt" id="language_vn" href="javascript:changelanguage(\'vn\')"><img src="css/Vietnam.png" /></A></TD>';
		}
		echo '<TD class="quick_menu_right">&nbsp&nbsp</TD>';
	}

	echo '<TD align=right class="quick_menu_right" onMouseover="showhint(\''.$translate['THE_BEST_IN_CLASS_HUMAN_RESOURCE_SOLUTION'].'\', this, event, \'150px\')">';
	echo '</TD>';
	if($hidden == ''){
		echo '<TD align=right class="quick_menu_right" onclick="showReminder()">';
		echo "<IMG SRC='" . $rootpath . "/css/theme_" . $theme . "/images/remind.png' width='30' height='15' alt=''>&nbsp;&nbsp;";
		echo '</TD>';
	}
	echo "<TD class='quick_menu_tabs' align='center'><a ACCESSKEY='1' href='" . $rootpath . "/index.php" . "'><span style='text-decoration: underline;'>1</span> " . $translate['MAIN_MENU'] . "</a>&nbsp;&nbsp;</TD>";

	if($isVertical){
		echo "<TD class='quick_menu_tabs' align='center'><a ACCESSKEY='1' href='" . $rootpath . "/VerticalTreeViewMenu.php" . "'><span style='text-decoration: underline;'>2</span> " . $translate['VERTICAL_TREE_VIEW_MENU'] . "</a>&nbsp;&nbsp;</TD>";
	}

	echo "<TD class='quick_menu_tabs test' align='center'><a ACCESSKEY='0' href='" . $rootpath . "/Logout.php" . "' onclick=\"return confirm('" . $translate['ARE_YOU_SURE_YOU_WISH_TO_LOGOUT'] . "');\"><span style='text-decoration: underline;'>3</span> "  . $translate['LOGOUT'] . "</a></TD>";
	echo '</TR>';
	echo '</TABLE>';
} // if
echo '</TD>'; // <TD class="quick_menu"
echo '</TR>';
echo '</TABLE>';

?>