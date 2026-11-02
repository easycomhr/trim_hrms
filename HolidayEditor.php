<?php
include_once('includes/session.inc');

$title = _('Danh sách các ngày lễ');
include_once('includes/xheader.inc');
$fileName = 'HolidayEditor.php';
$authorization = getAuthorizationGroup($fileName);

$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script type="text/javascript">
		var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
		var approved = <?php echo $approve ? 'true' : 'false';?>;
</script>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/HolidayEditor.js"></script>
<center>
	<div id="tabs1" style="width: 400px; padding-top: 10px; text-align:left;">
		<div id="holiday_management"></div>
	</div>
</center>
<?php include_once('includes/xfooter.inc');?>