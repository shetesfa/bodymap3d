<?php
// ============================================================
// BodyMap 3D - Configuration File
// File: includes/config.php
// ============================================================

define('DB_HOST',     'localhost');
define('DB_NAME',     'bodymap3d_db');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

define('SITE_NAME',   'BodyMap 3D');
define('SITE_URL',    'http://localhost/bodymap3d');
define('SITE_ROOT',   __DIR__ . '/..');

define('SESSION_TIMEOUT', 3600); // 1 hour

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================
// DATABASE CONNECTION (PDO)
// ============================================================
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// ============================================================
// HELPER FUNCTIONS
// ============================================================
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUser() {
    if (!isLoggedIn()) return null;
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, username, email, full_name, role, avatar FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function awardBadge($userId, $badgeId) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)");
    $stmt->execute([$userId, $badgeId]);
}

function checkAndAwardBadges($userId) {
    $pdo = getDB();

    // Badge 1: First quiz completed
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ?");
    $stmt->execute([$userId]);
    if ($stmt->fetchColumn() >= 1) awardBadge($userId, 1);

    // Badge 2: 3 systems explored
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND organs_explored > 0");
    $stmt->execute([$userId]);
    if ($stmt->fetchColumn() >= 3) awardBadge($userId, 2);

    // Badge 3: All 6 systems completed
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND completed = 1");
    $stmt->execute([$userId]);
    if ($stmt->fetchColumn() >= 6) awardBadge($userId, 3);

    // Badge 4: Perfect score on any quiz
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND percentage = 100");
    $stmt->execute([$userId]);
    if ($stmt->fetchColumn() >= 1) awardBadge($userId, 4);

    // Badge 5: All complete
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND difficulty = 'advanced'");
    $stmt->execute([$userId]);
    $adv = $stmt->fetchColumn();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND completed = 1");
    $stmt->execute([$userId]);
    $sys = $stmt->fetchColumn();
    if ($adv >= 1 && $sys >= 6) awardBadge($userId, 5);
}
