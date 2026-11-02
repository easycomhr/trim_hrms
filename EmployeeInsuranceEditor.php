<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'INSURANCES_MANAGEMENT','EMPLOYEE_INSURANCES','EMPLOYEE_ID','ID_NUMBER','FIND','REAL_NAME','OR','INFORMATION',
						'SI_NO','SI_DATE','SI_PLACE','HEALTH_NO','HEALTH_PLACE','TERMINATE_DATE','UNABLE_TO_DELETE_WORK_SHIFT',
						'PLEASE_ENTER','ADD_NEW','NOT_EXIST','REMOVE','INSURANCE_NUMBER','WARNING','ERROR','CONFIRM_DELETE',
						'FIND_ALL_ALLOWANCE_OF_USER','EMPLOYEE',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','ARE_YOU_SURE_TO_DELETE_THE'",$_SESSION['language']);

echo 
"<script>

	var INSURANCES_MANAGEMENT = '".$translate['INSURANCES_MANAGEMENT']."';
	var EMPLOYEE_INSURANCES = '".$translate['EMPLOYEE_INSURANCES']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var ID_NUMBER = '".$translate['ID_NUMBER']."';
	var FIND = '".$translate['FIND']."';
	var REAL_NAME = '".$translate['REAL_NAME']."';
	var SI_NO = '".$translate['SI_NO']."';
	var SI_DATE = '".$translate['SI_DATE']."';
	var SI_PLACE = '".$translate['SI_PLACE']."';
	var HEALTH_NO = '".$translate['HEALTH_NO']."';
	var HEALTH_PLACE = '".$translate['HEALTH_PLACE']."';
	var TERMINATE_DATE = '".$translate['TERMINATE_DATE']."';
	var UNABLE_TO_DELETE_WORK_SHIFT = '".$translate['UNABLE_TO_DELETE_WORK_SHIFT']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var NOT_EXIST = '".$translate['NOT_EXIST']."';
	var REMOVE = '".$translate['REMOVE']."';
	var INSURANCE_NUMBER = '".$translate['INSURANCE_NUMBER']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var OR = '".$translate['OR']."';
	var FIND_ALL_ALLOWANCE_OF_USER = '".$translate['FIND_ALL_ALLOWANCE_OF_USER']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
					
</script>";

$title = $translate['INSURANCES_MANAGEMENT'];
include_once('includes/xheader.inc');

$fileName = "EmployeeInsuranceEditor.php";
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

<script type="text/javascript" src="js/EmployeeInsuranceEditor.js"></script>

<center style="padding-left:0px">
	<div id="tabs1" style="width: 800px; padding-top: 10px; text-align:left;">
		<div id="insurance_management"></div>
	</div>
</center>

<?php include_once('includes/xfooter.inc');?>