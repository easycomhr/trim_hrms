<?php
include_once('includes/session.inc');

$title = _('Xuất bảng công');
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';
?>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportTableTimekeeper.js"></script>
<div style="margin: 0 auto; width: 265px; text-align: left; margin-top: 10px;">
	<div id="exportreport"></div>	
</div>
<script type="text/javascript">
	var date_format_string = '<?php echo $date_format_string;?>';
</script>
<?php include_once('includes/xfooter.inc');?>
