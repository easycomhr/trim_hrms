<?php
/**
 * BẢNG CHẤM CÔNG THÁNG — xuất .xlsx theo đúng mẫu sheet "出勤明細表 BANG CHAM CONG "
 * (file mẫu: tmp/2026-11 VTM_BANG CHAM CONG BẢNG MỚI  - TĂNG CA_REVE4.xlsx), lấy các cột A..EV của mẫu,
 * BỎ các cột ẩn (B,C,D,E,G,H,I,J,DO,DP,DW,EA,EC,ED,EF..EK,EN,EO,EP).
 *
 * Ký hiệu ngày theo sheet "GHI CHÚ" của mẫu:
 *   N / N+h (hành chánh + tăng ca h giờ), T / T+h (ca đêm), CN / CNĐ (+h) (làm Chủ nhật), NL (+h) (làm ngày lễ),
 *   N-x/PN-y, N-x/PPN-y (làm nửa ngày + phép), N-4 (làm nửa ngày), PN / PN-4 (phép năm), PPN / PPN-4 (phép phụ nữ),
 *   PL (lễ hưởng lương), KL (không lương), PB (phép bệnh), PC / PT / PCL / T7 (nghỉ hưởng lương), CT (công tác).
 * Nguồn: tbluserworkhours.attendance_symbol (+ tblworkshifts.nightshift), tbluserleaves, tblovertimelist, tblholidays,
 *        tbl_monthly_timesheet_summary, tblusers, tbl_annual_by_month / annual_leaves, women_annual_leaves.
 * Tham số: month, year, departmentid (tùy chọn), employeeid (tùy chọn).
 * Logic cũ giữ ở ExportTableTimekeeper_Data_legacy.php.
 */
include_once('includes/session.inc');
include_once('includes/HRReportHelper.inc');

list($year, $month) = rpt_period();
$deptId = (int)rpt_req('departmentid');
$userId = rpt_req('employeeid');
$days = (int)date('t', strtotime(sprintf('%04d-%02d-01', $year, $month)));
$first = sprintf('%04d-%02d-01', $year, $month);
$last = sprintf('%04d-%02d-%02d', $year, $month, $days);

rpt_ensure_summary($year, $month, $deptId, $userId);
$rows = rpt_summary_rows($year, $month, $deptId, $userId);

/* ======================= Ánh xạ cột mẫu (A..EV, bỏ cột ẩn) -> cột xuất ======================= */
function tk_ci($l) { return PHPExcel_Cell::columnIndexFromString($l); }           // 1-based
function tk_cs($i) { return PHPExcel_Cell::stringFromColumnIndex($i - 1); }       // 1-based -> letter

$TK_TPL = array('A', 'F', 'K', 'L', 'M', 'N', 'O', 'P');
for ($i = tk_ci('Q'); $i <= tk_ci('DN'); $i++) $TK_TPL[] = tk_cs($i);              // Q..DN đều hiển thị
$TK_TPL = array_merge($TK_TPL, array('DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DX', 'DY', 'DZ', 'EB', 'EE', 'EL', 'EM', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV'));
$TK_MAP = array_flip($TK_TPL);                                                    // cột mẫu -> chỉ số 0-based cột xuất

/** Cột xuất tương ứng cột mẫu $tpl, dịch thêm $off cột trong mẫu (dùng cho lưới ngày). */
function tkc($tpl, $off = 0) {
    global $TK_MAP;
    $t = $off ? tk_cs(tk_ci($tpl) + $off) : $tpl;
    return rpt_col($TK_MAP[$t]);
}
/** Số hiển thị gọn: 2 -> "2", 1.5 -> "1.5" */
function tk_num($h) { return rtrim(rtrim(number_format((float)$h, 2, '.', ''), '0'), '.'); }

/** Loại phép (tblleavetypes) -> ký hiệu theo sheet GHI CHÚ */
function tk_leave_code($t) {
    switch ((int)$t) {
        case 1: case 5: case 14: return 'PN';
        case 20: return 'PPN';
        case 3: case 4: case 6: return 'KL';
        case 25: return 'PB';
        case 8: return 'CT';
        case 9: return 'PT';
        case 11: return 'PC';
        case 24: return 'T7';
        default: return 'PCL';
    }
}
/** Ký hiệu phép -> nhóm tổng hợp */
function tk_leave_bucket($lc) {
    $m = array('PN' => 'pn', 'PPN' => 'ppn', 'KL' => 'kl', 'PB' => 'pb', 'CT' => 'part', 'PT' => 'pcpt', 'PC' => 'pcpt', 'PCL' => 'pcpt', 'T7' => 't7');
    return isset($m[$lc]) ? $m[$lc] : 'pcpt';
}

/**
 * Quy đổi 1 ngày công hệ thống -> ký hiệu mẫu + số giờ + các nhóm tổng hợp.
 * Nhóm: hc (ngày HC đủ), part (ngày công lẻ), kl, pb, pl, pn, ppn, pcpt, t7 (ngày), cnh (giờ làm CN/lễ),
 *       ot (giờ TC ngày thường), meal (cơm TC ngày thường), mealcn (cơm làm CN/lễ).
 */
function tk_day($sym, $isHoliday, $isSunday, $night, $lvType, $lvHours, $otH) {
    $r = array('code' => '', 'hrs' => 0.0);
    foreach (array('hc', 'part', 'kl', 'pb', 'pl', 'pn', 'ppn', 'pcpt', 't7', 'cnh', 'ot', 'meal', 'mealcn') as $k) $r[$k] = 0.0;
    $sym = strtoupper(trim((string)$sym));
    if ($sym === 'ERR') $sym = 'KL';
    $ot = $otH > 0 ? round($otH, 2) : 0;
    $sfx = $ot > 0 ? '+' . tk_num($ot) : '';
    $normalOt = function (&$r) use ($ot, $isHoliday, $isSunday) {
        if (!$isHoliday && !$isSunday && $ot > 0) { $r['ot'] = $ot; $r['meal'] = $ot >= 1.5 ? 1 : 0; }
    };

    switch ($sym) {
        case 'X':
            $r['hrs'] = 8;
            if ($isHoliday) { $r['code'] = ($night ? 'NLĐ' : 'NL') . $sfx; $r['cnh'] = 8; $r['mealcn'] = 1; }
            elseif ($isSunday) { $r['code'] = ($night ? 'CNĐ' : 'CN') . $sfx; $r['cnh'] = 8; $r['mealcn'] = 1; }
            else { $r['code'] = ($night ? 'T' : 'N') . $sfx; $r['hc'] = 1; $normalOt($r); }
            break;
        case 'X/2':
            $lh = ($lvType !== null && $lvHours > 0 && $lvHours < 8) ? (float)$lvHours : 0;
            if ($lh <= 0) {                                   // làm nửa ngày, không có phép -> nửa ngày KL
                $r['code'] = 'N-4' . $sfx; $r['hrs'] = 4; $r['part'] = 0.5; $r['kl'] = 0.5;
            } else {                                          // làm (8-lh) giờ + phép lh giờ
                $lc = tk_leave_code($lvType); $wh = 8 - $lh; $b = tk_leave_bucket($lc);
                $r['code'] = 'N-' . tk_num($lh) . '/' . $lc . '-' . tk_num($wh) . ($sfx !== '' ? '/N' . $sfx : '');
                $r['part'] = $wh / 8;
                $r[$b] += $lh / 8;
                $r['hrs'] = $wh + (in_array($lc, array('KL', 'PB')) ? 0 : $lh);
            }
            $normalOt($r);
            break;
        case 'P': case 'PN':
            $lc = $sym === 'P' ? 'PN' : 'PPN';
            $r['code'] = $lc; $r['hrs'] = 8; $r[strtolower($lc)] = 1;
            break;
        case 'P/2': case 'PN/2':
            $lc = $sym === 'P/2' ? 'PN' : 'PPN';
            $lh = ($lvHours > 0 && $lvHours < 8) ? (float)$lvHours : 4;
            $r['code'] = $lc . '-' . tk_num(8 - $lh); $r['hrs'] = $lh; $r[strtolower($lc)] = $lh / 8;
            $r['kl'] = (8 - $lh) / 8;                         // phần còn lại không đi làm -> không lương
            break;
        case 'KL':
            if ((int)$lvType === 25) { $r['code'] = 'PB'; $r['pb'] = 1; }
            else { $r['code'] = 'KL'; $r['kl'] = 1; }
            break;
        case 'CT':
            $r['code'] = 'CT' . $sfx; $r['hrs'] = 8; $r['hc'] = 1; $normalOt($r);
            break;
        case 'NP':
            $lc = tk_leave_code($lvType);
            if (in_array($lc, array('PN', 'PPN', 'KL', 'PB', 'CT'))) $lc = 'PCL';
            $r['code'] = $lc; $r['hrs'] = 8; $r[tk_leave_bucket($lc)] = 1;
            break;
        case 'L':
            $r['code'] = 'PL'; $r['hrs'] = 8; $r['pl'] = 1;
            break;
        case 'W': case '':
            break;
        default:
            $r['code'] = $sym;
    }
    return $r;
}

/* ======================= Dữ liệu ======================= */
$uids = array();
foreach ($rows as $it) $uids[] = "'" . DB_escape_string($it['userid']) . "'";
$uidIn = $uids ? implode(',', $uids) : "''";

$holidays = array();
$r = DB_query("SELECT DAY(holidaydate) d FROM tblholidays WHERE holidaydate BETWEEN '$first' AND '$last'", $db);
while ($x = DB_fetch_assoc($r)) $holidays[(int)$x['d']] = true;

// Ký hiệu công + ca đêm theo ngày
$grid = array();
$r = DB_query("SELECT uwh.userid, DAY(uwh.dateworked) d, uwh.attendance_symbol sym, uwh.error_flag err,
                      (ws.nightshift = 1 AND ws.workend < ws.workstart) AS nightshift
               FROM tbluserworkhours uwh
               LEFT JOIN tblworkshifts ws ON ws.shiftid = COALESCE(NULLIF(getShiftKey(uwh.userid, uwh.dateworked), -1000), uwh.shiftid)
               WHERE uwh.dateworked BETWEEN '$first' AND '$last' AND uwh.userid IN ($uidIn)", $db);
while ($x = DB_fetch_assoc($r)) $grid[$x['userid']][(int)$x['d']] = $x;

// Phép theo ngày (loại chiếm nhiều giờ nhất + tổng giờ)
$leaves = array();
$r = DB_query("SELECT userid, DAY(leavedate) d, leavetypeid, SUM(leaveamount) amt FROM tbluserleaves
               WHERE leavedate BETWEEN '$first' AND '$last' AND (approved=1 OR approved IS NULL) AND userid IN ($uidIn)
               GROUP BY userid, leavedate, leavetypeid", $db);
while ($x = DB_fetch_assoc($r)) {
    $u = $x['userid']; $d = (int)$x['d']; $a = (float)$x['amt'];
    if (!isset($leaves[$u][$d])) $leaves[$u][$d] = array('type' => (int)$x['leavetypeid'], 'max' => $a, 'hours' => 0.0);
    elseif ($a > $leaves[$u][$d]['max']) { $leaves[$u][$d]['type'] = (int)$x['leavetypeid']; $leaves[$u][$d]['max'] = $a; }
    $leaves[$u][$d]['hours'] += $a;
}

// Giờ tăng ca theo ngày (cùng nguồn với tổng hợp công)
$otDay = array();
$r = DB_query("SELECT otl.userid, DAY(otl.otdate) d, SUM(otl.mins) mins FROM (
                 SELECT userid, otdate, overtimeearlytypeid typeid, overtimeearly mins FROM tblovertimelist WHERE overtimeearly>0 AND otdate BETWEEN '$first' AND '$last'
                 UNION ALL
                 SELECT userid, otdate, overtimelatetypeid typeid, overtimelate mins FROM tblovertimelist WHERE overtimelate>0 AND otdate BETWEEN '$first' AND '$last'
               ) otl JOIN tblovertime ot ON ot.overtimeid=otl.typeid
               WHERE otl.userid IN ($uidIn) GROUP BY otl.userid, otl.otdate", $db);
while ($x = DB_fetch_assoc($r)) $otDay[$x['userid']][(int)$x['d']] = (float)$x['mins'] / 60.0;

// Thông tin NV bổ sung
$info = array();
$r = DB_query("SELECT userid, taxcode, insurancenumber, bankaccountnumber, terminatedate FROM tblusers WHERE userid IN ($uidIn)", $db);
while ($x = DB_fetch_assoc($r)) $info[$x['userid']] = $x;

// Phép năm còn lại cuối tháng (ưu tiên chốt tháng), phép phụ nữ còn lại (giờ)
$annual = array();
$r = DB_query("SELECT userid, remain FROM annual_leaves WHERE of_year=" . (int)$year . " AND userid IN ($uidIn) ORDER BY id", $db);
while ($x = DB_fetch_assoc($r)) $annual[$x['userid']] = (float)$x['remain'];
$r = DB_query("SELECT userid, end_annual FROM tbl_annual_by_month WHERE month=" . (int)$month . " AND year=" . (int)$year . " AND userid IN ($uidIn) ORDER BY id", $db);
while ($x = DB_fetch_assoc($r)) $annual[$x['userid']] = (float)$x['end_annual'];
$women = array();
$r = DB_query("SELECT userid, remain FROM women_annual_leaves WHERE of_year=" . (int)$year . " AND userid IN ($uidIn) ORDER BY id", $db);
while ($x = DB_fetch_assoc($r)) $women[$x['userid']] = (float)$x['remain'];

/* ======================= Workbook & style ======================= */
$xl = rpt_new_workbook('Bảng chấm công');
$ws = $xl->getActiveSheet();
$ws->setTitle('BANG CHAM CONG');
$ws->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(13);

$C_HEAD = 'FCD5B4';   // Orange, Accent 6, Lighter 60% (header mẫu)
$C_HEAD2 = 'EBF1DE';  // Olive, Accent 3, Lighter 80% (khối giờ công)
$C_SUN = 'FDE9D9';    // cột Chủ nhật
$C_SUNH = 'F2DCDB';   // tiêu đề Chủ nhật
$C_MARK = 'D7E4BD';   // ký hiệu khác N / giờ < 8
$F1 = '_(* #,##0.0_);_(* \(#,##0.0\);_(* "-"??_);_(@_)';
$F2 = '_(* #,##0.00_);_(* \(#,##0.00\);_(* "-"??_);_(@_)';
$F3 = '_(* #,##0.000_);_(* \(#,##0.000\);_(* "-"??_);_(@_)';
$F4 = '_(* #,##0.0000_);_(* \(#,##0.0000\);_(* "-"??_);_(@_)';

$lastCol = tkc('EV');
$lastColIdx = $TK_MAP['EV'];
$al = function ($range, $h = PHPExcel_Style_Alignment::HORIZONTAL_CENTER, $wrap = false) use ($ws) {
    $ws->getStyle($range)->getAlignment()->setHorizontal($h)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)->setWrapText($wrap);
};
$fill = function ($range, $rgb) use ($ws) { rpt_style_fill($ws, $range, $rgb); };
$merge = function ($c1, $r1, $c2, $r2, $val = null) use ($ws) {
    if ($c1 . $r1 !== $c2 . $r2) $ws->mergeCells("{$c1}{$r1}:{$c2}{$r2}");
    if ($val !== null) $ws->setCellValue("{$c1}{$r1}", $val);
};

// Độ rộng cột theo mẫu
$widths = array('A' => 5, 'F' => 26.86, 'K' => 14, 'L' => 28.57, 'M' => 17.86, 'N' => 16.71, 'O' => 17.57, 'P' => 7.14,
    'AV' => 8.71, 'AW' => 6.14, 'CC' => 10.43, 'CD' => 9.86, 'CE' => 8, 'DK' => 9.43, 'DL' => 13.86, 'DM' => 14, 'DN' => 12.57,
    'DQ' => 9.43, 'DR' => 12.29, 'DS' => 14.71, 'DT' => 11.71, 'DU' => 11.86, 'DV' => 12, 'DX' => 11, 'DY' => 14, 'DZ' => 15.86,
    'EB' => 14, 'EE' => 11.86, 'EL' => 13.57, 'EM' => 13.57, 'EQ' => 14.14, 'ER' => 12.86, 'ES' => 14, 'ET' => 14.43, 'EU' => 15.57, 'EV' => 17.86);
for ($d = 0; $d < 31; $d++) {
    $widths[tk_cs(tk_ci('Q') + $d)] = 8.71;
    $widths[tk_cs(tk_ci('AX') + $d)] = 6.57;
    $widths[tk_cs(tk_ci('CF') + $d)] = 7.71;
}
foreach ($widths as $tpl => $w) $ws->getColumnDimension(tkc($tpl))->setWidth($w);

// Chiều cao dòng theo mẫu
foreach (array(1 => 25.5, 2 => 25.5, 3 => 25.5, 4 => 34.5, 5 => 15.75, 6 => 34.5, 7 => 16.5, 8 => 16.5, 9 => 115.5, 10 => 82.5, 11 => 16.5, 12 => 22.5, 13 => 22.5, 14 => 22.5) as $rr => $h)
    $ws->getRowDimension($rr)->setRowHeight($h);

/* ---- Tiêu đề công ty & bảng ---- */
$ws->setCellValue(tkc('F') . '1', 'CÔNG TY TNHH VIỆT NAM  TRIM MANUFACTURING');
$ws->setCellValue(tkc('F') . '2', 'MST: 3702957067');
$ws->getStyle(tkc('F') . '1:' . tkc('F') . '2')->getFont()->setBold(true)->setSize(20);

$merge('A', 4, tkc('EU'), 4, sprintf('BẢNG CHẤM CÔNG THÁNG %d NĂM %d', $month, $year));
$ws->getStyle('A4')->getFont()->setBold(true)->setSize(28);
$al('A4');

// "THÁNG .. NĂM .." phía trên 3 khối ngày
foreach (array(array('AB', 'AC', 'AE', 'AG', 'AH', 'AI', 'AJ'), array('BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP'), array('CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX')) as $g) {
    $merge(tkc($g[0]), 5, tkc($g[1]), 5, 'THÁNG');
    $ws->setCellValue(tkc($g[2]) . '5', $month);
    $merge(tkc($g[3]), 5, tkc($g[4]), 5, 'NĂM');
    $merge(tkc($g[5]), 5, tkc($g[6]), 5, $year);
    $rg = tkc($g[0]) . '5:' . tkc($g[6]) . '5';
    $ws->getStyle($rg)->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('0000FF');
    $al($rg);
}

/* ---- Header 4 tầng (dòng 7..10) ---- */
$H1 = 7; $H4 = 10; $NUMROW = 11; $TOTROW = 13; $R0 = 15;
$hdrRange = "A{$H1}:{$lastCol}{$H4}";
$st = $ws->getStyle($hdrRange);
$st->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('0000FF');
$st->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER)->setWrapText(true);
$fill($hdrRange, $C_HEAD);
$fill(tkc('AX') . "{$H1}:" . tkc('CC') . $H4, $C_HEAD2);
// cột trống phân cách
foreach (array('AW', 'CE') as $sp) { $ws->getStyle(tkc($sp) . "{$H1}:" . tkc($sp) . $H4)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_NONE); }

foreach (array(
    'A' => "順番\nSTT", 'F' => "氏名\nHỌ VÀ TÊN", 'K' => "部署\nBỘ PHẬN", 'L' => 'CHỨC VỤ',
    'M' => 'MST TNCN', 'N' => 'SỐ BHXH', 'O' => "SỐ \nTÀI KHOẢN\nNH",
    'CD' => 'CHECK', 'DL' => 'CHECK',
    'EQ' => "休暇残\nPHÉP NĂM CÒN LẠI CUỐI T $month",
    'ER' => "女性休暇残\nNGÀY PHÉP PPN CÒN LẠI CUỐI\n T $month",
    'ES' => "女性休暇の残り時間\nGIỜ PHÉP PPN CÒN LẠI CUỐI THÁNG $month",
    'ET' => "皆勤\nCHUYÊN CẦN ", 'EU' => "サイン\nKÍ TÊN ", 'EV' => "備考\nGHI CHÚ ",
) as $tpl => $t) $merge(tkc($tpl), $H1, tkc($tpl), $H4, $t);

$ws->setCellValue(tkc('P') . '8', 'Thứ');
$ws->setCellValue(tkc('P') . '9', 'Ngày');

$periodTitle = sprintf('BẢNG CHI TIẾT CÔNG THÁNG TỪ %s ĐẾN %s', date('d/m/Y', strtotime($first)), date('d/m/Y', strtotime($last)));
$wkdays = array('CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7');
$dow = array();
for ($d = 1; $d <= $days; $d++) $dow[$d] = (int)date('w', strtotime(sprintf('%04d-%02d-%02d', $year, $month, $d)));

foreach (array(array('Q', 'AV', 'AV'), array('AX', 'CC', 'CC'), array('CF', 'DK', 'DK')) as $blk) {
    list($bS, $bE, $bTC) = $blk;
    $merge(tkc($bS), $H1, tkc($bE), $H1, $periodTitle);
    for ($d = 1; $d <= 31; $d++) {
        $c = tkc($bS, $d - 1);
        if ($d > $days) continue;
        $ws->setCellValue("{$c}8", $wkdays[$dow[$d]]);
        $ws->setCellValue("{$c}9", $d);
        $ws->setCellValue("{$c}10", 'HC');
        if ($dow[$d] == 0) $fill("{$c}8:{$c}10", $C_SUNH);
    }
    $ws->setCellValue(tkc($bTC) . '8', 'TC');
    $ws->getStyle(tkc($bS) . "8:" . tkc($bE) . "10")->getAlignment()->setWrapText(false);
}

// Khối TỔNG NGÀY CÔNG (DM..EB của mẫu)
$merge(tkc('DM'), $H1, tkc('EB'), $H1, "総勤務日数\nTỔNG NGÀY CÔNG");
$merge(tkc('DM'), 8, tkc('DM'), 10, ' TRONG THÁNG');
$merge(tkc('DN'), 8, tkc('DR'), 8, "休暇消化\nNGHỈ KHÔNG HƯỞNG  LƯƠNG");
$merge(tkc('DS'), 8, tkc('DX'), 8, "有給休暇\nNGÀY NGHỈ HƯỞNG LƯƠNG");
$merge(tkc('DY'), 8, tkc('EB'), 8, "実勤務日数\nNGÀY CÔNG THỰC TẾ");
$merge(tkc('EE'), 8, tkc('EE'), 9, "残業時間\nTĂNG CA NGÀY THƯỜNG 150%");
$merge(tkc('EL'), $H1, tkc('EM'), $H1, 'PHẦN CƠM');
$merge(tkc('EL'), 8, tkc('EL'), 10, "残業食\n合計\nTỔNG \nPHẦN\nCƠM TĂNG CA");
$merge(tkc('EM'), 8, tkc('EM'), 10, "CƠM \nTĂNG CA");
foreach (array(
    'DN' => array("私用\nVIỆC CÁ NHÂN\n/NGHỈ VIỆC", 'KL'), 'DQ' => array('病気休暇PHÉP BỆNH', 'PB'), 'DR' => array("合計\nTỔNG", 'KL+TS+PB'),
    'DS' => array('PHÉP LỄ HƯỞNG LƯƠNG', 'PL'), 'DT' => array("有給休暇\nPHÉP NĂM", 'PN'), 'DU' => array("\n女性休暇\nPHÉP PHỤ NỮ", 'PPN'),
    'DV' => array('PC/PT HƯỞNG LƯƠNG', 'PC/PT'), 'DX' => array("合計\nTỔNG", "PL+PN/PPN\n+PC/PT+T7"),
    'DY' => array('HC', 'N/N1/N2'), 'DZ' => array("８時間未満\nDƯỚI 8H", 'N/N1/N2-'), 'EB' => array("合計\nTỔNG", 'N/N1/N2/N3/T'),
    'EE' => array(null, 'N/N1/N2'),
) as $tpl => $t) {
    if ($t[0] !== null) $ws->setCellValue(tkc($tpl) . '9', $t[0]);
    $ws->setCellValue(tkc($tpl) . '10', $t[1]);
}

// Dòng đánh số cột
for ($i = 0; $i <= $lastColIdx; $i++) $ws->setCellValueByColumnAndRow($i, $NUMROW, $i + 1);
$ws->getStyle("A{$NUMROW}:{$lastCol}{$NUMROW}")->getFont()->setSize(9)->setItalic(true);
$al("A{$NUMROW}:{$lastCol}{$NUMROW}");

/* ======================= Dòng dữ liệu ======================= */
$sumKeys = array('CC', 'CD', 'DK', 'DL', 'DM', 'DN', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DX', 'DY', 'DZ', 'EB', 'EE', 'EL', 'EM', 'EQ', 'ER', 'ES');
$tot = array_fill_keys($sumKeys, 0.0);
$dayCnt = array_fill(1, 31, 0);
$markCells = array(); $sunCols = array();
for ($d = 1; $d <= $days; $d++) if ($dow[$d] == 0) { $sunCols[] = tkc('Q', $d - 1); $sunCols[] = tkc('AX', $d - 1); $sunCols[] = tkc('CF', $d - 1); }

$row = $R0; $stt = 1;
foreach ($rows as $it) {
    $uid = $it['userid'];
    $inf = isset($info[$uid]) ? $info[$uid] : array();
    $ws->setCellValue("A$row", $stt++);
    $ws->setCellValue(tkc('F') . $row, $it['realname']);
    $ws->setCellValue(tkc('K') . $row, $it['departmentname']);
    $ws->setCellValue(tkc('L') . $row, $it['position']);
    foreach (array('M' => 'taxcode', 'N' => 'insurancenumber', 'O' => 'bankaccountnumber') as $tpl => $f) {
        if (!empty($inf[$f])) $ws->setCellValueExplicit(tkc($tpl) . $row, $inf[$f], PHPExcel_Cell_DataType::TYPE_STRING);
    }

    $termDate = (!empty($inf['terminatedate']) && strpos($inf['terminatedate'], '0000-00-00') !== 0) ? $inf['terminatedate'] : '';
    $acc = array('hrs' => 0.0, 'flag' => 0);
    foreach (array('hc', 'part', 'kl', 'pb', 'pl', 'pn', 'ppn', 'pcpt', 't7', 'cnh', 'ot', 'meal', 'mealcn') as $k) $acc[$k] = 0.0;
    for ($d = 1; $d <= $days; $d++) {
        $curDate = sprintf('%04d-%02d-%02d', $year, $month, $d);
        $isTerminatedDay = ($termDate !== '' && $curDate >= $termDate);
        $g = isset($grid[$uid][$d]) ? $grid[$uid][$d] : null;
        $lv = isset($leaves[$uid][$d]) ? $leaves[$uid][$d] : null;
        $x = $isTerminatedDay
            ? tk_day('', false, $dow[$d] == 0, false, null, 0, 0)
            : tk_day(
                $g ? $g['sym'] : '', isset($holidays[$d]), $dow[$d] == 0, $g && (int)$g['nightshift'] === 1,
                $lv ? $lv['type'] : null, $lv ? $lv['hours'] : 0, isset($otDay[$uid][$d]) ? $otDay[$uid][$d] : 0
            );
        $cCode = tkc('Q', $d - 1); $cHrs = tkc('AX', $d - 1); $cFlg = tkc('CF', $d - 1);
        if ($x['code'] !== '') {
            $ws->setCellValueExplicit("$cCode$row", $x['code'], PHPExcel_Cell_DataType::TYPE_STRING);
            if ($x['code'] !== 'N') $markCells[] = "$cCode$row";
        }
        $flag = $x['hrs'] >= 4 ? 1 : 0;
        $ws->setCellValue("$cHrs$row", $x['hrs']);
        $ws->setCellValue("$cFlg$row", $flag);
        if ($x['hrs'] < 8 && $dow[$d] != 0) $markCells[] = "$cHrs$row";
        $dayCnt[$d] += $flag;
        $acc['hrs'] += $x['hrs']; $acc['flag'] += $flag;
        foreach ($acc as $k => $v) if ($k !== 'hrs' && $k !== 'flag') $acc[$k] += $x[$k];
    }

    $dx = $acc['pl'] + $acc['pn'] + $acc['ppn'] + $acc['pcpt'] + $acc['t7'];
    $eb = $acc['hc'] + $acc['part'];
    $dm = $dx + $eb;
    $cc = $acc['hrs'] / 8;
    $chk = round($dm - $cc + $acc['cnh'] / 8, 4);
    $wRemain = isset($women[$uid]) ? $women[$uid] : 0;
    $vals = array(
        'CC' => $cc, 'CD' => $chk, 'DK' => $acc['flag'], 'DL' => $chk, 'DM' => $dm,
        'DN' => $acc['kl'], 'DQ' => $acc['pb'], 'DR' => $acc['kl'] + $acc['pb'],
        'DS' => $acc['pl'], 'DT' => $acc['pn'], 'DU' => $acc['ppn'], 'DV' => $acc['pcpt'], 'DX' => $dx,
        'DY' => $acc['hc'], 'DZ' => $acc['part'], 'EB' => $eb,
        'EE' => $acc['ot'], 'EL' => $acc['meal'] + $acc['mealcn'], 'EM' => $acc['meal'],
        'EQ' => isset($annual[$uid]) ? $annual[$uid] : 0, 'ER' => round($wRemain / TS_FULL_DAY_HOURS, 2), 'ES' => $wRemain,
    );
    foreach ($vals as $tpl => $v) { $ws->setCellValue(tkc($tpl) . $row, $v); $tot[$tpl] += $v; }

    // Chuyên cần: không nghỉ KL/PB (ngày lỗi quẹt thẻ đã là KL), không đi trễ/về sớm
    if ($acc['kl'] == 0 && $acc['pb'] == 0 && (int)$it['total_late_count'] == 0 && (int)$it['total_early_minutes'] == 0)
        $ws->setCellValue(tkc('ET') . $row, '✔');
    $ws->getRowDimension($row)->setRowHeight(34.5);
    $row++;
}
$lastDataRow = max($R0, $row - 1);

/* ---- Dòng Tổng (dòng 13 như mẫu) ---- */
$ws->setCellValue("A$TOTROW", 'Tổng: ');
foreach ($tot as $tpl => $v) $ws->setCellValue(tkc($tpl) . $TOTROW, $v);
for ($d = 1; $d <= $days; $d++) $ws->setCellValue(tkc('CF', $d - 1) . $TOTROW, $dayCnt[$d]);
$fill("A{$TOTROW}:{$lastCol}{$TOTROW}", $C_HEAD);
foreach (array('AW', 'CE') as $sp) $ws->getStyle(tkc($sp) . $TOTROW)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_NONE);
$ws->getStyle("A{$TOTROW}:{$lastCol}{$TOTROW}")->getFont()->setBold(true);

/* ---- Style thân bảng ---- */
$border = function ($range) use ($ws) {
    $ws->getStyle($range)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN)->getColor()->setRGB('000000');
};
$border("A{$H1}:{$lastCol}{$NUMROW}");
$border("A{$TOTROW}:{$lastCol}{$TOTROW}");
$border("A{$R0}:{$lastCol}{$lastDataRow}");
foreach (array('AW', 'CE') as $sp) {               // cột phân cách không kẻ khung như mẫu
    $ws->getStyle(tkc($sp) . "{$H1}:" . tkc($sp) . $lastDataRow)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
}

$body = "A{$R0}:{$lastCol}{$lastDataRow}";
$al($body);
$ws->getStyle(tkc('F') . "{$R0}:" . tkc('F') . $lastDataRow)->getFont()->setBold(true);
$ws->getStyle(tkc('F') . "{$R0}:" . tkc('L') . $lastDataRow)->getAlignment()->setWrapText(true);
$al(tkc('F') . "{$R0}:" . tkc('F') . $lastDataRow, PHPExcel_Style_Alignment::HORIZONTAL_LEFT, true);
$ws->getStyle(tkc('K') . "{$R0}:" . tkc('O') . $lastDataRow)->getFont()->setBold(true);
$ws->getStyle(tkc('Q') . "{$R0}:" . tkc('AV') . $lastDataRow)->getAlignment()->setShrinkToFit(true);
$ws->getStyle(tkc('Q') . "{$R0}:" . tkc('AV') . $lastDataRow)->getFont()->getColor()->setRGB('FF0000');
$ws->getStyle(tkc('CD') . "{$TOTROW}:" . tkc('CD') . $lastDataRow)->getFont()->setBold(true);
$ws->getStyle(tkc('DL') . "{$TOTROW}:" . tkc('EV') . $lastDataRow)->getFont()->setBold(true);
$ws->getStyle(tkc('EV') . "{$R0}:" . tkc('EV') . $lastDataRow)->getFont()->setSize(8);
$al(tkc('EV') . "{$R0}:" . tkc('EV') . $lastDataRow, PHPExcel_Style_Alignment::HORIZONTAL_LEFT, true);

// Định dạng số theo mẫu
$fmt = function ($tplFrom, $tplTo, $code) use ($ws, $TOTROW, $lastDataRow) {
    $ws->getStyle(tkc($tplFrom) . "{$TOTROW}:" . tkc($tplTo) . $lastDataRow)->getNumberFormat()->setFormatCode($code);
};
$fmt('AX', 'CC', $F1); $fmt('CD', 'CD', $F1); $fmt('CF', 'DL', $F1);
$fmt('DM', 'DN', $F4); $fmt('DQ', 'DX', $F2); $fmt('DY', 'EB', $F3); $fmt('EE', 'EE', $F2);
$fmt('EL', 'EM', $F1); $fmt('EQ', 'ES', $F2);

// Tô màu như định dạng có điều kiện của mẫu: CN, ký hiệu khác "N", giờ < 8
foreach ($sunCols as $c) $fill("{$c}{$R0}:{$c}{$lastDataRow}", $C_SUN);
foreach ($markCells as $mc) $fill($mc, $C_MARK);

/* ---- Chữ ký ---- */
$sg = $lastDataRow + 3;
$ws->setCellValue(tkc('F') . $sg, 'Người lập ');
$ws->setCellValue(tkc('ER') . $sg, 'Tổng giám đốc');
$ws->setCellValue(tkc('F') . ($sg + 8), 'ĐẶNG THỊ NHÀNG ');
$ws->setCellValue(tkc('ER') . ($sg + 8), 'TANIMOTO   HIROSHI');
foreach (array($sg, $sg + 8) as $rr) {
    $ws->getStyle(tkc('F') . $rr)->getFont()->setBold(true);
    $ws->getStyle(tkc('ER') . $rr)->getFont()->setBold(true);
    $al(tkc('F') . $rr); $al(tkc('ER') . $rr);
}
$ws->getRowDimension($sg)->setRowHeight(27);

$ws->freezePane(tkc('Q') . $R0);
rpt_setup_print($ws, $NUMROW, PHPExcel_Worksheet_PageSetup::PAPERSIZE_A3);
$ws->setShowGridLines(false);
$ws->getSheetView()->setZoomScale(70);

rpt_output($xl, sprintf('BANG_CHAM_CONG_%02d_%d.xlsx', $month, $year));
