<?php
// Update these settings to match your XAMPP MySQL configuration.
$db_host = 'localhost';
$db_name = 'student_registration';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Please check config.php and import schema.sql.');
}
if (session_status() === PHP_SESSION_NONE) session_start();
?>
