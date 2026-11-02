<?php

$pageSecurity = 3;
include_once('includes/session.inc');

$translate = translate("'LANGUAGE_TRANSLATE','CODE','ENGLISH','VIETNAMESE','JAPANESE','ERROR','THE_CODE','IS_ALREADY_EXISTING',".
						"'FIND','WARNING','PLEASE_INPUT_CODE','ADD_NEW','YOU_ADDED_NEW_RECORD','REMOVE','CONFIRM_DELETE',".
						"'PLEASE_WAIT_MINUTE','DELETING','DELETE_WAS_COMPLETED_SUCCESSFUL','ARE_YOU_SURE_TO_DELETE_THE',".
						"'DELETE'",$_SESSION['language']);

echo
"<script>

	var LANGUAGE_TRANSLATE = '".$translate['LANGUAGE_TRANSLATE']."';
	var CODE = '".$translate['CODE']."';
	var ENGLISH = '".$translate['ENGLISH']."';
	var VIETNAMESE = '".$translate['VIETNAMESE']."';
	var JAPANESE = '".$translate['JAPANESE']."';
	var ERROR = '".$translate['ERROR']."';
	var THE_CODE = '".$translate['THE_CODE']."';
	var IS_ALREADY_EXISTING = '".$translate['IS_ALREADY_EXISTING']."';
	var FIND = '".$translate['FIND']."';
	var WARNING = '".$translate['WARNING']."';
	var PLEASE_INPUT_CODE = '".$translate['PLEASE_INPUT_CODE']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var YOU_ADDED_NEW_RECORD = '".$translate['YOU_ADDED_NEW_RECORD']."';
	var REMOVE = '".$translate['REMOVE']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var DELETING = '".$translate['DELETING']."';
	var DELETE_WAS_COMPLETED_SUCCESSFUL = '".$translate['DELETE_WAS_COMPLETED_SUCCESSFUL']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var DELETE = '".$translate['DELETE']."';
	
</script>";

$title = $translate['LANGUAGE_TRANSLATE'];
include_once('includes/xheader.inc');

$fileName = "LanguageTranslate.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/LanguageTranslate.js"></script>

<div id="tabs1" style="margin: 0 auto; width:1200px; text-align: left;  margin-top: 10px;">
	<div id="editor-shiftkeys"></div>
	<div id="shiftid"></div>
</div>

<?php include_once('includes/xfooter.inc');?>
