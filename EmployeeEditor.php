<?php
include_once('includes/session.inc');

$translate = translate("'GENERAL','PERSONAL','WORK_INFO','WORK_HISTORY','LEAVE','SKILL','QUALIFICATION','EDUCATION','FAMILY','AND',
						'LABOUR','DEPENDANT','SECURITY','NUMBER_OF_DEPENDENT','NUMBER_OF_DOCUMENT','FROM_DATE','FULL_NAME',
						'BASIC_INFORMATION','NICK_NAME','EMPLOYEE_ID','CHOOSE_SEXY','FEMALE','MALE','TO_DATE','DEPARTMENT',
						'POSITION','OFFICE','LOCATION','DIVISION','SECTION','TITLE','REG_DATE','IMAGE','OFFICE_PHONE_EXTENSION',
						'STOP_DATE','CONTACT','MOBILE_PHONE','OFFICE_EMAIL','FAX_NUMBER','THE_DATE','NOTES','CLOSE','CANCEL',
						'SAVE','RESET','UNABLE_TO_DELETE','SUCCESSFUL','DELETE','DATA','SUBMIT','DELETING_DATA','PLEASE_ENTER',
						'PLEASE_WAIT_MINUTE','CONFIRM_DELETE','WARNING','OR','ERROR','APPROVED','PHOTO','PLEASE_WAIT_MINUTE',
						'OFFICE_CONTACT','FAILURE','UPLOAD','UPLOADING','SERVER_REPORTED','CONNECTING','SENDING_DATA','INFO',
						'FOR','EMPLOYEE','EMPLOYEE_EDITOR','OFFICE_LOCATION','NOT_EMPTY','OLD_EMPLOYEE_CODE','ACCESS_LEVEL','CHOOSE_GROUP',
						'ARE_YOU_SURE_TO_DELETE_THE','OLD_EMPLOYEECODE_IS_NOT_EXIST','ARE_YOU_SURE_TO_DELETE_THIS_DAY','UPDATE',
						'UNABLE_TO_DELETE_DAY','DATA_NOT_EMPTY','PASSWORD','COULD_NOT_CHANGE_PASSWORD','PASSWORD_DO_NOT_MATCH',
						'CONFIRM_PASSWORD','CHANGE','STATUS','GROUP_NAME','IS_INVALID','COMPANY_NAME','WORK_FROM','WORK_TO','GROUP',
						'COMPANY_ADDRESS','LAST_SALARY','REASON_TO_RESIGN','LEAVE_DATE','LEAVE_HOUR','LEAVE_KIND','LEAVE_FROM',
						'LEAVE_TO','FILTER','LEAVE_MONTH','LEAVE_YEAR','FILTER_SHIFT_KEY','ARE_EXISTED','IS_EXISTED','MONTH','YEAR','ISSUED',
						'SELECT_A_STATE','LEVEL_GRADE','OBTAINED_DATE','SCHOOL_TYPE','PLACE','EFFECTIVE_DATE','TAX_DEDUCT',
						'BIRTH_DAY','NAME','RELATION','SOCIAL_NO','HEALTH_NO','PROB_START','PROB_END','CONTRACT_NO','EXPORT',
						'LABOUR_NAME','START_FROM','END_AT','FILTER_EMPLOYEE','EMPLOYEE_CARD_ID','MOVE','ARE_YOU_SURE_TO_MOVE',
						'UNABLE_TO_MOVE','PERSONAL_INFORMATION','RELIGION','BIRTH_PLACE','NATIVE_COUNTRY','MARRIED','ACTION','LEAVE_INFO',
						'HOME_ADDRESS_TRANSPORTATION','HOME_PHONE','HOME_EMAIL','PERMANENT_ADDRESS','TEMP_ADDRESS','TRANSPORT',
						'SELECT_A_TRANSPORT','ACCOUNT_NO','TAX_CODE','CURRENT_STATUS','ID_CARD_PASSPORT','ID_CARD_NO','ISSUE_DATE',
						'ISSUE_PLACE','PASSPORT_NO','EXPRIED_DATE','CURRENT_EMPLOYEE_CARD_ID','SELECT_A_COUNTRY','ACCOUNT','UPLOAD_PHOTO',
						'EMPLOYEE_STATUS','SAVING_DATA_SUCCESS','LENGTH_OF_THE_EMPLOYEE_CARD_ID_MUST_BE','ERROR_DATA_INPUT','DUPLICATE',
						'PLEASE_INPUT_FROM_DATE_FOR_EMPLOYEE_STATUS','PLEASE_SELECT_EMPLOYEE_STATUS','EXISTED_USED_BY_EMPLOYEE_ID',
						'MOVE_CURRENT_EMPLOYEE_CARD_ID_TO_EMPLOYEE_CARD_HISTORY','ARE_YOU_SURE_UPDATE_THIS_CARD_FOR','SELECT_A_IMAGE',					
						'OLD_EMPLOYEECODE_IS_BELONG_TO_STILL_WORKING','ADD_NEW','REMOVE','INSERT_IMAGE','SALARY_HISTORIES','INFORMATION','RANK','INDEX','SALARY',
						'FIND','APPLY_DATE','UNION','H_INS','S_INS','YEAR','APPLIED_DATE_MUST_BE_DEFFERENT','ERROR_SELECT_DATE','IS_ALREADY_EXISTING',
						'EXPORT_TO_EXCEL','PLEASE_INPUT_EMPLOYEE_ID','YOU_ADDED_NEW_RECORD','INPUT_EMPLOYEE_ID','PLEASE_SELECT','YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','LABEL_HAVE_BABY'",$_SESSION['language']);

echo
	"<script>
	
	var GENERAL = '".$translate['GENERAL']."';
	var CHOOSE_GROUP = '".$translate['CHOOSE_GROUP']."';
	var GROUP = '".$translate['GROUP']."';
	var AND = '".$translate['AND']."';
	var PERSONAL = '".$translate['PERSONAL']."';
	var WORK_INFO = '".$translate['WORK_INFO']."';
	var WORK_HISTORY = '".$translate['WORK_HISTORY']."';
	var LEAVE = '".$translate['LEAVE']."';
	var SKILL = '".$translate['SKILL']."';
	var QUALIFICATION = '".$translate['QUALIFICATION']."';
	var EDUCATION = '".$translate['EDUCATION']."';
	var FAMILY = '".$translate['FAMILY']."';
	var LABOUR = '".$translate['LABOUR']."';
	var DEPENDANT = '".$translate['DEPENDANT']."';
	var SECURITY = '".$translate['SECURITY']."';
	var BASIC_INFORMATION = '".$translate['BASIC_INFORMATION']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var NICK_NAME = '".$translate['NICK_NAME']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var CHOOSE_SEXY = '".$translate['CHOOSE_SEXY']."';
	var FEMALE = '".$translate['FEMALE']."';
	var MALE = '".$translate['MALE']."';
	var MARRIED = '".$translate['MARRIED']."';
	var POSITION = '".$translate['POSITION']."';
	var OFFICE = '".$translate['OFFICE']."';
	var LOCATION = '".$translate['LOCATION']."';
	var DIVISION = '".$translate['DIVISION']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var SECTION = '".$translate['SECTION']."';
	var TITLE = '".$translate['TITLE']."';
	var REG_DATE = '".$translate['REG_DATE']."';
	var STOP_DATE = '".$translate['STOP_DATE']."';
	var IMAGE = '".$translate['IMAGE']."';
	var CONTACT = '".$translate['CONTACT']."';
	var OFFICE_PHONE_EXTENSION = '".$translate['OFFICE_PHONE_EXTENSION']."';
	var MOBILE_PHONE = '".$translate['MOBILE_PHONE']."';
	var OFFICE_EMAIL = '".$translate['OFFICE_EMAIL']."';
	var FAX_NUMBER = '".$translate['FAX_NUMBER']."';
	var NOTES = '".$translate['NOTES']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var GROUP_NAME = '".$translate['GROUP_NAME']."';
	var CANCEL = '".$translate['CANCEL']."';
	var SAVE = '".$translate['SAVE']."';
	var RESET = '".$translate['RESET']."';
	var CLOSE = '".$translate['CLOSE']."';
	var MOVE = '".$translate['MOVE']."';
	var ADD_NEW = '".$translate['ADD_NEW']."';
	var REMOVE = '".$translate['REMOVE']."';
	var DATA = '".$translate['DATA']."';
	var UPDATE = '".$translate['UPDATE']."';
	var SUBMIT = '".$translate['SUBMIT']."';
	var FAILURE = '".$translate['FAILURE']."';
	var INSERT_IMAGE = '".$translate['INSERT_IMAGE']."';
	var ACCESS_LEVEL = '".$translate['ACCESS_LEVEL']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var SUCCESSFUL = '".$translate['SUCCESSFUL']."';
	var DELETE = '".$translate['DELETE']."';
	var PLEASE_WAIT_MINUTE = '".$translate['PLEASE_WAIT_MINUTE']."';
	var CONFIRM_DELETE = '".$translate['CONFIRM_DELETE']."';
	var DELETING_DATA = '".$translate['DELETING_DATA']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var MONTH = '".$translate['MONTH']."';
	var YEAR = '".$translate['YEAR']."';
	var OR = '".$translate['OR']."';
	var FOR = '".$translate['FOR']."';
	var NOT_EMPTY = '".$translate['NOT_EMPTY']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var ERROR = '".$translate['ERROR']."';
	var CONNECTING = '".$translate['CONNECTING']."';
	var INFO = '".$translate['INFO']."';
	var PHOTO = '".$translate['PHOTO']."';
	var UPLOAD = '".$translate['UPLOAD']."';
	var UPLOADING = '".$translate['UPLOADING']."';
	var PASSWORD = '".$translate['PASSWORD']."';
	var CONFIRM_PASSWORD = '".$translate['CONFIRM_PASSWORD']."';
	var CHANGE = '".$translate['CHANGE']."';
	var STATUS = '".$translate['STATUS']."';
	var THE_DATE = '".$translate['THE_DATE']."';
	var IS_INVALID = '".$translate['IS_INVALID']."';
	var COMPANY_NAME = '".$translate['COMPANY_NAME']."';
	var COMPANY_ADDRESS = '".$translate['COMPANY_ADDRESS']."';
	var LAST_SALARY = '".$translate['LAST_SALARY']."';
	var WORK_FROM = '".$translate['WORK_FROM']."';
	var WORK_TO = '".$translate['WORK_TO']."';
	var REASON_TO_RESIGN = '".$translate['REASON_TO_RESIGN']."';
	var LEAVE_DATE = '".$translate['LEAVE_DATE']."';
	var LEAVE_HOUR = '".$translate['LEAVE_HOUR']."';
	var LEAVE_KIND = '".$translate['LEAVE_KIND']."';
	var LEAVE_FROM = '".$translate['LEAVE_FROM']."';
	var LEAVE_TO = '".$translate['LEAVE_TO']."';
	var FILTER = '".$translate['FILTER']."';
	var LEAVE_MONTH = '".$translate['LEAVE_MONTH']."';
	var LEAVE_YEAR = '".$translate['LEAVE_YEAR']."';
	var APPROVED = '".$translate['APPROVED']."';
	var SELECT_A_STATE = '".$translate['SELECT_A_STATE']."';
	var LEVEL_GRADE = '".$translate['LEVEL_GRADE']."';
	var OBTAINED_DATE = '".$translate['OBTAINED_DATE']."';
	var ISSUED = '".$translate['ISSUED']."';
	var SCHOOL_TYPE = '".$translate['SCHOOL_TYPE']."';
	var PLACE = '".$translate['PLACE']."';
	var EFFECTIVE_DATE = '".$translate['EFFECTIVE_DATE']."';
	var TAX_DEDUCT = '".$translate['TAX_DEDUCT']."';
	var BIRTH_DAY = '".$translate['BIRTH_DAY']."';
	var NAME = '".$translate['NAME']."';
	var RELATION = '".$translate['RELATION']."';
	var EXPORT = '".$translate['EXPORT']."';
	var SOCIAL_NO = '".$translate['SOCIAL_NO']."';
	var HEALTH_NO = '".$translate['HEALTH_NO']."';
	var PROB_START = '".$translate['PROB_START']."';
	var PROB_END = '".$translate['PROB_END']."';
	var CONTRACT_NO = '".$translate['CONTRACT_NO']."';
	var LABOUR_NAME = '".$translate['LABOUR_NAME']."';
	var START_FROM = '".$translate['START_FROM']."';
	var END_AT = '".$translate['END_AT']."';
	var FILTER_EMPLOYEE = '".$translate['FILTER_EMPLOYEE']."';
	var ARE_EXISTED = '".$translate['ARE_EXISTED']."';
	var IS_EXISTED = '".$translate['IS_EXISTED']."';
	var FILTER_SHIFT_KEY = '".$translate['FILTER_SHIFT_KEY']."';
	var COULD_NOT_CHANGE_PASSWORD = '".$translate['COULD_NOT_CHANGE_PASSWORD']."';
	var PASSWORD_DO_NOT_MATCH = '".$translate['PASSWORD_DO_NOT_MATCH']."';
	var DATA_NOT_EMPTY = '".$translate['DATA_NOT_EMPTY']."';
	var SENDING_DATA = '".$translate['SENDING_DATA']."';
	var SERVER_REPORTED = '".$translate['SERVER_REPORTED']."';
	var EMPLOYEE_EDITOR = '".$translate['EMPLOYEE_EDITOR']."';
	var OFFICE_LOCATION = '".$translate['OFFICE_LOCATION']."';
	var OFFICE_CONTACT = '".$translate['OFFICE_CONTACT']."';
	var OLD_EMPLOYEE_CODE = '".$translate['OLD_EMPLOYEE_CODE']."';
	var NUMBER_OF_DEPENDENT = '".$translate['NUMBER_OF_DEPENDENT']."';
	var NUMBER_OF_DOCUMENT = '".$translate['NUMBER_OF_DOCUMENT']."';
	var ARE_YOU_SURE_TO_MOVE = '".$translate['ARE_YOU_SURE_TO_MOVE']."';
	var UNABLE_TO_MOVE = '".$translate['UNABLE_TO_MOVE']."';
	var PERSONAL_INFORMATION = '".$translate['PERSONAL_INFORMATION']."';
	var RELIGION = '".$translate['RELIGION']."';
	var BIRTH_PLACE = '".$translate['BIRTH_PLACE']."';
	var NATIVE_COUNTRY = '".$translate['NATIVE_COUNTRY']."';
	var ACTION = '".$translate['ACTION']."';
	var DUPLICATE = '".$translate['DUPLICATE']."';
	var HOME_PHONE = '".$translate['HOME_PHONE']."';
	var HOME_EMAIL = '".$translate['HOME_EMAIL']."';
	var PERMANENT_ADDRESS = '".$translate['PERMANENT_ADDRESS']."';
	var TEMP_ADDRESS = '".$translate['TEMP_ADDRESS']."';
	var TRANSPORT = '".$translate['TRANSPORT']."';
	var SELECT_A_TRANSPORT = '".$translate['SELECT_A_TRANSPORT']."';
	var ACCOUNT_NO = '".$translate['ACCOUNT_NO']."';
	var ACCOUNT = '".$translate['ACCOUNT']."';
	var TAX_CODE = '".$translate['TAX_CODE']."';
	var CURRENT_STATUS = '".$translate['CURRENT_STATUS']."';
	var ID_CARD_PASSPORT = '".$translate['ID_CARD_PASSPORT']."';
	var ID_CARD_NO = '".$translate['ID_CARD_NO']."';
	var ISSUE_DATE = '".$translate['ISSUE_DATE']."';
	var ISSUE_PLACE = '".$translate['ISSUE_PLACE']."';
	var PASSPORT_NO = '".$translate['PASSPORT_NO']."';
	var EXPRIED_DATE = '".$translate['EXPRIED_DATE']."';
	var SELECT_A_IMAGE = '".$translate['SELECT_A_IMAGE']."';
	var EMPLOYEE_STATUS = '".$translate['EMPLOYEE_STATUS']."';
	var SELECT_A_COUNTRY = '".$translate['SELECT_A_COUNTRY']."';
	var SAVING_DATA_SUCCESS = '".$translate['SAVING_DATA_SUCCESS']."';
	var CURRENT_EMPLOYEE_CARD_ID = '".$translate['CURRENT_EMPLOYEE_CARD_ID']."';
	var HOME_ADDRESS_TRANSPORTATION = '".$translate['HOME_ADDRESS_TRANSPORTATION']."';
	var EMPLOYEE_CARD_ID = '".$translate['EMPLOYEE_CARD_ID']."';
	var ERROR_DATA_INPUT = '".$translate['ERROR_DATA_INPUT']."';
	var UPLOAD_PHOTO = '".$translate['UPLOAD_PHOTO']."';
	var LEAVE_INFO = '".$translate['LEAVE_INFO']."';
	var PLEASE_SELECT_EMPLOYEE_STATUS = '".$translate['PLEASE_SELECT_EMPLOYEE_STATUS']."';
	var UNABLE_TO_DELETE_DAY = '".$translate['UNABLE_TO_DELETE_DAY']."';
	var EXISTED_USED_BY_EMPLOYEE_ID = '".$translate['EXISTED_USED_BY_EMPLOYEE_ID']."';
	var ARE_YOU_SURE_UPDATE_THIS_CARD_FOR = '".$translate['ARE_YOU_SURE_UPDATE_THIS_CARD_FOR']."';
	var MOVE_CURRENT_EMPLOYEE_CARD_ID_TO_EMPLOYEE_CARD_HISTORY = '".$translate['MOVE_CURRENT_EMPLOYEE_CARD_ID_TO_EMPLOYEE_CARD_HISTORY']."';
	var PLEASE_INPUT_FROM_DATE_FOR_EMPLOYEE_STATUS = '".$translate['PLEASE_INPUT_FROM_DATE_FOR_EMPLOYEE_STATUS']."';
	var LENGTH_OF_THE_EMPLOYEE_CARD_ID_MUST_BE = '".$translate['LENGTH_OF_THE_EMPLOYEE_CARD_ID_MUST_BE']."';
	var ARE_YOU_SURE_TO_DELETE_THIS_DAY = '".$translate['ARE_YOU_SURE_TO_DELETE_THIS_DAY']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var OLD_EMPLOYEECODE_IS_NOT_EXIST = '".$translate['OLD_EMPLOYEECODE_IS_NOT_EXIST']."';
	var OLD_EMPLOYEECODE_IS_BELONG_TO_STILL_WORKING = '".$translate['OLD_EMPLOYEECODE_IS_BELONG_TO_STILL_WORKING']."';
	var SALARY_HISTORIES = '".$translate['SALARY_HISTORIES']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var RANK = '".$translate['RANK']."';
	var INDEX = '".$translate['INDEX']."';
	var SALARY = '".$translate['SALARY']."';
	var FIND = '".$translate['FIND']."';
	var APPLY_DATE = '".$translate['APPLY_DATE']."';
	var UNION = '".$translate['UNION']."';
	var H_INS = '".$translate['H_INS']."';
	var S_INS = '".$translate['S_INS']."';
	var YEAR = '".$translate['YEAR']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var INPUT_EMPLOYEE_ID = '".$translate['INPUT_EMPLOYEE_ID']."';
	var ERROR_SELECT_DATE = '".$translate['ERROR_SELECT_DATE']."';
	var SELECT_A_STATE = '".$translate['SELECT_A_STATE']."';
	var EXPORT_TO_EXCEL = '".$translate['EXPORT_TO_EXCEL']."';
	var YOU_ADDED_NEW_RECORD = '".$translate['YOU_ADDED_NEW_RECORD']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	var IS_ALREADY_EXISTING = '".$translate['IS_ALREADY_EXISTING']."';
	var APPLIED_DATE_MUST_BE_DEFFERENT = '".$translate['APPLIED_DATE_MUST_BE_DEFFERENT']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var LABEL_HAVE_BABY = '".$translate['LABEL_HAVE_BABY']."';
			
	var readOnly = false;		
</script>";

if(!isset($_REQUEST['addnew']) && !isset($_REQUEST['EmployeeID'])){
	$_REQUEST['EmployeeID'] = $_SESSION['UserID'];
}

if (isset($_REQUEST['EmployeeID']) && $_REQUEST['EmployeeID'] !=''){
	$sql =	" SELECT realname FROM tblusers" .
		" WHERE userid= '".$_REQUEST['EmployeeID']."'";
	$result = DB_query($sql,$db);
	$row = DB_fetch_array($result);
	$title = $translate['EMPLOYEE_EDITOR'] . ' ' . $_REQUEST['EmployeeID'] . ' - ' . $row['realname'];

	if ($result) {
		DB_free_result($result);
	}
}else{
	$title = $translate['EMPLOYEE_EDITOR'];
}
include_once('includes/xheader.inc');

$tabNumber = 0; //tab begin form 0
$NO_IMAGE = 'no_image.jpg';
$THUMB_NAILS = 'Thumbnails/';//must add flash 
$THUMB_WIDTH = 100;
$THUMB_HEIGHT = 100;
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$fileName = "EmployeeEditor.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

if(Num($_SESSION['groupAction']) == 43 || Num($_SESSION['IsSysAdmin']) == 1){
	$isSalary = true;
}else{
	$isSalary = false;
}
?>
	<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />

	<script type="text/javascript" src="js/prototype.js"></script>
	<script type="text/javascript" src="js/scriptaculous.js?load=effects,builder"></script>
	<script type="text/javascript" src="js/lightbox.js"></script>

	<script type="text/javascript" src="js/ext-base.js"></script>
	<script type="text/javascript" src="js/ext-all.js"></script>
	<!--<script type="text/javascript" src="js/ext-all-debug.js"></script>-->
	<script type="text/javascript" src="js/FileUploadField.js"></script>
	<script type="text/javascript">
		var click_to_edit = <?php echo $ClickToEdit?>;
		var EmployeeID = '';
		var date_format_string = '<?php echo $date_format_string;?>';
		var married = 0;
		var is_have_baby = 0;
		var read_only = <?php echo ($read_only ? 'true' : 'false');?>;
		var isSalary = <?php echo ($isSalary ? 'true' : 'false');?>;
	</script>
	<script type="text/javascript" src="js/Employee/EmployeeStatushs.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeWorkHistory.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeLeaveInfo.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeSalary.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeSkill.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeQualification.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeEducation.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeFamily.js"></script>
<!--	<script type="text/javascript" src="js/Employee/EmployeeLabourInfo.js"></script>-->
	<script type="text/javascript" src="js/Employee/EmployeeGeneral.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeePersonal.js"></script>
	<script type="text/javascript" src="js/Employee/EmployeeSecurity.js"></script>
	<script type="text/javascript" src="js/UserFiles.js"></script>

	<script type="text/javascript">

		<?php if (isset($_REQUEST['EmployeeID']) && $_REQUEST['EmployeeID'] !=''){?>
		EmployeeID = "<?php echo $_REQUEST['EmployeeID']; ?>";
		var disableFlag = false;


		<?php

		$sqlEmployeePosition = " SELECT cp.* FROM tblemployeepositions ep, tblcompanypositions cp".
			" WHERE ep.companypositionid = cp.companypositionid".
			" AND ep.employeepositionid  = (SELECT MAX(employeepositionid) FROM tblemployeepositions WHERE userid='".$_REQUEST['EmployeeID']."' )";
		$resultEmployeePosition = DB_query($sqlEmployeePosition,$db);
		$rowEmployeePosition = DB_fetch_array($resultEmployeePosition);
		$companyposition = isset($rowEmployeePosition['companyposition'])? $rowEmployeePosition['companyposition'] : '';
		$companypositionId = isset($rowEmployeePosition['companypositionid'])? $rowEmployeePosition['companypositionid'] : '';
		echo 'var companyPosition="'.$companyposition.'";';
		echo 'var positionid="'.$companypositionId.'";';

		$sqlStatus = "SELECT usth.*, ust.userstatus FROM tbluserstatushistory usth ".
			"LEFT JOIN tbluserstatus ust ON usth.userstatusid=ust.userstatusid ".
			"WHERE usth.userid='".$_REQUEST['EmployeeID']."' ORDER BY ondate DESC LIMIT 0,1";
		$resultStatus = DB_query($sqlStatus, $db);
		$rowStatus = DB_fetch_array($resultStatus);


		if(isset($rowStatus['userstatus']) && $rowStatus['userstatus'] != '')
			echo 'var employeeStatus="'.$rowStatus['userstatus'].'";';
		else
			echo 'var employeeStatus="";';

		if(isset($rowStatus['userstatusid']) && $rowStatus['userstatusid'] != '')
			echo 'var employeeStatusID="'.$rowStatus['userstatusid'].'";';
		else
			echo 'var employeeStatusID="";';

		if(isset($rowStatus['ondate']) && $rowStatus['ondate'] != '' && $rowStatus['ondate'] != '0000-00-00')
			echo 'var fromDateStatus="'.ConvertSQLDateToUserDate($rowStatus['ondate']).'";';
		else
			echo 'var fromDateStatus="";';

		$sql =	" SELECT us.*, off.officename, dp.departmentname, ga.groupname, divi.division, co.country " .
			" FROM tblusers us ".
			"               LEFT JOIN tbldepartments dp ON us.departmentid=dp.departmentid".
			"               LEFT JOIN tbloffices off ON us.officeid=off.officeid".
			"               LEFT JOIN tblcountries co ON us.countryid = co.countryid".
			"               LEFT JOIN tblgroupaction ga ON us.groupactionid = ga.groupactionid".
			"				LEFT JOIN tbldivisions divi ON us.divisionid = divi.divisionid".
			" WHERE us.userid = '".$_REQUEST['EmployeeID']."'";

		$result = DB_query($sql,$db);

		if($row = DB_fetch_array($result))	{
			$departmentname = isset($row['departmentname']) ? $row['departmentname'] : '';
			$isForeigner = isset($row['is_foreigner']) ? $row['is_foreigner'] : 0;
			echo 'var isForeigner="'.$isForeigner.'";';
			$isLunchAllow = isset($row['is_lunch_allow']) ? $row['is_lunch_allow'] : 0;
			echo 'var isLunchAllow="'.$isLunchAllow.'";';
			$isOffice = isset($row['is_office']) ? $row['is_office'] : 0;
			echo 'var isOffice="'.$isOffice.'";';
			echo 'var accCode="'.$row['acc_code'].'";';
			$division = isset($row['division']) ? $row['division'] : '';
			$officename = isset($row['officename']) ? $row['officename'] : '';
			echo 'var userid="'.$row['userid'].'";';
			echo 'var groupName="'.$row['groupname'].'";';
			echo 'var departmentid='.((isset($row['departmentid']) && $row['departmentid'] != '' && Num($row['departmentid']) != 0)? '"'.$row['departmentid'].'"' : '""').';';
			echo 'var departmentname="'.$departmentname.'";';
			$divisionID =  isset($row['divisionid']) ? $row['divisionid'] : '';
			if($divisionID != ''){
				echo 'var divisionid = "'.$divisionID.'";';
			}else{
				echo 'var divisionid = "";';
			}
			echo 'var division="'.$division.'";';
			echo 'var officeid='.((isset($row['officeid']) && $row['officeid'] != '') ? '"'.$row['officeid'].'"' : '""').';';
			echo 'var officename="'.$officename.'";';
			$olduserid = (isset($row['olduserid']) ? $row['olduserid'] : '');
			echo "var oldUserID='".$olduserid."';";


			if(isset($row['companypositionid']) && Num($row['companypositionid']) != 0){
				echo 'positionid="'.$row['companypositionid'].'";';
			}
			echo 'var realname="'.$row['realname'].'"'.';';
			echo 'var nickname="'.$row['nickname'].'"'.';';
			echo 'var religion="'.$row['religion'].'";';
			$sex = (Num($row['sex']) == 0) ? 0 : 1;
			echo 'var sex='.$sex.';';
			if(isset($row['photopath']) && $row['photopath'] != ''){
				$photo = $row['photopath'];
				echo 'var photopath="'.$photo.'";';
			}else{
				$photo = $NO_IMAGE;
				echo 'var photopath="";';
			}

			echo 'var photopath_full="'.$PHOTO_PATH.$photo.'";';
			echo 'var thumbnails_path="'.$PHOTO_PATH.$THUMB_NAILS.$photo.'";';

			echo 'var extension="'.$row['extension'].'";';
			echo 'var mobilephone="'.$row['mobilephone'].'";';
			echo 'var companyemail="'.$row['companyemail'].'";';
			echo 'var homephone="'.$row['homephone'].'";';
			echo 'var office_phone="'.$row['office_phone'].'";';
			echo 'var privateemail="'.$row['privateemail'].'";';
			echo 'var employeecode="'.$row['userid'].'";';
			echo 'var notes='. json_encode($row['notes']).';';

			$terDate = isset($row['terminatedate']) ? $row['terminatedate'] : '';
			$terDate = ($terDate == '0000-00-00' || $terDate == '') ? '' : ConvertSQLDateToUserDate($terDate);

			echo 'var terDate = "'.$terDate.'";';
			$joinDateVal = ($row['probationstart'] != '0000-00-00' && $row['probationstart'] != '') ? ConvertSQLDateToUserDate($row['probationstart']) : '';
			echo 'var joinDate = "'.$joinDateVal.'";';

			$permanentDate = ($row['probationend'] != '0000-00-00' && $row['probationend'] != '') ? ConvertSQLDateToUserDate($row['probationend']) : '';
			echo 'var permanentDate = "'.$permanentDate.'";';

			$seniorDate = ($row['senior_date'] != '0000-00-00' && $row['senior_date'] != '') ? ConvertSQLDateToUserDate($row['senior_date']) : '';
			echo 'var seniorDate = "'.$seniorDate.'";';
			echo 'var taxCode = "'.$row['taxcode'].'";';

			//tab personal info
			if ($row['birthdate'] != '0000-00-00' && $row['birthdate'] != '')
				$birthDate = ConvertSQLDateToUserDate($row['birthdate']);
			else
				$birthDate = "";
			echo 'var birth_date="'.$birthDate.'";';
			echo 'var religion="'.$row['religion'].'";';
			echo 'var birthplace="'.$row['birthplace'].'";';
			echo 'var countryid="'.$row['countryid'].'";';
			echo 'var country="'.$row['country'].'";';
			$home_address = $row['homeaddress'];
			$tempaddress = $row['tempaddress'];
			$home_address= str_replace("Address1:","",$home_address);
			$home_address= str_replace("Address2:",";",$home_address);
			$temp_arr = explode(';',$home_address);
			$home_address = str_replace(chr(10).chr(13), "",$temp_arr[0]);
			if($tempaddress == '' && count($temp_arr) >1){
				$tempaddress = $temp_arr[1];
			}
			echo 'var homeaddress='.json_encode($home_address).';';
			echo 'var tempaddress='.json_encode($tempaddress).';';
			echo 'var bankaccountnumber="'.$row['bankaccountnumber'].'";';

			//ID Card & passport
			$idcardno = isset($row['idnumber'])?$row['idnumber']:'';
			$idcardissueddate = isset($row['idissuedate'])?$row['idissuedate']:'';
			$idcardissueplace = isset($row['idissueplace'])?$row['idissueplace']:'';

			echo 'var idcardinfo="'.$idcardno.'";';
			$idcardissueddate = ($idcardissueddate == '0000-00-00' || $idcardissueddate == '') ? '' : ConvertSQLDateToUserDate($idcardissueddate);
			echo 'var issue_date_card="'.$idcardissueddate.'";';
			echo 'var issue_place_card="'.$idcardissueplace.'";';

			$passportNo = isset($row['passportno'])?$row['passportno']:'';
			$issueDatePassport = isset($row['passportissuedate'])?$row['passportissuedate']:'';
			$issueDatePassport = ($issueDatePassport == '0000-00-00' || $issueDatePassport == '') ? '' : ConvertSQLDateToUserDate($issueDatePassport);
			$expriedDatePassport = isset($row['passportexprieddate'])?$row['passportexprieddate']:'';
			$expriedDatePassport = ($expriedDatePassport == '0000-00-00' || $expriedDatePassport == '') ? '' : ConvertSQLDateToUserDate($expriedDatePassport);
			$issuePlacePassport = isset($row['passportissueplace'])?$row['passportissueplace']:'';

			echo 'var passport_no="'.$passportNo.'";';
			echo 'var issue_date_passport="'.$issueDatePassport.'";';
			echo 'var expried_date_passport="'.$expriedDatePassport.'";';
			echo 'var issue_place_passport="'.$issuePlacePassport.'";';

			$tmpEmployeecardid = ($row['employeecardid'] != null && $row['employeecardid'] != 'NULL')?$row['employeecardid']:'';
			echo 'var employeecardid="'.$tmpEmployeecardid.'";';
			echo 'married='.(isset($row['married']) ? $row['married'] : 0).';';
			echo 'is_have_baby='.(isset($row['is_have_baby']) ? $row['is_have_baby'] : 0).';';
		}
		?>
		<?php }else{?>
		var companyPosition = '';
		EmployeeID = '';
		var disableFlag = true;
		var departmentid= '';
		var departmentname = '';
		var officeid='';
		var officename='';
		var employeeStatus='';
		var employeeStatusID='';
		var positionid='';
		var realname='';
		var nickname='';
		var religion='';
		var groupName = '';
		var sex=0;
		var extension='';
		var mobilephone='';
		var homephone='';
		var office_phone='';
		var privateemail='';
		var employeecode='';
		var managercode='';
		var userid = '';
		var notes='';
		var companyemail='';
		var birth_date='';
		var birthplace='';
		var countryid='';
		var country='';
		var homeaddress='';
		var tempaddress='';
		var bankaccountnumber='';
		var idcardinfo='';
		var issue_date_card='';
		var issue_place_card='';
		var passport_no='';
		var issue_date_passport='';
		var expried_date_passport='';
		var issue_place_passport='';
		var divisionid='';
		var division;
		var photopath="";
		var photopath_full="<?php echo $PHOTO_PATH.$NO_IMAGE?>";
		var thumbnails_path="<?php echo $PHOTO_PATH.$THUMB_NAILS.$NO_IMAGE?>";
		var employeecardid='';
		var SectionID='';
		var sectionName='';
		var joinDate='';
		var permanentDate='';
		var seniorDate='';
		var terDate ='';
		var oldUserID='';
		var taxCode = '';
		var accCode = '';
		var isForeigner = '';
		var isLunchAllow = '';
		var isOffice = '';
		var fromDateStatus = '';
		<?php }
		echo " var date_format_string = 'd/m/Y';";
		echo " var BACK_URL='Employee.php';";
		echo "	var IMAGE_WIDTH = $THUMB_WIDTH;";
		echo "	var IMAGE_HEIGHT = $THUMB_HEIGHT;";
		?>
	</script>
	<CENTER>

		<div id="tabs1" style="width:728px; <?php echo $style_sheet?>">
			<div id="general" class="x-hide-display">
				<div id="form-general" style="text-align:left;"></div>
			</div>
			<div id="pesonal" class="x-hide-display">
				<div id="form-personal" style="text-align:left;"></div>
			</div>
			<div id="employeestatushs" class="x-hide-display">
				<div id="form-employeestatushs" style="text-align: left;"></div>
			</div>
			<div id="workhistory" class="x-hide-display">
				<div id="editor-workhistory" style="text-align:left;"></div>
			</div>
			<div id="leaveinfo" class="x-hide-display">
				<div id="editor-leaveinfo" style="text-align:left;"></div>
			</div>
			<div id="salary" class="x-hide-display">
				<div id="editor-salary" style="text-align:left;"></div>
			</div>
			<div id="skill" class="x-hide-display">
				<div id="editor-skill" style="text-align:left;"></div>
			</div>
			<div id="qualification" class="x-hide-display">
				<div id="editor-qualification" style="text-align:left;"></div>
			</div>
			<div id="education" class="x-hide-display">
				<div id="editor-education" style="text-align:left;"></div>
			</div>
			<div id="family" class="x-hide-display">
				<div id="editor-family" style="text-align:left;"></div>
			</div>
			<!--<div id="labourinfo" class="x-hide-display">
				<div id="editor-labourinfo" style="text-align:left;"></div>
			</div>-->
			<div id="security" class="x-hide-display">
				<div id="editor-security" style="text-align:left;"></div>
			</div>
			<div id="files" class="x-hide-display">
				<div id="form-files" style="text-align: left;"></div>
			</div>
		</div>

	</CENTER>

	<script type="text/javascript">

		Ext.onReady(function(){
			var tabs = new Ext.TabPanel({
				renderTo: 'tabs1',
				width:728,
				enableTabScroll:true,
				activeTab: 0,
				frame:true,
				defaults:{autoHeight: true},
				items:[
					{contentEl:'general', title: GENERAL},
					{contentEl:'pesonal', id:'pesonal', title: PERSONAL, disabled : disableFlag,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('GridEmployeeCardID').getStore().reload();
							}

						}
					},
					{contentEl: 'employeestatushs', id: 'employeestatushs', title: 'Tình trạng', disabled : disableFlag,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridUS').getStore().reload();
							}
						}
					},
					{contentEl:'workhistory', id:'workhistory',title: WORK_HISTORY, disabled : disableFlag,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridWorkHistory').getStore().reload();
							}

						}
					},
					{contentEl:'leaveinfo', id:'leaveinfo',title: LEAVE, disabled : !isSalary,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridLeave').getStore().reload();
							}

						}
					},
					{contentEl:'salary', id:'salary',title: SALARY_HISTORIES, disabled : !isSalary,
						listeners: {
							beforeshow : function(){
								if(Ext.getCmp('gridSalaryHistory')){
									Ext.getCmp('gridSalaryHistory').getStore().reload();
								}
							}

						}
					},
					{contentEl:'skill',id:'skill', title: SKILL, disabled : disableFlag},
					{contentEl:'qualification',id:'qualification', title: QUALIFICATION, disabled : disableFlag},
					{contentEl:'education',id:'education', title: EDUCATION, disabled : disableFlag},
					{contentEl:'family', id:'family',title: FAMILY, disabled : disableFlag,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridFamily').getStore().reload();
							}
						}
					},
					//{contentEl:'labourinfo', id:'labourinfo', title: LABOUR, disabled : disableFlag},
					{contentEl:'files', id:'files', title: 'Files', disabled : !isSalary,
						listeners: {
							beforeshow : function(){
								Ext.getCmp('gridFiles').getStore().reload();
							}
						}
					},
					{contentEl:'security', id:'security', title: SECURITY, disabled : !isSalary}
				]
			});

		});

	</script>
<?php

include_once('includes/xfooter.inc');?>