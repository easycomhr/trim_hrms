# Báo cáo kiểm thử E2E — Tổng hợp công (Task 7)

Dữ liệu: `tmp/sample_files/cham cong.xlsx` (13–16/11/2026) đã import bằng `scripts/import_cham_cong_raw.py`; test script `scripts/t_e2e.php`.
Luồng: B1 `processAttendance` → ký hiệu công/lỗi → B4 `RunMonthlyTimesheetSummary` → báo cáo.

| NV | Dữ liệu thô | Kết quả hệ thống |
|---|---|---|
| NV0002 | 13/11 07:11–16:17 | X; công thực tế 1.0 |
| NV0003 | 13/11 07:26–16:38; 16/11 chỉ có giờ vào | X; 16/11 ERR/MISSING_OUT |
| NV0015 | 13/11 07:08–16:22; 16/11 chỉ vào | X; ERR/MISSING_OUT |
| NV0016 | 13/11 07:12–11:49 | X/2; về sớm 266 phút |
| NV0006 | 13/11 không quẹt; 16/11 chỉ vào | KL; ERR/MISSING_OUT |

- Ngày 14/11 = L (có trong `tblholidays`), 15/11 = W (Chủ nhật).
- Khóa kỳ: preprocess và tổng hợp bị chặn khi kỳ đã khóa (đã kiểm chứng).
- Báo cáo xuất .xlsx cho 09/2025 và 11/2026 (xem Task 6) khớp số liệu tổng hợp.

**Chưa làm được:** đối chiếu với file Excel mẫu `2026-11 VTM_BANG CHAM CONG ...REVE4.xlsx` (không có trong thư mục `tmp/sample_files`, chỉ có bản 2026-10) và chưa chạy UI trên trình duyệt.

## Đối chiếu với Excel tháng 11 (`2026-11 VTM_BANG CHAM CONG ... REVE4.xlsx`, sheet 4, cột AC..AF = 13..16/11)

| NV | Excel 13/11 | Hệ thống 13/11 | Excel 16/11 | Hệ thống 16/11 |
|---|---|---|---|---|
| NV0002 | N | X ✔ | PN | KL ✘ (phép PN chưa có trong `tbluserleaves`) |
| NV0003 | N | X ✔ | N | ERR MISSING_OUT (log chỉ có giờ vào 07:29) |
| NV0006 | PN | KL ✘ (thiếu PN) | N | ERR MISSING_OUT |
| NV0015 | N | X ✔ | N | ERR MISSING_OUT |
| NV0016 | N-4/PN-4 | X/2 (nửa công ✔, nửa PN thiếu) | N | ERR MISSING_OUT |

Nguyên nhân chênh: (1) file `cham cong.xlsx` chỉ có giờ vào ngày 16/11 (trích sáng sớm) nên thiếu giờ ra; (2) phép phụ nữ/phép năm nằm ở sheet `PHEP PHU NU`/`PHEP NAM` của Excel, chưa được import vào `tbluserleaves`; (3) Excel để trống 14/11 (T7) và CN, hệ thống ghi 14/11 = L vì `tblholidays` có ngày này.
Ký hiệu Excel `N` = `X`; `N-4/PN-4` = nửa công + 4 giờ phép phụ nữ.
