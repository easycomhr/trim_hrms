<?php
// CLI harness: php scripts/cli_boot.php <script.php> [args]  (chạy trong thư mục gốc dự án)
chdir(dirname(__DIR__));
$AllowAnyone = true;
$_SESSION = array();
$_SERVER['REQUEST_METHOD'] = 'CLI';
include_once('includes/session.inc');
$_SESSION['UserID'] = 'admin';
$_SESSION['IsSysAdmin'] = true;
if (isset($argv[1])) {
    $f = $argv[1];
    array_splice($argv, 0, 2);
    include $f;
}
