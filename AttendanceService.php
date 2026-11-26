<?php
#[\AllowDynamicProperties]
class AttendanceService
{
    /**
     * Đường dẫn mặc định tới file Access máy chấm công trong thư mục ta/ của source
     */
    const DEFAULT_MDB_RELATIVE_PATH = 'ta/MITACOACCESS.mdb';
    //const LEGACY_MDB_PATH = 'C:\\Program Files (x86)\\MitaProV2\\MITACOACCESS.mdb';
    const LEGACY_MDB_PATH = 'C:\\Program Files (x86)\\MitaProV2\\Data\\MITACOACCESS.mdb';

    /**
     * Lấy đường dẫn file database máy chấm công (.mdb)
     * Ưu tiên file trong thư mục ta/MITACOACCESS.mdb của source code
     *
     * @param string|null $customPath
     * @return string
     */
    public static function getMdbFilePath($customPath = null)
    {
        if (!empty($customPath) && file_exists($customPath)) {
            return $customPath;
        }

        $sourceMdbPath = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'ta' . DIRECTORY_SEPARATOR . 'MITACOACCESS.mdb';
        if (file_exists($sourceMdbPath)) {
            return $sourceMdbPath;
        }

        if (file_exists(self::DEFAULT_MDB_RELATIVE_PATH)) {
            return self::DEFAULT_MDB_RELATIVE_PATH;
        }

        return self::LEGACY_MDB_PATH;
    }

    /**
     * Ghi log xử lý chấm công an toàn (hỗ trợ cả môi trường macOS/Linux và Windows)
     *
     * @param string $message
     * @return void
     */
    public static function writeTALog($message)
    {
        global $TA_LOG_PATH;

        $logFile = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'log' . DIRECTORY_SEPARATOR . 'LogTA.txt';
        $logDir = dirname($logFile);

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }

        if (is_dir($logDir) && is_writable($logDir)) {
            @file_put_contents($logFile, $message, FILE_APPEND);
            return;
        }

        if (!empty($TA_LOG_PATH) && is_dir(dirname($TA_LOG_PATH)) && is_writable(dirname($TA_LOG_PATH))) {
            @file_put_contents($TA_LOG_PATH, $message, FILE_APPEND);
        }
    }

    /**
     * Đọc dữ liệu bảng CheckInOut từ file Access (.mdb) theo khoảng ngày [$fromDate, $toDate]
     * Hỗ trợ tự động:
     * 1. ODBC Driver trên Windows (nếu có Microsoft Access Driver)
     * 2. Pure PHP Jet 4 Binary Reader (đọc trực tiếp file .mdb trên mọi HĐH macOS/Linux/Windows không cần cài ODBC)
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string|null $toDate YYYY-MM-DD (nếu null sẽ lấy bằng $fromDate)
     * @param string|null $mdbFilePath
     * @return array
     */
    public static function readLogFromMdb($fromDate, $toDate = null, $mdbFilePath = null)
    {
        if (empty($toDate)) {
            $toDate = $fromDate;
        }

        $fileName = self::getMdbFilePath($mdbFilePath);
        if (!file_exists($fileName)) {
            self::writeTALog("\n[" . date('Y-m-d H:i:s') . "] Cannot open MDB file at: $fileName\n");
            return array(
                'success' => false,
                'message' => 'Can not read database file at ' . $fileName,
                'rows'    => array(),
            );
        }

        // Thử đọc qua ODBC nếu đang chạy trên Windows và có cài đặt ODBC Access Driver
        if (DIRECTORY_SEPARATOR === '\\' && function_exists('odbc_connect')) {
            $dbAccess = @odbc_connect(
                "DRIVER={Microsoft Access Driver (*.mdb)}; DBQ=$fileName",
                "ADODB.Connection",
                "Wse@2021!#$",
                SQL_CUR_USE_ODBC
            );

            if ($dbAccess) {
                $sqlAccess = "SELECT C.MaChamCong, C.NgayCham, FORMAT(C.GioCham,'yyyy-mm-dd') AS ATDATE, FORMAT(C.GioCham,'hh:mm:ss') AS ATTIME " .
                    "FROM CheckInOut C " .
                    "WHERE FORMAT(C.GioCham,'yyyy-mm-dd') >= '$fromDate' AND FORMAT(C.GioCham,'yyyy-mm-dd') <= '$toDate' " .
                    "ORDER BY C.GioCham";

                $resultAccess = @odbc_exec($dbAccess, $sqlAccess);
                if ($resultAccess) {
                    $rows = array();
                    while ($row = odbc_fetch_array($resultAccess)) {
                        $cardId = trim((string)$row['MaChamCong']);
                        $onDate = !empty($row['ATDATE']) ? $row['ATDATE'] : $fromDate;
                        $atTime = $row['ATTIME'];
                        if ($cardId === '' || empty($atTime)) {
                            continue;
                        }
                        $rows[] = array(
                            'employeecardid' => $cardId,
                            'ondate'         => $onDate,
                            'direction'      => 1,
                            'atdatetime'     => $onDate . ' ' . $atTime,
                        );
                    }
                    @odbc_close($dbAccess);
                    return array(
                        'success' => true,
                        'rows'    => $rows,
                    );
                }
                @odbc_close($dbAccess);
            }
        }

        // Đọc trực tiếp cấu trúc nhị phân Jet 4 (Standard Jet DB) của file MITACOACCESS.mdb
        $rows = self::readJet4CheckInOut($fileName, $fromDate, $toDate);
        return array(
            'success' => true,
            'rows'    => $rows,
        );
    }

    /**
     * Đọc trực tiếp bảng CheckInOut từ file Microsoft Access Jet 4 (.mdb) bằng PHP thuần
     * Cấu trúc bảng CheckInOut (Jet 4, Page size = 4096 bytes):
     * - Col 0: ID (LongInt, offset 0, 4 bytes)
     * - Col 1: MaChamCong (LongInt, offset 4, 4 bytes)
     * - Col 2: NgayCham (DateTime Double OLE, offset 8, 8 bytes)
     * - Col 3: GioCham (DateTime Double OLE, offset 16, 8 bytes)
     *
     * @param string $fileName
     * @param string|null $fromDate YYYY-MM-DD
     * @param string|null $toDate YYYY-MM-DD
     * @return array
     */
    public static function readJet4CheckInOut($fileName, $fromDate = null, $toDate = null)
    {
        $fp = @fopen($fileName, 'rb');
        if (!$fp) {
            return array();
        }

        $stat = fstat($fp);
        $fileSize = isset($stat['size']) ? (int)$stat['size'] : 0;
        $pageSize = 4096;
        $numPages = intdiv($fileSize, $pageSize);

        // Tìm trang TDEF (0x02 0x01) của bảng CheckInOut (mặc định là page 99 trong MITACOACCESS.mdb)
        $checkInOutTdefPage = 99;
        $needleMaCC = "M\x00a\x00C\x00h\x00a\x00m\x00C\x00o\x00n\x00g\x00";
        $needleGioCham = "G\x00i\x00o\x00C\x00h\x00a\x00m\x00";

        // Kiểm tra nhanh page 99 trước, nếu không khớp mới quét tìm TDEF page
        if ($numPages > 99) {
            fseek($fp, 99 * $pageSize);
            $p99 = fread($fp, $pageSize);
            if (strlen($p99) === $pageSize && $p99[0] === "\x02" && $p99[1] === "\x01" && strpos($p99, $needleGioCham) !== false) {
                $checkInOutTdefPage = 99;
            } else {
                $checkInOutTdefPage = null;
            }
        } else {
            $checkInOutTdefPage = null;
        }

        if ($checkInOutTdefPage === null) {
            for ($p = 2; $p < $numPages; $p++) {
                fseek($fp, $p * $pageSize);
                $page = fread($fp, $pageSize);
                if (strlen($page) < $pageSize) {
                    break;
                }
                if ($page[0] === "\x02" && $page[1] === "\x01") {
                    $numCols = unpack('v', substr($page, 45, 2))[1];
                    if ($numCols <= 15 && strpos($page, $needleMaCC) !== false && strpos($page, $needleGioCham) !== false) {
                        $checkInOutTdefPage = $p;
                        break;
                    }
                }
            }
        }

        if ($checkInOutTdefPage === null) {
            fclose($fp);
            return array();
        }

        // Mốc thời gian OLE Automation Date: 1899-12-30 00:00:00 UTC
        $baseTimestamp = gmmktime(0, 0, 0, 12, 30, 1899);
        $rows = array();

        for ($p = 0; $p < $numPages; $p++) {
            fseek($fp, $p * $pageSize);
            $page = fread($fp, $pageSize);
            if (strlen($page) < $pageSize) {
                break;
            }

            // Trang dữ liệu (Data Page) trong Jet 4 bắt đầu bằng 0x01 0x01
            if ($page[0] !== "\x01" || $page[1] !== "\x01") {
                continue;
            }

            $ownerTdef = unpack('V', substr($page, 4, 4))[1];
            if ($ownerTdef !== $checkInOutTdefPage) {
                continue;
            }

            $numRecs = unpack('v', substr($page, 12, 2))[1];
            for ($r = 0; $r < $numRecs; $r++) {
                $recOffsetRaw = unpack('v', substr($page, 14 + ($r * 2), 2))[1];
                // Bỏ qua bản ghi đã xóa (0x8000) hoặc bản ghi overflow pointer (0x4000)
                if (($recOffsetRaw & 0x8000) || ($recOffsetRaw & 0x4000)) {
                    continue;
                }

                $recOffset = $recOffsetRaw & 0x0FFF;
                if ($recOffset + 26 > $pageSize) {
                    continue;
                }

                // 2 byte đầu của record trong Jet 4 là số lượng cột; tiếp theo là dữ liệu các cột cố định
                $maChamCong = unpack('l', substr($page, $recOffset + 2 + 4, 4))[1];
                $gioChamVal = unpack('e', substr($page, $recOffset + 2 + 16, 8))[1];

                if ($maChamCong <= 0 || $gioChamVal <= 0) {
                    continue;
                }

                $days = (int)$gioChamVal;
                $frac = abs($gioChamVal - $days);
                $secs = (int)round($frac * 86400);
                $ts = $baseTimestamp + ($days * 86400) + $secs;

                $onDate = gmdate('Y-m-d', $ts);
                if ($fromDate !== null && $onDate < $fromDate) {
                    continue;
                }
                if ($toDate !== null && $onDate > $toDate) {
                    continue;
                }

                $atTime = gmdate('H:i:s', $ts);
                $rows[] = array(
                    'employeecardid' => (string)$maChamCong,
                    'ondate'         => $onDate,
                    'direction'      => 1,
                    'atdatetime'     => $onDate . ' ' . $atTime,
                );
            }
        }

        fclose($fp);

        // Sắp xếp tăng dần theo thời gian chấm công (atdatetime)
        usort($rows, function ($a, $b) {
            return strcmp($a['atdatetime'], $b['atdatetime']);
        });

        return $rows;
    }

    /**
     * Đọc danh sách nhân viên từ bảng NhanVien trong file Access (.mdb)
     *
     * @param string|null $mdbFilePath
     * @return array Mảng [MaChamCong => ['MaChamCong' => int, 'MaNhanVien' => string, 'TenNhanVien' => string, 'TenChamCong' => string]]
     */
    public static function readEmployeesFromMdb($mdbFilePath = null)
    {
        $fileName = self::getMdbFilePath($mdbFilePath);
        if (!file_exists($fileName)) {
            return array();
        }

        $fp = @fopen($fileName, 'rb');
        if (!$fp) {
            return array();
        }

        $stat = fstat($fp);
        $pageSize = 4096;
        $numPages = intdiv((int)$stat['size'], $pageSize);
        $tdefPage = 222; // Bảng NhanVien trong MITACOACCESS.mdb

        $employees = array();
        for ($p = 0; $p < $numPages; $p++) {
            fseek($fp, $p * $pageSize);
            $dp = fread($fp, $pageSize);
            if (strlen($dp) < $pageSize) {
                break;
            }
            if ($dp[0] !== "\x01" || $dp[1] !== "\x01") {
                continue;
            }
            if (unpack('V', substr($dp, 4, 4))[1] !== $tdefPage) {
                continue;
            }

            $nrecs = unpack('v', substr($dp, 12, 2))[1];
            for ($r = 0; $r < $nrecs; $r++) {
                $roffRaw = unpack('v', substr($dp, 14 + ($r * 2), 2))[1];
                if ($roffRaw & 0x8000) {
                    continue;
                }

                $targetPage = $dp;
                $targetRecIdx = $r;
                if ($roffRaw & 0x4000) {
                    $ptrOff = $roffRaw & 0x0FFF;
                    $ovRec = ord($dp[$ptrOff]);
                    $ovPage = unpack('V', substr($dp, $ptrOff + 1, 3) . "\x00")[1];
                    fseek($fp, $ovPage * $pageSize);
                    $targetPage = fread($fp, $pageSize);
                    $targetRecIdx = $ovRec;
                    $roffRaw = unpack('v', substr($targetPage, 14 + ($targetRecIdx * 2), 2))[1];
                }

                $start = $roffRaw & 0x0FFF;
                $end = ($targetRecIdx === 0)
                    ? $pageSize
                    : (unpack('v', substr($targetPage, 14 + (($targetRecIdx - 1) * 2), 2))[1] & 0x0FFF);
                if ($end <= $start) {
                    continue;
                }

                $rec = substr($targetPage, $start, $end - $start);
                if (strlen($rec) < 10) {
                    continue;
                }

                $rNcols = unpack('v', substr($rec, 0, 2))[1];
                $nullBmpLen = intdiv($rNcols + 7, 8);
                $maChamCong = unpack('l', substr($rec, 2, 4))[1];

                $varCntPos = strlen($rec) - $nullBmpLen - 2;
                if ($varCntPos < 0) {
                    continue;
                }
                $varCnt = unpack('v', substr($rec, $varCntPos, 2))[1];
                $varOffsets = array();
                for ($v = 0; $v <= $varCnt; $v++) {
                    $posV = strlen($rec) - $nullBmpLen - 4 - ($v * 2);
                    if ($posV >= 0) {
                        $varOffsets[] = unpack('v', substr($rec, $posV, 2))[1];
                    }
                }

                $decodeVar = function ($idx) use ($rec, $varOffsets) {
                    if (!isset($varOffsets[$idx]) || !isset($varOffsets[$idx + 1])) {
                        return '';
                    }
                    $s = $varOffsets[$idx];
                    $e = $varOffsets[$idx + 1];
                    if ($e <= $s) {
                        return '';
                    }
                    $raw = substr($rec, $s, $e - $s);
                    if (substr($raw, 0, 2) === "\xff\xfe") {
                        return trim(substr($raw, 2));
                    }
                    return trim(mb_convert_encoding($raw, 'UTF-8', 'UTF-16LE'));
                };

                $employees[$maChamCong] = array(
                    'MaChamCong'  => $maChamCong,
                    'MaNhanVien'  => $decodeVar(0),
                    'TenNhanVien' => $decodeVar(1),
                    'TenChamCong' => $decodeVar(2),
                );
            }
        }

        fclose($fp);
        ksort($employees);
        return $employees;
    }

    /**
     * Đồng bộ và cập nhật cột employeecardid cho bảng tblusers dựa trên dữ liệu máy chấm công (ta/MITACOACCESS.mdb)
     *
     * @param string|null $mdbFilePath
     * @return array
     */
    public static function syncEmployeeCardId($mdbFilePath = null)
    {
        global $db;

        $mccEmployees = self::readEmployeesFromMdb($mdbFilePath);
        if (empty($mccEmployees)) {
            return array(
                'success' => false,
                'message' => 'Không đọc được danh sách nhân viên từ file MITACOACCESS.mdb',
                'updated' => 0,
            );
        }

        $normalizeName = function ($str) {
            if (empty($str)) {
                return '';
            }
            $str = mb_strtolower(trim($str), 'UTF-8');
            if (function_exists('convert_vi_to_en')) {
                $str = strtolower(convert_vi_to_en($str));
            }
            $str = preg_replace('/\s+/', ' ', $str);
            return $str;
        };

        // Map tên nhân viên chuẩn hóa -> MaChamCong và Map MaChamCong -> Tên nhân viên chuẩn hóa
        $nameToCard = array();
        $cardToName = array();
        foreach ($mccEmployees as $cardId => $emp) {
            $normTenNV = $normalizeName($emp['TenNhanVien']);
            if ($normTenNV !== '') {
                $nameToCard[$normTenNV] = (string)$cardId;
                $cardToName[(string)$cardId] = $normTenNV;
            }
        }

        $sqlUsers = "SELECT userid, realname, employeecardid FROM tblusers WHERE sys=0 ORDER BY userid";
        $users = BaseService::getList($sqlUsers);

        $updatedCount = 0;
        $updatedDetails = array();

        foreach ($users as $u) {
            $userid = $u['userid'];
            $realname = $u['realname'];
            $curCard = isset($u['employeecardid']) ? trim((string)$u['employeecardid']) : '';
            $normUser = $normalizeName($realname);

            $targetCard = $curCard;

            // Nếu tìm thấy chính xác tên trong MCC NhanVien -> lấy MaChamCong chuẩn
            if ($normUser !== '' && isset($nameToCard[$normUser])) {
                $targetCard = $nameToCard[$normUser];
            } elseif ($curCard !== '' && isset($cardToName[$curCard])) {
                // Nếu employeecardid hiện tại thuộc về 1 nhân viên khác trong MCC (như NV0050=50, NV0071..NV0077=71..77)
                // và không phải trường hợp đổi họ Phan/Phạm Thị Diệu (NV0062, card=98)
                if ($userid !== 'NV0062' && $cardToName[$curCard] !== $normUser) {
                    $targetCard = null;
                }
            }

            if ($targetCard !== $curCard && !($targetCard === null && $curCard === '')) {
                if ($targetCard === null) {
                    $sqlUpd = "UPDATE tblusers SET employeecardid = NULL WHERE userid = '" . DB_escape_string($userid) . "'";
                } else {
                    $sqlUpd = "UPDATE tblusers SET employeecardid = '" . DB_escape_string($targetCard) . "' WHERE userid = '" . DB_escape_string($userid) . "'";
                }
                DB_query($sqlUpd, $db);
                $updatedCount++;
                $updatedDetails[] = array(
                    'userid'   => $userid,
                    'realname' => $realname,
                    'old_card' => $curCard,
                    'new_card' => $targetCard,
                );
            }
        }

        return array(
            'success' => true,
            'updated' => $updatedCount,
            'details' => $updatedDetails,
        );
    }

    /**
     * Quét và lưu log chấm công từ máy chấm công (ta/MITACOACCESS.mdb) vào bảng tbltimerecorderlog
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string|null $toDate YYYY-MM-DD
     * @param string|null $employeeID Mã nhân viên (nếu chỉ lấy cho 1 nhân viên)
     * @param string|null $mdbFilePath Đường dẫn file .mdb tùy chỉnh
     * @return array
     */
    public static function scanTimeRecorderLog($fromDate, $toDate = null, $employeeID = null, $mdbFilePath = null)
    {
        global $selectedDatabase;
		
		if(!$mdbFilePath) {
			// TODO [TEST LOCAL]: tạm trỏ tới file mẫu tmp/MITACOACCESS.mdb để kiểm tra, trả về LEGACY_MDB_PATH khi deploy
			$mdbFilePath = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'MITACOACCESS.mdb';
			//$mdbFilePath = self::LEGACY_MDB_PATH;
		}
		
        if (empty($toDate)) {
            $toDate = $fromDate;
        }

        // Tự động đồng bộ mã chấm công (employeecardid) cho tblusers từ file .mdb
        self::syncEmployeeCardId($mdbFilePath);

        $mdbResult = self::readLogFromMdb($fromDate, $toDate, $mdbFilePath);

        if (!$mdbResult['success']) {
            return array(
                'success'  => false,
                'message'  => $mdbResult['message'],
                'scanned'  => 0,
                'inserted' => 0,
            );
        }

        $rawLogs = $mdbResult['rows'];
        if (empty($rawLogs)) {
            self::writeTALog("\n $selectedDatabase [$fromDate -> $toDate]: Scanned 0 record \n");
            return array(
                'success'  => true,
                'scanned'  => 0,
                'inserted' => 0,
            );
        }

        // Lấy danh sách nhân viên có mã chấm công (employeecardid) hợp lệ
        $sqlUser = "SELECT userid, employeecardid, probationstart, terminatedate FROM tblusers " .
            "WHERE employeecardid IS NOT NULL AND employeecardid <> '' " .
            "AND (terminatedate='0000-00-00' OR terminatedate='' OR terminatedate>='$fromDate') ";
        if (!empty($employeeID)) {
            $sqlUser .= " AND userid='" . DB_escape_string($employeeID) . "' ";
        }
        $sqlUser .= " ORDER BY probationstart DESC";
        $userRows = BaseService::getList($sqlUser);

        // Map employeecardid -> userid
        $mapCardToUser = array();
        foreach ($userRows as $uRow) {
            $cardKey = trim((string)$uRow['employeecardid']);
            if ($cardKey !== '' && !isset($mapCardToUser[$cardKey])) {
                $mapCardToUser[$cardKey] = $uRow['userid'];
            }
        }

        // Lấy danh sách log đã tồn tại trong tbltimerecorderlog trong khoảng ngày để tránh insert trùng
        $sqlTALog = "SELECT timerecorderlogid, employeecardid, userid, atdatetime FROM `tbltimerecorderlog` " .
            "WHERE `ondate` >= '$fromDate' AND `ondate` <= '$toDate'";
        if (!empty($employeeID)) {
            $sqlTALog .= " AND userid='" . DB_escape_string($employeeID) . "'";
        }
        $existingLogs = BaseService::getList($sqlTALog);
        $existingMap = array();
        foreach ($existingLogs as $ex) {
            $keyCard = trim((string)$ex['employeecardid']) . '_' . $ex['atdatetime'];
            $keyUser = trim((string)$ex['userid']) . '_' . $ex['atdatetime'];
            $existingMap[$keyCard] = true;
            $existingMap[$keyUser] = true;
        }

        $insertList = array();
        foreach ($rawLogs as $item) {
            $cardId = trim((string)$item['employeecardid']);
            if ($cardId === '' || !isset($mapCardToUser[$cardId])) {
                continue;
            }

            $userid = $mapCardToUser[$cardId];
            $keyCard = $cardId . '_' . $item['atdatetime'];
            $keyUser = $userid . '_' . $item['atdatetime'];

            if (isset($existingMap[$keyCard]) || isset($existingMap[$keyUser])) {
                continue;
            }

            $existingMap[$keyCard] = true;
            $existingMap[$keyUser] = true;

            $item['userid'] = $userid;
            $insertList[] = $item;
        }

        $insertedCount = 0;
        foreach ($insertList as $rowToInsert) {
            $res = DBService::table('tbltimerecorderlog')->insert($rowToInsert);
            if ($res) {
                $insertedCount++;
            }
        }

        self::writeTALog("\n $selectedDatabase [$fromDate -> $toDate]: Scanned " . count($rawLogs) . " records, Inserted $insertedCount records \n");

        return array(
            'success'  => true,
            'scanned'  => count($rawLogs),
            'inserted' => $insertedCount,
        );
    }

    /**
     * Khởi tạo các dòng ngày làm việc trống trong tbluserworkhours cho 1 nhân viên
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
        $numOfDay = Num(differenceDateTime($fromDate, $toDate)) / (60 * 60 * 24);
        $defaultShiftKeyID = 1;

        for ($i = 0; $i <= $numOfDay; $i++) {
            $onDate = Date_Add_In_YMDFormat($fromDate, $i);
            if (isTerminateOnDate($employeeID, $onDate)) {
                continue;
            }

            $sql = "SELECT userworkhourid FROM tbluserworkhours WHERE userid='$employeeID' AND dateworked='$onDate'";
            $workHourResult = DB_query($sql, $db);

            if (DB_num_rows($workHourResult) == 0) {
                $sqlInsert = "INSERT INTO tbluserworkhours (userid,dateworked,shiftid) VALUES ('$employeeID','$onDate',$defaultShiftKeyID)";
                DB_query($sqlInsert, $db);
            }

            if ($workHourResult) {
                @DB_free_result($workHourResult);
            }
        }
    }

    /**
     * Ghép giờ Vào (In đầu ngày) và Ra (Out cuối ngày) từ tbltimerecorderlog vào tbluserworkhours
     * và tự động gán ca làm việc vào tblshiftkeys
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $employeeID
     * @return void
     */
    public static function matchInOutTimeRecorderLog($fromDate, $toDate, $employeeID = '')
    {
        if (function_exists('FindInOutTimeRecorderLogByWorkHourEmpty')) {
            FindInOutTimeRecorderLogByWorkHourEmpty($fromDate, $toDate, $employeeID);
        }
    }

    /**
     * Tính toán lại ca làm việc, Tăng ca (OT), Đi trễ / Về sớm, Nghỉ phép tự động
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $employeeID
     * @return void
     */
    public static function recalculateShiftRecords($fromDate, $toDate, $employeeID = '')
    {
        if (function_exists('RecalculateShiftForMarkedRecords')) {
            RecalculateShiftForMarkedRecords($fromDate, $toDate, $employeeID);
        }
    }

    /**
     * Xử lý tổng hợp dữ liệu chấm công (Đọc log máy chấm công + Khởi tạo ngày công + Ghép In/Out + Tính OT/Trễ/Sớm/Phép)
     * Dùng cho màn hình ProcssTAData.php và PreprocessData.php
     *
     * @param string $fromDate YYYY-MM-DD
     * @param string $toDate YYYY-MM-DD
     * @param string $processBy 'All' hoặc 'Employee'
     * @param string $employeeID Mã nhân viên (khi $processBy == 'Employee')
     * @param bool $isReadLog Có đọc dữ liệu từ file máy chấm công ta/MITACOACCESS.mdb hay không
     * @return array
     */
    public static function processTAData($fromDate, $toDate, $processBy = 'All', $employeeID = '', $isReadLog = false)
    {
        global $db;

        if (empty($fromDate) || empty($toDate)) {
            return array(
                'success' => false,
                'message' => 'Vui lòng chọn Từ ngày và Đến ngày!',
            );
        }

        if ($processBy === 'Employee' && empty($employeeID)) {
            return array(
                'success' => false,
                'message' => 'Vui lòng nhập Mã nhân viên!',
            );
        }

        $scanStats = array(
            'scanned'  => 0,
            'inserted' => 0,
        );

        // Bước 1: Đọc log từ DB máy chấm công (ta/MITACOACCESS.mdb) nếu có chọn checkbox
        if ($isReadLog) {
            $targetEmp = ($processBy === 'Employee') ? $employeeID : null;
            $scanResult = self::scanTimeRecorderLog($fromDate, $toDate, $targetEmp);
            if (!$scanResult['success']) {
                return array(
                    'success' => false,
                    'message' => $scanResult['message'],
                );
            }
            $scanStats['scanned'] = $scanResult['scanned'];
            $scanStats['inserted'] = $scanResult['inserted'];
        }

        // Bước 2: Xử lý dữ liệu công (Tạo ngày công -> Ghép giờ In/Out -> Tính ca/OT/Trễ/Sớm)
        $processedUsers = 0;
        $sqlExecuted = '';

        if ($processBy === 'Employee') {
            self::createWorkDayForUser($employeeID, $fromDate, $toDate);
            self::matchInOutTimeRecorderLog($fromDate, $toDate, $employeeID);
            self::recalculateShiftRecords($fromDate, $toDate, $employeeID);
            $processedUsers = 1;
        } else {
            $sql = "SELECT userid FROM tblusers WHERE sys=0 AND (terminatedate='0000-00-00' OR terminatedate='' OR terminatedate>'$fromDate')";
            $sqlExecuted = $sql;
            $result = DB_query($sql, $db);

            while ($row = DB_fetch_array($result)) {
                $uid = $row['userid'];
                self::createWorkDayForUser($uid, $fromDate, $toDate);
                self::matchInOutTimeRecorderLog($fromDate, $toDate, $uid);
                self::recalculateShiftRecords($fromDate, $toDate, $uid);
                $processedUsers++;
            }
        }

        return array(
            'success'       => true,
            'count'         => $processedUsers,
            'scanned_logs'  => $scanStats['scanned'],
            'inserted_logs' => $scanStats['inserted'],
            'sql'           => $sqlExecuted,
        );
    }

    public static function checkJoinInMonth($date_probationstart, $now)
    {
        // Chuyển đổi hai mốc ngày thành đối tượng DateTime
        $probationDate = new DateTime($date_probationstart);
        $currentDate = new DateTime($now);

        // Kiểm tra cùng tháng và năm
        $sameMonthYear = $probationDate->format('Y') === $currentDate->format('Y') &&
            $probationDate->format('m') === $currentDate->format('m');

        // Kiểm tra probation start day có <= 15
        $dayOfProbationStart = (int)$probationDate->format('d');
        $isDayValid = Num($dayOfProbationStart) <= 15;

        // Kết hợp hai điều kiện
        return $sameMonthYear;
    }

    public static function calculateAnnual($ofYear, $userid = null)
    {
        global $ANNUAL_LEAVE_TYPE_ID;

        $preYear = Num($ofYear) - 1;
        $first_day = $ofYear . '-01-01';
        $lasted_day = $ofYear . '-12-31';

        $sql_prev = "
            SELECT * 
            FROM annual_leaves
            WHERE of_year='$preYear'
        ";

        if (!empty($userid)) {
            $sql_prev .= " AND userid='$userid'";
        }

        $list_prev = BaseService::pluck($sql_prev, 'remain', 'userid');

        $sqlUserLeaveInYear = " SELECT sum(leaveamount) as total_leave_hours, userid FROM `tbluserleaves` WHERE leavetypeid = $ANNUAL_LEAVE_TYPE_ID AND approved = 1 AND leavedate >= '$ofYear-01-01' AND leavedate <= '$ofYear-12-31' ";

        if (!empty($userid)) {
            $sqlUserLeaveInYear .= " AND userid='$userid'";
        }
        $sqlUserLeaveInYear .= " GROUP BY userid";
        $listUserLeaveInYear = self::convertKeyData($sqlUserLeaveInYear, 'userid');

        $sqlUser = " SELECT userid, realname, joindate, probationstart FROM `tblusers` WHERE userid <> 'admin' AND (`terminatedate`='' OR `terminatedate`='0000-00-00' OR `terminatedate` >= '$lasted_day') ";
        if (!empty($userid)) {
            $sqlUser .= " AND userid='$userid'";
        }
        $listUser = BaseService::getList($sqlUser);

        $sqlAnnualLeave = " SELECT * FROM `annual_leaves` WHERE `of_year` = '$ofYear' ";
        if (!empty($userid)) {
            $sqlAnnualLeave .= " AND userid='$userid'";
        }
        $listAnnualLeave = BaseService::pluck($sqlAnnualLeave, 'id', 'userid');

        $list = array();
        foreach ($listUser as $user) {
            $uid = $user['userid'];
            $probationStart = $user['probationstart'];
            $annual_increase = self::calculateAnnualLeaveDays($probationStart, $ofYear);
            $pre_remain = isset($list_prev[$uid]) ? $list_prev[$uid] : 0;
            $total_leave_hours = isset($listUserLeaveInYear[$uid]) ? $listUserLeaveInYear[$uid]['total_leave_hours'] : 0;
            $amount = Num($annual_increase) + Num($pre_remain);
            $used_amount = Num($total_leave_hours) / 8;
            $remain = Num($amount) - Num($used_amount);

            $data_leave = array(
                'userid'      => $uid,
                'of_year'     => $ofYear,
                'amount'      => $amount,
                'used_amount' => $used_amount,
                'remain'      => $remain,
            );

            $id = isset($listAnnualLeave[$uid]) ? $listAnnualLeave[$uid] : null;

            if (!empty($id)) {
                $data_leave['id'] = $id;
            }

            $list[] = $data_leave;
        }

        foreach ($list as $key => $value) {
            if (isset($value['id'])) {
                DBService::table('annual_leaves')->update($value['id'], $value, 'id');
            } else {
                DBService::table('annual_leaves')->insert($value);
            }
        }

        return true;
    }

    public static function calculateAnnualLeaveDays($joinDate, $yearToCalculate)
    {
        // Chuyển ngày vào làm thành DateTime
        $joinDateTime = new DateTime($joinDate);
        $yearStartDate = new DateTime("$yearToCalculate-01-01");
        $yearEndDate = new DateTime("$yearToCalculate-12-31");

        // Nếu ngày vào làm sau năm tính, lấy tháng của năm tính
        if ($joinDateTime > $yearEndDate) {
            // Nếu vào làm sau cả năm tính thì không có ngày phép nào
            return 0;
        }

        // Ngày vào làm tính cho năm phép (lấy ngày vào làm hoặc đầu năm nếu trước đó)
        $workingStartDate = ($joinDateTime > $yearStartDate) ? $joinDateTime : $yearStartDate;

        $monthToStart = (int)$workingStartDate->format('m');
        $dayToStart = (int)$workingStartDate->format('d');

        $totalLeaveDays = 0;

        // Lặp từng tháng từ tháng hiện tại trở đi trong năm tính phép
        for ($month = $monthToStart; Num($month) <= 12; $month++) {
            // Tháng vào làm và ngày <= 15 mới được tính
            if ($month === $monthToStart && Num($dayToStart) > 15) {
                continue; // Không tính nếu tháng vào làm nhưng ngày > 15
            }
            $totalLeaveDays++;
        }

        return $totalLeaveDays;
    }

    public static function convertKeyData($sql, $column = 'code')
    {
        $list = BaseService::getList($sql);
        $arr = array();
        foreach ($list as $key => $item) {
            $arr[$item[$column]] = $item;
        }
        return $arr;
    }
}
?>
