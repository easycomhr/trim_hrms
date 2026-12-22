<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'SHIFT_ASSIGNMENT_BY_DEPARTMENT','SECTION','GROUP','EMPLOYEE_ID','PERIOD','FROM_DATE','TO_DATE',
						'FIND','INFORMATION','NAME','SHIFT_KEY','FULL_NAME','DATE','TIME_IN','OUT_TIME','OT_HOUR','TIME',
						'WARNING','LOCKED_KEY','AT_TIME','DIRECTION','PLEASE_ENTER','ERROR','CONFIRM_DELETE','SALARY_PERIOD',
						'EMPLOYEE','ARE_YOU_SURE_TO_DELETE_THE','PLEASE_WAIT','UNABLE_TO_DELETE','DELETE','INFORMATION',
						'YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY','PLEASE_SELECT_SECTION_OR_GROUP_OR_INPUT_EMPLOYEE_ID',
						'THE_COMMIT_DATABASE_TRANSACTION_FAILED','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var SHIFT_ASSIGNMENT_BY_DEPARTMENT = '".$translate['SHIFT_ASSIGNMENT_BY_DEPARTMENT']."';
	var SECTION = '".$translate['SECTION']."';
	var GROUP = '".$translate['GROUP']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var PERIOD = '".$translate['PERIOD']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var FIND = '".$translate['FIND']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var NAME = '".$translate['NAME']."';
	var SHIFT_KEY = '".$translate['SHIFT_KEY']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var DATE = '".$translate['DATE']."';
	var TIME = '".$translate['TIME']."';
	var TIME_IN = '".$translate['TIME_IN']."';
	var OUT_TIME = '".$translate['OUT_TIME']."';
	var OT_HOUR = '".$translate['OT_HOUR']."';
	var ERROR = '".$translate['ERROR']."';
	var LOCKED_KEY = '".$translate['LOCKED_KEY']."';
	var AT_TIME = '".$translate['AT_TIME']."';
	var DIRECTION = '".$translate['DIRECTION']."';
	var PLEASE_WAIT = '".$translate['PLEASE_WAIT']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var DELETE = '".$translate['DELETE']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var THE_COMMIT_DATABASE_TRANSACTION_FAILED = '".$translate['THE_COMMIT_DATABASE_TRANSACTION_FAILED']."';
	var YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY = '".$translate['YOU_MUST_UNCHECK_LOCKED_COLUMN_TO_MODIFY']."';
	var PLEASE_SELECT_SECTION_OR_GROUP_OR_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_SELECT_SECTION_OR_GROUP_OR_INPUT_EMPLOYEE_ID']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['SHIFT_ASSIGNMENT_BY_DEPARTMENT'];
include_once('includes/xheader.inc');

$userid = $_SESSION['UserID'];
$fileName = "ShiftAssignmentbyDept.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$edit_shiftkey = isset($_GET['SO']) ? true : false;
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
$background_color = isset($_SESSION['HolidayBackgroundColor']) ? $_SESSION['HolidayBackgroundColor'] : '#FF8040';

?>

<style type="text/css">
.colorofchange{
	background-color: <?php $background_color = '#FF8080'; echo $background_color;?>;
}
.ts-row-error, .ts-row-error td{
	background-color: #FFD6D6 !important;
}
.red{
	background-color: <?php $background_color = '#FF8040'; echo $background_color;?>;
}
</style>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/ShiftAssignmentbyDept.js"></script>
 <!-- container for the existing markup tabs -->
 
<center>
<div id="tabs1" style="width: 880px; margin: 0 auto; text-align:left; margin-top: 10px;">
	<div id="editor-shiftkeys"></div>
    <div id="shiftid"></div>
</div>
</center> 

<script type="text/javascript">
	var userid = '<?php echo $userid; ?>';
	var click_to_edit = <?php echo $ClickToEdit?>;
	var read_only = <?php echo ($read_only ? 'true' : 'false');?>;
	var date_format_string = '<?php echo $date_format_string;?>';
	var edit_shiftkey = '<?php echo $edit_shiftkey;?>';
</script>
<?php include_once('includes/xfooter.inc');?>