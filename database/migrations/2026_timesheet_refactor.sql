-- Migration: Tái cấu trúc chấm công & tổng hợp công tháng (spec task_tong_hop_cong.md)
-- Tương thích MySQL 5.7+ (idempotent, có thể chạy trực tiếp trên phpMyAdmin / MySQL CLI hoặc run_migration.py)

-- 0. Thêm 3 cột mới vào bảng tbluserworkhours (chỉ thêm nếu chưa tồn tại)
SET @sql = (SELECT IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbluserworkhours' AND COLUMN_NAME = 'attendance_symbol') = 0,
  "ALTER TABLE `tbluserworkhours` ADD COLUMN `attendance_symbol` VARCHAR(10) NULL COMMENT 'Ký hiệu công: X, X/2, P, PN, L, KL, CT, W, ERR'",
  'SELECT 1'
));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbluserworkhours' AND COLUMN_NAME = 'error_flag') = 0,
  "ALTER TABLE `tbluserworkhours` ADD COLUMN `error_flag` VARCHAR(20) NULL COMMENT 'MISSING_IN, MISSING_OUT, WRONG_SHIFT'",
  'SELECT 1'
));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbluserworkhours' AND COLUMN_NAME = 'manual_edited') = 0,
  "ALTER TABLE `tbluserworkhours` ADD COLUMN `manual_edited` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'HR đã chỉnh tay'",
  'SELECT 1'
));
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 1. Bảng tổng hợp công tháng
CREATE TABLE IF NOT EXISTS `tbl_monthly_timesheet_summary` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `period_year` smallint(5) unsigned NOT NULL,
  `period_month` tinyint(3) unsigned NOT NULL,
  `userid` varchar(20) NOT NULL,
  `departmentid` int(11) DEFAULT NULL,
  `standard_work_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `actual_work_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `paid_leave_days` decimal(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Phép năm (P)',
  `women_leave_hours` decimal(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Phép phụ nữ (PN)',
  `holiday_days` decimal(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Công lễ (L)',
  `unpaid_leave_days` decimal(6,2) NOT NULL DEFAULT '0.00' COMMENT 'Nghỉ không lương (KL)',
  `total_payable_days` decimal(6,2) NOT NULL DEFAULT '0.00',
  `total_late_minutes` int(11) NOT NULL DEFAULT '0',
  `total_early_minutes` int(11) NOT NULL DEFAULT '0',
  `total_late_count` int(11) NOT NULL DEFAULT '0',
  `ot_150_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `ot_200_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `ot_300_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `night_shift_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `night_ot_total` decimal(8,2) NOT NULL DEFAULT '0.00',
  `error_count` int(11) NOT NULL DEFAULT '0',
  `status` varchar(10) NOT NULL DEFAULT 'DRAFT' COMMENT 'DRAFT | LOCKED',
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_period_user` (`period_year`,`period_month`,`userid`),
  KEY `idx_dept` (`departmentid`),
  KEY `idx_status` (`period_year`,`period_month`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 2. Bảng khóa kỳ công (khóa theo tháng/phòng ban hoặc toàn công ty: departmentid=0)
CREATE TABLE IF NOT EXISTS `tbl_timesheet_period_lock` (
  `period_year` smallint(5) unsigned NOT NULL,
  `period_month` tinyint(3) unsigned NOT NULL,
  `locked` tinyint(1) NOT NULL DEFAULT '0',
  `locked_at` datetime DEFAULT NULL,
  `locked_by` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`period_year`,`period_month`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- 3. Menu: tài nguyên mới
INSERT INTO tblapplicationresources (applicationresource, en, vn, filename, filenamejs, imagename, pagesecurity, comment)
SELECT 'MONTHLY_TIMESHEET_SUMMARY','Monthly Timesheet Summary','Tổng hợp công tháng','MonthlyTimesheetSummary.php','MonthlyTimesheetSummary.js','ProcessData.png',15,''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tblapplicationresources WHERE applicationresource='MONTHLY_TIMESHEET_SUMMARY');
INSERT INTO tblapplicationresources (applicationresource, en, vn, filename, filenamejs, imagename, pagesecurity, comment)
SELECT 'EXCEPTION_REPORT','Exception Report','Báo cáo ngoại lệ','ExportExceptionReport.php','','ProcessData.png',15,''
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tblapplicationresources WHERE applicationresource='EXCEPTION_REPORT');

-- 4. Nhãn (tbllanguagetranslate)
INSERT INTO tbllanguagetranslate (languagetranslatecode, en, vn)
SELECT 'MONTHLY_TIMESHEET_SUMMARY','[B4] Monthly Timesheet Summary','[B4] Tổng hợp công tháng'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbllanguagetranslate WHERE languagetranslatecode='MONTHLY_TIMESHEET_SUMMARY');
INSERT INTO tbllanguagetranslate (languagetranslatecode, en, vn)
SELECT 'EXCEPTION_REPORT','Exception Report (Wrong shift / Wrong swipe)','Báo cáo ngoại lệ (Sai ca / Quẹt thẻ sai)'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM tbllanguagetranslate WHERE languagetranslatecode='EXCEPTION_REPORT');

UPDATE tbllanguagetranslate SET vn='1. Dữ liệu đầu vào & Thiết lập', en='1. Input Data & Setup' WHERE languagetranslatecode='TA_DATA';
UPDATE tbllanguagetranslate SET vn='2. Xử lý & Chấm công', en='2. Processing & Timekeeping' WHERE languagetranslatecode='TIMESHEET';
UPDATE tbllanguagetranslate SET vn='3. Báo cáo chuẩn HR', en='3. HR Standard Reports' WHERE languagetranslatecode='REPORTS';
UPDATE tbllanguagetranslate SET vn='[B1] Xử lý lại dữ liệu', en='[B1] Preprocess Data' WHERE languagetranslatecode='PREPROCESS_DATA';
UPDATE tbllanguagetranslate SET vn='[B2] Chấm công tổng hợp (Theo ngày)', en='[B2] Daily Timesheet' WHERE languagetranslatecode='SHIFT_ASSIGMENT';
UPDATE tbllanguagetranslate SET vn='[B3] Chỉnh sửa giờ tăng ca', en='[B3] Modify Overtime' WHERE languagetranslatecode='MODIFY_OVERTIME';
UPDATE tbllanguagetranslate SET vn='[B3] Chỉnh sửa giờ đi trễ về sớm', en='[B3] Modify Early/Late' WHERE languagetranslatecode='MODIFY_EARLY_LATE';
UPDATE tbllanguagetranslate SET vn='[B3] Chỉnh sửa ngày phép', en='[B3] Modify Leave' WHERE languagetranslatecode='MODIFY_LEAVE';
UPDATE tbllanguagetranslate SET vn='Báo cáo thông tin nghỉ phép & Quỹ phép', en='Leave & Leave Balance Report' WHERE languagetranslatecode='SUMARY_LEAVE_REPORT';

-- 5. Menu: sắp xếp lại 3 cột theo luồng nghiệp vụ
UPDATE tblapplicationfunctiongroups SET displayorder=1 WHERE applicationfunctiongroupid=31;
UPDATE tblapplicationfunctiongroups SET displayorder=2 WHERE applicationfunctiongroupid=29;
UPDATE tblapplicationfunctiongroups SET displayorder=3 WHERE applicationfunctiongroupid=30;

-- Cột 1 (group 31): dữ liệu đầu vào
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=1, comment='' WHERE applicationresourceid=85;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=2, comment='' WHERE applicationresourceid=203;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=3, comment='' WHERE applicationresourceid=197;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=4, comment='' WHERE applicationresourceid=215;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=5, comment='' WHERE applicationresourceid=198;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=6, comment='' WHERE applicationresourceid=214;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=7, comment='deprecated' WHERE applicationresourceid=212;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=31, displayorder=8, comment='deprecated' WHERE applicationresourceid=213;

-- Cột 2 (group 29): xử lý
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=1, comment='' WHERE applicationresourceid=165;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=2, comment='' WHERE applicationresourceid=102;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=3, comment='' WHERE applicationresourceid=86;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=4, comment='' WHERE applicationresourceid=83;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=5, comment='' WHERE applicationresourceid=95;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=7, comment='deprecated' WHERE applicationresourceid=216;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=8, comment='deprecated' WHERE applicationresourceid=217;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=9, comment='deprecated' WHERE applicationresourceid=218;
UPDATE tblfunctionassignment SET applicationfunctiongroupid=29, displayorder=10, comment='deprecated' WHERE applicationresourceid=219;

INSERT INTO tblfunctionassignment (applicationfunctiongroupid, applicationresourceid, displayorder, comment)
SELECT 29, ar.applicationresourceid, 6, '' FROM tblapplicationresources ar
WHERE ar.applicationresource='MONTHLY_TIMESHEET_SUMMARY'
  AND NOT EXISTS (SELECT 1 FROM tblfunctionassignment fa WHERE fa.applicationresourceid=ar.applicationresourceid);

-- Cột 3 (group 30): báo cáo
UPDATE tblfunctionassignment SET displayorder=1, comment='' WHERE applicationresourceid=202;
UPDATE tblfunctionassignment SET displayorder=2, comment='' WHERE applicationresourceid=141;
UPDATE tblfunctionassignment SET displayorder=3, comment='' WHERE applicationresourceid=139;
UPDATE tblfunctionassignment SET displayorder=4, comment='' WHERE applicationresourceid=144;
UPDATE tblfunctionassignment SET displayorder=6, comment='deprecated' WHERE applicationresourceid=151;
UPDATE tblfunctionassignment SET displayorder=7, comment='deprecated' WHERE applicationresourceid=138;
UPDATE tblfunctionassignment SET displayorder=8, comment='deprecated' WHERE applicationresourceid=206;

INSERT INTO tblfunctionassignment (applicationfunctiongroupid, applicationresourceid, displayorder, comment)
SELECT 30, ar.applicationresourceid, 5, '' FROM tblapplicationresources ar
WHERE ar.applicationresource='EXCEPTION_REPORT'
  AND NOT EXISTS (SELECT 1 FROM tblfunctionassignment fa WHERE fa.applicationresourceid=ar.applicationresourceid);

-- 6. Phân quyền: nhóm nào có quyền "Xử lý lại dữ liệu" (165) thì có quyền 2 chức năng mới
INSERT INTO tblemployeeactions (userid, groupid, actionid, applicationresourceid, comment)
SELECT ea.userid, ea.groupid, ea.actionid, ar.applicationresourceid, ea.comment
FROM tblemployeeactions ea
JOIN tblapplicationresources ar ON ar.applicationresource IN ('MONTHLY_TIMESHEET_SUMMARY','EXCEPTION_REPORT')
WHERE ea.applicationresourceid=165
  AND NOT EXISTS (SELECT 1 FROM tblemployeeactions x WHERE x.applicationresourceid=ar.applicationresourceid
                  AND x.groupid<=>ea.groupid AND x.userid<=>ea.userid);
