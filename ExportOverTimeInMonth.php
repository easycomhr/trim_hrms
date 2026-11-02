<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'EXPORT_OVERTIME_IN_MONTH','FROM_DATE','TO_DATE','EXPORT'",$_SESSION['language']);

echo 
"<script>

	var EXPORT_OVERTIME_IN_MONTH = '".$translate['EXPORT_OVERTIME_IN_MONTH']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var EXPORT = '".$translate['EXPORT']."';
	
</script>";

$title = $translate['EXPORT_OVERTIME_IN_MONTH'];
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$fileName = "ExportOverTimeInMonth.php";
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
<script type="text/javascript" src="js/ExportOverTimeInMonth.js"></script>

<center>
<div style="margin: 0 auto; width: 250px; text-align: left; margin-top: 10px;">
	<div id="exportreport"></div>	
</div>
</center>
<script type="text/javascript">
	var date_format_string = '<?php echo $date_format_string;?>';
</script>
<?php include_once('includes/xfooter.inc');?>
