<?php
$r = DB_query("SELECT COUNT(*) c FROM tbltimerecorderlog", $db);
$row = DB_fetch_array($r);
echo "logs=" . $row['c'] . "\n";
