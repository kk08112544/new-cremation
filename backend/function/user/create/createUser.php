<?php
include (__DIR__ . '/../../../connection/conndb.php');
session_start();

// ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}

// ตรวจสอบค่าที่ส่งมา
if (
    empty($_POST['title']) ||
    empty($_POST['firstName']) ||
    empty($_POST['lastName']) ||
    empty($_POST['idCard']) ||
    empty($_POST['phoneNumber']) || 
    empty($_POST['dateOfBirth']) ||
    empty($_POST['sex']) ||
    empty($_POST['govType']) ||
    empty($_POST['phoneOffice'])
) {
    echo "Content cannot be empty";
    exit;
}


// รับค่าจากฟอร์ม
$title       = $_POST['title'];
$firstName   = $_POST['firstName'];
$lastName    = $_POST['lastName'];
$idCard      = $_POST['idCard'];
$phoneNumber = $_POST['phoneNumber'];
$dateOfBirth = $_POST['dateOfBirth']; // เช่น 15/08/2545
$sex         = $_POST['sex'];
$govType     = $_POST['govType'];
$phoneOffice = $_POST['phoneOffice'];


// ==========================
// แปลงวันที่ พ.ศ. -> ค.ศ.

// ==========================
$dateObj = DateTime::createFromFormat('Y-m-d', $dateOfBirth);

if (!$dateObj) {
    echo "Invalid date format : " . $dateOfBirth;
    exit;
}

// format สำหรับ database
$dateOfBirthAD = $dateObj->format('Y-m-d');

// ลบ 543 ปี
// $dateObj->modify('-543 years');



var_dump($dateOfBirthAD);
// ==========================
// สร้าง Password จากวันเกิด
// ==========================
$passwordPlain = $dateObj->format('Ymd'); 
$hashPassword  = password_hash($passwordPlain, PASSWORD_DEFAULT);


// ==========================
// INSERT DATA
// ==========================
$insertSql = "
INSERT INTO users 
(title, firstName, lastName, idCard, password, phoneNumber, dateOfBirth, sex, govType, phoneOffice)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);
SELECT SCOPE_IDENTITY() AS insert_id;
";

$params = [
    $title,
    $firstName,
    $lastName,
    $idCard,
    $hashPassword,
    $phoneNumber,
    $dateOfBirthAD,
    $sex,
    $govType,
    $phoneOffice
];

$stmt = sqlsrv_prepare($conn, $insertSql, $params);

if ($stmt === false) {
    die("SQL Prepare Error: " . print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die("SQL Execute Error: " . print_r(sqlsrv_errors(), true));
}


// ข้าม result set แรก
sqlsrv_next_result($stmt);


// ดึง ID ที่ insert
$lastId = null;

if (sqlsrv_fetch($stmt)) {
    $lastId = sqlsrv_get_field($stmt, 0);
}


// สร้าง session แจ้งเตือน
$_SESSION['success'] = "สมัครแอดมิน เลขที่{$lastId} เรียบร้อยแล้ว";


// redirect
header("Location: ../../../../frontend/user/user.php");
exit();


sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);
?>