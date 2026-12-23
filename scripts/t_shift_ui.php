<?php
function g($p){ global $db; $_REQUEST=$p; ob_start(); include 'ShiftAssignmentbyDept_Data.php'; $o=ob_get_clean(); return $o; }
$r = DB_query("SELECT MIN(dateworked) a, MAX(dateworked) b FROM tbluserworkhours WHERE error_flag IS NOT NULL", $db); $x = DB_fetch_array($r);
echo "range {$x['a']} {$x['b']}\n";
$f = date('d-m-Y', strtotime($x['a'])); $t = date('d-m-Y', strtotime($x['b']));
foreach (array('ALL','MISSING','LATE_EARLY','WRONG_SHIFT','HAS_OT') as $es) {
  $o = g(array('action'=>'get','fromdate'=>$f,'todate'=>$t,'department_id'=>999,'error_status'=>$es));
  preg_match("/'results': (\d+)/", $o, $m);
  echo "$es => ".(isset($m[1])?$m[1]:"ERR ".substr($o,0,200))."\n";
}
// update test: find a row with locked=0 and not in locked period
$r = DB_query("SELECT userworkhourid,userid,dateworked,fromdatetime,locked,manual_edited,attendance_symbol,error_flag FROM tbluserworkhours WHERE locked=0 AND fromdatetime>'1970-01-01' AND todatetime>'1970-01-01' ORDER BY dateworked DESC LIMIT 1", $db);
$row = DB_fetch_array($r); print_r($row);
$d=$row['dateworked'];
echo "periodLocked=".var_export(IsTimesheetPeriodLocked($d),true)."\n";
$o = g(array('action'=>'update','id'=>$row['userworkhourid'],'field'=>'fromdatetime','value'=>substr($row['fromdatetime'],11),'userid'=>$row['userid'],'dateworked'=>$d,'shift_id'=>''));
echo $o."\n";
$r = DB_query("SELECT locked,manual_edited,attendance_symbol,error_flag FROM tbluserworkhours WHERE userworkhourid={$row['userworkhourid']}", $db); print_r(DB_fetch_array($r));
// restore
DB_query("UPDATE tbluserworkhours SET locked={$row['locked']}, manual_edited=".(int)$row['manual_edited'].", attendance_symbol=".($row['attendance_symbol']===null?'NULL':"'{$row['attendance_symbol']}'").", error_flag=".($row['error_flag']===null?'NULL':"'{$row['error_flag']}'")." WHERE userworkhourid={$row['userworkhourid']}", $db);
// locked period test: temporarily lock
$y=(int)substr($d,0,4); $mo=(int)substr($d,5,2);
SetTimesheetPeriodLock($y,$mo,1,'test');
echo g(array('action'=>'update','id'=>$row['userworkhourid'],'field'=>'locked','value'=>1,'userid'=>$row['userid'],'dateworked'=>$d))."\n";
SetTimesheetPeriodLock($y,$mo,0,'test');
