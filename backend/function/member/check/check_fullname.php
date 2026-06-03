<?php
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json');

$id = trim($_GET['id'] ?? '');
$firstName = trim($_GET['firstName'] ?? '');
$lastName = trim($_GET['lastName'] ?? '');
$title = trim($_GET['title'] ?? '');

if ($firstName === '' || $lastName === '') {
    echo json_encode([
        'success' => false,
        'message' => 'กรอกชื่อและนามสกุล'
    ]);
    exit;
}


$sqlCheck = "SELECT id FROM member 
             WHERE firstName = ? 
             AND lastName = ? 
             AND deletedAt IS NULL";

$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$firstName, $lastName]);

if ($stmtCheck === false) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error'
    ]);
    exit;
}

$found = false;
$matchId = false;

while ($row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {

    $found = true;

    if ($id != '' && $row['id'] == $id) {
        $matchId = true;
        break;
    }
}

// ไม่มีชื่อซ้ำเลย
if (!$found) {
    echo json_encode([
        'success' => true,
        'exists' => false
    ]);
    exit;
}

// มีชื่อซ้ำ แต่เป็น id เดิม
if ($matchId) {
    echo json_encode([
        'success' => true,
        'exists' => false
    ]);
    exit;
}

// มีชื่อซ้ำ และ id ไม่ตรง
echo json_encode([
    'success' => true,
    'exists' => true,
    'message' => 'ชื่อและนามสกุลซ้ำกับสมาชิกเดิม โปรดตรวจสอบเลขบัตรประชาชนหรือเบอร์มือถือ'
]);

exit;
?>