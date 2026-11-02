<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'MANAGEMENT_INPUT_ALLOWANCE','INFORMATION','WARNING','ERROR','ADD_NEW','REMOVE','EMPLOYEE_ID','INPUT_ADDITION',
						'FIND','ORDER','MONTH','YEAR','AMOUNT','NOTES','SELECT','CONFIRM_DELETE','ARE_YOU_SURE_TO_DELETE_THE',
						'ALLOWANCES','UNABLE_TO_DELETE','WORK_SHIFT','PLEASE_ENTER','FIND_ALL_ALLOWANCE_OF_USER','NOT_EXIST','TAXABLE',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var MANAGEMENT_INPUT_ALLOWANCE = '".$translate['MANAGEMENT_INPUT_ALLOWANCE']."';
	var INPUT_ADDITION = '".$translate['INPUT_ADDITION']."';
	var TAXABLE = '".$translate['TAXABLE']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FIND = '".$translate['FIND']."';
	var ORDER = '".$translate['ORDER']."';
	var MONTH = '".$translate['MONTH']."';
	var YEAR = '".$translate['YEAR']."';
	var AMOUNT = '".$translate['AMOUNT']."';
	var NOTES = '".$translate['NOTES']."';
	var SELECT = '".$translate['SELECT']."';
	var ALLOWANCES = '".$translate['ALLOWANCES']."';
	var WORK_SHIFT = '".$translate['WORK_SHIFT']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var NOT_EXIST = '".$translate['NOT_EXIST']."';
	var FIND_ALL_ALLOWANCE_OF_USER = '".$translate['FIND_ALL_ALLOWANCE_OF_USER']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['MANAGEMENT_INPUT_ALLOWANCE'];
include_once('includes/xheader.inc');
$user_id = $_SESSION['UserID'];
$fileName = "InputAllowance.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
<script type="text/javascript">
	var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
</script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/InputAllowance.js"></script>

<CENTER>
	<div id="tabs1" style="width: 560px; padding-top: 10px; text-align:left;">
		<div id="input_allowance_management"></div>
	</div>
</CENTER>

<?php include_once('includes/xfooter.inc');?>