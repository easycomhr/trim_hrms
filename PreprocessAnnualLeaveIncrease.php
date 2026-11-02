<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'PROCESS_DATA','SALARY_PERIOD','GENERAL','FROM_DATE','TO_DATE','PROCESS_BY',".
						"'EMPLOYEE_ID','GROUP','ALL','PROCESS','CANCEL','PLEASE_SELECT_FROM_DATE',".
						"'PLEASE_SELECT_TO_DATE','PLEASE_SELECT_GROUP','PLEASE_INPUT_EMPLOYEE_ID',".
						"'PROCESSING','PLEASE_WAIT_MINUTE','PROCESS_DATA_WAS_COMPLETED_SUCCESSFUL'",$_SESSION['language']);

echo 
"<script>

	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var PROCESS_DATA = '".$translate['PROCESS_DATA']."';
	var GENERAL = '".$translate['GENERAL']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var PROCESS_BY = '".$translate['PROCESS_BY']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var GROUP = '".$translate['GROUP']."';
	var ALL = '".$translate['ALL']."';
	var PROCESS = '".$translate['PROCESS']."';
	var CANCEL = '".$translate['CANCEL']."';
	var PLEASE_SELECT_FROM_DATE = '".$translate['PLEASE_SELECT_FROM_DATE']."';
	var PLEASE_SELECT_TO_DATE = '".$translate['PLEASE_SELECT_TO_DATE']."';
	var PLEASE_SELECT_GROUP = '".$translate['PLEASE_SELECT_GROUP']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var PROCESSING = '".$translate['PROCESSING']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var PROCESS_DATA_WAS_COMPLETED_SUCCESSFUL = '".$translate['PROCESS_DATA_WAS_COMPLETED_SUCCESSFUL']."';
	
</script>";

$title = $translate['PROCESS_DATA'];
include_once('includes/xheader.inc');

$fileName = "PreprocessAnnualLeaveIncrease.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>

<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script>
var read_only = <?php echo $read_only ? 'true' : 'false';?>;
var menuVertical = '<?php echo $menuVertical; ?>';
</script>

<script type="text/javascript" src="js/PreprocessAnnualLeaveIncrease.js"></script>

<center>
	<div id="tabs1" style="margin: 0 auto; width:240px; margin-top: 10px; text-align: left;">
			<div id="processdata"></div>
	</div>
</center>

<?php include_once('includes/xfooter.inc');?>
