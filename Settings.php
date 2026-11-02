<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$translate = translate("'SETTINGS','INFORMATION','DATA_NOT_EMPTY','CONFIRM_DELETE','ERROR','ADD_NEW','REMOVE','CANCEL','OFFICE',
						'COUNTRIES','SKILL','QUALIFICATION','FAMILY_RELATION','EDUCATION','GRADES','EMPLOYEE_STATUS','EMPLOYEE_ID',
						'TRANSPORT','LEAVE_TYPE','OT_TYPE','WORK_SHIFT','SALARY_PERIOD','OFFICE_NAME','ADDRESS_ONE','TIME',
						'ADDRESS_TWO','FAX_NUMBER','NOTES','OFFICE_MANAGEMENTS','ABBREVIATION','AREA_CODE','COMMENT','TAXABLE',
						'ALLOWANCES','COUNTRY_MANAGEMENTS','SKILL_MANAGEMENTS','QUALIFICATION_MANAGEMENTS','EDUCATION_TYPE',
						'EDUCATION_MANAGEMENTS','LEVEL_GRADE','GRADE_MANAGEMENTS','STATUS_NUMBER','EMPLOYEE_STATUS_MANAGEMENTS',
						'APPLY_DATE','DISTANCE','FUEL_PRICE','TRANSPORTATION_MANAGEMENTS','SAVE','FAILURE','SERVER_REPORTED',
						'PLEASE_CHOOSE','PLEASE_ENTER','VALID_APPLIED_DATE','TRANSPORTATION_ADD_NEW','FROM_TIME','TO_TIME','ALLOWANCE',
						'OFF_TIME','OT_VALUE_IN_PERCENT','LEAVE_CATEGORY','CATEGORY','KIND','PAID_RATE','LEAVE_TYPE_MANAGEMENTS',
						'DAY_OFF','ACTIVE','NIGHT_SHIFT','SHIFT_ID','SHIFT_NAME','WORK_START','WORK_END','DEFAULT_OTE','DEFAULT_OTL',
						'COLOR','WORK_SHIFT_MANAGEMENTS','PERIOD','FROM_DATE','TO_DATE','WORKING_DAY','SALARY_PERIOD_MANAGEMENTS',
						'ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE','MONTH','YEAR','SALARY_PERIOD_EDIT','PLEASE_SELECT',
						'SALARY_PERIOD_ADD_NEW','OF_PREVIOUS_MONTH','OT_TYPE_MANAGEMENTS','ALREADY_EXIST','DOES_NOT_EXIST', 'ALLOWANCE_TYPE',
						'CAN_NOT_UPDATE_THE_SHIFT_ID_IS_ALREADY_EXISTS','WORK_SHIFT_IS_BEING_USED_YOU_NOT_DELETE_IT','FAMILY_MANAGEMENTS',
						'THE_SHIFT_KEY_OF_EMPLOYEE_ID','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','DESCRIPTION','COST_CENTER','COST_CENTER_CODE'",$_SESSION['language']);

echo
	"<script>

	var SETTINGS = '".$translate['SETTINGS']."';
	var ALLOWANCE = '".$translate['ALLOWANCE']."';
	var TAXABLE = '".$translate['TAXABLE']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var DATA_NOT_EMPTY = '".$translate['DATA_NOT_EMPTY']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var ERROR = '".$translate['ERROR']."';
	var REMOVE = '".$translate['REMOVE']."';
	var CANCEL = '".$translate['CANCEL']."';
	var OFFICE = '".$translate['OFFICE']."';
	var COUNTRIES = '".$translate['COUNTRIES']."';
	var SKILL = '".$translate['SKILL']."';
	var TIME = '".$translate['TIME']."';
	var QUALIFICATION = '".$translate['QUALIFICATION']."';
	var FAMILY_RELATION = '".$translate['FAMILY_RELATION']."';
	var EDUCATION = '".$translate['EDUCATION']."';
	var GRADES = '".$translate['GRADES']."';
	var EMPLOYEE_STATUS = '".$translate['EMPLOYEE_STATUS']."';
	var TRANSPORT = '".$translate['TRANSPORT']."';
	var LEAVE_TYPE = '".$translate['LEAVE_TYPE']."';
	var OT_TYPE = '".$translate['OT_TYPE']."';
	var WORK_SHIFT = '".$translate['WORK_SHIFT']."';
	var SALARY_PERIOD = '".$translate['SALARY_PERIOD']."';
	var OFFICE_NAME = '".$translate['OFFICE_NAME']."';
	var ADDRESS_ONE = '".$translate['ADDRESS_ONE']."';
	var ADDRESS_TWO = '".$translate['ADDRESS_TWO']."';
	var FAX_NUMBER = '".$translate['FAX_NUMBER']."';
	var NOTES = '".$translate['NOTES']."';
	var OFFICE_MANAGEMENTS = '".$translate['OFFICE_MANAGEMENTS']."';
	var ABBREVIATION = '".$translate['ABBREVIATION']."';
	var AREA_CODE = '".$translate['AREA_CODE']."';
	var COMMENT = '".$translate['COMMENT']."';
	var ALLOWANCES = '".$translate['ALLOWANCES']."';
	var COUNTRY_MANAGEMENTS = '".$translate['COUNTRY_MANAGEMENTS']."';
	var SKILL_MANAGEMENTS = '".$translate['SKILL_MANAGEMENTS']."';
	var QUALIFICATION_MANAGEMENTS = '".$translate['QUALIFICATION_MANAGEMENTS']."';
	var EDUCATION_TYPE = '".$translate['EDUCATION_TYPE']."';
	var EDUCATION_MANAGEMENTS = '".$translate['EDUCATION_MANAGEMENTS']."';
	var LEVEL_GRADE = '".$translate['LEVEL_GRADE']."';
	var GRADE_MANAGEMENTS = '".$translate['GRADE_MANAGEMENTS']."';
	var STATUS_NUMBER = '".$translate['STATUS_NUMBER']."';
	var EMPLOYEE_STATUS_MANAGEMENTS = '".$translate['EMPLOYEE_STATUS_MANAGEMENTS']."';
	var APPLY_DATE = '".$translate['APPLY_DATE']."';
	var DISTANCE = '".$translate['DISTANCE']."';
	var FUEL_PRICE = '".$translate['FUEL_PRICE']."';
	var TRANSPORTATION_MANAGEMENTS = '".$translate['TRANSPORTATION_MANAGEMENTS']."';
	var SAVE = '".$translate['SAVE']."';
	var FAILURE = '".$translate['FAILURE']."';
	var SERVER_REPORTED = '".$translate['SERVER_REPORTED']."';
	var PLEASE_CHOOSE = '".$translate['PLEASE_CHOOSE']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var VALID_APPLIED_DATE = '".$translate['VALID_APPLIED_DATE']."';
	var TRANSPORTATION_ADD_NEW = '".$translate['TRANSPORTATION_ADD_NEW']."';
	var FROM_TIME = '".$translate['FROM_TIME']."';
	var TO_TIME = '".$translate['TO_TIME']."';
	var OFF_TIME = '".$translate['OFF_TIME']."';
	var OT_VALUE_IN_PERCENT = '".$translate['OT_VALUE_IN_PERCENT']."';
	var LEAVE_CATEGORY = '".$translate['LEAVE_CATEGORY']."';
	var CATEGORY = '".$translate['CATEGORY']."';
	var KIND = '".$translate['KIND']."';
	var PAID_RATE = '".$translate['PAID_RATE']."';
	var LEAVE_TYPE_MANAGEMENTS = '".$translate['LEAVE_TYPE_MANAGEMENTS']."';
	var DAY_OFF = '".$translate['DAY_OFF']."';
	var ACTIVE = '".$translate['ACTIVE']."';
	var NIGHT_SHIFT = '".$translate['NIGHT_SHIFT']."';
	var SHIFT_ID = '".$translate['SHIFT_ID']."';
	var SHIFT_NAME = '".$translate['SHIFT_NAME']."';
	var WORK_START = '".$translate['WORK_START']."';
	var WORK_END = '".$translate['WORK_END']."';
	var DEFAULT_OTE = '".$translate['DEFAULT_OTE']."';
	var DEFAULT_OTL = '".$translate['DEFAULT_OTL']."';
	var COLOR = '".$translate['COLOR']."';
	var WORK_SHIFT_MANAGEMENTS = '".$translate['WORK_SHIFT_MANAGEMENTS']."';
	var PERIOD = '".$translate['PERIOD']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var WORKING_DAY = '".$translate['WORKING_DAY']."';
	var MONTH = '".$translate['MONTH']."';
	var YEAR = '".$translate['YEAR']."';
	var FAMILY_MANAGEMENTS = '".$translate['FAMILY_MANAGEMENTS']."';
	var ALREADY_EXIST = '".$translate['ALREADY_EXIST']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var THE_SHIFT_KEY_OF_EMPLOYEE_ID = '".$translate['THE_SHIFT_KEY_OF_EMPLOYEE_ID']."';
	var SALARY_PERIOD_MANAGEMENTS = '".$translate['SALARY_PERIOD_MANAGEMENTS']."';
	var OF_PREVIOUS_MONTH = '".$translate['OF_PREVIOUS_MONTH']."';
	var SALARY_PERIOD_EDIT = '".$translate['SALARY_PERIOD_EDIT']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var SALARY_PERIOD_ADD_NEW = '".$translate['SALARY_PERIOD_ADD_NEW']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var OT_TYPE_MANAGEMENTS = '".$translate['OT_TYPE_MANAGEMENTS']."';
	var WORK_SHIFT_IS_BEING_USED_YOU_NOT_DELETE_IT = '".$translate['WORK_SHIFT_IS_BEING_USED_YOU_NOT_DELETE_IT']."';
	var CAN_NOT_UPDATE_THE_SHIFT_ID_IS_ALREADY_EXISTS = '".$translate['CAN_NOT_UPDATE_THE_SHIFT_ID_IS_ALREADY_EXISTS']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var DESCRIPTION = '".$translate['DESCRIPTION']."';
	var ALLOWANCE_TYPE = '".$translate['ALLOWANCE_TYPE']."';
	var COST_CENTER = '".$translate['COST_CENTER']."';
	var COST_CENTER_CODE = '".$translate['COST_CENTER_CODE']."';
</script>";


$title = $translate['SETTINGS'];
include_once('includes/xheader.inc');
$user_id = $_SESSION['UserID'];

$fileName = "Settings.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
	<script type="text/javascript" src="js/ext-base.js"></script>
	<script type="text/javascript" src="js/ext-all.js"></script>
	<script type="text/javascript" src="js/colorpicker/colorpicker.js"></script>
	<script type="text/javascript" src="js/colorpicker/colorpickerfield.js"></script>

	<link href='css/colorpicker.css' rel='stylesheet' type='text/css'/>

	<script type="text/javascript" src="js/settings/grid_filter/Filter.js"></script>
	<script type="text/javascript" src="js/settings/grid_filter/NumericFilter.js"></script>
	<script type="text/javascript" src="js/settings/grid_filter/StringFilter.js"></script>
	<script type="text/javascript" src="js/settings/grid_filter/GridFilters.js"></script>
	<script type="text/javascript" src="js/settings/grid_filter/menu/EditableItem.js"></script>
	<script type="text/javascript" src="js/settings/grid_filter/menu/RangeMenu.js"></script>

	<script type="text/javascript" src="js/settings/Countries.js"></script>
	<script type="text/javascript" src="js/settings/FamilyRelation.js"></script>
	<script type="text/javascript" src="js/settings/EducationTypes.js"></script>
	<script type="text/javascript" src="js/settings/UserStatus.js"></script>
	<script type="text/javascript" src="js/settings/LeaveTypes.js"></script>
	<script type="text/javascript" src="js/settings/OTTypes.js"></script>
	<script type="text/javascript" src="js/settings/WorkShifts.js"></script>
	<script type="text/javascript" src="js/settings/AllowanceTypes.js"></script>
	<script type="text/javascript" src="js/settings/Skills.js"></script>
	<script type="text/javascript" src="js/settings/Qualification.js"></script>
	<script type="text/javascript" src="js/settings/ContractType.js"></script>
	<script type="text/javascript" src="js/settings/LevelGrades.js"></script>
	<script type="text/javascript" src="js/settings/SalaryPeriods.js"></script>

	<!-- container for the existing markup tabs -->
	<div id="tabs1" style="width: 800px; margin: 0 auto;text-align:left;margin-top: 10px;">
		<div id="allowancetypes" class="x-hide-display">
			<div id="editor-allowanceTypes"></div>
		</div>
		<div id="countries" class="x-hide-display">
			<div id="editor-countries"></div>
		</div>
		<div id="skills" class="x-hide-display">
			<div id="editor-skills"></div>
		</div>
		<div id="qualification" class="x-hide-display">
			<div id="editor-qualification"></div>
		</div>
		<div id="contracttype" class="x-hide-display">
			<div id="editor-contracttype"></div>
		</div>
		<div id="familyrelation" class="x-hide-display">
			<div id="editor-familyrelation"></div>
		</div>
		<div id="educationtypes" class="x-hide-display">
			<div id="editor-educationtypes"></div>
		</div>
		<div id="levelgrades" class="x-hide-display">
			<div id="editor-levelgrades"></div>
		</div>
		<div id="userstatus" class="x-hide-display">
			<div id="editor-userstatus"></div>
		</div>
		<div id="salaryperiods" class="x-hide-display">
			<div id="editor-salaryperiods"></div>
		</div>
		<div id="leavetypes" class="x-hide-display">
			<div id="editor-leavetypes"></div>
		</div>
		<div id="ottypes" class="x-hide-display">
			<div id="editor-ottypes"></div>
		</div>
		<div id="workshifts" class="x-hide-display">
			<div id="editor-workshifts"></div>
		</div>
	</div>
	<script type="text/javascript">
		var click_to_edit = <?php echo $ClickToEdit?>;
		var date_format_string = '<?php echo isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';?>';
		Ext.onReady(function(){
			Ext.QuickTips.init();
			var tabs = new Ext.TabPanel({
				renderTo: 'tabs1',
				width:855,
				activeTab: 0,
				frame:true,
				enableTabScroll:true,
				defaults:{autoHeight: true},
				items:[
					{contentEl:'allowancetypes', title: ALLOWANCE_TYPE},
					{contentEl:'countries', title: COUNTRIES},
					{contentEl:'skills', title: SKILL},
					{contentEl:'qualification', title: QUALIFICATION},
					{contentEl:'contracttype', title: 'Loại hợp đồng'},
					{contentEl:'familyrelation', title: FAMILY_RELATION},
					{contentEl:'educationtypes', title: EDUCATION},
					{contentEl:'levelgrades', title: GRADES},
					{contentEl:'userstatus', title: EMPLOYEE_STATUS},
					{contentEl:'leavetypes', title: LEAVE_TYPE,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridLeaveType').getStore().reload();
							}
						}
					},
					{contentEl:'ottypes', title: OT_TYPE,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridOTType').getStore().reload();
							}
						}
					},
					{contentEl:'workshifts', title: WORK_SHIFT},
					{contentEl:'salaryperiods', title: SALARY_PERIOD,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridSalary').getStore().reload();
							}
						}
					}
				]
			});
		});
	</script>
<?php include_once('includes/xfooter.inc');?>