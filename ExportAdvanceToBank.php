<?php
include_once('includes/session.inc');

$translate = translate("'EXPORT_SALARY_TO_BANK','INFORMATION','SALARY_PERIOD','EXPORT',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var EXPORT_SALARY_TO_BANK = '".$translate['EXPORT_SALARY_TO_BANK']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var EXPORT = '".$translate['EXPORT']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = 'Export Tạm ứng chuyển ngân hàng';
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$user_id = $_SESSION['UserID'];
$fileName = "ExportAdvanceToBank.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportAdvanceToBank.js"></script>

<CENTER>
	<div style="margin: 0 auto; width: 250px; text-align: left; margin-top: 10px;">
		<div id="exportreport"></div>	
	</div>
</CENTER>

<?php include_once('includes/xfooter.inc');?>