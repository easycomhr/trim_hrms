<?php

$pageSecurity = 15;
$DIVISION_ID = 1;//Default value
 
include_once('includes/session.inc');

$title = _('Organization');
include_once('includes/xheader.inc');

$not_work = (isset($_REQUEST['NotWork'])&& $_REQUEST['NotWork'] == 'yes')  ? 1 : 0;
//Get Company name
$sql = 'SELECT * FROM tblcompanies';
$result = DB_query($sql,$db);
$company = 'Company';//Default
if($row = DB_fetch_array($result)){
	$company = $row['coyname'];
}
$root_data = 0; // tree root

if(isset($_SESSION['DivisionLevel']) && Num($_SESSION['DivisionLevel']) == 0){
	$root_data = '0/'.$DIVISION_ID;
}
?>
<script type="text/javascript">
    var not_work = <?php echo $not_work; ?>;
    var company_name = '<?php echo $company; ?>';
    var employee_editor = '<?php echo isset($_SESSION['EmployeeEditor']) ? $_SESSION['EmployeeEditor'] : ''; ?>';
    var root_data = '<?php echo $root_data; ?>';
</script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>
<script type="text/javascript" src="js/OrganizationTree.js"></script>

<div id="tabs1" style="width: 500px; margin: 0 auto; height: 450; text-align:left; margin-top: 10px;">
    <div id="editor-shiftkeys">
        <div id="tree-div"></div>
    </div>
</div>
<?php include_once('includes/xfooter.inc');?>