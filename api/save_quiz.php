<?php
// api/save_quiz.php
require_once '../includes/config.php';
if (!isLoggedIn()) jsonResponse(['error' => 'Not logged in'], 401);

$data = json_decode(file_get_contents('php://input'), true);
$userId     = $_SESSION['user_id'];
$difficulty = in_array($data['difficulty'] ?? '', ['beginner','intermediate','advanced']) ? $data['difficulty'] : 'beginner';
$score      = (int)($data['score']      ?? 0);
$total      = (int)($data['total']      ?? 0);
$pct        = (float)($data['percentage'] ?? 0);
$timeTaken  = (int)($data['time_taken'] ?? 0);

$pdo = getDB();
$pdo->prepare("INSERT INTO quiz_attempts (user_id, difficulty, score, total_questions, percentage, time_taken) VALUES (?, ?, ?, ?, ?, ?)")
    ->execute([$userId, $difficulty, $score, $total, $pct, $timeTaken]);

// Check and award badges
$prevBadges = $pdo->prepare("SELECT badge_id FROM user_badges WHERE user_id = ?");
$prevBadges->execute([$userId]);
$prevBadgeIds = $prevBadges->fetchAll(PDO::FETCH_COLUMN);

checkAndAwardBadges($userId);

$newBadges = $pdo->prepare("SELECT b.icon, b.name FROM user_badges ub JOIN badges b ON ub.badge_id = b.id WHERE ub.user_id = ? AND ub.badge_id NOT IN (" . (empty($prevBadgeIds) ? '0' : implode(',', $prevBadgeIds)) . ")");
$newBadges->execute([$userId]);
$newBadges = $newBadges->fetchAll(PDO::FETCH_COLUMN, 0);

jsonResponse(['success' => true, 'new_badges' => $newBadges]);
