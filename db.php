<?php
$host = 'localhost';  // Usually localhost
$db   = 'moodbuddy';  // Your database name
$user = 'root';       // Your DB username (default is 'root' in XAMPP)
$pass = '';           // Your DB password (empty in XAMPP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Set error mode
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>
