<?php
session_start();
require 'db.php';

if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
    http_response_code(401);
    echo json_encode(['error'=>'Please login']);
    exit;
}

$userId = $_SESSION['id'];
$game = $_POST['game'] ?? 'Snake';
$score = intval($_POST['score'] ?? 0);

// Get previous highscore
$stmt = $pdo->prepare("SELECT score FROM game_scores WHERE user_id = ? AND game_name = ?");
$stmt->execute([$userId, $game]);
$existing = $stmt->fetchColumn();

if($existing === false){
    // Insert new record
    $stmt = $pdo->prepare("INSERT INTO game_scores (user_id, game_name, score) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $game, $score]);
    $isNewRecord = true;
} elseif($score > $existing){
    // Update highscore
    $stmt = $pdo->prepare("UPDATE game_scores SET score=? WHERE user_id=? AND game_name=?");
    $stmt->execute([$score, $userId, $game]);
    $isNewRecord = true;
} else {
    $isNewRecord = false;
}

echo json_encode(['newRecord' => $isNewRecord, 'score'=>$score]);
?>
