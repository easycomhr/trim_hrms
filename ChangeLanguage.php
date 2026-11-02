<?php 
$pageSecurity = 1;
include_once('includes/session.inc');
include_once('includes/UtilFunctions.inc');

$lang = isset($_REQUEST['lang']) ? $_REQUEST['lang'] : 'en';
$_SESSION['language'] = $lang;

$sql = "UPDATE tblusers SET language='$lang' WHERE userid='".$_SESSION['UserID']."'";
DB_query($sql, $db);

exit();

?>