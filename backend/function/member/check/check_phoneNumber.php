<?php
require_once __DIR__ . '/../../../connection/conndb.php';
header('Content-Type: application/json; charset=utf-8');

$telephone = $_GET['telephone'] ?? '';
$telephone = trim($telephone);

$len = strlen($telephone);

if ($telephone !== '') {
    // ถ้ายังไม่ครบ 9 หลัก → ยังไม่ต้องฟ้อง error
    if ($len === 0 ) {
        echo json_encode([
            'exists' => true
        ]);
        exit;
    }

    // ถ้าครบ 9 แล้ว แต่ไม่ใช่ตัวเลขล้วน
    if (!preg_match('/^[0-9]{9}$/', $telephone)) {
        echo json_encode([
            'exists'  => true,
            'message' => 'เบอร์โทรศัพท์ ต้องเป็นตัวเลข 0-9 และมี 9 หลัก'
        ]);
        exit;
    }
}

/* ===== ผ่านเงื่อนไข ===== */
echo json_encode([
    'exists' => false
]);
exit;
