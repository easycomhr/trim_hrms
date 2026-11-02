<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'IMPORT_EMPLOYEE_INFORMATION','PLEASE_SELECT_FILE_EXCEL','SELECT_A_FILE','ERROR',
						'IMPORT','WARNING','CANCEL','UPDATE','UPDATING_DATA','CHOOSE_FILE','DEPARTMENT',
						'SECTION','TITLE','DIVISION','OFFICE','EDUCATION','THE_LEVEL_GRADE_EDUCATION',
						'LANGUAGE','THE_LEVEL_GRADE_LANGUAGE','COMPANY_POSITION','EMPLOYEE','RECORD',
						'DOES_NOT_EXIST_AT_USER','UPDATE_WAS_COMPLETED_SUCCESSFUL'",$_SESSION['language']);

echo 
"<script>

	var IMPORT_EMPLOYEE_INFORMATION = '".$translate['IMPORT_EMPLOYEE_INFORMATION']."';
	var SELECT_A_FILE = '".$translate['SELECT_A_FILE']."';
	var PLEASE_SELECT_FILE_EXCEL = '".$translate['PLEASE_SELECT_FILE_EXCEL']."';
	var IMPORT = '".$translate['IMPORT']."';
	var CANCEL = '".$translate['CANCEL']."';
	var UPDATE = '".$translate['UPDATE']."';
	var ERROR = '".$translate['ERROR']."';
	var UPDATING_DATA = '".$translate['UPDATING_DATA']."';
	var WARNING = '".$translate['WARNING']."';
	var CHOOSE_FILE = '".$translate['CHOOSE_FILE']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var SECTION = '".$translate['SECTION']."';
	var TITLE = '".$translate['TITLE']."';
	var DIVISION = '".$translate['DIVISION']."';
	var OFFICE = '".$translate['OFFICE']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var EDUCATION = '".$translate['EDUCATION']."';
	var RECORD = '".$translate['RECORD']."';
	var THE_LEVEL_GRADE_EDUCATION = '".$translate['THE_LEVEL_GRADE_EDUCATION']."';
	var LANGUAGE = '".$translate['LANGUAGE']."';
	var THE_LEVEL_GRADE_LANGUAGE = '".$translate['THE_LEVEL_GRADE_LANGUAGE']."';
	var COMPANY_POSITION = '".$translate['COMPANY_POSITION']."';
	var UPDATE_WAS_COMPLETED_SUCCESSFUL = '".$translate['UPDATE_WAS_COMPLETED_SUCCESSFUL']."';
	var DOES_NOT_EXIST_AT_USER = '".$translate['DOES_NOT_EXIST_AT_USER']."';
	
</script>";

$title = $translate['IMPORT_EMPLOYEE_INFORMATION'];
include_once('includes/xheader.inc');

$fileName = "ImportEmployeeInformation.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>

<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/FileUploadField.js"></script>
<script type="text/javascript" src="js/ImportEmployeeInformation.js"></script>

<CENTER>
	<div style="margin: 0 auto;width:300px; text-align: left; margin-top: 10px;">
		<div id="importuser"></div>	
	</div>
</CENTER>

<?php include_once('includes/xfooter.inc');?>