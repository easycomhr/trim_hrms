<?php
	$sql =	'SELECT confname,confvalue ' .
			' FROM tblconfig'; // dont care about the order by
	$configResult = DB_query($sql,$db);
	while( $myrow = DB_fetch_array($configResult) ) { 
		if (is_numeric($myrow['confvalue'])){
			$_SESSION[$myrow['confname']] = (double) $myrow['confvalue'];
		} else {
			$_SESSION[$myrow['confname']] =  $myrow['confvalue'];
		}
		
	} //end loop through all config variables
	
	
	$_SESSION['CompanyDefaultsLoaded'] = true;
	
	$background = $_SESSION['Background'];
	$backgroundHeader = $_SESSION['BackgroundHeader'];
	$backgroundBorder = $_SESSION['BackgroundBorder'];
	
	if($configResult){
		DB_free_result($configResult); // no longer needed
	}	


	$sql=	" SELECT * " .		
			" FROM tblcompanies " .
			" WHERE (coycode=1) ";

	$errMsg = _('An error occurred accessing the database to retrieve the company information');
	$readCoyResult = DB_query($sql,$db,$errMsg);

	if (DB_num_rows($readCoyResult)==0) {
      	echo '<br><b>';
		prnMsg( _('The company record has not yet been set up') . '</b><br>' . _('From the system setup tab select company maintenance to enter the company infomation and system preferences'),'error',_('CRITICAL PROBLEM'));
	} else {
		$_SESSION['CompanyRecord'] = DB_fetch_array($readCoyResult);
	}
	if($readCoyResult){
		DB_free_result($readCoyResult); // no longer needed
	}
	
?>