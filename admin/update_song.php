<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $singer = $_POST['singer'];
    $mood = $_POST['mood'];
    $file_path = $_POST['file_path'];
    $description = $_POST['description'] ?? '';
    
    $stmt = $pdo->prepare("UPDATE songs SET title = ?, singer = ?, mood = ?, file_path = ?, description = ? WHERE id = ?");
    
    if ($stmt->execute([$title, $singer, $mood, $file_path, $description, $id])) {
        echo "Song updated successfully!";
    } else {
        echo "Error updating song: " . implode(", ", $stmt->errorInfo());
    }
}
?>