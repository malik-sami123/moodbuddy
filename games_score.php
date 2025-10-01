<?php
session_start();
require 'db.php';

if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
    echo json_encode(['error'=>'Login required']);
    exit();
}

$userId = $_SESSION['id'];
$game = $_POST['game'] ?? '';
$score = intval($_POST['score'] ?? 0);

if(empty($game)) {
    echo json_encode(['error'=>'Game not specified']);
    exit();
}

// Check previous highscore
$stmt = $pdo->prepare("SELECT * FROM user_scores WHERE user_id=? AND game_name=?");
$stmt->execute([$userId, $game]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

$newRecord = false;

if($existing){
    if($score > $existing['highscore']){
        $stmt = $pdo->prepare("UPDATE user_scores SET highscore=? WHERE id=?");
        $stmt->execute([$score, $existing['id']]);
        $newRecord = true;
    }
}else{
    $stmt = $pdo->prepare("INSERT INTO user_scores (user_id, game_name, highscore) VALUES (?,?,?)");
    $stmt->execute([$userId, $game, $score]);
    $newRecord = true;
}

echo json_encode(['success'=>true,'newRecord'=>$newRecord,'score'=>$score]);
?>
