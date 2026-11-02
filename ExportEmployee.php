<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'EXPORT_EMPLOYEE','PLEASE_CHECK_AT_LEAST_A_FIELD','WARNING',
						'CHECK_UNCHECK_ALL','EXPORT'",$_SESSION['language']);

echo
"<script>

	var EXPORT_EMPLOYEE = '".$translate['EXPORT_EMPLOYEE']."';
	var PLEASE_CHECK_AT_LEAST_A_FIELD = '".$translate['PLEASE_CHECK_AT_LEAST_A_FIELD']."';
	var CHECK_UNCHECK_ALL = '".$translate['CHECK_UNCHECK_ALL']."';
	var EXPORT = '".$translate['EXPORT']."';
	var WARNING = '".$translate['WARNING']."';
	
</script>";

$title = $translate['EXPORT_EMPLOYEE'];
include_once('includes/xheader.inc');

$fileName = "ExportEmployee.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$not_work = (isset($_REQUEST['NotWork'])&& $_REQUEST['NotWork'] == 'yes')  ? 1 : 0;
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
?>
<script type="text/javascript">
	var not_work = <?php echo $not_work; ?>;
	var read_only = <?php echo ($read_only ? 'true' : 'false');?>;
    var date_format_string = '<?php echo $date_format_string;?>';
</script>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/ExportEmployee.js"></script>

<CENTER>
	<div style="margin: 0 auto; width: 250px; text-align: left; margin-top: 10px;">
		<div id="exportemployee"></div>	
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>