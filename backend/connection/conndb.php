<?php

$configFile = __DIR__ . '/dbconnection.txt';

if (!file_exists($configFile)) {
    die("Config file not found");
}

// อ่านไฟล์เป็น array
$configLines = file($configFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$config = [];
foreach ($configLines as $line) {
    list($key, $value) = explode('=', $line, 2);
    $config[trim($key)] = trim($value);
}

// กำหนดค่าจากไฟล์
$serverName = $config['serverName'];
$dbName     = $config['dbName'];
$userName   = $config['userName'];
$passWord   = $config['passWord'];

$connectionInfo = [
    "Database" => $dbName,
    "UID" => $userName,
    "PWD" => $passWord,
    "CharacterSet" => 'UTF-8',
    "MultipleActiveResultSets" => true,
    "TrustServerCertificate" => "yes"
];

// เชื่อมต่อ SQL Server
$conn = sqlsrv_connect($serverName, $connectionInfo);

if ($conn === false) {
    die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

?>
