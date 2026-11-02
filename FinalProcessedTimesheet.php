<?php
include_once('includes/session.inc');

$translate = translate("'FINAL_PROCESSED_TIMESHEET','EMPLOYEE_ID','FULL_NAME','WORKING_DAY','OT_150_HOUR','OT_200_HOUR','OT_300_HOUR',
                        'OT_OTH_HOUR', 'NIGHT_SHIFT_HOUR', 'UNPAID_LEAVE', 'PAID_LEAVE', 'OUT_EARLY_HOUR', 'IN_LATE_HOUR',
						'INFORMATION','DEPARTMENT','PERIOD','TRANSPORTATION_DAY','ADD_NEW','REMOVE','WARNING','ERROR','FIND',
						'PLEASE_ENTER','CONFIRM_DELETE','PLEASE_SELECT','ARE_YOU_SURE_TO_DELETE_THE','UNABLE_TO_DELETE',
						'DOES_NOT_EXIST','EMPLOYEE','FROM_DATE','TO_DATE','THIS_RECORD_HAS_BEEN_LOCKED','SELECT','OR',
						'YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY','NO_DATA_TO_DISPLAY','EXPORT_PAYROLL',
						'YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION','ALREADY_EXIST'",$_SESSION['language']);

echo
    "<script>

	var EXPORT_PAYROLL = '".$translate['EXPORT_PAYROLL']."';
	var FINAL_PROCESSED_TIMESHEET = '".$translate['FINAL_PROCESSED_TIMESHEET']."';
	var OT_150_HOUR = '".$translate['OT_150_HOUR']."';
	var OT_200_HOUR = '".$translate['OT_200_HOUR']."';
	var OT_300_HOUR = '".$translate['OT_300_HOUR']."';
	var OT_OTH_HOUR = '".$translate['OT_OTH_HOUR']."';
	var NIGHT_SHIFT_HOUR = '".$translate['NIGHT_SHIFT_HOUR']."';
	var UNPAID_LEAVE = '".$translate['UNPAID_LEAVE']."';
	var PAID_LEAVE = '".$translate['PAID_LEAVE']."';
	var OUT_EARLY_HOUR = '".$translate['OUT_EARLY_HOUR']."';
	var IN_LATE_HOUR = '".$translate['IN_LATE_HOUR']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var WORKING_DAY = '".$translate['WORKING_DAY']."';
	var TRANSPORTATION_DAY = '".$translate['TRANSPORTATION_DAY']."';
	var FIND = '".$translate['FIND']."';
	var INFORMATION = '".$translate['INFORMATION']."';
	var DEPARTMENT = '".$translate['DEPARTMENT']."';
	var PERIOD = '".$translate['PERIOD']."';
	var ERROR = '".$translate['ERROR']."';
	var EMPLOYEE = '".$translate['EMPLOYEE']."';
	var OR = '".$translate['OR']."';
	var PLEASE_ENTER = '".$translate['PLEASE_ENTER']."';
	var WARNING = '".$translate['WARNING']."';
	var SELECT = '".$translate['SELECT']."';
	var PLEASE_SELECT = '".$translate['PLEASE_SELECT']."';
	var DOES_NOT_EXIST = '".$translate['DOES_NOT_EXIST']."';
	var NO_DATA_TO_DISPLAY = '".$translate['NO_DATA_TO_DISPLAY']."';
	var UNABLE_TO_DELETE = '".$translate['UNABLE_TO_DELETE']."';
	var THIS_RECORD_HAS_BEEN_LOCKED = '".$translate['THIS_RECORD_HAS_BEEN_LOCKED']."';
	var ARE_YOU_SURE_TO_DELETE_THE = '".$translate['ARE_YOU_SURE_TO_DELETE_THE']."';
	var YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY = '".$translate['YOU_MUST_UNCHECK_APPROVED_COLUMN_TO_MODIFY']."';
	var YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION = '".$translate['YOU_DO_NOT_HAVE_PERMISSION_TO_USE_THIS_FUNCTION']."';
	var ALREADY_EXIST = '".$translate['ALREADY_EXIST']."';

</script>";

$title = $translate['FINAL_PROCESSED_TIMESHEET'];
include_once('includes/xheader.inc');
$date_format_string = isset($_SESSION['DefaultDateFormat']) ? $_SESSION['DefaultDateFormat'] : 'd/m/Y';

$user_id = $_SESSION['UserID'];
$fileName = "FinalProcessedTimesheet.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
    <script type="text/javascript" src="js/ext-base.js"></script>
    <script type="text/javascript" src="js/ext-all.js"></script>

    <script type="text/javascript" src="js/FinalProcessedTimesheet.js"></script>

    <center>
        <div id="tabs1" style="width: 1050px; margin: 0 auto; text-align:left; margin-top: 10px;">
            <div id="editor-timesheet"></div>
        </div>
    </center>
    <script type="text/javascript">
        var readOnly = <?php echo ($read_only ? 'true' : 'false');?>;
        var date_format_string = '<?php echo $date_format_string;?>';
    </script>

<?php include_once('includes/xfooter.inc');?>