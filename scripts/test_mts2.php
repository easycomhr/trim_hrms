<?php
$r = DB_query("SELECT s.userid, u.realname, d.departmentname FROM tbl_monthly_timesheet_summary s LEFT JOIN tblusers u ON u.userid=s.userid LEFT JOIN tbldepartments d ON d.departmentid=s.departmentid WHERE s.period_year=2025 LIMIT 2", $db);
var_dump($r, DB_error_msg($db)); 
$r = DB_query("SELECT COUNT(*) c FROM tbl_monthly_timesheet_summary", $db); print_r(DB_fetch_array($r));
$r = DB_query("SHOW COLUMNS FROM tbldepartments", $db); while($x=DB_fetch_array($r)) echo $x[0]," ";
