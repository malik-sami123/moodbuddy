<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['mood'] = $_POST['mood'];
    $_SESSION['gender'] = $_POST['gender'];

    // Redirect to result page (no resubmission issue)
    header("Location: mood_result.php");
    exit();
} else {
    // agar koi sidha access kare
    header("Location: index.php");
    exit();
}
