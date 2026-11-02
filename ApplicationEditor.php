<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'MODULE_NAME','ORDER','HIDDEN','ICON','MODULE_MANAGEMENT','ERROR','CANCEL','NOTES','FROM_DATE','TO_DATE','EXPORT_PAYROLL',
						'SELECT','FUNCTION_GROUP','FUNCTION_GROUPS','STANDARD_WORKING_DAY','DEPARTMENT','ALL','OPTION','APPROVE_BY','FIND','FILTER','FULL_NAME',
						'FUNCTION_NAME_FILE_NAME','HAS_NOT_BEEN_CREATED','PROCESSING','DOES_NOT_EXIST_AT_USER','EMPLOYEE',
						'SALARY_PERIOD','IMPORTANT','PLEASE_INPUT_EMPLOYEE_ID','PLEASE_SELECT','PLEASE_WAIT_MINUTE', 'CALCULATE_TYPE', 'CALCULATE_MANAGEMENT',
						'FINAL_PROCESSED_TIMESHEET','EMPLOYEE_ID','FULL_NAME','WORKING_DAY','ADD_NEW','REMOVE','OT_300_HOUR',
						'CODE','ENGLISH','VIETNAMESE','JAPANESE',
						'OT_OTH_HOUR', 'NIGHT_SHIFT_HOUR', 'UNPAID_LEAVE', 'PAID_LEAVE', 'OUT_EARLY_HOUR', 'IN_LATE_HOUR','TRANSPORTATION_DAY',
						'EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

var CODE = '".$translate['CODE']."';
var ENGLISH = '".$translate['ENGLISH']."';
var VIETNAMESE = '".$translate['VIETNAMESE']."';
var JAPANESE = '".$translate['JAPANESE']."';
var MODULE_NAME = '".$translate['MODULE_NAME']."';
var ADD_NEW = '".$translate['ADD_NEW']."';
var REMOVE = '".$translate['REMOVE']."';
var OT_300_HOUR = '".$translate['OT_300_HOUR']."';
var OT_OTH_HOUR = '".$translate['OT_OTH_HOUR']."';
var NIGHT_SHIFT_HOUR = '".$translate['NIGHT_SHIFT_HOUR']."';
var UNPAID_LEAVE = '".$translate['UNPAID_LEAVE']."';
var PAID_LEAVE = '".$translate['PAID_LEAVE']."';
var OUT_EARLY_HOUR = '".$translate['OUT_EARLY_HOUR']."';
var IN_LATE_HOUR = '".$translate['IN_LATE_HOUR']."';
var WORKING_DAY = '".$translate['WORKING_DAY']."';
var TRANSPORTATION_DAY = '".$translate['TRANSPORTATION_DAY']."';
var ORDER = '".$translate['ORDER']."';
var EMPLOYEE = '".$translate['EMPLOYEE']."';
var FULL_NAME = '".$translate['FULL_NAME']."';
var FILTER = '".$translate['FILTER']."';
var FIND = '".$translate['FIND']."';
var CALCULATE_TYPE = '".$translate['CALCULATE_TYPE']."';
var HIDDEN = '".$translate['HIDDEN']."';
var EXPORT_PAYROLL = '".$translate['EXPORT_PAYROLL']."';
var CALCULATE_MANAGEMENT = '".$translate['CALCULATE_MANAGEMENT']."';
var ICON = '".$translate['ICON']."';
var MODULE_MANAGEMENT = '".$translate['MODULE_MANAGEMENT']."';
var ERROR = '".$translate['ERROR']."';
var CANCEL = '".$translate['CANCEL']."';
var NOTES = '".$translate['NOTES']."';
var FROM_DATE = '".$translate['FROM_DATE']."';
var TO_DATE = '".$translate['TO_DATE']."';
var SELECT = '".$translate['SELECT']."';
var FUNCTION_GROUP = '".$translate['FUNCTION_GROUP']."';
var FUNCTION_GROUPS = '".$translate['FUNCTION_GROUPS']."';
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
var FUNCTION_NAME_FILE_NAME = '".$translate['FUNCTION_NAME_FILE_NAME']."';
var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';

</script>";

$title = $translate['MODULE_MANAGEMENT'];
include_once('includes/xheader.inc');

$fileName = "ApplicationEditor.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/ApplicationEditor.js"></script>

<center>
	<div id="tabs1" style="width: 1200px; padding-top: 10px; text-align:left;">
		<div id="application_management"></div>
	</div>
</center>
<?php include_once('includes/xfooter.inc');?>