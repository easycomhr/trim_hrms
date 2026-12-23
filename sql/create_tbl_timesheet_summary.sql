-- ============================================================================
-- BẢNG TỔNG HỢP CÔNG THÁNG (tbl_timesheet_summary)
-- Thiết kế theo mẫu chuẩn VTM: Sheet 4 '出勤明細表 BANG CHAM CONG '
-- Bao gồm đầy đủ 7 nhóm cột (Cột E..O và Cột DM..EV)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `tbl_timesheet_summary` (
  `id` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'Khóa chính tự tăng',
  `salaryperiodid` INT(11) DEFAULT NULL COMMENT 'ID kỳ lương (tblsalaryperiods.salaryperiodid)',
  `ofyear` SMALLINT(6) NOT NULL COMMENT 'Năm tổng hợp công (VD: 2026)',
  `ofmonth` TINYINT(4) NOT NULL COMMENT 'Tháng tổng hợp công (1..12)',
  `fromdate` DATE DEFAULT NULL COMMENT 'Từ ngày của kỳ công',
  `todate` DATE DEFAULT NULL COMMENT 'Đến ngày của kỳ công',

  -- I. Thông tin hành chính nhân viên (Cột E .. O)
  `userid` VARCHAR(20) NOT NULL COMMENT 'Col E (5): Mã NV (社員コード)',
  `realname` VARCHAR(100) DEFAULT NULL COMMENT 'Col F (6): Họ và tên (氏名)',
  `birthday` DATE DEFAULT NULL COMMENT 'Col G (7): Ngày sinh (生年月日)',
  `sex` VARCHAR(10) DEFAULT NULL COMMENT 'Col H (8): Giới tính (性別)',
  `join_date` DATE DEFAULT NULL COMMENT 'Col I (9): Ngày bắt đầu vào làm (入社日)',
  `contract_date` DATE DEFAULT NULL COMMENT 'Col J (10): Ngày ký HĐ (契約日)',
  `departmentid` INT(11) DEFAULT NULL COMMENT 'ID Bộ phận (tbldepartments.departmentid)',
  `department_name` VARCHAR(100) DEFAULT NULL COMMENT 'Col K (11): Tên Bộ phận (部署)',
  `positionid` INT(11) DEFAULT NULL COMMENT 'ID Chức vụ (tblcompanypositions.companypositionid)',
  `position_name` VARCHAR(100) DEFAULT NULL COMMENT 'Col L (10): Tên Chức vụ',
  `tax_code` VARCHAR(30) DEFAULT NULL COMMENT 'Col M (11): MST TNCN',
  `social_insurance_no` VARCHAR(30) DEFAULT NULL COMMENT 'Col N (12): Số BHXH',
  `bank_account` VARCHAR(50) DEFAULT NULL COMMENT 'Col O (11): Số tài khoản NH',
  `acc_code` VARCHAR(20) DEFAULT NULL COMMENT 'Col B (2): Tài khoản hạch toán (622, 6271, 6411, 6421)',

  -- II. Tổng ngày công & Nghỉ không hưởng lương / BHXH (Cột DM .. DR - Đơn vị: Ngày)
  `total_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DM (45): Tổng ngày công trong tháng (= DX + EB)',
  `unpaid_personal_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DN (46): Việc cá nhân / Nghỉ việc không lương (KL)',
  `maternity_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DO (47): Thai sản (TS)',
  `postpartum_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DP (46): Nghỉ dưỡng sức sau sinh (DS)',
  `sick_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DQ (47): Phép bệnh (PB)',
  `total_unpaid_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DR (48): Tổng nghỉ không lương / BHXH (KL+TS+PB)',

  -- III. Ngày nghỉ hưởng lương (Cột DS .. DX - Đơn vị: Ngày)
  `holiday_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DS (48): Phép lễ hưởng lương (PL)',
  `annual_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DT (48): Phép năm (PN)',
  `women_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DU (49): Phép phụ nữ (PPN)',
  `wedding_funeral_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DV (49): Phép cưới / Phép tang hưởng lương (PC/PT)',
  `paid_saturday_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DW (49): T7 hưởng lương (T7)',
  `total_paid_leave` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DX (50): Tổng ngày nghỉ hưởng lương (PL+PN/PPN+PC/PT+T7)',

  -- IV. Ngày công thực tế (Cột DY .. EB - Đơn vị: Ngày)
  `normal_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DY (50): Ngày công HC đủ 8h (N/N1/N2)',
  `under_8h_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col DZ (50): Ngày công dưới 8h (N/N1/N2-)',
  `night_shift_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col EA (51): Ngày công ca đêm (N3/T-)',
  `total_actual_work_days` DECIMAL(6,4) NOT NULL DEFAULT '0.0000' COMMENT 'Col EB (51): Tổng ngày công thực tế (N/N1/N2/N3/T = DY+DZ+EA)',

  -- V. Giờ làm việc ngày nghỉ & Giờ tăng ca (Cột EC .. EK - Đơn vị: Giờ)
  `work_weekend_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EC (51): Làm việc ngày nghỉ Thứ 7, CN 200% (CN)',
  `work_holiday_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ED (52): Làm việc ngày Lễ 200% (NL)',
  `ot_normal_150_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EE (52): Tăng ca ngày thường 150% (N/N1/N2)',
  `ot_sunday_300_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EF (52): Tăng ca ngày Chủ Nhật 300% (CN)',
  `ot_holiday_300_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EG (53): Tăng ca ngày Lễ 300% (NL+)',
  `night_shift_30_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EH (53): Phụ cấp ca đêm 30%',
  `ot_night_200_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EI (53): Tăng ca ca đêm 200% (N3/T+)',
  `ot_night_sunday_270_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EJ (54): Tăng ca ca đêm ngày Chủ Nhật 270% (CNĐ+)',
  `ot_night_holiday_390_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EK (54): Tăng ca ca đêm ngày Lễ 390% (NLĐ+)',

  -- VI. Phần cơm tăng ca & Xăng ngày nghỉ (Cột EL .. EP)
  `total_ot_meals` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EL (54): Tổng phần cơm tăng ca (= EM + EN + EO)',
  `ot_meals_normal` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EM (55): Cơm tăng ca ngày thường',
  `ot_meals_weekend_holiday` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EN (55): Cơm ngày nghỉ Thứ 7, CN / Ngày lễ',
  `ot_meals_adjustment` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EO (55): Điều chỉnh phần cơm',
  `weekend_transport_days` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EP (56): Xăng ngày nghỉ',

  -- VII. Phép tồn cuối tháng, Chuyên cần, Ký tên & Ghi chú (Cột EQ .. EV)
  `annual_leave_remain` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col EQ (56): Phép năm còn lại cuối tháng',
  `women_leave_remain_days` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ER (57): Ngày phép PPN còn lại cuối tháng',
  `women_leave_remain_hours` DECIMAL(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Col ES (58): Giờ phép PPN còn lại cuối tháng',
  `diligence_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Col ET (59): Chuyên cần (1: Đạt ✔, 0: Không đạt)',
  `signature` VARCHAR(100) DEFAULT NULL COMMENT 'Col EU (60): Kí tên (サイン)',
  `note` VARCHAR(255) DEFAULT NULL COMMENT 'Col EV (61): Ghi chú (備考)',

  -- VIII. Audit & Trạng thái khóa
  `is_locked` TINYINT(1) NOT NULL DEFAULT '0' COMMENT 'Trạng thái khóa kỳ công (1: Đã khóa, 0: Mở)',
  `updated_by` VARCHAR(20) DEFAULT NULL COMMENT 'Người thực hiện tổng hợp / chỉnh sửa cuối',
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Thời gian cập nhật',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT 'Thời gian tạo bản ghi',

  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_period_user` (`ofyear`, `ofmonth`, `userid`),
  KEY `idx_salaryperiod` (`salaryperiodid`),
  KEY `idx_department` (`departmentid`),
  KEY `idx_userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Bảng tổng hợp công - tăng ca - cơm - phép tồn theo mẫu chuẩn VTM';

