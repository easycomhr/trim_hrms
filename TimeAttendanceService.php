<?php
/**
 * TimeAttendanceService
 *
 * Dich vu xu ly nghiep vu cham cong:
 *  - Ket noi SQL Server may cham cong (ZK / BioTime - DB HRM) qua sqlsrv / PDO_SQLSRV / PHP ODBC
 *  - Keo du lieu tho (dbo.CHECKINOUT + dbo.USERINFO) va ghi vao MySQL HRMS (tbltimerecorderlog)
 *  - Xu ly tong hop cong (PreprocessData.php): tao ngay cong, ghep In/Out, tinh ca/OT/tre/som/phep
 *
 * Tuong thich PHP 5.5 -> PHP 8.3
 */
class TimeAttendanceService
{
    const DEFAULT_SQL_SERVER   = 'localhost\\SQLEXPRESS';
    const DEFAULT_SQL_PORT     = '1433';
    const DEFAULT_SQL_DATABASE = 'HRM';
    const DEFAULT_SQL_USER     = 'access';
    const DEFAULT_SQL_PASSWORD = 'access';

    /**
     * Lay thong tin cau hinh ket noi SQL Server may cham cong tu config.php (co gia tri mac dinh)
     *
     * @param array $override
     * @return array
     */
    public static function getSqlServerConfig($override = array())
    {
        global $TA_SQL_SERVER, $TA_SQL_PORT, $TA_SQL_DATABASE, $TA_SQL_USER, $TA_SQL_PASSWORD;

        $config = array(
            'server'   => !empty($TA_SQL_SERVER) ? $TA_SQL_SERVER : self::DEFAULT_SQL_SERVER,
            'port'     => !empty($TA_SQL_PORT) ? $TA_SQL_PORT : self::DEFAULT_SQL_PORT,
            'database' => !empty($TA_SQL_DATABASE) ? $TA_SQL_DATABASE : self::DEFAULT_SQL_DATABASE,
            'user'     => isset($TA_SQL_USER) && $TA_SQL_USER !== '' ? $TA_SQL_USER : self::DEFAULT_SQL_USER,
            'password' => isset($TA_SQL_PASSWORD) ? $TA_SQL_PASSWORD : self::DEFAULT_SQL_PASSWORD,
        );

        if (is_array($override)) {
            foreach ($override as $k => $v) {
                if ($v !== null && $v !== '') {
                    $config[$k] = $v;
                }
            }
        }

        return $config;
    }

    /**
     * Ghi log xu ly cham cong an toan (ho tro Windows & macOS/Linux)
     *
     * @param string $message
     * @param string $logFileName
     * @return void
     */
    public static function writeLog($message, $logFileName = 'LogTA.txt')
    {
        global $TA_LOG_PATH;

        $logDir = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'log';
        $logFile = $logDir . DIRECTORY_SEPARATOR . $logFileName;

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }

        $line = '[' . date('Y-m-d H:i:s') . '] ' . trim($message) . PHP_EOL;

        if (is_dir($logDir) && is_writable($logDir)) {
            @file_put_contents($logFile, $line, FILE_APPEND);
            return;
        }

        if (!empty($TA_LOG_PATH)) {
            $fallbackDir = dirname($TA_LOG_PATH);
            if (is_dir($fallbackDir) && is_writable($fallbackDir)) {
                @file_put_contents($TA_LOG_PATH, $line, FILE_APPEND);
            }
        }
    }

    /**
     * Chuan hoa ngay YYYY-MM-DD
     *
     * @param string $dateStr
     * @return string
     */
    public static function normalizeDate($dateStr)
    {
        $dateStr = trim((string)$dateStr);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) {
            return $dateStr;
        }
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $dateStr, $m)) {
            return $m[3] . '-' . $m[2] . '-' . $m[1];
        }
        $ts = @strtotime($dateStr);
        if ($ts !== false && $ts > 0) {
            return date('Y-m-d', $ts);
        }
        return '';
    }

    /**
     * Chuan hoa gia tri datetime tu SQL Server (string hoac DateTime) ve YYYY-MM-DD HH:MM:SS
     *
     * @param mixed $val
     * @return string
     */
    public static function formatSqlDateTime($val)
    {
        if ($val instanceof DateTime) {
            return $val->format('Y-m-d H:i:s');
        }
        $str = trim((string)$val);
        if ($str === '') {
            return '';
        }
        // Cat phan millisecond (.000) neu co
        if (preg_match('/^(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2})/', $str, $m)) {
            return $m[1];
        }
        $ts = @strtotime($str);
        if ($ts !== false && $ts > 0) {
            return date('Y-m-d H:i:s', $ts);
        }
        return $str;
    }

    /**
     * Mo ket noi toi SQL Server may cham cong
     * Thu tu uu tien: sqlsrv -> PDO_SQLSRV -> PHP ODBC (Driver 17/18/13 / Native Client 11 / SQL Server)
     *
     * @param array $overrideConfig
     * @return array
     */
    public static function connectSqlServer($overrideConfig = array())
    {
        $cfg = self::getSqlServerConfig($overrideConfig);
        $server   = $cfg['server'];
        $port     = $cfg['port'];
        $database = $cfg['database'];
        $user     = $cfg['user'];
        $password = $cfg['password'];

        $errors = array();

        // Danh sach chuoi server thu ket noi (uu tien gia tri cau hinh truoc)
        $serverCandidates = array($server);
        if ($port !== '' && strpos($server, ',') === false && strpos($server, '\\') === false) {
            $serverCandidates[] = $server . ',' . $port;
        }
        if ($port !== '' && strpos($server, '\\') !== false) {
            $parts = explode('\\', $server, 2);
            $hostOnly = $parts[0];
            $serverCandidates[] = $hostOnly . ',' . $port;
        }
        $serverCandidates = array_values(array_unique($serverCandidates));

        // 1. Thu sqlsrv extension
        if (function_exists('sqlsrv_connect')) {
            foreach ($serverCandidates as $srv) {
                $connInfo = array(
                    'Database'               => $database,
                    'UID'                    => $user,
                    'PWD'                    => $password,
                    'CharacterSet'           => 'UTF-8',
                    'LoginTimeout'           => 10,
                    'TrustServerCertificate' => true,
                );
                $conn = @sqlsrv_connect($srv, $connInfo);
                if ($conn !== false) {
                    return array(
                        'success' => true,
                        'type'    => 'sqlsrv',
                        'driver'  => 'sqlsrv (' . $srv . ')',
                        'conn'    => $conn,
                        'error'   => '',
                    );
                }
                $errs = function_exists('sqlsrv_errors') ? sqlsrv_errors() : array();
                $errMsg = (!empty($errs) && isset($errs[0]['message'])) ? $errs[0]['message'] : 'Ket noi that bai';
                $errors[] = 'sqlsrv[' . $srv . ']: ' . $errMsg;
            }
        }

        // 2. Thu PDO_SQLSRV
        if (class_exists('PDO') && in_array('sqlsrv', PDO::getAvailableDrivers())) {
            foreach ($serverCandidates as $srv) {
                try {
                    $dsn = 'sqlsrv:Server=' . $srv . ';Database=' . $database . ';TrustServerCertificate=1';
                    $pdo = new PDO($dsn, $user, $password);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    return array(
                        'success' => true,
                        'type'    => 'pdo',
                        'driver'  => 'PDO_SQLSRV (' . $srv . ')',
                        'conn'    => $pdo,
                        'error'   => '',
                    );
                } catch (Exception $e) {
                    $errors[] = 'PDO_SQLSRV[' . $srv . ']: ' . $e->getMessage();
                }
            }
        }

        // 3. Thu PHP ODBC (hoat dong tot tren Windows PHP 5.5 voi ODBC Driver 17 for SQL Server)
        if (function_exists('odbc_connect')) {
            $odbcDrivers = array(
                'ODBC Driver 17 for SQL Server',
                'ODBC Driver 18 for SQL Server',
                'ODBC Driver 13 for SQL Server',
                'SQL Server Native Client 11.0',
                'SQL Server',
            );

            foreach ($odbcDrivers as $drv) {
                foreach ($serverCandidates as $srv) {
                    $extra = ($drv === 'ODBC Driver 18 for SQL Server') ? ';TrustServerCertificate=yes' : '';
                    $dsn = 'Driver={' . $drv . '};Server=' . $srv . ';Database=' . $database . $extra . ';';
                    $conn = @odbc_connect($dsn, $user, $password);
                    if ($conn !== false) {
                        return array(
                            'success' => true,
                            'type'    => 'odbc',
                            'driver'  => 'PHP ODBC [' . $drv . '] (' . $srv . ')',
                            'conn'    => $conn,
                            'error'   => '',
                        );
                    }
                    $odbcErr = function_exists('odbc_errormsg') ? odbc_errormsg() : '';
                    if ($odbcErr !== '') {
                        $errors[] = 'ODBC[' . $drv . ' @ ' . $srv . ']: ' . $odbcErr;
                    }
                }
            }
        }

        if (empty($errors)) {
            $errors[] = 'PHP khong co driver sqlsrv, PDO_SQLSRV hoac odbc_connect.';
        }

        return array(
            'success' => false,
            'type'    => '',
            'driver'  => '',
            'conn'    => null,
            'error'   => implode(' | ', array_slice($errors, 0, 3)),
        );
    }

    /**
     * Dong ket noi SQL Server
     *
     * @param array $connInfo
     * @return void
     */
    public static function closeSqlServer($connInfo)
    {
        if (empty($connInfo) || empty($connInfo['conn'])) {
            return;
        }
        $type = isset($connInfo['type']) ? $connInfo['type'] : '';
        if ($type === 'sqlsrv' && function_exists('sqlsrv_close')) {
            @sqlsrv_close($connInfo['conn']);
        } elseif ($type === 'odbc' && function_exists('odbc_close')) {
            @odbc_close($connInfo['conn']);
        }
    }

    /**
     * Thuc thi cau truy van SELECT tren SQL Server va tra ve mang ket qua
     *
     * @param array $connInfo
     * @param string $sql
     * @return array
     */
    public static function querySqlServer($connInfo, $sql)
    {
        $type = isset($connInfo['type']) ? $connInfo['type'] : '';
        $conn = isset($connInfo['conn']) ? $connInfo['conn'] : null;

        if (!$conn) {
            return array('success' => false, 'rows' => array(), 'error' => 'Khong co ket noi SQL Server');
        }

        $rows = array();

        if ($type === 'sqlsrv') {
            $stmt = @sqlsrv_query($conn, $sql);
            if ($stmt === false) {
                $errs = function_exists('sqlsrv_errors') ? sqlsrv_errors() : array();
                $msg = (!empty($errs) && isset($errs[0]['message'])) ? $errs[0]['message'] : 'Loi truy van sqlsrv';
                return array('success' => false, 'rows' => array(), 'error' => $msg);
            }
            while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $rows[] = $r;
            }
            @sqlsrv_free_stmt($stmt);
            return array('success' => true, 'rows' => $rows, 'error' => '');
        }

        if ($type === 'pdo') {
            try {
                $stmt = $conn->query($sql);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return array('success' => true, 'rows' => $rows, 'error' => '');
            } catch (Exception $e) {
                return array('success' => false, 'rows' => array(), 'error' => $e->getMessage());
            }
        }

        if ($type === 'odbc') {
            $res = @odbc_exec($conn, $sql);
            if ($res === false) {
                $msg = function_exists('odbc_errormsg') ? odbc_errormsg($conn) : 'Loi truy van ODBC';
                return array('success' => false, 'rows' => array(), 'error' => $msg);
            }
            while ($r = @odbc_fetch_array($res)) {
                $rows[] = $r;
            }
            @odbc_free_result($res);
            return array('success' => true, 'rows' => $rows, 'error' => '');
        }

        return array('success' => false, 'rows' => array(), 'error' => 'Driver khong hop le');
    }

    /**
     * Keo du lieu tho tu bang dbo.CHECKINOUT (join dbo.USERINFO) tren SQL Server theo khoang ngay
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string|null $toDate YYYY-MM-DD
     * @param array $overrideConfig
     * @return array
     */
    public static function fetchRawLogsFromSqlServer($fromDate, $toDate = null, $overrideConfig = array())
    {
        $fromDate = self::normalizeDate($fromDate);
        $toDate   = empty($toDate) ? $fromDate : self::normalizeDate($toDate);

        if ($fromDate === '' || $toDate === '') {
            return array(
                'success' => false,
                'message' => 'Khoang ngay khong hop le',
                'driver'  => '',
                'rows'    => array(),
            );
        }

        if ($fromDate > $toDate) {
            $tmp = $fromDate;
            $fromDate = $toDate;
            $toDate = $tmp;
        }

        $nextDay = date('Y-m-d', strtotime($toDate . ' +1 day'));

        $connInfo = self::connectSqlServer($overrideConfig);
        if (!$connInfo['success']) {
            self::writeLog('ERROR connect SQL Server: ' . $connInfo['error']);
            return array(
                'success' => false,
                'message' => 'Khong the ket noi SQL Server may cham cong: ' . $connInfo['error'],
                'driver'  => '',
                'rows'    => array(),
            );
        }

        $sqlWithJoin = "SELECT " .
            "c.USERID, " .
            "u.Badgenumber, " .
            "CONVERT(varchar(19), c.CHECKTIME, 120) AS CHECKTIME_STR, " .
            "c.CHECKTYPE, " .
            "c.SENSORID, " .
            "c.LOGID " .
            "FROM dbo.CHECKINOUT c " .
            "LEFT JOIN dbo.USERINFO u ON c.USERID = u.USERID " .
            "WHERE c.CHECKTIME >= '" . $fromDate . " 00:00:00' " .
            "AND c.CHECKTIME < '" . $nextDay . " 00:00:00' " .
            "ORDER BY c.CHECKTIME ASC";

        $qRes = self::querySqlServer($connInfo, $sqlWithJoin);

        // Fallback neu DB khong co bang USERINFO -> doc truc tiep CHECKINOUT
        if (!$qRes['success']) {
            $sqlFallback = "SELECT " .
                "c.USERID, " .
                "CAST(c.USERID AS varchar(50)) AS Badgenumber, " .
                "CONVERT(varchar(19), c.CHECKTIME, 120) AS CHECKTIME_STR, " .
                "c.CHECKTYPE, " .
                "c.SENSORID, " .
                "c.LOGID " .
                "FROM dbo.CHECKINOUT c " .
                "WHERE c.CHECKTIME >= '" . $fromDate . " 00:00:00' " .
                "AND c.CHECKTIME < '" . $nextDay . " 00:00:00' " .
                "ORDER BY c.CHECKTIME ASC";
            $qRes = self::querySqlServer($connInfo, $sqlFallback);
        }

        $driverUsed = $connInfo['driver'];
        self::closeSqlServer($connInfo);

        if (!$qRes['success']) {
            self::writeLog('ERROR query dbo.CHECKINOUT [' . $fromDate . ' -> ' . $toDate . ']: ' . $qRes['error']);
            return array(
                'success' => false,
                'message' => 'Loi doc du lieu bang dbo.CHECKINOUT: ' . $qRes['error'],
                'driver'  => $driverUsed,
                'rows'    => array(),
            );
        }

        $rows = array();
        foreach ($qRes['rows'] as $r) {
            $badge = isset($r['Badgenumber']) ? trim((string)$r['Badgenumber']) : '';
            $sqlUid = isset($r['USERID']) ? trim((string)$r['USERID']) : '';
            $cardId = ($badge !== '') ? $badge : $sqlUid;

            $atDateTime = self::formatSqlDateTime(isset($r['CHECKTIME_STR']) ? $r['CHECKTIME_STR'] : '');
            if ($cardId === '' || strlen($atDateTime) < 10) {
                continue;
            }

            $onDate = substr($atDateTime, 0, 10);
            $rows[] = array(
                'employeecardid' => $cardId,
                'sql_userid'     => $sqlUid,
                'ondate'         => $onDate,
                'atdatetime'     => $atDateTime,
                'direction'      => 1,
                'checktype'      => isset($r['CHECKTYPE']) ? trim((string)$r['CHECKTYPE']) : '',
                'sensorid'       => isset($r['SENSORID']) ? trim((string)$r['SENSORID']) : '',
                'logid'          => isset($r['LOGID']) ? trim((string)$r['LOGID']) : '',
            );
        }

        return array(
            'success' => true,
            'message' => 'OK',
            'driver'  => $driverUsed,
            'rows'    => $rows,
        );
    }

    /**
     * Keo du lieu tho tu SQL Server va ghi vao bang tbltimerecorderlog trong MySQL HRMS
     * Tu dong map Badgenumber -> tblusers.employeecardid -> userid va chong insert trung
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string|null $toDate YYYY-MM-DD
     * @param string|null $employeeID Ma nhan vien (neu chi dong bo cho 1 nguoi)
     * @param array $overrideConfig
     * @return array
     */
    public static function syncRawLogs($fromDate, $toDate = null, $employeeID = null, $overrideConfig = array())
    {
        global $db, $selectedDatabase;

        $fromDate = self::normalizeDate($fromDate);
        $toDate   = empty($toDate) ? $fromDate : self::normalizeDate($toDate);

        if ($fromDate === '' || $toDate === '') {
            return array(
                'success'           => false,
                'message'           => 'Tu ngay / Den ngay khong hop le',
                'driver'            => '',
                'from_date'         => $fromDate,
                'to_date'           => $toDate,
                'scanned'           => 0,
                'inserted'          => 0,
                'skipped_duplicate' => 0,
                'skipped_unmapped'  => 0,
            );
        }

        if ($fromDate > $toDate) {
            $tmp = $fromDate;
            $fromDate = $toDate;
            $toDate = $tmp;
        }

        // Buoc 1: Keo du lieu tho tu SQL Server
        $fetchRes = self::fetchRawLogsFromSqlServer($fromDate, $toDate, $overrideConfig);
        if (!$fetchRes['success']) {
            return array(
                'success'           => false,
                'message'           => $fetchRes['message'],
                'driver'            => $fetchRes['driver'],
                'from_date'         => $fromDate,
                'to_date'           => $toDate,
                'scanned'           => 0,
                'inserted'          => 0,
                'skipped_duplicate' => 0,
                'skipped_unmapped'  => 0,
            );
        }

        $rawLogs = $fetchRes['rows'];
        $totalScanned = count($rawLogs);
        $dbLabel = !empty($selectedDatabase) ? $selectedDatabase : 'trim';

        if ($totalScanned === 0) {
            self::writeLog($dbLabel . ' [' . $fromDate . ' -> ' . $toDate . '] (' . $fetchRes['driver'] . '): Scanned 0 records, Inserted 0 records.');
            return array(
                'success'           => true,
                'message'           => 'Khong co du lieu cham cong trong khoang ngay nay.',
                'driver'            => $fetchRes['driver'],
                'from_date'         => $fromDate,
                'to_date'           => $toDate,
                'scanned'           => 0,
                'inserted'          => 0,
                'skipped_duplicate' => 0,
                'skipped_unmapped'  => 0,
            );
        }

        // Buoc 2: Tai danh sach nhan vien tu tblusers de map employeecardid -> userid
        $safeFrom = DB_escape_string($fromDate);
        $safeTo   = DB_escape_string($toDate);

        $sqlUsers = "SELECT userid, employeecardid FROM tblusers " .
            "WHERE employeecardid IS NOT NULL AND employeecardid <> '' " .
            "AND (terminatedate='0000-00-00' OR terminatedate='' OR terminatedate IS NULL OR terminatedate>='" . $safeFrom . "') ";
        if (!empty($employeeID)) {
            $sqlUsers .= "AND userid='" . DB_escape_string($employeeID) . "' ";
        }
        $sqlUsers .= "ORDER BY probationstart DESC";

        $resUsers = DB_query($sqlUsers, $db);
        $mapCardExact = array();
        $mapCardTrimZero = array();

        if ($resUsers) {
            while ($uRow = DB_fetch_array($resUsers)) {
                $cardKey = trim((string)$uRow['employeecardid']);
                $uid = trim((string)$uRow['userid']);
                if ($cardKey === '' || $uid === '') {
                    continue;
                }
                if (!isset($mapCardExact[$cardKey])) {
                    $mapCardExact[$cardKey] = array(
                        'userid'         => $uid,
                        'employeecardid' => $cardKey,
                    );
                }
                $trimZero = ltrim($cardKey, '0');
                if ($trimZero !== '' && !isset($mapCardTrimZero[$trimZero])) {
                    $mapCardTrimZero[$trimZero] = array(
                        'userid'         => $uid,
                        'employeecardid' => $cardKey,
                    );
                }
            }
            @DB_free_result($resUsers);
        }

        // Buoc 3: Tai cac log da ton tai trong tbltimerecorderlog de chong trung lap
        $sqlExisting = "SELECT employeecardid, userid, atdatetime FROM tbltimerecorderlog " .
            "WHERE ondate >= '" . $safeFrom . "' AND ondate <= '" . $safeTo . "'";
        if (!empty($employeeID)) {
            $sqlExisting .= " AND userid='" . DB_escape_string($employeeID) . "'";
        }

        $resExisting = DB_query($sqlExisting, $db);
        $existingMap = array();
        if ($resExisting) {
            while ($ex = DB_fetch_array($resExisting)) {
                $exDt = trim((string)$ex['atdatetime']);
                $exCard = trim((string)$ex['employeecardid']);
                $exUid = trim((string)$ex['userid']);
                if ($exCard !== '') {
                    $existingMap['C:' . $exCard . '|' . $exDt] = true;
                }
                if ($exUid !== '') {
                    $existingMap['U:' . $exUid . '|' . $exDt] = true;
                }
            }
            @DB_free_result($resExisting);
        }

        // Buoc 4: Loc & ghi vao tbltimerecorderlog
        $insertedCount = 0;
        $skippedDuplicate = 0;
        $skippedUnmapped = 0;

        foreach ($rawLogs as $item) {
            $rawCard = trim((string)$item['employeecardid']);
            $matchedUser = null;

            if ($rawCard !== '' && isset($mapCardExact[$rawCard])) {
                $matchedUser = $mapCardExact[$rawCard];
            } else {
                $rawCardTrimZero = ltrim($rawCard, '0');
                if ($rawCardTrimZero !== '' && isset($mapCardTrimZero[$rawCardTrimZero])) {
                    $matchedUser = $mapCardTrimZero[$rawCardTrimZero];
                }
            }

            if ($matchedUser === null) {
                $skippedUnmapped++;
                continue;
            }

            $userid = $matchedUser['userid'];
            $cardToSave = $matchedUser['employeecardid'];
            $onDate = $item['ondate'];
            $atDateTime = $item['atdatetime'];
            $direction = (int)$item['direction'];

            $keyCard = 'C:' . $cardToSave . '|' . $atDateTime;
            $keyUser = 'U:' . $userid . '|' . $atDateTime;

            if (isset($existingMap[$keyCard]) || isset($existingMap[$keyUser])) {
                $skippedDuplicate++;
                continue;
            }

            $sqlInsert = "INSERT INTO tbltimerecorderlog (userid, ondate, atdatetime, employeecardid, direction) VALUES (" .
                "'" . DB_escape_string($userid) . "', " .
                "'" . DB_escape_string($onDate) . "', " .
                "'" . DB_escape_string($atDateTime) . "', " .
                "'" . DB_escape_string($cardToSave) . "', " .
                $direction .
                ")";

            $ok = DB_query($sqlInsert, $db);
            if ($ok) {
                $insertedCount++;
                $existingMap[$keyCard] = true;
                $existingMap[$keyUser] = true;
            }
        }

        self::writeLog(
            $dbLabel . ' [' . $fromDate . ' -> ' . $toDate . '] (' . $fetchRes['driver'] . '): ' .
            'Scanned=' . $totalScanned .
            ', Inserted=' . $insertedCount .
            ', Duplicate=' . $skippedDuplicate .
            ', Unmapped=' . $skippedUnmapped
        );

        return array(
            'success'           => true,
            'message'           => 'Dong bo thanh cong',
            'driver'            => $fetchRes['driver'],
            'from_date'         => $fromDate,
            'to_date'           => $toDate,
            'scanned'           => $totalScanned,
            'inserted'          => $insertedCount,
            'skipped_duplicate' => $skippedDuplicate,
            'skipped_unmapped'  => $skippedUnmapped,
        );
    }

    /**
     * Khoi tao cac dong ngay lam viec trong trong tbluserworkhours cho 1 nhan vien
     *
     * @param string $employeeID
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @return void
     */
    public static function createWorkDayForUser($employeeID, $fromDate, $toDate)
    {
        if (function_exists('CreateWorkDayForOneUser')) {
            CreateWorkDayForOneUser($employeeID, $fromDate, $toDate);
            return;
        }

        global $db;
        $numOfDay = (int)floor((strtotime($toDate) - strtotime($fromDate)) / 86400);
        $defaultShiftKeyID = 1;
        $safeEmp = DB_escape_string($employeeID);

        for ($i = 0; $i <= $numOfDay; $i++) {
            $onDate = date('Y-m-d', strtotime($fromDate . ' +' . $i . ' day'));
            if (function_exists('isTerminateOnDate') && isTerminateOnDate($employeeID, $onDate)) {
                continue;
            }

            $sql = "SELECT userworkhourid FROM tbluserworkhours WHERE userid='" . $safeEmp . "' AND dateworked='" . $onDate . "'";
            $workHourResult = DB_query($sql, $db);

            if (DB_num_rows($workHourResult) == 0) {
                $sqlInsert = "INSERT INTO tbluserworkhours (userid, dateworked, shiftid) VALUES ('" . $safeEmp . "', '" . $onDate . "', " . $defaultShiftKeyID . ")";
                DB_query($sqlInsert, $db);
            }

            if ($workHourResult) {
                @DB_free_result($workHourResult);
            }
        }
    }

    /**
     * Ghep gio Vao (In dau ngay) va Ra (Out cuoi ngay) tu tbltimerecorderlog vao tbluserworkhours
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $employeeID
     * @return void
     */
    public static function matchInOutLogs($fromDate, $toDate, $employeeID = '')
    {
        if (function_exists('FindInOutTimeRecorderLogByWorkHourEmpty')) {
            FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate, $employeeID);
        }
    }

    /**
     * Tinh toan lai ca lam viec, Tang ca (OT), Di tre / Ve som, Nghi phep tu dong
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $employeeID
     * @return void
     */
    public static function recalculateShifts($fromDate, $toDate, $employeeID = '')
    {
        if (function_exists('RecalculateShiftForMarkedRecords')) {
            RecalculateShiftForMarkedRecords($fromDate, $toDate, $employeeID);
        }
    }

    /**
     * Xu ly tong hop du lieu cham cong cho chuc nang PreprocessData.php:
     *  1. (Tuy chon) Keo log tho tu SQL Server may cham cong -> tbltimerecorderlog
     *  2. Khoi tao ngay cong (tbluserworkhours)
     *  3. Ghep gio Vao / Ra tu tbltimerecorderlog
     *  4. Tinh toan ca, OT, di tre / ve som, nghi phep
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $processBy 'All' hoac 'Employee'
     * @param string $employeeID Ma nhan vien (khi $processBy == 'Employee')
     * @param bool $isReadLog Co keo du lieu tu SQL Server may cham cong hay khong
     * @return array
     */
    public static function processAttendance($fromDate, $toDate, $processBy = 'All', $employeeID = '', $isReadLog = false)
    {
        global $db;

        $fromDate = self::normalizeDate($fromDate);
        $toDate   = self::normalizeDate($toDate);

        if ($fromDate === '' || $toDate === '') {
            return array(
                'success' => false,
                'msg'     => 'Vui long chon Tu ngay va Den ngay hop le!',
                'message' => 'Vui long chon Tu ngay va Den ngay hop le!',
            );
        }

        if ($fromDate > $toDate) {
            $tmp = $fromDate;
            $fromDate = $toDate;
            $toDate = $tmp;
        }

        if ($processBy === 'Employee' && trim((string)$employeeID) === '') {
            return array(
                'success' => false,
                'msg'     => 'Vui long nhap Ma nhan vien!',
                'message' => 'Vui long nhap Ma nhan vien!',
            );
        }

        // Kỳ công đã khóa => chặn xử lý lại (bảo vệ số liệu tính lương)
        include_once(dirname(__FILE__) . '/includes/TimesheetSummary.inc');
        foreach (array($fromDate, $toDate) as $chkDate) {
            if (IsTimesheetPeriodLocked($chkDate)) {
                $m = 'Kỳ công ' . substr($chkDate, 5, 2) . '/' . substr($chkDate, 0, 4) . ' đã khóa. Vui lòng mở khóa tại [B4] Tổng hợp công tháng trước khi xử lý lại.';
                return array('success' => false, 'msg' => $m, 'message' => $m);
            }
        }

        $scanStats = array(
            'driver'            => '',
            'scanned'           => 0,
            'inserted'          => 0,
            'skipped_duplicate' => 0,
            'skipped_unmapped'  => 0,
        );

        // Buoc 1: Keo du lieu tho tu SQL Server may cham cong neu co tick chon
        if ($isReadLog) {
            $targetEmp = ($processBy === 'Employee') ? trim((string)$employeeID) : null;
            $syncRes = self::syncRawLogs($fromDate, $toDate, $targetEmp);
            if (!$syncRes['success']) {
                return array(
                    'success' => false,
                    'msg'     => $syncRes['message'],
                    'message' => $syncRes['message'],
                );
            }
            $scanStats['driver']            = $syncRes['driver'];
            $scanStats['scanned']           = $syncRes['scanned'];
            $scanStats['inserted']          = $syncRes['inserted'];
            $scanStats['skipped_duplicate'] = $syncRes['skipped_duplicate'];
            $scanStats['skipped_unmapped']  = $syncRes['skipped_unmapped'];
        }

        // Buoc 2: Xu ly cong
        $processedUsers = 0;
        $sqlExecuted = '';

        if ($processBy === 'Employee') {
            $emp = trim((string)$employeeID);
            self::createWorkDayForUser($emp, $fromDate, $toDate);
            self::matchInOutLogs($fromDate, $toDate, $emp);
            self::recalculateShifts($fromDate, $toDate, $emp);
            $processedUsers = 1;
        } else {
            $safeFrom = DB_escape_string($fromDate);
            $sql = "SELECT userid FROM tblusers WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate='' OR terminatedate IS NULL OR terminatedate>'" . $safeFrom . "')";
            $sqlExecuted = $sql;
            $result = DB_query($sql, $db);

            if ($result) {
                while ($row = DB_fetch_array($result)) {
                    $uid = $row['userid'];
                    self::createWorkDayForUser($uid, $fromDate, $toDate);
                    self::matchInOutLogs($fromDate, $toDate, $uid);
                    self::recalculateShifts($fromDate, $toDate, $uid);
                    $processedUsers++;
                }
                @DB_free_result($result);
            }
        }

        // Buoc 3: Tinh ky hieu cong ngay (X, P, PN, L, KL, ERR...) + co loi quet the
        $symStats = ComputeDailyAttendanceSymbols($fromDate, $toDate, $processBy === 'Employee' ? trim((string)$employeeID) : '');

        return array(
            'success'           => true,
            'symbols'           => $symStats,
            'count'             => $processedUsers,
            'driver'            => $scanStats['driver'],
            'scanned_logs'      => $scanStats['scanned'],
            'inserted_logs'     => $scanStats['inserted'],
            'skipped_duplicate' => $scanStats['skipped_duplicate'],
            'skipped_unmapped'  => $scanStats['skipped_unmapped'],
            'sql'               => $sqlExecuted,
        );
    }
}
?>
