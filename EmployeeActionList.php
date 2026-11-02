<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'EMPLOYEE_ACTION','PLEASE_WAIT','ACTION','GROUP_ACTION','ACTION_GROUPS','ERROR','CANCEL','NOTES','FROM_DATE','TO_DATE','EXPORT_PAYROLL',
						'SELECT','ACTION_GROUP_NAME','ACTION_GROUP_ID','ACTION_GROUP','DEPARTMENT','ALL','OPTION','APPROVE_BY','FIND','FILTER','FULL_NAME',
						'FUNCTION_MANAGEMENT','FILE_NAME','DOES_NOT_EXIST_AT_USER','EMPLOYEE',
						'SALARY_PERIOD','IMPORTANT','FUNCTION_NAME','PLEASE_SELECT','PLEASE_WAIT_MINUTE', 'CALCULATE_TYPE', 'CALCULATE_MANAGEMENT',
						'FINAL_PROCESSED_TIMESHEET','EMPLOYEE_ID','FULL_NAME','PAGE_SECURITY','ADD_NEW','REMOVE','CONFIRM_DELETE',
						'CODE','ENGLISH','VIETNAMESE','JAPANESE','GROUP_ACTION',
						'OT_OTH_HOUR', 'NIGHT_SHIFT_HOUR', 'UNPAID_LEAVE', 'PAID_LEAVE', 'OUT_EARLY_HOUR', 'IN_LATE_HOUR','TRANSPORTATION_DAY',
						'EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
    "<script>

var CODE = '".$translate['CODE']."';
var ENGLISH = '".$translate['ENGLISH']."';
var VIETNAMESE = '".$translate['VIETNAMESE']."';
var JAPANESE = '".$translate['JAPANESE']."';
var EMPLOYEE_ACTION = '".$translate['EMPLOYEE_ACTION']."';
var ADD_NEW = '".$translate['ADD_NEW']."';
var REMOVE = '".$translate['REMOVE']."';
var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
var OT_OTH_HOUR = '".$translate['OT_OTH_HOUR']."';
var NIGHT_SHIFT_HOUR = '".$translate['NIGHT_SHIFT_HOUR']."';
var UNPAID_LEAVE = '".$translate['UNPAID_LEAVE']."';
var PAID_LEAVE = '".$translate['PAID_LEAVE']."';
var OUT_EARLY_HOUR = '".$translate['OUT_EARLY_HOUR']."';
var IN_LATE_HOUR = '".$translate['IN_LATE_HOUR']."';
var PAGE_SECURITY = '".$translate['PAGE_SECURITY']."';
var TRANSPORTATION_DAY = '".$translate['TRANSPORTATION_DAY']."';
var PLEASE_WAIT = '".$translate['PLEASE_WAIT']."';
var EMPLOYEE = '".$translate['EMPLOYEE']."';
var FULL_NAME = '".$translate['FULL_NAME']."';
var FILTER = '".$translate['FILTER']."';
var FIND = '".$translate['FIND']."';
var CALCULATE_TYPE = '".$translate['CALCULATE_TYPE']."';
var ACTION = '".$translate['ACTION']."';
var EXPORT_PAYROLL = '".$translate['EXPORT_PAYROLL']."';
var CALCULATE_MANAGEMENT = '".$translate['CALCULATE_MANAGEMENT']."';
var GROUP_ACTION = '".$translate['GROUP_ACTION']."';
var ACTION_GROUPS = '".$translate['ACTION_GROUPS']."';
var ERROR = '".$translate['ERROR']."';
var CANCEL = '".$translate['CANCEL']."';
var NOTES = '".$translate['NOTES']."';
var FROM_DATE = '".$translate['FROM_DATE']."';
var TO_DATE = '".$translate['TO_DATE']."';
var SELECT = '".$translate['SELECT']."';
var ACTION_GROUP_NAME = '".$translate['ACTION_GROUP_NAME']."';
var ACTION_GROUP_ID = '".$translate['ACTION_GROUP_ID']."';
var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
var ACTION_GROUP = '".$translate['ACTION_GROUP']."';
var DEPARTMENT = '".$translate['DEPARTMENT']."';
var ALL = '".$translate['ALL']."';
var FILE_NAME = '".$translate['FILE_NAME']."';
var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
var FUNCTION_NAME = '".$translate['FUNCTION_NAME']."';
var OPTION = '".$translate['OPTION']."';
var APPROVE_BY = '".$translate['APPROVE_BY']."';
var IMPORTANT = '".$translate['IMPORTANT']."';
var DOES_NOT_EXIST_AT_USER = '".$translate['DOES_NOT_EXIST_AT_USER']."';
var FUNCTION_MANAGEMENT = '".$translate['FUNCTION_MANAGEMENT']."';
var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';

</script>";

$title = $translate['GROUP_ACTION'];
include_once('includes/xheader.inc');

$fileName = "EmployeeActionList.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
    <link rel="stylesheet" type="text/css" href="css/CheckHeader.css" media="screen" />
    <link href='libraries/Extjs-4.1/resources/css/ext-all.css' rel='stylesheet' type='text/css'>
    <script type="text/javascript" src="libraries/Extjs-4.1/ext-all.js"></script>
    <script type="text/javascript" src="js/CheckColumn.js"></script>
    <script type="text/javascript" src="js/MultiCellSelectionModel.js"></script>
    <script type="text/javascript" src="js/EmployeeActionGroup.js"></script>
    <script type="text/javascript" src="js/EmployeeActionRule.js"></script>
    <script type="text/javascript" src="js/EmployeeTabList.js"></script>

    <center>
        <div id="tabs1" style="margin: 0 auto; width:770px; margin-top: 10px; text-align: left;">
            <div id="employee_list"></div>
        </div>
    </center>
<?php include_once('includes/xfooter.inc');?>