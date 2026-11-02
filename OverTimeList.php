<?php
include_once('includes/session.inc');

$translate = translate("'OVER_TIME','SECTION','GROUP','EMPLOYEE_ID','FROM_DATE','TO_DATE','FIND','INFORMATION','SHIFT',
						'FULL_NAME','TIME_IN','OUT_TIME','OT_KIND','ORG_HOURS','APR_HOURS','APPROVED','ADD_NEW','REMOVE',
						'WARNING','PLEASE_ENTER','ERROR','CONFIRM_DELETE','DELETE','PLEASE_SELECT','SELECT','DATE','EMPLOYEE',
						'ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE','YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY','IS_INVALID',
						'PLEASE_REFRESH_TO_SEE_THAT_RECORD','DOES_NOT_EXIST','AND',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var OVER_TIME = '".$translate['OVER_TIME']."';
	var SECTION = '".$translate['SECTION']."';
	var GROUP = '".$translate['GROUP']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var AND = '".$translate['AND']."';
	var DATE = '".$translate['DATE']."';
	var FIND = '".$translate['FIND']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var SHIFT = '".$translate['SHIFT']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var TIME_IN = '".$translate['TIME_IN']."';
	var OUT_TIME = '".$translate['OUT_TIME']."';
	var OT_KIND = '".$translate['OT_KIND']."';
	var ORG_HOURS = '".$translate['ORG_HOURS']."';
	var APR_HOURS = '".$translate['APR_HOURS']."';
	var APPROVED = '".$translate['APPROVED']."';
	var ERROR = '".$translate['ERROR']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var DELETE = '".$translate['DELETE']."';
	var SELECT = '".$translate['SELECT']."';
	var IS_INVALID = '".$translate['IS_INVALID']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var PLEASE_REFRESH_TO_SEE_THAT_RECORD = '".$translate['PLEASE_REFRESH_TO_SEE_THAT_RECORD']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY = '".$translate['YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY']."';
</script>";

$title = $translate['OVER_TIME'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];

$fileName = "OverTimeList.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
$background_color = isset($_SESSION['HolidayBackgroundColor']) ? $_SESSION['HolidayBackgroundColor'] : '#FF8040';

?>
<style type="text/css">
.holiday{
	background-color: <?php $background_color = '#FF8040'; echo $background_color;?>;
}
</style>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/OverTimeList.js"></script>

	<center>
		<div id="tabs1" style="width: 900px; margin: 0 auto; text-align:left; margin-top: 10px;">
				<div id="editorshiftkeys"></div>
				<div id="shiftid"></div>
		</div>
	</center>

<script type="text/javascript">
	var user_id = '<?php echo $user_id; ?>';
	var click_to_edit = <?php echo $ClickToEdit?>;
	var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
	var date_format_string = '<?php echo $date_format_string;?>';
</script>

<?php include_once('includes/xfooter.inc');?>