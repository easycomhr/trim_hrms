<?php
include_once('includes/TimesheetSummary.inc');
$sym = ComputeDailyAttendanceSymbols('2025-09-01', '2025-09-30');
print_r($sym);
$sym = ComputeDailyAttendanceSymbols('2026-11-13', '2026-11-16');
print_r($sym);
print_r(RunMonthlyTimesheetSummary(2025, 9, 0, 'cli'));
print_r(RunMonthlyTimesheetSummary(2026, 11, 0, 'cli'));
$r = DB_query("SELECT attendance_symbol s, error_flag e, COUNT(*) c FROM tbluserworkhours GROUP BY 1,2", $db);
while ($row = DB_fetch_array($r)) echo json_encode($row) . "\n";
