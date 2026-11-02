<?php
include_once('includes/session.inc');

$translate = translate("'EARLY_LATE_MANAGEMENTS','EMPLOYEE_ID','FULL_NAME','IO_DATE','FIND','INFORMATION','SHIFT','LEAVE',
						'EARLY','LATE','FILTER','ADD_NEW','REMOVE','MONTH','YEAR','TIME_IN','OUT_TIME','NICK_NAME',
						'WARNING','PLEASE_ENTER','ERROR','CONFIRM_DELETE','DELETE','PLEASE_SELECT','REAL_NAME','IS_INVALID',
						'ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE','DOES_NOT_EXIST','EMPLOYEE','EARLY_LATE',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','SELECTED_THE_SHIFT_DURATION_CHECK','DATE',
						'SHIFT_DURATION_CHECK','CANNOT_DELETE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT',
						'HASNT_VALID_DAY_PLEASE_CHOICES_OTHER_MONTH','DUPLICATE_OVERTIME_ON','PLEASE_REFRESH_TO_SEE_THAT_RECORD',
						'CANNOT_UPDATE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT'",$_SESSION['language']);

echo
"<script>

	var EARLY_LATE_MANAGEMENTS = '".$translate['EARLY_LATE_MANAGEMENTS']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var IO_DATE = '".$translate['IO_DATE']."';
	var FIND = '".$translate['FIND']."';
	var DATE = '".$translate['DATE']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var SHIFT = '".$translate['SHIFT']."';
	var EARLY = '".$translate['EARLY']."';
	var LATE = '".$translate['LATE']."';
	var FILTER = '".$translate['FILTER']."';
	var ERROR = '".$translate['ERROR']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var MONTH = '".$translate['MONTH']."';
	var YEAR = '".$translate['YEAR']."';
	var TIME_IN = '".$translate['TIME_IN']."';
	var OUT_TIME = '".$translate['OUT_TIME']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var NICK_NAME = '".$translate['NICK_NAME']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var EARLY_LATE = '".$translate['EARLY_LATE']."';
	var LEAVE = '".$translate['LEAVE']."';
	var REAL_NAME = '".$translate['REAL_NAME']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var IS_INVALID = '".$translate['IS_INVALID']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var DUPLICATE_OVERTIME_ON = '".$translate['DUPLICATE_OVERTIME_ON']."';
	var PLEASE_REFRESH_TO_SEE_THAT_RECORD = '".$translate['PLEASE_REFRESH_TO_SEE_THAT_RECORD']."';
	var SHIFT_DURATION_CHECK = '".$translate['SHIFT_DURATION_CHECK']."';
	var HASNT_VALID_DAY_PLEASE_CHOICES_OTHER_MONTH = '".$translate['HASNT_VALID_DAY_PLEASE_CHOICES_OTHER_MONTH']."';
	var SELECTED_THE_SHIFT_DURATION_CHECK = '".$translate['SELECTED_THE_SHIFT_DURATION_CHECK']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var CANNOT_UPDATE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT = '".$translate['CANNOT_UPDATE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT']."';
	var CANNOT_DELETE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT = '".$translate['CANNOT_DELETE_BECAUSE_THIS_DAY_HAS_BEEN_LOCKED_IN_SHIFT_ASSIGNMENT']."';
	
</script>";

$title = $translate['EARLY_LATE_MANAGEMENTS'];
include_once('includes/xheader.inc');

$fileName = "ShiftDurationCheck.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<style>
.x-grid3-dirty-cell{background:transparent url(./css/images/ext/s.gif) no-repeat 0 0;}
</style>
<script type="text/javascript" src="js/ShiftDurationCheck.js"></script>

<center>
	<div id="tabs1" style="width: 920px; margin: 0 auto;text-align:left; margin-top: 10px;">
		<div id="editor-shiftkeys"></div>
		<div id="shiftid"></div>
	</div>
</center>

<script type="text/javascript">
	var click_to_edit = <?php echo $ClickToEdit; ?>;
	var read_only = <?php echo ($read_only ? 'true' : 'false');?>;
</script>
<?php include_once('includes/xfooter.inc');?>