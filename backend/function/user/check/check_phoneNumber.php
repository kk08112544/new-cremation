<?php
require_once __DIR__ . '/../../../connection/conndb.php';

header('Content-Type: application/json');
$id     = trim($_GET['id'] ?? '');
$phoneNumber = trim($_GET['phoneNumber'] ?? '');

if ($phoneNumber === '') {
    echo json_encode([
        'exists' => true,
        'message' => 'กรุณากรอกเบอร์มือถือ'
    ]);
    exit;
}

// ❌ ไม่ใช่ตัวเลข 0-9 หรือไม่ครบ 10 หลัก
if (!preg_match('/^[0-9]{10}$/', $phoneNumber)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เบอร์มือถือ ต้องเป็นตัวเลข 0-9 และมี 10 หลัก'
    ]);
    exit;
}

// 🔍 เช็คซ้ำในฐานข้อมูล
$sql = "SELECT * FROM users WHERE phoneNumber = ? AND deletedAt IS NULL";
$stmt = sqlsrv_query($conn, $sql, [$phoneNumber]);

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
