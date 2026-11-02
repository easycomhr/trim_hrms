<?php
include_once('includes/session.inc');

$translate = translate("'DEPARTMENT','EXPORT_PAYROLL','GENERAL','INFORMATION','WARNING','ERROR','CANCEL','EXPORT','EXPORT_BY','FROM_DATE','TO_DATE',
						'EMPLOYEE_ID','GROUP','BY_AMOUNT','BY_PERCENT','TAX_REDUCE','EXPORT_PAYROLL_DETAIL','EXPORT_PAYROLL_FULL',
						'EXPORT_FOR_TERMINATED_EMPLOYEE','ALL','OPTION','APPROVE_BY','EXPORT_ALL','IMPORTANT',
						'SALARY_PERIOD','STANDARD_WORKING_DAY','PLEASE_SELECT','PREVIEW','EMPLOYEE',
						'WORKING_DAY','OT_150_HOUR','OT_200_HOUR','OT_300_HOUR','FULL_NAME','FIND','FILTER',
						'OT_OTH_HOUR', 'NIGHT_SHIFT_HOUR', 'UNPAID_LEAVE', 'PAID_LEAVE', 'OUT_EARLY_HOUR', 'IN_LATE_HOUR','TRANSPORTATION_DAY',
						'PLEASE_INPUT_VALUE_FIELD_TAX_REDUCE','FINAL_PROCESSED_TIMESHEET',
						'PLEASE_INPUT_EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var FILTER = '".$translate['FILTER']."';
	var FIND = '".$translate['FIND']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var OT_150_HOUR = '".$translate['OT_150_HOUR']."';
	var OT_200_HOUR = '".$translate['OT_200_HOUR']."';
	var OT_300_HOUR = '".$translate['OT_300_HOUR']."';
	var OT_OTH_HOUR = '".$translate['OT_OTH_HOUR']."';
	var NIGHT_SHIFT_HOUR = '".$translate['NIGHT_SHIFT_HOUR']."';
	var UNPAID_LEAVE = '".$translate['UNPAID_LEAVE']."';
	var PAID_LEAVE = '".$translate['PAID_LEAVE']."';
	var OUT_EARLY_HOUR = '".$translate['OUT_EARLY_HOUR']."';
	var IN_LATE_HOUR = '".$translate['IN_LATE_HOUR']."';
	var WORKING_DAY = '".$translate['WORKING_DAY']."';
	var TRANSPORTATION_DAY = '".$translate['TRANSPORTATION_DAY']."';
    var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
    var PREVIEW = '".$translate['PREVIEW']."';
    var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var EXPORT_PAYROLL = '".$translate['EXPORT_PAYROLL']."';
	var GENERAL = '".$translate['GENERAL']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var CANCEL = '".$translate['CANCEL']."';
	var EXPORT = '".$translate['EXPORT']."';
	var EXPORT_BY = '".$translate['EXPORT_BY']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var GROUP = '".$translate['GROUP']."';
	var BY_AMOUNT = '".$translate['BY_AMOUNT']."';
	var BY_PERCENT = '".$translate['BY_PERCENT']."';
	var TAX_REDUCE = '".$translate['TAX_REDUCE']."';
	var EXPORT_PAYROLL_DETAIL = '".$translate['EXPORT_PAYROLL_DETAIL']."';
	var EXPORT_PAYROLL_FULL = '".$translate['EXPORT_PAYROLL_FULL']."';
	var EXPORT_FOR_TERMINATED_EMPLOYEE = '".$translate['EXPORT_FOR_TERMINATED_EMPLOYEE']."';
	var ALL = '".$translate['ALL']."';
	var APPROVE_BY = '".$translate['APPROVE_BY']."';
	var OPTION = '".$translate['OPTION']."';
	var EXPORT_ALL = '".$translate['EXPORT_ALL']."';
	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var IMPORTANT = '".$translate['IMPORTANT']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var STANDARD_WORKING_DAY = '".$translate['STANDARD_WORKING_DAY']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var PLEASE_INPUT_VALUE_FIELD_TAX_REDUCE = '".$translate['PLEASE_INPUT_VALUE_FIELD_TAX_REDUCE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$menuVertical = (isset($_REQUEST['MenuVertical']) && ($_REQUEST['MenuVertical'] != '')) ? $_REQUEST['MenuVertical'] : '';

if ($menuVertical == 'Yes' || $_SESSION['MenuSystem'] == 'vertical'){
	$menuVertical = 'Yes';
	
	echo '<HTML>';
	echo '<HEAD>';
		echo '<meta http-equiv="Content-Type" content="text/html; charset=' . _('UTF-8') . '">';
		echo "<link href='css/ext-all.css' rel='stylesheet' type='text/css'>";
		echo "<link href='css/tabs.css' rel='stylesheet' type='text/css'>";
	echo '</HEAD>';
	
}else{
	$title = $translate['EXPORT_PAYROLL'];
	include_once('includes/header.inc');
}

$exportFull = true;
$user_id = $_SESSION['UserID'];
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$fileName = "Payroll.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script type="text/javascript">
	var exportFull = <?php echo ($exportFull ? 'true' : 'false');?>;
	var readOnly = <?php echo ($read_only ? 'true' : 'false');?>;
	var approved = <?php echo ($approve ? 'true' : 'false');?>;
	var userid = '<?php echo $user_id;?>'
</script>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>

<script type="text/javascript" src="js/ExportTaxFinalization.js"></script>

<CENTER>
    <div id="tabs1" style="margin: 0 auto; width:300px; margin-top: 10px; text-align: left;">
            <div id="export-payroll"></div>
    </div>
</CENTER>

<script type="text/javascript">	
</script>

<?php
if ($menuVertical == 'Yes'){
	echo '</HTML>';
}else{	
	include_once('includes/footer.inc');
}
?>