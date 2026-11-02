<?php
include_once('includes/session.inc');

$translate = translate("'EMPLOYEE_ID','FULL_NAME','BIRTH_DAY','DEPARTMENT','POSITION','EMPLOYEES_LIST','OR','ERROR',
						'PLEASE_ENTER','WARNING','NICK_NAME','EMPLOYEE_NAME','ADD_NEW','FIND','REMOVE','EMPLOYEE',
						'UNABLE_TO_DELETE','SUCCESSFUL','DELETE','PLEASE_WAIT_MINUTE','CONFIRM_DELETE','DELETING_DATA',
						'ARE_YOU_SURE_TO_DELETE_THE','INFORMATION','THE_SELECTED_USER_HAS_BEEN_UPDATED','ARE_EXISTED',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo 
"<script>

	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var BIRTH_DAY = '".$translate['BIRTH_DAY']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var POSITION = '".$translate['POSITION']."';
	var EMPLOYEES_LIST = '".$translate['EMPLOYEES_LIST']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var NICK_NAME = '".$translate['NICK_NAME']."';
	var EMPLOYEE_NAME = '".$translate['EMPLOYEE_NAME']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var FIND = '".$translate['FIND']."';
	var REMOVE = '".$translate['REMOVE']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var SUCCESSFUL = '".$translate['SUCCESSFUL']."';
	var DELETE = '".$translate['DELETE']."';
	var OR = '".$translate['OR']."';
	var ERROR = '".$translate['ERROR']."';
	var ARE_EXISTED = '".$translate['ARE_EXISTED']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var DELETING_DATA = '".$translate['DELETING_DATA']."';
	var THE_SELECTED_USER_HAS_BEEN_UPDATED = '".$translate['THE_SELECTED_USER_HAS_BEEN_UPDATED']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['EMPLOYEE'];
include_once('includes/xheader.inc');

$fileName = "Employee.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$not_work = (isset($_REQUEST['NotWork'])&& $_REQUEST['NotWork'] == 'yes')  ? 1 : 0;

$gridTitle = Num($not_work) == 1 ? 'đã nghỉ việc' : '';
?>
<script type="text/javascript">
	var not_work = <?php echo $not_work; ?>;
	var grid_title = '<?php echo $gridTitle; ?>';
	var read_only = <?php echo ($read_only ? 'true' : 'false');?>;
</script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/Employee.js"></script>

<CENTER>
	<div id="tabs1" style="margin: 0 auto; width:630px; text-align: left;  margin-top: 10px;">
		<div id="editor-shiftkeys"></div>
		<div id="shiftid"></div>
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>