<?php
include_once('includes/session.inc');

$title = _('Xuất hợp đồng lao động');
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$fileName = "LaborContractManagement.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportContracts.js"></script>
<div style="margin: 0 auto; width: 290px; text-align: left; margin-top: 10px;">
	<div id="export-contract"></div>	
</div>
<script type="text/javascript">
	var date_format_string = '<?php echo $date_format_string;?>';
</script>
<?php include_once('includes/xfooter.inc');?>
