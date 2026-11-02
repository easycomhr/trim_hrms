<?php
include_once('includes/session.inc');

$translate = translate("'USER_LEAVE','EMPLOYEE_ID','FULL_NAME','LEAVE_DATE','LEAVE_AMOUNT','LEAVE','APPROVED','FIND',
						'INFORMATION','DEPARTMENT','PERIOD','CHECK_UNCHECK_ALL','ADD_NEW','REMOVE','WARNING','ERROR',
						'PLEASE_ENTER','CONFIRM_DELETE','PLEASE_SELECT','ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE',
						'DOES_NOT_EXIST','EMPLOYEE','FROM_DATE','TO_DATE','THIS_RECORD_HAS_BEEN_LOCKED','SELECT','OR',
						'YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY','NO_DATA_TO_DISPLAY','LEAVE_HOUR',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','ALREADY_EXIST'",$_SESSION['language']);

echo
"<script>

	var USER_LEAVE = '".$translate['USER_LEAVE']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var LEAVE_DATE = '".$translate['LEAVE_DATE']."';
	var LEAVE_AMOUNT = '".$translate['LEAVE_AMOUNT']."';
	var LEAVE_HOUR = '".$translate['LEAVE_HOUR']."';
	var LEAVE = '".$translate['LEAVE']."';
	var APPROVED = '".$translate['APPROVED']."';
	var FIND = '".$translate['FIND']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var PERIOD = '".$translate['PERIOD']."';
	var CHECK_UNCHECK_ALL = '".$translate['CHECK_UNCHECK_ALL']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var ERROR = '".$translate['ERROR']."';
	var REMOVE = '".$translate['REMOVE']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var OR = '".$translate['OR']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var SELECT = '".$translate['SELECT']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var NO_DATA_TO_DISPLAY = '".$translate['NO_DATA_TO_DISPLAY']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var THIS_RECORD_HAS_BEEN_LOCKED = '".$translate['THIS_RECORD_HAS_BEEN_LOCKED']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY = '".$translate['YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var ALREADY_EXIST = '".$translate['ALREADY_EXIST']."';
	
</script>";

$title = $translate['USER_LEAVE'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
$fileName = "UserLeaveByDept.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/UserLeaveByDept.js"></script>
	<center>
		<div id="tabs1" style="width: 685px; margin: 0 auto; text-align:left; margin-top: 10px;">
				<div id="editor-shiftkeys"></div>
				<div id="shiftid"></div>
		</div>
	</center>
<script type="text/javascript">
	var readOnly = <?php echo ($read_only ? 'true' : 'false');?>;
	var user_id = '<?php echo $user_id; ?>';
	var date_format_string = '<?php echo $date_format_string;?>';
	var approved = <?php echo $approve;?>;
	var singleSelect = <?php echo ((isset($SingleSelect) && $SingleSelect) ? 'true' : 'false');?>;
</script>

<?php include_once('includes/xfooter.inc');?>