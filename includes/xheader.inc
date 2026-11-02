<?php
$menuVertical = (isset($_REQUEST['MenuVertical']) && ($_REQUEST['MenuVertical'] != '')) ? $_REQUEST['MenuVertical']:'';

if ($menuVertical == 'Yes' || $_SESSION['MenuSystem'] == 'vertical'){
	$menuVertical = 'Yes';
	echo '<HTML>';
	echo '<HEAD>';
		echo '<meta name="google-site-verification" content="7N96QPsAjo-2gZVxX2HgxaognXforVr248OH4g2ryxk"/>';
		echo '<meta name="keywords" content="HR software, Payroll, Payroll software, Timesheet, Timesheet software, Human Resource Management System, Human Resource Managemetn System, phần mềm quản lý nhân sự, phần mềm tính lương, phần mềm chấm công, Phần mềm quản lý nhân sự - chấm công - tính lương, French speaking, English speaking, Japanese speaking" />';
		echo '<meta name="description" content="As Professional & Trusted software company in Vietnam, we are providing world-class business management softare like Payroll, Timesheet, HRIS, Accounting, ERP. Live Demo http://www.vtm-vn.com/easycom" />';
		echo '<meta http-equiv="Content-Type" content="text/html; charset=' . _('UTF-8') . '">';
		echo "<link href='css/ext-all.css' rel='stylesheet' type='text/css'>";
		echo "<link href='css/tabs.css' rel='stylesheet' type='text/css'>";
		echo '<link href="css/'. $_SESSION['Theme'] . '/default.css" rel="stylesheet" type="text/css">';
		echo '<link href="css/' . $_SESSION['Theme'] . '/calendar.css" rel="stylesheet" type="text/css">';
		echo '<script src="js/common.js"></script>';
		echo '<script src="js/calendar.js"></script>';
	echo '</HEAD>';
	$style_sheet = 'margin: 0 auto; text-align:left;';
}else{
	include_once('includes/header.inc');
	$style_sheet = 'margin: 0 auto; margin-top:10px; text-align:left;';
}
?>