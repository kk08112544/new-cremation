<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

// ใช้ GET หรือ POST ต้องตรงกับ JS
$id = $_GET['id'] ?? null; // หรือ $_POST['id']
if (!$id) {
    die("Missing ID");
}

// ==================== Fetch Member + Giver ====================


// เวลา ณ ปัจจุบัน
$deletedAt = date('Y-m-d H:i:s');

// SQL soft delete
$sql = "UPDATE member SET deletedAt = ? ,status='ลบทิ้ง' WHERE id = ?";
$params = [$deletedAt, $id];


$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_execute($stmt)) {
    // set notify
    $_SESSION['success'] = "ลบข้อมูล ID {$id} เรียบร้อยแล้ว";

    header("Location: ../../../../frontend/member/member.php");
    exit();
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>