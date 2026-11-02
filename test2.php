<?php
include_once('includes/session.inc');
header('Content-Type: text/html; charset=utf-8');

$sqlGet = "SELECT * FROM tbllabourcontracts";
$resultGet = DB_query($sqlGet, $db);

while($rowGet = DB_fetch_array($resultGet)){

	$id = $rowGet['labourcontractid'];
	$userId = $rowGet['userid'];
	$contractEnd = $rowGet['contractendday'];
	$contractStart = $rowGet['contractstartday'];
	$tmpStart = explode("-", $contractStart);
	$tmpEnd = explode("-", $contractEnd);

	$sql = "SELECT * FROM tbllabourcontracts WHERE userid='$userId' AND contractstartday<'$contractStart'";
	$result = DB_query($sql, $db);
	$countContract = DB_num_rows($result) + 1;

	$contractInfo = "Lần $countContract";

	$workingTerm = '';
	$year = 0;

	if($contractEnd == '' || $contractEnd == '0000-00-00'){
		$workingTerm = 'Vô thời hạn';
	}else if($contractStart != '' && $contractStart != '0000-00-00'){
		if($tmpEnd[0] > $tmpStart[0]){

			if($tmpEnd[1] >= $tmpStart[1]){
				$count = $tmpEnd[0] - $tmpStart[0];
				if($tmpEnd[1] - $tmpStart[1] == 11){
					$count++;
				}

				$workingTerm = $count." năm";
			}else{

				if($tmpEnd[0] - $tmpStart[0] > 1){
					$count = $tmpEnd[0] - $tmpStart[0];
					$workingTerm = $count." năm";
				}else{
					$count = (12 - $tmpStart[1]) + $tmpEnd[1];

					if($tmpStart[2] == 1 && $tmpEnd[2] == getLastDayOfMonth($tmpEnd[1], $tmpEnd[0])){
						$count++;
					}

					$workingTerm = $count." tháng";
				}

			}
		}else if($tmpEnd[0] == $tmpStart[0]){
			if($tmpEnd[1] - $tmpStart[1] == 11){
				$workingTerm = "1 năm";
			}else{
				$count = $tmpEnd[1] - $tmpStart[1];

				if($tmpStart[2] == 1 && $tmpEnd[2] == getLastDayOfMonth($tmpEnd[1], $tmpEnd[0])){
					$count++;
				}

				$workingTerm = $count." tháng";
			}
		}
	}

	if($contractStart != ''){
		$year = $tmpStart[0];
	}

	if($workingTerm == 'Vô thời hạn'){ //Indefinite
		$contractInfo = "Lần 3";
		$contractTypeId = 2;
	}else{
		$contractTypeId = 1;
	}

	$contractInfo .= " ($workingTerm) $year";

	$sqlUpdate = "UPDATE tbllabourcontracts SET workingterm='$contractInfo', contracttypeid='$contractTypeId' WHERE labourcontractid=$id";
	DB_query($sqlUpdate, $db);

}


echo "ok";die;
?>
