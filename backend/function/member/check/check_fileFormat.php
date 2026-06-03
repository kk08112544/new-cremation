

<?php

header('Content-Type: application/json; charset=utf-8');

$allowed_extensions = ['pdf','jpg','jpeg'];
$allowed_types = ['application/pdf','image/jpeg'];
$max_size = 2 * 1024 * 1024;

// เช็คว่ามีไฟล์ส่งมาหรือไม่
if (!isset($_FILES['file'])) {
    echo json_encode([
        "success" => false,
        "message" => "No file uploaded"
    ]);
    exit;
}

$file = $_FILES['file'];

// check upload error
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "success" => false,
        "message" => "Upload error"
    ]);
    exit;
}

// check size
if ($file['size'] > $max_size) {
    echo json_encode([
        "success" => false,
        "message" => "ไฟล์ต้องไม่เกิน 2MB"
    ]);
    exit;
}

// ตรวจจำนวน .
$fileName = $file['name'];
$dotCount = substr_count($fileName, '.');

if ($dotCount !== 1) {
    echo json_encode([
        "success" => false,
        "message" => "ต้องเป็น .pdf อย่างเดียวเท่านั้นห้ามมี  . อื่่น เช่น .exe .cmd เป็นต้น"
    ]);
    exit;
}

// check extension
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed_extensions)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid file extension"
    ]);
    exit;
}

// check MIME TYPE จริง
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$real_mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($real_mime, $allowed_types)) {
    echo json_encode([
        "success" => false,
        "message" => "ต้องเป็น .pdf อย่างเดียวเท่านั้น"
    ]);
    exit;
}

// ผ่าน
echo json_encode([
    "success" => true,
    "message" => "VALID FILE"
]);