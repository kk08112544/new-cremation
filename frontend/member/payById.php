<?php
// ===== แสดง error ระหว่าง dev จะได้ไม่เจอหน้าขาวเปล่า =====
// ปิดบรรทัดนี้บน production ได้
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";
?>
<?php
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

// ===== กันหน้าขาว: ถ้าไม่เจอ member ให้แจ้งชัด ๆ แทนการ crash =====
if (!$member) {
    die("ไม่พบข้อมูลสมาชิก (id = " . htmlspecialchars($id) . ")");
}

// ใช้ ?? กัน warning กรณีคอลัมน์ bodyId เป็น null
$bodyId = $member['bodyId'] ?? 0;

/* ================= PAGINATION PARAM ================= */
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$offset = ($page - 1) * $limit;
$searchDateRange = isset($_GET['searchDateRange']) ? trim($_GET['searchDateRange']) : '';
$startDate = null;
$endDate   = null;

if ($searchDateRange) {

    // แยกกรณี range: "dd/mm/yyyy - dd/mm/yyyy"
    if (strpos($searchDateRange, ' - ') !== false) {
        [$startStr, $endStr] = explode(' - ', $searchDateRange);

        $startDate = parseThaiDateToAD($startStr);
        $endDate   = parseThaiDateToAD($endStr);

    } else {
        // กรณีวันเดียว
        $startDate = parseThaiDateToAD($searchDateRange);
    }
}

// ฟังก์ชันแปลง พ.ศ. → ค.ศ.
function parseThaiDateToAD($dateStr) {
    $dt = DateTime::createFromFormat('d/m/Y', trim($dateStr));
    if (!$dt) return null;

    $year = (int)$dt->format('Y');
    if ($year > 2400) {
        $dt->setDate($year - 543, (int)$dt->format('m'), (int)$dt->format('d'));
    }

    return $dt->format('Y-m-d');
}


// ================= SEARCH FILTER =================
$searchSql = '';
$params = [$id, $bodyId];

if ($search !== '') {
    $searchSql = " AND (m.firstName LIKE ? OR m.lastName LIKE ? OR b.bodyId LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}


// 📅 date range
if ($startDate && $endDate) {
    // กรณีเลือกเป็นช่วง
    $searchSql .= " AND CAST(b.createdAt AS DATE) BETWEEN ? AND ? ";
    $params[] = $startDate;
    $params[] = $endDate;
    

} elseif ($startDate) {
    // กรณีเลือกวันเดียว
    $searchSql .= " AND CAST(b.createdAt AS DATE) = ?  ";
    $params[] = $startDate;
}
/* ================= COUNT TOTAL ROW ================= */
$countSql = "
SELECT COUNT(*) AS total
FROM bodyPassPay b
FULL JOIN passMember p ON b.bodyID = p.bodyId
INNER JOIN member m ON p.memberIdDeath = m.id
WHERE b.memberID = ? AND b.deletedAt IS NULL AND p.bodyId >= ? $searchSql
";

$countStmt = sqlsrv_query($conn, $countSql, $params);
if ($countStmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$totalRows = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC)['total'];
$totalPages = max(1, ceil($totalRows / $limit));
/* ================= FETCH DATA ================= */
$dataSql = "
SELECT b.id,b.paymentID,b.bodyID,b.memberID,p.memberIdDeath,m.firstName,m.lastName,m.title,m.idCard,m.sex,p.deathAt,m.govType,b.createdAt,b.bodyID AS BodyID
FROM bodyPassPay b
FULL JOIN passMember p
    ON b.bodyID = p.bodyId
    INNER JOIN member m ON
    p.memberIdDeath = m.id
WHERE b.memberID = ? 
  AND b.deletedAt IS NULL   AND p.bodyId >= ? $searchSql
ORDER BY b.bodyID ASC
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
    <title>Payment By ID</title>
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
    /* เอา !important ออก เพื่อให้ JS toggle เปลี่ยนค่าได้ */
    .sidebar {
        position: fixed;
        top: 64px;
        /* ติดใต้ navbar */
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);

        z-index: 1500;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }

    /* ===== สถานะตอนปิด sidebar ===== */
    .sidebar.collapsed {
        transform: translateX(-240px);
    }

    /* ===== CONTENT ===== */
    .content {
        margin-left: 240px;
        padding-top: 64px;
        transition: margin-left 0.3s ease;
    }

    /* ตอนปิด sidebar → ดึง content มาชิดซ้าย */
    body.sidebar-collapsed .content {
        margin-left: 0;
    }

    /* ===== ปุ่ม toggle sidebar ===== */
    /* #sidebarToggle {
        position: fixed;
        top: 14px;
        left: 12px;
        z-index: 2100;
        background: #34495e;
        color: #fff;
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 18px;
        line-height: 1;
    }

    #sidebarToggle:hover {
        background: #2c3e50;
    } */


    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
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
        /* ปุ่มไปขวา */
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
        /* Bootstrap Red */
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
        /* เขียวแบบ next.js */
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
        /* ปรับตามความสูง navbar */
    }

    /* ===== RESPONSIVE (mobile) ===== */
    @media (max-width: 768px) {
        .page-title {
            font-size: 20px;
        }

        /* บนมือถือ: ให้ content เต็มจอ ไม่เว้นที่ sidebar */
        .content {
            margin-left: 0;
        }

        /* แถบเครื่องมือ (ค้นหา/ช่วงวันที่/จำนวน/ไปหน้า) → เรียงลงล่าง */
        .toolbar {
            flex-direction: column;
            align-items: stretch !important;
        }

        .toolbar form,
        .toolbar input,
        .toolbar select {
            width: 100% !important;
            box-sizing: border-box;
        }

        /* pagination ตัดบรรทัดได้ */
        .pagination {
            flex-wrap: wrap;
        }

        .modal-content {
            width: 90%;
        }
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script> <!-- ภาษาไทย -->

    <!-- ⚠️ ถ้าหน้าจอขาวเปล่าตอนเปิด/ใช้งาน ให้ลองคอมเมนต์บรรทัดล่างนี้ก่อนเพื่อตัดปัญหา -->
    <script src="/js/disable-devtools.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <!-- ปุ่มเปิด/ปิด sidebar -->
    <button id="sidebarToggle" type="button" aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <br>
    <br>
    <br>

    <div class="page-header">
        <h2 class="page-title" style='text-align:center'>ศพที่ชำระแล้วของ ID : <?= htmlspecialchars($id) ?> ชื่อ -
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
 <input type="hidden" name="searchDateRange" value="<?= htmlspecialchars($searchDateRange) ?>">
            <label>ไปหน้า</label>
            <input type="number" name="page" min="1" max="<?= $totalPages ?>" value="<?= $page ?>"
                style="width:70px;padding:6px;border-radius:6px;border:1px solid #ccc;">
        </form>

        <!-- เลือกจำนวน -->
        <form method="GET" id="limitForm">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="searchDateRange" value="<?= htmlspecialchars($searchDateRange) ?>">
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
            <input type="hidden" name="searchDateRange" value="<?= htmlspecialchars($searchDateRange) ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <input type="search" name="search" id="searchInput" value="<?= htmlspecialchars($search) ?>"
                placeholder="ค้นหา ชื่อ-นามสกุล เลขที่ศพ"
                style="padding:10px;width:300px;border-radius:6px;border:1px solid #ccc;" autocomplete="off">
        </form>
        <form method="GET" id="dateRangeForm">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">

            <input type="text" id="searchDateRange" name="searchDateRange"
                value="<?= htmlspecialchars($searchDateRange) ?>" placeholder="ค้นหาช่วงวันเดือนปีที่ชำระเงิน"
                style="padding:10px;width:300px;border-radius:6px;border:1px solid #ccc;" readonly>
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
                    <th>วันที่ชำระ</th>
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
    $dt = $row['deathAt']; // DateTime object จาก sqlsrv
    $day = $dt->format('d');
    $month = $dt->format('m');
    $year = $dt->format('Y') + 543; // บวก 543 เป็น พ.ศ.
    echo "{$day}/{$month}/{$year}";
} else {
    echo "-";
}
?>
                    </td>

                    <td> <?= $row['sex'] === 'male' ? 'ชาย' : ($row['sex'] === 'female' ? 'หญิง' : '-') ?></td>
                    <td><?= htmlspecialchars($row['govType'] ?? ''); ?></td>
                    <td>
                        <?php
if (isset($row['createdAt']) && $row['createdAt'] !== null) {
    $dt = $row['createdAt']; // DateTime object จาก sqlsrv
    $day = $dt->format('d');
    $month = $dt->format('m');
    $year = $dt->format('Y') + 543; // บวก 543 เป็น พ.ศ.
    echo "{$day}/{$month}/{$year}";
} else {
    echo "-";
}
?>
                    </td>
                    <td><?= htmlspecialchars($row['BodyID'] ?? ''); ?></td>



                </tr>
                <?php endwhile; ?>

                <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center;">ไม่พบข้อมูล</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="pagination">

    <?php if ($page > 1): ?>
        <a href="?id=<?= $id ?>
            &page=<?= $page - 1 ?>
            &search=<?= urlencode($search) ?>
            &searchDateRange=<?= urlencode($searchDateRange) ?>
            &limit=<?= $limit ?>">
            « ก่อนหน้า
        </a>
    <?php else: ?>
        <span class="disabled">« ก่อนหน้า</span>
    <?php endif; ?>


    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <?php if ($p == $page): ?>
            <span class="active"><?= $p ?></span>
        <?php else: ?>
            <a href="?id=<?= $id ?>
                &page=<?= $p ?>
                &search=<?= urlencode($search) ?>
                &searchDateRange=<?= urlencode($searchDateRange) ?>
                &limit=<?= $limit ?>">
                <?= $p ?>
            </a>
        <?php endif; ?>
    <?php endfor; ?>


    <?php if ($page < $totalPages): ?>
        <a href="?id=<?= $id ?>
            &page=<?= $page + 1 ?>
            &search=<?= urlencode($search) ?>
            &searchDateRange=<?= urlencode($searchDateRange) ?>
            &limit=<?= $limit ?>">
            ถัดไป »
        </a>
    <?php else: ?>
        <span class="disabled">ถัดไป »</span>
    <?php endif; ?>

</div>



    </div>
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<!-- ===== SIDEBAR TOGGLE ===== -->
<script>
(function () {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('sidebar-collapsed');
        });
    }
})();
</script>

<script>
let searchTimer = null;

document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 500); // หน่วง 0.5 วิ กัน submit รัว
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
    }, 700); // หน่วง 0.7 วิ กัน submit รัว
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const formatBE = (d) =>
        String(d.getDate()).padStart(2, '0') + '/' +
        String(d.getMonth() + 1).padStart(2, '0') + '/' +
        (d.getFullYear() + 543);

    flatpickr("#searchDateRange", {
        locale: "th",
        mode: "range",
        dateFormat: "d/m/Y",
        allowInput: false,
        maxDate: "today",
        yearSelectorType: "static",

        onReady(_, __, instance) {
            hookCalendar(instance);
            syncStatus?.();
        },

        onOpen(_, __, instance) {
            hookCalendar(instance);
        },

        onChange(selectedDates, _, instance) {
            // ✅ ทำเฉพาะตอนครบ 2 วัน
            if (selectedDates.length === 2) {
                instance.input.value =
                    formatBE(selectedDates[0]) + " - " + formatBE(selectedDates[1]);

                setTimeout(() => {
                    document.getElementById('dateRangeForm').submit();
                }, 300);
            }

            // ✅ กรณีกดลบวันที่ (clear)
            if (selectedDates.length === 0) {
                instance.input.value = ""; // เคลียร์ input

                setTimeout(() => {
                    document.getElementById('dateRangeForm').submit();
                }, 300);
            }
            // ✅ เลือกวันแรก → แสดง พ.ศ. ทันที
            if (selectedDates.length === 1) {
                instance.input.value = formatBE(selectedDates[0]);
            }
        }
    });

    function hookCalendar(instance) {
        const cal = instance.calendarContainer;
        if (!cal) return;

        const observer = new MutationObserver(() => {
            convertYearToBE(cal);
        });

        observer.observe(cal, {
            childList: true,
            subtree: true
        });
        convertYearToBE(cal);
    }

    function convertYearToBE(calendar) {
        const yearEls = calendar.querySelectorAll(".cur-year");

        yearEls.forEach(el => {
            let year = parseInt(el.value || el.textContent);
            if (year < 2500) {
                if (el.tagName === "INPUT") {
                    el.value = year + 543;
                } else {
                    el.textContent = year + 543;
                }
            }
        });
    }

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