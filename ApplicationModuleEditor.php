<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$title = _('Application Management');
include_once('includes/xheader.inc');
?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/ApplicationEditor.js"></script>
<center>
	<div id="tabs1" style="width: 620px; padding-top: 10px; text-align:left;">
		<div id="application_management"></div>
	</div>
</center>
<?php include_once('includes/xfooter.inc');?>