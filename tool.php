<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$title = _('Import Employee');
include_once('includes/xheader.inc');
?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/tool.js"></script>

<div style="margin: 0 auto;width:300px; text-align: left; margin-top: 10px;">
	<div id="importuser"></div>	
</div>

<?php include_once('includes/xfooter.inc');?>