<?php
$pageSecurity = 1;

include_once('includes/session.inc');

$title = 'User Settings';
$menuVertical = (isset($_REQUEST['MenuVertical']) && ($_REQUEST['MenuVertical'] != '')) ? $_REQUEST['MenuVertical']:'';
if ($menuVertical == 'Yes' || $_SESSION['MenuSystem'] == 'vertical'){
	
	include_once('includes/header_VerticalTreeViewMenu.inc');
	
}else{

	include_once('includes/xheader.inc');

}

$sql =	" SELECT companyemail, privateemail " .
				" FROM tblusers " .
				" WHERE (userid = '" . $_SESSION['UserID'] . "')";

$result = DB_query($sql,$db);
$myrow = DB_fetch_array($result);
$companyEmail=$myrow['companyemail'];
$privateEmail=$myrow['privateemail'];
if( $result ) {
	DB_free_result($result);
}


$user_id = $_SESSION['UserID'];
$pass = $_SESSION['Pass'];
$user_name = $_SESSION['UserRealName'];
$language = $_SESSION['Language'];
$theme = $_SESSION['Theme'];
$display = $_SESSION['DisplayRecordsMax'];

?>
<script type="text/javascript">
var menuVertical = '<?php echo $menuVertical; ?>';
var userid = '<?php echo $user_id; ?>';
var theme = '<?php echo $theme; ?>';
var language = '<?php echo $language; ?>';
var username = '<?php echo $user_name; ?>';
var display = '<?php echo $display; ?>';
var companyemail = '<?php echo $companyEmail; ?>';
var privateemail = '<?php echo $privateEmail; ?>';
var pass = '<?php echo $pass; ?>';
</script>

<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/UserSetting.js"></script>

<CENTER>
	<div id="tabs1" style="margin: 0 auto; width:500px; margin-top: 10px; text-align: left;">
		<div id="usersetting"></div>
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>