<?php
$pageSecurity = 15;

include_once('includes/session.inc');

$translate = translate("'SUCCESSFUL','PREVIEW','CALCULATE_SALARY','INFORMATION','WARNING','ERROR','CANCEL','MAKE','FROM_DATE','TO_DATE','EXPORT_PAYROLL',
						'SELECT','SALARY','PERIOD','STANDARD_WORKING_DAY','DEPARTMENT','ALL','OPTION','APPROVE_BY','FIND','FILTER','FULL_NAME',
						'THE_SALARY_RECORD_OF','HAS_NOT_BEEN_CREATED','PROCESSING','DOES_NOT_EXIST_AT_USER','EMPLOYEE', 'FINAL_PROCESSED_TIMESHEET',
						'SALARY_PERIOD','IMPORTANT','PLEASE_INPUT_EMPLOYEE_ID','PLEASE_SELECT','PLEASE_WAIT_MINUTE', 'CALCULATE_TYPE', 'CALCULATE_MANAGEMENT',
						'FINAL_PROCESSED_TIMESHEET','EMPLOYEE_ID','FULL_NAME','WORKING_DAY','OT_150_HOUR','OT_200_HOUR','OT_300_HOUR',
						'OT_OTH_HOUR', 'NIGHT_SHIFT_HOUR', 'UNPAID_LEAVE', 'PAID_LEAVE', 'OUT_EARLY_HOUR', 'IN_LATE_HOUR','TRANSPORTATION_DAY',
						'EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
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
	var SUCCESSFUL = '".$translate['SUCCESSFUL']."';
	var PREVIEW = '".$translate['PREVIEW']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var FILTER = '".$translate['FILTER']."';
	var FIND = '".$translate['FIND']."';
	var CALCULATE_TYPE = '".$translate['CALCULATE_TYPE']."';
	var CALCULATE_SALARY = '".$translate['CALCULATE_SALARY']."';
	var EXPORT_PAYROLL = '".$translate['EXPORT_PAYROLL']."';
	var CALCULATE_MANAGEMENT = '".$translate['CALCULATE_MANAGEMENT']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var CANCEL = '".$translate['CANCEL']."';
	var MAKE = '".$translate['MAKE']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var SELECT = '".$translate['SELECT']."';
	var SALARY = '".$translate['SALARY']."';
	var PERIOD = '".$translate['PERIOD']."';
	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var STANDARD_WORKING_DAY = '".$translate['STANDARD_WORKING_DAY']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var ALL = '".$translate['ALL']."';
	var PROCESSING = '".$translate['PROCESSING']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var OPTION = '".$translate['OPTION']."';
	var APPROVE_BY = '".$translate['APPROVE_BY']."';
	var IMPORTANT = '".$translate['IMPORTANT']."';
	var DOES_NOT_EXIST_AT_USER = '".$translate['DOES_NOT_EXIST_AT_USER']."';
	var HAS_NOT_BEEN_CREATED = '".$translate['HAS_NOT_BEEN_CREATED']."';
	var THE_SALARY_RECORD_OF = '".$translate['THE_SALARY_RECORD_OF']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['CALCULATE_MANAGEMENT'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
$fileName = "CalculateSalary.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/CalculateSalary.js"></script>

<CENTER>
	<div id="tabs1" style="margin: 0 auto; width:300px; margin-top: 10px; text-align: left;">
		<div id="approveOTLeave"></div>
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>