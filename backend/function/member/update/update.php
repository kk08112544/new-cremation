<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

/* ================= FUNCTION ================= */
function normalizeDate($date) {
    if (!$date) return null;

    $dt = DateTime::createFromFormat('Y-m-d', $date)
       ?: DateTime::createFromFormat('d/m/Y', $date);

    if (!$dt) return null;

    $year = (int)$dt->format('Y');
    if ($year > 2400) {
        $dt->setDate($year - 543, (int)$dt->format('m'), (int)$dt->format('d'));
    }

    return $dt->format('Y-m-d');
}

/* ================= GET ID ================= */
$id = $_POST['id'] ?? null;
if (!$id) die("Missing ID");

/* ================= DATE ================= */
$dateOfBirth = normalizeDate($_POST['dateOfBirth'] ?? null);
$workingYear = normalizeDate($_POST['workingYear'] ?? null);
$dateofApply = normalizeDate($_POST['dateofApply'] ?? null);
$deathAt     = normalizeDate($_POST['deathAt'] ?? null);
$terminatedAt = normalizeDate($_POST['terminatedAt'] ?? null);

$memberCode =  $_POST['memberCode'] ?? null;

/* ================= PASS MEMBER ================= */
$checkSql  = "SELECT 1 FROM passMember WHERE memberIdDeath = ?";
$checkStmt = sqlsrv_query($conn, $checkSql, [$id]);

if ($checkStmt === false) die(print_r(sqlsrv_errors(), true));



 if ($deathAt !== null) {

        $sqlMaxBodyId = "SELECT max(bodyId) AS BodyID FROM passMember  ";
         $stmtMax = sqlsrv_query($conn,$sqlMaxBodyId);
    $rowMax = sqlsrv_fetch_array($stmtMax, SQLSRV_FETCH_ASSOC);

    // สมมติ memberId เป็นตัวเลข
    $maxId = (int)$rowMax['BodyID'];
    $nextMaxBodyId = $maxId + 1;
        $sql    = "INSERT INTO passMember (memberIdDeath, deathAt,bodyId,memberCode) VALUES (?, ?, ?,?)";
        $params = [$id, $deathAt,$nextMaxBodyId,$memberCode];

        $stmt = sqlsrv_query($conn, $sql, $params);
        if ($stmt === false) die(print_r(sqlsrv_errors(), true));
    }




$status = $_POST['status'] ?? null;

/* ================= MEMBER DATA ================= */
$data = [
    'title'        => $_POST['title'] ?? null,
    'firstName'    => $_POST['firstName'] ?? null,
    'lastName'     => $_POST['lastName'] ?? null,
    'idCard'       => $_POST['idCard'] ?? null,
    'deptID'   => $_POST['department'] ?? null,
    'dateOfBirth'  => $dateOfBirth,
    'advAllowance' => $_POST['advAllowance'] ?? null,
    
    'dateofApply'  => $dateofApply,
    'workingYear'  => $workingYear,
    'address'      => $_POST['address'] ?? null,
    'telephone'    => $_POST['telephone'] ?? null,
    'depositTypeId'=> $_POST['depositType'] ?? null,
    'mark'         => $_POST['mark'] ?? null,
    'sex'          => $_POST['sex'] ?? null,
    'govType'      => $_POST['govType'] ?? null,
    'huswife'      => $_POST['huswife'] ?? null,
    'mobilephone'  => $_POST['mobilephone'] ?? null,
    'bodyId'       => $_POST['bodyId'] ?? null,
    'status'       => $status,
    'terminatedAt' => $terminatedAt
];

/* ✅ จัดการ terminatedAt ตามสถานะ */
if (!in_array($status, ['ลาออก', 'ตัดออก'], true)) {
    sqlsrv_query(
        $conn,
        "UPDATE member SET terminatedAt = NULL WHERE id = ?",
        [$id]
    );
}



if($govType!=='สมาชิกนอกราชการ'){
      sqlsrv_query(
        $conn,
        "UPDATE member SET bodyId = 0 WHERE id = ?",
        [$id]
    );
}

/* ================= UPLOAD PDF ================= */
$max_size = 2 * 1024 * 1024;

if (!empty($_FILES['file']['name'])) {

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) die("Upload Error");
    if ($_FILES['file']['size'] > $max_size) die("File too large");

    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') die("Only PDF allowed");

    $safeName  = date('YmdHis') . "_" . preg_replace("/[^a-zA-Z0-9_.-]/", "_", $_FILES['file']['name']);
    $uploadDir = __DIR__ . '/../../../../uploads/';

    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $safeName)) die("Upload failed");

    $data['fileUrl'] = 'uploads/' . $safeName;
}

/* ================= DUPLICATE CHECK ================= */
$dupSql = "
    SELECT id FROM member
    WHERE (idCard = ? OR telephone = ?)
    AND id <> ?
    AND deletedAt IS NULL
";
$dupStmt = sqlsrv_query($conn, $dupSql, [
    $_POST['idCard'],
    $_POST['telephone'],
    $id
]);



/* ================= UPDATE MEMBER ================= */
$set = [];
$params = [];

foreach ($data as $col => $val) {
    // if ($val !== null && $val !== '') {
    //     $set[]    = "$col = ?";
    //     $params[] = $val;
    // }
       $set[]    = "$col = ?";
     $params[] = $val;
}

if (!$set) die("No data to update");

$params[] = $id;
$sql = "UPDATE member SET " . implode(", ", $set) . " WHERE id = ?";

$stmt = sqlsrv_prepare($conn, $sql, $params);
if (!$stmt || !sqlsrv_execute($stmt)) die(print_r(sqlsrv_errors(), true));

/* ================= MEMBER GIVE ================= */
$giverIds        = $_POST['giverId'] ?? [];
$giverTitle      = $_POST['giverTitle'] ?? [];
$giverFirstNames = $_POST['giverFirstName'] ?? [];
$giverLastNames  = $_POST['giverLastName'] ?? [];
$giverRelations  = $_POST['giverRelation'] ?? [];

$sql  = "SELECT id FROM memberGive WHERE memberId = ? AND deletedAt IS NULL";
$stmt = sqlsrv_query($conn, $sql, [$id]);

$dbGivers = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $dbGivers[] = $row['id'];
}

foreach ($dbGivers as $dbId) {
    if (!in_array($dbId, $giverIds)) {
        sqlsrv_query($conn, "UPDATE memberGive SET deletedAt = GETDATE() WHERE id = ?", [$dbId]);
    }
}

foreach ($giverFirstNames as $i => $fn) {

    $givenId = isset($giverIds[$i]) ? (int)$giverIds[$i] : null;

    if ($givenId) {
        $sql = "
            UPDATE memberGive
            SET title = ?, firstName = ?, lastName = ?, relation = ?, updatedAt = GETDATE()
            WHERE id = ? AND memberId = ?
        ";
        $params = [$giverTitle[$i], $fn, $giverLastNames[$i], $giverRelations[$i], $givenId, $id];
    } else {
        $sql = "
            INSERT INTO memberGive (memberId, title, firstName, lastName, relation, createdAt, updatedAt)
            VALUES (?, ?, ?, ?, ?, GETDATE(), GETDATE())
        ";
        $params = [$id, $giverTitle[$i], $fn, $giverLastNames[$i], $giverRelations[$i]];
    }

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) die(print_r(sqlsrv_errors(), true));
}

/* ================= REDIRECT ================= */
$_SESSION['success'] = "แก้ไขข้อมูลของ Id : {$id} สำเร็จ";
header("Location: ../../../../frontend/member/member.php");
exit;
?>