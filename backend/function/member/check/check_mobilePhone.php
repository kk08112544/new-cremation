<?php
require_once __DIR__ . '/../../../connection/conndb.php';

header('Content-Type: application/json');
$id     = trim($_GET['id'] ?? '');
$mobilePhone = trim($_GET['mobilephone'] ?? '');

if ($mobilePhone === '') {
    echo json_encode([
        'exists' => true,
        'message' => 'กรุณากรอกเบอร์มือถือ'
    ]);
    exit;
}

// ❌ ไม่ใช่ตัวเลข 0-9 หรือไม่ครบ 10 หลัก
if (!preg_match('/^[0-9]{10}$/', $mobilePhone)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เบอร์มือถือ ต้องเป็นตัวเลข 0-9 และมี 10 หลัก'
    ]);
    exit;
}

// 🔍 เช็คซ้ำในฐานข้อมูล
$sql = "SELECT * FROM member WHERE mobilePhone = ? AND deletedAt IS NULL
AND status IN ('ปกติ')";
$stmt = sqlsrv_query($conn, $sql, [$mobilePhone]);

// if ($stmt && sqlsrv_has_rows($stmt)) {
//     echo json_encode([
//         'exists' => true,
//         'message' => 'เบอร์มือถือนี้ใช้งานแล้ว'
//     ]);
// } else {
//     echo json_encode([
//         'exists' => false
//     ]);
// }

if ($stmt && sqlsrv_has_rows($stmt) && $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

    if ((int)$id === (int)$row['id']) {
        echo json_encode([
            'exists' => false
        ]);
    } else {
        echo json_encode([
            'exists' => true,
            'message' => 'เบอร์มือถือนี้ใช้งานแล้ว'
        ]);
    }

} else {
    echo json_encode([
        'exists' => false
    ]);
}
?>