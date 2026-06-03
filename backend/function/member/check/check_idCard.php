<?php
require_once __DIR__ . '/../../../connection/conndb.php';
header('Content-Type: application/json; charset=utf-8');

$id     = trim($_GET['id'] ?? '');
$idCard = trim($_GET['idCard'] ?? '');

// 1️⃣ ถ้าไม่กรอกบัตรประชาชน ให้ผ่าน
if ($idCard === '' || $idCard === 'undefined') {
    echo json_encode(['exists' => false]);
    exit;
}

// 2️⃣ ต้องเป็นตัวเลข 13 หลัก
if (!preg_match('/^[0-9]{13}$/', $idCard)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เลขบัตรประชาชนต้องเป็นตัวเลข 13 หลัก และต้องเป็นเลข 0-9 เท่านั้น'
    ]);
    exit;
}

// 3️⃣ ตรวจสูตรบัตรประชาชน
// function isValidThaiID($idCard)
// {
//     $sum = 0;
//     for ($i = 0; $i < 12; $i++) {
//         $sum += intval($idCard[$i]) * (13 - $i);
//     }

//     $mod = $sum % 11;
//     $checkDigit = 11 - $mod;
//     if ($checkDigit >= 10) {
//         $checkDigit = 0;
//     }

//     return intval($idCard[12]) === $checkDigit;
// }
function isValidThaiID($idCard)
{
    if (!preg_match('/^[0-9]{13}$/', $idCard)) {
        return false;
    }

    $sum = 0;

    for ($i = 0; $i < 12; $i++) {
        $sum += $idCard[$i] * (13 - $i);
    }

    $checkDigit = (11 - ($sum % 11)) % 10;

    return $checkDigit == $idCard[12];
}

if (!isValidThaiID($idCard)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เลขบัตรประชาชนไม่ถูกต้องตามสูตร'
    ]);
    exit;
}

// 4️⃣ เช็คซ้ำในฐานข้อมูล
$sql = "SELECT id 
        FROM member 
        WHERE idCard = ?
          AND deletedAt IS NULL
          AND status IN ('ปกติ', 'เสียชีวิต')";
$stmt = sqlsrv_query($conn, $sql, [$idCard]);

if ($stmt && sqlsrv_has_rows($stmt)) {
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ((int)$id === (int)$row['id']) {
        echo json_encode(['exists' => false]);
    } else {
        echo json_encode([
            'exists' => true,
            'message' => 'เลขบัตรประชาชนนี้ถูกใช้งานแล้ว'
        ]);
    }
    exit;
}

// 5️⃣ ไม่ผิดอะไรเลย
echo json_encode(['exists' => false]);
exit;
