<?php
require 'db.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM songs WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $song = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($song);
}
?>