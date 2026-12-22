#!/usr/bin/env python3
"""Chạy migration 2026_timesheet_refactor (idempotent, MySQL 5.7). Cần kết nối MySQL trim."""
import os, re, sys
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
sys.path.insert(0, os.path.join(ROOT, ".agents/skills/trim/scripts"))
import trim_excel as T
q = T.run_mysql_query

# (table, column, definition)
COLUMNS = [
    ("tbluserworkhours", "attendance_symbol", "VARCHAR(10) NULL COMMENT 'Ký hiệu công: X, X/2, P, PN, L, KL, CT, W, ERR'"),
    ("tbluserworkhours", "error_flag", "VARCHAR(20) NULL COMMENT 'MISSING_IN, MISSING_OUT, WRONG_SHIFT'"),
    ("tbluserworkhours", "manual_edited", "TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'HR đã chỉnh tay'"),
]
for t, c, d in COLUMNS:
    n = q(f"SELECT COUNT(*) n FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='{t}' AND COLUMN_NAME='{c}'")[0]["n"]
    if int(n) == 0:
        q(f"ALTER TABLE `{t}` ADD COLUMN `{c}` {d}")
        print("added", t, c)

sql = open(os.path.join(os.path.dirname(os.path.abspath(__file__)), "2026_timesheet_refactor.sql"), encoding="utf8").read()
sql = re.sub(r"^--.*$", "", sql, flags=re.M)
for st in [s.strip() for s in sql.split(";\n") if s.strip().rstrip(";")]:
    q(st.rstrip(";"))
print("migration OK")
