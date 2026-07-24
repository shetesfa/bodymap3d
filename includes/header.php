<?php
// includes/header.php
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BodyMap 3D - Interactive Human Anatomy Learning System with 3D models, games, quizzes and progress tracking">
    <title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' | ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?= $currentPage ?>-page" id="top">

<!-- DARK MODE TOGGLE -->
<button id="darkModeToggle" title="Toggle Dark Mode">🌙</button>

<!-- NAVIGATION -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?= SITE_URL ?>" class="nav-brand">
            <span class="brand-icon">🧬</span>
            <span>BodyMap <span class="brand-accent">3D</span></span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>

        <ul class="nav-menu" id="navMenu">
            <li><a href="<?= SITE_URL ?>" class="<?= $currentPage === 'index' ? 'active' : '' ?>"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> About</a></li>
            <li><a href="<?= SITE_URL ?>/learn.php" class="<?= $currentPage === 'learn' ? 'active' : '' ?>"><i class="fas fa-cube"></i> 3D Learning</a></li>
            <li><a href="<?= SITE_URL ?>/games.php" class="<?= $currentPage === 'games' ? 'active' : '' ?>"><i class="fas fa-gamepad"></i> Games</a></li>
            <li><a href="<?= SITE_URL ?>/quiz.php" class="<?= $currentPage === 'quiz' ? 'active' : '' ?>"><i class="fas fa-question-circle"></i> Quiz</a></li>
            <?php if (isLoggedIn()): ?>
            <li><a href="<?= SITE_URL ?>/dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Dashboard</a></li>
            <li class="nav-user">
                <span class="nav-username"><i class="fas fa-user-circle"></i> <?= sanitize($user['username']) ?></span>
                <a href="<?= SITE_URL ?>/logout.php" class="btn-nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
            <?php else: ?>
            <li><a href="<?= SITE_URL ?>/login.php" class="btn-nav-login"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
