<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$title = _('Export Annual Leave');
include_once('includes/xheader.inc');
$fileName = 'ExportAnnualLeave.php';
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>	
<script type="text/javascript">
		var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
		var approved = <?php echo $approve ? 'true' : 'false';?>;
</script>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/ExportAnnualLeave.js"></script>

<div style="margin: 0 auto;width:330px; text-align: left; margin-top: 10px;">
	<div id="exportAnnualLeave"></div>	
</div>

<?php include_once('includes/xfooter.inc');?>