<?php
$pageSecurity = 15;
include_once('includes/session.inc');


$title = 'Import Woman Annual';
include_once('includes/xheader.inc');

$fileName = "ImportWomanAnnualLeave.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/ImportWomanAnnualLeave.js"></script>

<CENTER>
	<div style="margin: 0 auto;width:300px; text-align: left; margin-top: 10px;">
		<div id="main-form"></div>
	</div>
</CENTER>

<?php include_once('includes/xfooter.inc');?>