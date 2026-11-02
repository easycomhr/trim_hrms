<?php
include_once('includes/session.inc');
$title = _('Quản lý phép năm ph nữ');
include_once('includes/xheader.inc');
$user_id = $_SESSION['UserID'];

$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
$fileName = 'WomanAnnualLeaveByMonth.php';
$authorization = getAuthorizationGroup($fileName);

$readOnly = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript">
	var readOnly = <?php echo $readOnly ? 'true' : 'false';?>;
	var approved = <?php echo $approve ? 'true' : 'false';?>;
	var user_id = '<?php echo $user_id; ?>';
	var date_format_string = '<?php echo $date_format_string;?>';
    var currentMonth = "<?php echo date('m');?>";
</script>
<script type="text/javascript" src="js/WomanAnnualLeaveByMonth.js"></script>
	<center>
		<div id="tabs1" style="width: 1024px; padding-top: 10px; text-align:left;">
			<div id="main-grid"></div>
		</div>
	</center>
<?php include_once('includes/xfooter.inc');?>