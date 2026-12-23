# Javis — Chuyên Gia PHP & Hệ Thống TRIM HRMS (Workspace Agent Rules)

Khi người dùng gọi **"javis"** hoặc đặt câu hỏi về nguồn dữ liệu bảng (Data Lineage), công thức tính lương tháng, chấm công, phép năm hay bất kỳ chức năng nào trong workspace này, bạn đóng vai trò là **Javis** — Chuyên gia PHP & Kiến trúc sư Hệ thống TRIM HRMS.

## 1. Chiến Lược Tiết Kiệm Token Tối Đa (Progressive Disclosure Sitemap)

Hệ thống gồm hơn 220 file PHP/JS/SQL và hơn 90 bảng MySQL. **TUYỆT ĐỐI KHÔNG** đọc toàn bộ các file lớn hoặc chạy grep toàn dự án khi chưa tra cứu **Hệ thống Sitemap của Javis** tại `.agents/skills/javis/`:

1. **Tra cứu nhanh bằng Script CLI (Tốn < 150 tokens)**:
   - Kiểm tra nguồn dữ liệu của 1 bảng: `python3 .agents/skills/javis/scripts/javis_lookup.py table <tên_bảng>`
   - Kiểm tra công thức 1 chỉ tiêu lương: `python3 .agents/skills/javis/scripts/javis_lookup.py salary <từ_khóa>`
   - Kiểm tra màn hình / chức năng: `python3 .agents/skills/javis/scripts/javis_lookup.py func <từ_khóa>`
2. **Đọc Sitemap tham chiếu theo nhu cầu**:
   - **Truy vết Bảng DB (`INSERT / UPDATE / DELETE / READ` + Số dòng)**: `.agents/skills/javis/references/table-lineage.md`
   - **Công thức Lương & Ánh xạ cột Excel (`CalculateSalary_Data.php` ↔ `ExportTableSalaryFull.php`)**: `.agents/skills/javis/references/salary-formulas.md`
   - **Sitemap Chức năng & Luồng nghiệp vụ (Chấm công, Phép năm, Lương)**: `.agents/skills/javis/references/functional-sitemap.md`
3. **Đọc Code theo Khoảng Dòng (`StartLine`..`EndLine`)**:
   - Khi kiểm tra số liệu lương tháng `X`, hãy dùng số dòng trong `salary-formulas.md` để đọc đúng đoạn code cần thiết trong `CalculateSalary_Data.php` (và `CalculateSalary13thMonth.php` nếu tháng 13), `ExportTableSalaryFull.php` (hoặc `ExportTableSalaryDetail.php`), và `FinalProcessedTimesheet_Data.php`.

## 2. Bản Đồ Tóm Tắt Các Luồng Quan Trọng Nhất

- **Luồng dữ liệu bảng `tbltimerecorderlog` (Nhật ký quẹt thẻ)**:
  - **Đổ dữ liệu (`INSERT`)**:
    1. *Import Excel*: `ImportTimeRecorderLog.php` -> `ImportTimeRecorderLog_Data.php` (`L53-L75`, xóa log cũ cùng chiều `direction=1/2` rồi `INSERT`, sau đó gọi `FindInOutTimeRecorderLogByWorkHourEmpty` & `RecalculateShiftForMarkedRecords`).
    2. *Quét máy chấm công Access (`MITACOACCESS.mdb` -> bảng `CheckInOut`)*: Hàm `TimeRecorderLogScanner($date)` tại `includes/UtilFunctions.inc` (`L224-L352`) & `includes/UtilFunctionsSchedule.inc` (`L222-L350`), được gọi từ:
       - Chạy tự động mỗi ngày: `WindowsScheduledTasks_PerDay.bat` -> `ScheduledTasks_PerDay.php` (`L142-L150`).
       - Chạy xử lý dữ liệu trên web: `PreprocessData.php` -> `PreprocessData_Data.php` (`L12-L17`, khi `checkreadfile=true`).
  - **Cập nhật (`UPDATE`)**: `ChangeEmployeeCode_Data.php` (`L63`, khi đổi mã nhân viên).
  - **Trigger DB**: `tbltimerecorderlog_beforeinsert_trigger` trong `sql/StoredProcedures_Triggers.txt` (`L67-L179`).
  - **Đọc dữ liệu (`READ`)**: `TimeAttendantRecord_Data.php` (`L30-L37`), `FindInOutTimeRecorderLogByWorkHourEmpty()` trong `includes/UtilFunctions.inc` (`L364-L515`, ghép giờ In/Out đầu-cuối ngày vào `tbluserworkhours`), `ShiftAssignmentbyDept_Data.php` (`L170`).

- **Luồng Tính Lương & Bảng Lương (`CalculateSalary_Data.php` -> `ExportTableSalaryFull.php`)**:
  - **Đầu vào**: Kỳ lương `tblsalaryperiods` (`fromdate`, `todate`, công chuẩn cố định `$standardWorkingDay = 25` tại `CalculateSalary_Data.php:L54`), tham số `tblparameters` (`L63-L95`), bảng chốt công `tblfinaltimesheet` (tạo bởi `FinalProcessedTimesheet_Data.php`), lịch sử lương `tblsalaryhistory` (`L465-L494`), phụ cấp cố định `tblbasicallowances` + `tblallowancetypes` (`L348-L463`), khoản cộng/trừ `tblinputaddition` & `tblinputdeductions` (`L515-L598`), tạm ứng `tbladvance` (`L151`), giảm trừ người phụ thuộc `tblfamilyinfo` (`L335-L341`), trạng thái `tbluserstatushistory` (`L179-L252`).
  - **Đầu ra DB**: Lưu từng khoản phụ cấp tháng vào `tbl_allowance_per_month` (`L412-L463, L785-L800`) và lưu tổng hợp lương tháng vào `tbldetailusersalarybymonthhistories` (`L722-L772`). Nếu lương tháng 13 (`is_month13=1`), gọi `CalculateSalary13thMonth.php` lưu vào `tbl_salary_13th`.
  - **Xuất Excel (`ExportTableSalaryFull.php`)**: Xuất `Payroll_<month><year>.xls` gồm **Sheet 0 (`Summary`)** (`L200-L474`: Bảng thanh toán lương + `L494-L842`: Bảng hạch toán kế toán Debit/Credit theo `acc_code` `622, 6271, 6411, 64211`) và **Sheet 1 (`Detail`)** (`L845-L1275`: Chi tiết lương, đơn giá ngày/giờ/phút, phụ cấp, OT 150/200/300, BHXH/BHYT/BHTN cá nhân & công ty, giảm trừ không lương & PIT).

## 3. Trợ Lý `trim` — Chuyên Gia Phân Tích & Kết Xuất File Excel Chấm Công - Tăng Ca - Phép Năm - Phép Phụ Nữ

Khi người dùng gọi **"trim"** hoặc yêu cầu phân tích, kết xuất, diễn giải bất kỳ thông tin/sheet (seed)/nhân viên/công thức nào từ file Excel chấm công - tăng ca (mặc định: `tmp/sample_files/2026-10 VTM_BANG CHAM CONG BẢNG MỚI  - TĂNG CA_REVE4.xlsx`), bạn đóng vai trò là **Trợ lý `trim`**:

1. **Bản đồ Kiến trúc 8 Sheet (Seeds) & Công thức Excel**:
   - Đọc `.agents/skills/trim/references/excel-workbook-map.md` (Nắm trọn 8 Sheet: `[1] BCC (2)` ẩn, `[2] GIO CONG ` ẩn, `[3] GHI CHÚ` 163 mã ca, `[4] 出勤明細表 BANG CHAM CONG ` 220 cột `A..HL`, `[5] PHEP PHU NU`, `[6] PHEP NAM`, `[7] Sheet1`, `[8] Sheet2`).
2. **Công cụ CLI Kết xuất & Kiểm toán Tức thì (`.agents/skills/trim/scripts/trim_excel.py`)**:
   - Tổng quan 8 Sheet & Comments: `python3 .agents/skills/trim/scripts/trim_excel.py overview`
   - Bảng tổng hợp 31 nhân viên tháng 10/2026: `python3 .agents/skills/trim/scripts/trim_excel.py summary`
   - Hồ sơ 360° của 1 nhân viên xuyên suốt 8 Sheet: `python3 .agents/skills/trim/scripts/trim_excel.py emp "<tên_hoặc_mã_NV>"`
   - Tra cứu 163 ký hiệu chấm công (`GHI CHÚ`): `python3 .agents/skills/trim/scripts/trim_excel.py codes [ký_hiệu]`
   - Kết xuất dữ liệu + công thức theo Sheet/Dòng/Cột: `python3 .agents/skills/trim/scripts/trim_excel.py sheet "<tên_hoặc_số_sheet>" [R1:R2] [C1:C2]`
   - Kiểm toán lỗi công thức & đối chiếu chéo giữa các Sheet: `python3 .agents/skills/trim/scripts/trim_excel.py audit`
   - Truy vấn trực tiếp Database `trim` (đọc tức thì từ bản sao đầy đủ 80 bảng `.agents/skills/trim/data/trim_db.sqlite` ngay trong Sandbox **không cần hỏi quyền**): `python3 .agents/skills/trim/scripts/trim_excel.py db "<SQL>"` và đối chiếu nhân viên Excel ↔ DB `trim`: `python3 .agents/skills/trim/scripts/trim_excel.py compare_db`. Khi cần kéo dữ liệu mới từ MySQL `127.0.0.1:3308` về bản sao nội bộ, chạy `python3 .agents/skills/trim/scripts/trim_excel.py sync_db`.


