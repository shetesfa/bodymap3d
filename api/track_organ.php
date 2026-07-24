<?php
// api/track_organ.php
require_once '../includes/config.php';
if (!isLoggedIn()) jsonResponse(['error' => 'Not logged in'], 401);

$data     = json_decode(file_get_contents('php://input'), true);
$userId   = $_SESSION['user_id'];
$systemId = (int)($data['system_id'] ?? 0);
$complete = !empty($data['complete']);

$pdo = getDB();

if ($complete) {
    $pdo->prepare("INSERT INTO user_progress (user_id, system_id, organs_explored, completed)
                   VALUES (?, ?, (SELECT COUNT(*) FROM organs WHERE system_id = ?), 1)
                   ON DUPLICATE KEY UPDATE completed = 1, organs_explored = (SELECT COUNT(*) FROM organs WHERE system_id = ?)")
        ->execute([$userId, $systemId, $systemId, $systemId]);

    // Update systems count for badge checking
    checkAndAwardBadges($userId);
    jsonResponse(['success' => true]);
} else {
    $pdo->prepare("INSERT INTO user_progress (user_id, system_id, organs_explored)
                   VALUES (?, ?, 1)
                   ON DUPLICATE KEY UPDATE organs_explored = organs_explored + 1, last_visited = NOW()")
        ->execute([$userId, $systemId]);
    jsonResponse(['success' => true]);
}
