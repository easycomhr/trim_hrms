#!/usr/bin/env python3
"""Import dữ liệu quẹt thẻ thô từ tmp/sample_files/cham cong.xlsx vào tbltimerecorderlog (MySQL trim).

Mapping: cột A (Mã, vd '00003') -> tblusers.employeecardid (=3) -> userid.
Lần quẹt thứ 1 = direction 1 (vào), thứ 2 = 2 (ra), 3 = 1, ... (xen kẽ).
Chạy lại an toàn: xóa log của các user/ngày trong file trước khi insert.
"""
import sys, os, datetime
import openpyxl

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.insert(0, os.path.join(ROOT, ".agents/skills/trim/scripts"))
import trim_excel as T

XLSX = os.path.join(ROOT, "tmp/sample_files/cham cong.xlsx")
q = T.run_mysql_query

users = {}
for r in q("SELECT userid, employeecardid FROM tblusers WHERE employeecardid IS NOT NULL"):
    users[str(r["employeecardid"]).strip()] = r["userid"]

ws = openpyxl.load_workbook(XLSX, data_only=True).active
rows, missing = [], set()
for r in ws.iter_rows(min_row=2, values_only=True):
    code, name, d = r[0], r[1], r[2]
    if not code or not d:
        continue
    uid = users.get(str(int(code)))
    if not uid:
        missing.add((code, name)); continue
    d = d.date() if isinstance(d, datetime.datetime) else d
    punches = sorted(c for c in r[4:] if isinstance(c, datetime.time))
    for i, t in enumerate(punches):
        rows.append((uid, str(int(code)), d.isoformat(), f"{d.isoformat()} {t.strftime('%H:%M:%S')}", 1 if i % 2 == 0 else 2))

print(f"Punch: {len(rows)}; NV không map được: {sorted(missing)}")
if not rows:
    sys.exit(0)

keys = sorted({(u, d) for u, _, d, _, _ in rows})
dates = sorted({d for _, _, d, _, _ in rows})
uids = sorted({u for u, *_ in rows})
q("DELETE FROM tbltimerecorderlog WHERE ondate BETWEEN '%s' AND '%s' AND userid IN (%s)"
  % (dates[0], dates[-1], ",".join(f"'{u}'" for u in uids)))
for i in range(0, len(rows), 200):
    vals = ",".join(f"('{u}','{c}','{d}','{dt}',{di})" for u, c, d, dt, di in rows[i:i+200])
    q("INSERT INTO tbltimerecorderlog(userid,employeecardid,ondate,atdatetime,direction) VALUES " + vals)
print("Total in DB:", q("SELECT COUNT(*) c FROM tbltimerecorderlog")[0]["c"])
