<?php
/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';

session_set_cookie_params([
    'path' => '/',
    'httponly' => true
]);

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
} else if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'MainAdmin') {
    header("Location: /frontend/dashboard/dashboard.php");
    exit;
}

/* ================== PARAM ================== */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

$allowedLimits = [5, 10, 25, 50, 100];
if (!in_array($limit, $allowedLimits)) {
    $limit = 10;
}

if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ================== SEARCH CONDITION ================== */
$where  = "WHERE deletedAt IS NULL AND firstName != 'แอดมินหลัก' AND lastName != 'แอดมินหลัก'";
$params = [];

if ($search !== '') {
    $where = "WHERE (firstName LIKE ? OR lastName LIKE ? OR idCard LIKE ? OR role LIKE ? OR phoneNumber LIKE ? OR govType LIKE ? OR phoneOffice LIKE ?) AND deletedAt IS NULL";
    $like = "%{$search}%";
    $params = [$like, $like, $like, $like, $like, $like, $like];
}

/* ================== COUNT TOTAL ================== */
$sqlCount = "SELECT COUNT(*) AS total FROM users $where";
$stmtCount = sqlsrv_query($conn, $sqlCount, $params);
if ($stmtCount === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$totalRows  = $rowCount['total'];
$totalPages = ceil($totalRows / $limit);

/* ================== DATA QUERY ================== */
$sql = "
    SELECT *
    FROM users
    $where
    ORDER BY id DESC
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
    <title>User</title>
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

    /* ================= LIST CONTROLS ================= */
    .list-controls {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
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
        min-width: 760px;
        /* keep columns readable; scrolls horizontally on small screens */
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

    /* Modal */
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
        max-width: 90%;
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

    .swal-toast-below-navbar {
        margin-top: 80px;
    }

    /* ================= MOBILE ================= */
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

        .list-controls select,
        .search-input {
            width: 100%;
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
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="content">

        <div class="page-header">
            <h2 class="page-title" style='text-align:center'>รายชื่อผู้ใช้</h2>
            <div class="header-action">
                <a href="/frontend/user/create.php" class="btn-add">+ เพิ่มผู้ใช้</a>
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
            <!-- ค้นหา -->
            <form method="GET" id="searchForm">
                <input type="hidden" name="limit" value="<?= $limit ?>">
                <input type="search" name="search" id="searchInput" class="search-input"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน โทรศัพท์มือถือ ประเภทเจ้าหน้าที่รัฐ เบอร์โต๊ะทำงาน"
                    autocomplete="off">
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
                        <th>โทรศัพท์</th>
                        <th>เพศ</th>
                        <th>ประเภทเจ้าหน้าที่รัฐ</th>
                        <th>เบอร์โต๊ะทำงาน</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalRows > 0): ?>
                    <?php $i = $offset + 1; ?>
                    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['title']); ?></td>
                        <td><?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])); ?></td>
                        <td><?= htmlspecialchars($row['idCard']); ?></td>
                        <td><?= htmlspecialchars($row['phoneNumber']); ?></td>
                        <td><?= $row['sex'] === 'male' ? 'ชาย' : ($row['sex'] === 'female' ? 'หญิง' : '-') ?></td>
                        <td><?= htmlspecialchars($row['govType']); ?></td>
                        <td><?= htmlspecialchars($row['phoneOffice']); ?></td>
                        <td>
                            <?php if ($_SESSION['user_id'] != $row['id']): ?>
                            <a href="update.php?id=<?= $row['id']; ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="#" class="btn-delete" onclick="openDeleteModal(event, <?= $row['id']; ?>)">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">ไม่พบข้อมูล</td>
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
                    <a class="nav-btn" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>" title="ก่อนหน้า">‹</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">‹</span>
                    <?php endif; ?>

                    <?php if ($page < $totalPages): ?>
                    <a class="nav-btn" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>" title="ถัดไป">›</a>
                    <?php else: ?>
                    <span class="nav-btn disabled">›</span>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </div>

    <!-- Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="deleteMessage"></p>
            <div class="modal-actions">
                <button id="confirmDelete" class="btn-del">ลบ</button>
                <button id="cancelDelete" class="btn-cancel">ยกเลิก</button>
            </div>
        </div>
    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
const modal = document.getElementById('deleteModal');
const deleteMessage = document.getElementById('deleteMessage');
const confirmDeleteBtn = document.getElementById('confirmDelete');
const cancelDeleteBtn = document.getElementById('cancelDelete');
let deleteId = null;

function openDeleteModal(e, id) {
    e.preventDefault();
    deleteId = id;
    deleteMessage.textContent = `Are you sure you want to delete Id ${id}?`;
    modal.style.display = 'block';
}

confirmDeleteBtn.addEventListener('click', () => {
    if (deleteId !== null) {
        window.location.href = `/backend/function/user/delete/delete.php?id=${deleteId}`;
    }
});

cancelDeleteBtn.addEventListener('click', () => {
    modal.style.display = 'none';
});

document.querySelector('.close').addEventListener('click', () => {
    modal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target == modal) {
        modal.style.display = 'none';
    }
});
</script>
<script>
let searchTimer = null;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 500);
});
</script>

</html>