<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$title = 'Tổng hợp công tháng';
include_once('includes/xheader.inc');

$fileName = "MonthlyTimesheetSummary.php";
showErrorPermission($_SESSION['IsSysAdmin'], $_SESSION['groupAction'], $fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];

$depts = array(array(0, '-- Toàn công ty --'));
$r = DB_query("SELECT departmentid, departmentname FROM tbldepartments ORDER BY departmentname", $db);
while ($row = DB_fetch_array($r)) $depts[] = array((int)$row['departmentid'], $row['departmentname']);
?>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script>
var read_only = <?php echo $read_only ? 'true' : 'false'; ?>;
var mts_depts = <?php echo json_encode($depts); ?>;
var mts_year = <?php echo (int)date('Y'); ?>;
var mts_month = <?php echo (int)date('n'); ?>;
</script>
<script type="text/javascript" src="js/MonthlyTimesheetSummary.js?v=20261219f"></script>

<center>
	<div id="tabs1" style="margin: 0 auto; width:300px; margin-top: 10px; text-align: left;">
		<div id="mtsform"></div>
	</div>
</center>

<?php include_once('includes/xfooter.inc'); ?>
