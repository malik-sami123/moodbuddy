<?php
session_start();

// Redirect to login page if not logged in
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

// Optional: Check session validity against database
require_once 'db.php';
if(isset($_SESSION['admin_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM admin_users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    if($stmt->rowCount() === 0) {
        // Invalid session - user doesn't exist
        session_destroy();
        header('Location: index.php');
        exit();
    }
}
// Session timeout (30 minutes)
$inactive = 1800; // 30 minutes in seconds
if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive)) {
    // Last request was more than 30 minutes ago
    session_unset();
    session_destroy();
    header('Location: index.php?timeout=1');
    exit();
}
$_SESSION['last_activity'] = time(); // Update last activity time
?>
