<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";

/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

/* ================== HELPERS ================== */

/** แปลงวันที่ (ค.ศ. หรือ DateTime) -> d/m/พ.ศ. */
function toBE($date)
{
    if (empty($date)) return '-';
    $dt = ($date instanceof DateTime) ? $date : new DateTime($date);
    return $dt->format('d/m/') . ((int)$dt->format('Y') + 543);
}

/** ปีงบประมาณ (พ.ศ.) จากวันที่: ต.ค.-ธ.ค. = ปีถัดไป */
function fiscalYearBE($date)
{
    if (empty($date)) return '';
    $dt = ($date instanceof DateTime) ? $date : new DateTime($date);
    $m  = (int)$dt->format('n');          // 1-12
    $be = (int)$dt->format('Y') + 543;    // พ.ศ. ปฏิทิน
    return ($m >= 10) ? $be + 1 : $be;    // ต.ค.ขึ้นไป -> ปีงบถัดไป
}

$thaiMonths = [
    1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
    5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
    9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
];

/* ================== PARAMS (FILTER) ================== */
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';
$month    = (isset($_GET['month']) && $_GET['month'] !== '') ? (int)$_GET['month'] : 0;
$yearBE   = (isset($_GET['yearBE']) && $_GET['yearBE'] !== '') ? (int)$_GET['yearBE'] : 0;

$isExport     = isset($_GET['export']) && $_GET['export'] === 'excel';
$fiscalYearBE = (isset($_GET['fiscalYearBE']) && $_GET['fiscalYearBE'] !== '') ? (int)$_GET['fiscalYearBE'] : 0;

/* ================== PAGINATION PARAMS ================== */
$page  = isset($_GET['page'])  ? (int)$_GET['page']  : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

$allowedLimits = [5, 10, 25, 50, 100];
if (!in_array($limit, $allowedLimits)) {
    $limit = 10;
}
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ================== BUILD WHERE ================== */
$whereParts = ["m.deletedAt IS NULL"];
$params = [];

if ($isExport && $fiscalYearBE > 0) {
    /* ส่งออกตามปีงบประมาณ: 1 ต.ค. (FY-1) ถึงก่อน 1 ต.ค. (FY) */
    $fyCE = $fiscalYearBE - 543;
    $start        = sprintf('%04d-10-01', $fyCE - 1);
    $endExclusive = sprintf('%04d-10-01', $fyCE);

    $whereParts[] = "p.deathAt >= ?";
    $whereParts[] = "p.deathAt < ?";
    $params[] = $start;
    $params[] = $endExclusive;
} else {
    /* ค้นหาปกติ: เดือน / ปี (พ.ศ.) / ข้อความ */
    if ($month >= 1 && $month <= 12) {
        $whereParts[] = "MONTH(p.deathAt) = ?";
        $params[] = $month;
    }
    if ($yearBE > 0) {
        $whereParts[] = "YEAR(p.deathAt) = ?";
        $params[] = $yearBE - 543; // เก็บเป็น ค.ศ.
    }
    if ($search !== '') {
        $whereParts[] = "(m.firstName LIKE ? OR m.lastName LIKE ? OR d.deptName LIKE ? OR m.govType COLLATE Thai_CI_AI LIKE ?)";
        $like = "%{$search}%";
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }
}

$where = "WHERE " . implode(" AND ", $whereParts);

/* ส่วน SELECT / FROM ที่ใช้ร่วมกัน */
$selectCols = "
    SELECT
        m.id,
        m.memberCode,
        m.title,
        m.firstName,
        m.lastName,
        m.dateOfBirth,
        m.dateofApply,
        m.workingYear,
        m.govType,
        p.deathAt,
        d.deptName
";

$baseFrom = "
    FROM passMember p
    INNER JOIN member m
        ON p.memberIdDeath = m.id
    INNER JOIN department d
        ON d.deptID = m.deptID
    $where
";

/* ================== EXPORT EXCEL (.xls แบบ HTML table) ================== */
/* ส่งออก = ดึงทุกแถว ไม่แบ่งหน้า */
if ($isExport) {

    $sql = $selectCols . $baseFrom . " ORDER BY p.deathAt DESC, m.id DESC";

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $fname = $fiscalYearBE > 0
        ? "deceased_members_FY{$fiscalYearBE}.xls"
        : "deceased_members.xls";

    header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
    header("Content-Disposition: attachment; filename={$fname}");
    header("Pragma: no-cache");
    header("Expires: 0");

    echo "\xEF\xBB\xBF"; // UTF-8 BOM ให้ Excel อ่านภาษาไทยถูก
    ?>
    <html>
    <head><meta charset="UTF-8"></head>
    <body>
    <table border="1">
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>เลขที่</th>
                <th>คำนำหน้า</th>
                <th>ชื่อ-นามสกุล</th>
                <th>สำนัก/กอง/ศูนย์</th>
                <th>ประเภทเจ้าหน้าที่รัฐ</th>
                <th>วันเกิด</th>
                <th>วันที่สมัคร</th>
                <th>บรรจุเข้ารับราชการ</th>
                <th>วันที่เสียชีวิต</th>
                <th>ปีงบประมาณ</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])) ?></td>
                <td><?= htmlspecialchars($row['deptName']) ?></td>
                <td><?= htmlspecialchars($row['govType']) ?></td>
                <td><?= toBE($row['dateOfBirth']) ?></td>
                <td><?= toBE($row['dateofApply']) ?></td>
                <td><?= toBE($row['workingYear']) ?></td>
                <td><?= toBE($row['deathAt']) ?></td>
                <td><?= fiscalYearBE($row['deathAt']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </body>
    </html>
    <?php
    exit; // สำคัญ: หยุดก่อน render หน้าเว็บปกติ
}

/* ================== COUNT TOTAL (สำหรับแบ่งหน้า) ================== */
$sqlCount  = "SELECT COUNT(*) AS total " . $baseFrom;
$stmtCount = sqlsrv_query($conn, $sqlCount, $params);
if ($stmtCount === false) {
    die(print_r(sqlsrv_errors(), true));
}
$rowCount   = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$totalRows  = (int)$rowCount['total'];
$totalPages = $limit > 0 ? (int)ceil($totalRows / $limit) : 1;

/* ================== DATA QUERY (แบ่งหน้า) ================== */
$sql = $selectCols . $baseFrom . "
    ORDER BY p.deathAt DESC, m.id DESC
    OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";

$paramsData = array_merge($params, [$offset, $limit]);
$stmt = sqlsrv_query($conn, $sql, $paramsData);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

/* default ปีงบประมาณปัจจุบัน สำหรับช่อง export */
$nowMonth = (int)date('n');
$nowBE    = (int)date('Y') + 543;
$currentFiscalBE = ($nowMonth >= 10) ? $nowBE + 1 : $nowBE;

/* query string สำหรับลิงก์แบ่งหน้า (พา filter ไปด้วย) */
$filterQuery = '&search=' . urlencode($search)
    . ($month > 0 ? '&month=' . $month : '')
    . ($yearBE > 0 ? '&yearBE=' . $yearBE : '')
    . '&limit=' . $limit;
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อสมาชิกผู้เสียชีวิต</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    /* ================= LAYOUT (responsive) ================= */
    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
    }

    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    .sidebar {
        position: fixed !important;
        top: 64px;
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);
        z-index: 1500;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }

    .content {
        margin-left: 240px;
        padding: 80px 24px 24px;
        transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed {
        transform: translateX(-240px);
    }

    .content.expanded {
        margin-left: 0;
    }

    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 0 0 20px;
    }

    .page-title {
        font-size: 28px;
        color: #34495e;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    /* ================= CONTROLS ================= */
    .list-controls {
        display: flex;
        justify-content: flex-start;
        align-items: flex-end;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .ctrl {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .ctrl label {
        font-size: 13px;
        font-weight: 600;
        color: #555;
    }

    .list-controls input,
    .list-controls select {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .search-input {
        width: 360px;
        max-width: 100%;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-search {
        background: #0d6efd;
        color: #fff;
    }

    .btn-search:hover {
        background: #0b5ed7;
    }

    .btn-reset {
        background: #6c757d;
        color: #fff;
    }

    .btn-reset:hover {
        background: #5c636a;
    }

    .btn-excel {
        background: #1d6f42;
        color: #fff;
    }

    .btn-excel:hover {
        background: #18583a;
    }

    .export-bar {
        display: flex;
        align-items: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 14px;
        background: #fff;
        border: 1px solid #e3e6ea;
        border-radius: 10px;
    }

    /* ================= TABLE ================= */
    .table-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        min-width: 1000px;
        /* scrolls horizontally on smaller screens (เหมือนหน้า user) */
    }

    .data-table th,
    .data-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
        white-space: nowrap;
    }

    .data-table th {
        background: #f4f6f8;
        font-weight: bold;
    }

    .data-table tr:hover {
        background: #f9f9f9;
    }

    .fy-badge {
        background: #eef3ff;
        color: #1b4fd6;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: bold;
    }

    .total-text {
        margin: 0 0 12px;
        font-size: 14px;
        color: #444;
    }

    /* ================= TABLE FOOTER (Material style) ================= */
    .table-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 18px;
        padding: 14px 10px;
        font-size: 14px;
        color: #444;
        flex-wrap: wrap;
    }

    .table-footer .rows-per-page {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .table-footer select {
        border: none;
        background: transparent;
        font-size: 14px;
        color: #222;
        padding: 4px 22px 4px 6px;
        cursor: pointer;
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='%23555'><path d='M7 10l5 5 5-5z'/></svg>");
        background-repeat: no-repeat;
        background-position: right 4px center;
    }

    .table-footer select:focus {
        outline: none;
    }

    .table-footer .range-text {
        color: #444;
    }

    .table-footer .nav-group {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .table-footer .nav-btn {
        border: none;
        background: transparent;
        color: #444;
        width: 34px;
        height: 34px;
        line-height: 34px;
        text-align: center;
        border-radius: 50%;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.2s;
        font-size: 18px;
    }

    .table-footer .nav-btn:hover {
        background: rgba(0, 0, 0, 0.06);
    }

    .table-footer .nav-btn.disabled {
        color: #ccc;
        pointer-events: none;
    }

    /* ================= TABLET ================= */
    @media (max-width: 1024px) {
        .content {
            margin-left: 0;
            padding: 80px 16px 16px;
        }
    }

    /* ================= MOBILE (ตารางเลื่อนแนวนอน เหมือนหน้า user) ================= */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .content {
            margin-left: 0;
            padding: 80px 14px 14px;
        }

        .page-title {
            font-size: 22px;
        }

        .list-controls {
            justify-content: stretch;
        }

        .ctrl,
        .list-controls form {
            width: 100%;
        }

        .list-controls select,
        .search-input,
        .ctrl input {
            width: 100%;
        }

        .export-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .table-footer {
            justify-content: center;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/disable-devtools.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="content">

        <div class="page-header">
            <h2 class="page-title" style='text-align:center'>รายชื่อสมาชิกผู้เสียชีวิต</h2>
        </div>

        <!-- ===== ค้นหา ตามเดือน/ปี + ข้อความ ===== -->
        <form method="GET" class="list-controls">
            <!-- ค้นหาใหม่ให้กลับไปหน้า 1 แต่คงค่า limit ไว้ -->
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <div class="ctrl">
                <label for="month">เดือนที่เสียชีวิต</label>
                <select name="month" id="month">
                    <option value="">-- ทุกเดือน --</option>
                    <?php foreach ($thaiMonths as $num => $name): ?>
                    <option value="<?= $num ?>" <?= $month === $num ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="ctrl">
                <label for="yearBE">ปี (พ.ศ.)</label>
                <input type="number" name="yearBE" id="yearBE" placeholder="เช่น <?= $nowBE ?>"
                    value="<?= $yearBE > 0 ? $yearBE : '' ?>" style="width:140px;">
            </div>

            <div class="ctrl">
                <label for="search">ค้นหา</label>
                <input type="search" name="search" id="search" class="search-input"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="ชื่อ นามสกุล สำนัก/กอง/ศูนย์ ประเภทเจ้าหน้าที่รัฐ">
            </div>

            <button type="submit" class="btn btn-search">
                <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
            </button>
            <a href="?" class="btn btn-reset">ล้างตัวกรอง</a>
        </form>

        <!-- ===== Export Excel ตามปีงบประมาณ ===== -->
        <form method="GET" class="export-bar">
            <input type="hidden" name="export" value="excel">
            <div class="ctrl">
                <label for="fiscalYearBE">ปีงบประมาณ (พ.ศ.) — นับ ต.ค. ถึง ก.ย.</label>
                <input type="number" name="fiscalYearBE" id="fiscalYearBE"
                    value="<?= $currentFiscalBE ?>" style="width:160px;">
            </div>
            <button type="submit" class="btn btn-excel">
                <i class="fa-solid fa-file-excel"></i> ส่งออก Excel ตามปีงบประมาณ
            </button>
        </form>

        <p class="total-text">พบทั้งหมด <strong><?= number_format($totalRows) ?></strong> รายการ</p>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>รหัสสมาชิก</th>
                        <th>คำนำหน้า</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>สำนัก/กอง/ศูนย์</th>
                        <th>ประเภทเจ้าหน้าที่รัฐ</th>
                        <th>วันเกิด</th>
                        <th>วันที่สมัคร</th>
                        <th>วันที่เสียชีวิต</th>
                        <th>ปีงบประมาณ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalRows > 0): ?>
                    <?php $i = $offset + 1; ?>
                    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                    <tr>
                        <td data-label="ลำดับ"><?= $i++ ?></td>
                        <td data-label="รหัสสมาชิก"><?= $row['memberCode'] ?></td>
                        <td data-label="คำนำหน้า"><?= htmlspecialchars($row['title']) ?></td>
                        <td data-label="ชื่อ-นามสกุล"><?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])) ?></td>
                        <td data-label="สำนัก/กอง/ศูนย์"><?= htmlspecialchars($row['deptName']) ?></td>
                        <td data-label="ประเภทเจ้าหน้าที่รัฐ"><?= htmlspecialchars($row['govType']) ?></td>
                        <td data-label="วันเกิด"><?= toBE($row['dateOfBirth']) ?></td>
                        <td data-label="วันที่สมัคร"><?= toBE($row['dateofApply']) ?></td>
                        <td data-label="วันที่เสียชีวิต"><?= toBE($row['deathAt']) ?></td>
                        <td data-label="ปีงบประมาณ"><span class="fy-badge"><?= fiscalYearBE($row['deathAt']) ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="10" style="text-align:center;">ไม่พบข้อมูล</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php
            $startRow = $totalRows > 0 ? $offset + 1 : 0;
            $endRow   = min($offset + $limit, $totalRows);
            ?>
            <div class="table-footer">

                <form method="GET" id="limitForm" class="rows-per-page">
                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                    <input type="hidden" name="month" value="<?= $month > 0 ? $month : '' ?>">
                    <input type="hidden" name="yearBE" value="<?= $yearBE > 0 ? $yearBE : '' ?>">
                    <label for="limitSelect">รายการต่อหน้า:</label>
                    <select name="limit" id="limitSelect" onchange="this.form.submit()">
                        <?php foreach ($allowedLimits as $l): ?>
                        <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <span class="range-text"><?= $startRow ?>-<?= $endRow ?> จาก <?= $totalRows ?></span>

                <div class="nav-group">
                    <?php if ($page > 1): ?>
                    <a class="nav-btn" href="?page=<?= $page - 1 ?><?= $filterQuery ?>" title="ก่อนหน้า">‹</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">‹</span>
                    <?php endif; ?>

                    <?php if ($page < $totalPages): ?>
                    <a class="nav-btn" href="?page=<?= $page + 1 ?><?= $filterQuery ?>" title="ถัดไป">›</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">›</span>
                    <?php endif; ?>
                </div>

            </div>

        </div>

    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

</html>