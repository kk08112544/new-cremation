<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";
?>
<?php
/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

/* ================== PARAM ================== */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

// รับสถานะเป็นค่าเดียว แล้ว wrap เป็น array เพื่อให้ logic กรองเดิมใช้ได้
$statusVal = isset($_GET['status']) ? trim($_GET['status']) : '';
$selectedStatus = ($statusVal !== '' && $statusVal !== 'ทั้งหมด') ? [$statusVal] : [];

$allowedLimits = [5, 10, 25, 50, 100];
if (!in_array($limit, $allowedLimits)) {
    $limit = 10;
}

if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ================== SEARCH CONDITION ================== */
$whereParts = [];
$params = [];

$whereParts[] = "m.deletedAt IS NULL";

/* SEARCH */
if ($search !== '') {
    $whereParts[] = "(m.id LIKE ? OR m.memberCode LIKE ? OR title LIKE ?
        OR firstName LIKE ? OR lastName LIKE ?
        OR idCard LIKE ? OR dep.deptName LIKE ?
        OR m.govType COLLATE Thai_CI_AI LIKE ?
        OR d.type LIKE ?
        OR mobilephone LIKE ?  OR telephone LIKE ? OR sex LIKE ? OR m.status LIKE ?)";

    $like = "%{$search}%";
    $params = array_fill(0, 13, $like);
}

/* STATUS */
if (!empty($selectedStatus) && !in_array('ทั้งหมด', $selectedStatus)) {
    $statusConditions = [];

    foreach ($selectedStatus as $st) {
        switch ($st) {
            case 'ปกติ':
                $statusConditions[] = "(p.deathAt IS NULL AND m.status='ปกติ')";
                break;
            case 'เสียชีวิต':
                $statusConditions[] = "(p.deathAt IS NOT NULL AND m.status='เสียชีวิต')";
                break;
            case 'ลาออก':
                $statusConditions[] = "(m.status='ลาออก')";
                break;
            case 'ตัดออก':
                $statusConditions[] = "(m.status='ตัดออก')";
                break;
        }
    }

    if ($statusConditions) {
        $whereParts[] = "(" . implode(" OR ", $statusConditions) . ")";
    }
}

$where = "WHERE " . implode(" AND ", $whereParts);

/* ================== COUNT TOTAL ================== */
$sqlCount = "
    SELECT COUNT(DISTINCT m.id) AS total
    FROM member m
    LEFT JOIN passMember p ON p.memberCode = m.memberCode
    LEFT JOIN depositType d ON d.id = m.depositTypeId
    LEFT JOIN department dep ON dep.deptID = m.deptID
    $where
";

$stmtCount = sqlsrv_query($conn, $sqlCount, $params);
if ($stmtCount === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$totalRows  = $rowCount['total'];
$totalPages = ceil($totalRows / $limit);

/* ================== DATA QUERY ================== */
$sql = "
    SELECT
        m.*,
        p.memberCode AS p_memberCode,
        p.deathAt, d.type,
        dep.*
    FROM member m
    LEFT JOIN passMember p ON p.memberCode = m.memberCode
    LEFT JOIN depositType d ON d.id =  m.depositTypeId
    LEFT JOIN department dep ON dep.deptID = m.deptID
    $where
    ORDER BY m.id DESC
    OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";

$paramsData = array_merge($params, [$offset, $limit]);
$stmt = sqlsrv_query($conn, $sql, $paramsData);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member</title>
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

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 64px;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 1400;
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

    .header-action {
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }

    .btn-add {
        background: #28a745;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-add:hover {
        background: #218838;
    }

    .btn-cancel {
        background: #dc3545;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    /* ================= LIST CONTROLS ================= */
    .list-controls {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .list-controls input,
    .list-controls select {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .search-input {
        width: 700px;
        max-width: 100%;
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
        min-width: 1100px;
        /* 16 columns - scrolls horizontally on smaller screens (เหมือนหน้า user) */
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

    .btn-edit {
        background: #007bff;
    }

    .btn-del {
        background: #fd7e14;
        color: #fff;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }

    .btn-delete {
        color: #dc3545;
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

    /* Toast */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #22c55e;
        color: #fff;
        padding: 14px 20px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.4s ease;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .swal2-container.swal2-top-end {
        top: 80px !important;
    }

    /* ================= TABLET (รองรับการเลื่อนแนวนอน) ================= */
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

        .sidebar-overlay.show {
            display: block;
        }

        .page-title {
            font-size: 22px;
        }

        .header-action {
            justify-content: stretch;
        }

        .header-action .btn-add {
            width: 100%;
            text-align: center;
        }

        .list-controls {
            justify-content: stretch;
        }

        .list-controls form {
            width: 100%;
        }

        .list-controls #statusForm {
            justify-content: space-between;
        }

        .list-controls select,
        .search-input {
            width: 100%;
        }

        /* ย่อ placeholder บนมือถือให้พอดีช่องมากขึ้น */
        .search-input::placeholder {
            font-size: 12px;
        }

        .table-footer {
            justify-content: center;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/disable-devtools.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="content">

        <div class="page-header">
            <h2 class="page-title" style='text-align:center'>รายชื่อสมาชิก</h2>
            <div class="header-action">
                <a href="/frontend/member/create.php" class="btn-add">+ เพิ่มสมาชิก</a>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
        <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "<?= htmlspecialchars($_SESSION['success'], ENT_QUOTES) ?>",
            showConfirmButton: false,
            timer: 3000,
            customClass: {
                popup: 'swal-toast-below-navbar'
            }
        });
        </script>
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <div class="list-controls">

            <!-- สถานะสมาชิก (dropdown เลือกทีละสถานะ) -->
            <form method="GET" id="statusForm" style="display:flex;align-items:center;gap:6px;">
                <input type="hidden" name="limit" value="<?= $limit ?>">
                <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                <label style="font-weight:600;">สถานะ:</label>
                <?php
                $statuses = ['ทั้งหมด', 'ปกติ', 'เสียชีวิต', 'ลาออก', 'ตัดออก'];
                $currentStatus = $selectedStatus[0] ?? 'ทั้งหมด';
                ?>
                <select name="status" onchange="this.form.submit()" style="min-width:160px;padding:10px;">
                    <?php foreach ($statuses as $st): ?>
                    <option value="<?= $st ?>" <?= $currentStatus === $st ? 'selected' : '' ?>>
                        <?= $st ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <!-- ค้นหา -->
            <form method="GET" id="searchForm">
                <input type="hidden" name="status" value="<?= htmlspecialchars($selectedStatus[0] ?? '') ?>">
                <input type="hidden" name="limit" value="<?= $limit ?>">
                <input type="search" name="search" id="searchInput" class="search-input"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน สำนัก/กอง/ศูนย์ โทรศัพท์มือถือ โทรศัพท์บ้าน ประเภทเจ้าหน้าที่รัฐ"
                    autocomplete="off">
            </form>

        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                       
                        <th>รหัสสมาชิก</th>
                        <th>คำนำหน้า</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>เลขบัตรประชาชน</th>
                        <th>สำนัก/กอง/ศูนย์</th>
                        <th>เบอร์โทรศัพท์มือถือ</th>
                        <th>เบอร์โทรศัพท์บ้าน</th>
                        <th>เพศ</th>
                        <th>ประเภทเจ้าหน้าที่รัฐ</th>
                        <th>รายการ</th>
                        <th>สถานะ</th>
                        <th>หมายเหตุ</th>
                        <th>ใบสมัคร</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalRows > 0): ?>
                    <?php $i = $offset + 1; ?>
                    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                    <tr>
                        <td data-label="ลำดับ"><?= $i++; ?></td>
                       
                        <td data-label="รหัสสมาชิก"><?= htmlspecialchars($row['memberCode']); ?></td>
                        <td data-label="คำนำหน้า"><?= htmlspecialchars($row['title']); ?></td>
                        <td data-label="ชื่อ-นามสกุล"><?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])); ?></td>
                        <td data-label="เลขบัตรประชาชน"><?= empty($row['idCard']) ? '-' : htmlspecialchars($row['idCard']); ?></td>
                        <td data-label="สำนัก/กอง/ศูนย์"><?= htmlspecialchars($row['deptName']); ?></td>
                        <td data-label="เบอร์โทรศัพท์มือถือ"><?=empty($row['mobilephone']) ? '-' : htmlspecialchars($row['mobilephone']); ?></td>
                        <td data-label="เบอร์โทรศัพท์บ้าน"><?= empty($row['telephone']) ? '-' : htmlspecialchars($row['telephone']); ?></td>
                        <td data-label="เพศ"><?= $row['sex'] === 'male' ? 'ชาย' : ($row['sex'] === 'female' ? 'หญิง' : '-') ?></td>
                        <td data-label="ประเภทเจ้าหน้าที่รัฐ"><?= htmlspecialchars($row['govType']); ?></td>
                        <td data-label="รายการ">
                            <?php if ($row['govType'] === 'สมาชิกนอกราชการ' && $row['deathAt'] === null && $row['status'] === 'ปกติ'): ?>
                            <a href="payById.php?id=<?= $row['id']; ?>" class="text-success"
                                style="text-decoration: underline;">
                                <i class="fa-solid fa-circle-check"></i>
                            </a>
                            <a href="notPay.php?id=<?= $row['id']; ?>" class="text-danger">
                                <i class="fa-solid fa-xmark" style="color: red; font-size: 24px;"></i>
                            </a>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td data-label="สถานะ">
                            <?php
                            $status = $row['status'];
                            $styles = [
                                'ลาออก'   => 'background:#fdecea;color:#c62828;',
                                'ปกติ'    => 'background:#e8f5e9;color:#2e7d32;',
                                'เสียชีวิต' => 'background:#eeeeee;color:#000;',
                                'ตัดออก'  => 'background:#fff8e1;color:#f9a825;',
                            ];
                            if (isset($styles[$status])): ?>
                            <span style="<?= $styles[$status] ?>padding:2px 8px;border-radius:12px;font-size:13px;font-weight:bold;">
                                <?= htmlspecialchars($status) ?>
                            </span>
                            <?php else: ?>
                            <?= htmlspecialchars($status) ?>
                            <?php endif; ?>
                        </td>
                        <td data-label="หมายเหตุ"><?= empty($row['mark']) ? '-' : htmlspecialchars($row['mark']); ?></td>
                        <td data-label="เอกสาร">
                            <?php if (!empty($row['fileUrl'])): ?>
                            <a href="/<?= htmlspecialchars(ltrim($row['fileUrl'], '/')) ?>" target="_blank" title="เปิดไฟล์ใบสมัคร">
                                <i class="fa-solid fa-file-pdf" style="color:#dc3545; font-size:20px;"></i>
                            </a>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td data-label="จัดการ">
                            <a href="view.php?id=<?= $row['id']; ?>">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="16" style="text-align:center;">ไม่พบข้อมูล</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php
            $startRow = $totalRows > 0 ? $offset + 1 : 0;
            $endRow   = min($offset + $limit, $totalRows);
            $statusQuery = !empty($selectedStatus) ? '&status=' . urlencode($selectedStatus[0]) : '';
            ?>
            <div class="table-footer">

                <form method="GET" id="limitForm" class="rows-per-page">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($selectedStatus[0] ?? '') ?>">
                    <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                    <label for="limitSelect">รายการต่อหน้า:</label>
                    <select name="limit" id="limitSelect" onchange="this.form.submit()">
                        <?php foreach ([5, 10, 25, 50, 100] as $l): ?>
                        <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <span class="range-text"><?= $startRow ?>-<?= $endRow ?> จาก <?= $totalRows ?></span>

                <div class="nav-group">
                    <?php if ($page > 1): ?>
                    <a class="nav-btn" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?><?= $statusQuery ?>" title="ก่อนหน้า">‹</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">‹</span>
                    <?php endif; ?>

                    <?php if ($page < $totalPages): ?>
                    <a class="nav-btn" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?><?= $statusQuery ?>" title="ถัดไป">›</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">›</span>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
let searchTimer = null;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 500);
});
</script>
<script>
/* สลับ placeholder: จอใหญ่ข้อความเต็ม / มือถือข้อความสั้นเพื่อให้แสดงครบบรรทัด */
(function () {
    const input = document.getElementById('searchInput');
    const full  = 'ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน สำนัก/กอง/ศูนย์ โทรศัพท์มือถือ โทรศัพท์บ้าน ประเภทเจ้าหน้าที่รัฐ';
    const short = 'ค้นหา ชื่อ-นามสกุล, เลขบัตร, เบอร์โทร...';

    function setPlaceholder() {
        if (!input) return;
        input.placeholder = window.innerWidth <= 768 ? short : full;
    }

    setPlaceholder();
    window.addEventListener('resize', setPlaceholder);
})();
</script>
<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>

</html>