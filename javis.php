<?php
/**
 * JAVIS - Trợ Lý Chuyên Gia PHP & Kiến Trúc Dữ Liệu Hệ Thống TRIM HRMS
 * Giao diện trò chuyện tương tự ChatGPT tại: http://localhost:8080/javis.php
 */
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Ho_Chi_Minh');

define('JAVIS_ROOT', __DIR__);
define('JAVIS_REF_DIR', __DIR__ . '/.agents/skills/javis/references');

// ============================================================================
// CORE ENGINE: PHÂN TÍCH SITEMAP, DATA LINEAGE & CODE PHP TRỰC TIẾP
// ============================================================================

class JavisEngine
{
    private $tableLineage = [];
    private $funcSitemap = '';
    private $salaryFormulas = '';

    public function __construct()
    {
        $this->loadReferences();
    }

    private function loadReferences()
    {
        $lineageFile = JAVIS_REF_DIR . '/table-lineage.md';
        if (file_exists($lineageFile)) {
            $content = file_get_contents($lineageFile);
            $sections = preg_split('/^##\s+`?([a-zA-Z0-9_]+)`?/m', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
            for ($i = 1; $i < count($sections); $i += 2) {
                $tbl = strtolower(trim($sections[$i]));
                $body = isset($sections[$i + 1]) ? trim($sections[$i + 1]) : '';
                $this->tableLineage[$tbl] = $this->parseTableSection($body);
            }
        }

        $funcFile = JAVIS_REF_DIR . '/functional-sitemap.md';
        if (file_exists($funcFile)) {
            $this->funcSitemap = file_get_contents($funcFile);
        }

        $salFile = JAVIS_REF_DIR . '/salary-formulas.md';
        if (file_exists($salFile)) {
            $this->salaryFormulas = file_get_contents($salFile);
        }
    }

    private function parseTableSection($body)
    {
        $ops = [
            'INSERT' => [],
            'UPDATE' => [],
            'DELETE' => [],
            'READ'   => [],
        ];
        $lines = explode("\n", $body);
        foreach ($lines as $line) {
            foreach (['INSERT', 'UPDATE', 'DELETE', 'READ'] as $op) {
                if (stripos($line, "**$op") !== false) {
                    if (preg_match_all('/`([^`]+)`/', $line, $m)) {
                        $ops[$op] = $m[1];
                    }
                }
            }
        }
        return $ops;
    }

    public function getAllTables()
    {
        return array_keys($this->tableLineage);
    }

    /**
     * Tìm tên hàm (function / trigger / procedure) chứa dòng $lineNum trong file $relPath
     */
    public function InspectCodeLocation($relPath, $lineSpec)
    {
        $fullPath = JAVIS_ROOT . '/' . ltrim($relPath, '/');
        if (!file_exists($fullPath) || !is_file($fullPath)) {
            return null;
        }

        $lines = file($fullPath);
        $totalLines = count($lines);

        if (preg_match('/L?(\d+)(?:-L?(\d+))?/i', $lineSpec, $m)) {
            $startLine = (int)$m[1];
            $endLine = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : $startLine;
        } else {
            $startLine = 1;
            $endLine = min(20, $totalLines);
        }

        // Quét ngược lên trên từ $startLine để tìm function / class / trigger / action
        $enclosingFunction = null;
        $enclosingClass = null;
        $enclosingAction = null;

        for ($i = min($startLine - 1, $totalLines - 1); $i >= 0; $i--) {
            $l = $lines[$i];
            if ($enclosingFunction === null) {
                if (preg_match('/function\s+([a-zA-Z0-9_]+)\s*\(([^)]*)\)/i', $l, $fm)) {
                    $enclosingFunction = $fm[1] . '(' . trim($fm[2]) . ') [dòng ' . ($i + 1) . ']';
                } elseif (preg_match('/CREATE\s+(?:TRIGGER|PROCEDURE|FUNCTION)\s+`?([a-zA-Z0-9_]+)`?/i', $l, $tm)) {
                    $enclosingFunction = 'SQL Trigger/Procedure `' . $tm[1] . '` [dòng ' . ($i + 1) . ']';
                }
            }
            if ($enclosingClass === null && preg_match('/class\s+([a-zA-Z0-9_]+)/i', $l, $cm)) {
                $enclosingClass = $cm[1];
            }
            if ($enclosingAction === null && preg_match('/\$action\s*==\s*[\'"]([^\'"]+)[\'"]/i', $l, $am)) {
                $enclosingAction = "\$action == '" . $am[1] . "' [dòng " . ($i + 1) . "]";
            }
        }

        // Trích xuất đoạn code xung quanh
        $ctxStart = max(1, $startLine - 4);
        $ctxEnd = min($totalLines, $endLine + 5);
        $snippet = [];
        for ($i = $ctxStart; $i <= $ctxEnd; $i++) {
            $marker = ($i >= $startLine && $i <= $endLine) ? '>> ' : '   ';
            $snippet[] = sprintf("%s%4d | %s", $marker, $i, rtrim($lines[$i - 1], "\r\n"));
        }

        // Nếu nằm trong 1 hàm PHP, tìm xem những file nào trong hệ thống đang gọi hàm này
        $callers = [];
        if ($enclosingFunction && preg_match('/^([a-zA-Z0-9_]+)\(/', $enclosingFunction, $fnMatch)) {
            $fnName = $fnMatch[1];
            $callers = $this->findFunctionCallers($fnName, $relPath);
        }

        return [
            'file'      => $relPath,
            'lineSpec'  => "L$startLine" . ($endLine > $startLine ? "-L$endLine" : ""),
            'startLine' => $startLine,
            'endLine'   => $endLine,
            'function'  => $enclosingFunction ?: 'Global Script (Chạy trực tiếp khi gọi file)',
            'class'     => $enclosingClass,
            'action'    => $enclosingAction,
            'callers'   => $callers,
            'snippet'   => implode("\n", $snippet),
        ];
    }

    /**
     * Tìm các file gọi hàm $fnName
     */
    private function findFunctionCallers($fnName, $excludeFile = '')
    {
        $callers = [];
        $dirIt = new DirectoryIterator(JAVIS_ROOT);
        foreach ($dirIt as $fileinfo) {
            if ($fileinfo->isDot() || !$fileinfo->isFile()) {
                continue;
            }
            $fname = $fileinfo->getFilename();
            if (!preg_match('/\.(php|inc)$/i', $fname)) {
                continue;
            }
            if ($fname === $excludeFile || $fname === 'javis.php' || strpos($fname, '_bk') !== false) {
                continue;
            }
            $content = @file_get_contents($fileinfo->getPathname());
            if ($content && stripos($content, $fnName) !== false) {
                $lines = explode("\n", $content);
                foreach ($lines as $idx => $line) {
                    if (preg_match('/\b' . preg_quote($fnName, '/') . '\s*\(/i', $line) && stripos($line, 'function ' . $fnName) === false) {
                        $callers[] = $fname . ':L' . ($idx + 1);
                    }
                }
            }
        }
        return array_unique($callers);
    }

    /**
     * Mô tả ý nghĩa nghiệp vụ của từng file trong TRIM HRMS
     */
    public function getFileDescription($relPath)
    {
        $map = [
            'ImportTimeRecorderLog_Data.php'      => 'Chức năng **Import Dữ Liệu Quẹt Thẻ từ Excel** (`ImportTimeRecorderLog.php` -> `ImportTimeRecorderLog_Data.php`)',
            'includes/UtilFunctions.inc'          => 'Thư viện hàm nghiệp vụ cốt lõi dùng cho Web UI (`includes/UtilFunctions.inc`)',
            'includes/UtilFunctionsSchedule.inc'  => 'Thư viện hàm nghiệp vụ chạy tự động hàng ngày qua Task Scheduler (`includes/UtilFunctionsSchedule.inc`)',
            'ScheduledTasks_PerDay.php'           => 'Tác vụ tự động chạy mỗi ngày (`WindowsScheduledTasks_PerDay.bat` -> `ScheduledTasks_PerDay.php`)',
            'PreprocessData_Data.php'             => 'Chức năng **Xử Lý Dữ Liệu Chấm Công (Preprocess Data)** (`PreprocessData.php` -> `PreprocessData_Data.php`)',
            'ChangeEmployeeCode_Data.php'         => 'Chức năng **Đổi Mã Nhân Viên** (`ChangeEmployeeCode.php` -> `ChangeEmployeeCode_Data.php`)',
            'TimeAttendantRecord_Data.php'        => 'Màn hình **Xem Nhật Ký Quẹt Thẻ (Time Attendant Record)** (`TimeAttendantRecord.php`)',
            'ShiftAssignmentbyDept_Data.php'      => 'Màn hình **Phân Ca Theo Phòng Ban** (`ShiftAssignmentbyDept.php`)',
            'FinalProcessedTimesheet_Data.php'    => 'Chức năng **Tổng Hợp & Chốt Công Cuối Kỳ** (`FinalProcessedTimesheet.php`)',
            'ProcessedTimesheet_Data.php'         => 'Xử lý **Bảng Chấm Công Chi Tiết Theo Ngày** (`ProcessedTimesheet_Data.php`)',
            'CalculateSalary_Data.php'            => 'Chức năng **Tính Lương Tháng** (`CalculateSalary.php` -> `CalculateSalary_Data.php`)',
            'CalculateSalary13thMonth.php'        => 'Chức năng **Tính Lương Tháng 13** (`CalculateSalary13thMonth.php`)',
            'ExportTableSalaryFull.php'           => 'Chức năng **Xuất Bảng Lương Tổng Hợp (Summary + Hạch Toán KT + Detail)** (`ExportTableSalaryFull.php`)',
            'ExportTableSalaryDetail.php'         => 'Chức năng **Xuất Phiếu Lương Cá Nhân (Payslip)** (`ExportTableSalaryDetail.php`)',
            'sql/StoredProcedures_Triggers.txt'   => 'Định nghĩa **MySQL Triggers & Stored Procedures** (`sql/StoredProcedures_Triggers.txt`)',
            'BaseService.php'                     => 'Lớp dịch vụ nền tảng & xử lý Phép năm (`BaseService.php`)',
            'AttendanceService.php'               => 'Lớp dịch vụ Chấm công & Kết chuyển phép năm (`AttendanceService.php`)',
            'ImportAdvance_Data.php'              => 'Chức năng **Import Tạm Ứng Lương** (`ImportAdvance.php`)',
            'ImportAllowance_Data.php'            => 'Chức năng **Import Phụ Cấp Cố Định** (`ImportAllowance.php`)',
            'ImportSalaryHistory_Data.php'        => 'Chức năng **Import Lịch Sử Lương** (`ImportSalaryHistory.php`)',
            'InputAllowance_Data.php'             => 'Màn hình **Nhập Khoản Cộng Lương Tháng** (`InputAllowance.php`)',
            'InputDeductions_Data.php'            => 'Màn hình **Nhập Khoản Trừ Lương Tháng** (`InputDeductions.php`)',
            'ImportAdditionDeduction_Data.php'    => 'Chức năng **Import Khoản Cộng / Trừ Lương Tháng** (`ImportAdditionDeduction.php`)',
        ];
        return isset($map[$relPath]) ? $map[$relPath] : "File xử lý `$relPath`";
    }

    /**
     * Phân tích câu hỏi của người dùng và trả về câu trả lời Markdown giàu thông tin
     */
    public function answer($prompt)
    {
        $q = trim($prompt);
        $qLower = mb_strtolower($q, 'UTF-8');

        // 1. Kiểm tra xem người dùng có hỏi về 1 bảng (table) cụ thể không
        $matchedTable = $this->detectTableInPrompt($qLower);
        if ($matchedTable) {
            return $this->buildTableLineageResponse($matchedTable, $qLower);
        }

        // 2. Kiểm tra xem người dùng có hỏi về Lương / Bảng lương / CalculateSalary / ExportTableSalaryFull không
        if ($this->isSalaryQuestion($qLower)) {
            return $this->buildSalaryResponse($q, $qLower);
        }

        // 3. Kiểm tra xem người dùng có hỏi về Sitemap / Danh sách chức năng / Phép năm / Chấm công không
        if (preg_match('/(sitemap|chức năng|phân hệ|module|toàn bộ hệ thống|danh sách bảng|list table)/u', $qLower)) {
            return $this->buildSitemapOverviewResponse($qLower);
        }

        // 4. Tìm kiếm kết hợp trên cả 3 tài liệu Sitemap (Table + Salary + Functional)
        return $this->buildGeneralSearchResponse($q, $qLower);
    }

    private function detectTableInPrompt($qLower)
    {
        // Ưu tiên khớp chính xác tên bảng đầy đủ trước
        $tables = array_keys($this->tableLineage);
        usort($tables, function ($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($tables as $tbl) {
            if (strpos($qLower, $tbl) !== false) {
                return $tbl;
            }
        }

        // Khớp tên bảng rút gọn (bỏ tiền tố tbl hoặc tbl_)
        foreach ($tables as $tbl) {
            $short = preg_replace('/^tbl_?/', '', $tbl);
            if (strlen($short) >= 5 && strpos($qLower, $short) !== false) {
                return $tbl;
            }
        }

        // Một số alias thông dụng
        $aliases = [
            'quẹt thẻ'     => 'tbltimerecorderlog',
            'chốt công'    => 'tblfinaltimesheet',
            'bảng công'    => 'tblfinaltimesheet',
            'giờ công'     => 'tbluserworkhours',
            'phân ca'      => 'tblshiftkeys',
            'đi trễ'       => 'tblshiftdurationcheck',
            'về sớm'       => 'tblshiftdurationcheck',
            'tăng ca'      => 'tblovertimelist',
            'lịch sử lương'=> 'tblsalaryhistory',
            'tạm ứng'      => 'tbladvance',
        ];
        if (strpos($qLower, 'table') !== false || strpos($qLower, 'bảng') !== false || strpos($qLower, 'insert') !== false || strpos($qLower, 'nguồn') !== false) {
            foreach ($aliases as $kw => $tbl) {
                if (strpos($qLower, $kw) !== false && isset($this->tableLineage[$tbl])) {
                    return $tbl;
                }
            }
        }

        return null;
    }

    private function isSalaryQuestion($qLower)
    {
        $keywords = [
            'lương', 'bảng lương', 'calculatesalary', 'exporttablesalary', 'payslip', 'phiếu lương',
            'thực nhận', 'netpayment', 'thuế', 'pit', 'taxableincome', 'bhxh', 'bhyt', 'bhtn',
            'bảo hiểm', 'đoàn phí', 'unionfee', 'phụ cấp', 'allowance', 'chuyên cần', 'cơm ot',
            'meal_ot', 'tăng ca', 'ot150', 'ot200', 'ot300', 'không lương', 'unpaid', 'tạm ứng',
            'tháng 13', 'salary13', 'hạch toán', '622', '6271', '6411', '64211', 'giảm trừ gia cảnh'
        ];
        foreach ($keywords as $kw) {
            if (strpos($qLower, $kw) !== false) {
                return true;
            }
        }
        return false;
    }

    /**
     * Xây dựng báo cáo chi tiết về Data Lineage & Functions của 1 bảng
     */
    private function buildTableLineageResponse($table, $qLower)
    {
        $ops = $this->tableLineage[$table];
        $onlyInsert = (strpos($qLower, 'insert') !== false || strpos($qLower, 'đổ data') !== false || strpos($qLower, 'nguồn nào') !== false)
            && strpos($qLower, 'update') === false && strpos($qLower, 'read') === false;

        $md = [];
        $md[] = "## 🔍 Báo Cáo Truy Vết Bảng `" . $table . "` (Javis Data Lineage)";
        $md[] = "";

        // Nếu là bảng tbltimerecorderlog, hiển thị sơ đồ luồng tổng quan cực kỳ rõ ràng
        if ($table === 'tbltimerecorderlog') {
            $md[] = "### 📌 Tóm Tắt Nhanh Các Nguồn Đổ Dữ Liệu (`INSERT`) Vào `tbltimerecorderlog`";
            $md[] = "Bảng **`tbltimerecorderlog`** (Nhật ký quẹt thẻ chấm công) nhận dữ liệu `INSERT` trực tiếp từ **2 luồng chức năng PHP** và được xử lý tự động bởi **1 MySQL Trigger**:";
            $md[] = "1. **Luồng 1 — Import từ file Excel chấm công (`ImportTimeRecorderLog_Data.php`)**:";
            $md[] = "   - Người dùng upload file Excel tại màn hình `ImportTimeRecorderLog.php`.";
            $md[] = "   - Script xóa log cũ cùng chiều rồi thực hiện `INSERT INTO tbltimerecorderlog` cho giờ Vào (`direction = 1`, **dòng 58**) và giờ Ra (`direction = 2`, **dòng 68**).";
            $md[] = "2. **Luồng 2 — Hàm `TimeRecorderLogScanner(\$date)` quét từ máy chấm công Access (`MITACOACCESS.mdb`)**:";
            $md[] = "   - Định nghĩa tại `includes/UtilFunctions.inc` (**dòng 224–352**) và `includes/UtilFunctionsSchedule.inc` (**dòng 222–350**).";
            $md[] = "   - Đọc bảng `CheckInOut` trong file `C:\\Program Files (x86)\\MitaProV2\\MITACOACCESS.mdb`, ánh xạ `employeecardid` sang `userid` rồi gọi `DBService::table('tbltimerecorderlog')->insert(\$item)` (**dòng 291** / **dòng 289**).";
            $md[] = "   - Hàm `TimeRecorderLogScanner(\$date)` này được gọi từ **2 nơi**:";
            $md[] = "     - **Tự động mỗi ngày**: `WindowsScheduledTasks_PerDay.bat` → `ScheduledTasks_PerDay.php` (**dòng 143, 146, 149** — quét 3 ngày liên tiếp).";
            $md[] = "     - **Thủ công trên Web**: Màn hình **Preprocess Data** (`PreprocessData.php` → `PreprocessData_Data.php` **dòng 15** khi tích chọn `checkreadfile = true`).";
            $md[] = "3. **Trigger MySQL tự động (`tbltimerecorderlog_beforeinsert_trigger`)**:";
            $md[] = "   - Định nghĩa tại `sql/StoredProcedures_Triggers.txt` (**dòng 67–179**): Tự động gán `atdatetime`, tra `direction` từ `tbltimerecorders`, tìm `userid` qua `getUserIDByCardID()`, kiểm tra quẹt trùng (`duplicatescan`) và đẩy giờ In/Out sang `tbluserworkhours` / `tblmeals`.";
            $md[] = "";
        }

        // Phân tích chi tiết các vị trí INSERT kèm trích xuất Function & Code thực tế
        $md[] = "### 1. Chi Tiết Các Hàm & Chức Năng Đang `INSERT` Dữ Liệu Vào `" . $table . "`";
        if (empty($ops['INSERT'])) {
            $md[] = "- *Không tìm thấy câu lệnh `INSERT` trực tiếp trong PHP (dữ liệu có thể là bảng danh mục cố định hoặc được import qua SQL).*";
        } else {
            // Gom nhóm theo file
            $groupedInsert = $this->groupLocationsByFile($ops['INSERT']);
            $idx = 1;
            foreach ($groupedInsert as $file => $lineSpecs) {
                $desc = $this->getFileDescription($file);
                $md[] = "#### 1.$idx. " . $desc;
                foreach ($lineSpecs as $ls) {
                    $info = $this->InspectCodeLocation($file, $ls);
                    if ($info) {
                        $md[] = "- **Vị trí**: `" . $info['file'] . ":" . $info['lineSpec'] . "`";
                        $md[] = "- **Hàm (Function) chứa lệnh INSERT**: `" . $info['function'] . "`" . ($info['action'] ? " (Nhánh Ajax: `" . $info['action'] . "`)" : "");
                        if (!empty($info['callers'])) {
                            $md[] = "- **Được gọi bởi các chức năng**: `" . implode('`, `', $info['callers']) . "`";
                        }
                        $md[] = "```php\n" . $info['snippet'] . "\n```";
                    } else {
                        $md[] = "- **Vị trí**: `$file:$ls`";
                    }
                }
                $idx++;
            }
        }

        // Hiển thị thêm UPDATE & DELETE
        $md[] = "";
        $md[] = "### 2. Các Chức Năng `UPDATE` / `DELETE` Trên Bảng `" . $table . "`";
        if (empty($ops['UPDATE']) && empty($ops['DELETE'])) {
            $md[] = "- Không có chức năng nào thực hiện `UPDATE` hoặc `DELETE` trên bảng này.";
        } else {
            if (!empty($ops['UPDATE'])) {
                $md[] = "- **UPDATE (Cập nhật bản ghi)**:";
                foreach ($ops['UPDATE'] as $loc) {
                    list($f, $l) = explode(':', $loc . ':');
                    $info = $this->InspectCodeLocation($f, $l);
                    $fnLabel = $info ? " — Hàm/Nhánh: `" . $info['function'] . "`" : "";
                    $md[] = "  - `" . $loc . "` (" . $this->getFileDescription($f) . ")$fnLabel";
                }
            }
            if (!empty($ops['DELETE'])) {
                $md[] = "- **DELETE (Xóa bản ghi)**:";
                foreach ($ops['DELETE'] as $loc) {
                    list($f, $l) = explode(':', $loc . ':');
                    $info = $this->InspectCodeLocation($f, $l);
                    $fnLabel = $info ? " — Hàm/Nhánh: `" . $info['function'] . "`" : "";
                    $md[] = "  - `" . $loc . "` (" . $this->getFileDescription($f) . ")$fnLabel";
                }
            }
        }

        // Hiển thị nơi đọc (READ)
        $md[] = "";
        $md[] = "### 3. Các Chức Năng Đang Đọc (`SELECT / READ`) Dữ Liệu Từ `" . $table . "`";
        if (empty($ops['READ'])) {
            $md[] = "- Không có truy vấn đọc trực tiếp.";
        } else {
            $groupedRead = $this->groupLocationsByFile($ops['READ']);
            foreach ($groupedRead as $file => $lineSpecs) {
                $md[] = "- **`$file`** (Dòng `" . implode(', ', $lineSpecs) . "`): " . $this->getFileDescription($file);
            }
        }

        return implode("\n", $md);
    }

    private function groupLocationsByFile($locations)
    {
        $grouped = [];
        foreach ($locations as $loc) {
            $parts = explode(':', $loc, 2);
            $f = $parts[0];
            $l = isset($parts[1]) ? $parts[1] : 'L1';
            $grouped[$f][] = $l;
        }
        return $grouped;
    }

    /**
     * Xây dựng câu trả lời chi tiết về Công thức tính lương (`CalculateSalary_Data.php` & `ExportTableSalaryFull.php`)
     */
    private function buildSalaryResponse($q, $qLower)
    {
        $md = [];
        $md[] = "## 💰 Phân Tích Công Thức Tính Lương & Bảng Lương (`CalculateSalary_Data.php` ↔ `ExportTableSalaryFull.php`)";
        $md[] = "";

        // Xác định chỉ tiêu lương cụ thể mà người dùng đang hỏi
        $topics = $this->detectSalaryTopics($qLower);

        foreach ($topics as $topic) {
            $md[] = "### 📌 " . $topic['title'];
            $md[] = $topic['explanation'];
            $md[] = "";
            foreach ($topic['code_refs'] as $ref) {
                $info = $this->InspectCodeLocation($ref['file'], $ref['lines']);
                if ($info) {
                    $md[] = "**Code thực tế tại `" . $ref['file'] . ":" . $ref['lines'] . "` (" . $ref['label'] . "):**";
                    $md[] = "```php\n" . $info['snippet'] . "\n```";
                }
            }
            $md[] = "---";
        }

        // Nếu người dùng truyền kèm Tháng/Năm (ví dụ: tháng 10/2024 hoặc tháng 9) và DB đang mở, thử truy vấn nhanh
        if (preg_match('/tháng\s*(\d{1,2})(?:[\/\-]\s*(\d{4}))?/u', $qLower, $m)) {
            $month = (int)$m[1];
            $year = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : null;
            $dbPreview = $this->tryQueryRealSalaryPeriod($month, $year, $q);
            if ($dbPreview) {
                $md[] = $dbPreview;
            }
        }

        return implode("\n", $md);
    }

    private function detectSalaryTopics($qLower)
    {
        $allTopics = [
            'ot' => [
                'keywords'    => ['tăng ca', 'ot', '150', '200', '300', 'ngoài giờ', 'total_ot_amount'],
                'title'       => 'Công Thức Tính Tiền Tăng Ca (OT 150%, 200%, 300%) & OT Miễn Thuế PIT',
                'explanation' => "- **Nguồn số phút tăng ca**: Lấy từ bảng `tblfinaltimesheet` (`ot150hour`, `ot200hour`, `ot300hour` — tổng hợp từ `tblovertimelist.totalovertime` tại `FinalProcessedTimesheet_Data.php:L227-L234`).\n"
                    . "- **Đơn giá 1 phút tính OT (`\$salToCalcOT`)**:\n"
                    . "  `\$salToCalcOT = (\$salary + \$allowanceToCalcOT) / 25 / 8 / 60`\n"
                    . "  *(Trong đó `\$allowanceToCalcOT` là tổng các khoản phụ cấp có `is_ins = 1` sau khi đã trừ tỷ lệ nghỉ không lương)*.\n"
                    . "- **Tiền OT từng loại**:\n"
                    . "  - `ot150amount = \$ot150Hour * \$salToCalcOT * \$arrOTRate[1]` (150%)\n"
                    . "  - `ot200amount = \$ot200Hour * \$salToCalcOT * \$arrOTRate[3]` (200%)\n"
                    . "  - `ot300amount = \$ot300Hour * \$salToCalcOT * \$arrOTRate[5]` (300%)\n"
                    . "  - `total_ot_amount = ot150amount + ot200amount + ot300amount`\n"
                    . "- **Phần tiền OT miễn thuế TNCN (`\$totalOTUntax`)**: Chỉ tính phần chênh lệch vượt 100% (`\$arrOTRate - 1`, tức 50%, 100%, 200%).",
                'code_refs'   => [
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L500-L513', 'label' => 'Tính đơn giá OT và tiền OT'],
                    ['file' => 'ExportTableSalaryFull.php', 'lines' => 'L1176-L1183', 'label' => 'Xuất chi tiết OT ra Sheet Detail'],
                ],
            ],
            'allowance' => [
                'keywords'    => ['phụ cấp', 'allowance', 'chuyên cần', 'cơm', 'meal', 'pc khác', 'other_allowance', 'khoản cộng', 'khoản trừ'],
                'title'       => 'Công Thức Tính Các Khoản Phụ Cấp Cố Định, Phụ Cấp Cơm OT & Phụ Cấp Khác',
                'explanation' => "- **Phụ cấp cố định (`tbl_allowance_per_month`)**:\n"
                    . "  1. Lấy mức phụ cấp mới nhất (`fromdate <= \$toDate`) từ `tblbasicallowances` kết hợp `tblallowancetypes` (`is_tax`, `is_ins`).\n"
                    . "  2. Nếu mới áp dụng trong kỳ hoặc nhân viên nghỉ việc trong kỳ: Tính theo tỷ lệ ngày làm việc `countWorkingDay(...) / 25` (`L368-L389`).\n"
                    . "  3. **Phụ cấp chuyên cần (`allowanceID == 4`)**: Nếu `base_unpaid_leave > 0` thì bị cắt về `0` (`L391-L393`).\n"
                    . "  4. **Trừ nghỉ không lương**: Nếu `\$baseUnpaidLeave >= 8` (từ 1 ngày công trở lên), mọi khoản phụ cấp bị trừ theo tỷ lệ: `\$value - (\$value / 25 / 8 * \$baseUnpaidLeave)` (`L420-L423`, `L449-L451`).\n"
                    . "- **Phụ cấp cơm OT (`meal_ot_allowance`)**: `\$totalMeal = \$mealDays * \$mealAmount` (số ngày ăn cơm OT từ `tblfinaltimesheet.meal_days` × tham số `MEAL_OT` trong `tblparameters`, `L306-L307`).\n"
                    . "- **Phụ cấp khác (`other_allowance`)**: `\$otherAllowance = \$addition - \$deduction + \$diffSalaryChange` (`L598`), trong đó `\$addition` lấy từ `tblinputaddition`, `\$deduction` lấy từ `tblinputdeductions` (bao gồm cả khoản `Trả phép năm` tự động tính khi nghỉ việc tại `L515-L561`).",
                'code_refs'   => [
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L368-L438', 'label' => 'Tính phụ cấp cố định và trừ nghỉ không lương'],
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L563-L599', 'label' => 'Tổng hợp Khoản cộng/trừ ra Phụ cấp khác'],
                ],
            ],
            'ins' => [
                'keywords'    => ['bảo hiểm', 'bhxh', 'bhyt', 'bhtn', 'đoàn phí', 'union', 'ins'],
                'title'       => 'Công Thức Tính BHXH (8%), BHYT (1.5%), BHTN (1%) & Đoàn Phí',
                'explanation' => "- **Lương cơ sở đóng Bảo hiểm (`salary_calc_ins`)**: `\$salToCalcIns = \$salary + \$allowanceToCalcIns` (tổng lương cơ bản + các phụ cấp có cờ `is_ins = 1`, `L500`).\n"
                    . "- **Điều kiện đóng**: Nhân viên không phải Tạp vụ (`\$CLEANER_POS_ID = 21`), thỏa điều kiện `\$isIns == 1` (chính thức từ ngày 15 trở về trước) và nghỉ không lương `< 25 * 8` giờ (`L600-L658`).\n"
                    . "- **Mức trần**: Áp trần `Max of SI` (`\$insuranceMax`) cho BHXH/BHYT và `Max of UI` (`\$maxInsuranceJ`) cho BHTN (lấy từ `tblparameters`).\n"
                    . "- **Đoàn phí (`unionfee`)**: Nếu có đóng bảo hiểm (`\$totalIns > 0`) thì thu mức cố định `\$baseUnionFee` (`tblparameters['Union']`), ngược lại bằng `0` (`L662`).",
                'code_refs'   => [
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L633-L663', 'label' => 'Tính BHXH, BHYT, BHTN và Đoàn phí'],
                ],
            ],
            'pit' => [
                'keywords'    => ['thuế', 'pit', 'tncn', 'chịu thuế', 'taxableincome', 'giảm trừ', 'phụ thuộc', '10%'],
                'title'       => 'Công Thức Tính Thu Nhập Chịu Thuế (`taxableincome`) & Thuế TNCN (`tax`)',
                'explanation' => "- **Giảm trừ gia cảnh (`\$PITDeductionAmount`)**:\n"
                    . "  `\$PITDeductionAmount = \$PITDeduction (Bản thân) + \$numberOfDependent * \$PITDeductDependent (Người phụ thuộc)`\n"
                    . "  *(Số người phụ thuộc đếm từ `tblfamilyinfo` có `tax = 1` và `taxcodeeffectivedate <= YYYY-MM-15` tại `L335-L341`)*. \n"
                    . "- **Trường hợp 1: Thuế 10% (`\$isPIT10 == 1` — Đang thử việc hoặc nghỉ việc khi chưa chính thức)**:\n"
                    . "  - `\$taxableIncome = round(max(0, \$totalIncome - \$allowanceUnTax - \$totalIns - \$unpaidSalary - \$unpaidSalary30 - \$totalMeal - \$totalOTUntax))`\n"
                    . "  - `\$taxAmount = round(\$taxableIncome * 10%)` (Hiển thị ở cột **Không thường xuyên 10%** trên bảng lương).\n"
                    . "- **Trường hợp 2: Biểu thuế lũy tiến 7 bậc (`\$isPIT10 == 0` — Nhân viên chính thức)**:\n"
                    . "  - `\$taxableIncome = round(max(0, \$totalIncome - \$allowanceUnTax - \$totalIns - \$PITDeductionAmount - \$unpaidSalary - \$unpaidSalary30 - \$totalMeal - \$totalOTUntax))`\n"
                    . "  - Áp biểu lũy tiến 7 bậc từ `5%` đến `35%` (`L691-L707`).",
                'code_refs'   => [
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L675-L717', 'label' => 'Tính Thu nhập chịu thuế và Thuế TNCN (PIT)'],
                    ['file' => 'ExportTableSalaryFull.php', 'lines' => 'L425-L430', 'label' => 'Xuất Giảm trừ gia cảnh & Thuế PIT trên Sheet Summary'],
                ],
            ],
            'net' => [
                'keywords'    => ['thực nhận', 'thực lãnh', 'netpayment', 'tổng thu nhập', 'totalincome', 'không lương', 'unpaid', 'lương cơ bản', 'lương căn bản'],
                'title'       => 'Công Thức Tính Lương Cơ Bản, Nghỉ Không Lương, Tổng Thu Nhập & Thực Nhận (`netpayment`)',
                'explanation' => "- **Lương cơ bản (`salary` / `\$averageSalary`, `L465-L494`)**:\n"
                    . "  - Công chuẩn cố định: `\$standardWorkingDay = 25` (`L54`).\n"
                    . "  - Nếu không đổi lương trong kỳ: `\$averageSalary = \$salary` (mới nhất từ `tblsalaryhistory`).\n"
                    . "  - Nếu có đổi lương trong kỳ: `\$averageSalary = (\$oldSalary / 25 * \$workDaysOld) + (\$salary / 25 * \$workDays)`.\n"
                    . "- **Khấu trừ nghỉ không lương & đi trễ về sớm (`\$totalUnpaidSalary`, `L664-L670`)**:\n"
                    . "  - `\$unpaidSalary = \$salPerHour * (\$unpaidLeave + \$late + \$early)`\n"
                    . "  - `\$unpaidSalary30 = \$salPerHour * \$paidLeave70 * 0.15` (Nghỉ hưởng 85% lương -> trừ 15%)\n"
                    . "  - `\$totalUnpaidSalary = round(\$unpaidSalary + \$unpaidSalary30)`\n"
                    . "- **Tổng thu nhập (`totalincome`, `L672-L673`)**:\n"
                    . "  `\$totalIncome = round(\$averageSalary + \$totalOTAmount + \$otherAllowance + \$allowanceTax + \$allowanceUnTax + \$totalMeal)`\n"
                    . "- **Thu nhập sau thuế (`payment_after_pit`, `L718`)**:\n"
                    . "  `\$paymentAfterPIT = \$totalIncome - \$taxAmount - \$totalIns - \$totalUnpaidSalary`\n"
                    . "- **Thực nhận (`netpayment`, `L719-L720`)**:\n"
                    . "  `\$netPayment = round(\$totalIncome - \$taxAmount - \$totalIns - \$unionFee - \$totalUnpaidSalary - \$advance)`",
                'code_refs'   => [
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L483-L499', 'label' => 'Tính Lương cơ bản & Đơn giá Ngày/Giờ/Phút'],
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L664-L674', 'label' => 'Tính Nghỉ không lương & Tổng thu nhập'],
                    ['file' => 'CalculateSalary_Data.php', 'lines' => 'L718-L721', 'label' => 'Tính Thu nhập sau thuế & Thực nhận (netpayment)'],
                ],
            ],
            'month13' => [
                'keywords'    => ['tháng 13', '13th', 'salary13'],
                'title'       => 'Công Thức Tính Lương Tháng 13 (`CalculateSalary13thMonth.php`)',
                'explanation' => "- **Thâm niên (`\$senior`)**: Số tháng tính từ `tblusers.senior_date` đến `(\$ofYear + 1)-01-01`.\n"
                    . "- **Xét giờ nghỉ vượt phép năm**: `\$unpaidLeave = max(0, \$totalLeave - (\$annualTransfer * 8) - (\$totalAnnual * 8))`. Nếu vượt `Max_Leave_Hour_Per_Year` thì bị trừ 1 tháng (`\$monthsCalcSal = \$senior - 1`).\n"
                    . "- **Hệ số thưởng (`\$calcRate`)**:\n"
                    . "  - Nếu `\$monthsCalcSal >= 12`: `floor(\$monthsCalcSal / 12 - 1) * 0.1 + 1`\n"
                    . "  - Nếu `\$monthsCalcSal < 12`: `floor(\$monthsCalcSal / 12 * 100) / 100`\n"
                    . "  - Trừ tiếp `calc_rate_import` từ bảng `tbl_rate_salary_13th`.\n"
                    . "- **Lương tháng 13 & Thực nhận**: `\$salary13Month = floor(\$salary * \$calcRate)`, trừ giảm trừ gia cảnh tính thuế lũy tiến ra `\$netPayment`, lưu vào bảng `tbl_salary_13th`.",
                'code_refs'   => [
                    ['file' => 'CalculateSalary13thMonth.php', 'lines' => 'L51-L109', 'label' => 'Toàn bộ công thức tính Lương tháng 13'],
                ],
            ],
        ];

        $matched = [];
        foreach ($allTopics as $key => $t) {
            foreach ($t['keywords'] as $kw) {
                if (strpos($qLower, $kw) !== false) {
                    $matched[$key] = $t;
                    break;
                }
            }
        }

        // Nếu hỏi chung về bảng lương mà không chỉ rõ cột nào, trả về Tổng quan công thức Lương (net + ot + allowance + pit)
        if (empty($matched)) {
            $matched['net'] = $allTopics['net'];
            $matched['ot'] = $allTopics['ot'];
            $matched['allowance'] = $allTopics['allowance'];
            $matched['pit'] = $allTopics['pit'];
        }

        return array_values($matched);
    }

    /**
     * Nếu DB local đang chạy, lấy thử thông tin kỳ lương hoặc nhân viên để minh họa
     */
    private function tryQueryRealSalaryPeriod($month, $year, $q)
    {
        include JAVIS_ROOT . '/config.php';
        $conn = @mysqli_connect($host, $dbuser, $dbpassword, $DefaultCompany, (int)$dbport);
        if (!$conn) {
            return null;
        }
        mysqli_query($conn, "SET NAMES 'utf8'");

        $whereYear = $year ? "AND ofyear = " . (int)$year : "ORDER BY ofyear DESC";
        $empFilter = "";
        if (preg_match('/\b([A-Z]{1,4}\d{2,6}|\d{4,6})\b/i', $q, $em)) {
            $empId = mysqli_real_escape_string($conn, $em[1]);
            $empFilter = " AND userid = '$empId'";
        }

        $sql = "SELECT userid, username, ofmonth, ofyear, salary, workdays, total_ot_amount, allowancetax, allowanceuntax, other_allowance, meal_ot_allowance, totalincome, socialinspersonal, healthinspersonal, joblessinspersonal, unionfee, unpaid_salary_amount, unpaid_salary_amount30, taxableincome, tax, advance, netpayment "
             . "FROM tbldetailusersalarybymonthhistories "
             . "WHERE ofmonth = " . (int)$month . " $empFilter $whereYear LIMIT 5";
        $res = @mysqli_query($conn, $sql);
        if (!$res || mysqli_num_rows($res) === 0) {
            mysqli_close($conn);
            return null;
        }

        $out = [];
        $out[] = "### 📊 Dữ Liệu Thực Tế Từ Database (`tbldetailusersalarybymonthhistories` - Tháng $month" . ($year ? "/$year" : "") . ")";
        $out[] = "| Mã NV | Họ tên | Lương CB | Tổng OT | PC (Tax+UnTax) | PC Khác | Cơm OT | Tổng TN | BH (10.5%) | Không lương | Thuế PIT | Thực nhận |";
        $out[] = "| :--- | :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |";
        while ($r = mysqli_fetch_assoc($res)) {
            $pc = (float)$r['allowancetax'] + (float)$r['allowanceuntax'];
            $bh = (float)$r['socialinspersonal'] + (float)$r['healthinspersonal'] + (float)$r['joblessinspersonal'];
            $kl = (float)$r['unpaid_salary_amount'] + (float)$r['unpaid_salary_amount30'];
            $out[] = sprintf(
                "| `%s` | %s | %s | %s | %s | %s | %s | **%s** | %s | %s | %s | **%s** |",
                $r['userid'],
                $r['username'],
                number_format((float)$r['salary']),
                number_format((float)$r['total_ot_amount']),
                number_format($pc),
                number_format((float)$r['other_allowance']),
                number_format((float)$r['meal_ot_allowance']),
                number_format((float)$r['totalincome']),
                number_format($bh),
                number_format($kl),
                number_format((float)$r['tax']),
                number_format((float)$r['netpayment'])
            );
        }
        mysqli_close($conn);
        return implode("\n", $out);
    }

    private function buildSitemapOverviewResponse($qLower)
    {
        if ($this->funcSitemap) {
            return $this->funcSitemap;
        }
        return "Không tìm thấy file `functional-sitemap.md`.";
    }

    private function buildGeneralSearchResponse($q, $qLower)
    {
        // Tách từ khóa có nghĩa để tìm trong functional-sitemap.md và salary-formulas.md
        $stopWords = ['javis', 'kiểm', 'tra', 'cho', 'tôi', 'biết', 'như', 'thế', 'nào', 'đang', 'lấy', 'data', 'từ', 'các', 'nguồn', 'nào', 'của', 'trong', 'hệ', 'thống', 'table', 'bảng', 'function', 'hàm'];
        $words = preg_split('/\s+/u', $qLower);
        $keywords = [];
        foreach ($words as $w) {
            $w = trim($w, ".,?!:;\"'()[]{}");
            if (mb_strlen($w, 'UTF-8') >= 3 && !in_array($w, $stopWords)) {
                $keywords[] = $w;
            }
        }

        $matches = [];
        $sources = [
            'Sitemap Chức Năng (`functional-sitemap.md`)' => $this->funcSitemap,
            'Công Thức Tính Lương (`salary-formulas.md`)' => $this->salaryFormulas,
        ];

        foreach ($sources as $label => $content) {
            $sections = preg_split('/^###?\s+/m', $content);
            foreach ($sections as $sec) {
                $secLower = mb_strtolower($sec, 'UTF-8');
                $score = 0;
                foreach ($keywords as $kw) {
                    if (strpos($secLower, $kw) !== false) {
                        $score++;
                    }
                }
                if ($score > 0) {
                    $matches[] = ['score' => $score, 'label' => $label, 'text' => "### " . trim($sec)];
                }
            }
        }

        usort($matches, function ($a, $b) {
            return $b['score'] - $a['score'];
        });

        if (!empty($matches)) {
            $out = ["## 🤖 Kết Quả Tra Cứu Từ Javis Sitemap", ""];
            $top = array_slice($matches, 0, 3);
            foreach ($top as $m) {
                $out[] = "> Nguồn: **" . $m['label'] . "**\n\n" . $m['text'];
                $out[] = "\n---";
            }
            return implode("\n", $out);
        }

        return "## 🤖 Javis — Trợ Lý Chuyên Gia Hệ Thống TRIM HRMS\n\n"
            . "Tôi chưa tìm thấy từ khóa khớp chính xác với yêu cầu của bạn. Bạn có thể hỏi tôi theo các mẫu lệnh sau:\n"
            . "- **Kiểm tra nguồn dữ liệu bảng (Data Lineage)**:\n"
            . "  - `javis kiểm tra table tbltimerecorderlog đang insert data từ các function nào`\n"
            . "  - `javis kiểm tra table tblfinaltimesheet đang lấy data từ các nguồn nào`\n"
            . "  - `javis kiểm tra table tbldetailusersalarybymonthhistories`\n"
            . "- **Kiểm tra công thức tính lương (`CalculateSalary_Data.php` & `ExportTableSalaryFull.php`)**:\n"
            . "  - `javis kiểm tra tiền tăng ca OT trên bảng lương đang tính thế nào`\n"
            . "  - `javis kiểm tra phụ cấp chuyên cần và phụ cấp cố định tính thế nào`\n"
            . "  - `javis kiểm tra thuế TNCN (PIT) và Thực nhận (netpayment) tính thế nào`\n"
            . "- **Xem toàn bộ Sitemap**:\n"
            . "  - `javis hiển thị toàn bộ sitemap chức năng`";
    }
}

// ============================================================================
// AJAX API ENDPOINTS
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_POST['ajax_action'];
    $engine = new JavisEngine();

    if ($action === 'chat') {
        $prompt = isset($_POST['prompt']) ? $_POST['prompt'] : '';
        $startTime = microtime(true);
        $reply = $engine->answer($prompt);
        $elapsedMs = round((microtime(true) - $startTime) * 1000, 1);

        echo json_encode([
            'success'   => true,
            'reply'     => $reply,
            'elapsedMs' => $elapsedMs,
            'tokenCost' => '0 API Tokens (Local Sitemap + Direct PHP AST Inspector)',
        ]);
        exit;
    }

    if ($action === 'view_file') {
        $file = isset($_POST['file']) ? $_POST['file'] : '';
        $lineSpec = isset($_POST['lines']) ? $_POST['lines'] : 'L1-L60';
        // Bảo mật: Không cho phép path traversal ra ngoài JAVIS_ROOT
        $cleanFile = str_replace(['..', '\\'], ['', '/'], $file);
        $fullPath = realpath(JAVIS_ROOT . '/' . ltrim($cleanFile, '/'));
        $rootReal = realpath(JAVIS_ROOT);

        if (!$fullPath || strpos($fullPath, $rootReal) !== 0 || !is_file($fullPath)) {
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy file hợp lệ: ' . htmlspecialchars($cleanFile)]);
            exit;
        }

        $allLines = file($fullPath);
        $total = count($allLines);
        $focusStart = 1;
        $focusEnd = min(80, $total);
        if (preg_match('/L?(\d+)(?:-L?(\d+))?/i', $lineSpec, $m)) {
            $focusStart = (int)$m[1];
            $focusEnd = isset($m[2]) && $m[2] !== '' ? (int)$m[2] : $focusStart;
        }

        $viewStart = max(1, $focusStart - 25);
        $viewEnd = min($total, $focusEnd + 35);
        $codeOut = [];
        for ($i = $viewStart; $i <= $viewEnd; $i++) {
            $mark = ($i >= $focusStart && $i <= $focusEnd) ? '>>> ' : '    ';
            $codeOut[] = sprintf("%s%4d | %s", $mark, $i, rtrim($allLines[$i - 1], "\r\n"));
        }

        echo json_encode([
            'success'    => true,
            'file'       => $cleanFile,
            'totalLines' => $total,
            'viewRange'  => "Dòng $viewStart - $viewEnd / $total",
            'code'       => implode("\n", $codeOut),
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unknown action']);
    exit;
}

$engineForUI = new JavisEngine();
$allTablesList = $engineForUI->getAllTables();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Javis AI — Chuyên Gia PHP & Hệ Thống TRIM HRMS</title>
    <style>
        :root {
            --bg-main: #212121;
            --bg-sidebar: #171717;
            --bg-input: #2f2f2f;
            --bg-card: #2a2a2a;
            --bg-code: #0d1117;
            --border-color: #383838;
            --text-primary: #ececec;
            --text-secondary: #b4b4b4;
            --accent: #10a37f;
            --accent-hover: #0e906f;
            --badge-bg: rgba(16, 163, 127, 0.16);
            --badge-border: rgba(16, 163, 127, 0.45);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 300px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: margin-left 0.2s ease;
        }

        .sidebar.collapsed {
            margin-left: -300px;
        }

        .sidebar-toggle-btn {
            background: #2f2f2f;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 7px;
            padding: 5px 10px;
            font-size: 13px;
            cursor: pointer;
            margin-right: 6px;
        }

        .sidebar-toggle-btn:hover {
            border-color: var(--accent);
            color: #fff;
        }

        .sidebar-header {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 16px;
            color: #fff;
        }

        .brand-logo {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: linear-gradient(135deg, #10a37f, #0b7285);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            color: #fff;
        }

        .new-chat-btn {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s;
        }

        .new-chat-btn:hover {
            background: var(--accent-hover);
        }

        .sidebar-section-title {
            padding: 12px 16px 6px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        .quick-prompts {
            padding: 4px 10px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .prompt-item {
            text-align: left;
            background: transparent;
            border: 1px solid transparent;
            color: var(--text-primary);
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 12.5px;
            line-height: 1.4;
            cursor: pointer;
            transition: all 0.15s;
        }

        .prompt-item:hover {
            background: #262626;
            border-color: var(--border-color);
        }

        .table-search-box {
            padding: 6px 12px;
        }

        .table-search-input {
            width: 100%;
            background: #242424;
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12.5px;
            outline: none;
        }

        .table-search-input:focus {
            border-color: var(--accent);
        }

        .table-list {
            flex: 1;
            overflow-y: auto;
            padding: 4px 10px 14px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .table-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #c9d1d9;
            cursor: pointer;
            background: transparent;
            border: none;
            text-align: left;
            width: 100%;
        }

        .table-item span:first-child {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex: 1;
        }

        .table-item span:last-child {
            flex-shrink: 0;
        }

        .table-item:hover {
            background: #262626;
            color: #58a6ff;
        }

        /* MAIN CHAT AREA */
        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative;
        }

        .top-bar {
            height: 54px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            background: rgba(33, 33, 33, 0.9);
            backdrop-filter: blur(8px);
        }

        .model-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10a37f;
            box-shadow: 0 0 8px #10a37f;
        }

        .top-bar-meta {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .chat-container {
            flex: 1;
            overflow-y: auto;
            padding: 24px 32px 36px;
            scroll-behavior: smooth;
        }

        .chat-inner {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* WELCOME SCREEN */
        .welcome-box {
            text-align: center;
            margin: 32px auto 16px;
            width: 100%;
            max-width: 1200px;
        }

        .welcome-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #10a37f, #0b7285);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 14px;
            box-shadow: 0 8px 24px rgba(16, 163, 127, 0.25);
        }

        .welcome-box h1 {
            font-size: 24px;
            margin-bottom: 8px;
            color: #fff;
        }

        .welcome-box p {
            color: var(--text-secondary);
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .starter-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            text-align: left;
        }

        .starter-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .starter-card:hover {
            border-color: var(--accent);
            background: #303030;
            transform: translateY(-1px);
        }

        .starter-card-title {
            font-size: 13.5px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 5px;
        }

        .starter-card-desc {
            font-size: 12px;
            color: var(--text-secondary);
            line-height: 1.4;
        }

        /* MESSAGES */
        .msg-row {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .msg-row.user {
            justify-content: flex-end;
        }

        .msg-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .msg-avatar.javis {
            background: linear-gradient(135deg, #10a37f, #0b7285);
            color: #fff;
        }

        .msg-bubble {
            max-width: 100%;
            line-height: 1.6;
            font-size: 14.5px;
        }

        .msg-row.user .msg-bubble {
            background: var(--bg-input);
            color: #fff;
            padding: 12px 18px;
            border-radius: 18px 18px 4px 18px;
            max-width: 75%;
            border: 1px solid var(--border-color);
        }

        .msg-row.assistant .msg-bubble {
            flex: 1;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            padding: 18px 22px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .msg-meta {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed var(--border-color);
            font-size: 11.5px;
            color: var(--text-secondary);
            display: flex;
            justify-content: space-between;
        }

        /* MARKDOWN STYLING IN BUBBLE */
        .md-content h2 {
            font-size: 18px;
            color: #fff;
            margin: 4px 0 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
        }

        .md-content h3 {
            font-size: 15.5px;
            color: #38d9a9;
            margin: 16px 0 8px;
        }

        .md-content h4 {
            font-size: 14px;
            color: #74c0fc;
            margin: 12px 0 6px;
        }

        .md-content p {
            margin: 6px 0;
        }

        .md-content ul, .md-content ol {
            padding-left: 22px;
            margin: 6px 0 10px;
        }

        .md-content li {
            margin: 4px 0;
        }

        .md-content code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background: rgba(255, 255, 255, 0.09);
            padding: 2px 6px;
            border-radius: 5px;
            font-size: 13px;
            color: #ffec99;
        }

        .md-content .file-ref-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--badge-bg);
            border: 1px solid var(--badge-border);
            color: #63e6be;
            padding: 1px 7px;
            border-radius: 5px;
            cursor: pointer;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            text-decoration: none;
            transition: all 0.15s;
        }

        .md-content .file-ref-badge:hover {
            background: rgba(16, 163, 127, 0.32);
            color: #fff;
        }

        .md-content pre {
            background: var(--bg-code);
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 12px 14px;
            overflow-x: auto;
            margin: 10px 0;
        }

        .md-content pre code {
            background: transparent;
            padding: 0;
            color: #e6edf3;
            font-size: 12.5px;
            line-height: 1.5;
        }

        .md-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            font-size: 13px;
        }

        .md-content th, .md-content td {
            border: 1px solid var(--border-color);
            padding: 8px 10px;
            text-align: left;
        }

        .md-content th {
            background: #1f1f1f;
            color: #63e6be;
            font-weight: 600;
        }

        .md-content hr {
            border: none;
            border-top: 1px solid var(--border-color);
            margin: 14px 0;
        }

        /* COMPOSER / INPUT AREA */
        .composer-wrapper {
            padding: 12px 32px 18px;
            background: linear-gradient(180deg, rgba(33,33,33,0) 0%, var(--bg-main) 30%);
        }

        .composer-box {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 10px 16px;
            display: flex;
            align-items: flex-end;
            gap: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        .composer-box:focus-within {
            border-color: var(--accent);
        }

        .composer-textarea {
            flex: 1;
            background: transparent;
            border: none;
            color: #fff;
            font-size: 14.5px;
            line-height: 1.5;
            resize: none;
            max-height: 160px;
            outline: none;
            font-family: inherit;
        }

        .send-btn {
            background: var(--accent);
            color: #fff;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            flex-shrink: 0;
            transition: background 0.15s;
        }

        .send-btn:hover {
            background: var(--accent-hover);
        }

        .composer-hint {
            width: 100%;
            max-width: 100%;
            margin: 7px auto 0;
            text-align: center;
            font-size: 11.5px;
            color: var(--text-secondary);
        }

        /* CODE VIEWER MODAL */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.72);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 24px;
        }

        .modal-backdrop.open {
            display: flex;
        }

        .modal-card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 12px;
            width: 94vw;
            max-width: 1440px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            padding: 12px 18px;
            border-bottom: 1px solid #30363d;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #0d1117;
        }

        .modal-title {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13.5px;
            color: #58a6ff;
            font-weight: 600;
        }

        .modal-close {
            background: #21262d;
            color: #c9d1d9;
            border: 1px solid #30363d;
            padding: 5px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12.5px;
        }

        .modal-body {
            padding: 16px;
            overflow-y: auto;
            background: #0d1117;
        }

        .modal-body pre {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12.5px;
            line-height: 1.55;
            color: #e6edf3;
            white-space: pre;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-header">
            <div class="brand">
                <div class="brand-logo">J</div>
                <span>Javis HRMS</span>
            </div>
            <button class="new-chat-btn" onclick="resetChat()">+ Chat mới</button>
        </div>

        <div class="sidebar-section-title">Câu lệnh mẫu thường dùng</div>
        <div class="quick-prompts">
            <a href="javis_flow.php" class="prompt-item" style="display:block;text-decoration:none;border-color:#10a37f;background:rgba(16,163,127,0.14);color:#63e6be;font-weight:600;">
                ⚡ Mở Sơ Đồ Luồng Tổng Quan: Quét Vân Tay ➔ Tính Lương (`javis_flow.php`)
            </a>
            <button class="prompt-item" onclick="sendQuickPrompt('javis kiểm tra table tbltimerecorderlog đang insert data từ các function nào')">
                🔍 Kiểm tra `tbltimerecorderlog` đang insert data từ function nào
            </button>
            <button class="prompt-item" onclick="sendQuickPrompt('javis kiểm tra table tblfinaltimesheet đang lấy data từ các nguồn nào')">
                📊 Kiểm tra `tblfinaltimesheet` lấy data từ nguồn nào
            </button>
            <button class="prompt-item" onclick="sendQuickPrompt('javis kiểm tra số liệu Thực nhận (netpayment) và Thuế TNCN trên bảng lương đang tính thế nào')">
                💰 Công thức tính Thực nhận & Thuế TNCN (`CalculateSalary_Data.php`)
            </button>
            <button class="prompt-item" onclick="sendQuickPrompt('javis kiểm tra tiền tăng ca OT 150%, 200%, 300% và phụ cấp trên bảng lương tính thế nào')">
                ⏱️ Công thức tính Tăng ca (OT) & Phụ cấp trên bảng lương
            </button>
            <button class="prompt-item" onclick="sendQuickPrompt('javis hiển thị toàn bộ sitemap chức năng của hệ thống')">
                🗺️ Xem toàn bộ Sitemap chức năng hệ thống
            </button>
        </div>

        <div class="sidebar-section-title">Tra cứu nhanh <?= count($allTablesList) ?> Bảng DB</div>
        <div class="table-search-box">
            <input type="text" id="tableFilterInput" class="table-search-input" placeholder="Tìm tên bảng (vd: timerecorderlog)..." oninput="filterTables(this.value)">
        </div>
        <div class="table-list" id="sidebarTableList">
            <?php foreach ($allTablesList as $tblName): ?>
                <button class="table-item" data-table="<?= htmlspecialchars($tblName) ?>" onclick="sendQuickPrompt('javis kiểm tra table <?= htmlspecialchars($tblName) ?> đang insert data từ các function nào')">
                    <span><?= htmlspecialchars($tblName) ?></span>
                    <span style="color:#10a37f;font-size:10px;">INSERT/READ →</span>
                </button>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- MAIN CHAT -->
    <main class="main-area">
        <header class="top-bar">
            <div class="model-badge">
                <button class="sidebar-toggle-btn" onclick="document.getElementById('appSidebar').classList.toggle('collapsed')" title="Ẩn/Hiện thanh bên">☰</button>
                <span class="status-dot"></span>
                <span>Javis Agent — Chuyên Gia PHP & Kiến Trúc TRIM HRMS</span>
            </div>
            <div class="top-bar-meta" style="display:flex;align-items:center;gap:12px;">
                <a href="javis_flow.php" style="background:#10a37f;color:#fff;text-decoration:none;padding:5px 12px;border-radius:6px;font-weight:600;font-size:12px;">🗺️ Sơ Đồ Luồng Công ➔ Lương (`javis_flow.php`)</a>
                <span>Sitemap Index: <?= count($allTablesList) ?> Tables | `CalculateSalary_Data.php` ↔ `ExportTableSalaryFull.php`</span>
            </div>
        </header>

        <div class="chat-container" id="chatContainer">
            <div class="chat-inner" id="chatInner">
                <div class="welcome-box" id="welcomeBox">
                    <div class="welcome-icon">J</div>
                    <h1>Xin chào, tôi là Javis!</h1>
                    <p>
                        Trợ lý chuyên gia PHP & Kiến trúc dữ liệu của hệ thống <strong>TRIM HRMS</strong>.<br>
                        Đã nạp toàn bộ Sitemap chức năng, Data Lineage của <?= count($allTablesList) ?> bảng MySQL và công thức tính lương.
                    </p>
                    <div class="starter-grid">
                        <div class="starter-card" onclick="sendQuickPrompt('javis kiểm tra table tbltimerecorderlog đang insert data từ các function nào')">
                            <div class="starter-card-title">🔍 Truy vết bảng `tbltimerecorderlog`</div>
                            <div class="starter-card-desc">Liệt kê tất cả các file & function đang INSERT, UPDATE, DELETE, READ dữ liệu quẹt thẻ kèm trích đoạn code PHP.</div>
                        </div>
                        <div class="starter-card" onclick="sendQuickPrompt('javis kiểm tra Thực nhận (netpayment), Thuế TNCN, Tăng ca OT và Phụ cấp trên bảng lương đang tính thế nào')">
                            <div class="starter-card-title">💰 Kiểm tra công thức tính lương tháng</div>
                            <div class="starter-card-desc">Đọc trực tiếp `CalculateSalary_Data.php` và `ExportTableSalaryFull.php` giải trình công thức từng cột.</div>
                        </div>
                        <div class="starter-card" onclick="sendQuickPrompt('javis kiểm tra table tbldetailusersalarybymonthhistories đang insert data từ các function nào')">
                            <div class="starter-card-title">📑 Truy vết bảng lương `tbldetailusersalarybymonthhistories`</div>
                            <div class="starter-card-desc">Kiểm tra các chức năng ghi/xóa bảng lương tháng và các báo cáo Excel đang đọc từ bảng này.</div>
                        </div>
                        <div class="starter-card" onclick="sendQuickPrompt('javis kiểm tra table tbluserworkhours đang insert data từ các function nào')">
                            <div class="starter-card-title">⏱️ Truy vết bảng giờ công `tbluserworkhours`</div>
                            <div class="starter-card-desc">Xem các hàm ghép giờ In/Out từ máy chấm công và các Trigger cập nhật bảng giờ công.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="composer-wrapper">
            <form class="composer-box" onsubmit="handleChatSubmit(event)">
                <textarea
                    id="chatInput"
                    class="composer-textarea"
                    rows="1"
                    placeholder="Nhập lệnh cho Javis (VD: javis kiểm tra table tbltimerecorderlog đang insert data từ các function nào)..."
                    onkeydown="handleInputKeydown(event)"
                    oninput="autoResizeTextarea(this)"
                ></textarea>
                <button type="submit" class="send-btn" title="Gửi câu hỏi">↑</button>
            </form>
            <div class="composer-hint">
                Mẹo: Bấm vào bất kỳ nhãn <code>TênFile.php:L123</code> nào trong câu trả lời của Javis để mở xem toàn bộ đoạn code gốc.
            </div>
        </div>
    </main>

    <!-- MODAL XEM CODE GỐC -->
    <div class="modal-backdrop" id="codeModal" onclick="if(event.target===this) closeCodeModal()">
        <div class="modal-card">
            <div class="modal-header">
                <div class="modal-title" id="codeModalTitle">File.php</div>
                <button class="modal-close" onclick="closeCodeModal()">Đóng (ESC)</button>
            </div>
            <div class="modal-body">
                <pre id="codeModalContent">Đang tải...</pre>
            </div>
        </div>
    </div>

    <script>
        const chatContainer = document.getElementById('chatContainer');
        const chatInner = document.getElementById('chatInner');
        const chatInput = document.getElementById('chatInput');
        const welcomeBox = document.getElementById('welcomeBox');

        function autoResizeTextarea(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 160) + 'px';
        }

        function handleInputKeydown(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                handleChatSubmit(e);
            }
        }

        function filterTables(kw) {
            const q = kw.toLowerCase().trim();
            const items = document.querySelectorAll('#sidebarTableList .table-item');
            items.forEach(btn => {
                const name = btn.getAttribute('data-table');
                btn.style.display = name.includes(q) ? 'flex' : 'none';
            });
        }

        function resetChat() {
            chatInner.innerHTML = '';
            chatInner.appendChild(welcomeBox);
            welcomeBox.style.display = 'block';
            chatInput.value = '';
            chatInput.focus();
        }

        function sendQuickPrompt(text) {
            chatInput.value = text;
            handleChatSubmit(new Event('submit'));
        }

        async function handleChatSubmit(e) {
            if (e) e.preventDefault();
            const prompt = chatInput.value.trim();
            if (!prompt) return;

            if (welcomeBox) {
                welcomeBox.style.display = 'none';
            }

            appendUserMessage(prompt);
            chatInput.value = '';
            chatInput.style.height = 'auto';

            const loadingId = appendAssistantLoading();
            scrollToBottom();

            try {
                const formData = new FormData();
                formData.append('ajax_action', 'chat');
                formData.append('prompt', prompt);

                const res = await fetch('javis.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                replaceAssistantLoading(loadingId, data.reply || 'Không có phản hồi.', data.elapsedMs, data.tokenCost);
            } catch (err) {
                replaceAssistantLoading(loadingId, 'Lỗi kết nối tới Javis Engine: ' + err.message, 0, '');
            }
            scrollToBottom();
        }

        function appendUserMessage(text) {
            const row = document.createElement('div');
            row.className = 'msg-row user';
            const bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            bubble.textContent = text;
            row.appendChild(bubble);
            chatInner.appendChild(row);
        }

        function appendAssistantLoading() {
            const id = 'msg-' + Date.now();
            const row = document.createElement('div');
            row.className = 'msg-row assistant';
            row.id = id;
            row.innerHTML = `
                <div class="msg-avatar javis">J</div>
                <div class="msg-bubble">
                    <div class="md-content">⏳ <em>Javis đang tra cứu Sitemap & phân tích code PHP...</em></div>
                </div>
            `;
            chatInner.appendChild(row);
            return id;
        }

        function replaceAssistantLoading(id, markdownText, elapsedMs, tokenCost) {
            const row = document.getElementById(id);
            if (!row) return;
            const renderedHtml = renderMarkdown(markdownText);
            row.innerHTML = `
                <div class="msg-avatar javis">J</div>
                <div class="msg-bubble">
                    <div class="md-content">${renderedHtml}</div>
                    <div class="msg-meta">
                        <span>⚡ Thời gian phản hồi: ${elapsedMs} ms</span>
                        <span>💎 Chi phí: ${tokenCost}</span>
                    </div>
                </div>
            `;
        }

        function scrollToBottom() {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        function escapeHtml(str) {
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        /**
         * Bộ render Markdown gọn nhẹ hỗ trợ Code block, Table, Heading, List và nút bấm xem File:Lxxx
         */
        function renderMarkdown(md) {
            const codeBlocks = [];
            // Tách khối code ```...```
            md = md.replace(/```([a-zA-Z0-9_-]*)\n([\s\S]*?)```/g, (_, lang, code) => {
                const idx = codeBlocks.length;
                codeBlocks.push(`<pre><code>${escapeHtml(code)}</code></pre>`);
                return `@@CODEBLOCK_${idx}@@`;
            });

            const lines = md.split('\n');
            let html = '';
            let inList = false;
            let inTable = false;
            let tableRows = [];

            const flushList = () => {
                if (inList) {
                    html += '</ul>';
                    inList = false;
                }
            };

            const flushTable = () => {
                if (inTable && tableRows.length > 0) {
                    html += '<table>';
                    tableRows.forEach((r, rIdx) => {
                        if (rIdx === 1 && /^[\s|:-]+$/.test(r)) return;
                        const cells = r.replace(/^\||\|$/g, '').split('|');
                        const tag = rIdx === 0 ? 'th' : 'td';
                        html += '<tr>' + cells.map(c => `<${tag}>${formatInline(c.trim())}</${tag}>`).join('') + '</tr>';
                    });
                    html += '</table>';
                    inTable = false;
                    tableRows = [];
                }
            };

            for (let i = 0; i < lines.length; i++) {
                const raw = lines[i];
                const trimmed = raw.trim();

                if (trimmed.startsWith('|') && trimmed.endsWith('|')) {
                    flushList();
                    inTable = true;
                    tableRows.push(trimmed);
                    continue;
                } else {
                    flushTable();
                }

                if (/^@@CODEBLOCK_\d+@@$/.test(trimmed)) {
                    flushList();
                    html += trimmed;
                } else if (trimmed.startsWith('#### ')) {
                    flushList();
                    html += `<h4>${formatInline(trimmed.slice(5))}</h4>`;
                } else if (trimmed.startsWith('### ')) {
                    flushList();
                    html += `<h3>${formatInline(trimmed.slice(4))}</h3>`;
                } else if (trimmed.startsWith('## ')) {
                    flushList();
                    html += `<h2>${formatInline(trimmed.slice(3))}</h2>`;
                } else if (trimmed === '---') {
                    flushList();
                    html += '<hr>';
                } else if (/^[-*]\s+/.test(trimmed) || /^\d+\.\s+/.test(trimmed)) {
                    if (!inList) {
                        html += '<ul>';
                        inList = true;
                    }
                    const itemText = trimmed.replace(/^([-*]|\d+\.)\s+/, '');
                    html += `<li>${formatInline(itemText)}</li>`;
                } else if (trimmed === '') {
                    flushList();
                } else {
                    flushList();
                    html += `<p>${formatInline(trimmed)}</p>`;
                }
            }
            flushList();
            flushTable();

            // Khôi phục code blocks
            html = html.replace(/@@CODEBLOCK_(\d+)@@/g, (_, idx) => codeBlocks[Number(idx)]);
            return html;
        }

        function formatInline(text) {
            let s = escapeHtml(text);
            // Bold **...**
            s = s.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            // Italic *...*
            s = s.replace(/\*([^*]+)\*/g, '<em>$1</em>');
            // Inline code `...` (nếu có dạng file.php:L123 thì biến thành badge bấm xem code!)
            s = s.replace(/`([^`]+)`/g, (_, code) => {
                const m = code.match(/^([a-zA-Z0-9_\/.-]+\.(?:php|inc|sql|txt|js|bat))(?::(L?\d+(?:-L?\d+)?))?$/i);
                if (m) {
                    const file = m[1];
                    const line = m[2] || 'L1-L60';
                    return `<span class="file-ref-badge" onclick="openCodeViewer('${file}', '${line}')" title="Bấm để xem code gốc ${file}">${code}</span>`;
                }
                return `<code>${code}</code>`;
            });
            return s;
        }

        async function openCodeViewer(file, lines) {
            const modal = document.getElementById('codeModal');
            const title = document.getElementById('codeModalTitle');
            const content = document.getElementById('codeModalContent');

            modal.classList.add('open');
            title.textContent = `${file} (${lines})`;
            content.textContent = 'Đang đọc file từ server...';

            try {
                const formData = new FormData();
                formData.append('ajax_action', 'view_file');
                formData.append('file', file);
                formData.append('lines', lines);

                const res = await fetch('javis.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    title.textContent = `${data.file} — ${data.viewRange}`;
                    content.textContent = data.code;
                } else {
                    content.textContent = data.message || 'Không thể đọc file.';
                }
            } catch (e) {
                content.textContent = 'Lỗi tải file: ' + e.message;
            }
        }

        function closeCodeModal() {
            document.getElementById('codeModal').classList.remove('open');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeCodeModal();
        });

        window.addEventListener('DOMContentLoaded', () => {
            const params = new URLSearchParams(window.location.search);
            const q = params.get('q');
            if (q && q.trim() !== '') {
                sendQuickPrompt(q.trim());
            }
        });
    </script>
</body>
</html>

