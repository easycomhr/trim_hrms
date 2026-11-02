<?php
include_once('includes/session.inc');

$title = _('Xuất danh sách nhân viên đã nghỉ việc');
include_once('includes/header.inc');

?>
<link href='css/ext-all.css' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/ExportEmployeeTerminated.js"></script>


<div id="tabs1" style="margin: 0 auto; width:250px; margin-top: 10px; text-align: left;">
	<div id="export-terminal"></div>
</div>

<?php

include_once('includes/footer.inc');
?>
