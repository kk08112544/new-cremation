<?php
include (__DIR__ . '/../../connection/conndb.php');

  // เริ่ม session
session_set_cookie_params([
    'path' => '/',
    'httponly' => true
]);
session_start();


// ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}

// รับค่าจากฟอร์ม
$cardPhone = $_POST['cardPhone'] ?? '';
$password  = $_POST['password'] ?? '';

// ตรวจสอบค่าว่าง
if (empty($cardPhone) || empty($password)) {
    $_SESSION['error'] = 'กรุณากรอกข้อมูลให้ครบ';
     header("Location: ../../../frontend/auth/login.php");
    exit;
}

// ค้นหาผู้ใช้
$sql ="SELECT *
        FROM users 
        WHERE (idCard = ? OR phoneNumber = ?)
          AND deletedAt IS NULL";


$params = [$cardPhone, $cardPhone];

$stmt = sqlsrv_prepare($conn, $sql, $params);

if ($stmt === false) {
    die("SQL Prepare Error: " . print_r(sqlsrv_errors(), true));
}

sqlsrv_execute($stmt);

// ถ้าพบผู้ใช้
if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

    // ตรวจสอบรหัสผ่าน
    if (password_verify($password, $row['password'])) {

         session_regenerate_id(true);
        $_SESSION['user_id']   = $row['id'];
        if($row['firstName'] && $row['lastName'] ==='แอดมินหลัก'){
            $_SESSION['fullname'] = $row['firstName'] . ' ' . $row['lastName'];
        }else{
             $_SESSION['fullname'] = $row['title']. ' ' . $row['firstName'] . ' ' . $row['lastName'];
        }
       
        $_SESSION['role'] = $row['role'];
           $_SESSION['success'] = 'เข้าสู่ระบบสำเร็จ';

        header("Location: ../../../frontend/dashboard/dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = 'รหัสผ่านไม่ถูกต้อง';
     header("Location: ../../../frontend/auth/login.php");
    exit;
    }

} else {
     $_SESSION['error'] = 'ไม่พบผู้ใช้';
     header("Location: ../../../frontend/auth/login.php");
    exit;
}

sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);
?>