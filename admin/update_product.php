<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    $mood = $_POST['mood'];
    $description = $_POST['description'] ?? '';
    
    // Handle image upload if a new image is provided
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'uploads/products/';
        $fileName = time() . '_' . $_FILES['image']['name'];
        $uploadPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            $image = 'products/' . $fileName;
            $stmt = $pdo->prepare("UPDATE products SET title = ?, price = ?, mood = ?, description = ?, image = ? WHERE id = ?");
            $stmt->execute([$title, $price, $mood, $description, $image, $id]);
        } else {
            echo "Error uploading image";
            exit;
        }
    } else {
        $stmt = $pdo->prepare("UPDATE products SET title = ?, price = ?, mood = ?, description = ? WHERE id = ?");
        $stmt->execute([$title, $price, $mood, $description, $id]);
    }
    
    echo "Product updated successfully!";
}
?>