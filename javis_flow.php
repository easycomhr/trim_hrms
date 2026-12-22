<?php
/**
 * SƠ ĐỒ QUY TRÌNH HOẠT ĐỘNG TỔNG QUAN HỆ THỐNG NHÂN SỰ - TIỀN LƯƠNG (TRIM HRMS)
 * Dành cho Khách hàng & Người dùng: Từ lúc Người Lao Động quét vân tay -> Chấm công -> Nghỉ phép -> Khoản cộng/trừ -> Tính lương -> Xuất bảng lương
 */
header('Content-Type: text/html; charset=utf-8');

// Kết nối DB (an toàn, không báo lỗi nếu offline) để lấy chính xác đường dẫn Menu tiếng Việt từ hệ thống
$menuMap = array();
$langMap = array();

if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}
if (function_exists('mysqli_connect')) {
    @include_once __DIR__ . '/config.php';
    $h = isset($host) ? $host : '127.0.0.1';
    $u = isset($dbuser) ? $dbuser : 'root';
    $p = isset($dbpassword) ? $dbpassword : '';
    $port = isset($dbport) ? (int)$dbport : 3308;
    $dbName = isset($DefaultCompany) ? $DefaultCompany : 'trim';

    $conn = @mysqli_connect($h, $u, $p, $dbName, $port);
    if ($conn) {
        @mysqli_set_charset($conn, 'utf8');
        @mysqli_query($conn, "SET NAMES 'utf8'");

        // Đọc bảng dịch ngôn ngữ tiếng Việt
        $resLang = @mysqli_query($conn, "SELECT languagetranslatecode, vn FROM tbllanguagetranslate");
        if ($resLang) {
            while ($r = mysqli_fetch_assoc($resLang)) {
                $langMap[trim($r['languagetranslatecode'])] = trim($r['vn']);
            }
            mysqli_free_result($resLang);
        }

        // Đọc cấu trúc cây Menu: Module > Nhóm chức năng > Màn hình
        $sqlMenu = "
            SELECT ar.filename,
                   lt_mod.vn AS mod_vn,
                   lt_grp.vn AS grp_vn,
                   lt_res.vn AS res_vn
            FROM tblfunctionassignment fa
            INNER JOIN tblapplicationresources ar ON fa.applicationresourceid = ar.applicationresourceid
            INNER JOIN tblapplicationfunctiongroups afg ON fa.applicationfunctiongroupid = afg.applicationfunctiongroupid
            INNER JOIN tblapplicationmodules am ON afg.applicationmoduleid = am.applicationmoduleid
            LEFT JOIN tbllanguagetranslate lt_mod ON am.applicationmodule = lt_mod.languagetranslatecode
            LEFT JOIN tbllanguagetranslate lt_grp ON afg.applicationfunctiongroup = lt_grp.languagetranslatecode
            LEFT JOIN tbllanguagetranslate lt_res ON ar.applicationresource = lt_res.languagetranslatecode
            WHERE am.hidden = 0
            ORDER BY am.displayorder, afg.displayorder, fa.displayorder
        ";
        $resMenu = @mysqli_query($conn, $sqlMenu);
        if ($resMenu) {
            while ($row = mysqli_fetch_assoc($resMenu)) {
                $fn = trim($row['filename']);
                if ($fn !== '' && !isset($menuMap[$fn])) {
                    $menuMap[$fn] = array(
                        'mod' => trim((string)$row['mod_vn']),
                        'grp' => trim((string)$row['grp_vn']),
                        'res' => trim((string)$row['res_vn']),
                    );
                }
            }
            mysqli_free_result($resMenu);
        }
        @mysqli_close($conn);
    }
}

/**
 * Hàm trả về đường dẫn Menu chuẩn trên giao diện (VD: Cài đặt > Cài đặt các tham số > Tháng tính lương)
 */
function getMenuPath($filename, $subTabCodeOrText = '', $fallbackPath = '') {
    global $menuMap, $langMap;

    $subTabText = '';
    if ($subTabCodeOrText !== '') {
        $subTabText = isset($langMap[$subTabCodeOrText]) && $langMap[$subTabCodeOrText] !== ''
            ? $langMap[$subTabCodeOrText]
            : $subTabCodeOrText;
    }

    if (isset($menuMap[$filename])) {
        $rawParts = array(
            $menuMap[$filename]['mod'],
            $menuMap[$filename]['grp'],
            $menuMap[$filename]['res'],
            $subTabText
        );
        $cleanParts = array();
        foreach ($rawParts as $part) {
            $part = trim($part);
            if ($part === '') continue;
            // Không lặp lại nếu tên Nhóm chức năng trùng với tên Module (VD: Cài đặt > Cài đặt)
            if (count($cleanParts) > 0 && mb_strtolower($cleanParts[count($cleanParts) - 1], 'UTF-8') === mb_strtolower($part, 'UTF-8')) {
                continue;
            }
            $cleanParts[] = $part;
        }
        if (!empty($cleanParts)) {
            return implode(' > ', $cleanParts);
        }
    }

    return $fallbackPath;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quy Trình Hoạt Động Tổng Quan Hệ Thống Chấm Công - Tính Lương (TRIM HRMS)</title>
    <style>
        :root {
            --bg-body: #0b0f17;
            --bg-card: #131b2e;
            --bg-panel: #0f1626;
            --border-color: #26334d;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --accent-emerald: #10b981;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-amber: #f59e0b;
            --accent-rose: #f43f5e;
            --accent-cyan: #06b6d4;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Inter, sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Top Navigation Header */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(11, 15, 23, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            font-weight: 800;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        }
        .brand-title h1 {
            font-size: 17.5px;
            font-weight: 700;
            color: #f8fafc;
        }
        .brand-title p {
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .search-box {
            position: relative;
            width: 280px;
        }
        .search-box input {
            width: 100%;
            background: #161f33;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 8px 14px 8px 34px;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-box input:focus {
            border-color: var(--accent-emerald);
        }
        .search-box .search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: var(--text-muted);
        }
        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--border-color);
            background: #161f33;
            color: var(--text-main);
            cursor: pointer;
            transition: all 0.18s;
        }
        .btn-nav:hover {
            border-color: var(--accent-emerald);
            color: #fff;
            background: #1e293b;
        }

        /* Main Container */
        .container {
            max-width: 1680px;
            margin: 0 auto;
            padding: 24px 28px 64px;
        }

        /* Master End-to-End Pipeline Banner */
        .pipeline-hero {
            background: linear-gradient(180deg, #131b2e 0%, #0f1626 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 24px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
        }
        .pipeline-hero-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .pipeline-hero-header h2 {
            font-size: 16px;
            font-weight: 700;
            color: #f8fafc;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Interactive Stepper */
        .master-stepper {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            position: relative;
        }
        @media (max-width: 1360px) {
            .master-stepper { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 820px) {
            .master-stepper { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .master-stepper { grid-template-columns: 1fr; }
        }
        .step-pill {
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 15px 16px;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }
        .step-pill::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--step-color, var(--accent-emerald));
        }
        .step-pill:hover, .step-pill.active {
            background: rgba(255, 255, 255, 0.06);
            border-color: var(--step-color, var(--accent-emerald));
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        }
        .step-pill-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .step-num {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 2px 8px;
            border-radius: 99px;
            background: rgba(255, 255, 255, 0.08);
            color: var(--step-color, #fff);
        }
        .step-arrow {
            font-size: 14px;
            color: var(--text-muted);
        }
        .step-pill h3 {
            font-size: 14.5px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
        }
        .step-pill p {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        /* Filter Tabs */
        .filter-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-tab {
            padding: 8px 16px;
            border-radius: 99px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.18s;
        }
        .filter-tab:hover, .filter-tab.active {
            background: var(--accent-emerald);
            border-color: var(--accent-emerald);
            color: #fff;
        }

        /* Stage Section Card */
        .stage-section {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            margin-bottom: 28px;
            overflow: hidden;
            box-shadow: 0 8px 26px rgba(0, 0, 0, 0.22);
        }
        .stage-header {
            padding: 18px 24px;
            background: rgba(15, 22, 38, 0.85);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            border-left: 5px solid var(--stage-color, var(--accent-emerald));
        }
        .stage-title-group {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stage-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 12.5px;
            background: rgba(255, 255, 255, 0.07);
            color: var(--stage-color, #10b981);
            border: 1px solid rgba(255, 255, 255, 0.1);
            white-space: nowrap;
        }
        .stage-title-group h2 {
            font-size: 18.5px;
            font-weight: 700;
            color: #f8fafc;
        }
        .stage-title-group p {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Flow Swimlane Grid inside each Stage */
        .stage-body {
            padding: 22px 24px;
        }
        .subflow-grid {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .subflow-row {
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            align-items: stretch;
            position: relative;
            transition: border-color 0.2s;
        }
        .subflow-row:hover {
            border-color: #3b4f75;
        }
        @media (max-width: 1200px) {
            .subflow-row {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 720px) {
            .subflow-row {
                grid-template-columns: 1fr;
            }
        }

        .flow-col {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 10px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
        }
        .flow-col-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #38bdf8;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.08);
            padding-bottom: 6px;
            margin-bottom: 2px;
        }
        .flow-col h4 {
            font-size: 14.5px;
            font-weight: 700;
            color: #f1f5f9;
        }
        .flow-col ul {
            padding-left: 16px;
            font-size: 13px;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .flow-col p {
            font-size: 13px;
            color: #cbd5e1;
        }

        /* Menu Path Breadcrumb Box */
        .menu-path-box {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6ee7b7;
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 7px;
            line-height: 1.4;
        }
        .menu-path-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin: 2px 0 4px;
        }

        /* Highlight Pills for Business Concepts */
        .tag-pill {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(59, 130, 246, 0.15);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }
        .tag-green {
            background: rgba(16, 185, 129, 0.15);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .tag-amber {
            background: rgba(245, 158, 11, 0.15);
            color: #fcd34d;
            border-color: rgba(245, 158, 11, 0.3);
        }
        .tag-rose {
            background: rgba(244, 63, 94, 0.15);
            color: #fda4af;
            border-color: rgba(244, 63, 94, 0.3);
        }

        /* Data Required for Salary Grid */
        .data-req-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 14px;
        }
        .data-req-card {
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            border-radius: 11px;
            padding: 15px 18px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            transition: border-color 0.2s, transform 0.15s;
        }
        .data-req-card:hover {
            border-color: #06b6d4;
            transform: translateY(-1px);
        }
        .data-req-head {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.08);
            padding-bottom: 8px;
        }
        .data-req-num {
            font-size: 12px;
            font-weight: 800;
            color: #22d3ee;
            background: rgba(6, 182, 212, 0.14);
            border: 1px solid rgba(6, 182, 212, 0.3);
            padding: 3px 10px;
            border-radius: 6px;
        }
        .data-req-meta {
            font-size: 13px;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* Formula Breakdown Grid inside Stage 4 */
        .formula-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 14px;
            margin-top: 18px;
        }
        .formula-card {
            background: #111827;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 15px 18px;
        }
        .formula-card h5 {
            font-size: 14px;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 8px;
        }
        .formula-math {
            font-size: 12.8px;
            font-weight: 600;
            background: #0b0f17;
            border: 1px solid #1e293b;
            border-left: 3px solid var(--accent-emerald);
            padding: 10px 12px;
            border-radius: 6px;
            color: #6ee7b7;
            margin: 6px 0 8px;
            line-height: 1.55;
        }
        .formula-desc {
            font-size: 12.8px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<!-- TOP NAVIGATION HEADER -->
<header class="top-header">
    <div class="brand-box">
        <div class="brand-logo">HR</div>
        <div class="brand-title">
            <h1>Quy Trình Hoạt Động Tổng Quan Hệ Thống Chấm Công – Tính Lương (TRIM HRMS)</h1>
            <p>Hành trình khép kín từ lúc Người Lao Động quét vân tay mỗi ngày đến khi xuất Bảng Lương & Phiếu Lương cuối tháng</p>
        </div>
    </div>

    <div class="header-actions">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="flowSearchInput" placeholder="Tìm nhanh màn hình, bước quy trình..." oninput="filterFlowContent(this.value)">
        </div>
        <a href="index.php" class="btn-nav">🏠 Trang chủ Hệ thống</a>
    </div>
</header>

<div class="container">

    <!-- MASTER END-TO-END PIPELINE STEPPER -->
    <section class="pipeline-hero">
        <div class="pipeline-hero-header">
            <h2>⚡ Tổng Quan Quy Trình 6 Bước Từ Chấm Công Đến Bảng Lương</h2>
        </div>

        <div class="master-stepper">
            <!-- Step 1 -->
            <div class="step-pill" style="--step-color: #3b82f6" onclick="scrollToStage('stage-1')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 1</span>
                    <span class="step-arrow">➔</span>
                </div>
                <h3>1. Nhập dữ liệu công</h3>
                <p>Nhân viên quét vân tay / thẻ từ hoặc import Excel ➔ Ghép giờ Vào/Ra ➔ Tính ca làm việc, tăng ca (OT) ➔ Chốt bảng công tháng</p>
            </div>

            <!-- Step 2 -->
            <div class="step-pill" style="--step-color: #10b981" onclick="scrollToStage('stage-2')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 2</span>
                    <span class="step-arrow">➔</span>
                </div>
                <h3>2. Nhập phép & Phép năm</h3>
                <p>Đăng ký nghỉ phép theo phòng ban, cá nhân hoặc import Excel ➔ Quản lý quỹ phép năm, phép thâm niên, phép phụ nữ</p>
            </div>

            <!-- Step 3 -->
            <div class="step-pill" style="--step-color: #f59e0b" onclick="scrollToStage('stage-3')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 3</span>
                    <span class="step-arrow">➔</span>
                </div>
                <h3>3. Nhập khoản Cộng / Trừ</h3>
                <p>Cập nhật Lương cơ bản, Phụ cấp cố định, các khoản Thưởng/Cộng thêm, các khoản Phạt/Khấu trừ và Tạm ứng lương</p>
            </div>

            <!-- Step 4: Data cần có để tính lương -->
            <div class="step-pill" style="--step-color: #06b6d4" onclick="scrollToStage('stage-data-salary')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 4</span>
                    <span class="step-arrow">➔</span>
                </div>
                <h3>4. Data cần có để tính lương</h3>
                <p>Danh mục 12 nhóm dữ liệu đầu vào kèm đường dẫn màn hình thao tác cần chuẩn bị trước khi tính lương cuối tháng</p>
            </div>

            <!-- Step 5: Tính lương -->
            <div class="step-pill" style="--step-color: #8b5cf6" onclick="scrollToStage('stage-4')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 5</span>
                    <span class="step-arrow">➔</span>
                </div>
                <h3>5. Tính lương</h3>
                <p>Tự động hợp nhất Ngày công + Phép + Phụ cấp + Cộng/Trừ ➔ Khấu trừ Bảo hiểm (10.5%), Thuế TNCN lũy tiến & tính Thực nhận</p>
            </div>

            <!-- Step 6: Xuất bảng lương -->
            <div class="step-pill" style="--step-color: #f43f5e" onclick="scrollToStage('stage-5')">
                <div class="step-pill-top">
                    <span class="step-num">Bước 6</span>
                    <span class="step-arrow">🏁</span>
                </div>
                <h3>6. Xuất bảng lương</h3>
                <p>Kết xuất Bảng lương tổng hợp, Bảng hạch toán kế toán, Bảng lương chi tiết, Phiếu lương cá nhân (Payslip) & Chuyển khoản Ngân hàng</p>
            </div>
        </div>
    </section>

    <!-- FILTER TABS -->
    <div class="filter-bar">
        <div class="filter-tabs">
            <button class="filter-tab active" onclick="showStage('all', this)">Tất cả Quy Trình (Từ đầu đến cuối)</button>
            <button class="filter-tab" onclick="showStage('stage-1', this)">1. Nhập dữ liệu công</button>
            <button class="filter-tab" onclick="showStage('stage-2', this)">2. Nhập phép & Phép năm</button>
            <button class="filter-tab" onclick="showStage('stage-3', this)">3. Nhập khoản Cộng / Trừ</button>
            <button class="filter-tab" onclick="showStage('stage-data-salary', this)">4. Data cần có để tính lương</button>
            <button class="filter-tab" onclick="showStage('stage-4', this)">5. Tính lương</button>
            <button class="filter-tab" onclick="showStage('stage-5', this)">6. Xuất bảng lương</button>
        </div>
    </div>

    <!-- =====================================================================
         STAGE 1: NHẬP & XỬ LÝ DỮ LIỆU CÔNG
         ===================================================================== -->
    <section class="stage-section" id="stage-1" style="--stage-color: #3b82f6">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">GIAI ĐOẠN 1</span>
                <div>
                    <h2>Nhập & Xử Lý Dữ Liệu Chấm Công (Từ Quét Vân Tay Đến Chốt Công Tháng)</h2>
                    <p>Quy trình ghi nhận giờ ra/vào của người lao động mỗi ngày, đối chiếu lịch phân ca để tính ngày công thực tế và giờ làm thêm (OT).</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <div class="subflow-grid">

                <!-- Bước 1.1 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 1.1 • Thu Thập Dữ Liệu</div>
                        <h4>Nhận Dữ Liệu Quét Vân Tay / Thẻ Từ</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('PreprocessData.php', '', 'Chấm công > Xử lý dữ liệu chấm công')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportTimeRecorderLog.php', '', 'Chấm công > Import dữ liệu quẹt thẻ')) ?></div>
                        </div>
                        <ul>
                            <li><strong>Quét tự động từ máy chấm công:</strong> Người lao động quét vân tay/thẻ từ khi đến làm việc và khi ra về. Hệ thống tự động kết nối máy chấm công mỗi ngày để lấy dữ liệu.</li>
                            <li><strong>Import từ file Excel:</strong> Hỗ trợ bộ phận Nhân sự tải lên file Excel dữ liệu quẹt thẻ khi cần bổ sung.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Xử Lý Tự Động</div>
                        <h4>Lọc Quẹt Trùng & Ghi Nhận Giờ Vào / Ra</h4>
                        <ul>
                            <li>Tự động nhận diện chiều quẹt thẻ (<span class="tag-pill">Giờ Vào</span> / <span class="tag-pill">Giờ Ra</span>) và loại bỏ các lần bấm vân tay bị trùng lặp liên tiếp.</li>
                            <li>Nếu quẹt thẻ tại máy chấm công nhà ăn (Canteen), hệ thống tự động tách riêng để đếm <strong>số suất ăn trong tháng</strong> của nhân viên.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Dữ Liệu Lưu Trữ</div>
                        <h4>Lưu Nhật Ký Giờ Quẹt Thẻ Gốc</h4>
                        <ul>
                            <li>Lưu trữ đầy đủ lịch sử từng lần quẹt vân tay theo mã nhân viên, ngày giờ chính xác và thiết bị chấm công.</li>
                            <li>Cặp giờ <strong>Vào đầu tiên</strong> trong ngày và giờ <strong>Ra cuối cùng</strong> trong ngày được ghép tự động vào bảng giờ công hàng ngày.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kiểm Tra & Tra Cứu</div>
                        <h4>Tra Cứu Lịch Sử Quẹt Thẻ</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('TimeAttendantRecord.php', '', 'Chấm công > Dữ liệu chấm công')) ?></div>
                        </div>
                        <ul>
                            <li>Bộ phận Nhân sự tra cứu nhanh lịch sử quẹt thẻ chi tiết của từng nhân viên hoặc từng phòng ban theo khoảng ngày bất kỳ.</li>
                            <li>Kịp thời phát hiện các trường hợp nhân viên quên quẹt thẻ Vào hoặc quên quẹt thẻ Ra.</li>
                        </ul>
                    </div>
                </div>

                <!-- Bước 1.2 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 1.2 • Phân Ca & Tăng Ca</div>
                        <h4>Xếp Ca, Đăng Ký Tăng Ca & Ngày Lễ</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ShiftAssignmentbyDept.php', '', 'Chấm công > Phân ca theo phòng ban')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('OverTimeList.php', '', 'Chấm công > Danh sách tăng ca')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('HolidayEditor.php', '', 'Chấm công > Ngày nghỉ lễ')) ?></div>
                        </div>
                        <ul>
                            <li>Thiết lập ca làm việc cho từng bộ phận, ghi nhận/phê duyệt số giờ làm thêm (OT) và khai báo các ngày nghỉ Lễ/Tết hưởng nguyên lương.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Xử Lý Tính Giờ Công</div>
                        <h4>Tính Giờ Làm Việc, Tăng Ca & Đi Trễ Về Sớm</h4>
                        <ul>
                            <li>Đối chiếu giờ Vào/Ra thực tế với khung giờ quy định của ca làm việc để tính <strong>số giờ công trong ngày</strong> (đủ 8 tiếng = 1 ngày công).</li>
                            <li>Tự động phân loại giờ tăng ca theo đúng hệ số: <span class="tag-pill tag-green">Tăng ca ngày thường (150%)</span>, <span class="tag-pill tag-amber">Tăng ca cuối tuần (200%)</span>, <span class="tag-pill tag-rose">Tăng ca ngày Lễ (300%)</span> và <span class="tag-pill">Tăng ca đêm</span>.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kiểm Soát Chuyên Cần</div>
                        <h4>Kiểm Tra Đi Trễ, Về Sớm & Sai Ca</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ShiftDurationCheck.php', '', 'Chấm công > Kiểm tra giờ công')) ?></div>
                        </div>
                        <ul>
                            <li>Tự động tính số lần và tổng số phút <strong>đi trễ / về sớm</strong> so với quy định ca làm việc.</li>
                            <li>Đánh dấu các trường hợp đi làm sai ca, quên quẹt thẻ hoặc vắng mặt không phép để làm căn cứ xét <strong>Phụ cấp chuyên cần</strong>.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Báo Cáo Kiểm Soát Ngày</div>
                        <h4>Các Báo Cáo Chấm Công Hàng Ngày</h4>
                        <ul>
                            <li>Xuất báo cáo danh sách nhân viên đi trễ / về sớm trong tháng.</li>
                            <li>Xuất báo cáo nhân viên đi sai ca làm việc hoặc quên quẹt thẻ.</li>
                            <li>Xuất báo cáo tổng hợp giờ tăng ca (OT) theo từng bộ phận.</li>
                        </ul>
                    </div>
                </div>

                <!-- Bước 1.3 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 1.3 • Chốt Công Cuối Kỳ</div>
                        <h4>Tổng Hợp & Chốt Bảng Công Tháng</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('FinalProcessedTimesheet.php', '', 'Tiền lương > Bảng chấm công cuối cùng')) ?></div>
                        </div>
                        <ul>
                            <li>Cuối kỳ lương hàng tháng, bộ phận Nhân sự mở màn hình <strong>Bảng chấm công cuối cùng</strong> để tổng hợp và rà soát công toàn công ty.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Tổng Hợp Toàn Kỳ Lương</div>
                        <h4>Cộng Dồn Toàn Bộ Chỉ Tiêu Chấm Công</h4>
                        <ul>
                            <li>Tự động cộng tổng toàn bộ các ngày trong kỳ lương của từng nhân viên:</li>
                            <li>• Tổng số ngày công đi làm thực tế.</li>
                            <li>• Tổng số giờ tăng ca 150%, 200%, 300% và tăng ca đêm.</li>
                            <li>• Tổng số giờ nghỉ phép có lương & nghỉ không lương.</li>
                            <li>• Tổng số phút đi trễ/về sớm & tổng số bữa cơm.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kết Quả Lưu Trữ</div>
                        <h4>Hình Thành Bảng Chốt Công Chính Thức</h4>
                        <ul>
                            <li>Tạo lập <strong>Bảng chốt công tháng</strong> (tổng hợp theo nhân viên) và <strong>Bảng chấm công chi tiết 31 ngày</strong>.</li>
                            <li>Số liệu sau khi chốt được khóa lại để đảm bảo tính chính xác và nhất quán trước khi tính lương.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Đầu Ra Bước Tiếp Theo</div>
                        <h4>Xuất Bảng Chấm Công & Chuyển Tính Lương</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ExportTableTimekeeper.php', '', 'Chấm công > Xuất bảng chấm công')) ?></div>
                        </div>
                        <ul>
                            <li>Xuất file Excel <strong>Bảng chấm công tháng</strong> (hiển thị ký hiệu công từng ngày từ ngày 1 đến cuối tháng) để các bộ phận ký xác nhận.</li>
                            <li>Toàn bộ số liệu ngày công & giờ tăng ca đã chốt được đẩy thẳng sang bước <strong>Tính Lương</strong>.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         STAGE 2: NHẬP NGHỈ PHÉP & QUẢN LÝ PHÉP NĂM
         ===================================================================== -->
    <section class="stage-section" id="stage-2" style="--stage-color: #10b981">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">GIAI ĐOẠN 2</span>
                <div>
                    <h2>Nhập Nghỉ Phép, Quản Lý Quỹ Phép Năm & Phép Phụ Nữ</h2>
                    <p>Quản lý toàn bộ các loại ngày nghỉ của người lao động (Phép năm, Nghỉ không lương, Nghỉ ốm, Thai sản, Việc riêng, Phép phụ nữ) và kết nối tự động vào bảng công - bảng lương.</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <div class="subflow-grid">

                <!-- Bước 2.1 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 2.1 • Nhập Đơn Nghỉ Phép</div>
                        <h4>Đăng Ký & Import Đơn Nghỉ Phép</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('UserLeaveByDept.php', '', 'Chấm công > Nghỉ phép theo phòng ban')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('UserLeaves.php', '', 'Chấm công > Đăng ký nghỉ phép')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportRegisterLeave.php', '', 'Chấm công > Import đăng ký nghỉ phép')) ?></div>
                        </div>
                        <ul>
                            <li>Nhân sự nhập ngày nghỉ theo phòng ban, theo từng cá nhân hoặc tải lên danh sách đăng ký nghỉ phép hàng loạt từ file Excel.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Phân Loại Chế Độ Nghỉ</div>
                        <h4>Phân Nhóm Loại Phép Tự Động</h4>
                        <ul>
                            <li><span class="tag-pill tag-green">Nhóm nghỉ có hưởng lương:</span> Nghỉ phép năm (AL), Nghỉ việc riêng có lương / Hiếu hỷ (CL), Nghỉ lễ (HL), Nghỉ chế độ phụ nữ (WL).</li>
                            <li><span class="tag-pill tag-rose">Nhóm nghỉ không hưởng lương:</span> Nghỉ việc riêng không lương (UL), Nghỉ ốm hưởng BHXH (SL), Nghỉ thai sản (ML).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Ghi Nhận Thời Lượng Nghỉ</div>
                        <h4>Lưu Chi Tiết Số Giờ Nghỉ Phép</h4>
                        <ul>
                            <li>Hệ thống quản lý linh hoạt theo số giờ nghỉ thực tế (nghỉ cả ngày = 8 giờ, nghỉ nửa ngày = 4 giờ, hoặc nghỉ theo từng giờ).</li>
                            <li>Tự động kiểm tra số dư phép năm còn lại của nhân viên trước khi trừ vào quỹ phép.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Đồng Bộ Sang Bảng Công</div>
                        <h4>Cập Nhật Vào Bảng Chốt Công Tháng</h4>
                        <ul>
                            <li>Các ngày <strong>nghỉ phép có hưởng lương</strong> được cộng tự động vào tổng ngày công hưởng lương trong tháng.</li>
                            <li>Các giờ <strong>nghỉ không hưởng lương</strong> được tổng hợp riêng để giảm trừ ngày công và điều chỉnh phụ cấp tương ứng.</li>
                        </ul>
                    </div>
                </div>

                <!-- Bước 2.2 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 2.2 • Quỹ Phép Năm & Phụ Nữ</div>
                        <h4>Quản Lý Quỹ Phép Năm & Phép Phụ Nữ</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('AnnualLeaveManager.php', '', 'Chấm công > Quản lý phép năm')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('PreprocessAnnualLeaveData.php', '', 'Chấm công > Xử lý dữ liệu phép năm')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('WomanAnnualLeave.php', '', 'Chấm công > Quản lý phép phụ nữ')) ?></div>
                        </div>
                        <ul>
                            <li>Tự động tính số ngày phép năm được hưởng (cộng thêm phép thâm niên mỗi 5 năm) và quản lý chế độ nghỉ phụ nữ (30 phút/ngày = 3.5 giờ/tháng).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Xử Lý Cuối Tháng / Đầu Năm</div>
                        <h4>Tính Tồn Phép Hàng Tháng & Kết Chuyển Năm</h4>
                        <ul>
                            <li>Hàng tháng, hệ thống tự động khấu trừ số giờ phép nhân viên đã sử dụng để tính ra <strong>số phép năm còn tồn</strong>.</li>
                            <li>Đầu năm mới, hỗ trợ kết chuyển số dư phép năm cũ và khởi tạo quỹ phép của năm mới cho toàn bộ nhân viên.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Báo Cáo Phép Năm</div>
                        <h4>Báo Cáo Theo Dõi Nghỉ Phép</h4>
                        <ul>
                            <li>Xuất báo cáo chi tiết nghỉ phép trong tháng của từng phòng ban.</li>
                            <li>Xuất báo cáo tổng hợp phép năm (Tổng phép được hưởng, số phép đã nghỉ từng tháng từ Tháng 1 đến Tháng 12, và số phép còn tồn).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Tác Động Tới Tiền Lương</div>
                        <h4>Ảnh Hưởng Của Nghỉ Phép Lên Bảng Lương</h4>
                        <ul>
                            <li><strong>1. Trừ lương ngày nghỉ không lương:</strong> Khấu trừ theo đơn giá ngày/giờ công.</li>
                            <li><strong>2. Điều chỉnh Phụ cấp & Chuyên cần:</strong> Nghỉ không lương từ 1 ngày (8 giờ) trở lên sẽ giảm phụ cấp cố định theo tỷ lệ ngày thực làm và trừ phụ cấp chuyên cần.</li>
                            <li><strong>3. Thanh toán phép tồn khi nghỉ việc:</strong> Tự động quy đổi số ngày phép năm chưa nghỉ hết thành tiền cộng vào lương tháng cuối.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         STAGE 3: NHẬP KHOẢN CỘNG / TRỪ, LƯƠNG CƠ BẢN, PHỤ CẤP & TẠM ỨNG
         ===================================================================== -->
    <section class="stage-section" id="stage-3" style="--stage-color: #f59e0b">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">GIAI ĐOẠN 3</span>
                <div>
                    <h2>Nhập Khoản Cộng / Trừ, Lương Cơ Bản, Phụ Cấp Cố Định & Tạm Ứng</h2>
                    <p>Thiết lập và cập nhật toàn bộ các khoản thu nhập, phụ cấp, thưởng phát sinh, khấu trừ và tạm ứng của người lao động trong kỳ lương.</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <div class="subflow-grid">

                <!-- Bước 3.1: Khoản Cộng & Khoản Trừ -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 3.1 • Khoản Phát Sinh Tháng</div>
                        <h4>Nhập Khoản Cộng Thêm & Khoản Khấu Trừ</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('InputAllowance.php', '', 'Tiền lương > Nhập khoản cộng')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('InputDeductions.php', '', 'Tiền lương > Nhập khoản trừ')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportAdditionDeduction.php', '', 'Tiền lương > Import khoản cộng/trừ')) ?></div>
                        </div>
                        <ul>
                            <li>Nhập trực tiếp hoặc tải lên từ file Excel các khoản thưởng, hỗ trợ, bù lương (Khoản cộng) và các khoản trừ vi phạm, bồi thường, truy thu (Khoản trừ).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Phân Loại Thuế TNCN</div>
                        <h4>Tách Biệt Khoản Chịu Thuế & Không Chịu Thuế</h4>
                        <ul>
                            <li>Khi nhập khoản cộng hoặc khoản trừ, hệ thống cho phép đánh dấu rõ:</li>
                            <li>• <span class="tag-pill tag-amber">Khoản cộng có chịu thuế TNCN</span> và <span class="tag-pill tag-green">Khoản cộng không chịu thuế TNCN</span>.</li>
                            <li>• <span class="tag-pill">Khoản trừ giảm trừ trước thuế</span> và <span class="tag-pill tag-rose">Khoản trừ sau thuế</span>.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Quản Lý Theo Kỳ Lương</div>
                        <h4>Theo Dõi Kèm Lý Do / Ghi Chú Chi Tiết</h4>
                        <ul>
                            <li>Mỗi khoản cộng hoặc trừ đều được gắn với kỳ lương cụ thể và lưu kèm nội dung diễn giải (Ghi chú lý do cộng/trừ) để thể hiện rõ trên bảng lương và phiếu lương của nhân viên.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kết Nối Tính Lương</div>
                        <h4>Đưa Vào Công Thức Thuế & Thực Nhận</h4>
                        <ul>
                            <li>Ở bước Tính Lương, hệ thống tự động gom toàn bộ các khoản cộng/trừ phát sinh trong kỳ của từng nhân viên để cộng vào Tổng thu nhập, tính Thuế TNCN và trừ vào Lương thực lĩnh.</li>
                        </ul>
                    </div>
                </div>

                <!-- Bước 3.2: Lương cơ bản, Phụ cấp cố định, Tạm ứng, Người phụ thuộc -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Bước 3.2 • Lương & Phụ Cấp Cố Định</div>
                        <h4>Quản Lý Lương Hợp Đồng & Phụ Cấp Hàng Tháng</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('SalaryHistories.php', '', 'Tiền lương > Lịch sử lương')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('AllowanceManagement.php', '', 'Tiền lương > Quản lý phụ cấp')) ?></div>
                        </div>
                        <ul>
                            <li>Cập nhật mức lương cơ bản, lương đóng bảo hiểm và các khoản phụ cấp cố định (Chức vụ, Trách nhiệm, Chuyên cần, Đi lại, Nhà ở...).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Tạm Ứng & Giảm Trừ Gia Cảnh</div>
                        <h4>Tạm Ứng Giữa Tháng & Người Phụ Thuộc</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportAdvance.php', '', 'Tiền lương > Import tạm ứng')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Employee.php', 'FAMILY', 'Nhân sự > Danh sách nhân viên > Gia đình')) ?></div>
                        </div>
                        <ul>
                            <li>Import danh sách tạm ứng lương giữa tháng và quản lý người phụ thuộc giảm trừ gia cảnh thuế TNCN.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Cấu Hình Tham Số Hệ Thống</div>
                        <h4>Tham Số Bảo Hiểm & Thuế TNCN</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ApplicationParameter.php', '', 'Cài đặt > Các tham số tính lương')) ?></div>
                        </div>
                        <ul>
                            <li>Cấu hình linh hoạt tỷ lệ đóng BHXH, BHYT, BHTN và mức giảm trừ gia cảnh bản thân / người phụ thuộc khi Nhà nước thay đổi chính sách.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Điểm Mạnh Nghiệp Vụ</div>
                        <h4>Tự Động Chia 2 Giai Đoạn Khi Tăng Lương Giữa Kỳ</h4>
                        <ul>
                            <li>Nếu nhân viên có quyết định tăng lương có <strong>ngày hiệu lực nằm giữa kỳ lương</strong>, hệ thống tự động tách kỳ lương thành 2 giai đoạn (Giai đoạn hưởng mức lương cũ & Giai đoạn hưởng mức lương mới) để tính chính xác từng ngày công và giờ tăng ca!</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         SECTION RIÊNG: DATA CẦN CÓ ĐỂ TÍNH LƯƠNG (12 NHÓM DỮ LIỆU ĐẦU VÀO)
         ===================================================================== -->
    <section class="stage-section" id="stage-data-salary" style="--stage-color: #06b6d4">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">DATA ĐẦU VÀO LƯƠNG</span>
                <div>
                    <h2>Data cần có để tính lương (12 Nhóm Dữ Liệu Cần Chuẩn Bị)</h2>
                    <p>Danh sách 12 nguồn dữ liệu đầu vào kèm đường dẫn màn hình thao tác cần được chuẩn bị đầy đủ trước khi thực hiện tính lương hàng tháng.</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <div class="data-req-grid">

                <!-- 1. Kỳ lương -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">01 • Kỳ Lương & Ngày Công Chuẩn</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Settings.php', 'SALARY_PERIOD', 'Cài đặt > Cài đặt các tham số > Tháng tính lương')) ?></div>
                    <div class="data-req-meta">
                        <div>• Xác định khoảng thời gian tính lương (Từ ngày ➔ Đến ngày) và số ngày công chuẩn trong tháng (25 ngày công chuẩn).</div>
                        <div>• Phân biệt kỳ lương tháng thông thường hoặc kỳ tính Thưởng Lương Tháng 13.</div>
                    </div>
                </div>

                <!-- 2. Tham số BH/Thuế -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">02 • Tham Số Bảo Hiểm & Thuế TNCN</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ApplicationParameter.php', '', 'Cài đặt > Các tham số tính lương')) ?></div>
                    <div class="data-req-meta">
                        <div>• Tỷ lệ trích nộp BHXH (8% / 17.5%), BHYT (1.5% / 3%), BHTN (1% / 1%) của người lao động và doanh nghiệp.</div>
                        <div>• Mức giảm trừ gia cảnh bản thân (11 triệu đồng) và giảm trừ cho mỗi người phụ thuộc (4.4 triệu đồng).</div>
                    </div>
                </div>

                <!-- 3. Bảng chốt công -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">03 • Bảng Chốt Công Tháng</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('FinalProcessedTimesheet.php', '', 'Tiền lương > Bảng chấm công cuối cùng')) ?></div>
                    <div class="data-req-meta">
                        <div>• Tổng ngày công làm việc thực tế, tổng giờ tăng ca 150%, 200%, 300%, tăng ca đêm.</div>
                        <div>• Tổng số giờ nghỉ không hưởng lương, tổng số phút đi trễ / về sớm và số suất ăn trong tháng.</div>
                    </div>
                </div>

                <!-- 4. Tạm ứng -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">04 • Danh Sách Tạm Ứng Lương</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportAdvance.php', '', 'Tiền lương > Import tạm ứng')) ?></div>
                    <div class="data-req-meta">
                        <div>• Số tiền người lao động đã nhận tạm ứng trong kỳ 1 để hệ thống tự động khấu trừ khi tính số tiền Thực nhận cuối tháng.</div>
                    </div>
                </div>

                <!-- 5. Trạng thái NV -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">05 • Trạng Thái Làm Việc Của Nhân Viên</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Employee.php', 'WORK_INFO', 'Nhân sự > Danh sách nhân viên > Thông tin công việc')) ?></div>
                    <div class="data-req-meta">
                        <div>• Xác định nhân viên đang làm việc chính thức, đang thử việc (áp dụng thuế TNCN 10% nếu thuộc diện khấu trừ) hay nghỉ việc trong tháng (để chốt ngày tính lương và thanh toán phép tồn).</div>
                    </div>
                </div>

                <!-- 6. Người phụ thuộc -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">06 • Hồ Sơ Người Phụ Thuộc (Giảm Trừ Thuế)</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Employee.php', 'FAMILY', 'Nhân sự > Danh sách nhân viên > Gia đình')) ?></div>
                    <div class="data-req-meta">
                        <div>• Tự động đếm số lượng người phụ thuộc đã đăng ký và còn trong thời hạn giảm trừ hợp lệ tại tháng tính lương để giảm trừ thu nhập tính thuế TNCN.</div>
                    </div>
                </div>

                <!-- 7. Phụ cấp -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">07 • Phụ Cấp Cố Định Hàng Tháng</span>
                    </div>
                    <div class="menu-path-list">
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('AllowanceManagement.php', '', 'Tiền lương > Quản lý phụ cấp')) ?></div>
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportAllowance.php', '', 'Tiền lương > Import phụ cấp')) ?></div>
                    </div>
                    <div class="data-req-meta">
                        <div>• Mức phụ cấp Chức vụ, Trách nhiệm, Chuyên cần, Đi lại, Nhà ở, Điện thoại, Độc hại...</div>
                        <div>• Cấu hình danh mục loại phụ cấp tại: <strong><?= htmlspecialchars(getMenuPath('Settings.php', 'ALLOWANCE_TYPE', 'Cài đặt > Cài đặt các tham số > Loại phụ cấp')) ?></strong>.</div>
                    </div>
                </div>

                <!-- 8. Lương CB -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">08 • Lương Cơ Bản & Lương Đóng Bảo Hiểm</span>
                    </div>
                    <div class="menu-path-list">
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('SalaryHistories.php', '', 'Tiền lương > Lịch sử lương')) ?></div>
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportSalaryHistory.php', '', 'Tiền lương > Import lịch sử lương')) ?></div>
                    </div>
                    <div class="data-req-meta">
                        <div>• Mức lương cơ bản tính công và mức lương làm căn cứ trích nộp Bảo hiểm bắt buộc.</div>
                        <div>• Hỗ trợ lấy cả mức lương cũ và mức lương mới nếu nhân viên được tăng lương giữa kỳ.</div>
                    </div>
                </div>

                <!-- 9. Khoản cộng/trừ -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">09 • Khoản Cộng & Khoản Trừ Phát Sinh</span>
                    </div>
                    <div class="menu-path-list">
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('InputAllowance.php', '', 'Tiền lương > Nhập khoản cộng')) ?></div>
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('InputDeductions.php', '', 'Tiền lương > Nhập khoản trừ')) ?></div>
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportAdditionDeduction.php', '', 'Tiền lương > Import khoản cộng/trừ')) ?></div>
                    </div>
                    <div class="data-req-meta">
                        <div>• Tổng hợp các khoản cộng thêm (chịu thuế / miễn thuế) và các khoản khấu trừ (trước thuế / sau thuế) phát sinh riêng trong kỳ lương.</div>
                    </div>
                </div>

                <!-- 10. Tồn phép năm & Vi phạm chuyên cần -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">10 • Số Dư Phép Năm & Dữ Liệu Chuyên Cần</span>
                    </div>
                    <div class="menu-path-list">
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('AnnualLeaveManager.php', '', 'Chấm công > Quản lý phép năm')) ?></div>
                        <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ShiftDurationCheck.php', '', 'Chấm công > Kiểm tra giờ công')) ?></div>
                    </div>
                    <div class="data-req-meta">
                        <div>• Dữ liệu vi phạm đi trễ/về sớm/nghỉ không phép để xét cắt hoặc giảm Phụ cấp chuyên cần.</div>
                        <div>• Số ngày phép năm còn dư để tự động tính tiền thanh toán phép cho nhân viên nghỉ việc.</div>
                    </div>
                </div>

                <!-- 11. Bảo hiểm nhân viên -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">11 • Hồ Sơ Tham Gia Bảo Hiểm</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Employee.php', 'LABOUR', 'Nhân sự > Danh sách nhân viên > Hợp đồng & Bảo hiểm')) ?></div>
                    <div class="data-req-meta">
                        <div>• Xác định nhân viên có thuộc diện trích nộp Bảo hiểm xã hội, Bảo hiểm y tế, Bảo hiểm thất nghiệp trong tháng tính lương hay không.</div>
                    </div>
                </div>

                <!-- 12. Tỷ lệ thưởng Lương Tháng 13 -->
                <div class="data-req-card">
                    <div class="data-req-head">
                        <span class="data-req-num">12 • Tỷ Lệ Thưởng Lương Tháng 13</span>
                    </div>
                    <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ImportRateSalary13thMonth.php', '', 'Tiền lương > Import tỷ lệ lương tháng 13')) ?></div>
                    <div class="data-req-meta">
                        <div>• Tỷ lệ phần trăm (%) hoặc hệ số thưởng lương tháng 13 của từng nhân viên dựa trên thâm niên làm việc trong năm và kết quả đánh giá.</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =====================================================================
         STAGE 4: TÍNH LƯƠNG
         ===================================================================== -->
    <section class="stage-section" id="stage-4" style="--stage-color: #8b5cf6">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">GIAI ĐOẠN 5</span>
                <div>
                    <h2>Tính lương</h2>
                    <p>Hệ thống tự động xử lý qua 7 bước tính toán chuẩn xác: Từ đơn giá ngày công, phụ cấp, tăng ca đến Bảo hiểm, Thuế TNCN lũy tiến 7 bậc và Lương thực nhận.</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <!-- Sơ đồ quy trình tính lương -->
            <div class="subflow-grid">
                <div class="subflow-row" style="grid-template-columns: 1.4fr 1fr 1fr;">
                    <div class="flow-col">
                        <div class="flow-col-label">7 Bước Tính Toán Tự Động</div>
                        <h4>Trình Tự Tính Lương Hàng Tháng</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('CalculateSalary.php', '', 'Tiền lương > Tính lương')) ?></div>
                        </div>
                        <ul>
                            <li><strong>Bước 1:</strong> Xác định kỳ lương và thiết lập ngày công chuẩn (25 ngày/tháng).</li>
                            <li><strong>Bước 2:</strong> Kiểm tra trạng thái làm việc (Chính thức / Thử việc / Nghỉ việc) và số người phụ thuộc giảm trừ gia cảnh.</li>
                            <li><strong>Bước 3:</strong> Tính các khoản Phụ cấp thực nhận; tự động xét điều kiện hưởng Phụ cấp chuyên cần và giảm trừ phụ cấp nếu nghỉ không lương từ 1 ngày trở lên.</li>
                            <li><strong>Bước 4:</strong> Tính lương ngày công thực tế (tự động tách 2 giai đoạn nếu có điều chỉnh lương giữa tháng) và tính thành tiền Tăng ca (OT 150%, 200%, 300%, OT đêm).</li>
                            <li><strong>Bước 5:</strong> Cộng tiền thanh toán phép năm (nếu nghỉ việc), tổng hợp các Khoản Cộng/Trừ phát sinh và tính tiền trừ nghỉ không lương, đi trễ/về sớm.</li>
                            <li><strong>Bước 6:</strong> Tính mức trích Bảo hiểm bắt buộc (Nhân viên đóng 10.5%, Công ty đóng 21.5%) và tính Thuế TNCN theo biểu lũy tiến từng phần (5% ➔ 35%).</li>
                            <li><strong>Bước 7:</strong> Chốt số tiền <strong>Lương Thực Nhận (Net Salary)</strong> của từng người lao động.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kết Quả Lưu Trữ</div>
                        <h4>Lưu Trữ Lịch Sử Lương & Phụ Cấp Tháng</h4>
                        <ul>
                            <li>Lưu trữ chi tiết toàn bộ hơn 45 chỉ tiêu lương của từng nhân viên theo từng kỳ lương hàng tháng (Lương cơ bản, từng loại phụ cấp, từng loại giờ tăng ca, bảo hiểm, thuế TNCN, tạm ứng, thực lĩnh).</li>
                            <li>Đảm bảo tra cứu và đối chiếu lại lịch sử lương của bất kỳ tháng/năm nào một cách nhanh chóng.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Kiểm Duyệt Trên Hệ Thống</div>
                        <h4>Rà Soát Số Liệu Trước Khi Xuất Báo Cáo</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Payroll.php', '', 'Tiền lương > Bảng lương')) ?></div>
                        </div>
                        <ul>
                            <li>Ngay sau khi bấm <strong>Tính Lương</strong>, toàn bộ bảng lương được hiển thị trực tiếp trên màn hình để bộ phận Nhân sự – Kế toán kiểm tra nhanh.</li>
                            <li>Nếu có điều chỉnh bổ sung về công, phép hoặc khoản cộng/trừ, người dùng chỉ cần bấm tính lại lương để cập nhật tức thời.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bảng tóm tắt công thức cốt lõi dễ hiểu cho khách hàng -->
            <div class="formula-grid">
                <div class="formula-card">
                    <h5>1. Ngày Công Chuẩn & Đơn Giá Lương</h5>
                    <div class="formula-math">• Ngày công chuẩn cố định = 25 ngày / tháng<br>• Đơn giá 1 ngày công = (Lương cơ bản + Tổng phụ cấp tính lương) ÷ 25<br>• Đơn giá 1 giờ công = Đơn giá ngày công ÷ 8 giờ</div>
                    <div class="formula-desc">Làm cơ sở thống nhất để tính tiền làm thêm giờ (OT), tiền trừ nghỉ không lương và tiền phạt đi trễ/về sớm.</div>
                </div>

                <div class="formula-card">
                    <h5>2. Phụ Cấp Thực Nhận & Chuyên Cần</h5>
                    <div class="formula-math">• Nghỉ không lương &ge; 8 giờ (1 ngày):<br>  Phụ cấp thực nhận = Phụ cấp định mức − (Đơn giá giờ phụ cấp × Giờ nghỉ KL)<br>• Phụ cấp chuyên cần: Xét theo quy định đi trễ/về sớm & nghỉ không phép</div>
                    <div class="formula-desc">Đảm bảo tính công bằng giữa ngày công thực tế đi làm và mức hưởng phụ cấp hàng tháng.</div>
                </div>

                <div class="formula-card">
                    <h5>3. Tiền Tăng Ca (OT 150%, 200%, 300%)</h5>
                    <div class="formula-math">• Tăng ca ngày thường = Đơn giá giờ × 150% × Số giờ OT ngày thường<br>• Tăng ca cuối tuần = Đơn giá giờ × 200% × Số giờ OT cuối tuần<br>• Tăng ca ngày Lễ/Tết = Đơn giá giờ × 300% × Số giờ OT ngày lễ</div>
                    <div class="formula-desc">Phần thu nhập tăng ca trả cao hơn mức ngày thường (50%, 100%, 200%) được tự động miễn thuế TNCN theo đúng Luật Thuế.</div>
                </div>

                <div class="formula-card">
                    <h5>4. Bảo Hiểm Bắt Buộc (BHXH, BHYT, BHTN)</h5>
                    <div class="formula-math">• Mức lương đóng BH = Lương cơ bản đóng BH + Phụ cấp đóng BH<br>• Nhân viên đóng (10.5%) = BHXH (8%) + BHYT (1.5%) + BHTN (1%)<br>• Công ty đóng (21.5%) = BHXH (17.5%) + BHYT (3%) + BHTN (1%)</div>
                    <div class="formula-desc">Khoản 10.5% bảo hiểm do nhân viên đóng được giảm trừ trực tiếp khi tính Thuế TNCN.</div>
                </div>

                <div class="formula-card">
                    <h5>5. Thuế Thu Nhập Cá Nhân (TNCN)</h5>
                    <div class="formula-math">• Thu nhập tính thuế = Tổng thu nhập chịu thuế − Bảo hiểm NV đóng (10.5%) − Giảm trừ bản thân (11tr) − (Số NPT × 4.4tr)<br>• Thuế TNCN = Tính theo biểu thuế lũy tiến 7 bậc (từ 5% đến 35%)</div>
                    <div class="formula-desc">Đối với nhân viên đang thử việc thuộc diện khấu trừ tại nguồn, hệ thống hỗ trợ tính thuế theo mức 10%.</div>
                </div>

                <div class="formula-card">
                    <h5>6. Lương Thực Nhận Cuối Tháng (Net Salary)</h5>
                    <div class="formula-math">Lương Thực Nhận = Tổng Thu Nhập (Lương + Phụ cấp + Tăng ca + Khoản cộng)<br>− Trừ nghỉ không lương / đi trễ về sớm<br>− Bảo hiểm NV đóng (10.5%) − Thuế TNCN − Khoản trừ − Tạm ứng</div>
                    <div class="formula-desc">Số tiền thực tế chuyển khoản hoặc chi trả cho người lao động vào kỳ lương cuối tháng.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- =====================================================================
         STAGE 5: XUẤT BẢNG LƯƠNG, HẠCH TOÁN KẾ TOÁN, PHIẾU LƯƠNG & NGÂN HÀNG
         ===================================================================== -->
    <section class="stage-section" id="stage-5" style="--stage-color: #f43f5e">
        <div class="stage-header">
            <div class="stage-title-group">
                <span class="stage-badge">GIAI ĐOẠN 6</span>
                <div>
                    <h2>Xuất Bảng Lương Cuối Tháng, Hạch Toán Kế Toán, Phiếu Lương & Ngân Hàng</h2>
                    <p>Tự động kết xuất đầy đủ bộ hồ sơ báo cáo tiền lương chuẩn mực phục vụ Ban Giám Đốc phê duyệt, Kế toán hạch toán chi phí và Ngân hàng chi trả lương.</p>
                </div>
            </div>
        </div>

        <div class="stage-body">
            <div class="subflow-grid">

                <!-- Bước 5.1 -->
                <div class="subflow-row">
                    <div class="flow-col">
                        <div class="flow-col-label">Đầu Ra 1 • Bảng Lương Tổng Hợp</div>
                        <h4>Bảng Tổng Hợp Thanh Toán Lương (Summary)</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Payroll.php', 'Xuất Bảng lương tổng hợp', 'Tiền lương > Bảng lương > Xuất Bảng lương')) ?></div>
                        </div>
                        <ul>
                            <li>Tổng hợp quỹ lương theo từng Văn phòng / Chi nhánh và từng Phòng ban / Bộ phận.</li>
                            <li>Thể hiện rõ tổng mức Lương cơ bản, tổng Phụ cấp, tổng Tăng ca, tổng trích nộp Bảo hiểm, Thuế TNCN, Tạm ứng và Tổng số tiền thực chi của toàn doanh nghiệp để trình Ban Giám Đốc ký duyệt.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Đầu Ra 2 • Hạch Toán Kế Toán</div>
                        <h4>Bảng Hạch Toán Chi Phí Lương Kế Toán</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Payroll.php', 'Sheet Summary (Hạch toán kế toán)', 'Tiền lương > Bảng lương > Xuất Bảng lương')) ?></div>
                        </div>
                        <ul>
                            <li>Tự động phân bổ và định khoản Nợ / Có theo đúng tài khoản kế toán của từng bộ phận:</li>
                            <li>• <strong>TK 622:</strong> Chi phí nhân công trực tiếp.</li>
                            <li>• <strong>TK 6271:</strong> Chi phí nhân viên phân xưởng.</li>
                            <li>• <strong>TK 6411:</strong> Chi phí nhân viên bán hàng.</li>
                            <li>• <strong>TK 64211:</strong> Chi phí nhân viên quản lý doanh nghiệp.</li>
                            <li>Đối ứng tự động với các tài khoản Lương (3341), Bảo hiểm & Kinh phí công đoàn (3382, 3383, 3384, 3386) và Thuế TNCN (3335).</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Đầu Ra 3 • Bảng Lương Chi Tiết</div>
                        <h4>Bảng Lương Chi Tiết Đầy Đủ (Detail)</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Payroll.php', 'Sheet Detail (Chi tiết lương)', 'Tiền lương > Bảng lương > Xuất Bảng lương')) ?></div>
                        </div>
                        <ul>
                            <li>Bảng Excel chi tiết từng dòng nhân viên với đầy đủ các cột: Lương cơ bản, Đơn giá ngày/giờ/phút, từng khoản Phụ cấp, số giờ & thành tiền Tăng ca 150%/200%/300%, Bảo hiểm cá nhân & công ty, Giảm trừ gia cảnh, Thuế TNCN, Tạm ứng và Thực nhận.</li>
                        </ul>
                    </div>

                    <div class="flow-col">
                        <div class="flow-col-label">Đầu Ra 4 • Phiếu Lương & Ngân Hàng</div>
                        <h4>Phiếu Lương Cá Nhân (Payslip) & Ngân Hàng</h4>
                        <div class="menu-path-list">
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('Payroll.php', 'Xuất Phiếu lương (Payslip)', 'Tiền lương > Bảng lương > Xuất Phiếu lương')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ExportSalaryToBank.php', '', 'Tiền lương > Xuất lương ngân hàng')) ?></div>
                            <div class="menu-path-box">📍 <?= htmlspecialchars(getMenuPath('ExportTaxFinalization.php', '', 'Tiền lương > Quyết toán thuế TNCN')) ?></div>
                        </div>
                        <ul>
                            <li>Xuất phiếu lương chi tiết cho từng người lao động, danh sách chuyển khoản lương qua Ngân hàng, báo cáo Bảo hiểm và Quyết toán thuế TNCN.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

<script>
    function scrollToStage(stageId) {
        const el = document.getElementById(stageId);
        if (el) {
            el.style.display = 'block';
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function showStage(stageId, btnEl) {
        document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');

        const sections = document.querySelectorAll('.stage-section');
        sections.forEach(sec => {
            if (stageId === 'all' || sec.id === stageId) {
                sec.style.display = 'block';
            } else {
                sec.style.display = 'none';
            }
        });
    }

    function filterFlowContent(query) {
        const q = query.trim().toLowerCase();
        const rows = document.querySelectorAll('.subflow-row, .formula-card, .data-req-card');
        const sections = document.querySelectorAll('.stage-section');

        if (!q) {
            rows.forEach(r => r.style.display = '');
            sections.forEach(s => s.style.display = 'block');
            return;
        }

        sections.forEach(sec => {
            let hasVisible = false;
            sec.querySelectorAll('.subflow-row, .formula-card, .data-req-card').forEach(row => {
                const txt = row.innerText.toLowerCase();
                if (txt.includes(q)) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });
            sec.style.display = hasVisible ? 'block' : 'none';
        });
    }
</script>

</body>
</html>
