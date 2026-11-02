<?php

	if($_SESSION['MenuSystem'] == 'vertical'){
		
		$Vertical = true;
		
	}else{
		
		$Vertical = false;
		
	}

	if(!isset($menuVertical)){
		
		$menuVertical = (isset($_REQUEST['MenuVertical']) && $_REQUEST['MenuVertical'] != '') ? $_REQUEST['MenuVertical'] : '';
		
	}


	if ($menuVertical == 'Yes'){
	
		echo '</HTML>';
	
	}else{

		include_once('includes/footer.inc');
	
	}

	
	
	
?>
