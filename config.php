<?php
// إعداد اتصال قاعدة البيانات - عدِّل القيم لتطابق بيئتك
$db_host = 'localhost';
$db_name = 's-online';
$db_user = 'root';
$db_pass = '';

// كلمة مرور المدير الافتراضية (غيّرها قبل الاستخدام)
$admin_password_plain = 'admin123';

// PDO
try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('DB connection failed: ' . $e->getMessage());
}

// Start session
if (session_status() === PHP_SESSION_NONE) session_start();