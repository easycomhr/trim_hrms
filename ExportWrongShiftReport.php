<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'WRONG_SHIFT_REPORT','INFORMATION','DATE','EXPORT',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var WRONG_SHIFT_REPORT = '".$translate['WRONG_SHIFT_REPORT']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var DATE = '".$translate['DATE']."';
	var EXPORT = '".$translate['EXPORT']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['WRONG_SHIFT_REPORT'];
include_once('includes/xheader.inc');
$user_id = $_SESSION['UserID'];
$fileName = "ExportWrongShiftReport.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
?>
<script type="text/javascript">
	var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
</script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportWrongShiftReport.js"></script>

<center>
	<div style="margin: 0 auto; width: 250px; text-align: left; margin-top: 10px;">
		<div id="exportreport"></div>	
	</div>
</center>

<script type="text/javascript">
	var date_format_string = '<?php echo $date_format_string;?>';
</script>
<?php include_once('includes/xfooter.inc');?>
