<?php
$pageSecurity = 15;
include_once('includes/session.inc');

$title = 'Báo cáo ngoại lệ chấm công';
include_once('includes/xheader.inc');

$fileName = "ExportExceptionReport.php";
showErrorPermission($_SESSION['IsSysAdmin'], $_SESSION['groupAction'], $fileName);

$depts = array();
$r = DB_query("SELECT departmentid, departmentname FROM tbldepartments ORDER BY departmentname", $db);
while ($row = DB_fetch_array($r)) $depts[] = array((int)$row['departmentid'], $row['departmentname']);
?>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script>
var ex_depts = <?php echo json_encode($depts); ?>;
var ex_year = <?php echo (int)date('Y'); ?>;
var ex_month = <?php echo (int)date('n'); ?>;
</script>
<script type="text/javascript" src="js/ExportExceptionReport.js?v=20261219b"></script>

<center>
	<div id="tabs1" style="margin: 0 auto; width: 300px; margin-top: 10px; text-align: left;">
		<div id="exportreport"></div>
	</div>
</center>

<?php include_once('includes/xfooter.inc'); ?>
