
<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

// ================= รับค่า ID =================
$id = $_POST['id'] ?? null;
if (!$id) {
    die("Missing ID");
}

$dateOfBirth = $_POST['dateOfBirth'] ?? null;

$dateOfBirthRaw = $_POST['dateOfBirth'] ?? null;
$dateOfBirthNorm = normalizeDate($dateOfBirthRaw);

if (!$dateOfBirthNorm) {
    die("รูปแบบวันเกิดไม่ถูกต้อง");
}

$dob = new DateTime($dateOfBirthNorm);

// สร้าง password จาก พ.ศ. + md
$yearBE = (int)$dob->format('Y') + 543;
$passwordPlain = $yearBE . $dob->format('md');
$hashPassword  = password_hash($passwordPlain, PASSWORD_DEFAULT);


function normalizeDate($date) {
    if (!$date) return null;

    // ลอง Y-m-d ก่อน
    $dt = DateTime::createFromFormat('Y-m-d', $date);

    // ถ้าไม่ใช่ ลอง d/m/Y
    if (!$dt) {
        $dt = DateTime::createFromFormat('d/m/Y', $date);
    }

    if (!$dt) return null;

    $year = (int)$dt->format('Y');
    if ($year > 2400) {
        $dt->setDate(
            $year - 543,
            (int)$dt->format('m'),
            (int)$dt->format('d')
        );
    }

    return $dt->format('Y-m-d');
}

// $yearBE = (int)$dateOfBirth->format('Y') + 543;
// $passwordPlain = $yearBE . $dateOfBirth->format('md');

// $hashPassword  = password_hash($passwordPlain, PASSWORD_DEFAULT);
$sqlOld = "SELECT dateOfBirth FROM users WHERE id = ?";
$stmtOld = sqlsrv_query($conn, $sqlOld, [$id]);

$oldDateOfBirthDB = null;
if ($stmtOld && sqlsrv_has_rows($stmtOld)) {
    $rowOld = sqlsrv_fetch_array($stmtOld, SQLSRV_FETCH_ASSOC);
    $oldDateOfBirthDB = $rowOld['dateOfBirth']->format('Y-m-d');
}


// ================= รับค่าจากฟอร์ม Member =================
$data = [ 
    'title'        => $_POST['title'] ?? null,
    'firstName'    => $_POST['firstName'] ?? null,
    'lastName'     => $_POST['lastName'] ?? null,
    'idCard'       => $_POST['idCard'] ?? null,
    'phoneNumber'    => $_POST['phoneNumber'] ?? null,
    'sex'          => $_POST['sex'] ?? null,
    'govType'      => $_POST['govType'] ?? null,
    'dateOfBirth'  =>  $dateOfBirthNorm,
    'phoneOffice'    => $_POST['phoneOffice'] ?? null,
     'password'      => $hashPassword,
];



// ================= ตรวจ duplicate =================
$checkSql = "
    SELECT id FROM  users
    WHERE (idCard = ? OR phoneNumber = ?)
    AND id <> ?
    AND deletedAt IS NULL
";
$checkStmt = sqlsrv_query($conn, $checkSql, [
    $_POST['idCard'],
    $_POST['telephone'],
    $id
]);

if ($checkStmt && sqlsrv_fetch($checkStmt)) {
    die("ID Card หรือ Telephone ซ้ำ");
}

// ================= Update Member =================
$set = [];
$params = [];

foreach ($data as $col => $val) {
    if ($val !== null && $val !== '') {
        $set[] = "$col = ?";
        $params[] = $val;
    }
}

if (!$set) {
    die("No data to update");
}

$params[] = $id;
$sql = "UPDATE users SET " . implode(", ", $set) . " WHERE id = ?";

$stmt = sqlsrv_prepare($conn, $sql, $params);
if (!$stmt || !sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}


$sql = "SELECT dateOfBirth FROM users WHERE id = ?";
$stmt = sqlsrv_query($conn, $sql, [$id]);

if ($stmt && sqlsrv_has_rows($stmt)) {

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // แปลงวันเกิดจาก DB
    $dateOfBirthDB = $row['dateOfBirth']->format('Y-m-d');
echo "<pre>";
var_dump($dateOfBirthDB);
var_dump($dateOfBirthNorm);
echo "</pre>";
    if ($oldDateOfBirthDB !== null && $oldDateOfBirthDB !== $dateOfBirthNorm) {
        $_SESSION['success'] = "แก้ไขข้อมูล ID: $id สำเร็จ และรหัสผ่านเปลี่ยนเรียบร้อย";
        
    } else {
        
        $_SESSION['success'] = "แก้ไขข้อมูล ID: $id สำเร็จ";

    }

} else {
    $_SESSION['error'] = "ไม่พบผู้ใช้ ID: $id";
}

// exit;





// ================= Redirect =================

// if($dateOfBirthNorm !== null){
//    $_SESSION['success'] = "แก้ไขข้อมูล ID: $id สำเร็จ และรหัสผ่านเปลี่ยนเรียบร้อย"; 
// }
header("Location: ../../../../frontend/user/user.php");
exit;
?>