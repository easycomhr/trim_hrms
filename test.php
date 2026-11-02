<?php
include_once('includes/session.inc');


$date = '2024-10-02';
$fromDate = '2024-10-07';
$toDate = '2024-10-07';
$employeeID = '240801-THAONTT';

/*

$data = [
    "210701-ANVN" => 11.5,
    "211025-THAONTT" => 17.0,
    "211101-KELV" => 10.0,
    "221116-HANDN" => 12.0,
    "230601-NHUNGT" => 2.0,
    "240801-THAONTT" => 3.0,
    "220818-NHUNGNT" => 16.0,
    "220818-MINHHTT" => 9.5,
    "230201-MYDTK" => 3.0,
    "230201-PHUONGLTT" => 2.5,
    "230216-HANGNT" => 4.5,
    "230222-THOATTK" => 2.0,
    "230301-HANGNC" => 3.5,
    "230412-MAIHTN" => 1.0,
    "240221-KHUONGDN" => 2.5,
    "240301-XUANHT" => 4.0,
    "240401-THANGDV" => 2.0,
    "240401-KIEUNVM" => 4.0,
    "240801-XUANLT" => 2.0,
    "240826-NHANNH" => 1.0
];

foreach($data as $userid => $remain){
	$sql = "
		UPDATE `annual_leave_histories` SET `remain` = '$remain' WHERE `user_id` = '$userid' AND of_month=10 AND of_year=2024; 
	";
	DB_query($sql, $db);
}

*/

$data = array(
    "210701-ANVN" => 13,
    "211025-THAONTT" => 11,
    "211101-KELV" => 9,
    "221116-HANDN" => 6.5,
    "230601-NHUNGT" => 1,
    "220818-NHUNGNT" => 11,
    "230201-PHUONGLTT" => 2.5,
    "230216-HANGNT" => 0, // Giá trị rỗng
    "230412-MAIHTN" => 2.5
);

foreach ($data as $userid => $remain) {
    DBService::table('annual_leaves')->insert(array(
        'user_id' => $userid,
        'of_year' => 2023,
        'note' => 'Auto created',
        'amount' => $remain,
        'remain' => $remain
    ));
}


echo "ok";die;
?>
