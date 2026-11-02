<?php

//-------------------------------------------------------------------------------------------
// Coded by Tran Hong Quang - quangth@vtm.co.jp
// CODEMARKER is my own concept to position the beginning of codes where I implement tasks
// 
// The main purpose of this page is displaying modules/Function Group/Functions
//
//-------------------------------------------------------------------------------------------
// TASKS:
//
//-------------------------------------------------------------------------------------------

$pageSecurity = 1; // Everyone must be able to use

include_once('includes/session.inc');

if ($_SESSION['MenuSystem'] == 'vertical'){
	header( 'Location: VerticalTreeViewMenu.php' ) ;
}else{
	header( 'Location: HorizontalMenu.php' ) ;
}

?>