<?php
include_once('includes/session.inc');

$translate = translate("'SALARY_HISTORIES','INFORMATION','RANK','INDEX','SALARY','EMPLOYEE_ID','ADD_NEW','REMOVE','WARNING',
						'CONFIRM_DELETE','ERROR','FULL_NAME','FIND','EXPORT','APPLY_DATE','UNION','H_INS','S_INS','YEAR',
						'ARE_YOU_SURE_TO_DELETE_THE','POSITION','DEPARTMENT','SELECT_A_STATE','ERROR_DATA_INPUT','THE_DATE',
						'APPLIED_DATE_MUST_BE_DEFFERENT','ERROR_SELECT_DATE','IS_ALREADY_EXISTING','UNABLE_TO_DELETE',
						'EXPORT_TO_EXCEL','FILTER','EMPLOYEE','PLEASE_INPUT_EMPLOYEE_ID','YOU_ADDED_NEW_RECORD','OR',
						'INPUT_EMPLOYEE_ID',
						'PLEASE_SELECT','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var SALARY_HISTORIES = '".$translate['SALARY_HISTORIES']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var RANK = '".$translate['RANK']."';
	var INDEX = '".$translate['INDEX']."';
	var SALARY = '".$translate['SALARY']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var ERROR = '".$translate['ERROR']."';
	var WARNING = '".$translate['WARNING']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var FIND = '".$translate['FIND']."';
	var FILTER = '".$translate['FILTER']."';
	var EXPORT = '".$translate['EXPORT']."';
	var APPLY_DATE = '".$translate['APPLY_DATE']."';
	var UNION = '".$translate['UNION']."';
	var H_INS = '".$translate['H_INS']."';
	var S_INS = '".$translate['S_INS']."';
	var YEAR = '".$translate['YEAR']."';
	var OR = '".$translate['OR']."';
	var THE_DATE = '".$translate['THE_DATE']."';
	var POSITION = '".$translate['POSITION']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var INPUT_EMPLOYEE_ID = '".$translate['INPUT_EMPLOYEE_ID']."';
	var ERROR_SELECT_DATE = '".$translate['ERROR_SELECT_DATE']."';
	var ERROR_DATA_INPUT = '".$translate['ERROR_DATA_INPUT']."';
	var SELECT_A_STATE = '".$translate['SELECT_A_STATE']."';
	var EXPORT_TO_EXCEL = '".$translate['EXPORT_TO_EXCEL']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var YOU_ADDED_NEW_RECORD = '".$translate['YOU_ADDED_NEW_RECORD']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var IS_ALREADY_EXISTING = '".$translate['IS_ALREADY_EXISTING']."';
	var APPLIED_DATE_MUST_BE_DEFFERENT = '".$translate['APPLIED_DATE_MUST_BE_DEFFERENT']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['SALARY_HISTORIES'];
include_once('includes/xheader.inc');
$user_id = $_SESSION['UserID'];

$fileName = "SalaryHistories.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<style>
body {
    overflow: hidden;
}
</style>
<script type="text/javascript">
	var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
</script>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/SalaryHistories.js"></script>

<CENTER>
	<div id="tabs1" style="margin: 0 auto; width:780px; margin-top: 10px; text-align: left;">
		<div id="salaryhistory"></div>
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>