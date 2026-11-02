<?php


/********************************************/
/** STANDARD MESSAGE HANDLING & FORMATTING **/
/********************************************/

function prnMsg($msg, $type='info', $prefix=''){

	echo '<p>' . getMsg($msg, $type, $prefix) . '</p>';

} // prnMsg


function getMsg($msg,$type='info',$prefix=''){
	$colour='';
	switch($type){
		case 'error':
			$colour='red';
			$prefix = $prefix ? $prefix : _('ERROR') . ' ' ._('Message Report');
			break;
		case 'warn':
			$colour='maroon';
			$prefix = $prefix ? $prefix : _('WARNING') . ' ' . _('Message Report');
			break;
		case 'success':
			$colour='darkgreen';
			$prefix = $prefix ? $prefix : _('SUCCESS') . ' ' . _('Report');
			break;
		case 'info':
		default:
			$prefix = $prefix ? $prefix : _('INFORMATION') . ' ' ._('Message');
			$colour='navy';
	}
	return '<font color="' . $colour . '"><b>' . $prefix . '</b> : ' . $msg . '</font>';
} // getMsg

?>
