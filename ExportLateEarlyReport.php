<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'EXPORT_LATE_EARLY_REPORT','INFORMATION','FROM_DATE','TO_DATE','EXPORT',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var EXPORT_LATE_EARLY_REPORT = '".$translate['EXPORT_LATE_EARLY_REPORT']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var EXPORT = '".$translate['EXPORT']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['EXPORT_LATE_EARLY_REPORT'];
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
$user_id = $_SESSION['UserID'];

$fileName = "ExportLateEarlyReport.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportLateEarlyReport.js"></script>
<center>
<div style="margin: 0 auto; width: 250px; text-align: left; margin-top: 10px;">
	<div id="exportreport"></div>	
</div>
</center>
<script type="text/javascript">
	var date_format_string = '<?php echo $date_format_string;?>';
</script>
<?php include_once('includes/xfooter.inc');?>
