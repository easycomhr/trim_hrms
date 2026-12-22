# SPECIFICATION: TÁI CẤU TRÚC QUY TRÌNH CHẤM CÔNG & HỆ THỐNG BÁO CÁO TỔNG HỢP CÔNG (VTM-VN)

> **Hướng dẫn dành cho AI Agent (Claude / Antigravity):**
> - Thực hiện tuần tự từng Task từ **Task 0** đến **Task 7**.
> - Không cần hỏi lại người dùng trừ khi gặp lỗi hệ thống nghiêm trọng (thiếu quyền truy cập DB hoặc thiếu file nguồn).
> - Sau khi hoàn thành mỗi Task, tự động kiểm tra (verify) và đánh dấu `[x]` vào checklist tương ứng.
> - Đảm bảo giữ nguyên kiến trúc PHP hiện có của dự án (`http://localhost:8080/`), không phá vỡ các module Nhân sự / Lương đang chạy ổn định.

---

## 1. BỐI CẢNH & MỤC TIÊU NGHIỆP VỤ (HR EXPERT VIEW)

Hiện tại khách hàng đang theo dõi chấm công thủ công trên file Excel (`2026-11 VTM_BANG CHAM CONG BẢNG MỚI  - TĂNG CA_REVE4.xlsx`, mật khẩu: `12345`), dẫn đến nhiều cột setup dữ liệu phụ trợ thừa (cột tách ngày/thứ, cột VLOOKUP ca làm việc, cột cộng dồn trung gian) gây rối mắt và dễ sai sót khi tổng hợp lương.

**Mục tiêu cốt lõi:**
1. **Tự động hóa luồng dữ liệu (Data Pipeline):** Xử lý xuyên suốt từ dữ liệu thô (`timerecorderlog` + `tbluserleaves`) $\rightarrow$ Công ngày (`PreprocessData.php`) $\rightarrow$ Rà soát/Hiệu chỉnh (`ShiftAssignmentbyDept.php`) $\rightarrow$ **Tổng hợp công tháng (Chức năng mới)** $\rightarrow$ Bộ Báo cáo chuẩn HR & Export Excel tính lương.
2. **Thiết kế lại trải nghiệm người dùng (UX Workflow):** Sắp xếp lại cụm menu **Quản lý chấm công** theo đúng trình tự thao tác nghiệp vụ hàng ngày/hàng tháng. Gạch ngang các chức năng cũ/chưa dùng để tránh gây nhiễu cho HR.
3. **Chuẩn hóa Bộ Báo cáo (15 năm kinh nghiệm HR):** Loại bỏ hoàn toàn các cột kỹ thuật thừa; trình bày trực quan theo tư duy quản trị nhân sự & tính lương (Payroll-ready).

---

## 2. TÁI CẤU TRÚC CỤM MENU "QUẢN LÝ CHẤM CÔNG"

Sắp xếp lại 3 cột trong menu **Quản lý chấm công** theo luồng tuần tự từ trái sang phải, từ trên xuống dưới. Các chức năng hiện tại chưa dùng sẽ được **gạch ngang** (CSS: `text-decoration: line-through; color: #999; pointer-events: none;` hoặc gắn class `.menu-deprecated`).

### Cột 1: Dữ liệu đầu vào & Thiết lập (Bước 1)
1. **Dữ liệu gốc máy chấm công** *(Kiểm tra log quẹt thẻ thô từ `timerecorderlog`)*
2. **Import giờ công** *(Bổ sung dữ liệu khi máy chấm công mất kết nối)*
3. **Danh sách các ngày nghỉ lễ** *(Thiết lập ngày lễ trong năm)*
4. **Nhập đăng ký nghỉ phép** *(Cập nhật vào `tbluserleaves`)*
5. **Quản lý phép năm** *(Theo dõi quỹ phép năm)*
6. **Phép Phụ Nữ** *(Theo dõi chế độ phép phụ nữ)*
7. ~~Nhập phép năm~~ *(Gạch ngang - gộp vào Quản lý phép năm hoặc chưa dùng)*
8. ~~Nhập Phép Phụ Nữ~~ *(Gạch ngang - gộp vào Phép Phụ Nữ hoặc chưa dùng)*

### Cột 2: Quy trình Xử lý & Chấm công (Bước 2 $\rightarrow$ Bước 4)
1. **[B1] Xử lý lại dữ liệu** (`PreprocessData.php`) — *Chạy engine tính công ngày từ log thô + phép*
2. **[B2] Chấm công tổng hợp (Theo ngày)** (`ShiftAssignmentbyDept.php`) — *Xem bảng công chi tiết từng ngày, kiểm tra lỗi quẹt thẻ/sai ca*
3. **[B3] Hiệu chỉnh dữ liệu ngoại lệ:**
   - Chỉnh sửa giờ tăng ca
   - Chỉnh sửa giờ đi trễ về sớm
   - Chỉnh sửa ngày phép
4. **[B4] Tổng hợp công tháng (MỚI)** (`MonthlyTimesheetSummary.php`) — *Chốt công ngày, tổng hợp ra dữ liệu công tháng & tăng ca cho kỳ lương*
5. ~~Xử lý dữ liệu phép phụ nữ~~ *(Gạch ngang - tích hợp tự động vào B1/B4)*
6. ~~Xử lý dữ liệu phép năm~~ *(Gạch ngang - tích hợp tự động vào B1/B4)*
7. ~~Phép Phụ Nữ Theo Tháng~~ *(Gạch ngang - đưa vào báo cáo quỹ phép)*
8. ~~Phép Năm Theo Tháng~~ *(Gạch ngang - đưa vào báo cáo quỹ phép)*

### Cột 3: Hệ thống Báo cáo Chuẩn HR (Bước 5)
1. **Báo cáo bảng tổng hợp công** *(Master Timesheet - Dữ liệu chính chuyển tính lương)*
2. **Báo cáo giờ tăng ca** *(Chi tiết OT theo từng hệ số 150%, 200%, 300%, Ca đêm)*
3. **Báo cáo giờ đi trễ về sớm** *(Kiểm soát kỷ luật lao động)*
4. **Báo cáo thông tin nghỉ phép & Quỹ phép** *(Gộp theo dõi nghỉ phép & tồn phép năm/phép phụ nữ)*
5. **Báo cáo ngoại lệ (Sai ca / Quẹt thẻ sai)** *(Dùng để HR rà soát trước khi chốt công)*
6. ~~Báo cáo sai ca~~ *(Gạch ngang nếu đã gộp, hoặc giữ lại nếu khách tách riêng)*
7. ~~Báo cáo quẹt thẻ sai~~ *(Gạch ngang nếu đã gộp, hoặc giữ lại nếu khách tách riêng)*
8. ~~Báo cáo phép năm~~ *(Gạch ngang - đã tích hợp vào Báo cáo thông tin nghỉ phép & Quỹ phép)*

---

## 3. KIẾN TRÚC DỮ LIỆU & LUỒNG XỬ LÝ (DATA PIPELINE)

### 3.1. Dữ liệu nguồn (Raw Tables)
- `timerecorderlog`: Chứa log quẹt thẻ thô (`UserID`/`EnrollNumber`, `LogTime`/`CheckTime`, `MachineID`, `InOutMode`...).
- `tbluserleaves`: Chứa thông tin đăng ký nghỉ phép (`UserID`, `LeaveType`, `FromDate`, `ToDate`, `LeaveDays`/`Hours`, `Status`...).
- Các bảng danh mục hiện có: Nhân viên (`tblusers`/`employees`), Phòng ban (`tbldepartments`), Ca làm việc (`tblshifts`), Ngày lễ (`tblholidays`).

### 3.2. Bảng trung gian & Bảng mới cần điều chỉnh/tạo mới
*(AI Agent sẽ kiểm tra tên bảng thực tế trong DB ở Task 0 & Task 1 để map chính xác)*

1. **Bảng công ngày (`tbl_daily_attendance` hoặc nâng cấp bảng đích của `PreprocessData.php`):**
   - Lưu kết quả tính toán cho từng nhân viên theo từng ngày (`EmpID`, `WorkDate`).
   - Các cột cốt lõi: `ShiftCode`, `TimeIn`, `TimeOut`, `WorkHours`, `WorkDayUnit` (1.0, 0.5, 0), `LateMinutes`, `EarlyLeaveMinutes`, `OT_150`, `OT_200`, `OT_300`, `NightShiftHours` (30%), `NightOT_Hours`, `LeaveType`, `LeaveUnit`, `AttendanceSymbol` (Ký hiệu công: `X`, `X/2`, `P`, `PN`, `L`, `KL`, `CT`, `O`, `ERR`...), `ErrorFlag` (`MISSING_IN`, `MISSING_OUT`, `WRONG_SHIFT`), `IsLocked`.
2. **Bảng tổng hợp công tháng (`tbl_monthly_timesheet_summary` — TẠO MỚI):**
   - Lưu kết quả chốt công theo kỳ (`PeriodMonth`, `PeriodYear`, `EmpID`, `DeptID`).
   - Các cột tổng hợp: `StandardWorkDays` (Công chuẩn tháng), `ActualWorkDays` (Công đi làm thực tế), `PaidLeaveDays` (Phép năm), `WomenLeaveHours` (Phép phụ nữ), `HolidayDays` (Công lễ), `UnpaidLeaveDays` (Nghỉ không lương), `TotalPayableDays` (Tổng công hưởng lương), `TotalLateMinutes`, `TotalEarlyMinutes`, `TotalLateCount`, `OT_150_Total`, `OT_200_Total`, `OT_300_Total`, `NightShift_Total`, `NightOT_Total`, `Status` (`DRAFT` / `LOCKED`), `UpdatedAt`, `UpdatedBy`.

### 3.3. Thiết kế lại Báo cáo Chuẩn HR (Loại bỏ cột thừa)
1. **Báo cáo Bảng Tổng Hợp Công Tháng (Master Timesheet):**
   - **Khối 1 (Định danh):** STT | Mã NV | Họ và Tên | Phòng ban / Tổ | Chức vụ.
   - **Khối 2 (Lưới ngày công 01 $\rightarrow$ 31):** Chỉ hiển thị **1 ký hiệu công duy nhất** mỗi ô (VD: `X`, `X/2`, `P`, `PN`, `L`, `KL`, `CT`, `W` - cuối tuần). Tô màu nhẹ phân biệt cuối tuần, ngày lễ và ô có lỗi (`ERR`).
   - **Khối 3 (Tổng hợp tính lương):** Công chuẩn | Công thực tế | Phép năm (`P`) | Phép phụ nữ (`PN`) | Nghỉ lễ (`L`) | Nghỉ KL (`KL`) | **Tổng công tính lương**.
2. **Báo cáo Tổng Hợp Tăng Ca (Overtime Report):**
   - STT | Mã NV | Họ tên | Phòng ban | Chi tiết giờ OT theo ngày (hoặc xem dạng tổng hợp) | OT Thường (150%) | OT Cuối tuần (200%) | OT Lễ (300%) | Phụ cấp đêm (30%) | OT Đêm | **Tổng giờ OT quy đổi**.

---

## 4. DANH SÁCH TASK TRIỂN KHAI TUẦN TỰ (EXECUTION ROADMAP)

### [ ] Task 0: Khảo sát File Excel mẫu & Codebase hiện tại
- **Hành động:**
  1. Dùng Python (`msoffcrypto-tool` + `openpyxl` hoặc `pandas`) giải mã file `2026-11 VTM_BANG CHAM CONG BẢNG MỚI  - TĂNG CA_REVE4.xlsx` với mật khẩu `12345`.
  2. Liệt kê toàn bộ tên các Sheet, cấu trúc cột, bảng ký hiệu công (Legend), và các công thức tính Công/Tăng ca/Phép trong file Excel.
  3. Quét mã nguồn PHP hiện tại (đặc biệt là `PreprocessData.php`, `ShiftAssignmentbyDept.php`, file cấu hình Menu, và file kết nối DB) để lấy chính xác tên các bảng (`timerecorderlog`, `tbluserleaves`, v.v.) và tên cột thực tế.
  4. Ghi nhận lại bảng mapping (Excel $\leftrightarrow$ Database) vào cuối file spec này hoặc file `specs/excel_db_mapping.md` để làm chuẩn cho các task sau.

### [ ] Task 1: Thiết kế & Cập nhật Database Schema
- **Hành động:**
  1. Kiểm tra các cột hiện có trên bảng công ngày (đích của `PreprocessData.php`). Bổ sung các cột còn thiếu (nếu có) như `AttendanceSymbol`, `ErrorFlag`, `OT_150`, `OT_200`, `OT_300`, `NightShiftHours`, `IsLocked`.
  2. Tạo mới bảng `tbl_monthly_timesheet_summary` để lưu dữ liệu tổng hợp công tháng.
  3. Tạo file migration SQL (`database/migrations/2026_timesheet_refactor.sql`) và thực thi an toàn (sử dụng `CREATE TABLE IF NOT EXISTS`, `ALTER TABLE ... ADD COLUMN IF NOT EXISTS`).

### [ ] Task 2: Tái cấu trúc Menu "Quản lý chấm công" theo Luồng Nghiệp vụ
- **Hành động:**
  1. Tìm file template/PHP render menu chính của cụm **Quản lý chấm công**.
  2. Sắp xếp lại các mục menu theo đúng thứ tự luồng nghiệp vụ ở **Mục 2** (gắn nhãn bước `[B1]`, `[B2]`, `[B3]`, `[B4]` rõ ràng cho nhóm Xử lý).
  3. Thêm link mới cho chức năng **Tổng hợp công tháng** (`MonthlyTimesheetSummary.php`).
  4. Áp dụng style gạch ngang (`text-decoration: line-through; color: #888;`) cho các chức năng chưa dùng theo đúng danh sách ở Mục 2.

### [ ] Task 3: Nâng cấp Engine Xử lý Dữ liệu (`PreprocessData.php`)
- **Hành động:**
  1. Rà soát logic đọc dữ liệu thô từ `timerecorderlog` và dữ liệu nghỉ phép từ `tbluserleaves` + bảng ngày lễ.
  2. Chuẩn hóa quy tắc tính toán từng ngày cho mỗi nhân viên:
     - Ghép cặp In/Out theo ca làm việc; gắn `ErrorFlag` nếu thiếu In hoặc thiếu Out hoặc quẹt sai ca.
     - Tính giờ đi trễ, về sớm (áp dụng ngưỡng miễn trừ/làm tròn nếu có trong Excel mẫu).
     - Tính giờ tăng ca phân tách rõ theo hệ số: Ngày thường (150%), Ngày nghỉ tuần (200%), Ngày lễ (300%), Ca đêm (30%), OT đêm.
     - Tự động áp dụng dữ liệu từ `tbluserleaves` (Phép năm `P`, Phép phụ nữ `PN`, Nghỉ không lương `KL`, Công tác `CT`...) để gán `AttendanceSymbol` chính xác.
  3. Đảm bảo không ghi đè các ngày đã được khóa (`IsLocked = 1`) hoặc đã được HR chỉnh sửa thủ công (trừ khi HR chọn tùy chọn "Ghi đè dữ liệu chỉnh sửa tay").

### [ ] Task 4: Tối ưu Giao diện Chấm công Tổng hợp Ngày (`ShiftAssignmentbyDept.php`)
- **Hành động:**
  1. Cải thiện bảng hiển thị công ngày theo phòng ban: trực quan, dễ lọc theo **Trạng thái lỗi** (Tất cả / Thiếu quẹt thẻ / Đi trễ về sớm / Sai ca / Có tăng ca).
  2. Highlight màu sắc rõ ràng cho các dòng có lỗi (`ErrorFlag != NULL`) để HR xử lý nhanh.
  3. Hiển thị nút/link chuyển nhanh sang hiệu chỉnh hoặc nút chuyển tiếp sang bước **[B4] Tổng hợp công tháng**.

### [ ] Task 5: Xây dựng mới Chức năng Tổng Hợp Công Tháng (`MonthlyTimesheetSummary.php`)
- **Hành động:**
  1. Xây dựng giao diện chọn **Kỳ công (Tháng/Năm)** và **Phòng ban** (hoặc Toàn công ty).
  2. Chức năng **"Chạy Tổng Hợp Công"**:
     - Kiểm tra cảnh báo nếu còn bản ghi lỗi (`ErrorFlag`) chưa xử lý trong tháng.
     - Tổng hợp dữ liệu từ bảng công ngày vào `tbl_monthly_timesheet_summary`.
  3. Chức năng **"Khóa kỳ công / Mở khóa kỳ công"**: Khi khóa (`LOCKED`), chặn việc chạy lại `PreprocessData.php` hoặc sửa công ngày trong kỳ đó để bảo vệ số liệu tính lương.
  4. Hiển thị bảng xem trước (Preview) kết quả tổng hợp ngay trên màn hình.

### [ ] Task 6: Thiết kế lại Bộ Báo cáo Chuẩn HR & Xuất Excel
- **Hành động:**
  1. Nâng cấp **Báo cáo bảng tổng hợp công** (lấy dữ liệu từ `tbl_monthly_timesheet_summary` + lưới ký hiệu ngày từ bảng công ngày):
     - Loại bỏ toàn bộ cột setup thừa.
     - Bố cục 3 khối chuẩn HR (Định danh | Lưới ngày 1..31 | Tổng hợp tính lương).
  2. Nâng cấp **Báo cáo giờ tăng ca**: Phân tách rõ từng khung hệ số OT, tổng giờ OT theo nhân viên và theo phòng ban.
  3. Nâng cấp **Báo cáo ngoại lệ** (Đi trễ/Về sớm, Quẹt thẻ sai, Sai ca) và **Báo cáo Quỹ phép** (Phép năm + Phép phụ nữ).
  4. Tích hợp/Nâng cấp chức năng **Xuất Excel (`.xlsx`)** có định dạng đẹp (freeze panes, màu nền header, căn lề số, tổng cộng cuối bảng) sẵn sàng in ấn và gửi bộ phận Lương.

### [ ] Task 7: Kiểm thử End-to-End & Đối chiếu Số liệu
- **Hành động:**
  1. Chạy thử toàn bộ luồng: `PreprocessData.php` $\rightarrow$ `ShiftAssignmentbyDept.php` $\rightarrow$ `MonthlyTimesheetSummary.php` $\rightarrow$ Export Báo cáo.
  2. Đối chiếu kết quả tổng công và tổng giờ tăng ca của hệ thống với file Excel mẫu (`2026-11 VTM_BANG CHAM CONG BẢNG MỚI  - TĂNG CA_REVE4.xlsx`) cho ít nhất 5 nhân viên tiêu biểu (có đi làm đủ, có nghỉ phép, có đi trễ, có tăng ca ngày thường/cuối tuần).
  3. Ghi nhận báo cáo kiểm thử và hoàn tất.