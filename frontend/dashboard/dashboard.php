<!-- <?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}
?> -->
<?php
session_set_cookie_params([
    'path' => '/',
    'httponly' => true
]);

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";
/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';

if ($conn === false) {
    die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

/* ================== YEAR ================== */
$currentYear = date('Y'); // ปีปัจจุบัน (ค.ศ.)
$minYear = 2002;

// default year = 2026
$year = isset($_GET['year']) && is_numeric($_GET['year'])
    ? (int)$_GET['year']
    : 2026;

// จำกัดช่วงปีให้อยู่ในกรอบ
if ($year < $minYear) $year = $minYear;
if ($year > $currentYear) $year = $currentYear;



    ///// CHART //////.
/* ================== CREATED ================== */
$sqlCreated = "
    SELECT MONTH(createdAt) AS month, COUNT(*) AS total
    FROM member
    WHERE YEAR(createdAt) = ? AND deletedAt IS NULL
    GROUP BY MONTH(createdAt)
";
$stmtCreated = sqlsrv_prepare($conn, $sqlCreated, [$year]);
sqlsrv_execute($stmtCreated);

$createdPerMonth = array_fill(1, 12, 0);
while ($row = sqlsrv_fetch_array($stmtCreated, SQLSRV_FETCH_ASSOC)) {
    $createdPerMonth[(int)$row['month']] = (int)$row['total'];
}

/* ================== Payment ================== */
$sqlPayment = "
    SELECT MONTH(createdAt) AS month,  COUNT(bodyID) * 20 AS total
    FROM bodyPassPay
    WHERE deletedAt IS NULL
      AND YEAR(createdAt) = ?
    GROUP BY MONTH(createdAt)
";
$stmtPayment = sqlsrv_prepare($conn, $sqlPayment, [$year]);
sqlsrv_execute($stmtPayment);

$paymentPerMonth = array_fill(1, 12, 0);
while ($row = sqlsrv_fetch_array($stmtPayment, SQLSRV_FETCH_ASSOC)) {
    $paymentPerMonth[(int)$row['month']] = (int)$row['total'];
}

/* ================== ลาออก ================== */

$sqlRetire = "
   SELECT MONTH(terminatedAt) AS month, COUNT(*) AS total
    FROM member
    WHERE YEAR(terminatedAt) = ? AND deletedAt IS NULL AND status = 'ลาออก'
    GROUP BY MONTH(terminatedAt)

";
$stmtRetire = sqlsrv_prepare($conn, $sqlRetire, [$year]);
sqlsrv_execute($stmtRetire);

$retiredPerMonth = array_fill(1, 12, 0);
while ($row = sqlsrv_fetch_array($stmtRetire, SQLSRV_FETCH_ASSOC)) {
    $retiredPerMonth[(int)$row['month']] = (int)$row['total'];
}



/* ================== ตัดออก ================== */

$sqlCut = "
   SELECT MONTH(terminatedAt) AS month, COUNT(*) AS total
    FROM member
    WHERE YEAR(terminatedAt) = ? AND deletedAt IS NULL AND status = 'ตัดออก'
    GROUP BY MONTH(terminatedAt)

";
$stmtCut = sqlsrv_prepare($conn, $sqlCut, [$year]);
sqlsrv_execute($stmtCut);

$cutedPerMonth = array_fill(1, 12, 0);
while ($row = sqlsrv_fetch_array($stmtCut, SQLSRV_FETCH_ASSOC)) {
    $cutedPerMonth[(int)$row['month']] = (int)$row['total'];
}





/* ================== SEX BAR CHART ================== */
$sqlSex = "
    SELECT sex, COUNT(*) AS total
    FROM member
    WHERE YEAR(createdAt) >=2002 AND YEAR(createdAt)<=?
      AND status='ปกติ' AND deletedAt IS NULL
    GROUP BY sex
";

$stmtSex = sqlsrv_prepare($conn, $sqlSex, [$year]);
sqlsrv_execute($stmtSex);

$sexCount = [
    'male' => 0,
    'female' => 0
];

while ($row = sqlsrv_fetch_array($stmtSex, SQLSRV_FETCH_ASSOC)) {
    if ($row['sex'] === 'male') {
        $sexCount['male'] = (int)$row['total'];
    } elseif ($row['sex'] === 'female') {
        $sexCount['female'] = (int)$row['total'];
    }
}


/* ================== DEATH PER MONTH ================== */
$sqlDeath = "
   SELECT MONTH(deathAt) AS month, COUNT(*) AS total
    FROM passMember pm INNER JOIN member m ON pm.memberIdDeath = m.id
    WHERE  m.deletedAt IS NULL AND
      YEAR(pm.deathAt) = ? 
    GROUP BY MONTH(pm.deathAt)

";
$stmtDeath = sqlsrv_prepare($conn, $sqlDeath, [$year]);
sqlsrv_execute($stmtDeath);

$deathPerMonth = array_fill(1, 12, 0);
while ($row = sqlsrv_fetch_array($stmtDeath, SQLSRV_FETCH_ASSOC)) {
    $deathPerMonth[(int)$row['month']] = (int)$row['total'];
}



/* ================== SUMMARY COUNTS ================== */

/* สมาชิกทั้งหมด (ยังไม่ลบ) */
$sqlTotal = "SELECT COUNT(*) AS total FROM member WHERE  deletedAt IS NULL";
$stmtTotal = sqlsrv_query($conn, $sqlTotal);
$totalMember = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)['total'];


/* สมาชิกที่ถูกลบ */
$sqlDeletedTotal = "SELECT COUNT(*) AS total FROM member WHERE deletedAt IS NOT NULL";
$stmtDeletedTotal = sqlsrv_query($conn, $sqlDeletedTotal);
$totalDeleted = sqlsrv_fetch_array($stmtDeletedTotal, SQLSRV_FETCH_ASSOC)['total'];


/* สมาชิกที่มรณะภาพ */ 

$sqlDeath = "SELECT COUNT(*) AS total FROM passMember pm INNER JOIN member m ON pm.memberIdDeath = m.id WHERE m.deletedAt IS NULL  ";
$stmlDeath = sqlsrv_query($conn,$sqlDeath);
$totalDeath = sqlsrv_fetch_array($stmlDeath,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่อยู่ในสถานะปกติ */ 
$sqlNormal = "SELECT COUNT(*) AS total FROM member WHERE deletedAt IS NULL AND status='ปกติ'";
$stmlNormal = sqlsrv_query($conn,$sqlNormal);
$totalNormal = sqlsrv_fetch_array($stmlNormal,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่อยู่ในสถานะลาออก */ 
$sqlRetire = "SELECT COUNT(*) AS total FROM member WHERE deletedAt IS NULL AND status='ลาออก'";
$stmlRetire = sqlsrv_query($conn,$sqlRetire);
$totalRetire = sqlsrv_fetch_array($stmlRetire,SQLSRV_FETCH_ASSOC)['total'];


/* สมาชิกที่อยู่ในสถานะตัดออก */ 
$sqlCut = "SELECT COUNT(*) AS total FROM member WHERE deletedAt IS NULL AND status='ตัดออก'";
$stmlCut  = sqlsrv_query($conn,$sqlCut );
$totalCut  = sqlsrv_fetch_array($stmlCut ,SQLSRV_FETCH_ASSOC)['total'];


/* =========== Summary Count Goverment Type ================= */

/* สมาชิกที่เป็นข้าราชการ */ 
$sqlGovOfficer = "SELECT  COUNT(*) AS total FROM member WHERE govType='ข้าราชการ' AND deletedAt IS NULL";
$stmlGovOfficer = sqlsrv_query($conn,$sqlGovOfficer);
$totalGovOfficer = sqlsrv_fetch_array($stmlGovOfficer,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่เป็นลูกจ้างประจำ */ 
$sqlPermanentEmployee = "SELECT  COUNT(*) AS total FROM member WHERE govType='ลูกจ้างประจำ' AND deletedAt IS NULL";
$stmlPermanentEmployee = sqlsrv_query($conn,$sqlPermanentEmployee);
$totalPermanentEmployee = sqlsrv_fetch_array($stmlPermanentEmployee,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่เป็นพนักงานราชการ */
$sqlGovEmployee = "SELECT COUNT(*) AS total FROM member WHERE govType = 'พนักงานราชการ' AND deletedAt IS NULL";
$stmlGovEmployee = sqlsrv_query($conn,$sqlGovEmployee);
$totalGovEmployee = sqlsrv_fetch_array($stmlGovEmployee,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่เป็นข้าราชการบำนาญ */
$sqlPensioner = "SELECT COUNT(*) AS total FROM member WHERE govType = 'ข้าราชการบำนาญ' AND deletedAt IS NULL";
$stmlPensioner = sqlsrv_query($conn,$sqlPensioner);
$totalPensioner = sqlsrv_fetch_array($stmlPensioner,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกที่เป็นลูกจ้างประจำบำเหน็จรายเดือน */
$sqlPerEmpMon = "SELECT COUNT(*) AS total FROM member WHERE govType = 'ลูกจ้างประจำบำเหน็จรายเดือน' AND deletedAt IS NULL";
$stmlPerEmpMon = sqlsrv_query($conn,$sqlPerEmpMon);
$totalPerEmpMon = sqlsrv_fetch_array($stmlPerEmpMon,SQLSRV_FETCH_ASSOC)['total'];

/* สมาชิกนอกราชการ */
$sqlNonGov = "SELECT COUNT(*) AS total FROM member WHERE govType = 'สมาชิกนอกราชการ' AND deletedAt IS NULL";
$stmlNonGov = sqlsrv_query($conn,$sqlNonGov);
$totalNonGov = sqlsrv_fetch_array($stmlNonGov,SQLSRV_FETCH_ASSOC)['total'];

?>
<!DOCTYPE html>
<html lang="th">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
 
    <link rel="stylesheet" href="/frontend/components/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 
    <style>
    /* ================= GLOBAL ================= */
    body {
        margin: 0;
        background: #f0f2f5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
 
    /* ================= LAYOUT ================= */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        z-index: 2000;
    }
 
    .sidebar {
        position: fixed;
        top: 64px;
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);
        z-index: 1500;
        transition: transform 0.3s ease;
    }
 
    .content {
        margin-left: 240px;
        padding: 80px 30px 30px;
        transition: margin-left 0.3s ease;
    }
 
    /* Desktop collapse */
    .sidebar.collapsed {
        transform: translateX(-240px);
    }
 
    .content.expanded {
        margin-left: 0;
    }
 
    /* Mobile overlay behind the sidebar */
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
 
    .swal-toast-below-navbar {
        margin-top: 80px;
    }
 
    /* ================= YEAR PICKER ================= */
    .year-form {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .year-form input[type="number"] {
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        width: 120px;
        font-size: 15px;
    }

    .year-form button {
        padding: 6px 14px;
        border-radius: 8px;
        border: none;
        background: #0d6efd;
        color: #fff;
        cursor: pointer;
        font-size: 15px;
    }

    .year-form button:hover {
        background: #0b5ed7;
    }

    /* ================= CARD ================= */
    .card,
    .summary-card {
        background: #fff;
        padding: 20px 25px;
        border-radius: 15px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.2s, box-shadow 0.2s;
    }
 
    .card:hover,
    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
    }
 
    h4 {
        margin-bottom: 20px;
        font-size: 22px;
        font-weight: 600;
        text-align: center;
        color: #222;
    }
 
    .summary-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
 
    .summary-card {
        text-align: center;
    }
 
    .summary-card h3 {
        margin: 0;
        font-size: 14px;
        color: #666;
        font-weight: 500;
    }
 
    .summary-card .number {
        margin-top: 12px;
        font-size: 28px;
        font-weight: 700;
    }
 
    /* สีสำหรับประเภทต่างๆ */
    .total {
        color: #0d6efd;
    }
 
    .male {
        color: #198754;
    }
 
    .female {
        color: #e83e8c;
    }
 
    .deleted {
        color: #dc3545;
    }
 
    .death {
        color: #6c757d;
    }
 
    /* ================= CHARTS ================= */
    .chart-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }
 
    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 20px;
        padding-top: 70px;
        /* clear navbar so the title is visible */
    }
 
    .page-title {
        font-size: 28px;
        color: #34495e;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }
 
    /* ================= RESPONSIVE ================= */
    /* Tablet */
    @media (max-width: 992px) {
        .summary-row {
            grid-template-columns: repeat(2, 1fr);
        }
 
        .chart-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }
 
    /* Mobile */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            /* hidden by default */
        }
 
        .sidebar.show {
            transform: translateX(0);
            /* slides in */
        }
 
        .content {
            margin-left: 0;
            padding: 80px 15px 15px;
        }
 
        .sidebar-overlay.show {
            display: block;
        }
 
        .page-title {
            font-size: 20px;
        }

        .year-form {
            justify-content: stretch;
        }

        .year-form input[type="number"] {
            flex: 1;
            width: auto;
        }
    }
 
    @media (max-width: 576px) {
        .summary-row {
            grid-template-columns: 1fr;
        }
 
        .chart-row {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>
 
<body>
 
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
 
    <?php if (isset($_SESSION['success'])): ?>
    <script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "<?= $_SESSION['success'] ?>",
        showConfirmButton: false,
        timer: 3000,
        customClass: {
            popup: 'swal-toast-below-navbar'
        }
    });
    </script>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
 
    <div class="content">
 
        <div class="page-header">
            <h2 class="page-title" style="text-align:center">แดชบอร์ด</h2>
        </div>
 
        <div class="summary-row">
 
            <div class="summary-card">
                <h3>👥 สมาชิกทั้งหมด</h3>
                <div class="number total"><?= number_format($totalMember) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>🗑️ สมาชิกที่ถูกลบ</h3>
                <div class="number deleted"><?= number_format($totalDeleted) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>⚰️ สมาชิกเสียชีวิต</h3>
                <div class="number death"><?= number_format($totalDeath) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>⚰️ สมาชิกที่อยู่ในสถานะปกติ</h3>
                <div class="number death"><?= number_format($totalNormal) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>⚰️ สมาชิกที่อยู่ในสถานะลาออก</h3>
                <div class="number death"><?= number_format($totalRetire) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>⚰️ สมาชิกที่อยู่ในสถานะตัดออก</h3>
                <div class="number death"><?= number_format($totalCut) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>🧑‍💼 ข้าราชการ</h3>
                <div class="number"><?= number_format($totalGovOfficer) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>👷 ลูกจ้างประจำ</h3>
                <div class="number"><?= number_format($totalPermanentEmployee) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>🏢 พนักงานราชการ</h3>
                <div class="number"><?= number_format($totalGovEmployee) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>👴 ข้าราชการบำนาญ</h3>
                <div class="number"><?= number_format($totalPensioner) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>📄 ลูกจ้างบำเหน็จรายเดือน</h3>
                <div class="number"><?= number_format($totalPerEmpMon) ?></div>
            </div>
 
            <div class="summary-card">
                <h3>🌐 สมาชิกนอกราชการ</h3>
                <div class="number"><?= number_format($totalNonGov) ?></div>
            </div>
        </div>
 
        <!-- พิมพ์ปี พ.ศ. ได้ (แปลงเป็น ค.ศ. ก่อนส่ง) -->
        <form method="get" id="yearForm" class="year-form">
            <label for="yearBE"><strong>เลือกปี (พ.ศ.) :</strong></label>
            <input type="number" id="yearBE"
                value="<?= $year + 543 ?>"
                min="<?= $minYear + 543 ?>"
                max="<?= $currentYear + 543 ?>"
                inputmode="numeric"
                placeholder="เช่น <?= $currentYear + 543 ?>">
            <!-- ค่าจริงที่ส่งไป backend = ค.ศ. -->
            <input type="hidden" name="year" id="yearCE" value="<?= $year ?>">
            <button type="submit">ดูข้อมูล</button>
        </form>
 
        <div class="chart-row">
 
            <div class="card">
                <h4>📊 สมาชิกสมัครใหม่ ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="createdChart"></canvas>
            </div>
            <div class="card">
                <h4>📊 ยอดชำระเงินของ ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="paymentChart"></canvas>
            </div>
            <div class="card">
                <h4>📊 จำนวนสมาชิกแยกตามเพศ ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="sexBarChart"></canvas>
            </div>
 
            <div class="card">
                <h4>🗑️ สมาชิกที่ลาออก ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="retiredChart"></canvas>
            </div>
 
            <div class="card">
                <h4>🗑️ สมาชิกที่ถูกตัดออก ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="cutedChart"></canvas>
            </div>
 
            <div class="card">
                <h4>⚰️ สมาชิกเสียชีวิต ปี พ.ศ. <?= $year + 543 ?></h4>
                <canvas id="deathChart"></canvas>
            </div>
 
        </div>
 
    </div>

    <script>
    /* ===== แปลงปี พ.ศ. -> ค.ศ. ก่อน submit + จำกัดช่วงปี ===== */
    (function () {
        const form   = document.getElementById('yearForm');
        const beInput = document.getElementById('yearBE');
        const ceInput = document.getElementById('yearCE');

        const minBE = <?= $minYear + 543 ?>;
        const maxBE = <?= $currentYear + 543 ?>;

        form.addEventListener('submit', function (e) {
            let be = parseInt(beInput.value, 10);

            if (isNaN(be)) {
                e.preventDefault();
                beInput.focus();
                return;
            }

            if (be < minBE) be = minBE;
            if (be > maxBE) be = maxBE;

            beInput.value = be;          // sync ค่าที่แสดง
            ceInput.value = be - 543;    // ค่าจริงที่ส่งไป backend (ค.ศ.)
        });
    })();
    </script>

    <script>
    const labels = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.',
        'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'
    ];
 
    const createdData = <?= json_encode(array_values($createdPerMonth)); ?>;
    const retiredData = <?= json_encode(array_values($retiredPerMonth)); ?>;
    const deathData = <?= json_encode(array_values($deathPerMonth)); ?>;
    const paymentData = <?= json_encode(array_values($paymentPerMonth)); ?>;
    const cutedData = <?= json_encode(array_values($cutedPerMonth)); ?>;
 
    /* สมัครใหม่ */
    new Chart(document.getElementById('createdChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'สมัครใหม่',
                data: createdData,
                backgroundColor: '#28a745'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 
    /* ยอดชำระ */
    new Chart(document.getElementById('paymentChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'ยอดชำระประจำเดือน',
                data: paymentData,
                backgroundColor: '#28a745'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 
    /* ลาออก */
    new Chart(document.getElementById('retiredChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'ลาออก',
                data: retiredData,
                backgroundColor: '#dc3545'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 
    /* เสียชีวิต */
    new Chart(document.getElementById('deathChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'เสียชีวิต',
                data: deathData,
                backgroundColor: '#6c757d'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 
    /* ตัดออก */
    new Chart(document.getElementById('cutedChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'ตัดออก',
                data: cutedData,
                backgroundColor: '#6c757d'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
 
    /* ===== Bar Chart : Sex ===== */
    const sexData = <?= json_encode([
        $sexCount['male'],
        $sexCount['female']
    ]); ?>;
 
    new Chart(document.getElementById('sexBarChart'), {
        type: 'bar',
        data: {
            labels: ['ชาย', 'หญิง'],
            datasets: [{
                    label: 'ชาย',
                    data: [sexData[0], 0],
                    backgroundColor: '#0d6efd',
                    stack: 'gender'
                },
                {
                    label: 'หญิง',
                    data: [0, sexData[1]],
                    backgroundColor: '#e83e8c',
                    stack: 'gender'
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
    </script>
 
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>
 
</html>