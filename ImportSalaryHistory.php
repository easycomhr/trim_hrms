<?php
include_once('includes/session.inc');

$translate = translate("'IMPORT_SALARY_HISTORY','INFORMATION','WARNING','ERROR','IMPORT','CANCEL','IMPORTING_DATA',
						'PLEASE_SELECT_FILE_EXCEL','SALARY','IMPORT_WAS_COMPLETED_SUCCESSFUL','CHOOSE_FILE','SELECT_A_FILE',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var IMPORT_SALARY_HISTORY = '".$translate['IMPORT_SALARY_HISTORY']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var WARNING = '".$translate['WARNING']."';
	var ERROR = '".$translate['ERROR']."';
	var IMPORT = '".$translate['IMPORT']."';
	var CANCEL = '".$translate['CANCEL']."';
	var SALARY = '".$translate['SALARY']."';
	var CHOOSE_FILE = '".$translate['CHOOSE_FILE']."';
	var SELECT_A_FILE = '".$translate['SELECT_A_FILE']."';
	var IMPORTING_DATA = '".$translate['IMPORTING_DATA']."';
	var IMPORT_WAS_COMPLETED_SUCCESSFUL = '".$translate['IMPORT_WAS_COMPLETED_SUCCESSFUL']."';
	var PLEASE_SELECT_FILE_EXCEL = '".$translate['PLEASE_SELECT_FILE_EXCEL']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['IMPORT_SALARY_HISTORY'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
$fileName = "ImportSalaryHistory.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>	
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/ImportSalaryHistory.js"></script>

<CENTER>
	<div style="margin: 0 auto;width:300px; text-align: left; margin-top: 10px;">
		<div id="importsalary"></div>	
	</div>
</CENTER>

<?php include_once('includes/xfooter.inc');?>