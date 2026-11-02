<?php
include_once('includes/session.inc');

$translate = translate("'TIME_ATTENDANT_RECORD','EMPLOYEE_ID','FULL_NAME','EMP_CARD_ID','ON_DATE','AT_TIME','MACHINE_NO',
						'FIND','DIRECTION','DUPLICATE','NUMBER_ORDER','FROM_DATE','TO_DATE','ALL','WARNING',
						'PLEASE_INPUT','PLEASE_INPUT_EMPLOYEE_ID'",$_SESSION['language']);

echo
"<script>

	var TIME_ATTENDANT_RECORD = '".$translate['TIME_ATTENDANT_RECORD']."';
	var EMPLOYEE_ID = '".$translate['EMPLOYEE_ID']."';
	var FULL_NAME = '".$translate['FULL_NAME']."';
	var EMP_CARD_ID = '".$translate['EMP_CARD_ID']."';
	var ON_DATE = '".$translate['ON_DATE']."';
	var AT_TIME = '".$translate['AT_TIME']."';
	var MACHINE_NO = '".$translate['MACHINE_NO']."';
	var FIND = '".$translate['FIND']."';
	var DIRECTION = '".$translate['DIRECTION']."';
	var DUPLICATE = '".$translate['DUPLICATE']."';
	var NUMBER_ORDER = '".$translate['NUMBER_ORDER']."';
	var FROM_DATE = '".$translate['FROM_DATE']."';
	var TO_DATE = '".$translate['TO_DATE']."';
	var ALL = '".$translate['ALL']."';
	var WARNING = '".$translate['WARNING']."';
	var PLEASE_INPUT = '".$translate['PLEASE_INPUT']."';
	var PLEASE_INPUT_EMPLOYEE_ID = '".$translate['PLEASE_INPUT_EMPLOYEE_ID']."';
	
</script>";

$title = $translate['TIME_ATTENDANT_RECORD'];
include_once('includes/xheader.inc');

$fileName = "TimeAttendantRecord.php";
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];

$todate = date('Y-m-d');
$sql = "SELECT fromdate FROM tblsalaryperiods WHERE fromdate <= '$todate' AND todate >= '$todate' ";

$result = DB_query($sql, $db);
$row = DB_fetch_array($result);

$fromdate = $row['fromdate'];
?>
<script>var menuVertical = '<?php echo $menuVertical; ?>';</script>
<script type="text/javascript" src="js/jquery.js"></script>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/TimeAttendantRecord.js"></script >

<script type="text/javascript">
var fromdate = '<?php echo $fromdate; ?>';
var todate = '<?php echo $todate; ?>';
</script>

<center>
<div id="tabs1" style="margin: 0 auto; width:590px; margin-top: 10px; text-align: left;">
	<div id="timeattendant"></div>
</div>
</center>

<?php include_once('includes/xfooter.inc');?>