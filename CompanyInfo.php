<?php
$pageSecurity = 15;

include_once('includes/session.inc');
include_once('includes/xheader.inc');

$sql =	" SELECT coyname, companynumber, regoffice1, regoffice2, regoffice3, regoffice4, regoffice5, regoffice6, telephone, fax, email, currencydefault " .
			" FROM tblcompanies " .
			" WHERE (coycode=1) ";

$result = DB_query($sql,$db);
$myrow = DB_fetch_array($result);

$coyname  = $myrow['coyname'];
$companynumber  = $myrow['companynumber'];
$regoffice1  = $myrow['regoffice1'];
$regoffice2  = $myrow['regoffice2'];
$regoffice3  = $myrow['regoffice3'];
$regoffice4  = $myrow['regoffice4'];
$regoffice5  = $myrow['regoffice5'];
$regoffice6  = $myrow['regoffice6'];
$telephone  = $myrow['telephone'];
$fax  = $myrow['fax'];
$email  = $myrow['email'];
$currencydefault  = $myrow['currencydefault'];

if( $result ) {
	DB_free_result($result);
}

$user_id = $_SESSION['UserID'];
if($user_id != 'admin' && $user_id != '10049' && $user_id != '11644'){
	$sql = 'SELECT applicationresourceid FROM tblapplicationresources WHERE filename="CompanyInfo.php"';
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);
	DB_free_result($result);
	$resourceid = $row['applicationresourceid'];
	$sql = "SELECT COUNT(*) total FROM tblemployeeactions WHERE userid='$user_id' AND applicationresourceid=$resourceid";
	$result = DB_query($sql, $db);
	$row = DB_fetch_array($result);
	DB_free_result($result);
	if(Num($row['total']) == 0){
		echo '<br/><br>';
		prnMsg(_('You do not have permission to use this function'),'INFORMATION');
		include_once('includes/xfooter.inc');
		exit();
	}else{
		$sql = "SELECT actionname FROM tblactions WHERE actionid IN(SELECT actionid FROM tblemployeeactions WHERE userid='$user_id' AND applicationresourceid=$resourceid)";
		$result = DB_query($sql, $db);
		$row = DB_fetch_array($result);
		DB_free_result($result);
		if($row['actionname'] == "Read Only"){
			$read_only = true;
		}else{
			$read_only = false;
		}
	}
}else{
	$read_only = false;
}


?>
<script type="text/javascript">
var menuVertical = '<?php echo $menuVertical; ?>';
var userid = '<?php echo $user_id; ?>';
var coyname = '<?php echo $coyname; ?>';
var companynumber = '<?php echo $companynumber; ?>';
var regoffice1 = '<?php echo $regoffice1; ?>';
var regoffice2 = '<?php echo $regoffice2; ?>';
var regoffice3 = '<?php echo $regoffice3; ?>';
var regoffice4 = '<?php echo $regoffice4; ?>';
var regoffice5 = '<?php echo $regoffice5; ?>';
var regoffice6 = '<?php echo $regoffice6; ?>';
var telephone = '<?php echo $telephone; ?>';
var email = '<?php echo $email; ?>';
var fax = '<?php echo $fax; ?>';
var currencydefault = '<?php echo $currencydefault; ?>';

</script>

<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/CompanyInfo.js"></script>

<CENTER>
	<div id="tabs1" style="margin: 0 auto; width:450px; margin-top: 10px; text-align: left;">
		<div id="companyinfo"></div>
	</div>
</CENTER>
<?php include_once('includes/xfooter.inc');?>
