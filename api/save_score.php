<?php
// api/save_score.php
require_once '../includes/config.php';
if (!isLoggedIn()) jsonResponse(['error' => 'Not logged in'], 401);

$data      = json_decode(file_get_contents('php://input'), true);
$userId    = $_SESSION['user_id'];
$gameName  = sanitize($data['game_name'] ?? 'Unknown');
$score     = (int)($data['score'] ?? 0);
$timeTaken = (int)($data['time_taken'] ?? 0);

getDB()->prepare("INSERT INTO game_scores (user_id, game_name, score, time_taken) VALUES (?, ?, ?, ?)")
    ->execute([$userId, $gameName, $score, $timeTaken]);

jsonResponse(['success' => true]);
