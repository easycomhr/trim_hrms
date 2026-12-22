<?php
include_once('includes/TimesheetSummary.inc');
$r = TimeAttendanceService::processAttendance('2026-11-13', '2026-11-16', 'All', '', false);
echo "B1 preprocess: " . json_encode($r['symbols']) . "\n";
echo "B4 summary: " . json_encode(RunMonthlyTimesheetSummary(2026, 11, 0, 'e2e'), JSON_UNESCAPED_UNICODE) . "\n";
$q = DB_query("SELECT u.userid, u.realname, w.dateworked d, TIME(w.fromdatetime) fi, TIME(w.todatetime) fo, w.attendance_symbol s, w.error_flag e
  FROM tbluserworkhours w JOIN tblusers u ON u.userid=w.userid
  WHERE w.dateworked BETWEEN '2026-11-13' AND '2026-11-16' AND u.userid IN ('NV0002','NV0003','NV0006','NV0015','NV0016') ORDER BY 1,3", $db);
while ($x = DB_fetch_array($q)) echo "{$x['userid']} {$x['d']} {$x['fi']} {$x['fo']} => {$x['s']} {$x['e']}\n";
$q = DB_query("SELECT userid, actual_work_days a, total_payable_days p, total_late_minutes l, total_early_minutes e, error_count c FROM tbl_monthly_timesheet_summary WHERE period_year=2026 AND period_month=11 AND userid IN ('NV0002','NV0003','NV0006','NV0015','NV0016')", $db);
while ($x = DB_fetch_array($q)) echo json_encode($x) . "\n";
