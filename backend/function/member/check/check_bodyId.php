<?php
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json; charset=utf-8');

$bodyId = trim($_GET['bodyId'] ?? '');


if ($bodyId === '') {
    echo json_encode([
        'success' => false,
        'exists'  => false,
        'message' => 'กรุณาใส่ศพที่เริ่มชำระ'
    ]);
    exit;
}
if ($bodyId === '0') {
    echo json_encode([
        'success' => true,
        'exists'  => true
    ]);
    exit;
}
$sqlCheck = "SELECT COUNT(*) AS total FROM passMember WHERE bodyId = ?";
$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$bodyId]);

$rowCheck = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
$total = (int)$rowCheck['total'];

if ($total === 0) {

    $sql = "SELECT bodyId FROM passMember ORDER BY bodyId ASC";
    $stmt = sqlsrv_query($conn, $sql);

    $bodyIds = [];
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $bodyIds[] = (int)$row['bodyId'];
    }

    if (empty($bodyIds)) {
        echo json_encode([
            'success' => false,
            'exists'  => false,
            'message' => 'ยังไม่มีข้อมูลศพในระบบ'
        ]);
        exit;
    }

    // รวมช่วง
    $ranges = [];
    $start = $bodyIds[0];
    $prev  = $bodyIds[0];

    for ($i = 1; $i < count($bodyIds); $i++) {
        if ($bodyIds[$i] == $prev + 1) {
            $prev = $bodyIds[$i];
        } else {
            $ranges[] = ($start == $prev) ? "$start" : "$start-$prev";
            $start = $bodyIds[$i];
            $prev  = $bodyIds[$i];
        }
    }
    $ranges[] = ($start == $prev) ? "$start" : "$start-$prev";

    echo json_encode([
        'success' => false,
        'exists'  => false,
        'message' => 'ศพที่คุณกรอกไม่มีในระบบ โปรดเลือกช่วง: ' . implode(' ', $ranges)
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'exists'  => true
]);
exit;
?>