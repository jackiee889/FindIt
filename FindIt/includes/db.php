<?php
declare(strict_types=1);

$host = 'localhost';
$dbname = 'findit_db';
$username = 'root';
$password = '';

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    exit('เชื่อมต่อฐานข้อมูลไม่สำเร็จ กรุณาตรวจสอบ includes/db.php และการเปิด MySQL ใน XAMPP');
}
