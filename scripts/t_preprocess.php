<?php
$from = isset($argv[0]) ? $argv[0] : '2026-11-13';
$to = isset($argv[1]) ? $argv[1] : '2026-11-16';
$res = TimeAttendanceService::processAttendance($from, $to, 'All', '', false);
echo json_encode($res) . "\n";
$r = DB_query("SELECT COUNT(*) c, SUM(fromdatetime IS NOT NULL) i, SUM(todatetime IS NOT NULL) o FROM tbluserworkhours WHERE dateworked BETWEEN '$from' AND '$to'", $db);
print_r(DB_fetch_array($r));
