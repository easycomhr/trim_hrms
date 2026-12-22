<?php
/**
 * ScheduledTasks_SyncTALog.php
 *
 * Job keo du lieu cham cong tho tu SQL Server (HRM -> dbo.CHECKINOUT + dbo.USERINFO)
 * va ghi vao MySQL HRMS (tbltimerecorderlog).
 * Dung cho Windows Task Scheduler (chay qua WindowsScheduledTasks_SyncTALog.bat).
 *
 * Cach dung (CLI):
 *   php ScheduledTasks_SyncTALog.php                          (mac dinh: hom qua -> hom nay)
 *   php ScheduledTasks_SyncTALog.php --days=3                 (3 ngay gan nhat -> hom nay)
 *   php ScheduledTasks_SyncTALog.php 2026-12-01 2026-12-17    (khoang ngay tuy chon)
 *   php ScheduledTasks_SyncTALog.php --from=2026-12-01 --to=2026-12-17
 *
 * Tuong thich PHP 5.5 -> PHP 8.3
 */

@set_time_limit(0);
@ini_set('memory_limit', '512M');

$baseDir = dirname(__FILE__);
if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set('Asia/Ho_Chi_Minh');
}

include_once($baseDir . DIRECTORY_SEPARATOR . 'config.php');
include_once($baseDir . DIRECTORY_SEPARATOR . 'constant.php');
include_once($baseDir . DIRECTORY_SEPARATOR . 'TimeAttendanceService.php');

$logFile = 'LogSyncTALog.txt';

// 1. Ket noi MySQL HRMS theo cau hinh config.php
$selectedDatabase = !empty($DefaultCompany) ? $DefaultCompany : 'trim';
$mysqlHost = !empty($host) ? $host : '127.0.0.1';
$mysqlUser = isset($dbuser) ? $dbuser : 'root';
$mysqlPass = isset($dbpassword) ? $dbpassword : '';
$mysqlPort = !empty($dbport) ? (int)$dbport : 3306;

$db = @mysqli_connect($mysqlHost, $mysqlUser, $mysqlPass, $selectedDatabase, $mysqlPort);
if (!$db) {
    $err = 'KHONG THE KET NOI MYSQL HRMS (' . $mysqlHost . ':' . $mysqlPort . '/' . $selectedDatabase . '): ' . mysqli_connect_error();
    TimeAttendanceService::writeLog('[JOB ERROR] ' . $err, $logFile);
    echo $err . PHP_EOL;
    exit(1);
}

@mysqli_query($db, "SET NAMES 'utf8'");
@mysqli_query($db, "SET SESSION sql_mode='NO_ENGINE_SUBSTITUTION'");

// 2. Dinh nghia cac ham DB_* toi thieu de TimeAttendanceService su dung doc lap tren CLI
if (!function_exists('DB_query')) {
    function DB_query($sql, &$conn, $errorMessage = '', $debugMessage = '', $transaction = false) {
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            TimeAttendanceService::writeLog('[SQL ERROR] ' . mysqli_error($conn) . ' | SQL: ' . $sql, 'LogSyncTALog.txt');
        }
        return $result;
    }
}
if (!function_exists('DB_fetch_array')) {
    function DB_fetch_array(&$resultIndex) {
        return ($resultIndex instanceof mysqli_result) ? mysqli_fetch_array($resultIndex) : null;
    }
}
if (!function_exists('DB_num_rows')) {
    function DB_num_rows(&$resultIndex) {
        return ($resultIndex instanceof mysqli_result) ? mysqli_num_rows($resultIndex) : 0;
    }
}
if (!function_exists('DB_free_result')) {
    function DB_free_result(&$resultIndex) {
        if ($resultIndex instanceof mysqli_result) {
            mysqli_free_result($resultIndex);
        }
    }
}
if (!function_exists('DB_escape_string')) {
    function DB_escape_string($string) {
        global $db;
        return mysqli_real_escape_string($db, (string)$string);
    }
}

// 3. Doc tham so khoang ngay tu CLI (mac dinh: hom qua -> hom nay)
$today = date('Y-m-d');
$fromDate = date('Y-m-d', strtotime('-1 day'));
$toDate = $today;

$positionalDates = array();
if (isset($argv) && is_array($argv)) {
    for ($i = 1; $i < count($argv); $i++) {
        $arg = trim($argv[$i]);
        if (strpos($arg, '--from=') === 0) {
            $fromDate = substr($arg, 7);
        } elseif (strpos($arg, '--to=') === 0) {
            $toDate = substr($arg, 5);
        } elseif (strpos($arg, '--days=') === 0) {
            $days = (int)substr($arg, 7);
            if ($days < 0) {
                $days = 0;
            }
            $fromDate = date('Y-m-d', strtotime('-' . $days . ' day'));
            $toDate = $today;
        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $arg)) {
            $positionalDates[] = $arg;
        }
    }
}

if (count($positionalDates) === 1) {
    $fromDate = $positionalDates[0];
    $toDate = $positionalDates[0];
} elseif (count($positionalDates) >= 2) {
    $fromDate = $positionalDates[0];
    $toDate = $positionalDates[1];
}

// 4. Thuc thi keo log tho tu SQL Server -> MySQL tbltimerecorderlog
$startTime = microtime(true);
TimeAttendanceService::writeLog('--- BEGIN Sync TA Raw Log [' . $fromDate . ' -> ' . $toDate . '] ---', $logFile);

$result = TimeAttendanceService::syncRawLogs($fromDate, $toDate);
$elapsed = round(microtime(true) - $startTime, 2);

if (!$result['success']) {
    $errMsg = 'FAILED [' . $fromDate . ' -> ' . $toDate . '] (' . $elapsed . 's): ' . $result['message'];
    TimeAttendanceService::writeLog($errMsg, $logFile);
    echo $errMsg . PHP_EOL;
    @mysqli_close($db);
    exit(1);
}

$summary = 'DONE [' . $result['from_date'] . ' -> ' . $result['to_date'] . '] ' .
    'Driver=' . $result['driver'] . ' | ' .
    'Scanned=' . $result['scanned'] . ' | ' .
    'Inserted=' . $result['inserted'] . ' | ' .
    'Duplicate=' . $result['skipped_duplicate'] . ' | ' .
    'Unmapped=' . $result['skipped_unmapped'] . ' | ' .
    'Time=' . $elapsed . 's';

TimeAttendanceService::writeLog($summary, $logFile);
echo $summary . PHP_EOL;

@mysqli_close($db);
exit(0);
?>
