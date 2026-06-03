<?php
include(__DIR__ . '/../../../connection/conndb.php');

header('Content-Type: application/json');

$memberCode = $_GET['memberCode'] ?? '';

if ($memberCode === '') {
    echo json_encode([
        'error' => 'Missing memberCode'
    ]);
    exit;
}

// เช็คว่าซ้ำหรือไม่
$sqlCheck = "SELECT COUNT(*) AS total FROM member WHERE memberCode = ? ";
$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$memberCode]);
$rowCheck = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
$isDuplicate = $rowCheck['total'] > 0;

// ถ้าซ้ำ → ดึง memberId ล่าสุด +1
$nextMemberId = $memberCode;

if ($isDuplicate) {
    $sqlLast = "SELECT MAX(memberCode) AS memberCode FROM member";
    $stmtLast = sqlsrv_query($conn, $sqlLast);
    $rowLast = sqlsrv_fetch_array($stmtLast, SQLSRV_FETCH_ASSOC);

    // สมมติ memberId เป็นตัวเลข
    $lastId = (int)$rowLast['memberCode'];
    $nextMemberId = $lastId + 1;
}

echo json_encode([
    'exists' => $isDuplicate,
    'nextMemberId' => $nextMemberId
]);
exit;

?>
