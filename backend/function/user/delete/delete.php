<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();


// ใช้ GET หรือ POST ต้องตรงกับ JS
$id = $_GET['id'] ?? null; // หรือ $_POST['id']
if (!$id) {
    die("Missing ID");
}

// echo "Deleting ID: $id";

// เวลา ณ ปัจจุบัน
$deletedAt = date('Y-m-d H:i:s');

// SQL soft delete
$sql = "UPDATE users SET deletedAt = ? WHERE id = ?";
$params = [$deletedAt, $id];


$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_execute($stmt)) {
    // set notify
    $_SESSION['success'] = "ลบข้อมูล เลขที่: {$id} เรียบร้อยแล้ว";

    header("Location: ../../../../frontend/user/user.php");
    exit();
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>