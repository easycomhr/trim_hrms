<?php
function t($a,$y,$m,$d=0){ global $db, $_SESSION; $_REQUEST=array('action'=>$a,'year'=>$y,'month'=>$m,'departmentid'=>$d); ob_start(); include 'MonthlyTimesheetSummary_Data.php'; $o=ob_get_clean(); $j=json_decode($o,true);
 if(isset($j['rows'])){ echo "$a $y-$m: count={$j['count']} err={$j['errors']} locked=".var_export($j['locked'],true)."\n"; if($j['rows']) echo json_encode($j['rows'][0],JSON_UNESCAPED_UNICODE)."\n"; } else echo "$a $y-$m: $o\n"; }
t('preview',2025,9);
t('run',2025,9);
t('preview',2025,9);
t('lock',2025,9);
t('run',2025,9);
t('unlock',2025,9);
t('run',2026,11,0);
t('preview',2026,11);
t('preview',2025,13);
