<?php
$pageSecurity = 15;

include_once('includes/session.inc');

$translate = translate("'SUCCESSFUL','PREVIEW','ALLOWANCE_MANAGEMENT','WARNING','ERROR','CANCEL','NOTES','FROM_DATE','TO_DATE',
						'SELECT','ALLOWANCES_AMOUNT','DATA','ON_DATE','ALLOWANCE','ALL','REMOVE','APPROVE_BY','FIND','FILTER',
						'ALLOWANCE_TYPE','HAS_NOT_BEEN_CREATED','ALREADY_EXIST','DOES_NOT_EXIST','EMPLOYEE', 'ADD_NEW',
						'DATE','IMPORTANT','PLEASE_INPUT_EMPLOYEE_ID','PLEASE_SELECT','PLEASE_WAIT_MINUTE',
						'MUST_BE_DIFFERENCE','EMPLOYEE_ID','FULL_NAME','FULL_NAME',
						'ARE_YOU_SURE_TO_DELETE_THE', 'UNABLE_TO_DELETE', 'CONFIRM_DELETE',
						'EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
	"<script>

	var ADD_NEW = '".$translate['ADD_NEW']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var SUCCESSFUL = '".$translate['SUCCESSFUL']."';
	var PREVIEW = '".$translate['PREVIEW']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var FILTER = '".$translate['FILTER']."';
	var FIND = '".$translate['FIND']."';
	var ALLOWANCE_TYPE = '".$translate['ALLOWANCE_TYPE']."';
	var ALLOWANCE_MANAGEMENT = '".$translate['ALLOWANCE_MANAGEMENT']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var CANCEL = '".$translate['CANCEL']."';
	var NOTES = '".$translate['NOTES']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var SELECT = '".$translate['SELECT']."';
	var ALLOWANCES_AMOUNT = '".$translate['ALLOWANCES_AMOUNT']."';
	var DATA = '".$translate['DATA']."';
	var DATE = '".$translate['DATE']."';
	var ON_DATE = '".$translate['ON_DATE']."';
	var ALLOWANCE = '".$translate['ALLOWANCE']."';
	var ALL = '".$translate['ALL']."';
	var ALREADY_EXIST = '".$translate['ALREADY_EXIST']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var REMOVE = '".$translate['REMOVE']."';
	var APPROVE_BY = '".$translate['APPROVE_BY']."';
	var IMPORTANT = '".$translate['IMPORTANT']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var HAS_NOT_BEEN_CREATED = '".$translate['HAS_NOT_BEEN_CREATED']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var MUST_BE_DIFFERENCE = '".$translate['MUST_BE_DIFFERENCE']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';

</script>";

$title = $translate['ALLOWANCE_MANAGEMENT'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
$fileName = "AllowanceManagement.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>

<script>
	var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
	var menuVertical = '<?php echo $menuVertical; ?>';
</script>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/AllowanceManagement.js"></script>

<div id="tabs1" style="margin: 0 auto; width:800px; margin-top: 10px; text-align: left;">
	<div id="allowance"></div>
</div>
<?php include_once('includes/xfooter.inc');?>