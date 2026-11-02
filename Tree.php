<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$title = _('Organization');
include_once('includes/xheader.inc');
?>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/Tree.js"></script>

<div id="tabs1" style="width: 740px; margin: 0 auto; height: 400; text-align:left;">
<div id="editor-shiftkeys">
	<div id="tree-div"></div>
</div>
<?php
include_once('includes/xfooter.inc');
?>