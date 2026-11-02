<?php

$pageSecurity = 15;
include_once('includes/session.inc');

$title = _('Employee Leave');
include_once('includes/xheader.inc');

$user_id = $_SESSION['UserID'];
if($user_id != 'admin' && $user_id != '10049' && $user_id != '11644'){
	$sql = 'SELECT applicationresourceid FROM tblapplicationresources WHERE filename="ShiftAssignmentbyDept.php"';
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
<style type="text/css">
.holiday{
	background-color: <?php echo $background_color;?>;
}
</style>
<script type="text/javascript" src="js/ext-base.js"></script>
<script type="text/javascript" src="js/ext-all.js"></script>

<script type="text/javascript" src="js/UserLeaves.js"></script>
 <!-- container for the existing markup tabs -->
 
<center>
<div id="tabs1" style="width: 740px; margin: 0 auto; text-align:left; margin-top: 10px;">
	<div id="editor-shiftkeys"></div>
    <div id="shiftid"></div>
</div>
</center>

<?php include_once('includes/xfooter.inc');?>