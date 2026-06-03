<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

/* ================= รับค่าจากฟอร์ม (Member) ================= */
$title = $_POST['title'] ?? null;
echo "Title = " . ($title ?? 'ไม่มีค่า');
$firstName     = $_POST['firstName'] ?? null;
$lastName      = $_POST['lastName'] ?? null;
$idCard        = $_POST['idCard'] ?? null;
if ($idCard === '') {
    $idCard = null;
}
$deptID    = $_POST['department'] ?? null;
$dateOfBirth   = $_POST['dateOfBirth'] ?? null;
$memberCode      = $_POST['memberCode'] ?? null;
$subId   = $_POST['subId'] ?? null;


if ($dateOfBirth) {
    $dt = DateTime::createFromFormat('Y-m-d', $dateOfBirth);

    if ($dt) {
        $year = (int)$dt->format('Y');

        if ($year > 2400) {
            $dt->setDate(
                $year - 543,
                (int)$dt->format('m'),
                (int)$dt->format('d')
            );
        }

        $dateOfBirth = $dt->format('Y-m-d');
    }
}
$dateofApply   = $_POST['dateofApply'] ?? null;
if ($dateofApply) {
    $dt = DateTime::createFromFormat('Y-m-d', $dateofApply);

    if ($dt) {
        $year = (int)$dt->format('Y');

        if ($year > 2400) {
            $dt->setDate(
                $year - 543,
                (int)$dt->format('m'),
                (int)$dt->format('d')
            );
        }

       $dateofApply = $dt->format('Y-m-d');
    }
}
// $ageofApply    = $_POST['ageofApply'] ?? null;
$workingYear   = $_POST['workingYear'] ?? null;
if ($workingYear) {
    $dt = DateTime::createFromFormat('Y-m-d', $workingYear);

    if ($dt) {
        $year = (int)$dt->format('Y');

        if ($year > 2400) {
            $dt->setDate(
                $year - 543,
                (int)$dt->format('m'),
                (int)$dt->format('d')
            );
        }

       $workingYear= $dt->format('Y-m-d');
    }
}
$address       = $_POST['address'] ?? null;
$telephone     = $_POST['telephone'] ?? null;
$depositTypeId   = $_POST['depositType'] ?? null;
$mark          = $_POST['mark'] ?? null;
$sex           = $_POST['sex'] ?? null;
$govType       = $_POST['govType'] ?? null;
$huswife       = $_POST['huswife'];
$mobilephone   = $_POST['mobilephone'] ?? null;
if ($mobilephone === '') {
    $mobilephone = null;
}
$updatedAt     = date('Y-m-d H:i:s');
$advAllowance  = $_POST['advAllowance'] ?? null;
$bodyId        = $_POST['bodyId'];

/* ================= รับค่า Giver ================= */
$giverTitle  = $_POST['giverTitle'] ?? [];
$giverFirstNames = $_POST['giverFirstName'] ?? [];
$giverLastNames  = $_POST['giverLastName'] ?? [];
$giverRelations  = $_POST['giverRelation'] ?? [];

/* ================= Upload File ================= */
/* ================= Upload File ================= */
$filePath = null;
$allowed_extensions = ['pdf'];
$allowed_types = ['application/pdf'];
$max_size = 2 * 1024 * 1024; // 2MB

if (!empty($_FILES['file']['name'])) {
    $file = $_FILES['file'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Upload Error!");
    }

    if ($file['size'] > $max_size) {
        die("File too large (Max 2MB)");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed_types)) {
        die("Only PDF allowed");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions)) {
        die("Invalid file extension");
    }

    $safeName = time() . "_" . preg_replace("/[^a-zA-Z0-9_.-]/", "_", $file['name']);

    // 📌 path จริงในเครื่อง (filesystem)
    $uploadDir = __DIR__ . '/../../../../uploads/';

    // 📌 path สำหรับเก็บลง DB / ใช้งานหน้าเว็บ
    $dbPath = 'uploads/' . $safeName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $safeName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
     $filePath = $dbPath; // ใช้เก็บ DB

    } else {
        die("Upload failed");
    }
}




try {

    /* ================= Insert Member ================= */
    $sqlMember = "
        INSERT INTO member (
            title,firstName, lastName, idCard, deptID , dateOfBirth,
            dateofApply, workingYear, address,
            telephone, depositTypeId, mark, sex, fileUrl, govType, updatedAt, memberCode,huswife,mobilephone,advAllowance,bodyId,status
        )
        OUTPUT INSERTED.id
        VALUES (?,?,?,
        ?,?,?
        ,?,?,?,
        ?,?,?
        ,?,?,?,
        ?,?,?
        ,?,?,?,?
        )
    ";

    $paramsMember = [
       $title, $firstName, $lastName, $idCard, $deptID , $dateOfBirth, 
        $dateofApply, $workingYear, $address,
        $telephone, $depositTypeId, $mark, $sex, $filePath, $govType, $updatedAt, $memberCode,$huswife,$mobilephone,$advAllowance,$bodyId,'ปกติ',$subId
    ];

    // ใช้ sqlsrv_query แทน sqlsrv_prepare เพื่อรองรับ OUTPUT INSERTED
    $stmtMember = sqlsrv_query($conn, $sqlMember, $paramsMember);
    
    if ($stmtMember === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    // ดึง ID ล่าสุดของ Member
    $row = sqlsrv_fetch_array($stmtMember, SQLSRV_FETCH_ASSOC);
    $lastId = $row['id']; // ✅ ใช้เป็น userId สำหรับ memberGive

    /* ================= Insert Giver ================= */
    if (!empty($giverFirstNames)) {

        $sqlGiver = "
            INSERT INTO memberGive (
                memberId, title,firstName, lastName, relation, createdAt,updatedAt
            ) VALUES (?, ?, ?, ?, ?,?,?)
        ";

        foreach ($giverFirstNames as $i => $fname) {
            $paramsGiver = [
                $lastId,
                $giverTitle[$i],
                $giverFirstNames[$i] ?? null,
                $giverLastNames[$i] ?? null,
                $giverRelations[$i] ?? null,
                date('Y-m-d H:i:s'),
                 date('Y-m-d H:i:s')
            ];

            $stmtGiver = sqlsrv_query($conn, $sqlGiver, $paramsGiver);
            if ($stmtGiver === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }
        }
    }

    sqlsrv_commit($conn);
     $_SESSION['success'] = "สร้างข้อมูล ID {$lastId} เรียบร้อยแล้ว";
     header("Location: ../../../../frontend/member/member.php");
        exit();
} catch (Exception $e) {
    sqlsrv_rollback($conn);
    die($e->getMessage());
}

?>