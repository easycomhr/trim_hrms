<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'ORGANIZATION','INFORMATION','DIVISION','SECTION','GROUP','POSITION','DEPARTMENT','NAME','COMPANY_ID',
						'PHONE_NUMBER','FAX_NUMBER','DIVISION_MANAGEMENTS','ERROR','DATA_NOT_EMPTY','CONFIRM_DELETE','ADD_NEW',
						'ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE','REMOVE','SECTION_NAME','SECTION_MANAGEMENTS','GROUP_NO',
						'SECTION_MANAGEMENTS','GROUP_NAME','DESCRIPTION','GROUP_MANAGEMENTS','COMPANY_POSITION','POSITION_CODE',
						'POSITION_MANAGEMENTS','DEPARTMENTS_MANAGEMENT','YOUR_FILE_WAS_NOT_UPLOADED_PLEASE_TRY_AGAIN',
						'CANNOT_DELETE_THIS_SECTION','CANNOT_DELETE_THIS_POSITION','CANNOT_DELETE_THIS_DIVISION',
						'CANNOT_DELETE_THIS_GROUP','CANNOT_DELETE_THIS_DEPARTMENT', 'DEPARTMENT_CODE','OFFICE_NAME',
						'IMAGE_SUCCESFULLY_UPLOADED','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION'",$_SESSION['language']);

echo
"<script>

	var ORGANIZATION = '".$translate['ORGANIZATION']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var DIVISION = '".$translate['DIVISION']."';
	var SECTION = '".$translate['SECTION']."';
	var GROUP = '".$translate['GROUP']."';
	var POSITION = '".$translate['POSITION']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var DEPARTMENT_CODE = '".$translate['DEPARTMENT_CODE']."';
	var OFFICE_NAME = '".$translate['OFFICE_NAME']."';
	var ERROR = '".$translate['ERROR']."';
	var NAME = '".$translate['NAME']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var COMPANY_ID = '".$translate['COMPANY_ID']."';
	var PHONE_NUMBER = '".$translate['PHONE_NUMBER']."';
	var FAX_NUMBER = '".$translate['FAX_NUMBER']."';
	var SECTION_NAME = '".$translate['SECTION_NAME']."';
	var GROUP_NO = '".$translate['GROUP_NO']."';
	var GROUP_NAME = '".$translate['GROUP_NAME']."';
	var DESCRIPTION = '".$translate['DESCRIPTION']."';
	var GROUP_MANAGEMENTS = '".$translate['GROUP_MANAGEMENTS']."';
	var COMPANY_POSITION = '".$translate['COMPANY_POSITION']."';
	var POSITION_CODE = '".$translate['POSITION_CODE']."';
	var POSITION_MANAGEMENTS = '".$translate['POSITION_MANAGEMENTS']."';
	var DEPARTMENTS_MANAGEMENT = '".$translate['DEPARTMENTS_MANAGEMENT']."';
	var DATA_NOT_EMPTY = '".$translate['DATA_NOT_EMPTY']."';
	var DIVISION_MANAGEMENTS = '".$translate['DIVISION_MANAGEMENTS']."';
	var SECTION_MANAGEMENTS = '".$translate['SECTION_MANAGEMENTS']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var CANNOT_DELETE_THIS_SECTION = '".$translate['CANNOT_DELETE_THIS_SECTION']."';
	var CANNOT_DELETE_THIS_POSITION = '".$translate['CANNOT_DELETE_THIS_POSITION']."';
	var CANNOT_DELETE_THIS_DIVISION = '".$translate['CANNOT_DELETE_THIS_DIVISION']."';
	var CANNOT_DELETE_THIS_GROUP = '".$translate['CANNOT_DELETE_THIS_GROUP']."';
	var CANNOT_DELETE_THIS_DEPARTMENT = '".$translate['CANNOT_DELETE_THIS_DEPARTMENT']."';
	var IMAGE_SUCCESFULLY_UPLOADED = '".$translate['IMAGE_SUCCESFULLY_UPLOADED']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOUR_FILE_WAS_NOT_UPLOADED_PLEASE_TRY_AGAIN = '".$translate['YOUR_FILE_WAS_NOT_UPLOADED_PLEASE_TRY_AGAIN']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	
</script>";

$title = $translate['ORGANIZATION'];
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
$fileName = "Organization.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/Organization/CompanyPositions.js"></script>
<script type="text/javascript" src="js/Organization/Departments.js"></script>
<script type="text/javascript" src="js/Organization/Division.js"></script>
<!--<script type="text/javascript" src="js/Organization/Offices.js"></script>-->

    <!-- container for the existing markup tabs -->
<div id="tabs1" style="width: 855px; margin: 0 auto;text-align:left;margin-top: 10px;">
	<div id="companypositions" class="x-hide-display">
		<div id="editor-position"></div>
	</div>
<!--	<div id="offices" class="x-hide-display">
		<div id="editor-offices"></div>
	</div>-->
	<div id="divisions" class="x-hide-display">
		<div id="editor-division"></div>
	</div>
	<div id="departments" class="x-hide-display">
		<div id="editor-department"></div>
	</div>
</div>
<script type="text/javascript">
//    var page_size =100;
    var click_to_edit = <?php echo isset($ClickToEdit) ? $ClickToEdit : '';?>;
	Ext.onReady(function(){
		 var tabs = new Ext.TabPanel({
	        renderTo: 'tabs1',
	        width:802,
	        activeTab: 0,
	        frame:true,
	        enableTabScroll: true,
	        defaults:{autoHeight: true},
	        items:[
				{contentEl:'companypositions', title: 'Chức danh'},
			/*	{contentEl:'offices', title: 'Khu vực',
					listeners: {
						beforeshow : function(){
							Ext.getCmp('gridDivision').getStore().reload();
						}
					}
				},*/
				{contentEl:'divisions', title: 'Bộ phận',
					listeners: {
						beforeshow : function(){
							Ext.getCmp('gridDivision').getStore().reload();
						}
					}
				},
	            {contentEl:'departments', title: 'Phòng ban',
					listeners: { 
	            		beforeshow : function(){
	            			Ext.getCmp('gridDepartment').getStore().reload();
			            }
					}
		        },

	        ]
	    });
    });
</script>
<?php include_once('includes/xfooter.inc');?>