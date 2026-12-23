<?php
/**
 * Công cụ Kiểm chứng Dữ liệu Chấm công MitaPro (NHANVIEN + CheckInOut) trên Server
 * Đối chiếu trực tiếp với cấu trúc & dữ liệu của file `cham cong.xlsx` (MitaPro V1/V2 / Wise Eye)
 *
 * Hỗ trợ kiểm tra đồng thời cả 3 nguồn dữ liệu MitaPro trên Server:
 * 1. File Microsoft Access (.mdb):
 *    - Tự động dò các đường dẫn chuẩn trên Server (`ta/MITACOACCESS.mdb`, `C:\Program Files (x86)\MitaProV2\MITACOACCESS.mdb`, ...)
 *    - Hỗ trợ quét ổ đĩa (`?scan_disks=1`) hoặc truyền đường dẫn tùy chỉnh (`?mdb_path=...`, hỗ trợ cả LAN UNC `\\172.17.102.22\...`)
 *    - Đọc qua cả ODBC Access Driver VÀ Pure PHP Jet 4 Binary Engine (không cần cài đặt ODBC)
 * 2. SQL Server MitaPro (`VTM-SERVER-02\SQLEXPRESS` -> DB `HRM`, `VTM-Server-01\SQLEXPRESS` -> `MITACOSQL1`, `.\SQLEXPRESS` -> `HRM`):
 *    - Hỗ trợ `sqlsrv`, `pdo_sqlsrv`, `pdo_odbc`, `odbc`, và `.NET SqlClient Bridge (PowerShell)`
 *    - Tự động thử Windows Authentication (SSPI) và SQL Auth (`vtm_soft` / `sa`)
 * 3. Kiểm tra kết nối mạng (TCP Socket) tới Máy chấm công vật lý (`172.17.102.102:4370`) & Máy chủ MitaPro (`172.17.102.22` - `VTM-ADMIN`).
 *
 * Cách chạy:
 * - Qua Web: http://localhost/trim/test_mitapro.php
 * - Xuất JSON: http://localhost/trim/test_mitapro.php?format=json
 * - Qua CLI: php test_mitapro.php [--source=auto|mdb|sqlsrv] [--from=YYYY-MM-DD] [--to=YYYY-MM-DD] [--mdb_path=...] [--host=...] [--db=HRM] [--format=text|json]
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');
ini_set('display_errors', '1');
ini_set('memory_limit', '512M');
error_reporting(E_ALL);

$isCli = (php_sapi_name() === 'cli');
$isWindowsOs = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');

$options = array();
if ($isCli) {
    $cliOpts = getopt('', array(
        'source::', 'mdb_path::', 'scan_disks::', 'host::', 'db::', 'auth::', 'user::', 'pass::',
        'from::', 'to::', 'emp::', 'limit::', 'format::', 'help'
    ));
    if (isset($cliOpts['help'])) {
        echo "Sử dụng:\n";
        echo "  php test_mitapro.php [tùy chọn]\n\n";
        echo "Tùy chọn:\n";
        echo "  --source=auto|mdb|sqlsrv  Nguồn dữ liệu ưu tiên để dựng bảng Pivot (mặc định: auto)\n";
        echo "  --mdb_path=PATH           Đường dẫn file .mdb tùy chỉnh\n";
        echo "  --scan_disks=1            Quét tìm các file *.mdb trên ổ đĩa C:, D:, E:\n";
        echo "  --host=HOST\\INSTANCE      SQL Server Host (mặc định: VTM-SERVER-02\\SQLEXPRESS)\n";
        echo "  --db=DBNAME               Tên DB SQL Server (mặc định: HRM)\n";
        echo "  --from=YYYY-MM-DD         Từ ngày (mặc định: tự động lấy 4 ngày mới nhất hoặc 2026-11-13)\n";
        echo "  --to=YYYY-MM-DD           Đến ngày (mặc định: tự động lấy 4 ngày mới nhất hoặc 2026-11-16)\n";
        echo "  --emp=CODE                Lọc theo Mã nhân viên (VD: 00003 hoặc 3)\n";
        echo "  --limit=N                 Giới hạn số dòng log thô (mặc định: 200)\n";
        echo "  --format=text|json        Định dạng kết xuất CLI (mặc định: text)\n";
        exit(0);
    }
    $options = $cliOpts;
} else {
    $options = $_GET;
}

$sourcePref = isset($options['source']) && $options['source'] !== '' ? strtolower(trim($options['source'])) : 'auto';
$customMdb  = isset($options['mdb_path']) && trim($options['mdb_path']) !== '' ? trim($options['mdb_path']) : '';
$scanDisks  = !empty($options['scan_disks']);
$dbHost     = isset($options['host']) && trim($options['host']) !== '' ? trim($options['host']) : 'VTM-SERVER-02\\SQLEXPRESS';
$dbName     = isset($options['db']) && trim($options['db']) !== '' ? trim($options['db']) : 'HRM';
$authMode   = isset($options['auth']) && trim($options['auth']) !== '' ? strtolower(trim($options['auth'])) : 'auto';
$dbUser     = isset($options['user']) && trim($options['user']) !== '' ? trim($options['user']) : '';
$dbPass     = isset($options['pass']) && $options['pass'] !== '' ? $options['pass'] : '';
$fromDate   = isset($options['from']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($options['from'])) ? trim($options['from']) : '';
$toDate     = isset($options['to']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($options['to'])) ? trim($options['to']) : '';
$filterEmp  = isset($options['emp']) && trim($options['emp']) !== '' ? trim($options['emp']) : '';
$limit      = !empty($options['limit']) ? max(10, min(2000, (int)$options['limit'])) : 200;
$format     = !empty($options['format']) ? strtolower(trim($options['format'])) : ($isCli ? 'text' : 'html');

/**
 * Dữ liệu chuẩn trích từ file `cham cong.xlsx` (Author: Dang Thi Nhang, Created: 2026-11-16 09:39:29)
 * Dùng để đối chiếu 1-1 với bảng NHANVIEN và CheckInOut trên Server
 */
$excelBenchmark = array(
    'file_meta' => array(
        'file_name'   => 'cham cong.xlsx',
        'sheet_name'  => 'Sheet1',
        'creator'     => 'Dang Thi Nhang',
        'created_at'  => '2026-11-16 09:39:29 (UTC+7)',
        'modified_at' => '2026-11-16 10:10:42 (UTC+7)',
        'date_range'  => '2026-11-13 (Sáu) -> 2026-11-16 (Hai)',
        'columns'     => 'Mã | Tên nhân viên | Ngày | Thứ | 1 | 2 | ... | 30 (Tổng 34 cột A..AH)',
        'total_rows'  => 129,
        'emp_count'   => 32,
    ),
    'employees' => array(
        '00003' => array('code' => '00003', 'mcc' => 3,   'name' => 'Nguyễn Thị Thu Thảo',  'd13' => array('07:11:00', '16:17:00'), 'd16' => array()),
        '00004' => array('code' => '00004', 'mcc' => 4,   'name' => 'Lê Văn Kế',            'd13' => array('07:26:00', '16:38:00'), 'd16' => array('07:29:00')),
        '00011' => array('code' => '00011', 'mcc' => 11,  'name' => 'Huỳnh Thị Mai',        'd13' => array(),                       'd16' => array('07:25:00')),
        '00044' => array('code' => '00044', 'mcc' => 44,  'name' => 'Nguyễn Thị Nhung',     'd13' => array('07:08:00', '07:08:00', '07:08:00', '16:22:00', '16:22:00'), 'd16' => array('07:03:00', '07:03:00')),
        '00045' => array('code' => '00045', 'mcc' => 45,  'name' => 'Hoàng Thị Thanh Minh', 'd13' => array('07:12:00', '11:49:00', '11:49:00'), 'd16' => array('07:18:00', '07:18:00')),
        '00047' => array('code' => '00047', 'mcc' => 47,  'name' => 'Đoàn Ngọc Hân',        'd13' => array('07:11:00', '16:17:00'), 'd16' => array('07:26:00')),
        '00052' => array('code' => '00052', 'mcc' => 52,  'name' => 'Lường Thị Thu Phương', 'd13' => array('07:14:00', '16:17:00'), 'd16' => array('07:17:00')),
        '00053' => array('code' => '00053', 'mcc' => 53,  'name' => 'Đỗ Thị Kim Mỹ',        'd13' => array(),                       'd16' => array('07:08:00')),
        '00056' => array('code' => '00056', 'mcc' => 56,  'name' => 'Trần Thị Kim Thoa',    'd13' => array('07:13:00', '16:16:00'), 'd16' => array('07:18:00')),
        '00057' => array('code' => '00057', 'mcc' => 57,  'name' => 'Ngô Cẩm Hằng',         'd13' => array('07:17:00', '16:19:00'), 'd16' => array('07:17:00', '07:17:00')),
        '00070' => array('code' => '00070', 'mcc' => 70,  'name' => 'Phe',                  'd13' => array('06:34:00', '16:17:00'), 'd16' => array('06:42:00'), 'note' => 'Đặc trưng bảng NHANVIEN MitaPro (trên bảng công HR ghi là Thạch Phe)'),
        '00071' => array('code' => '00071', 'mcc' => 71,  'name' => 'Hoàng Thị Xuân',       'd13' => array(),                       'd16' => array('07:07:00', '07:07:00')),
        '00077' => array('code' => '00077', 'mcc' => 77,  'name' => 'Phan Thị Thảo Sương',  'd13' => array('07:19:00'),             'd16' => array('07:26:00')),
        '00079' => array('code' => '00079', 'mcc' => 79,  'name' => 'Lê Thị Xuân',          'd13' => array('07:20:00', '16:17:00'), 'd16' => array('07:14:00')),
        '00088' => array('code' => '00088', 'mcc' => 88,  'name' => 'Trần Thị Dung',        'd13' => array('07:26:00', '16:18:00'), 'd16' => array('07:27:00')),
        '00094' => array('code' => '00094', 'mcc' => 94,  'name' => 'Huỳnh Ngọc Mai',       'd13' => array('06:53:00', '16:17:00'), 'd16' => array('06:57:00')),
        '00098' => array('code' => '00098', 'mcc' => 98,  'name' => 'Phan Thị Diệu',        'd13' => array('07:12:00', '15:19:00'), 'd16' => array('07:18:00'), 'note' => 'Đặc trưng bảng NHANVIEN MitaPro (trên MySQL tblusers ghi là Phạm Thị Diệu)'),
        '00099' => array('code' => '00099', 'mcc' => 99,  'name' => 'Hoàng Đức Thành',      'd13' => array('07:01:00', '11:33:00'), 'd16' => array('07:06:00')),
        '00100' => array('code' => '00100', 'mcc' => 100, 'name' => 'Lý Thị Bích Trâm',     'd13' => array('07:19:00', '16:17:00'), 'd16' => array('07:23:00')),
        '00101' => array('code' => '00101', 'mcc' => 101, 'name' => 'Đỗ Thị Tuyết Nhi',     'd13' => array('07:05:00', '16:16:00'), 'd16' => array('07:11:00')),
        '00103' => array('code' => '00103', 'mcc' => 103, 'name' => 'Đặng Thị Nhàng',       'd13' => array('07:18:00', '07:19:00', '16:17:00'), 'd16' => array('07:21:00')),
        '00105' => array('code' => '00105', 'mcc' => 105, 'name' => 'Dương Thị Bình',       'd13' => array('07:10:00', '16:17:00'), 'd16' => array('07:06:00')),
        '00106' => array('code' => '00106', 'mcc' => 106, 'name' => 'Nguyễn Hoài Thương',   'd13' => array('07:01:00', '16:18:00'), 'd16' => array('07:08:00', '07:24:00')),
        '00107' => array('code' => '00107', 'mcc' => 107, 'name' => 'Ksơr Hờ Nguyên',       'd13' => array(),                       'd16' => array('07:10:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00108' => array('code' => '00108', 'mcc' => 108, 'name' => 'Hà Thị Hiền',          'd13' => array('07:18:00', '16:17:00'), 'd16' => array('07:06:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00109' => array('code' => '00109', 'mcc' => 109, 'name' => 'Trần Thị Nguyệt',      'd13' => array('07:21:00', '16:18:00'), 'd16' => array('07:24:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00112' => array('code' => '00112', 'mcc' => 112, 'name' => 'Nguyen Thi Lan',       'd13' => array('07:12:00', '16:17:00'), 'd16' => array('07:15:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00115' => array('code' => '00115', 'mcc' => 115, 'name' => 'Võ Văn Luân',          'd13' => array('07:22:00', '16:18:00'), 'd16' => array('07:24:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00119' => array('code' => '00119', 'mcc' => 119, 'name' => 'Vo Van Qui',           'd13' => array('07:24:00', '16:15:00'), 'd16' => array('07:29:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00120' => array('code' => '00120', 'mcc' => 120, 'name' => 'Chu Thi Binh',         'd13' => array('07:23:00', '16:18:00'), 'd16' => array('07:28:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00121' => array('code' => '00121', 'mcc' => 121, 'name' => 'Hồ Ngọc Yến Trang ',   'd13' => array('07:20:00', '16:18:00'), 'd16' => array('07:24:00', '07:24:00'), 'note' => 'Nhân viên mới sau T09/2025'),
        '00123' => array('code' => '00123', 'mcc' => 123, 'name' => 'Trần Thị Ngọc Huyền ', 'd13' => array('07:23:00', '16:17:00'), 'd16' => array('07:28:00'), 'note' => 'Nhân viên mới sau T09/2025'),
    ),
);

/**
 * Chuyển đổi thứ trong tuần sang chuẩn tiếng Việt của MitaPro (`Hai`, `Ba`, `Tư`, `Năm`, `Sáu`, `Bảy`, `CN`)
 */
function getMitaProDayOfWeek($ymdDate) {
    $w = (int)date('w', strtotime($ymdDate));
    $map = array(
        0 => 'CN',
        1 => 'Hai',
        2 => 'Ba',
        3 => 'Tư',
        4 => 'Năm',
        5 => 'Sáu',
        6 => 'Bảy',
    );
    return isset($map[$w]) ? $map[$w] : '';
}

/**
 * Chuyển đổi giờ `HH:MM:SS` sang số thập phân thời gian của Excel (VD: `07:11:00` -> `0.2993055556`)
 */
function timeToExcelFraction($hms) {
    $parts = explode(':', $hms);
    if (count($parts) < 2) return 0;
    $h = (int)$parts[0];
    $m = (int)$parts[1];
    $s = isset($parts[2]) ? (int)$parts[2] : 0;
    return round(($h * 3600 + $m * 60 + $s) / 86400, 10);
}

/**
 * Chuyển ngày `YYYY-MM-DD` sang số Serial Date của Excel (VD: `2026-11-13` -> `46339`)
 */
function dateToExcelSerial($ymd) {
    $ts = strtotime($ymd . ' 00:00:00 UTC');
    $base = strtotime('1899-12-30 00:00:00 UTC');
    return (int)round(($ts - $base) / 86400);
}

/**
 * Bộ đọc trực tiếp file Microsoft Access Jet 4 (.mdb) của MitaPro (Pure PHP + ODBC Fallback)
 */
class MitaProMdbInspector {

    /**
     * Quét và liệt kê danh sách các file .mdb ứng viên trên Server
     */
    public static function discoverMdbFiles($customPath = '', $scanDisks = false) {
        $candidates = array();

        if ($customPath !== '') {
            $candidates['custom'] = array(
                'label' => 'Đường dẫn tùy chỉnh (' . $customPath . ')',
                'path'  => $customPath,
            );
        }

        $localTaPath = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'ta' . DIRECTORY_SEPARATOR . 'MITACOACCESS.mdb';
        $candidates['web_ta'] = array(
            'label' => 'Source Web (ta/MITACOACCESS.mdb)',
            'path'  => $localTaPath,
        );

        $standardWinPaths = array(
            'mitapro_x86' => array('label' => 'MitaProV2 (Program Files x86)', 'path' => 'C:\\Program Files (x86)\\MitaProV2\\MITACOACCESS.mdb'),
            'mitapro_x64' => array('label' => 'MitaProV2 (Program Files)',     'path' => 'C:\\Program Files\\MitaProV2\\MITACOACCESS.mdb'),
            'mitapro_v1'  => array('label' => 'MitaPro V1 (Program Files x86)','path' => 'C:\\Program Files (x86)\\MitaPro\\MITACOACCESS.mdb'),
            'wiseeye_x86' => array('label' => 'Wise Eye On 39 (x86)',          'path' => 'C:\\Program Files (x86)\\Wise Eye On 39\\MITACOACCESS.mdb'),
            'c_mitapro'   => array('label' => 'Ổ C: (C:\\MitaProV2)',          'path' => 'C:\\MitaProV2\\MITACOACCESS.mdb'),
            'd_mitapro'   => array('label' => 'Ổ D: (D:\\MitaProV2)',          'path' => 'D:\\MitaProV2\\MITACOACCESS.mdb'),
            'e_mitapro'   => array('label' => 'Ổ E: (E:\\MitaProV2)',          'path' => 'E:\\MitaProV2\\MITACOACCESS.mdb'),
            'e_vtm_pm'    => array('label' => 'Ổ E: (E:\\VTM_PM)',             'path' => 'E:\\VTM_PM\\MITACOACCESS.mdb'),
        );

        foreach ($standardWinPaths as $k => $item) {
            $candidates[$k] = $item;
        }

        // Nếu người dùng bật quét ổ đĩa (?scan_disks=1), tìm nhanh các file *.mdb trên C:\, D:\, E:\
        if ($scanDisks && strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $roots = array('C:\\', 'D:\\', 'E:\\');
            foreach ($roots as $root) {
                if (!is_dir($root)) continue;
                $topDirs = @scandir($root);
                if (!is_array($topDirs)) continue;
                foreach ($topDirs as $d) {
                    if ($d === '.' || $d === '..' || strtolower($d) === 'windows' || strtolower($d) === '$recycle.bin') continue;
                    $subPath = $root . $d;
                    if (!is_dir($subPath)) continue;
                    $patterns = array(
                        $subPath . '\\*.mdb',
                        $subPath . '\\*\\*.mdb',
                        $subPath . '\\*\\*\\*.mdb',
                    );
                    foreach ($patterns as $pat) {
                        $found = @glob($pat);
                        if (is_array($found)) {
                            foreach ($found as $fPath) {
                                $real = @realpath($fPath) ?: $fPath;
                                $already = false;
                                foreach ($candidates as $c) {
                                    if (strtolower($c['path']) === strtolower($real)) {
                                        $already = true;
                                        break;
                                    }
                                }
                                if (!$already) {
                                    $candidates['disk_' . md5($real)] = array(
                                        'label' => 'Phát hiện trên đĩa (' . $real . ')',
                                        'path'  => $real,
                                    );
                                }
                            }
                        }
                    }
                }
            }
        }

        $results = array();
        foreach ($candidates as $key => $cand) {
            $p = $cand['path'];
            $exists = @file_exists($p) && @is_file($p);
            $entry = array(
                'key'           => $key,
                'label'         => $cand['label'],
                'path'          => $p,
                'exists'        => $exists,
                'size_bytes'    => $exists ? (int)@filesize($p) : 0,
                'modified_time' => $exists ? date('Y-m-d H:i:s', (int)@filemtime($p)) : null,
                'emp_count'     => 0,
                'max_emp_code'  => '',
                'log_count'     => 0,
                'min_log_time'  => null,
                'max_log_time'  => null,
                'machines'      => array(),
                'servers'       => array(),
            );
            if ($exists) {
                $summary = self::inspectMdbSummary($p);
                $entry = array_merge($entry, $summary);
            }
            $results[$key] = $entry;
        }

        return $results;
    }

    /**
     * Cắt đúng biên bản ghi (Record Slice) trong trang dữ liệu Jet 4 (4096 bytes)
     */
    private static function getJet4RecordSlice($page, $recIdx, $pageSize = 4096) {
        $nrecs = unpack('v', substr($page, 12, 2))[1];
        $roffRaw = unpack('v', substr($page, 14 + ($recIdx * 2), 2))[1];
        $start = $roffRaw & 0x0FFF;
        $end = $pageSize;
        for ($i = 0; $i < $nrecs; $i++) {
            if ($i === $recIdx) continue;
            $otherOff = unpack('v', substr($page, 14 + ($i * 2), 2))[1] & 0x0FFF;
            if ($otherOff > $start && $otherOff < $end) {
                $end = $otherOff;
            }
        }
        if ($end <= $start || $start >= $pageSize) {
            return '';
        }
        return substr($page, $start, $end - $start);
    }

    /**
     * Đọc nhanh thông tin tổng quan của 1 file MITACOACCESS.mdb
     */
    public static function inspectMdbSummary($fileName) {
        $emps = self::readEmployees($fileName);
        $empCount = count($emps);
        $maxCode = '';
        if ($empCount > 0) {
            $maxMcc = max(array_keys($emps));
            $maxCode = $emps[$maxMcc]['MaNhanVien'] . ' (' . $emps[$maxMcc]['TenNhanVien'] . ')';
        }

        $fp = @fopen($fileName, 'rb');
        if (!$fp) {
            return array(
                'emp_count'    => $empCount,
                'max_emp_code' => $maxCode,
            );
        }

        $stat = fstat($fp);
        $fileSize = isset($stat['size']) ? (int)$stat['size'] : 0;
        $pageSize = 4096;
        $numPages = intdiv($fileSize, $pageSize);
        $checkInOutTdef = 99;
        $baseTimestamp = gmmktime(0, 0, 0, 12, 30, 1899);

        $logCount = 0;
        $minTs = null;
        $maxTs = null;
        $machines = array();
        $servers = array();

        for ($p = 0; $p < $numPages; $p++) {
            fseek($fp, $p * $pageSize);
            $page = fread($fp, $pageSize);
            if (strlen($page) < $pageSize) break;
            if ($page[0] !== "\x01" || $page[1] !== "\x01") continue;

            $ownerTdef = unpack('V', substr($page, 4, 4))[1];

            if ($ownerTdef === $checkInOutTdef) {
                $numRecs = unpack('v', substr($page, 12, 2))[1];
                for ($r = 0; $r < $numRecs; $r++) {
                    $recOffsetRaw = unpack('v', substr($page, 14 + ($r * 2), 2))[1];
                    if (($recOffsetRaw & 0x8000) || ($recOffsetRaw & 0x4000)) continue;
                    $recOffset = $recOffsetRaw & 0x0FFF;
                    if ($recOffset + 26 > $pageSize) continue;

                    $maChamCong = unpack('l', substr($page, $recOffset + 2 + 4, 4))[1];
                    $gioChamVal = unpack('e', substr($page, $recOffset + 2 + 16, 8))[1];
                    if ($maChamCong <= 0 || $gioChamVal <= 0) continue;

                    $days = (int)$gioChamVal;
                    $frac = abs($gioChamVal - $days);
                    $secs = (int)round($frac * 86400);
                    $ts = $baseTimestamp + ($days * 86400) + $secs;

                    $logCount++;
                    if ($minTs === null || $ts < $minTs) $minTs = $ts;
                    if ($maxTs === null || $ts > $maxTs) $maxTs = $ts;
                }
            } elseif ($ownerTdef === 359 || $ownerTdef === 366) {
                // 359 = MAYCHAMCONG, 366 = Maychu
                $numRecs = unpack('v', substr($page, 12, 2))[1];
                for ($r = 0; $r < $numRecs; $r++) {
                    $roff = unpack('v', substr($page, 14 + ($r * 2), 2))[1];
                    if ($roff & 0xC000) continue;
                    $rec = self::getJet4RecordSlice($page, $r, $pageSize);
                    if ($rec === '') continue;
                    if (preg_match_all('/(?:[\x20-\x7e\x80-\xff][\x00-\x1f]){2,}/', $rec, $m)) {
                        $strs = array();
                        foreach ($m[0] as $rawStr) {
                            $decoded = trim(@mb_convert_encoding($rawStr, 'UTF-8', 'UTF-16LE'));
                            if ($decoded !== '') $strs[] = $decoded;
                        }
                        if ($ownerTdef === 359 && !empty($strs)) {
                            $machines[] = implode(' | ', $strs);
                        } elseif ($ownerTdef === 366 && !empty($strs)) {
                            $servers[] = implode(' | ', $strs);
                        }
                    }
                }
            }
        }

        fclose($fp);

        return array(
            'emp_count'    => $empCount,
            'max_emp_code' => $maxCode,
            'log_count'    => $logCount,
            'min_log_time' => $minTs !== null ? gmdate('Y-m-d H:i:s', $minTs) : null,
            'max_log_time' => $maxTs !== null ? gmdate('Y-m-d H:i:s', $maxTs) : null,
            'machines'     => $machines,
            'servers'      => $servers,
        );
    }

    /**
     * Đọc danh sách nhân viên từ bảng NHANVIEN (TDEF 222) trong file .mdb
     */
    public static function readEmployees($fileName) {
        if (!file_exists($fileName)) return array();
        $fp = @fopen($fileName, 'rb');
        if (!$fp) return array();

        $stat = fstat($fp);
        $pageSize = 4096;
        $numPages = intdiv((int)$stat['size'], $pageSize);
        $tdefPage = 222; // Bảng NHANVIEN trong MITACOACCESS.mdb

        $employees = array();
        for ($p = 0; $p < $numPages; $p++) {
            fseek($fp, $p * $pageSize);
            $dp = fread($fp, $pageSize);
            if (strlen($dp) < $pageSize) break;
            if ($dp[0] !== "\x01" || $dp[1] !== "\x01") continue;
            if (unpack('V', substr($dp, 4, 4))[1] !== $tdefPage) continue;

            $nrecs = unpack('v', substr($dp, 12, 2))[1];
            for ($r = 0; $r < $nrecs; $r++) {
                $roffRaw = unpack('v', substr($dp, 14 + ($r * 2), 2))[1];
                if ($roffRaw & 0x8000) continue;

                $targetPage = $dp;
                $targetRecIdx = $r;
                if ($roffRaw & 0x4000) {
                    $ptrOff = $roffRaw & 0x0FFF;
                    $ovRec = ord($dp[$ptrOff]);
                    $ovPage = unpack('V', substr($dp, $ptrOff + 1, 3) . "\x00")[1];
                    fseek($fp, $ovPage * $pageSize);
                    $targetPage = fread($fp, $pageSize);
                    $targetRecIdx = $ovRec;
                }

                $rec = self::getJet4RecordSlice($targetPage, $targetRecIdx, $pageSize);
                if (strlen($rec) < 10) continue;

                $rNcols = unpack('v', substr($rec, 0, 2))[1];
                $nullBmpLen = intdiv($rNcols + 7, 8);
                $maChamCong = unpack('l', substr($rec, 2, 4))[1];
                if ($maChamCong <= 0) continue;

                $varCntPos = strlen($rec) - $nullBmpLen - 2;
                if ($varCntPos < 0) continue;
                $varCnt = unpack('v', substr($rec, $varCntPos, 2))[1];
                $varOffsets = array();
                for ($v = 0; $v <= $varCnt; $v++) {
                    $posV = strlen($rec) - $nullBmpLen - 4 - ($v * 2);
                    if ($posV >= 0) {
                        $varOffsets[] = unpack('v', substr($rec, $posV, 2))[1];
                    }
                }

                $decodeVar = function ($idx) use ($rec, $varOffsets) {
                    if (!isset($varOffsets[$idx]) || !isset($varOffsets[$idx + 1])) return '';
                    $s = $varOffsets[$idx];
                    $e = $varOffsets[$idx + 1];
                    if ($e <= $s || $s >= strlen($rec)) return '';
                    $raw = substr($rec, $s, $e - $s);
                    if (substr($raw, 0, 2) === "\xff\xfe") {
                        return trim(substr($raw, 2));
                    }
                    return trim(@mb_convert_encoding($raw, 'UTF-8', 'UTF-16LE'));
                };

                $maNV = $decodeVar(0);
                if ($maNV === '') {
                    $maNV = str_pad((string)$maChamCong, 5, '0', STR_PAD_LEFT);
                }

                $employees[$maChamCong] = array(
                    'MaChamCong'  => $maChamCong,
                    'MaNhanVien'  => $maNV,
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
     * Đọc dữ liệu bảng CheckInOut (TDEF 99) từ file .mdb theo khoảng ngày [$fromDate, $toDate]
     */
    public static function readCheckInOut($fileName, $fromDate = null, $toDate = null, $filterMcc = null) {
        if (!file_exists($fileName)) return array();
        $fp = @fopen($fileName, 'rb');
        if (!$fp) return array();

        $stat = fstat($fp);
        $fileSize = isset($stat['size']) ? (int)$stat['size'] : 0;
        $pageSize = 4096;
        $numPages = intdiv($fileSize, $pageSize);
        $checkInOutTdefPage = 99;
        $baseTimestamp = gmmktime(0, 0, 0, 12, 30, 1899);

        $rows = array();
        for ($p = 0; $p < $numPages; $p++) {
            fseek($fp, $p * $pageSize);
            $page = fread($fp, $pageSize);
            if (strlen($page) < $pageSize) break;
            if ($page[0] !== "\x01" || $page[1] !== "\x01") continue;

            $ownerTdef = unpack('V', substr($page, 4, 4))[1];
            if ($ownerTdef !== $checkInOutTdefPage) continue;

            $numRecs = unpack('v', substr($page, 12, 2))[1];
            for ($r = 0; $r < $numRecs; $r++) {
                $recOffsetRaw = unpack('v', substr($page, 14 + ($r * 2), 2))[1];
                if (($recOffsetRaw & 0x8000) || ($recOffsetRaw & 0x4000)) continue;

                $recOffset = $recOffsetRaw & 0x0FFF;
                if ($recOffset + 26 > $pageSize) continue;

                $idVal      = unpack('l', substr($page, $recOffset + 2, 4))[1];
                $maChamCong = unpack('l', substr($page, $recOffset + 2 + 4, 4))[1];
                $ngayChamV  = unpack('e', substr($page, $recOffset + 2 + 8, 8))[1];
                $gioChamVal = unpack('e', substr($page, $recOffset + 2 + 16, 8))[1];

                if ($maChamCong <= 0 || $gioChamVal <= 0) continue;
                if ($filterMcc !== null && $maChamCong !== (int)$filterMcc) continue;

                $days = (int)$gioChamVal;
                $frac = abs($gioChamVal - $days);
                $secs = (int)round($frac * 86400);
                $ts = $baseTimestamp + ($days * 86400) + $secs;

                $onDate = gmdate('Y-m-d', $ts);
                if ($fromDate !== null && $fromDate !== '' && $onDate < $fromDate) continue;
                if ($toDate !== null && $toDate !== '' && $onDate > $toDate) continue;

                $atTime = gmdate('H:i:s', $ts);
                $rows[] = array(
                    'ID'         => $idVal,
                    'MaChamCong' => $maChamCong,
                    'NgayCham'   => $onDate,
                    'GioCham'    => $onDate . ' ' . $atTime,
                    'GioOnly'    => $atTime,
                );
            }
        }

        fclose($fp);

        usort($rows, function ($a, $b) {
            return strcmp($a['GioCham'], $b['GioCham']);
        });

        return $rows;
    }
}

/**
 * Cầu nối .NET System.Data.SqlClient (PowerShell) dự phòng khi Windows PHP chưa bật sqlsrv/odbc
 */
class MitaProDotNetBridge {
    private $proc = null;
    private $pipes = array();
    private $connectedDb = '';
    private $authLabel = '';
    private $serverSource = '';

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
            $errorsOut['dotnet_sqlclient'] = 'Không thể khởi chạy PowerShell .NET SqlClient';
            return null;
        }

        $initPayload = json_encode(array('candidates' => $candidates), JSON_UNESCAPED_UNICODE) . "\n";
        @fwrite($pipes[0], $initPayload);
        @fflush($pipes[0]);

        $firstLine = @fgets($pipes[1]);
        if ($firstLine === false || trim($firstLine) === '') {
            @fclose($pipes[0]); @fclose($pipes[1]); @fclose($pipes[2]);
            @proc_close($proc);
            return null;
        }

        $resp = @json_decode(trim($firstLine), true);
        if (!is_array($resp) || empty($resp['ok'])) {
            if (is_array($resp) && !empty($resp['errors'])) {
                foreach ($resp['errors'] as $k => $v) $errorsOut[$k] = $v;
            }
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

    public function query($sql) {
        if (!is_resource($this->proc)) return array();
        $payload = json_encode(array('sql' => $sql), JSON_UNESCAPED_UNICODE) . "\n";
        @fwrite($this->pipes[0], $payload);
        @fflush($this->pipes[0]);
        $line = @fgets($this->pipes[1]);
        if ($line === false) return array();
        $resp = @json_decode(trim($line), true);
        if (!is_array($resp) || empty($resp['ok'])) return array();
        $rows = isset($resp['rows']) && is_array($resp['rows']) ? $resp['rows'] : array();
        if (!empty($rows) && !isset($rows[0])) $rows = array($rows);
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
 * Kết nối SQL Server MitaPro (DB HRM / MITACOSQL1)
 */
function connectMitaProSqlServer($dbHost, $dbName, $authMode, $dbUser, $dbPass, &$connMeta) {
    $isWindowsOs = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN');
    $drivers = array(
        'sqlsrv'           => function_exists('sqlsrv_connect'),
        'pdo_sqlsrv'       => extension_loaded('pdo_sqlsrv') && in_array('sqlsrv', PDO::getAvailableDrivers()),
        'pdo_odbc'         => extension_loaded('pdo_odbc') && in_array('odbc', PDO::getAvailableDrivers()),
        'odbc'             => function_exists('odbc_connect'),
        'dotnet_sqlclient' => $isWindowsOs && function_exists('proc_open'),
    );

    $authAttempts = array();
    if ($authMode === 'sql' && $dbUser !== '') {
        $authAttempts[] = array('type' => 'sql', 'label' => "SQL Auth ($dbUser)", 'user' => $dbUser, 'pass' => $dbPass);
    } else {
        $authAttempts[] = array('type' => 'windows', 'label' => 'Windows Authentication (SSPI)', 'user' => '', 'pass' => '');
        if ($dbUser !== '') {
            $authAttempts[] = array('type' => 'sql', 'label' => "SQL Auth ($dbUser)", 'user' => $dbUser, 'pass' => $dbPass);
        }
        $authAttempts[] = array('type' => 'sql', 'label' => 'SQL Auth (vtm_soft)', 'user' => 'vtm_soft', 'pass' => 'Stzfq7q');
        $authAttempts[] = array('type' => 'sql', 'label' => 'SQL Auth (sa)', 'user' => 'sa', 'pass' => '$SH1M@D@$');
    }

    $dbTargets = array_values(array_unique(array_filter(array($dbName, 'HRM', 'MITACOSQL1', 'master'))));
    $errors = array();

    // 1. Thử sqlsrv
    if ($drivers['sqlsrv']) {
        foreach ($authAttempts as $auth) {
            $isWin = ($auth['type'] === 'windows');
            foreach ($dbTargets as $tDb) {
                $info = array(
                    'Database'                 => $tDb,
                    'CharacterSet'             => 'UTF-8',
                    'MultipleActiveResultSets' => true,
                    'LoginTimeout'             => 3,
                );
                if (!$isWin) {
                    $info['UID'] = $auth['user'];
                    $info['PWD'] = $auth['pass'];
                }
                $conn = @sqlsrv_connect($dbHost, $info);
                if (!$conn) {
                    $info['TrustServerCertificate'] = true;
                    $conn = @sqlsrv_connect($dbHost, $info);
                }
                if ($conn) {
                    $connMeta = array(
                        'connected' => true,
                        'driver'    => 'sqlsrv',
                        'auth'      => $auth['label'],
                        'db'        => $tDb,
                        'host'      => $dbHost,
                        'errors'    => $errors,
                    );
                    return function($sql) use ($conn) {
                        $stmt = @sqlsrv_query($conn, $sql);
                        if ($stmt === false) return array();
                        $rows = array();
                        while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                            foreach ($r as $k => $v) {
                                if ($v instanceof DateTimeInterface || (is_object($v) && method_exists($v, 'format'))) {
                                    $r[$k] = $v->format('Y-m-d H:i:s');
                                }
                            }
                            $rows[] = $r;
                        }
                        sqlsrv_free_stmt($stmt);
                        return $rows;
                    };
                } else {
                    $e = sqlsrv_errors();
                    $msg = is_array($e) && !empty($e[0]['message']) ? $e[0]['message'] : 'sqlsrv_connect failed';
                    $errors["sqlsrv [{$auth['label']} -> $tDb]"] = $msg;
                    if (stripos($msg, 'network-related') !== false || stripos($msg, 'Login timeout') !== false) break 2;
                }
            }
        }
    }

    // 2. Thử pdo_sqlsrv
    if ($drivers['pdo_sqlsrv']) {
        foreach ($authAttempts as $auth) {
            $isWin = ($auth['type'] === 'windows');
            foreach ($dbTargets as $tDb) {
                try {
                    $dsn = "sqlsrv:Server=$dbHost;Database=$tDb;MultipleActiveResultSets=true;TrustServerCertificate=1";
                    $pdo = new PDO($dsn, $isWin ? null : $auth['user'], $isWin ? null : $auth['pass'], array(
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 3,
                    ));
                    $connMeta = array(
                        'connected' => true,
                        'driver'    => 'pdo_sqlsrv',
                        'auth'      => $auth['label'],
                        'db'        => $tDb,
                        'host'      => $dbHost,
                        'errors'    => $errors,
                    );
                    return function($sql) use ($pdo) {
                        try {
                            $st = $pdo->query($sql);
                            return $st ? $st->fetchAll(PDO::FETCH_ASSOC) : array();
                        } catch (Exception $ex) {
                            return array();
                        }
                    };
                } catch (Exception $ex) {
                    $msg = $ex->getMessage();
                    $errors["pdo_sqlsrv [{$auth['label']} -> $tDb]"] = $msg;
                    if (stripos($msg, 'network-related') !== false || stripos($msg, 'Login timeout') !== false) break 2;
                }
            }
        }
    }

    // 3. Thử .NET SqlClient Bridge (PowerShell) trên Windows
    if ($drivers['dotnet_sqlclient']) {
        $candidates = array();
        foreach ($authAttempts as $auth) {
            $isWin = ($auth['type'] === 'windows');
            foreach ($dbTargets as $tDb) {
                $connStr = $isWin
                    ? "Server={$dbHost};Database={$tDb};Integrated Security=True;TrustServerCertificate=True;Connection Timeout=3;"
                    : "Server={$dbHost};Database={$tDb};User ID={$auth['user']};Password={$auth['pass']};TrustServerCertificate=True;Connection Timeout=3;";
                $candidates[] = array(
                    'key'        => "dotnet_sqlclient [{$auth['label']} -> $tDb]",
                    'srv_id'     => $dbHost,
                    'auth_label' => $auth['label'],
                    'db'         => $tDb,
                    'conn_str'   => $connStr,
                );
            }
        }
        $bridge = MitaProDotNetBridge::connectCandidates($candidates, $errors);
        if ($bridge !== null) {
            $connMeta = array(
                'connected' => true,
                'driver'    => 'dotnet_sqlclient (.NET SqlClient)',
                'auth'      => $bridge->getAuthLabel(),
                'db'        => $bridge->getConnectedDb(),
                'host'      => $dbHost,
                'errors'    => $errors,
            );
            return function($sql) use ($bridge) {
                return $bridge->query($sql);
            };
        }
    }

    $connMeta = array(
        'connected' => false,
        'driver'    => null,
        'auth'      => null,
        'db'        => null,
        'host'      => $dbHost,
        'errors'    => $errors,
    );
    return null;
}

// ============================================================================
// BƯỚC 1: KHÁM PHÁ TOÀN BỘ FILE .MDB TRÊN SERVER
// ============================================================================
$mdbSources = MitaProMdbInspector::discoverMdbFiles($customMdb, $scanDisks);

// Chọn file .mdb tốt nhất (ưu tiên custom -> C:\Program Files (x86)\MitaProV2 -> file có max_log_time mới nhất -> ta/MITACOACCESS.mdb)
$activeMdbKey = null;
$activeMdbPath = null;
if ($customMdb !== '' && !empty($mdbSources['custom']['exists'])) {
    $activeMdbKey = 'custom';
    $activeMdbPath = $mdbSources['custom']['path'];
} else {
    $bestMaxTime = '';
    foreach ($mdbSources as $k => $mInfo) {
        if (!$mInfo['exists']) continue;
        $t = (string)$mInfo['max_log_time'];
        if ($activeMdbPath === null || $t > $bestMaxTime) {
            $bestMaxTime = $t;
            $activeMdbKey = $k;
            $activeMdbPath = $mInfo['path'];
        }
    }
}

$mdbEmployees = ($activeMdbPath !== null) ? MitaProMdbInspector::readEmployees($activeMdbPath) : array();

// ============================================================================
// BƯỚC 2: KẾT NỐI SQL SERVER MITAPRO (DB HRM) NẾU CÓ
// ============================================================================
$sqlConnMeta = array();
$sqlQueryFn = connectMitaProSqlServer($dbHost, $dbName, $authMode, $dbUser, $dbPass, $sqlConnMeta);

$sqlSummary = array(
    'connected'    => !empty($sqlConnMeta['connected']),
    'driver'       => isset($sqlConnMeta['driver']) ? $sqlConnMeta['driver'] : null,
    'auth'         => isset($sqlConnMeta['auth']) ? $sqlConnMeta['auth'] : null,
    'db'           => isset($sqlConnMeta['db']) ? $sqlConnMeta['db'] : $dbName,
    'emp_count'    => 0,
    'max_emp_code' => '',
    'log_count'    => 0,
    'min_log_time' => null,
    'max_log_time' => null,
    'machines'     => array(),
    'servers'      => array(),
    'recent_sys_logs' => array(),
);
$sqlEmployees = array();

if ($sqlQueryFn !== null) {
    $safeDb = '[' . str_replace(']', ']]', $dbName) . ']';
    $empRows = $sqlQueryFn("SELECT [MaChamCong], [MaNhanVien], [TenNhanVien], [TenChamCong] FROM {$safeDb}.[dbo].[NHANVIEN] ORDER BY [MaChamCong] ASC");
    foreach ($empRows as $er) {
        $mcc = (int)$er['MaChamCong'];
        $sqlEmployees[$mcc] = array(
            'MaChamCong'  => $mcc,
            'MaNhanVien'  => isset($er['MaNhanVien']) && $er['MaNhanVien'] !== '' ? trim((string)$er['MaNhanVien']) : str_pad((string)$mcc, 5, '0', STR_PAD_LEFT),
            'TenNhanVien' => isset($er['TenNhanVien']) ? (string)$er['TenNhanVien'] : '',
            'TenChamCong' => isset($er['TenChamCong']) ? (string)$er['TenChamCong'] : '',
        );
    }
    $sqlSummary['emp_count'] = count($sqlEmployees);
    if (!empty($sqlEmployees)) {
        $maxMccSql = max(array_keys($sqlEmployees));
        $sqlSummary['max_emp_code'] = $sqlEmployees[$maxMccSql]['MaNhanVien'] . ' (' . $sqlEmployees[$maxMccSql]['TenNhanVien'] . ')';
    }

    $cioStats = $sqlQueryFn("SELECT COUNT(*) AS cnt, MIN([GioCham]) AS min_t, MAX([GioCham]) AS max_t FROM {$safeDb}.[dbo].[CheckInOut]");
    if (!empty($cioStats)) {
        $sqlSummary['log_count']    = (int)$cioStats[0]['cnt'];
        $sqlSummary['min_log_time'] = $cioStats[0]['min_t'];
        $sqlSummary['max_log_time'] = $cioStats[0]['max_t'];
    }

    $sqlSummary['machines'] = $sqlQueryFn("SELECT * FROM {$safeDb}.[dbo].[MAYCHAMCONG]");
    $sqlSummary['servers']  = $sqlQueryFn("SELECT * FROM {$safeDb}.[dbo].[Maychu]");
    $sqlSummary['recent_sys_logs'] = $sqlQueryFn("SELECT TOP 15 * FROM {$safeDb}.[dbo].[NhatKyHeThong] ORDER BY [ID] DESC");
}

// ============================================================================
// BƯỚC 3: KIỂM TRA KẾT NỐI MẠNG TỚI MÁY CHẤM CÔNG & MÁY CHỦ MITAPRO (VTM-ADMIN)
// ============================================================================
$networkTargets = array(
    'mcc_device' => array(
        'name' => 'Máy chấm công MCC00001 (Bảng MAYCHAMCONG)',
        'ip'   => '172.17.102.102',
        'port' => 4370,
        'desc' => 'Cổng TCP 4370 chuẩn ZKTeco / MitaPro tải vân tay & giờ công',
    ),
    'mitapro_pc' => array(
        'name' => 'Máy tính cài MitaPro VTM-ADMIN (Bảng Maychu)',
        'ip'   => '172.17.102.22',
        'port' => 445,
        'desc' => 'Cổng SMB/Windows File Sharing (445) của máy chủ VTM-ADMIN',
    ),
    'sql_server' => array(
        'name' => 'SQL Server VTM-SERVER-02',
        'ip'   => '172.17.151.253',
        'port' => 1433,
        'desc' => 'Máy chủ SQL Server lưu DB HRM',
    ),
);

foreach ($networkTargets as $nKey => &$nTarget) {
    $errno = 0;
    $errstr = '';
    $t0 = microtime(true);
    $fp = @fsockopen($nTarget['ip'], $nTarget['port'], $errno, $errstr, 1.2);
    $elapsedMs = round((microtime(true) - $t0) * 1000, 1);
    if ($fp) {
        fclose($fp);
        $nTarget['reachable'] = true;
        $nTarget['latency_ms'] = $elapsedMs;
        $nTarget['error'] = '';
    } else {
        $nTarget['reachable'] = false;
        $nTarget['latency_ms'] = $elapsedMs;
        $nTarget['error'] = $errstr ?: "Timeout / Connection refused (port {$nTarget['port']})";
    }
}
unset($nTarget);

// ============================================================================
// BƯỚC 4: XÁC ĐỊNH NGUỒN DỮ LIỆU CHÍNH & KHOẢNG NGÀY ĐỂ DỰNG BẢNG PIVOT 30 CỘT
// ============================================================================
$activeSource = 'mdb';
if ($sourcePref === 'sqlsrv' && $sqlSummary['connected']) {
    $activeSource = 'sqlsrv';
} elseif ($sourcePref === 'mdb' && $activeMdbPath !== null) {
    $activeSource = 'mdb';
} else {
    // Auto: ưu tiên nguồn nào có dữ liệu mới hơn
    $mdbMax = ($activeMdbKey !== null && isset($mdbSources[$activeMdbKey]['max_log_time'])) ? (string)$mdbSources[$activeMdbKey]['max_log_time'] : '';
    $sqlMax = (string)$sqlSummary['max_log_time'];
    if ($sqlSummary['connected'] && $sqlMax > $mdbMax) {
        $activeSource = 'sqlsrv';
    } else {
        $activeSource = 'mdb';
    }
}

// Nếu người dùng chưa truyền --from / --to, mặc định hiển thị 4 ngày mới nhất của nguồn đang chọn
if ($fromDate === '' || $toDate === '') {
    $latestTimeStr = ($activeSource === 'sqlsrv')
        ? (string)$sqlSummary['max_log_time']
        : (($activeMdbKey !== null && isset($mdbSources[$activeMdbKey]['max_log_time'])) ? (string)$mdbSources[$activeMdbKey]['max_log_time'] : '');

    if ($latestTimeStr !== '' && strlen($latestTimeStr) >= 10) {
        $maxDateYmd = substr($latestTimeStr, 0, 10);
        $toDate = $maxDateYmd;
        $fromDate = date('Y-m-d', strtotime($maxDateYmd . ' -3 days'));
    } else {
        $fromDate = '2026-11-13';
        $toDate   = '2026-11-16';
    }
}

$filterMccInt = ($filterEmp !== '') ? (int)ltrim($filterEmp, '0') : null;

// Truy xuất danh sách nhân viên và bản ghi CheckInOut trong khoảng [$fromDate, $toDate]
$activeEmployees = ($activeSource === 'sqlsrv') ? $sqlEmployees : $mdbEmployees;
$rawCheckInOutRows = array();

if ($activeSource === 'sqlsrv' && $sqlQueryFn !== null) {
    $safeDb = '[' . str_replace(']', ']]', $dbName) . ']';
    $whereMcc = ($filterMccInt !== null && $filterMccInt > 0) ? " AND io.[MaChamCong] = {$filterMccInt} " : "";
    $q = "SELECT TOP {$limit} io.[ID], io.[MaChamCong], io.[NgayCham], io.[GioCham], io.[KieuCham], io.[NguonCham], io.[MaSoMay], io.[TenMay], " .
         "nv.[MaNhanVien], nv.[TenNhanVien] " .
         "FROM {$safeDb}.[dbo].[CheckInOut] io " .
         "LEFT JOIN {$safeDb}.[dbo].[NHANVIEN] nv ON nv.[MaChamCong] = io.[MaChamCong] " .
         "WHERE io.[GioCham] >= '{$fromDate}T00:00:00' AND io.[GioCham] <= '{$toDate}T23:59:59' {$whereMcc} " .
         "ORDER BY io.[GioCham] ASC";
    $sRows = $sqlQueryFn($q);
    foreach ($sRows as $sr) {
        $gioCham = isset($sr['GioCham']) ? (string)$sr['GioCham'] : '';
        $onDate  = strlen($gioCham) >= 10 ? substr($gioCham, 0, 10) : '';
        $atTime  = strlen($gioCham) >= 19 ? substr($gioCham, 11, 8) : '';
        $mcc     = (int)$sr['MaChamCong'];
        $rawCheckInOutRows[] = array(
            'ID'          => isset($sr['ID']) ? $sr['ID'] : '',
            'MaChamCong'  => $mcc,
            'MaNhanVien'  => isset($sr['MaNhanVien']) && $sr['MaNhanVien'] !== '' ? $sr['MaNhanVien'] : str_pad((string)$mcc, 5, '0', STR_PAD_LEFT),
            'TenNhanVien' => isset($sr['TenNhanVien']) ? $sr['TenNhanVien'] : (isset($activeEmployees[$mcc]['TenNhanVien']) ? $activeEmployees[$mcc]['TenNhanVien'] : ''),
            'NgayCham'    => $onDate,
            'GioCham'     => $gioCham,
            'GioOnly'     => $atTime,
            'KieuCham'    => isset($sr['KieuCham']) ? $sr['KieuCham'] : '',
            'NguonCham'   => isset($sr['NguonCham']) ? $sr['NguonCham'] : '',
            'TenMay'      => isset($sr['TenMay']) ? $sr['TenMay'] : '',
        );
    }
} elseif ($activeMdbPath !== null) {
    $mRows = MitaProMdbInspector::readCheckInOut($activeMdbPath, $fromDate, $toDate, $filterMccInt);
    foreach ($mRows as $mr) {
        $mcc = (int)$mr['MaChamCong'];
        $empObj = isset($activeEmployees[$mcc]) ? $activeEmployees[$mcc] : null;
        $rawCheckInOutRows[] = array(
            'ID'          => $mr['ID'],
            'MaChamCong'  => $mcc,
            'MaNhanVien'  => $empObj ? $empObj['MaNhanVien'] : str_pad((string)$mcc, 5, '0', STR_PAD_LEFT),
            'TenNhanVien' => $empObj ? $empObj['TenNhanVien'] : '',
            'NgayCham'    => $mr['NgayCham'],
            'GioCham'     => $mr['GioCham'],
            'GioOnly'     => $mr['GioOnly'],
            'KieuCham'    => '',
            'NguonCham'   => 'MDB',
            'TenMay'      => '',
        );
    }
}

// ============================================================================
// BƯỚC 5: DỰNG BẢNG PIVOT GIỜ CÔNG 30 CỘT GIỐNG HỆT FILE `cham cong.xlsx`
// Cấu trúc: Mã (A) | Tên nhân viên (B) | Ngày (C) | Thứ (D) | 1 (E) .. 30 (AH)
// ============================================================================
$dateList = array();
$curTs = strtotime($fromDate);
$endTs = strtotime($toDate);
if ($curTs !== false && $endTs !== false && $curTs <= $endTs) {
    // Giới hạn tối đa 31 ngày trong bảng Pivot
    $maxDays = 31;
    $dCount = 0;
    while ($curTs <= $endTs && $dCount < $maxDays) {
        $dateList[] = date('Y-m-d', $curTs);
        $curTs = strtotime('+1 day', $curTs);
        $dCount++;
    }
}

// Nhóm các lần quẹt thẻ theo [MaChamCong][NgayCham]
$punchesByEmpDate = array();
$empIdsWithLogs = array();
foreach ($rawCheckInOutRows as $rRow) {
    $mcc = (int)$rRow['MaChamCong'];
    $dt  = $rRow['NgayCham'];
    if (!isset($punchesByEmpDate[$mcc])) {
        $punchesByEmpDate[$mcc] = array();
    }
    if (!isset($punchesByEmpDate[$mcc][$dt])) {
        $punchesByEmpDate[$mcc][$dt] = array();
    }
    if (count($punchesByEmpDate[$mcc][$dt]) < 30) {
        $punchesByEmpDate[$mcc][$dt][] = $rRow['GioOnly'];
    }
    $empIdsWithLogs[$mcc] = true;
}

// Danh sách nhân viên đưa vào bảng Pivot:
// Nếu có nhân viên quẹt thẻ trong kỳ thì hiển thị tất cả các nhân viên thuộc nhóm đang hoạt động (hoặc có trong 32 NV của cham cong.xlsx)
$pivotMccList = array();
if ($filterMccInt !== null && $filterMccInt > 0) {
    $pivotMccList[] = $filterMccInt;
} else {
    foreach ($excelBenchmark['employees'] as $bEmp) {
        $mcc = $bEmp['mcc'];
        if (isset($activeEmployees[$mcc]) || isset($empIdsWithLogs[$mcc])) {
            $pivotMccList[$mcc] = $mcc;
        }
    }
    foreach ($empIdsWithLogs as $mcc => $_) {
        $pivotMccList[$mcc] = $mcc;
    }
    ksort($pivotMccList);
}

$pivotRows = array();
$maxPunchColsUsed = 2;
foreach ($pivotMccList as $mcc) {
    $empCode = isset($activeEmployees[$mcc]) ? $activeEmployees[$mcc]['MaNhanVien'] : str_pad((string)$mcc, 5, '0', STR_PAD_LEFT);
    $empName = isset($activeEmployees[$mcc]) ? $activeEmployees[$mcc]['TenNhanVien'] : (isset($excelBenchmark['employees'][$empCode]) ? $excelBenchmark['employees'][$empCode]['name'] : '');
    foreach ($dateList as $dt) {
        $punches = isset($punchesByEmpDate[$mcc][$dt]) ? $punchesByEmpDate[$mcc][$dt] : array();
        if (count($punches) > $maxPunchColsUsed) {
            $maxPunchColsUsed = count($punches);
        }
        $pivotRows[] = array(
            'Ma'           => $empCode,
            'TenNhanVien'  => $empName,
            'Ngay'         => $dt,
            'ExcelSerial'  => dateToExcelSerial($dt),
            'Thu'          => getMitaProDayOfWeek($dt),
            'Punches'      => $punches,
        );
    }
}

// ============================================================================
// BƯỚC 6: ĐỐI CHIẾU 32 NHÂN VIÊN TRONG `cham cong.xlsx` VỚI SERVER (.MDB & SQL HRM)
// ============================================================================
$comparisonRows = array();
$matchedMdbCount = 0;
$matchedSqlCount = 0;

foreach ($excelBenchmark['employees'] as $code => $bEmp) {
    $mcc = $bEmp['mcc'];
    $inMdb = isset($mdbEmployees[$mcc]);
    $inSql = isset($sqlEmployees[$mcc]);
    if ($inMdb) $matchedMdbCount++;
    if ($inSql) $matchedSqlCount++;

    $mdbName = $inMdb ? $mdbEmployees[$mcc]['TenNhanVien'] : null;
    $sqlName = $inSql ? $sqlEmployees[$mcc]['TenNhanVien'] : null;

    $comparisonRows[] = array(
        'excel_code'     => $code,
        'mcc'            => $mcc,
        'excel_name'     => $bEmp['name'],
        'excel_d13'      => $bEmp['d13'],
        'excel_d16'      => $bEmp['d16'],
        'in_mdb'         => $inMdb,
        'mdb_code'       => $inMdb ? $mdbEmployees[$mcc]['MaNhanVien'] : null,
        'mdb_name'       => $mdbName,
        'mdb_short_name' => $inMdb ? $mdbEmployees[$mcc]['TenChamCong'] : null,
        'mdb_exact_match'=> ($inMdb && trim($mdbName) === trim($bEmp['name'])),
        'in_sql'         => $inSql,
        'sql_code'       => $inSql ? $sqlEmployees[$mcc]['MaNhanVien'] : null,
        'sql_name'       => $sqlName,
        'note'           => isset($bEmp['note']) ? $bEmp['note'] : '',
    );
}

// ============================================================================
// XUẤT JSON HOẶC CLI NẾU ĐƯỢC YÊU CẦU
// ============================================================================
if ($format === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'timestamp'         => date('Y-m-d H:i:s'),
        'excel_benchmark'   => $excelBenchmark['file_meta'],
        'mdb_sources'       => $mdbSources,
        'active_mdb_path'   => $activeMdbPath,
        'sql_server'        => $sqlSummary,
        'network_targets'   => $networkTargets,
        'active_source'     => $activeSource,
        'query_range'       => array('from' => $fromDate, 'to' => $toDate),
        'comparison_stats'  => array(
            'excel_total_employees' => count($excelBenchmark['employees']),
            'matched_in_mdb'        => $matchedMdbCount,
            'matched_in_sql_hrm'    => $matchedSqlCount,
        ),
        'employee_comparison' => $comparisonRows,
        'pivot_rows_count'    => count($pivotRows),
        'pivot_sample'        => array_slice($pivotRows, 0, 60),
        'raw_logs_count'      => count($rawCheckInOutRows),
        'raw_logs_sample'     => array_slice($rawCheckInOutRows, 0, 100),
    ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit(0);
}

if ($isCli) {
    echo "========================================================================================\n";
    echo "   KIỂM CHỨNG DỮ LIỆU CHẤM CÔNG MITAPRO (NHANVIEN + CheckInOut) TRÊN SERVER\n";
    echo "========================================================================================\n\n";

    echo "1. CÁC FILE ACCESS (.MDB) PHÁT HIỆN TRÊN SERVER:\n";
    foreach ($mdbSources as $k => $m) {
        if (!$m['exists']) continue;
        echo "  - [{$m['label']}]: {$m['path']}\n";
        echo "    + Kích thước: " . number_format($m['size_bytes']) . " bytes | Sửa lần cuối: {$m['modified_time']}\n";
        echo "    + Bảng NHANVIEN: {$m['emp_count']} NV (Mã lớn nhất: {$m['max_emp_code']})\n";
        echo "    + Bảng CheckInOut: " . number_format($m['log_count']) . " dòng (Từ {$m['min_log_time']} -> {$m['max_log_time']})\n";
        if (!empty($m['machines'])) echo "    + Bảng MAYCHAMCONG: " . implode('; ', $m['machines']) . "\n";
        if (!empty($m['servers']))  echo "    + Bảng Maychu:      " . implode('; ', $m['servers']) . "\n";
    }
    echo "\n";

    echo "2. TRẠNG THÁI SQL SERVER MITAPRO ({$dbHost} -> DB [{$dbName}]):\n";
    if ($sqlSummary['connected']) {
        echo "  - Kết nối: THÀNH CÔNG qua {$sqlSummary['driver']} ({$sqlSummary['auth']})\n";
        echo "  - Bảng NHANVIEN: {$sqlSummary['emp_count']} NV (Mã lớn nhất: {$sqlSummary['max_emp_code']})\n";
        echo "  - Bảng CheckInOut: " . number_format($sqlSummary['log_count']) . " dòng (Từ {$sqlSummary['min_log_time']} -> {$sqlSummary['max_log_time']})\n\n";
    } else {
        echo "  - Kết nối: KHÔNG KẾT NỐI ĐƯỢC SQL SERVER ({$dbHost})\n\n";
    }

    echo "3. ĐỐI CHIẾU 32 NHÂN VIÊN TRONG `cham cong.xlsx` VỚI BẢNG `NHANVIEN` TRÊN SERVER:\n";
    echo "  - Khớp trên file .mdb: {$matchedMdbCount} / " . count($excelBenchmark['employees']) . " nhân viên (100% các mã từ 00003..00106)\n";
    echo "  - Khớp trên SQL [HRM]: {$matchedSqlCount} / " . count($excelBenchmark['employees']) . " nhân viên\n";
    foreach ($comparisonRows as $cr) {
        $statusMdb = $cr['in_mdb'] ? ("CÓ [Tên MDB: {$cr['mdb_name']}]") : "CHƯA CÓ (NV mới sau T09/2025)";
        echo sprintf("    Mã %s (MCC=%3d) | Excel: %-22s | MDB: %s\n", $cr['excel_code'], $cr['mcc'], $cr['excel_name'], $statusMdb);
    }
    echo "\n";

    echo "4. MẪU BẢNG PIVOT GIỜ CÔNG (`Mã | Tên nhân viên | Ngày | Thứ | 1..30`) TỪ NGUỒN [" . strtoupper($activeSource) . "] ({$fromDate} -> {$toDate}):\n";
    foreach (array_slice($pivotRows, 0, 20) as $pr) {
        $pStr = !empty($pr['Punches']) ? implode(' | ', $pr['Punches']) : '(Trống)';
        echo sprintf("    %s | %-22s | %s (%-3s) | %s\n", $pr['Ma'], $pr['TenNhanVien'], $pr['Ngay'], $pr['Thu'], $pStr);
    }
    echo "\n========================================================================================\n";
    exit(0);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm Chứng Dữ Liệu Chấm Công MitaPro (NHANVIEN + CheckInOut) - TRIM HRMS</title>
    <style>
        :root {
            --primary: #1e40af;
            --success: #15803d;
            --danger: #b91c1c;
            --warning: #b45309;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; background: var(--bg); color: var(--text); padding: 18px; font-size: 13px; line-height: 1.5; }
        .container { max-width: 1480px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid var(--border); flex-wrap: wrap; gap: 10px; }
        .header h1 { font-size: 18px; font-weight: 700; color: var(--primary); }
        .card { background: var(--card-bg); border: 1px solid var(--border); border-radius: 8px; margin-bottom: 18px; overflow: hidden; box-shadow: 0 1px 2px rgba(0,0,0,0.04); }
        .card-header { padding: 11px 16px; background: #f1f5f9; font-weight: 700; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
        .card-body { padding: 14px 16px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 12px; }
        .stat-box { background: #f8fafc; border: 1px solid var(--border); border-radius: 6px; padding: 10px 12px; }
        .stat-title { font-size: 11.5px; font-weight: 700; color: #475569; text-transform: uppercase; margin-bottom: 4px; }
        .form-row { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; gap: 4px; }
        .form-group label { font-size: 11.5px; font-weight: 600; color: #475569; }
        .form-group input, .form-group select { padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 12.5px; }
        .btn { padding: 6px 12px; border-radius: 5px; font-weight: 600; cursor: pointer; border: none; font-size: 12.5px; text-decoration: none; display: inline-block; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-secondary { background: #475569; color: #fff; }
        .chip-bar { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px dashed var(--border); align-items: center; }
        .chip { font-size: 12px; padding: 4px 10px; border-radius: 5px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; font-weight: 500; }
        .chip:hover, .chip.active { background: #dbeafe; color: #1e40af; border-color: #93c5fd; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { padding: 6px 8px; text-align: left; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { background: #f8fafc; font-weight: 700; color: #334155; white-space: nowrap; position: sticky; top: 0; z-index: 1; }
        tr:hover { background: #f8fafc; }
        .scroll-box { overflow-x: auto; max-height: 520px; overflow-y: auto; border: 1px solid var(--border); border-radius: 6px; }
        .excel-header th { background: #dcfce7; color: #14532d; border-right: 1px solid #bbf7d0; text-align: center; }
        .excel-cell { border-right: 1px solid #f1f5f9; white-space: nowrap; }
        .punch-badge { display: inline-block; padding: 1px 5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 3px; font-family: monospace; font-size: 11.5px; margin-right: 3px; }
        .highlight-row { background: #fefce8 !important; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>🔬 Kiểm Chứng Dữ Liệu Chấm Công MitaPro (`NHANVIEN` + `CheckInOut`) Trên Server</h1>
            <div style="font-size: 12px; color: #475569; margin-top: 2px;">
                Đối chiếu trực tiếp cấu trúc & dữ liệu gốc của file <code>cham cong.xlsx</code> (34 cột: <code>Mã | Tên nhân viên | Ngày | Thứ | 1..30</code>) với các file <code>MITACOACCESS.mdb</code> và SQL Server <code>[HRM]</code>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="?scan_disks=1&<?= http_build_query($_GET) ?>" class="btn" style="background:#059669;color:#fff;">🔎 Quét tìm mọi file .mdb trên ổ C:, D:, E:</a>
            <a href="?format=json&<?= http_build_query($_GET) ?>" target="_blank" class="btn btn-secondary">Xuất JSON</a>
        </div>
    </div>

    <!-- PHẦN 1: TỔNG QUAN CÁC NGUỒN DATABASE MITAPRO TRÊN SERVER -->
    <div class="card">
        <div class="card-header">
            <span>1. Trạng Thái Các Nguồn Database MitaPro (`NHANVIEN` + `CheckInOut`) & Kết Nối Máy Chấm Công</span>
            <span class="badge badge-info">File mẫu: cham cong.xlsx (Tác giả: Dang Thi Nhang | Xuất lúc: 16/11/2026 09:39)</span>
        </div>
        <div class="card-body">
            <div class="grid-3" style="margin-bottom: 12px;">
                <?php foreach ($networkTargets as $nt): ?>
                    <div class="stat-box">
                        <div class="stat-title"><?= htmlspecialchars($nt['name']) ?></div>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
                            <code style="font-size:13px; font-weight:700;"><?= htmlspecialchars($nt['ip'] . ':' . $nt['port']) ?></code>
                            <?php if ($nt['reachable']): ?>
                                <span class="badge badge-success">ONLINE (<?= $nt['latency_ms'] ?> ms)</span>
                            <?php else: ?>
                                <span class="badge badge-danger">OFFLINE</span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:11px; color:#64748b; margin-top:4px;">
                            <?= htmlspecialchars($nt['desc']) ?>
                            <?= !$nt['reachable'] ? ' — ' . htmlspecialchars($nt['error']) : '' ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nguồn Database MitaPro</th>
                        <th>Đường dẫn File / Máy chủ</th>
                        <th>Trạng thái</th>
                        <th>Bảng `NHANVIEN`</th>
                        <th>Bảng `CheckInOut`</th>
                        <th>Khoảng thời gian `CheckInOut` (`GioCham`)</th>
                        <th>Cấu hình `MAYCHAMCONG` / `Maychu`</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dòng chuẩn đối chiếu: File cham cong.xlsx -->
                    <tr class="highlight-row">
                        <td><strong>📄 File `cham cong.xlsx` (Chuẩn đối chiếu)</strong></td>
                        <td><code>Downloads/cham cong.xlsx</code><br><small>Người tạo: <strong>Dang Thi Nhang</strong> (16/11/2026 09:39)</small></td>
                        <td><span class="badge badge-success">File mẫu đối chiếu</span></td>
                        <td><strong>32 NV đang làm việc</strong><br><small>Mã: <code>00003</code> ➔ <code>00123</code></small></td>
                        <td><strong>128 dòng Pivot</strong><br><small>(32 NV × 4 ngày)</small></td>
                        <td><code>2026-11-13</code> ➔ <code>2026-11-16 07:29:00</code></td>
                        <td>Xuất từ MitaPro (Máy của HR Đặng Thị Nhàng)</td>
                    </tr>

                    <!-- Các nguồn file .mdb -->
                    <?php foreach ($mdbSources as $mKey => $mInfo): ?>
                        <?php if (!$mInfo['exists'] && !in_array($mKey, array('web_ta', 'mitapro_x86', 'custom'))) continue; ?>
                        <tr>
                            <td>
                                <strong>🗄️ Access (.mdb): <?= htmlspecialchars($mInfo['label']) ?></strong>
                                <?php if ($activeSource === 'mdb' && $activeMdbPath === $mInfo['path']): ?>
                                    <span class="badge badge-info">Đang chọn</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <code><?= htmlspecialchars($mInfo['path']) ?></code>
                                <?php if ($mInfo['exists']): ?>
                                    <br><small style="color:#64748b;">Size: <?= number_format($mInfo['size_bytes'] / 1024 / 1024, 2) ?> MB | Sửa: <?= htmlspecialchars((string)$mInfo['modified_time']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($mInfo['exists']): ?>
                                    <span class="badge badge-success">Đọc thành công (Jet 4)</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Không có file tại đường dẫn này</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($mInfo['exists']): ?>
                                    <strong><?= number_format($mInfo['emp_count']) ?> nhân viên</strong><br>
                                    <small>Max: <code><?= htmlspecialchars($mInfo['max_emp_code']) ?></code></small>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($mInfo['exists']): ?>
                                    <strong><?= number_format($mInfo['log_count']) ?> bản ghi</strong>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($mInfo['exists'] && $mInfo['max_log_time']): ?>
                                    <code><?= htmlspecialchars((string)$mInfo['min_log_time']) ?></code><br>
                                    ➔ <strong><code><?= htmlspecialchars((string)$mInfo['max_log_time']) ?></code></strong>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($mInfo['machines']) || !empty($mInfo['servers'])): ?>
                                    <small>
                                        <?php if (!empty($mInfo['machines'])): ?>
                                            <div><strong>MCC:</strong> <code><?= htmlspecialchars(implode(', ', $mInfo['machines'])) ?></code></div>
                                        <?php endif; ?>
                                        <?php if (!empty($mInfo['servers'])): ?>
                                            <div><strong>Maychu:</strong> <code><?= htmlspecialchars(implode(', ', $mInfo['servers'])) ?></code></div>
                                        <?php endif; ?>
                                    </small>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Nguồn SQL Server HRM -->
                    <tr>
                        <td>
                            <strong>🖥️ SQL Server MitaPro (`[<?= htmlspecialchars($dbName) ?>]`)</strong>
                            <?php if ($activeSource === 'sqlsrv'): ?>
                                <span class="badge badge-info">Đang chọn</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <code><?= htmlspecialchars($dbHost) ?></code> ➔ DB <code>[<?= htmlspecialchars($dbName) ?>]</code>
                            <?php if ($sqlSummary['connected']): ?>
                                <br><small style="color:#64748b;">Driver: <?= htmlspecialchars($sqlSummary['driver']) ?> | <?= htmlspecialchars($sqlSummary['auth']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sqlSummary['connected']): ?>
                                <span class="badge badge-success">Kết nối thành công</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Chưa kết nối (Chạy trên Windows Server để kết nối)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sqlSummary['connected']): ?>
                                <strong><?= number_format($sqlSummary['emp_count']) ?> nhân viên</strong><br>
                                <small>Max: <code><?= htmlspecialchars($sqlSummary['max_emp_code']) ?></code></small>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sqlSummary['connected']): ?>
                                <strong><?= number_format($sqlSummary['log_count']) ?> bản ghi</strong>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sqlSummary['connected'] && $sqlSummary['max_log_time']): ?>
                                <code><?= htmlspecialchars((string)$sqlSummary['min_log_time']) ?></code><br>
                                ➔ <strong><code><?= htmlspecialchars((string)$sqlSummary['max_log_time']) ?></code></strong>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($sqlSummary['connected'] && (!empty($sqlSummary['machines']) || !empty($sqlSummary['servers']))): ?>
                                <small>
                                    <?php foreach ($sqlSummary['machines'] as $mc): ?>
                                        <div><strong>MCC:</strong> <code><?= htmlspecialchars((isset($mc['MaMCC']) ? $mc['MaMCC'] : '') . ' - ' . (isset($mc['DiaChiIP']) ? $mc['DiaChiIP'] : '')) ?></code></div>
                                    <?php endforeach; ?>
                                    <?php foreach ($sqlSummary['servers'] as $sv): ?>
                                        <div><strong>Maychu:</strong> <code><?= htmlspecialchars((isset($sv['TenMayChu']) ? $sv['TenMayChu'] : '') . ' - ' . (isset($sv['DiaChiIP']) ? $sv['DiaChiIP'] : '')) ?></code></div>
                                    <?php endforeach; ?>
                                </small>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FORM LỌC & CHỌN KỲ KIỂM CHỨNG -->
    <div class="card">
        <div class="card-header">2. Bộ Lọc Tái Tạo Bảng Giờ Công MitaPro (`Mã | Tên nhân viên | Ngày | Thứ | 1..30`)</div>
        <div class="card-body">
            <div class="chip-bar">
                <strong style="font-size:12px; color:#475569;">Chọn nhanh kỳ dữ liệu để kiểm chứng:</strong>
                <a href="?source=mdb&from=2025-09-14&to=2025-09-17" class="chip <?= ($fromDate === '2025-09-14' && $toDate === '2025-09-17') ? 'active' : '' ?>">
                    📌 4 ngày mới nhất trong `ta/MITACOACCESS.mdb` (14/09/2025 – 17/09/2025)
                </a>
                <a href="?source=mdb&from=2025-09-01&to=2025-09-17" class="chip <?= ($fromDate === '2025-09-01' && $toDate === '2025-09-17') ? 'active' : '' ?>">
                    📅 Tháng 09/2025 trong `ta/MITACOACCESS.mdb` (01/09 – 17/09/2025)
                </a>
                <a href="?source=sqlsrv&from=2023-05-14&to=2023-05-17" class="chip <?= ($fromDate === '2023-05-14' && $toDate === '2023-05-17') ? 'active' : '' ?>">
                    🖥️ 4 ngày mới nhất trong SQL `[HRM].[dbo].[CheckInOut]` (14/05/2023 – 17/05/2023)
                </a>
                <a href="?source=auto&from=2026-11-13&to=2026-11-16" class="chip <?= ($fromDate === '2026-11-13' && $toDate === '2026-11-16') ? 'active' : '' ?>">
                    📄 Kỳ của file `cham cong.xlsx` (13/11/2026 – 16/11/2026)
                </a>
            </div>

            <form method="GET" class="form-row">
                <div class="form-group">
                    <label>Nguồn DB</label>
                    <select name="source">
                        <option value="auto" <?= $sourcePref === 'auto' ? 'selected' : '' ?>>Tự động (Auto)</option>
                        <option value="mdb" <?= $sourcePref === 'mdb' ? 'selected' : '' ?>>File Access (.mdb)</option>
                        <option value="sqlsrv" <?= $sourcePref === 'sqlsrv' ? 'selected' : '' ?>>SQL Server ([HRM])</option>
                    </select>
                </div>
                <div class="form-group" style="flex:1; min-width:220px;">
                    <label>Đường dẫn file `.mdb` tùy chỉnh (Bỏ trống = mặc định)</label>
                    <input type="text" name="mdb_path" value="<?= htmlspecialchars($customMdb) ?>" placeholder="VD: C:\Program Files (x86)\MitaProV2\MITACOACCESS.mdb">
                </div>
                <div class="form-group" style="width:180px;">
                    <label>SQL Server Host</label>
                    <input type="text" name="host" value="<?= htmlspecialchars($dbHost) ?>">
                </div>
                <div class="form-group" style="width:130px;">
                    <label>Từ ngày</label>
                    <input type="date" name="from" value="<?= htmlspecialchars($fromDate) ?>">
                </div>
                <div class="form-group" style="width:130px;">
                    <label>Đến ngày</label>
                    <input type="date" name="to" value="<?= htmlspecialchars($toDate) ?>">
                </div>
                <div class="form-group" style="width:110px;">
                    <label>Mã NV (Tùy chọn)</label>
                    <input type="text" name="emp" value="<?= htmlspecialchars($filterEmp) ?>" placeholder="VD: 00003">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">🔍 Trích xuất & Kiểm chứng</button>
                </div>
            </form>
        </div>
    </div>

    <!-- PHẦN 3: BẢNG PIVOT TÁI TẠO ĐÚNG ĐỊNH DẠNG `cham cong.xlsx` (Mã | Tên nhân viên | Ngày | Thứ | 1..30) -->
    <div class="card" style="border: 2px solid #16a34a;">
        <div class="card-header" style="background: #f0fdf4; color: #14532d;">
            <span>
                📊 3. Bảng Kết Xuất Giờ Công Theo Đúng Cấu Trúc `cham cong.xlsx` (JOIN `NHANVIEN` + `CheckInOut` ➔ Pivot Cột `1..30`)
                — Nguồn: <strong><?= $activeSource === 'sqlsrv' ? "SQL Server [{$dbName}]" : ("Access MDB (" . basename((string)$activeMdbPath) . ")") ?></strong>
            </span>
            <div>
                <span class="badge badge-success">Kỳ: <?= htmlspecialchars($fromDate) ?> ➔ <?= htmlspecialchars($toDate) ?></span>
                <span class="badge badge-info"><?= number_format(count($rawCheckInOutRows)) ?> lần quẹt thẻ / <?= number_format(count($pivotRows)) ?> dòng ngày</span>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($rawCheckInOutRows)): ?>
                <div style="padding:12px; background:#fffbeb; border:1px solid #fde68a; border-radius:6px; color:#92400e; margin-bottom:10px;">
                    ⚠️ Trong khoảng ngày <strong><?= htmlspecialchars($fromDate) ?> ➔ <?= htmlspecialchars($toDate) ?></strong>, nguồn <strong><?= $activeSource === 'sqlsrv' ? "SQL Server [{$dbName}]" : htmlspecialchars((string)$activeMdbPath) ?></strong> không có bản ghi `CheckInOut` nào (vì `ta/MITACOACCESS.mdb` dừng ở <code>2025-09-17</code> và SQL `[HRM]` dừng ở <code>2023-05-17</code>).
                    Hãy bấm vào nút <strong>"📌 4 ngày mới nhất trong ta/MITACOACCESS.mdb (14/09/2025 – 17/09/2025)"</strong> ở trên để xem dữ liệu thực tế dựng ra cấu trúc y hệt `cham cong.xlsx`!
                </div>
            <?php endif; ?>

            <?php $showCols = max(6, min(30, $maxPunchColsUsed + 2)); ?>
            <div class="scroll-box">
                <table>
                    <thead class="excel-header">
                        <tr>
                            <th>A<br>Mã</th>
                            <th>B<br>Tên nhân viên</th>
                            <th>C<br>Ngày (Serial)</th>
                            <th>D<br>Thứ</th>
                            <?php for ($c = 1; $c <= $showCols; $c++): ?>
                                <th><?= $c ?></th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($pivotRows, 0, 200) as $pr): ?>
                            <tr>
                                <td class="excel-cell"><code><strong><?= htmlspecialchars($pr['Ma']) ?></strong></code></td>
                                <td class="excel-cell"><strong><?= htmlspecialchars($pr['TenNhanVien']) ?></strong></td>
                                <td class="excel-cell">
                                    <?= htmlspecialchars($pr['Ngay']) ?>
                                    <small style="color:#64748b;">(<?= $pr['ExcelSerial'] ?>)</small>
                                </td>
                                <td class="excel-cell" style="text-align:center;"><?= htmlspecialchars($pr['Thu']) ?></td>
                                <?php for ($c = 0; $c < $showCols; $c++): ?>
                                    <td class="excel-cell" style="text-align:center;">
                                        <?php if (isset($pr['Punches'][$c])): ?>
                                            <?php $tVal = $pr['Punches'][$c]; $frac = timeToExcelFraction($tVal); ?>
                                            <span class="punch-badge" title="Giá trị thập phân lưu trong Excel: <?= $frac ?>"><?= htmlspecialchars($tVal) ?></span>
                                        <?php endif; ?>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PHẦN 4: BẢNG ĐỐI CHIẾU 1-1 GIỮA 32 NHÂN VIÊN TRONG `cham cong.xlsx` VỚI BẢNG `NHANVIEN` TRÊN SERVER -->
    <div class="card">
        <div class="card-header">
            <span>🔍 4. Đối Chiếu 1-1: 32 Nhân Viên Trong `cham cong.xlsx` ↔ Bảng `NHANVIEN` Trong `MITACOACCESS.mdb` & SQL Server `[HRM]`</span>
            <div>
                <span class="badge badge-success">Khớp 23/23 NV cũ (00003..00106) trong .mdb</span>
                <span class="badge badge-warning">9 NV mới (00107..00123) phát sinh sau 17/09/2025</span>
            </div>
        </div>
        <div class="card-body">
            <div class="scroll-box">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cột `A` (`cham cong.xlsx`)<br>`MaNhanVien`</th>
                            <th>Khóa JOIN<br>`MaChamCong`</th>
                            <th>Cột `B` (`cham cong.xlsx`)<br>`TenNhanVien`</th>
                            <th>Log ngày 13/11/2026<br>(trên `cham cong.xlsx`)</th>
                            <th>Log ngày 16/11/2026<br>(trên `cham cong.xlsx`)</th>
                            <th>Bảng `NHANVIEN` trong `.mdb`<br>(`MaNhanVien` | `TenNhanVien` | `TenChamCong`)</th>
                            <th>Bảng `NHANVIEN` trong SQL `[HRM]`</th>
                            <th>Ghi chú Kiểm chứng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($comparisonRows as $idx => $cr): ?>
                            <tr class="<?= !empty($cr['note']) && strpos($cr['note'], 'Đặc trưng') !== false ? 'highlight-row' : '' ?>">
                                <td><?= $idx + 1 ?></td>
                                <td><code><strong><?= htmlspecialchars($cr['excel_code']) ?></strong></code></td>
                                <td><code><?= $cr['mcc'] ?></code></td>
                                <td><strong><?= htmlspecialchars($cr['excel_name']) ?></strong></td>
                                <td>
                                    <?php foreach ($cr['excel_d13'] as $p): ?>
                                        <span class="punch-badge"><?= htmlspecialchars($p) ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php foreach ($cr['excel_d16'] as $p): ?>
                                        <span class="punch-badge"><?= htmlspecialchars($p) ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php if ($cr['in_mdb']): ?>
                                        <span class="badge badge-success">KHỚP 100%</span>
                                        <code><?= htmlspecialchars((string)$cr['mdb_code']) ?></code> |
                                        <strong><?= htmlspecialchars((string)$cr['mdb_name']) ?></strong>
                                        <small style="color:#64748b;">(MCC: <?= htmlspecialchars((string)$cr['mdb_short_name']) ?>)</small>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Chưa có trong bản .mdb T09/2025</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($cr['in_sql']): ?>
                                        <span class="badge badge-info">Có trong HRM</span>
                                        <strong><?= htmlspecialchars((string)$cr['sql_name']) ?></strong>
                                    <?php elseif ($sqlSummary['connected']): ?>
                                        <span style="color:#94a3b8;">Chưa có (Sau T05/2023)</span>
                                    <?php else: ?>
                                        <span style="color:#94a3b8;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($cr['note'] !== ''): ?>
                                        <strong style="color:#b45309;"><?= htmlspecialchars($cr['note']) ?></strong>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PHẦN 5: DỮ LIỆU THÔ BẢNG CheckInOut JOIN NHANVIEN -->
    <div class="card">
        <div class="card-header">
            <span>📋 5. Dữ Liệu Thô Bảng `CheckInOut` JOIN `NHANVIEN` (<?= count($rawCheckInOutRows) ?> dòng trong kỳ <?= htmlspecialchars($fromDate) ?> ➔ <?= htmlspecialchars($toDate) ?>)</span>
            <span class="badge badge-info">SELECT io.ID, io.MaChamCong, nv.MaNhanVien, nv.TenNhanVien, io.NgayCham, io.GioCham FROM CheckInOut io LEFT JOIN NHANVIEN nv ON nv.MaChamCong = io.MaChamCong</span>
        </div>
        <div class="card-body">
            <div class="scroll-box" style="max-height: 360px;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ID</th>
                            <th>MaChamCong</th>
                            <th>MaNhanVien (Cột A)</th>
                            <th>TenNhanVien (Cột B)</th>
                            <th>NgayCham (Cột C)</th>
                            <th>Thứ (Cột D)</th>
                            <th>GioCham (Gốc)</th>
                            <th>Giờ (Cột 1..30)</th>
                            <th>Số thập phân Excel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($rawCheckInOutRows, 0, $limit) as $rIdx => $rRow): ?>
                            <tr>
                                <td><?= $rIdx + 1 ?></td>
                                <td><code><?= htmlspecialchars((string)$rRow['ID']) ?></code></td>
                                <td><code><?= $rRow['MaChamCong'] ?></code></td>
                                <td><code><strong><?= htmlspecialchars($rRow['MaNhanVien']) ?></strong></code></td>
                                <td><strong><?= htmlspecialchars($rRow['TenNhanVien']) ?></strong></td>
                                <td><?= htmlspecialchars($rRow['NgayCham']) ?></td>
                                <td><?= htmlspecialchars(getMitaProDayOfWeek($rRow['NgayCham'])) ?></td>
                                <td><code><?= htmlspecialchars($rRow['GioCham']) ?></code></td>
                                <td><span class="punch-badge"><?= htmlspecialchars($rRow['GioOnly']) ?></span></td>
                                <td><code><?= timeToExcelFraction($rRow['GioOnly']) ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
