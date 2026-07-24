<?php
require_once 'includes/config.php';
$pageTitle = 'Progress Dashboard';
requireLogin();
$pdo = getDB();
$userId = $_SESSION['user_id'];
$user = currentUser();

// Stats
$totalQuizzes = $pdo->prepare("SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ?");
$totalQuizzes->execute([$userId]);
$totalQuizzes = $totalQuizzes->fetchColumn();

$bestScore = $pdo->prepare("SELECT MAX(percentage) FROM quiz_attempts WHERE user_id = ?");
$bestScore->execute([$userId]);
$bestScore = round($bestScore->fetchColumn() ?? 0);

$gamesPlayed = $pdo->prepare("SELECT COUNT(*) FROM game_scores WHERE user_id = ?");
$gamesPlayed->execute([$userId]);
$gamesPlayed = $gamesPlayed->fetchColumn();

$systemsCompleted = $pdo->prepare("SELECT COUNT(*) FROM user_progress WHERE user_id = ? AND completed = 1");
$systemsCompleted->execute([$userId]);
$systemsCompleted = $systemsCompleted->fetchColumn();

$totalBadges = $pdo->prepare("SELECT COUNT(*) FROM user_badges WHERE user_id = ?");
$totalBadges->execute([$userId]);
$totalBadges = $totalBadges->fetchColumn();

// All badges
$allBadges = $pdo->query("SELECT b.*, ub.earned_at FROM badges b LEFT JOIN user_badges ub ON b.id = ub.badge_id AND ub.user_id = $userId")->fetchAll();

// Systems progress
$systems = $pdo->query("SELECT bs.*, up.organs_explored, up.completed, up.time_spent, up.last_visited
    FROM body_systems bs LEFT JOIN user_progress up ON bs.id = up.system_id AND up.user_id = $userId
    ORDER BY bs.sort_order")->fetchAll();

// Quiz history
$quizHistory = $pdo->prepare("SELECT * FROM quiz_attempts WHERE user_id = ? ORDER BY completed_at DESC LIMIT 10");
$quizHistory->execute([$userId]);
$quizHistory = $quizHistory->fetchAll();

// Game history
$gameHistory = $pdo->prepare("SELECT * FROM game_scores WHERE user_id = ? ORDER BY played_at DESC LIMIT 8");
$gameHistory->execute([$userId]);
$gameHistory = $gameHistory->fetchAll();

checkAndAwardBadges($userId);
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>📊 Learning Dashboard</h1>
    <p>Welcome back, <strong><?= sanitize($user['full_name'] ?: $user['username']) ?></strong> — track your anatomy journey</p>
</div>

<section class="section" style="padding-top:40px;background:var(--light);">
    <div class="container">

        <!-- STAT CARDS -->
        <div class="dashboard-grid" style="margin-bottom:40px;">
            <?php $stats = [
                [$bestScore . '%', 'Best Quiz Score',       'fa-star',       '#ffc107'],
                [$totalQuizzes,    'Quizzes Completed',     'fa-clipboard',  '#007A7A'],
                [$gamesPlayed,     'Games Played',          'fa-gamepad',    '#9B59B6'],
                [$systemsCompleted . '/6', 'Systems Done',  'fa-cube',       '#1A3C6E'],
                [$totalBadges,     'Badges Earned',         'fa-trophy',     '#E74C3C'],
            ];
            foreach ($stats as [$val, $label, $icon, $color]): ?>
            <div class="stat-card reveal" style="border-top-color:<?= $color ?>">
                <i class="fas <?= $icon ?>" style="font-size:28px;color:<?= $color ?>;margin-bottom:10px;"></i>
                <div class="stat-value" style="color:<?= $color ?>"><?= $val ?></div>
                <div class="stat-name"><?= $label ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:30px;">

            <!-- BADGES -->
            <div class="card reveal">
                <h3 style="margin-bottom:20px;"><i class="fas fa-trophy" style="color:var(--warning);"></i> Your Badges</h3>
                <div class="badges-grid" style="grid-template-columns:repeat(auto-fill,minmax(130px,1fr));">
                    <?php foreach ($allBadges as $badge): $earned = !empty($badge['earned_at']); ?>
                    <div class="badge-card <?= $earned ? 'earned' : 'locked' ?>">
                        <div class="badge-icon"><?= $badge['icon'] ?></div>
                        <div class="badge-name"><?= $badge['name'] ?></div>
                        <div class="badge-desc"><?= $badge['description'] ?></div>
                        <?php if ($earned): ?>
                        <div class="badge-earned-tag">✅ <?= date('M d', strtotime($badge['earned_at'])) ?></div>
                        <?php else: ?>
                        <div style="color:var(--text-lt);font-size:11px;margin-top:6px;">🔒 Locked</div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- BODY SYSTEMS PROGRESS -->
            <div class="card reveal">
                <h3 style="margin-bottom:20px;"><i class="fas fa-cube" style="color:var(--accent);"></i> Systems Progress</h3>
                <?php foreach ($systems as $sys):
                    $explored = (int)($sys['organs_explored'] ?? 0);
                    $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM organs WHERE system_id = ?");
                    $stmt2->execute([$sys['id']]);
                    $total = $stmt2->fetchColumn();
                    $pct = $total > 0 ? min(100, round($explored / $total * 100)) : 0;
                    if ($sys['completed']) $pct = 100;
                ?>
                <div class="system-progress-item">
                    <div class="sp-header">
                        <span><i class="fas <?= $sys['icon'] ?>" style="color:<?= $sys['color'] ?>"></i> <?= $sys['name'] ?></span>
                        <span style="color:<?= $sys['completed'] ? 'var(--success)' : 'var(--text-lt)' ?>;font-size:13px;">
                            <?= $sys['completed'] ? '✅ Complete' : $explored . '/' . $total . ' organs' ?>
                        </span>
                    </div>
                    <div class="sp-bar">
                        <div class="sp-fill" style="width:<?= $pct ?>%;background:<?= $sys['color'] ?>;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <a href="learn.php" class="btn btn-primary btn-sm" style="margin-top:16px;width:100%;justify-content:center;">
                    <i class="fas fa-cube"></i> Continue Learning
                </a>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

            <!-- QUIZ HISTORY -->
            <div class="card reveal">
                <h3 style="margin-bottom:16px;"><i class="fas fa-clipboard-list" style="color:var(--accent);"></i> Quiz History</h3>
                <?php if ($quizHistory): foreach ($quizHistory as $attempt):
                    $color = $attempt['percentage'] >= 80 ? 'var(--success)' : ($attempt['percentage'] >= 50 ? 'var(--warning)' : 'var(--danger)');
                ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px;background:var(--light);border-radius:8px;margin-bottom:8px;">
                    <div style="width:48px;height:48px;border-radius:50%;background:<?= $color ?>;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;flex-shrink:0;"><?= round($attempt['percentage']) ?>%</div>
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:14px;text-transform:capitalize;"><?= $attempt['difficulty'] ?> Quiz</div>
                        <div style="font-size:12px;color:var(--text-lt);"><?= $attempt['score'] ?>/<?= $attempt['total_questions'] * (20/1) ?> pts · <?= date('M d, Y', strtotime($attempt['completed_at'])) ?></div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <p style="color:var(--text-lt);text-align:center;padding:20px 0;">No quizzes taken yet.</p>
                <a href="quiz.php" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Take Your First Quiz</a>
                <?php endif; ?>
            </div>

            <!-- GAME SCORES -->
            <div class="card reveal">
                <h3 style="margin-bottom:16px;"><i class="fas fa-gamepad" style="color:var(--accent);"></i> Game Scores</h3>
                <?php if ($gameHistory): foreach ($gameHistory as $gs): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px;background:var(--light);border-radius:8px;margin-bottom:8px;">
                    <div style="font-size:24px;">🎮</div>
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:14px;"><?= sanitize($gs['game_name']) ?></div>
                        <div style="font-size:12px;color:var(--text-lt);"><?= date('M d, Y', strtotime($gs['played_at'])) ?></div>
                    </div>
                    <div style="font-weight:700;font-size:18px;color:var(--accent);"><?= $gs['score'] ?> pts</div>
                </div>
                <?php endforeach; else: ?>
                <p style="color:var(--text-lt);text-align:center;padding:20px 0;">No games played yet.</p>
                <a href="games.php" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">Play Now</a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
