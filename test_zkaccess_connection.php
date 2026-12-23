<?php
/**
 * Test & Diagnostic Tool for Time Attendance SQL Server Database (TRIM HRMS)
 *
 * Đối chiếu từ các file cấu hình trong hệ thống (includes/UtilFunctions*.inc, ta_connect_shoji.txt) & Server thực tế:
 * 1. Windows Authentication (Mặc định hiện tại):
 *    - Không truyền UID / PWD trong $connectionInfo của sqlsrv_connect() (hoặc dùng Trusted_Connection=Yes cho ODBC/PDO).
 *    - Host: VTM-SERVER-02\SQLEXPRESS hoặc SRV-MAYCHAMCONG\SQLEXPRESS,50807 hoặc .\SQLEXPRESS
 * 2. tmp/sample_files/ta_connect_shoji.txt:
 *    - Host: SRV-MAYCHAMCONG\SQLEXPRESS,50807 | DB: ZKAccess2022 | Auth: Windows Auth (hoặc sa / $SH1M@D@$)
 *    - Query: SELECT io.[CHECKTIME], io.[CHECKTYPE], ui.[Badgenumber], io.[SN] FROM [CHECKINOUT] io
 *             LEFT JOIN [USERINFO] ui ON ui.[USERID]=io.[USERID]
 *             WHERE io.[CHECKTIME] BETWEEN '$date 00:00:00' AND '$date 23:59:50' ORDER BY io.[CHECKTIME]
 *    - Logic chiều quẹt thẻ: $direction = ($hour >= 13) ? 2 : 1;
 * 3. includes/UtilFunctions - Copy.inc (L227-L248 - Cấu hình TRIM MitaPro SQL):
 *    - Host: VTM-Server-01\SQLEXPRESS | DB: MITACOSQL1 | User: vtm_soft | Pass: Stzfq7q
 * 4. includes/UtilFunctions_bk.inc (L227-L248 - Cấu hình ZKAccess SQL):
 *    - Host: HR-APP\SQLEXPRESS | DB: ZKAccess | User: sa | Pass: $SH1M@D@$
 *
 * Hỗ trợ chạy:
 * - Qua CLI:  php test_zkaccess_connection.php [--preset=...] [--host=...] [--db=...] [--auth=windows|auto|sql] [--date=YYYY-MM-DD]
 * - Qua Web:  http://localhost/trim/test_zkaccess_connection.php?date=YYYY-MM-DD
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');
ini_set('display_errors', '1');
error_reporting(E_ALL);

$isCli = (php_sapi_name() === 'cli');

// Danh sách Preset cấu hình từ ta_connect_shoji.txt, UtilFunctions*.inc và Server thực tế
$presets = array(
    'vtm02_win' => array(
        'label' => 'VTM-SERVER-02\SQLEXPRESS (Windows Auth - HRM)',
        'host'  => 'VTM-SERVER-02\\SQLEXPRESS',
        'db'    => 'HRM',
        'auth'  => 'windows',
        'user'  => '',
        'pass'  => '',
    ),
    'vtm02_trim2025' => array(
        'label' => 'VTM-SERVER-02\SQLEXPRESS (Windows Auth - TRIM_2025)',
        'host'  => 'VTM-SERVER-02\\SQLEXPRESS',
        'db'    => 'TRIM_2025',
        'auth'  => 'windows',
        'user'  => '',
        'pass'  => '',
    ),
    'shoji_win' => array(
        'label' => 'SRV-MAYCHAMCONG\SQLEXPRESS,50807 (Windows Auth - ZKAccess2022)',
        'host'  => 'SRV-MAYCHAMCONG\\SQLEXPRESS,50807',
        'db'    => 'ZKAccess2022',
        'auth'  => 'windows',
        'user'  => '',
        'pass'  => '',
    ),
    'local_win' => array(
        'label' => '.\SQLEXPRESS (Windows Auth Localhost)',
        'host'  => '.\\SQLEXPRESS',
        'db'    => 'HRM',
        'auth'  => 'windows',
        'user'  => '',
        'pass'  => '',
    ),
    'shoji_sql' => array(
        'label' => 'SRV-MAYCHAMCONG\SQLEXPRESS,50807 (SQL Auth: sa / ZKAccess2022)',
        'host'  => 'SRV-MAYCHAMCONG\\SQLEXPRESS,50807',
        'db'    => 'ZKAccess2022',
        'auth'  => 'sql',
        'user'  => 'sa',
        'pass'  => '$SH1M@D@$',
    ),
    'vtm02_sql' => array(
        'label' => 'VTM-SERVER-02\SQLEXPRESS (SQL Auth: vtm_soft / HRM)',
        'host'  => 'VTM-SERVER-02\\SQLEXPRESS',
        'db'    => 'HRM',
        'auth'  => 'sql',
        'user'  => 'vtm_soft',
        'pass'  => 'Stzfq7q',
    ),
);

$options = array();
if ($isCli) {
    $cliOpts = getopt('', array('preset::', 'host::', 'db::', 'auth::', 'user::', 'pass::', 'month::', 'date::', 'limit::', 'driver::', 'format::', 'inspect_db::', 'inspect_table::', 'scan_all::', 'help'));
    if (isset($cliOpts['help'])) {
        echo "Sử dụng:\n";
        echo "  php test_zkaccess_connection.php [tùy chọn]\n\n";
        echo "Tùy chọn:\n";
        echo "  --preset=NAME               Chọn cấu hình mẫu: vtm02_win, vtm02_trim2025, shoji_win, local_win, shoji_sql, vtm02_sql\n";
        echo "  --host=HOST\\INSTANCE[,PORT] Host SQL Server (mặc định: VTM-SERVER-02\\SQLEXPRESS)\n";
        echo "  --db=DBNAME                 Tên cơ sở dữ liệu (mặc định: HRM, tự động quét toàn bộ các DB trên server)\n";
        echo "  --inspect_db=DBNAME         Database cần soi sâu data thô (mặc định: TT99_FA12_TRIM)\n";
        echo "  --inspect_table=TABLENAME   Bảng cần soi sâu data thô (mặc định: PhLog)\n";
        echo "  --auth=windows|auto|sql     Chế độ xác thực (mặc định: windows - Windows Authentication)\n";
        echo "  --user=USERNAME             Tài khoản SQL Server (khi dùng --auth=sql hoặc auto)\n";
        echo "  --pass=PASSWORD             Mật khẩu SQL Server (khi dùng --auth=sql hoặc auto)\n";
        echo "  --month=YYYY-MM             Tháng cần quét tìm record log trên toàn bộ các DB (mặc định: 2026-10)\n";
        echo "  --date=YYYY-MM-DD           Lọc riêng 1 ngày cụ thể (tùy chọn, bỏ trống để lấy toàn bộ tháng --month)\n";
        echo "  --limit=N                   Giới hạn số dòng hiển thị (mặc định: 200)\n";
        echo "  --driver=DRIVER             Chỉ định driver: auto, sqlsrv, pdo_sqlsrv, pdo_odbc, odbc, pdo_dblib, dotnet_sqlclient\n";
        echo "  --format=json|text          Định dạng kết xuất (mặc định: text)\n";
        exit(0);
    }
    $options = $cliOpts;
} else {
    $options = $_GET;
}

$selectedPreset = !empty($options['preset']) && isset($presets[$options['preset']]) ? $options['preset'] : '';
if ($selectedPreset !== '') {
    $p = $presets[$selectedPreset];
    $defaultHost = $p['host'];
    $defaultDb   = $p['db'];
    $defaultAuth = $p['auth'];
    $defaultUser = $p['user'];
    $defaultPass = $p['pass'];
} else {
    // Mặc định sử dụng Windows Authentication (không cần UID/PWD)
    $defaultHost = 'VTM-SERVER-02\\SQLEXPRESS';
    $defaultDb   = 'TT99_FA12_TRIM';
    $defaultAuth = 'windows';
    $defaultUser = '';
    $defaultPass = '';
}

$dbHost       = isset($options['host']) && $options['host'] !== '' ? trim($options['host']) : $defaultHost;
$dbName       = isset($options['db']) && $options['db'] !== '' ? trim($options['db']) : $defaultDb;
$inspectDb    = isset($options['inspect_db']) && $options['inspect_db'] !== '' ? trim($options['inspect_db']) : 'TT99_FA12_TRIM';
$inspectTable = isset($options['inspect_table']) && $options['inspect_table'] !== '' ? trim($options['inspect_table']) : 'PhLog';
$authMode     = isset($options['auth']) && $options['auth'] !== '' ? strtolower(trim($options['auth'])) : $defaultAuth;
$dbUser       = isset($options['user']) && $options['user'] !== '' ? trim($options['user']) : $defaultUser;
$dbPass       = isset($options['pass']) && $options['pass'] !== '' ? $options['pass'] : $defaultPass;
$scanMonth    = isset($options['month']) && preg_match('/^\d{4}-\d{2}$/', trim($options['month'])) ? trim($options['month']) : '2026-10';
$scanDate     = isset($options['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($options['date'])) ? trim($options['date']) : '';
$limit        = !empty($options['limit']) ? (int)$options['limit'] : 200;
$reqDriver    = !empty($options['driver']) ? strtolower(trim($options['driver'])) : 'auto';
$format       = !empty($options['format']) ? strtolower(trim($options['format'])) : ($isCli ? 'text' : 'html');

// Tính khoảng thời gian bắt đầu và kết thúc của tháng cần quét (mặc định: 2026-11 -> 2026-11-01 00:00:00 đến 2026-12-01 00:00:00)
$monthParts = explode('-', $scanMonth);
$mYear  = (int)$monthParts[0];
$mMonth = (int)$monthParts[1];
$monthStartStr    = sprintf('%04d-%02d-01 00:00:00', $mYear, $mMonth);
$monthStartIso    = sprintf('%04d-%02d-01T00:00:00', $mYear, $mMonth);
$nextMonthYear    = ($mMonth === 12) ? ($mYear + 1) : $mYear;
$nextMonthNum     = ($mMonth === 12) ? 1 : ($mMonth + 1);
$nextMonthStartIso = sprintf('%04d-%02d-01T00:00:00', $nextMonthYear, $nextMonthNum);
$lastDayOfMonth   = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $mYear, $mMonth)));
$monthEndStr      = $lastDayOfMonth . ' 23:59:59';

// Nếu người dùng truyền cụ thể --date=YYYY-MM-DD thì lọc theo ngày đó, ngược lại lọc cả tháng $scanMonth (11/2026)
if ($scanDate !== '') {
    $rangeStartIso = $scanDate . 'T00:00:00';
    $rangeEndIso   = date('Y-m-d', strtotime($scanDate . ' +1 day')) . 'T00:00:00';
    $rangeLabel    = "Ngày $scanDate";
} else {
    $rangeStartIso = $monthStartIso;
    $rangeEndIso   = $nextMonthStartIso;
    $rangeLabel    = "Tháng " . sprintf('%02d/%04d', $mMonth, $mYear) . " ($monthStartStr -> $monthEndStr)";
}

// Tách host, instance và port (chỉ dùng port cố định nếu chuỗi host có dấu phẩy ",PORT")
$serverHostPart = $dbHost;
$explicitPort = null;
$serverInstancePart = '';

if (strpos($dbHost, ',') !== false) {
    list($srvPart, $portPart) = explode(',', $dbHost, 2);
    $serverHostPart = trim($srvPart);
    $explicitPort = (int)trim($portPart);
}
if (strpos($serverHostPart, '\\') !== false) {
    list($hostOnly, $instanceOnly) = explode('\\', $serverHostPart, 2);
    $serverOnlyName = trim($hostOnly);
    $serverInstancePart = trim($instanceOnly);
} else {
    $serverOnlyName = $serverHostPart;
}

if ($serverOnlyName === '.' || strtolower($serverOnlyName) === '(local)') {
    $resolveHostName = '127.0.0.1';
} else {
    $resolveHostName = $serverOnlyName;
}

/**
 * Truy vấn SQL Server Browser (UDP 1434) để tìm Dynamic TCP Port của Named Instance (VD: SQLEXPRESS)
 */
function querySqlBrowserPort($ip, $instanceName) {
    if (empty($instanceName) || !function_exists('stream_socket_client')) {
        return null;
    }
    $errno = 0;
    $errstr = '';
    $sock = @stream_socket_client("udp://{$ip}:1434", $errno, $errstr, 1.5);
    if (!$sock) {
        return null;
    }
    stream_set_timeout($sock, 1, 500000);
    // CLNT_UCAST_INST (0x04) + instance name
    $packet = "\x04" . $instanceName . "\x00";
    @fwrite($sock, $packet);
    $resp = @fread($sock, 4096);
    @fclose($sock);
    if (!empty($resp) && preg_match('/;tcp;(\d+);/i', $resp, $m)) {
        return (int)$m[1];
    }
    return null;
}

// 1. Kiểm tra môi trường PHP, php.ini, thư mục ext/ và các driver khả dụng
$isWindowsOs = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
$phpIniPath  = function_exists('php_ini_loaded_file') ? (string)php_ini_loaded_file() : '';
$extDirRaw   = ini_get('extension_dir');
$phpRootDir  = $phpIniPath !== '' ? dirname($phpIniPath) : dirname(PHP_BINARY);
$extDirPath  = $extDirRaw;
if ($extDirRaw && ! is_dir($extDirRaw) && is_dir($phpRootDir . DIRECTORY_SEPARATOR . $extDirRaw)) {
    $extDirPath = $phpRootDir . DIRECTORY_SEPARATOR . $extDirRaw;
}

$foundExtDlls = array();
if ($extDirPath && is_dir($extDirPath)) {
    foreach (array('php_sqlsrv.dll', 'php_pdo_sqlsrv.dll', 'php_odbc.dll', 'php_pdo_odbc.dll', 'php_com_dotnet.dll') as $dllName) {
        if (file_exists($extDirPath . DIRECTORY_SEPARATOR . $dllName)) {
            $foundExtDlls[] = $dllName;
        }
    }
    // Quét thêm các file php_sqlsrv_*.dll theo tên phiên bản (VD: php_sqlsrv_83_ts_x64.dll)
    $globSqlsrv = @glob($extDirPath . DIRECTORY_SEPARATOR . 'php_*sqlsrv*.dll');
    if (is_array($globSqlsrv)) {
        foreach ($globSqlsrv as $gFile) {
            $bn = basename($gFile);
            if (!in_array($bn, $foundExtDlls)) {
                $foundExtDlls[] = $bn;
            }
        }
    }
}

// Hỗ trợ bật nhanh extension=odbc và extension=pdo_odbc trong php.ini nếu người dùng bấm nút (?enable_odbc=1)
$iniUpdateStatus = null;
if (!empty($options['enable_odbc']) && $phpIniPath !== '' && is_writable($phpIniPath)) {
    $iniContent = @file_get_contents($phpIniPath);
    if ($iniContent !== false) {
        @copy($phpIniPath, $phpIniPath . '.bak_trim');
        $modified = false;
        foreach (array('odbc', 'pdo_odbc') as $extName) {
            if (preg_match('/^\s*;\s*extension\s*=\s*(php_)?' . preg_quote($extName, '/') . '(\.dll)?\b/mi', $iniContent)) {
                $iniContent = preg_replace(
                    '/^\s*;\s*(extension\s*=\s*(?:php_)?' . preg_quote($extName, '/') . '(?:\.dll)?\b)/mi',
                    '$1',
                    $iniContent
                );
                $modified = true;
            } elseif (!preg_match('/^\s*extension\s*=\s*(php_)?' . preg_quote($extName, '/') . '(\.dll)?\b/mi', $iniContent)) {
                $iniContent .= "\r\nextension=" . $extName . "\r\n";
                $modified = true;
            }
        }
        if ($modified && @file_put_contents($phpIniPath, $iniContent) !== false) {
            $iniUpdateStatus = "Đã bật extension=odbc và extension=pdo_odbc trong $phpIniPath. Hãy Reload/Restart Apache (Laragon) để PHP nạp driver gốc.";
        } else {
            $iniUpdateStatus = "Các extension odbc/pdo_odbc đã được bật sẵn trong $phpIniPath (cần Reload Apache).";
        }
    }
}

$processUser = '';
if ($isWindowsOs && function_exists('shell_exec')) {
    $processUser = trim((string)@shell_exec('whoami 2>NUL'));
}
if ($processUser === '') {
    $processUser = getenv('USERDOMAIN') ? (getenv('USERDOMAIN') . '\\' . getenv('USERNAME')) : (string)getenv('USERNAME');
}

$drivers = array(
    'sqlsrv'           => function_exists('sqlsrv_connect'),
    'pdo_sqlsrv'       => extension_loaded('pdo_sqlsrv') && in_array('sqlsrv', PDO::getAvailableDrivers()),
    'pdo_odbc'         => extension_loaded('pdo_odbc') && in_array('odbc', PDO::getAvailableDrivers()),
    'odbc'             => function_exists('odbc_connect'),
    'pdo_dblib'        => extension_loaded('pdo_dblib') && in_array('dblib', PDO::getAvailableDrivers()),
    'dotnet_sqlclient' => $isWindowsOs && function_exists('proc_open'),
);

// 2. Chẩn đoán kết nối mạng (DNS + SQL Browser UDP 1434 + TCP Socket)
$dnsIp = @gethostbyname($resolveHostName);
$dnsResolved = ($dnsIp !== $resolveHostName) || filter_var($resolveHostName, FILTER_VALIDATE_IP) !== false;
$targetIp = $dnsResolved ? $dnsIp : $resolveHostName;

$browserDiscoveredPort = null;
if ($dnsResolved && $explicitPort === null && !empty($serverInstancePart)) {
    $browserDiscoveredPort = querySqlBrowserPort($targetIp, $serverInstancePart);
}

$testPort = $explicitPort !== null ? $explicitPort : ($browserDiscoveredPort !== null ? $browserDiscoveredPort : 1433);
$socketConnected = false;
$socketErrorMsg = '';
$socketErrNo = 0;

if ($dnsResolved) {
    $fp = @fsockopen($targetIp, $testPort, $socketErrNo, $socketErrorMsg, 2.5);
    if ($fp) {
        $socketConnected = true;
        fclose($fp);
    } else {
        if ($explicitPort === null && !empty($serverInstancePart) && $browserDiscoveredPort === null) {
            $socketErrorMsg = "Cổng mặc định 1433 không mở (Named Instance '$serverInstancePart' có thể dùng Dynamic Port hoặc Shared Memory/Named Pipes). Hệ thống vẫn tiếp tục thử kết nối qua Driver SQL.";
        }
    }
} else {
    $socketErrorMsg = "Không thể phân giải tên máy chủ '$serverOnlyName' sang IP.";
}

$diagnostics = array(
    'timestamp'         => date('Y-m-d H:i:s'),
    'php_version'       => PHP_VERSION,
    'os'                => PHP_OS,
    'current_os_user'   => function_exists('get_current_user') ? get_current_user() : '',
    'process_user'      => $processUser,
    'php_env'           => array(
        'php_ini'        => $phpIniPath,
        'extension_dir'  => $extDirPath,
        'ext_dlls_found' => $foundExtDlls,
        'ini_update_msg' => $iniUpdateStatus,
    ),
    'target'            => array(
        'raw_host'   => $dbHost,
        'hostname'   => $serverOnlyName,
        'instance'   => $serverInstancePart,
        'port'       => $explicitPort,
        'database'   => $dbName,
        'auth_mode'  => $authMode,
        'username'   => $dbUser,
    ),
    'available_drivers' => $drivers,
    'network_test'      => array(
        'dns_resolved'          => $dnsResolved,
        'resolved_ip'           => $dnsIp,
        'sql_browser_port'      => $browserDiscoveredPort,
        'tested_tcp_port'       => $testPort,
        'socket_connected'      => $socketConnected,
        'error'                 => $socketErrorMsg,
    ),
    'connection_test'   => array(),
);

/**
 * Cầu nối .NET System.Data.SqlClient.SqlConnection tích hợp sẵn trên Windows (qua PowerShell persistent pipe)
 * Hoạt động ngay lập tức trên mọi máy chủ Windows (WINNT) kể cả khi PHP chưa bật extension sqlsrv / odbc!
 */
class DotNetSqlClientBridge {
    private $proc = null;
    private $pipes = array();
    private $connectedDb = '';
    private $authLabel = '';
    private $serverSource = '';

    /**
     * Thử kết nối danh sách ứng viên trong 1 tiến trình PowerShell duy nhất
     */
    public static function connectCandidates($candidates, &$errorsOut) {
        $psScript = <<<'POWERSHELL'
[Console]::InputEncoding = [System.Text.Encoding]::UTF8
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
$ErrorActionPreference = 'Stop'
$initLine = [Console]::In.ReadLine()
if ([string]::IsNullOrEmpty($initLine)) { exit 1 }
$initData = $initLine | ConvertFrom-Json
$conn = $null
$errs = @{}
$won = $null
$badServers = @{}
$badLogins = @{}
foreach ($cand in $initData.candidates) {
    if ($badServers.ContainsKey($cand.srv_id)) { continue }
    $loginKey = "$($cand.srv_id)|$($cand.auth_label)"
    if ($badLogins.ContainsKey($loginKey)) { continue }
    try {
        $c = New-Object System.Data.SqlClient.SqlConnection($cand.conn_str)
        $c.Open()
        $conn = $c
        $won = $cand
        break
    } catch {
        $msg = $_.Exception.Message
        $errs[$cand.key] = $msg
        if ($msg -match 'network-related|Server is not found|timeout') {
            $badServers[$cand.srv_id] = $true
        } elseif ($cand.db -eq 'master' -and $msg -match 'Login failed for user') {
            $badLogins[$loginKey] = $true
        }
    }
}
if ($conn -eq $null) {
    $out = @{ ok = $false; errors = $errs } | ConvertTo-Json -Compress -Depth 5
    [Console]::Out.WriteLine($out)
    [Console]::Out.Flush()
    exit 0
}
$okOut = @{
    ok = $true
    db = $conn.Database
    server = $conn.DataSource
    auth_label = $won.auth_label
    key = $won.key
    errors = $errs
} | ConvertTo-Json -Compress -Depth 5
[Console]::Out.WriteLine($okOut)
[Console]::Out.Flush()

while (($line = [Console]::In.ReadLine()) -ne $null) {
    if ($line -eq '__EXIT__') { break }
    try {
        $req = $line | ConvertFrom-Json
        $cmd = $conn.CreateCommand()
        $cmd.CommandText = $req.sql
        $cmd.CommandTimeout = 15
        $reader = $cmd.ExecuteReader()
        $rows = New-Object System.Collections.ArrayList
        $fieldCount = $reader.FieldCount
        while ($reader.Read()) {
            $obj = [ordered]@{}
            for ($i = 0; $i -lt $fieldCount; $i++) {
                $colName = $reader.GetName($i)
                if ([string]::IsNullOrEmpty($colName)) { $colName = "col_$i" }
                if ($reader.IsDBNull($i)) {
                    $obj[$colName] = $null
                } else {
                    $val = $reader.GetValue($i)
                    if ($val -is [DateTime]) {
                        $obj[$colName] = $val.ToString('yyyy-MM-dd HH:mm:ss')
                    } elseif ($val -is [byte[]]) {
                        $obj[$colName] = [Convert]::ToBase64String($val)
                    } else {
                        $obj[$colName] = $val
                    }
                }
            }
            [void]$rows.Add($obj)
        }
        $reader.Close()
        $res = @{ ok = $true; count = $rows.Count; rows = @($rows) } | ConvertTo-Json -Compress -Depth 6
        [Console]::Out.WriteLine($res)
        [Console]::Out.Flush()
    } catch {
        $err = @{ ok = $false; error = $_.Exception.Message } | ConvertTo-Json -Compress
        [Console]::Out.WriteLine($err)
        [Console]::Out.Flush()
    }
}
try { $conn.Close() } catch {}
POWERSHELL;

        $utf16 = function_exists('mb_convert_encoding')
            ? mb_convert_encoding($psScript, 'UTF-16LE', 'UTF-8')
            : iconv('UTF-8', 'UTF-16LE', $psScript);
        $encodedCmd = base64_encode($utf16);
        $cmd = 'powershell -NoProfile -NonInteractive -ExecutionPolicy Bypass -EncodedCommand ' . $encodedCmd;

        $descriptors = array(
            0 => array('pipe', 'r'),
            1 => array('pipe', 'w'),
            2 => array('pipe', 'w'),
        );
        $pipes = array();
        $proc = @proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($proc)) {
            $errorsOut['dotnet_sqlclient'] = 'Không thể khởi chạy tiến trình PowerShell .NET SqlClient';
            return null;
        }

        $initPayload = json_encode(array('candidates' => $candidates), JSON_UNESCAPED_UNICODE) . "\n";
        @fwrite($pipes[0], $initPayload);
        @fflush($pipes[0]);

        $firstLine = @fgets($pipes[1]);
        if ($firstLine === false || trim($firstLine) === '') {
            $stderr = @stream_get_contents($pipes[2]);
            @fclose($pipes[0]); @fclose($pipes[1]); @fclose($pipes[2]);
            @proc_close($proc);
            $errorsOut['dotnet_sqlclient'] = 'PowerShell không phản hồi: ' . trim((string)$stderr);
            return null;
        }

        $resp = @json_decode(trim($firstLine), true);
        if (!is_array($resp)) {
            @fclose($pipes[0]); @fclose($pipes[1]); @fclose($pipes[2]);
            @proc_close($proc);
            $errorsOut['dotnet_sqlclient'] = 'Phản hồi JSON không hợp lệ: ' . trim($firstLine);
            return null;
        }

        if (!empty($resp['errors']) && is_array($resp['errors'])) {
            foreach ($resp['errors'] as $k => $v) {
                $errorsOut[$k] = $v;
            }
        }

        if (empty($resp['ok'])) {
            @fclose($pipes[0]); @fclose($pipes[1]); @fclose($pipes[2]);
            @proc_close($proc);
            return null;
        }

        $bridge = new self();
        $bridge->proc = $proc;
        $bridge->pipes = $pipes;
        $bridge->connectedDb = isset($resp['db']) ? (string)$resp['db'] : '';
        $bridge->authLabel = isset($resp['auth_label']) ? (string)$resp['auth_label'] : '';
        $bridge->serverSource = isset($resp['server']) ? (string)$resp['server'] : '';
        return $bridge;
    }

    public function getConnectedDb() { return $this->connectedDb; }
    public function getAuthLabel() { return $this->authLabel; }
    public function getServerSource() { return $this->serverSource; }

    public function query($sql) {
        if (!is_resource($this->proc)) {
            throw new Exception('Kết nối DotNetSqlClient đã đóng');
        }
        $payload = json_encode(array('sql' => $sql), JSON_UNESCAPED_UNICODE) . "\n";
        @fwrite($this->pipes[0], $payload);
        @fflush($this->pipes[0]);

        $line = @fgets($this->pipes[1]);
        if ($line === false) {
            throw new Exception('Mất kết nối pipe tới PowerShell SqlClient');
        }
        $resp = @json_decode(trim($line), true);
        if (!is_array($resp)) {
            throw new Exception('Lỗi giải mã kết quả truy vấn: ' . trim($line));
        }
        if (empty($resp['ok'])) {
            throw new Exception(isset($resp['error']) ? $resp['error'] : 'Lỗi truy vấn SQL');
        }
        $rows = isset($resp['rows']) && is_array($resp['rows']) ? $resp['rows'] : array();
        if (!empty($rows) && !isset($rows[0])) {
            $rows = array($rows);
        }
        return $rows;
    }

    public function __destruct() {
        if (is_resource($this->proc)) {
            @fwrite($this->pipes[0], "__EXIT__\n");
            @fflush($this->pipes[0]);
            @fclose($this->pipes[0]);
            @fclose($this->pipes[1]);
            @fclose($this->pipes[2]);
            @proc_close($this->proc);
            $this->proc = null;
        }
    }
}

/**
 * Class đóng gói truy vấn đồng nhất cho cả sqlsrv, pdo_*, odbc_*, và dotnet_sqlclient
 */
class TimeAttendanceDBWrapper {
    private $conn = null;
    private $driver = '';
    private $authUsed = '';
    private $connectedDb = '';

    public function __construct($conn, $driver, $authUsed, $connectedDb) {
        $this->conn = $conn;
        $this->driver = $driver;
        $this->authUsed = $authUsed;
        $this->connectedDb = $connectedDb;
    }

    public function getDriver() {
        return $this->driver;
    }

    public function getAuthUsed() {
        return $this->authUsed;
    }

    public function getConnectedDb() {
        return $this->connectedDb;
    }

    public function query($sql, $params = array()) {
        if ($this->driver === 'sqlsrv') {
            $paramValues = array();
            if (!empty($params)) {
                $convertedSql = preg_replace_callback('/:([a-zA-Z0-9_]+)/', function($m) use ($params, &$paramValues) {
                    $paramValues[] = isset($params[$m[1]]) ? $params[$m[1]] : null;
                    return '?';
                }, $sql);
                $stmt = @sqlsrv_query($this->conn, $convertedSql, $paramValues);
            } else {
                $stmt = @sqlsrv_query($this->conn, $sql);
            }

            if ($stmt === false) {
                $err = sqlsrv_errors();
                $msg = is_array($err) && !empty($err[0]['message']) ? $err[0]['message'] : 'Lỗi truy vấn sqlsrv_query';
                throw new Exception($msg);
            }

            $rows = array();
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $rows[] = $row;
            }
            sqlsrv_free_stmt($stmt);
            return $rows;
        } elseif ($this->conn instanceof DotNetSqlClientBridge) {
            $finalSql = $sql;
            if (!empty($params)) {
                $finalSql = preg_replace_callback('/:([a-zA-Z0-9_]+)/', function($m) use ($params) {
                    $val = isset($params[$m[1]]) ? $params[$m[1]] : '';
                    return "'" . str_replace("'", "''", (string)$val) . "'";
                }, $sql);
            }
            return $this->conn->query($finalSql);
        } elseif (strpos($this->driver, 'odbc_native') === 0) {
            $finalSql = $sql;
            if (!empty($params)) {
                $finalSql = preg_replace_callback('/:([a-zA-Z0-9_]+)/', function($m) use ($params) {
                    $val = isset($params[$m[1]]) ? $params[$m[1]] : '';
                    return "'" . str_replace("'", "''", (string)$val) . "'";
                }, $sql);
            }
            $res = @odbc_exec($this->conn, $finalSql);
            if (!$res) {
                throw new Exception(odbc_errormsg($this->conn));
            }
            $rows = array();
            while ($row = odbc_fetch_array($res)) {
                $rows[] = $row;
            }
            return $rows;
        } else {
            // PDO
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

// 3. Xây dựng danh sách phương thức xác thực cần thử
$authAttempts = array();
if ($authMode === 'sql') {
    $authAttempts[] = array('type' => 'sql', 'label' => "SQL Auth ($dbUser)", 'user' => $dbUser, 'pass' => $dbPass);
} else {
    // 1. Ưu tiên thử Windows Authentication trước (Integrated Security / SSPI)
    $authAttempts[] = array('type' => 'windows', 'label' => 'Windows Authentication (Integrated SSPI / Trusted_Connection)', 'user' => '', 'pass' => '');
    // 2. Dự phòng nếu Windows Auth của tiến trình Apache chưa được cấp quyền Login trong SQL Server:
    // Tự động thử tiếp SQL Auth (vtm_soft và sa) để lấy bằng được kết nối và danh sách Database!
    if (!empty($dbUser)) {
        $authAttempts[] = array('type' => 'sql', 'label' => "SQL Auth ($dbUser)", 'user' => $dbUser, 'pass' => $dbPass);
    }
    if (strtolower($dbUser) !== 'vtm_soft') {
        $authAttempts[] = array('type' => 'sql', 'label' => 'SQL Auth (vtm_soft - UtilFunctions)', 'user' => 'vtm_soft', 'pass' => 'Stzfq7q');
    }
    if (strtolower($dbUser) !== 'sa') {
        $authAttempts[] = array('type' => 'sql', 'label' => 'SQL Auth (sa - ta_connect_shoji.txt)', 'user' => 'sa', 'pass' => '$SH1M@D@$');
    }
}

// Xây dựng danh sách Database cần thử (bao gồm đủ 5 DB trên VTM-SERVER-02\SQLEXPRESS: FA11_2022, HDDT_FA11, HRM, TRIM_2025, TT99_FA12_TRIM):
$dbTargets = array_values(array_unique(array_filter(array(
    $dbName,
    'HRM',
    'TRIM_2025',
    'FA11_2022',
    'HDDT_FA11',
    'TT99_FA12_TRIM',
    'master',
    'ZKAccess2022',
    'MITACOSQL1',
    'ZKAccess',
))));

// Danh sách các driver sẽ thử theo thứ tự
$tryDrivers = array();
if ($reqDriver !== 'auto' && isset($drivers[$reqDriver])) {
    $tryDrivers[] = $reqDriver;
} else {
    if ($drivers['sqlsrv'])           $tryDrivers[] = 'sqlsrv';
    if ($drivers['pdo_sqlsrv'])       $tryDrivers[] = 'pdo_sqlsrv';
    if ($drivers['pdo_odbc'])         $tryDrivers[] = 'pdo_odbc';
    if ($drivers['odbc'])             $tryDrivers[] = 'odbc';
    if ($drivers['pdo_dblib'])        $tryDrivers[] = 'pdo_dblib';
    if ($drivers['dotnet_sqlclient']) $tryDrivers[] = 'dotnet_sqlclient';
}

$odbcDriverNames = array(
    'ODBC Driver 18 for SQL Server',
    'ODBC Driver 17 for SQL Server',
    'ODBC Driver 13 for SQL Server',
    'SQL Server Native Client 11.0',
    'SQL Server Native Client 10.0',
    'SQL Server',
);

$wrapper = null;
$activeDriver = null;
$activeAuthLabel = null;
$connErrors = array();
$missingOdbcDrivers = array();

foreach ($tryDrivers as $drv) {
    if ($wrapper !== null) break;

    if ($drv === 'dotnet_sqlclient') {
        $candidates = array();
        $serverStrings = array($dbHost);
        // Nếu đã dò được cổng động qua SQL Browser (VD: 56789), thêm địa chỉ kết nối trực tiếp qua TCP Port để dự phòng
        if ($browserDiscoveredPort !== null && $explicitPort === null) {
            $serverStrings[] = $serverOnlyName . ',' . $browserDiscoveredPort;
            if ($dnsResolved && $targetIp !== $serverOnlyName) {
                $serverStrings[] = $targetIp . ',' . $browserDiscoveredPort;
            }
        }
        $serverStrings = array_values(array_unique($serverStrings));

        foreach ($serverStrings as $srvStr) {
            foreach ($authAttempts as $auth) {
                $isWinAuth = ($auth['type'] === 'windows');
                $u = $auth['user'];
                $p = $auth['pass'];
                foreach ($dbTargets as $targetDb) {
                    if ($isWinAuth) {
                        $connStr = "Server={$srvStr};Database={$targetDb};Integrated Security=True;TrustServerCertificate=True;MultipleActiveResultSets=True;Connection Timeout=3;";
                    } else {
                        $connStr = "Server={$srvStr};Database={$targetDb};User ID={$u};Password={$p};TrustServerCertificate=True;MultipleActiveResultSets=True;Connection Timeout=3;";
                    }
                    $candidates[] = array(
                        'key'        => "dotnet_sqlclient ({$srvStr}) [{$auth['label']} -> DB:{$targetDb}]",
                        'srv_id'     => $srvStr,
                        'auth_label' => $auth['label'],
                        'db'         => $targetDb,
                        'conn_str'   => $connStr,
                    );
                }
            }
        }

        $bridge = DotNetSqlClientBridge::connectCandidates($candidates, $connErrors);
        if ($bridge !== null) {
            $activeDriver = 'dotnet_sqlclient (.NET System.Data.SqlClient)';
            $activeAuthLabel = $bridge->getAuthLabel();
            $wrapper = new TimeAttendanceDBWrapper($bridge, $activeDriver, $activeAuthLabel, $bridge->getConnectedDb());
            break;
        }
        continue;
    }

    foreach ($authAttempts as $auth) {
        if ($wrapper !== null) break;
        $isWinAuth = ($auth['type'] === 'windows');
        $u = $auth['user'];
        $p = $auth['pass'];
        $hostUnreachableForDrv = false;

        foreach ($dbTargets as $targetDb) {
            if ($wrapper !== null || $hostUnreachableForDrv) break;
            $attemptKey = "{$drv} [{$auth['label']} -> DB:{$targetDb}]";

            try {
                if ($drv === 'sqlsrv') {
                    // Windows Authentication trong sqlsrv_connect: TUYỆT ĐỐI KHÔNG truyền UID và PWD vào $connectionInfo
                    $baseConnInfo = array(
                        "Database"                 => $targetDb,
                        "CharacterSet"             => "UTF-8",
                        "MultipleActiveResultSets" => true,
                        "LoginTimeout"             => 4,
                    );
                    if (!$isWinAuth) {
                        $baseConnInfo["UID"] = $u;
                        $baseConnInfo["PWD"] = $p;
                    }

                    // Thử lần 1: Chuẩn $connectionInfo như ta_connect_shoji.txt (tương thích mọi bản php_sqlsrv)
                    $conn = @sqlsrv_connect($dbHost, $baseConnInfo);
                    if (!$conn) {
                        // Thử lần 2: Bổ sung TrustServerCertificate=true (dành cho ODBC Driver 18+)
                        $certConnInfo = $baseConnInfo;
                        $certConnInfo["TrustServerCertificate"] = true;
                        $conn = @sqlsrv_connect($dbHost, $certConnInfo);
                    }

                    if ($conn) {
                        $wrapper = new TimeAttendanceDBWrapper($conn, 'sqlsrv', $auth['label'], $targetDb);
                        $activeDriver = 'sqlsrv';
                        $activeAuthLabel = $auth['label'];
                        break;
                    } else {
                        $err = sqlsrv_errors();
                        $errMsg = is_array($err) && !empty($err[0]['message']) ? $err[0]['message'] : 'sqlsrv_connect failed';
                        $connErrors[$attemptKey] = $errMsg;
                        if (stripos($errMsg, 'network-related') !== false || stripos($errMsg, 'Login timeout') !== false || stripos($errMsg, 'Server is not found') !== false) {
                            $hostUnreachableForDrv = true;
                        }
                    }
                } elseif ($drv === 'pdo_sqlsrv') {
                    // Windows Authentication trong PDO_SQLSRV: truyền username = null, password = null
                    $dsn = "sqlsrv:Server=$dbHost;Database=$targetDb;MultipleActiveResultSets=true;TrustServerCertificate=1";
                    $pdoUser = $isWinAuth ? null : $u;
                    $pdoPass = $isWinAuth ? null : $p;
                    $pdo = new PDO($dsn, $pdoUser, $pdoPass, array(
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 4,
                    ));
                    $wrapper = new TimeAttendanceDBWrapper($pdo, 'pdo_sqlsrv', $auth['label'], $targetDb);
                    $activeDriver = 'pdo_sqlsrv';
                    $activeAuthLabel = $auth['label'];
                    break;
                } elseif ($drv === 'pdo_odbc') {
                    foreach ($odbcDriverNames as $odbcName) {
                        if (isset($missingOdbcDrivers[$odbcName])) continue;
                        try {
                            $authPart = $isWinAuth ? "Trusted_Connection=Yes;" : "Uid={$u};Pwd={$p};";
                            $dsn = "odbc:Driver={" . $odbcName . "};Server=" . $dbHost . ";Database=" . $targetDb . ";" . $authPart . "TrustServerCertificate=yes;MultipleActiveResultSets=true;";
                            $pdo = new PDO($dsn, $isWinAuth ? '' : $u, $isWinAuth ? '' : $p, array(
                                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                                PDO::ATTR_TIMEOUT => 4,
                            ));
                            $wrapper = new TimeAttendanceDBWrapper($pdo, "pdo_odbc ($odbcName)", $auth['label'], $targetDb);
                            $activeDriver = "pdo_odbc ($odbcName)";
                            $activeAuthLabel = $auth['label'];
                            break;
                        } catch (Exception $eOdbc) {
                            $msg = $eOdbc->getMessage();
                            if (stripos($msg, "Can't open lib") !== false || stripos($msg, 'Data source name not found') !== false) {
                                $missingOdbcDrivers[$odbcName] = true;
                                $connErrors["odbc_driver ($odbcName)"] = "Driver chưa được cài đặt trên máy";
                            } else {
                                $connErrors["pdo_odbc ($odbcName) [{$auth['label']} -> $targetDb]"] = $msg;
                            }
                        }
                    }
                } elseif ($drv === 'odbc') {
                    foreach ($odbcDriverNames as $odbcName) {
                        if (isset($missingOdbcDrivers[$odbcName])) continue;
                        $authPart = $isWinAuth ? "Trusted_Connection=Yes;" : "Uid={$u};Pwd={$p};";
                        $dsn = "Driver={" . $odbcName . "};Server=" . $dbHost . ";Database=" . $targetDb . ";" . $authPart . "TrustServerCertificate=yes;";
                        $conn = @odbc_connect($dsn, $isWinAuth ? '' : $u, $isWinAuth ? '' : $p);
                        if ($conn) {
                            $wrapper = new TimeAttendanceDBWrapper($conn, "odbc_native ($odbcName)", $auth['label'], $targetDb);
                            $activeDriver = "odbc_native ($odbcName)";
                            $activeAuthLabel = $auth['label'];
                            break;
                        } else {
                            $errMsg = @odbc_errormsg();
                            if (!empty($errMsg)) {
                                if (stripos($errMsg, "Can't open lib") !== false || stripos($errMsg, 'Data source name not found') !== false) {
                                    $missingOdbcDrivers[$odbcName] = true;
                                    $connErrors["odbc_driver ($odbcName)"] = "Driver chưa được cài đặt trên máy";
                                } else {
                                    $connErrors["odbc ($odbcName) [{$auth['label']} -> $targetDb]"] = $errMsg;
                                }
                            }
                        }
                    }
                } elseif ($drv === 'pdo_dblib') {
                    if ($isWinAuth) continue;
                    $dblibPort = $explicitPort !== null ? $explicitPort : ($browserDiscoveredPort !== null ? $browserDiscoveredPort : 1433);
                    $dblibHost = $resolveHostName . ':' . $dblibPort;
                    $dsn = "dblib:host=$dblibHost;dbname=$targetDb;charset=UTF-8";
                    $pdo = new PDO($dsn, $u, $p, array(
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 4,
                    ));
                    $wrapper = new TimeAttendanceDBWrapper($pdo, 'pdo_dblib', $auth['label'], $targetDb);
                    $activeDriver = 'pdo_dblib';
                    $activeAuthLabel = $auth['label'];
                    break;
                }
            } catch (Exception $ex) {
                $errMsg = $ex->getMessage();
                $connErrors[$attemptKey] = $errMsg;
                if (stripos($errMsg, 'network-related') !== false || stripos($errMsg, 'Login timeout') !== false || stripos($errMsg, 'Unable to connect') !== false) {
                    $hostUnreachableForDrv = true;
                }
            }
        }
    }
}

$diagnostics['connection_test'] = array(
    'connected'     => ($wrapper !== null),
    'active_driver' => $activeDriver,
    'active_auth'   => $activeAuthLabel,
    'connected_db'  => $wrapper !== null ? $wrapper->getConnectedDb() : null,
    'attempt_order' => $tryDrivers,
    'errors'        => $connErrors,
);

/**
 * Chuẩn hóa giá trị DateTime trả về từ các driver SQL Server
 */
function formatSqlVal($val) {
    if ($val instanceof DateTimeInterface || (is_object($val) && method_exists($val, 'format'))) {
        return $val->format('Y-m-d H:i:s');
    }
    return $val;
}

/**
 * Kiểm tra tên bảng hoặc tên cột có liên quan tới chấm công / log thời gian hay không
 */
function isAttendanceCandidate($tableName, $colName) {
    $t = strtoupper($tableName);
    $c = strtoupper($colName);
    $tableKeywords = array(
        'CHECKINOUT', 'CHECK', 'INOUT', 'CHAMCONG', 'CHAM_CONG', 'CONG',
        'ATTLOG', 'ATT_', 'TIMELOG', 'TIMERECORDER', 'LOG', 'SWIPE',
        'ICLOCK', 'TRANSACTION', 'MCC', 'GIOCHAM', 'DULIEU', ' ROASTER', 'CA'
    );
    foreach ($tableKeywords as $kw) {
        if (strpos($t, trim($kw)) !== false) {
            return true;
        }
    }
    $colKeywords = array(
        'CHECKTIME', 'GIOCHAM', 'NGAYCHAM', 'GIOVAO', 'GIORA', 'ATDATETIME',
        'TIMESTR', 'PUNCH', 'SWIPE', 'ATT_TIME', 'LOGTIME', 'CHECK_TIME'
    );
    foreach ($colKeywords as $ckw) {
        if (strpos($c, $ckw) !== false) {
            return true;
        }
    }
    return false;
}

// 4. Nếu kết nối thành công, quét qua TẤT CẢ các Databases trên Server để tìm bảng chấm công & record log của tháng 11/2026 ($scanMonth)
$serverInfo = array();
$serverDatabases = array();
$multiDbScan = array();       // Kết quả quét chi tiết từng DB
$matchedMonthLogs = array();  // Toàn bộ các bản ghi log của tháng 11/2026 (hoặc $scanDate) gộp từ các DB
$totalMonthMatched = 0;       // Tổng số bản ghi tháng 11/2026 tìm thấy trên toàn server
$latestLogs = array();        // 15 bản ghi mới nhất từ bảng chấm công chính nếu tháng 11/2026 chưa có
$detectedSchema = 'unknown';

if ($wrapper !== null) {
    try {
        // 4.1. Thông tin phiên bản SQL Server & User đăng nhập thực tế trên SQL Server
        $verRows = $wrapper->query("SELECT @@VERSION AS [version], @@SERVERNAME AS [server_name], DB_NAME() AS [database], SYSTEM_USER AS [system_user], CURRENT_TIMESTAMP AS [server_time]");
        if (!empty($verRows)) {
            $serverInfo = $verRows[0];
            $serverInfo['server_time'] = formatSqlVal(isset($serverInfo['server_time']) ? $serverInfo['server_time'] : '');
        }

        // 4.2. Lấy danh sách toàn bộ User Databases trên SQL Server (FA11_2022, HDDT_FA11, HRM, TRIM_2025, TT99_FA12_TRIM, ...)
        try {
            $dbRows = $wrapper->query("SELECT name FROM sys.databases WHERE database_id > 4 AND state = 0 ORDER BY name");
            foreach ($dbRows as $dr) {
                if (!empty($dr['name'])) {
                    $serverDatabases[] = $dr['name'];
                }
            }
        } catch (Exception $eSysDb) {
            // Dự phòng nếu user không có quyền đọc sys.databases
        }
        // Đảm bảo luôn có 5 DB trong hình SSMS của VTM-SERVER-02\SQLEXPRESS
        foreach (array('FA11_2022', 'HDDT_FA11', 'HRM', 'TRIM_2025', 'TT99_FA12_TRIM') as $knownDb) {
            if (!in_array($knownDb, $serverDatabases)) {
                $serverDatabases[] = $knownDb;
            }
        }

        // Ưu tiên đưa HRM và TRIM_2025 lên đầu danh sách quét
        usort($serverDatabases, function($a, $b) use ($dbName) {
            $priority = array(
                strtoupper($dbName) => 1,
                'HRM'               => 2,
                'TRIM_2025'         => 3,
                'TT99_FA12_TRIM'    => 4,
                'FA11_2022'         => 5,
                'HDDT_FA11'         => 6,
            );
            $pa = isset($priority[strtoupper($a)]) ? $priority[strtoupper($a)] : 99;
            $pb = isset($priority[strtoupper($b)]) ? $priority[strtoupper($b)] : 99;
            if ($pa !== $pb) return $pa - $pb;
            return strcmp($a, $b);
        });

        // 4.3. Quét từng Database để kiểm tra bảng, thống kê dòng và tìm record log tháng 11/2026 ($rangeStartIso -> $rangeEndIso)
        foreach ($serverDatabases as $scanDb) {
            $safeDb = '[' . str_replace(']', ']]', $scanDb) . ']';
            $dbEntry = array(
                'db_name'          => $scanDb,
                'accessible'       => false,
                'error'            => null,
                'total_tables'     => 0,
                'non_empty_tables' => array(),
                'has_checkinout'   => false,
                'schema_type'      => 'none',
                'checkinout_stats' => null,
                'month_matches'    => array(), // Các bảng có dữ liệu trong tháng 11/2026
                'daily_summary'    => array(), // Thống kê số lượng record theo từng ngày trong tháng 11/2026
            );

            try {
                // Lấy danh sách bảng và tổng số dòng từ sys.tables + sys.partitions (cực nhanh, < 5ms)
                $partSql = "SELECT s.name AS schema_name, t.name AS table_name, SUM(p.rows) AS row_count " .
                           "FROM {$safeDb}.sys.tables t " .
                           "INNER JOIN {$safeDb}.sys.schemas s ON t.schema_id = s.schema_id " .
                           "INNER JOIN {$safeDb}.sys.partitions p ON t.object_id = p.object_id AND p.index_id IN (0, 1) " .
                           "GROUP BY s.name, t.name " .
                           "ORDER BY SUM(p.rows) DESC, t.name ASC";
                $tblRows = $wrapper->query($partSql);
                $dbEntry['accessible'] = true;
                $dbEntry['total_tables'] = count($tblRows);

                $tableRowCounts = array();
                $tableSchemas = array();
                $upperTableMap = array();
                foreach ($tblRows as $tr) {
                    $tName = $tr['table_name'];
                    $sName = $tr['schema_name'];
                    $rCnt  = (int)$tr['row_count'];
                    $tableRowCounts[$tName] = $rCnt;
                    $tableSchemas[$tName]   = $sName;
                    $upperTableMap[strtoupper($tName)] = $tName;
                    if ($rCnt > 0) {
                        $dbEntry['non_empty_tables'][] = array(
                            'schema' => $sName,
                            'table'  => $tName,
                            'rows'   => $rCnt,
                        );
                    }
                }

                // Lấy toàn bộ các cột kiểu ngày/giờ (datetime, smalldatetime, date, datetime2) trong DB này
                $dateColSql = "SELECT s.name AS schema_name, t.name AS table_name, c.name AS column_name, ty.name AS data_type " .
                              "FROM {$safeDb}.sys.tables t " .
                              "INNER JOIN {$safeDb}.sys.schemas s ON t.schema_id = s.schema_id " .
                              "INNER JOIN {$safeDb}.sys.columns c ON t.object_id = c.object_id " .
                              "INNER JOIN {$safeDb}.sys.types ty ON c.user_type_id = ty.user_type_id " .
                              "WHERE ty.name IN ('datetime', 'smalldatetime', 'date', 'datetime2', 'datetimeoffset') " .
                              "ORDER BY t.name, c.column_id";
                $dateColsRows = $wrapper->query($dateColSql);
                $tableDateCols = array();
                foreach ($dateColsRows as $dcr) {
                    $tName = $dcr['table_name'];
                    if (!isset($tableDateCols[$tName])) {
                        $tableDateCols[$tName] = array();
                    }
                    $tableDateCols[$tName][] = $dcr['column_name'];
                }

                // Kiểm tra riêng nếu có bảng CHECKINOUT
                if (isset($upperTableMap['CHECKINOUT'])) {
                    $cioRealName = $upperTableMap['CHECKINOUT'];
                    $cioSchema   = isset($tableSchemas[$cioRealName]) ? $tableSchemas[$cioRealName] : 'dbo';
                    $dbEntry['has_checkinout'] = true;

                    $colRows = $wrapper->query("SELECT COLUMN_NAME FROM {$safeDb}.INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '" . str_replace("'", "''", $cioRealName) . "'");
                    $colMapUpper = array();
                    foreach ($colRows as $cRow) {
                        $colMapUpper[strtoupper($cRow['COLUMN_NAME'])] = $cRow['COLUMN_NAME'];
                    }

                    if (isset($colMapUpper['MACHAMCONG']) && isset($colMapUpper['GIOCHAM'])) {
                        $dbEntry['schema_type'] = 'mitapro';
                        $cioTimeCol = $colMapUpper['GIOCHAM'];
                    } elseif (isset($colMapUpper['CHECKTIME'])) {
                        $dbEntry['schema_type'] = 'zkaccess';
                        $cioTimeCol = $colMapUpper['CHECKTIME'];
                    } else {
                        $dbEntry['schema_type'] = 'custom';
                        $cioTimeCol = isset($tableDateCols[$cioRealName][0]) ? $tableDateCols[$cioRealName][0] : '';
                    }

                    if ($detectedSchema === 'unknown' && $dbEntry['schema_type'] !== 'none') {
                        $detectedSchema = $dbEntry['schema_type'];
                    }

                    if ($cioTimeCol !== '') {
                        $safeCioCol = '[' . str_replace(']', ']]', $cioTimeCol) . ']';
                        $safeCioTbl = "{$safeDb}.[" . str_replace(']', ']]', $cioSchema) . "].[" . str_replace(']', ']]', $cioRealName) . "]";
                        $statRows = $wrapper->query(
                            "SELECT COUNT(*) AS total_rows, " .
                            "MIN({$safeCioCol}) AS min_time, " .
                            "MAX({$safeCioCol}) AS max_time, " .
                            "SUM(CASE WHEN {$safeCioCol} >= '{$rangeStartIso}' AND {$safeCioCol} < '{$rangeEndIso}' THEN 1 ELSE 0 END) AS month_rows " .
                            "FROM {$safeCioTbl}"
                        );
                        if (!empty($statRows)) {
                            $st = $statRows[0];
                            $st['min_time'] = formatSqlVal($st['min_time']);
                            $st['max_time'] = formatSqlVal($st['max_time']);
                            $st['time_col'] = $cioTimeCol;
                            $dbEntry['checkinout_stats'] = $st;
                        }
                    }
                }

                // Quét các bảng có dữ liệu (row_count > 0) và có cột kiểu Date/DateTime để tìm record trong tháng 11/2026 ($rangeStartIso -> $rangeEndIso)
                // Ưu tiên:
                // 1) Tất cả các bảng trong DB HRM và TRIM_2025
                // 2) Các bảng ở DB khác có tên bảng hoặc tên cột liên quan tới chấm công / log (hoặc nếu DB có <= 60 bảng có dữ liệu)
                $nonEmptyCount = count($dbEntry['non_empty_tables']);
                $isHrmOrTrimDb = in_array(strtoupper($scanDb), array('HRM', 'TRIM_2025', 'ZKACCESS2022', 'MITACOSQL1', 'ZKACCESS'));

                foreach ($tableDateCols as $tName => $dCols) {
                    $rCnt = isset($tableRowCounts[$tName]) ? $tableRowCounts[$tName] : 0;
                    if ($rCnt <= 0) continue;

                    // Chọn cột thời gian chính của bảng (ưu tiên GioCham, CHECKTIME, NgayCham, GioVao, AtDateTime, ...)
                    $chosenCol = $dCols[0];
                    foreach ($dCols as $candCol) {
                        $upC = strtoupper($candCol);
                        if (in_array($upC, array('GIOCHAM', 'CHECKTIME', 'ATDATETIME', 'GIOVAO', 'TIMESTR', 'NGAYCHAM', 'CHECK_TIME', 'NGAYCONG'))) {
                            $chosenCol = $candCol;
                            break;
                        }
                    }

                    $isCandidate = $isHrmOrTrimDb || ($nonEmptyCount <= 60) || isAttendanceCandidate($tName, $chosenCol);
                    if (!$isCandidate) continue;

                    $sName   = isset($tableSchemas[$tName]) ? $tableSchemas[$tName] : 'dbo';
                    $safeTbl = "{$safeDb}.[" . str_replace(']', ']]', $sName) . "].[" . str_replace(']', ']]', $tName) . "]";
                    $safeCol = '[' . str_replace(']', ']]', $chosenCol) . ']';

                    try {
                        $cntSql = "SELECT COUNT(*) AS matched_count, MIN({$safeCol}) AS min_match, MAX({$safeCol}) AS max_match, " .
                                  "MIN({$safeCol}) AS overall_min " .
                                  "FROM {$safeTbl} " .
                                  "WHERE {$safeCol} >= '{$rangeStartIso}' AND {$safeCol} < '{$rangeEndIso}'";
                        $cntRes = $wrapper->query($cntSql);
                        $mCount = !empty($cntRes) ? (int)$cntRes[0]['matched_count'] : 0;

                        if ($mCount > 0) {
                            $minMatch = formatSqlVal($cntRes[0]['min_match']);
                            $maxMatch = formatSqlVal($cntRes[0]['max_match']);

                            $dbEntry['month_matches'][] = array(
                                'schema'        => $sName,
                                'table'         => $tName,
                                'time_column'   => $chosenCol,
                                'total_rows'    => $rCnt,
                                'matched_count' => $mCount,
                                'min_time'      => $minMatch,
                                'max_time'      => $maxMatch,
                            );
                            $totalMonthMatched += $mCount;

                            // Thống kê theo từng ngày trong tháng 11/2026 cho bảng này
                            try {
                                $daySql = "SELECT CONVERT(varchar(10), {$safeCol}, 120) AS [log_date], COUNT(*) AS [day_count] " .
                                          "FROM {$safeTbl} " .
                                          "WHERE {$safeCol} >= '{$rangeStartIso}' AND {$safeCol} < '{$rangeEndIso}' " .
                                          "GROUP BY CONVERT(varchar(10), {$safeCol}, 120) " .
                                          "ORDER BY [log_date] DESC";
                                $dayRows = $wrapper->query($daySql);
                                foreach ($dayRows as $dRow) {
                                    $dbEntry['daily_summary'][] = array(
                                        'table'     => $tName,
                                        'log_date'  => $dRow['log_date'],
                                        'day_count' => (int)$dRow['day_count'],
                                    );
                                }
                            } catch (Exception $eDay) {}

                            // Lấy danh sách bản ghi chi tiết cho MỖI bảng có dữ liệu (tối đa 50 dòng / bảng để không bị bảng trước chèn mất bảng sau như PhLog)
                            $perTableLimit = min(50, max(10, $limit));
                            if (count($matchedMonthLogs) < 500) {
                                $remain = $perTableLimit;
                                $hasNvTable = isset($upperTableMap['NHANVIEN']);
                                $hasUiTable = isset($upperTableMap['USERINFO']);

                                if (strtoupper($tName) === 'CHECKINOUT' && $dbEntry['schema_type'] === 'mitapro') {
                                    $nvJoin = $hasNvTable
                                        ? "LEFT JOIN {$safeDb}.[dbo].[" . $upperTableMap['NHANVIEN'] . "] nv ON nv.[MaChamCong] = io.[MaChamCong] "
                                        : "";
                                    $nvSel  = $hasNvTable ? ", nv.[MaNhanVien], nv.[TenNhanVien]" : "";
                                    $fetchSql = "SELECT TOP {$remain} io.*" . $nvSel . " FROM {$safeTbl} io {$nvJoin} " .
                                                "WHERE io.{$safeCol} >= '{$rangeStartIso}' AND io.{$safeCol} < '{$rangeEndIso}' " .
                                                "ORDER BY io.{$safeCol} DESC";
                                } elseif (strtoupper($tName) === 'CHECKINOUT' && $dbEntry['schema_type'] === 'zkaccess') {
                                    $uiJoin = $hasUiTable
                                        ? "LEFT JOIN {$safeDb}.[dbo].[" . $upperTableMap['USERINFO'] . "] ui ON ui.[USERID] = io.[USERID] "
                                        : "";
                                    $uiSel  = $hasUiTable ? ", ui.[Badgenumber], ui.[Name] AS [TenNhanVien]" : "";
                                    $fetchSql = "SELECT TOP {$remain} io.*" . $uiSel . " FROM {$safeTbl} io {$uiJoin} " .
                                                "WHERE io.{$safeCol} >= '{$rangeStartIso}' AND io.{$safeCol} < '{$rangeEndIso}' " .
                                                "ORDER BY io.{$safeCol} DESC";
                                } else {
                                    $fetchSql = "SELECT TOP {$remain} * FROM {$safeTbl} " .
                                                "WHERE {$safeCol} >= '{$rangeStartIso}' AND {$safeCol} < '{$rangeEndIso}' " .
                                                "ORDER BY {$safeCol} DESC";
                                }

                                $rows = $wrapper->query($fetchSql);
                                foreach ($rows as $r) {
                                    $cleanRow = array();
                                    foreach ($r as $k => $v) {
                                        $cleanRow[$k] = formatSqlVal($v);
                                    }

                                    // Chuẩn hóa các trường hiển thị chung
                                    $timeVal = isset($cleanRow[$chosenCol]) ? (string)$cleanRow[$chosenCol] : '';
                                    $rawCard = '';
                                    foreach (array('MaChamCong', 'Badgenumber', 'employeecardid', 'MaThe', 'CardNo', 'USERID', 'MaNV', 'MaNhanVien', 'user_id', 'user_name') as $ck) {
                                        if (isset($cleanRow[$ck]) && $cleanRow[$ck] !== '') {
                                            $rawCard = (string)$cleanRow[$ck];
                                            break;
                                        }
                                    }
                                    $empName = '';
                                    foreach (array('TenNhanVien', 'HoTen', 'Name', 'FullName', 'TenNV', 'user_name', 'action', 'ma_ct') as $nk) {
                                        if (isset($cleanRow[$nk]) && $cleanRow[$nk] !== '') {
                                            $empName = (string)$cleanRow[$nk];
                                            break;
                                        }
                                    }
                                    $machineSn = '';
                                    foreach (array('SN', 'MaSoMay', 'TenMay', 'MachineNumber', 'Sensorid', 'stt_rec', 'so_ct') as $mk) {
                                        if (isset($cleanRow[$mk]) && $cleanRow[$mk] !== '') {
                                            $machineSn = (string)$cleanRow[$mk];
                                            break;
                                        }
                                    }

                                    $isZk = ($dbEntry['schema_type'] === 'zkaccess');
                                    $hour = !empty($timeVal) ? (int)date('H', strtotime($timeVal)) : 0;
                                    $direction = $isZk ? (($hour >= 13) ? 2 : 1) : 1;
                                    $cardIdFormatted = $isZk ? str_pad($rawCard, 5, '0', STR_PAD_LEFT) : $rawCard;

                                    $matchedMonthLogs[] = array(
                                        '__db'          => $scanDb,
                                        '__table'       => $tName,
                                        '__time_col'    => $chosenCol,
                                        '__norm_time'   => $timeVal,
                                        '__norm_card'   => $rawCard,
                                        '__norm_cardId' => $cardIdFormatted,
                                        '__norm_name'   => $empName,
                                        '__norm_dir'    => $direction,
                                        '__norm_sn'     => $machineSn,
                                        '__raw'         => $cleanRow,
                                    );
                                }
                            }
                        }
                    } catch (Exception $eTblScan) {
                        // Bỏ qua bảng lỗi quyền hoặc cấu trúc đặc biệt
                    }
                }

                // Nếu bảng CHECKINOUT có dữ liệu nhưng tháng 11/2026 = 0, lấy 15 bản ghi mới nhất của CHECKINOUT để biết dữ liệu dừng ở ngày/tháng nào
                if ($dbEntry['has_checkinout'] && !empty($dbEntry['checkinout_stats']['total_rows']) && empty($latestLogs)) {
                    $cioRealName = $upperTableMap['CHECKINOUT'];
                    $cioTimeCol  = $dbEntry['checkinout_stats']['time_col'];
                    $safeCioCol  = '[' . str_replace(']', ']]', $cioTimeCol) . ']';
                    $safeCioTbl  = "{$safeDb}.[dbo].[" . str_replace(']', ']]', $cioRealName) . "]";
                    $hasNvTable  = isset($upperTableMap['NHANVIEN']);
                    $hasUiTable  = isset($upperTableMap['USERINFO']);

                    if ($dbEntry['schema_type'] === 'mitapro') {
                        $latestSql = "SELECT TOP 15 io.[MaChamCong], io.[NgayCham], io.[GioCham]" .
                            ($hasNvTable ? ", nv.[TenNhanVien]" : "") . " " .
                            "FROM {$safeCioTbl} io " .
                            ($hasNvTable ? "LEFT JOIN {$safeDb}.[dbo].[" . $upperTableMap['NHANVIEN'] . "] nv ON nv.[MaChamCong] = io.[MaChamCong] " : "") .
                            "ORDER BY io.{$safeCioCol} DESC";
                    } elseif ($dbEntry['schema_type'] === 'zkaccess') {
                        $latestSql = "SELECT TOP 15 io.[CHECKTIME], io.[CHECKTYPE], ui.[Badgenumber], ui.[Name] AS [TenNhanVien] " .
                            "FROM {$safeCioTbl} io " .
                            ($hasUiTable ? "LEFT JOIN {$safeDb}.[dbo].[" . $upperTableMap['USERINFO'] . "] ui ON ui.[USERID] = io.[USERID] " : "") .
                            "ORDER BY io.{$safeCioCol} DESC";
                    } else {
                        $latestSql = "SELECT TOP 15 * FROM {$safeCioTbl} ORDER BY {$safeCioCol} DESC";
                    }

                    try {
                        $lRows = $wrapper->query($latestSql);
                        foreach ($lRows as $lr) {
                            foreach ($lr as $k => $v) {
                                $lr[$k] = formatSqlVal($v);
                            }
                            $latestLogs[] = array(
                                '__db'   => $scanDb,
                                '__time' => isset($lr['GioCham']) ? $lr['GioCham'] : (isset($lr['CHECKTIME']) ? $lr['CHECKTIME'] : (isset($lr[$cioTimeCol]) ? $lr[$cioTimeCol] : '')),
                                '__card' => isset($lr['MaChamCong']) ? $lr['MaChamCong'] : (isset($lr['Badgenumber']) ? $lr['Badgenumber'] : ''),
                                '__name' => isset($lr['TenNhanVien']) ? $lr['TenNhanVien'] : '',
                                '__type' => strtoupper($dbEntry['schema_type']),
                            );
                        }
                    } catch (Exception $eLatest) {}
                }
            } catch (Exception $eDb) {
                $dbEntry['error'] = $eDb->getMessage();
            }

            $multiDbScan[$scanDb] = $dbEntry;
        }

        // 4.4. KIỂM TRA SÂU (DEEP TABLE INSPECTION) CHO DB & TABLE ĐƯỢC CHỈ ĐỊNH (Mặc định: TT99_FA12_TRIM -> PhLog)
        $deepInspect = array(
            'db'           => $inspectDb,
            'table'        => $inspectTable,
            'exists'       => false,
            'error'        => null,
            'total_rows'   => 0,
            'columns'      => array(),
            'date_columns' => array(),
            'primary_date_col' => '',
            'min_time'     => null,
            'max_time'     => null,
            'range_count'  => 0,
            'range_rows'   => array(),
            'latest_rows'  => array(),
        );

        if ($inspectDb !== '' && $inspectTable !== '') {
            try {
                $safeInsDb  = '[' . str_replace(']', ']]', $inspectDb) . ']';
                $safeInsTbl = $safeInsDb . '.[dbo].[' . str_replace(']', ']]', $inspectTable) . ']';

                // Lấy cấu trúc toàn bộ các cột của bảng
                $colSql = "SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH, IS_NULLABLE " .
                          "FROM {$safeInsDb}.INFORMATION_SCHEMA.COLUMNS " .
                          "WHERE LOWER(TABLE_NAME) = LOWER('" . str_replace("'", "''", $inspectTable) . "') " .
                          "ORDER BY ORDINAL_POSITION";
                $insCols = $wrapper->query($colSql);

                if (!empty($insCols)) {
                    $deepInspect['exists'] = true;
                    $deepInspect['columns'] = $insCols;

                    foreach ($insCols as $ic) {
                        $dt = strtolower((string)$ic['DATA_TYPE']);
                        if (in_array($dt, array('datetime', 'smalldatetime', 'date', 'datetime2', 'datetimeoffset'))) {
                            $deepInspect['date_columns'][] = $ic['COLUMN_NAME'];
                        }
                    }

                    // Chọn cột ngày ưu tiên
                    if (!empty($deepInspect['date_columns'])) {
                        $deepInspect['primary_date_col'] = $deepInspect['date_columns'][0];
                        foreach ($deepInspect['date_columns'] as $dc) {
                            if (in_array(strtolower($dc), array('date', 'giocham', 'checktime', 'ngay_ct', 'date0', 'datetime2', 'ngaycham'))) {
                                $deepInspect['primary_date_col'] = $dc;
                                break;
                            }
                        }
                    }

                    // Đếm tổng số dòng và khoảng thời gian
                    if ($deepInspect['primary_date_col'] !== '') {
                        $pCol = '[' . str_replace(']', ']]', $deepInspect['primary_date_col']) . ']';
                        $statSql = "SELECT COUNT(*) AS total_rows, MIN({$pCol}) AS min_time, MAX({$pCol}) AS max_time, " .
                                   "SUM(CASE WHEN {$pCol} >= '{$rangeStartIso}' AND {$pCol} < '{$rangeEndIso}' THEN 1 ELSE 0 END) AS range_count " .
                                   "FROM {$safeInsTbl}";
                        $stRes = $wrapper->query($statSql);
                        if (!empty($stRes)) {
                            $deepInspect['total_rows']  = (int)$stRes[0]['total_rows'];
                            $deepInspect['min_time']    = formatSqlVal($stRes[0]['min_time']);
                            $deepInspect['max_time']    = formatSqlVal($stRes[0]['max_time']);
                            $deepInspect['range_count'] = (int)$stRes[0]['range_count'];
                        }

                        // Lấy data thô trong khoảng thời gian đang chọn ($rangeStartIso -> $rangeEndIso)
                        $rSql = "SELECT TOP {$limit} * FROM {$safeInsTbl} " .
                                "WHERE {$pCol} >= '{$rangeStartIso}' AND {$pCol} < '{$rangeEndIso}' " .
                                "ORDER BY {$pCol} DESC";
                        $rRows = $wrapper->query($rSql);
                        foreach ($rRows as &$rr) {
                            foreach ($rr as $k => $v) {
                                $rr[$k] = formatSqlVal($v);
                            }
                        }
                        unset($rr);
                        $deepInspect['range_rows'] = $rRows;

                        // Luôn lấy thêm 50 dòng mới nhất toàn bảng để đối chiếu
                        $lSql = "SELECT TOP 50 * FROM {$safeInsTbl} ORDER BY {$pCol} DESC";
                        $lRows = $wrapper->query($lSql);
                        foreach ($lRows as &$lr) {
                            foreach ($lr as $k => $v) {
                                $lr[$k] = formatSqlVal($v);
                            }
                        }
                        unset($lr);
                        $deepInspect['latest_rows'] = $lRows;
                    } else {
                        $stRes = $wrapper->query("SELECT COUNT(*) AS total_rows FROM {$safeInsTbl}");
                        if (!empty($stRes)) {
                            $deepInspect['total_rows'] = (int)$stRes[0]['total_rows'];
                        }
                        $lRows = $wrapper->query("SELECT TOP {$limit} * FROM {$safeInsTbl}");
                        foreach ($lRows as &$lr) {
                            foreach ($lr as $k => $v) {
                                $lr[$k] = formatSqlVal($v);
                            }
                        }
                        unset($lr);
                        $deepInspect['latest_rows'] = $lRows;
                    }
                }
            } catch (Exception $eIns) {
                $deepInspect['error'] = $eIns->getMessage();
            }
        }

        // 4.5. Trích xuất thêm cấu hình Máy chấm công trong DB [HRM] (MAYCHAMCONG, Maychu, GioHenTaiTuDong, TUYCHON, NhatKyHeThong)
        $hrmConfigDump = array();
        if (in_array('HRM', $serverDatabases)) {
            foreach (array('MAYCHAMCONG', 'Maychu', 'GioHenTaiTuDong', 'TUYCHON', 'TuDongSaoLuu', 'NhatKyHeThong') as $hrmTbl) {
                try {
                    $topN = ($hrmTbl === 'NhatKyHeThong') ? 15 : 20;
                    $orderClause = ($hrmTbl === 'NhatKyHeThong') ? " ORDER BY 1 DESC" : "";
                    $hRows = $wrapper->query("SELECT TOP {$topN} * FROM [HRM].[dbo].[{$hrmTbl}]{$orderClause}");
                    foreach ($hRows as &$hr) {
                        foreach ($hr as $k => $v) {
                            $hr[$k] = formatSqlVal($v);
                        }
                    }
                    unset($hr);
                    $hrmConfigDump[$hrmTbl] = $hRows;
                } catch (Exception $eHrm) {}
            }
        }
    } catch (Exception $eQuery) {
        $diagnostics['query_error'] = $eQuery->getMessage();
    }
}

// Kết xuất JSON nếu được yêu cầu
if ($format === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'diagnostics'         => $diagnostics,
        'server_info'         => $serverInfo,
        'server_databases'    => $serverDatabases,
        'scan_month'          => $scanMonth,
        'scan_date'           => $scanDate,
        'range_label'         => $rangeLabel,
        'deep_inspect'        => isset($deepInspect) ? $deepInspect : null,
        'hrm_config_dump'     => isset($hrmConfigDump) ? $hrmConfigDump : null,
        'multi_db_scan'       => $multiDbScan,
        'total_month_matched' => $totalMonthMatched,
        'matched_logs'        => $matchedMonthLogs,
        'latest_logs'         => $latestLogs,
    ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit(0);
}

// Kết xuất CLI
if ($isCli) {
    $cReset  = "\033[0m";
    $cBold   = "\033[1m";
    $cGreen  = "\033[32m";
    $cRed    = "\033[31m";
    $cYellow = "\033[33m";
    $cCyan   = "\033[36m";

    echo "\n" . $cBold . $cCyan . "========================================================================================" . $cReset . "\n";
    echo $cBold . "   QUÉT TOÀN BỘ DATABASE SQL SERVER & SOI SÂU DATA THÔ [" . $inspectDb . "].[" . $inspectTable . "]" . $cReset . "\n";
    echo $cBold . $cCyan . "========================================================================================" . $cReset . "\n\n";

    echo $cBold . "1. THÔNG TIN CẤU HÌNH & KẾT NỐI:\n" . $cReset;
    echo "  - Host đích:          " . $dbHost . " (" . ($dnsResolved ? $dnsIp : "Chưa phân giải") . ")\n";
    echo "  - Khoảng thời gian:   " . $cBold . $rangeLabel . $cReset . "\n";
    if ($wrapper !== null) {
        echo "  - Trạng thái SQL:     " . $cGreen . "[KẾT NỐI THÀNH CÔNG]" . $cReset . " qua " . $cCyan . $activeDriver . $cReset . "\n";
        echo "  - Xác thực:           " . $cGreen . $activeAuthLabel . $cReset . " (Login: " . (isset($serverInfo['system_user']) ? $serverInfo['system_user'] : 'N/A') . ")\n";
        echo "  - Các DB phát hiện:   " . implode(', ', $serverDatabases) . "\n\n";
    } else {
        echo "  - Trạng thái SQL:     " . $cRed . "[KẾT NỐI THẤT BẠI]" . $cReset . "\n";
        foreach ($connErrors as $drvKey => $errTxt) {
            echo "    + " . $cYellow . $drvKey . $cReset . ": " . trim($errTxt) . "\n";
        }
        echo "\n";
        exit(1);
    }

    if (!empty($deepInspect['exists'])) {
        echo $cBold . "2. KIỂM TRA SÂU BẢNG [" . $deepInspect['db'] . "].[dbo].[" . $deepInspect['table'] . "]:\n" . $cReset;
        echo "  - Tổng số dòng:       " . number_format($deepInspect['total_rows']) . " dòng\n";
        echo "  - Cột thời gian:      " . ($deepInspect['primary_date_col'] ?: 'Không có') . " (Từ " . ($deepInspect['min_time'] ?: 'N/A') . " đến " . ($deepInspect['max_time'] ?: 'N/A') . ")\n";
        echo "  - Số dòng trong kỳ:   " . number_format($deepInspect['range_count']) . " dòng\n";
        $colSummaries = array();
        foreach ($deepInspect['columns'] as $c) {
            $colSummaries[] = $c['COLUMN_NAME'] . " (" . $c['DATA_TYPE'] . ")";
        }
        echo "  - Danh sách cột:      " . implode(', ', $colSummaries) . "\n\n";
        $rowsToShow = !empty($deepInspect['range_rows']) ? $deepInspect['range_rows'] : $deepInspect['latest_rows'];
        echo "  - 10 dòng dữ liệu thô mẫu:\n";
        foreach (array_slice($rowsToShow, 0, 10) as $idx => $r) {
            echo "    [" . ($idx + 1) . "] " . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n";
        }
        echo "\n";
    }

    echo $cBold . $cCyan . "========================================================================================" . $cReset . "\n";
    exit(0);
}

// Kết xuất giao diện Web HTML
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soi Sâu Data Thô [<?= htmlspecialchars($inspectDb) ?>].[<?= htmlspecialchars($inspectTable) ?>] & Quét DB - TRIM HRMS</title>
    <style>
        :root {
            --primary: #1e40af;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; background: var(--bg); color: var(--text); padding: 20px; font-size: 13.5px; line-height: 1.5; }
        .container { max-width: 1440px; margin: 0 auto; }
        .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 2px solid var(--border); }
        .header h1 { font-size: 19px; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 8px; }
        .card { background: var(--card-bg); border-radius: 8px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 20px; overflow: hidden; }
        .card-header { padding: 12px 16px; background: #f1f5f9; font-weight: 600; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 16px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .stat-box { background: #f8fafc; border: 1px solid var(--border); border-radius: 6px; padding: 10px 12px; }
        .stat-label { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600; }
        .stat-value { font-size: 14px; font-weight: 600; margin-top: 3px; word-break: break-all; }
        .form-row { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 12px; font-weight: 600; color: #475569; }
        .form-group input, .form-group select { padding: 7px 10px; border: 1px solid var(--border); border-radius: 6px; font-size: 13px; }
        .btn { padding: 7px 14px; border-radius: 6px; font-weight: 600; cursor: pointer; border: none; font-size: 13px; text-decoration: none; display: inline-block; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: #1d4ed8; }
        .preset-bar { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px dashed var(--border); align-items: center; }
        .preset-chip { font-size: 12px; padding: 5px 10px; border-radius: 6px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; font-weight: 500; }
        .preset-chip:hover, .preset-chip.active { background: #dbeafe; color: #1e40af; border-color: #93c5fd; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid var(--border); vertical-align: top; }
        th { background: #f8fafc; font-weight: 600; color: #475569; white-space: nowrap; }
        tr:hover { background: #f8fafc; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; }
        .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .day-pill { display: inline-block; margin: 2px 4px 2px 0; padding: 2px 8px; background: #dcfce7; color: #166534; border: 1px solid #86efac; border-radius: 4px; font-size: 12px; text-decoration: none; font-weight: 600; }
        .day-pill:hover { background: #bbf7d0; }
        .tbl-pill { display: inline-block; margin: 2px 4px 2px 0; padding: 2px 7px; background: #f1f5f9; color: #1e40af; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 11.5px; text-decoration: none; }
        .tbl-pill:hover { background: #dbeafe; border-color: #93c5fd; }
        .raw-scroll { overflow-x: auto; max-height: 560px; overflow-y: auto; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>
            <span>🔬</span>
            Kiểm Tra Sâu Data Thô [<?= htmlspecialchars($inspectDb) ?>].[<?= htmlspecialchars($inspectTable) ?>] & Quét Toàn Bộ DB
        </h1>
        <a href="?format=json&<?= http_build_query($_GET) ?>" target="_blank" class="btn" style="background:#475569;color:#fff;">Xuất JSON</a>
    </div>

    <!-- Form tham số truy vấn & Soi sâu bảng -->
    <div class="card">
        <div class="card-header">Tham số Kết nối & Chọn Bảng Cần Soi Sâu Data Thô (Bấm vào bất kỳ tên bảng nào bên dưới để xem Data Thô)</div>
        <div class="card-body">
            <div class="preset-bar">
                <span style="font-size:12px;font-weight:600;color:#475569;">Chọn nhanh bảng nghi vấn để soi Data Thô:</span>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=TT99_FA12_TRIM&inspect_table=PhLog&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'TT99_FA12_TRIM' && strtolower($inspectTable) === 'phlog') ? 'active' : '' ?>">
                   🔥 TT99_FA12_TRIM . [PhLog]
                </a>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=TT99_FA12_TRIM&inspect_table=userlog2&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'TT99_FA12_TRIM' && strtolower($inspectTable) === 'userlog2') ? 'active' : '' ?>">
                   TT99_FA12_TRIM . [userlog2]
                </a>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=TT99_FA12_TRIM&inspect_table=ctcbnv&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'TT99_FA12_TRIM' && strtolower($inspectTable) === 'ctcbnv') ? 'active' : '' ?>">
                   TT99_FA12_TRIM . [ctcbnv] (1,570 dòng)
                </a>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=HRM&inspect_table=CheckInOut&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'HRM' && strtolower($inspectTable) === 'checkinout') ? 'active' : '' ?>">
                   HRM . [CheckInOut] (16,013 dòng)
                </a>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=HRM&inspect_table=MAYCHAMCONG&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'HRM' && strtolower($inspectTable) === 'maychamcong') ? 'active' : '' ?>">
                   HRM . [MAYCHAMCONG]
                </a>
                <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=HRM&inspect_table=NhatKyHeThong&month=<?= urlencode($scanMonth) ?>"
                   class="preset-chip <?= ($inspectDb === 'HRM' && strtolower($inspectTable) === 'nhatkyhethong') ? 'active' : '' ?>">
                   HRM . [NhatKyHeThong]
                </a>
            </div>

            <form method="GET" class="form-row">
                <div class="form-group" style="flex: 1.5; min-width: 180px;">
                    <label>SQL Server Host \ Instance</label>
                    <input type="text" name="host" value="<?= htmlspecialchars($dbHost) ?>">
                </div>
                <div class="form-group" style="flex: 1; min-width: 140px;">
                    <label>DB cần soi sâu (inspect_db)</label>
                    <input type="text" name="inspect_db" value="<?= htmlspecialchars($inspectDb) ?>" placeholder="TT99_FA12_TRIM" style="border-color:#dc2626;font-weight:600;">
                </div>
                <div class="form-group" style="flex: 1; min-width: 140px;">
                    <label>Bảng cần soi sâu (inspect_table)</label>
                    <input type="text" name="inspect_table" value="<?= htmlspecialchars($inspectTable) ?>" placeholder="PhLog" style="border-color:#dc2626;font-weight:600;">
                </div>
                <div class="form-group" style="width: 125px;">
                    <label>Tháng cần lọc</label>
                    <input type="month" name="month" value="<?= htmlspecialchars($scanMonth) ?>">
                </div>
                <div class="form-group" style="width: 130px;">
                    <label>Lọc ngày (Tùy chọn)</label>
                    <input type="date" name="date" value="<?= htmlspecialchars($scanDate) ?>">
                </div>
                <div class="form-group" style="width: 80px;">
                    <label>Số dòng</label>
                    <input type="number" name="limit" value="<?= htmlspecialchars((string)$limit) ?>" min="1" max="1000">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="background:#dc2626;">🔍 Soi Data Thô</button>
                </div>
            </form>
        </div>
    </div>

    <!-- PHẦN 1: KẾT QUẢ SOI SÂU DATA THÔ CỦA BẢNG ĐƯỢC CHỌN (Mặc định: TT99_FA12_TRIM -> PhLog) -->
    <?php if ($wrapper !== null && isset($deepInspect)): ?>
    <div class="card" style="border: 2px solid #dc2626;">
        <div class="card-header" style="background: #fef2f2; color: #991b1b;">
            <span>
                🔬 1. DATA THÔ CHI TIẾT BẢNG: <strong>[<?= htmlspecialchars($deepInspect['db']) ?>].[dbo].[<?= htmlspecialchars($deepInspect['table']) ?>]</strong>
                <?php if ($deepInspect['primary_date_col'] !== ''): ?>
                    <small>(Cột ngày chính: <code><?= htmlspecialchars($deepInspect['primary_date_col']) ?></code> | Từ <code><?= htmlspecialchars((string)$deepInspect['min_time']) ?></code> đến <code><?= htmlspecialchars((string)$deepInspect['max_time']) ?></code>)</small>
                <?php endif; ?>
            </span>
            <div>
                <span class="badge badge-info">Tổng toàn bảng: <?= number_format((int)$deepInspect['total_rows']) ?> dòng</span>
                <span class="badge badge-success">Trong <?= htmlspecialchars($scanDate ?: "tháng $scanMonth") ?>: <?= number_format((int)$deepInspect['range_count']) ?> dòng</span>
            </div>
        </div>
        <div class="card-body">
            <?php if (!$deepInspect['exists']): ?>
                <div class="alert alert-danger">
                    Không tìm thấy bảng <code>[<?= htmlspecialchars($deepInspect['db']) ?>].[dbo].[<?= htmlspecialchars($deepInspect['table']) ?>]</code>
                    <?= $deepInspect['error'] ? ': ' . htmlspecialchars($deepInspect['error']) : '' ?>
                </div>
            <?php else: ?>
                <!-- Cấu trúc các cột của bảng -->
                <div style="margin-bottom: 12px; padding: 8px 12px; background: #f8fafc; border: 1px solid var(--border); border-radius: 6px;">
                    <strong style="font-size: 12px; color: #475569;">Cấu trúc <?= count($deepInspect['columns']) ?> cột của bảng [<?= htmlspecialchars($deepInspect['table']) ?>]:</strong>
                    <div style="margin-top: 4px;">
                        <?php foreach ($deepInspect['columns'] as $colDef): ?>
                            <span class="tbl-pill" style="color:#0f172a;">
                                <strong><?= htmlspecialchars($colDef['COLUMN_NAME']) ?></strong>
                                <small style="color:#64748b;">(<?= htmlspecialchars($colDef['DATA_TYPE']) ?><?= !empty($colDef['CHARACTER_MAXIMUM_LENGTH']) && $colDef['CHARACTER_MAXIMUM_LENGTH'] > 0 ? ':' . $colDef['CHARACTER_MAXIMUM_LENGTH'] : '' ?>)</small>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php
                $displayRows = !empty($deepInspect['range_rows']) ? $deepInspect['range_rows'] : $deepInspect['latest_rows'];
                $displayModeLabel = !empty($deepInspect['range_rows'])
                    ? ("Dữ liệu thô trong " . $rangeLabel . " (" . count($deepInspect['range_rows']) . " / " . number_format($deepInspect['range_count']) . " dòng)")
                    : ("Không có dòng nào trong " . $rangeLabel . " — Hiển thị " . count($deepInspect['latest_rows']) . " dòng mới nhất toàn bảng");
                ?>
                <h4 style="margin-bottom: 8px; color: var(--primary); font-size: 13.5px;">
                    📋 <?= htmlspecialchars($displayModeLabel) ?>:
                </h4>

                <?php if (!empty($displayRows)): ?>
                    <?php $colHeaders = array_keys($displayRows[0]); ?>
                    <div class="raw-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <?php foreach ($colHeaders as $ch): ?>
                                        <th><?= htmlspecialchars($ch) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($displayRows as $rIdx => $rData): ?>
                                    <tr>
                                        <td><strong><?= $rIdx + 1 ?></strong></td>
                                        <?php foreach ($colHeaders as $ch): ?>
                                            <td><?= htmlspecialchars((string)(isset($rData[$ch]) ? $rData[$ch] : '')) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">Bảng này hiện đang trống (0 dòng).</div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- PHẦN 2: CẤU HÌNH MÁY CHẤM CÔNG TRONG DB [HRM] (Để kiểm tra IP/Cổng máy chấm công) -->
    <?php if (!empty($hrmConfigDump)): ?>
    <div class="card">
        <div class="card-header">
            <span>⚙️ 2. Dữ liệu Cấu hình Máy Chấm Công & Nhật ký Hệ thống trong DB [HRM] (MitaPro)</span>
            <span class="badge badge-info"><?= count($hrmConfigDump) ?> bảng cấu hình</span>
        </div>
        <div class="card-body">
            <?php foreach ($hrmConfigDump as $hTbl => $hRows): ?>
                <div style="margin-bottom: 14px;">
                    <strong style="color: var(--primary);">Bảng [HRM].[dbo].[<?= htmlspecialchars($hTbl) ?>] (<?= count($hRows) ?> dòng):</strong>
                    <?php if (!empty($hRows)): ?>
                        <?php $hCols = array_keys($hRows[0]); ?>
                        <div class="raw-scroll" style="max-height: 220px; margin-top: 4px;">
                            <table>
                                <thead>
                                    <tr>
                                        <?php foreach ($hCols as $hc): ?>
                                            <th><?= htmlspecialchars($hc) ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($hRows as $hr): ?>
                                        <tr>
                                            <?php foreach ($hCols as $hc): ?>
                                                <td><?= htmlspecialchars((string)(isset($hr[$hc]) ? $hr[$hc] : '')) ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- PHẦN 3: Bảng Tổng hợp Quét Toàn Bộ Các Database trên Server -->
    <?php if ($wrapper !== null): ?>
    <div class="card">
        <div class="card-header">
            <span>3. Tổng hợp Quét qua Tất cả các Database trên <?= htmlspecialchars($dbHost) ?> (Bấm vào tên bảng bất kỳ để soi Data Thô)</span>
            <span class="badge <?= $totalMonthMatched > 0 ? 'badge-success' : 'badge-warning' ?>">
                Tổng cộng: <?= number_format($totalMonthMatched) ?> bản ghi trong <?= htmlspecialchars($scanDate ?: $scanMonth) ?>
            </span>
        </div>
        <div class="card-body" style="padding: 0;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 150px;">Tên Database</th>
                        <th style="width: 110px;">Số bảng</th>
                        <th style="width: 240px;">Bảng [CHECKINOUT] (Nếu có)</th>
                        <th style="width: 310px;">Bảng có Record trong <?= htmlspecialchars($scanDate ?: "Tháng $scanMonth") ?> (Bấm để xem Data Thô)</th>
                        <th>Các ngày có Log / Toàn bộ bảng có dữ liệu (Bấm vào bảng để soi Data Thô)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($multiDbScan as $dbKey => $info): ?>
                        <tr>
                            <td>
                                <strong style="font-size: 14px; color: var(--primary);"><?= htmlspecialchars($dbKey) ?></strong>
                                <?php if (!$info['accessible']): ?>
                                    <div><span class="badge badge-danger">Lỗi truy cập</span></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($info['accessible']): ?>
                                    <strong><?= (int)$info['total_tables'] ?></strong> bảng<br>
                                    <small style="color:#64748b;">(<?= count($info['non_empty_tables']) ?> bảng có data)</small>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($info['has_checkinout'] && !empty($info['checkinout_stats'])): ?>
                                    <?php $st = $info['checkinout_stats']; ?>
                                    <span class="badge badge-info"><?= htmlspecialchars(strtoupper($info['schema_type'])) ?></span>
                                    <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=<?= urlencode($dbKey) ?>&inspect_table=CheckInOut&month=<?= urlencode($scanMonth) ?>" style="font-weight:700;color:var(--primary);">
                                        [CheckInOut] (<?= number_format((int)$st['total_rows']) ?> dòng)
                                    </a><br>
                                    <small style="color:#475569;">
                                        Từ: <code><?= htmlspecialchars($st['min_time'] ?: 'N/A') ?></code><br>
                                        Đến: <code><?= htmlspecialchars($st['max_time'] ?: 'N/A') ?></code>
                                    </small>
                                <?php else: ?>
                                    <span style="color:#94a3b8;">Không có bảng CHECKINOUT</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($info['month_matches'])): ?>
                                    <?php foreach ($info['month_matches'] as $mm): ?>
                                        <div style="margin-bottom: 6px; padding: 6px 8px; background: <?= ($inspectDb === $dbKey && strtolower($inspectTable) === strtolower($mm['table'])) ? '#fef2f2;border:2px solid #dc2626;' : '#f0fdf4;border:1px solid #bbf7d0;' ?> border-radius: 6px;">
                                            <span class="badge badge-success"><?= number_format($mm['matched_count']) ?> dòng</span>
                                            <a href="?host=<?= urlencode($dbHost) ?>&inspect_db=<?= urlencode($dbKey) ?>&inspect_table=<?= urlencode($mm['table']) ?>&month=<?= urlencode($scanMonth) ?>" style="font-weight:700;color:#1e40af;text-decoration:underline;">
                                                [<?= htmlspecialchars($mm['table']) ?>] 🔍 Soi thô
                                            </a>
                                            <small>(cột <code><?= htmlspecialchars($mm['time_column']) ?></code>)</small><br>
                                            <small style="color:#166534;">
                                                <?= htmlspecialchars($mm['min_time']) ?> ➔ <?= htmlspecialchars($mm['max_time']) ?>
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="badge badge-warning">0 bản ghi trong <?= htmlspecialchars($scanDate ?: $scanMonth) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($info['daily_summary'])): ?>
                                    <div style="margin-bottom: 6px;">
                                        <strong style="font-size: 12px; color: #166534;">Chọn ngày trong tháng <?= htmlspecialchars($scanMonth) ?> để lọc riêng:</strong><br>
                                        <?php foreach ($info['daily_summary'] as $ds): ?>
                                            <a class="day-pill" href="?host=<?= urlencode($dbHost) ?>&inspect_db=<?= urlencode($dbKey) ?>&inspect_table=<?= urlencode($ds['table']) ?>&month=<?= urlencode($scanMonth) ?>&date=<?= urlencode($ds['log_date']) ?>">
                                                [<?= htmlspecialchars($ds['table']) ?>] <?= htmlspecialchars($ds['log_date']) ?> (<?= number_format($ds['day_count']) ?>)
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($info['non_empty_tables'])): ?>
                                    <details>
                                        <summary style="cursor:pointer;font-size:12px;color:#475569;font-weight:600;">
                                            Xem <?= count($info['non_empty_tables']) ?> bảng có dữ liệu trong <?= htmlspecialchars($dbKey) ?> (Bấm vào tên bảng để soi Data Thô)
                                        </summary>
                                        <div style="margin-top: 6px; max-height: 150px; overflow-y: auto;">
                                            <?php foreach ($info['non_empty_tables'] as $net): ?>
                                                <a class="tbl-pill" href="?host=<?= urlencode($dbHost) ?>&inspect_db=<?= urlencode($dbKey) ?>&inspect_table=<?= urlencode($net['table']) ?>&month=<?= urlencode($scanMonth) ?>">
                                                    <strong><?= htmlspecialchars($net['table']) ?></strong> (<?= number_format($net['rows']) ?>)
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </details>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
