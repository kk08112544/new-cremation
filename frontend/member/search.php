<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

require_once "../auth/check_login.php";
?>
<?php
// session_start();
// if (!isset($_SESSION['user_id'])) {
//     header("Location: /frontend/auth/login.php");
//     exit;
// }

require_once __DIR__ . '../../../backend/connection/conndb.php';

$error = '';
$results = [];

/* ================= SEARCH PROCESS ================= */
/* ================= SEARCH PROCESS ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim($_POST['firstName'] ?? '');
    $lastName  = trim($_POST['lastName'] ?? '');
    $idCard    = trim($_POST['idCard'] ?? '');
    $memberCode  = trim($_POST['memberCode'] ?? '');

    // ถ้าไม่กรอกอะไรเลย → แสดงทั้งหมด
    if ($firstName === '' && $lastName === '' && $idCard === '' && $memberCode === '') {

        $sql = "SELECT * FROM member WHERE deletedAt IS NULL";

        $stmt = sqlsrv_prepare($conn, $sql);

    } else {

       $where  = [];
    $params = [];

    if ($firstName !== '') {
        $where[]  = "firstName LIKE ?";
        $params[] = "%$firstName%";
    }

    if ($lastName !== '') {
        $where[]  = "lastName LIKE ?";
        $params[] = "%$lastName%";
    }

    if ($idCard !== '') {
        $where[]  = "idCard = ?";
        $params[] = $idCard;
    }

    if ($memberCode !== '') {
        $where[]  = "memberCode = ?";
        $params[] = $memberCode;
    }

    $sql = "SELECT * FROM member WHERE deletedAt IS NULL";

    if (!empty($where)) {
        $sql .= " AND " . implode(" AND ", $where);
    }

    $stmt = sqlsrv_prepare($conn, $sql, $params);
    }

    if ($stmt === false) {
        die('<pre>'.print_r(sqlsrv_errors(), true).'</pre>');
    }

    sqlsrv_execute($stmt);

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $results[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Member</title>
    
    <link rel="stylesheet" href="/frontend/components/style.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
    * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
    }

    .form-container {
        background: #fff;
        padding: 30px;
        width: 100%;
        max-width: 500px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin: 100px auto;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .form-group input:focus {
        outline: none;
        border-color: #007bff;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        color: #fff;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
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

    .btn-submit:hover {
        background: #0056b3;
    }

    .error {
        margin-top: 15px;
        color: #dc3545;
        text-align: center;
    }

    table {
        width: 70%;
        border-collapse: collapse;
        margin: 20px auto;
        /* center table */
        font-size: 14px;
    }

    /* table th,
    table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    } */
          .table-container {
        margin: 20px;
        overflow-x: auto;
    }


    table th {
        background: #f1f1f1;
    }

    .btn-reset {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background: #c9250fff;
        border: none;
        color: #fff;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-reset:hover {
        background: #df1919ff;
    }
    </style>
    <script src="/js/disable-devtools.js"></script>
</head>

<body>

    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>

    <div class="form-container">
        <h2>สืบค้นสมาชิก</h2>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="firstName" placeholder="ชื่่อ"
                    value="<?= htmlspecialchars($_POST['firstName'] ?? '') ?>">
            </div>

            <div class="form-group">
                <input type="text" name="lastName" placeholder="นามสกุล"
                    value="<?= htmlspecialchars($_POST['lastName'] ?? '') ?>">
            </div>

            <div class="form-group">
                <input type="text" name="idCard" placeholder="เลขบัตรประชาชน"
                    value="<?= htmlspecialchars($_POST['idCard'] ?? '') ?>">
            </div>
            <div class="form-group">
                <input type="text" name="memberCode" placeholder="รหัสสมาชิก"
                    value="<?= htmlspecialchars($_POST['memberCode'] ?? '') ?>">
            </div>

            <button type="submit" class="btn-submit">ค้นหาสมาชิก</button>

            <!-- RESET -->
            <button type="reset" class="btn-reset"
                onclick="window.location.href=window.location.pathname;">ล้างข้อมูล</button>
        </form>



    </div>
    <!-- ERROR -->
    <?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- RESULT -->
    <?php if (!empty($results)): ?>
 <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                  <th>ลำดับ</th>
            <th>ลำดับสมาชิก</th>
            <th>รหัสสมาชิก</th>
            <th>คำนำหน้า</th>
            <th>ชื่อ-นามสกุล</th>
            <th>บัตรประชาชน</th>
            <th>วัน/เดือน/ปี เกิด</th>
            <th>ประเภทเจ้าหน้าที่รัฐ</th>
            <th>หน่วยงาน</th>
            <th>บรรจุวันที่</th>
            <th>วันที่สมัคร</th>
            <th>ที่อยู่ เบอร์โทรศัพท์</th>
            <th>ประเภทการหักเงินสงเคราะห์</th>
                </tr>
            </thead>
           <tbody>
<?php if (!empty($results)): ?>
    <?php $i = 1; ?>
    <?php foreach ($results as $row): ?>
    <tr>
        <td><?= $i++; ?></td>
          <td><?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['memberCode']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['firstName'] . ' ' . $row['lastName'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['idCard']) ?></td>
            <td>
                <?php
if ($row['dateOfBirth']) {
    $d = $row['dateOfBirth'];
    echo $d->format('d/m/') . ($d->format('Y') + 543);
}
?>
            </td>

            <td><?= htmlspecialchars($row['govType']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td>
                <?php
if ($row['workingYear']) {
    $d = $row['workingYear'];
    echo $d->format('d/m/') . ($d->format('Y') + 543);
}
?>
            </td>
            <td>
                <?php
if ($row['createdAt']) {
    $d = $row['createdAt'];
    echo $d->format('d/m/') . ($d->format('Y') + 543);
}
?>
            </td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td><?= htmlspecialchars($row['depositType']) ?></td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="13" style="text-align:center;">ไม่พบข้อมูล</td>
    </tr>
<?php endif; ?>
</tbody>

        </table>

    <?php endif; ?>
</body>
<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
</html>