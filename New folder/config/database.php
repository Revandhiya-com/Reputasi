<?php
// config/database.php
$host = 'localhost';
$db_name = 'tanimart';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host={$host};dbname={$db_name}", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $exception) {
    die("Database Connection failed: " . $exception->getMessage() . "<br>Please make sure MySQL is running in XAMPP and you have imported <b>tanimart.sql</b>.");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}
