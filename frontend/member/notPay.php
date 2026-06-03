<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";

include __DIR__ . '/../../backend/connection/conndb.php';

if (!isset($_GET['id']) || $_GET['id'] === '') {
    die("Id Not Found");
}
$id = (int)$_GET['id'];


// ==================== Fetch Member ====================
$sql = "
SELECT *
FROM member 
WHERE id = ?
";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$member = null;

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (!$member) {
        $member = $row;
    }
}

// กันหน้าขาว ถ้าไม่เจอ member
if (!$member) {
    die("ไม่พบข้อมูลสมาชิก (id = " . htmlspecialchars($id) . ")");
}

$bodyId = $member['bodyId'] ?? 0;

/* ================= PAGINATION PARAM ================= */
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$offset = ($page - 1) * $limit;

// ================= SEARCH FILTER =================
$searchSql = '';
$params = [$id, $bodyId];

if ($search !== '') {
    $searchSql = " AND (m.firstName LIKE ? OR m.lastName LIKE ? OR p.bodyId LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

/* ================= COUNT TOTAL ROW ================= */
$countSql = "
SELECT COUNT(*) AS total
FROM passMember p
LEFT JOIN bodyPassPay b
    ON p.bodyId = b.bodyID
       AND b.memberID = ?
       AND b.deletedAt IS NULL
INNER JOIN member m
    ON m.id = p.memberIdDeath
WHERE b.bodyID IS NULL       
  AND p.bodyId >= ? $searchSql
";

$countStmt = sqlsrv_query($conn, $countSql, $params);
if ($countStmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$totalRows = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC)['total'];
$totalPages = max(1, ceil($totalRows / $limit));

/* ================= FETCH DATA ================= */
$dataSql = "
SELECT p.*, m.* , p.bodyId AS BodyID
FROM passMember p
LEFT JOIN bodyPassPay b
    ON p.bodyId = b.bodyID
       AND b.memberID = ?
       AND b.deletedAt IS NULL
INNER JOIN member m
    ON m.id = p.memberIdDeath
WHERE b.bodyID IS NULL       
  AND p.bodyId >= ? $searchSql
ORDER BY p.bodyId ASC
OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";

$stmt = sqlsrv_query($conn, $dataSql,  array_merge($params, [$offset, $limit]));

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Not Payment</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    /* ===== NAVBAR ===== */
    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    /* ===== SIDEBAR ===== */
    /* เอา !important ออก เพื่อให้ JS toggle ทำงานได้ */
    .sidebar {
        position: fixed;
        top: 64px;
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);
        z-index: 1500;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }

    .sidebar.collapsed {
        transform: translateX(-240px);
    }

    /* ===== CONTENT ===== */
    .content {
        margin-left: 240px;
        padding-top: 64px;
        transition: margin-left 0.3s ease;
    }

    /* desktop: ตอนยุบ sidebar ดึง content ชิดซ้าย */
    .content.expanded {
        margin-left: 0;
    }

    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 20px;
    }

    .page-title {
        font-size: 28px;
        color: #34495e;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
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

    .btn-add:hover {
        background: #218838;
    }

    .table-container {
        margin: 20px;
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    .data-table th,
    .data-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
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

    .pagination {
        display: flex;
        justify-content: center;
        margin: 20px 0;
        gap: 6px;
    }

    .pagination a,
    .pagination span {
        padding: 8px 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
    }

    .pagination a:hover {
        background: #007bff;
        color: #fff;
    }

    .pagination .active {
        background: #007bff;
        color: #fff;
        border-color: #007bff;
    }

    .pagination .disabled {
        color: #aaa;
        border-color: #eee;
    }

    /* Modal CSS */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 15% auto;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        text-align: center;
    }

    .modal-actions {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .close {
        float: right;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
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

    /* ดัน SweetAlert2 toast ลงต่ำกว่า navbar */
    .swal2-container.swal2-top-end {
        top: 80px !important;
    }

    /* ===== RESPONSIVE: TABLET (≤ 1024px) ===== */
    @media (max-width: 1024px) {
        .content {
            margin-left: 0;
        }
    }

    /* ===== RESPONSIVE: MOBILE (≤ 768px) ===== */
    @media (max-width: 768px) {
        .page-title {
            font-size: 18px;
            padding: 8px 12px;
        }

        .page-header {
            margin: 12px;
        }

        .content {
            margin-left: 0;
        }

        /* แถบเครื่องมือ (ไปหน้า/จำนวน/ค้นหา) เรียงลงเต็มความกว้าง */
        .toolbar {
            flex-direction: column;
            align-items: stretch !important;
            margin: 12px !important;
            gap: 8px !important;
        }

        .toolbar form,
        .toolbar input,
        .toolbar select {
            width: 100% !important;
            box-sizing: border-box;
        }

        /* ตารางเลื่อนแนวนอนได้แทนการบีบจนอ่านไม่ออก */
        .table-container {
            margin: 12px;
        }

        .data-table {
            min-width: 700px;
        }

        .data-table th,
        .data-table td {
            padding: 8px 6px;
            font-size: 13px;
            white-space: nowrap;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }

        .pagination a,
        .pagination span {
            padding: 6px 10px;
            font-size: 13px;
        }

        .modal-content {
            width: 90%;
            margin: 30% auto;
        }
    }

    /* ===== MOBILE เล็ก (≤ 480px) ===== */
    @media (max-width: 480px) {
        .page-title {
            font-size: 16px;
        }
    }
    </style>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/disable-devtools.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <br>
    <br>
    <br>

    <div class="page-header">
        <h2 class="page-title">ศพที่ค้างชำระแล้วของ ID : <?= htmlspecialchars($id) ?> ชื่อ -
            นามสกุล : <?= htmlspecialchars($member['firstName'] ?? '') ?> <?= htmlspecialchars($member['lastName'] ?? '') ?> </h2>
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
        timerProgressBar: true
    });
    </script>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="toolbar" style="margin:20px; display:flex; justify-content:flex-end; gap:10px;">
        <form method="GET" id="pageForm" style="display:flex;align-items:center;gap:6px;">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <label>ไปหน้า</label>
            <input type="number" name="page" min="1" max="<?= $totalPages ?>" value="<?= $page ?>"
                style="width:70px;padding:6px;border-radius:6px;border:1px solid #ccc;">
        </form>

        <!-- เลือกจำนวน -->
        <form method="GET" id="limitForm">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <select name="limit" onchange="this.form.submit()"
                style="padding:10px;border-radius:6px;border:1px solid #ccc;">
                <?php foreach ([5 ,10,25,50,100] as $l): ?>
                <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>>
                    <?= $l ?> รายการ
                </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ค้นหา -->
        <form method="GET" id="searchForm">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <input type="search" name="search" id="searchInput" value="<?= htmlspecialchars($search) ?>"
                placeholder="ค้นหา ชื่อ-นามสกุล เลขที่ศพ"
                style="padding:10px;width:300px;border-radius:6px;border:1px solid #ccc;" autocomplete="off">
        </form>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>เลขที่</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>เลขบัตรประชาชน</th>
                    <th>วันที่มรณะภาพ</th>
                    <th>เพศ</th>
                    <th>ประเภทเจ้าหน้าที่รัฐ</th>
                    <th>ศพที่</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalRows > 0): ?>
                <?php $i = $offset + 1; ?>
                <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['title'] ?? ''); ?></td>
                    <td>
                        <?= htmlspecialchars(trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''))); ?>
                    </td>
                    <td><?= empty($row['idCard']) ? '-' : htmlspecialchars($row['idCard']); ?></td>
                    <td>
                        <?php
if (isset($row['deathAt']) && $row['deathAt'] !== null) {
    $dt = $row['deathAt'];
    $day = $dt->format('d');
    $month = $dt->format('m');
    $year = $dt->format('Y') + 543;
    echo "{$day}/{$month}/{$year}";
} else {
    echo "-";
}
?>
                    </td>
                    <td><?= $row['sex'] === 'male' ? 'ชาย' : ($row['sex'] === 'female' ? 'หญิง' : '-') ?></td>
                    <td><?= htmlspecialchars($row['govType'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['BodyID'] ?? ''); ?></td>
                </tr>
                <?php endwhile; ?>

                <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align:center;">ไม่พบข้อมูล</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?id=<?= $id ?>&page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>">
                « ก่อนหน้า
            </a>
            <?php else: ?>
            <span class="disabled">« ก่อนหน้า</span>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p == $page): ?>
            <span class="active"><?= $p ?></span>
            <?php else: ?>
            <a href="?id=<?= $id ?>&page=<?= $p ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>">
                <?= $p ?>
            </a>
            <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
            <a href="?id=<?= $id ?>&page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>">
                ถัดไป »
            </a>
            <?php else: ?>
            <span class="disabled">ถัดไป »</span>
            <?php endif; ?>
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
let pageTimer = null;
const pageInput = document.querySelector('#pageForm input[name="page"]');
const pageForm = document.getElementById('pageForm');

pageInput.addEventListener('input', () => {
    clearTimeout(pageTimer);
    pageTimer = setTimeout(() => {
        if (pageInput.value !== '') {
            pageForm.submit();
        }
    }, 700);
});
</script>
<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
</html>