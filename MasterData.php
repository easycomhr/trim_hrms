<?php
$PageSecurity = 13;

include_once('includes/session.inc');
const TABLE = 'training_subjects';

$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '';

switch ($type){

    case 'years':

        $current_year = date('Y');
        $years = array(
            array('id' => Num($current_year) - 2, 'name' => Num($current_year) - 2),
            array('id' => Num($current_year) - 1, 'name' => Num($current_year) - 1),
            array('id' => Num($current_year) - 0, 'name' => Num($current_year) - 0),
        );

        echo json_encode(array(
            'success' => true,
            'rows' => $years,
            'results' => count($years),
        ), JSON_NUMERIC_CHECK);

        break;
	case 'months':
		$months = array();
		for($m = 1; $m <= 12; $m++){
			$months[] = array('id' => $m, 'name' => $m);
		}


		echo json_encode(array(
			'success' => true,
			'rows' => $months,
			'results' => count($months),
		), JSON_NUMERIC_CHECK);

        break;
}

	
?>