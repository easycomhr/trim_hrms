<?php
foreach (array(array((int)$argv[0],(int)$argv[1])) as $p) {
  list($y,$m)=$p; $last=date('Y-m-t',strtotime("$y-$m-01")); $first="$y-".sprintf('%02d',$m)."-01";
  foreach (array(
   'master'=>array('ExportTableTimekeeper_Data.php',array('month'=>$m,'year'=>$y)),
   'ot'=>array('ExportOverTimeInMonth_Data.php',array('from'=>$first,'to'=>$last)),
   'late'=>array('ExportLateEarlyReport_Data.php',array('from'=>$first,'to'=>$last)),
   'leave'=>array('ExportMonthInLeave_Data.php',array('from'=>$first,'to'=>$last)),
   'exc'=>array('ExportExceptionReport_Data.php',array('month'=>$m,'year'=>$y)),
  ) as $k=>$cfg) {
    $_REQUEST=$cfg[1]; $GLOBALS['REPORT_OUT']="tmp/rpt_{$k}_{$y}_{$m}.xlsx";
    include $cfg[0]; echo "$k $y-$m done\n";
  }
}
