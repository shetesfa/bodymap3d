<?php
require_once 'includes/config.php';
$pageTitle = 'Interactive Human Anatomy Learning';
$pdo = getDB();
$systemsCount = $pdo->query("SELECT COUNT(*) FROM body_systems")->fetchColumn();
$organsCount  = $pdo->query("SELECT COUNT(*) FROM organs")->fetchColumn();
$quizCount    = $pdo->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">🧬 Interactive Anatomy Platform</div>
        <h1>Explore the <span>Human Body</span><br>Like Never Before</h1>
        <p>Discover anatomy through interactive 3D models, voice narration, educational games, and quizzes — built for students who want to learn visually.</p>
        <div class="hero-btns">
            <a href="learn.php" class="btn btn-primary"><i class="fas fa-cube"></i> Start 3D Learning</a>
            <a href="quiz.php" class="btn btn-outline"><i class="fas fa-question-circle"></i> Take a Quiz</a>
            <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-outline"><i class="fas fa-user-plus"></i> Free Registration</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- STATS -->
<div class="stats-bar">
    <div class="stats-grid container">
        <div class="stat-item">
            <div class="stat-num" data-counter data-target="206">0</div>
            <div class="stat-label">Bones in the Body</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-counter data-target="<?= $systemsCount ?>">0</div>
            <div class="stat-label">Body Systems</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-counter data-target="<?= $organsCount ?>">0</div>
            <div class="stat-label">Interactive Organs</div>
        </div>
        <div class="stat-item">
            <div class="stat-num" data-counter data-target="<?= $quizCount ?>">0</div>
            <div class="stat-label">Quiz Questions</div>
        </div>
    </div>
</div>

<!-- FEATURES -->
<section class="section">
    <div class="container">
        <div class="section-header center reveal">
            <h2 class="section-title">Everything You Need to Master Anatomy</h2>
            <p class="section-subtitle">A complete interactive learning platform combining visual exploration with proven educational methods.</p>
        </div>
        <div class="cards-grid">
            <?php
            $features = [
                ['🫀', 'Interactive 3D Models', 'Rotate, zoom, and pan detailed 3D models of all 6 major body systems. Full touchscreen support.', 'learn.php'],
                ['🎙️', 'Voice Narration', 'Built-in AI voice assistant reads organ descriptions and fun facts aloud as you explore.', 'learn.php'],
                ['🎮', 'Educational Games', '4 anatomy games — Organ Hunt, Time Challenge, Drag & Drop, and System Match.', 'games.php'],
                ['📝', 'Quiz Zone', 'Beginner to advanced quizzes with instant feedback, explanations, and score tracking.', 'quiz.php'],
                ['🏆', 'Achievement Badges', 'Earn 5 exclusive badges as you complete systems, perfect quizzes, and reach milestones.', 'dashboard.php'],
                ['📊', 'Progress Dashboard', 'Track your scores, time spent, systems explored, and learning progress in real time.', 'dashboard.php'],
            ];
            foreach ($features as [$icon, $title, $desc, $link]): ?>
            <div class="card card-accent reveal" style="animation-delay:0.1s">
                <div class="card-icon"><?= $icon ?></div>
                <h3><?= $title ?></h3>
                <p><?= $desc ?></p>
                <a href="<?= $link ?>" class="btn btn-primary btn-sm" style="margin-top:16px;">Explore <i class="fas fa-arrow-right"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BODY SYSTEMS -->
<section class="section section-light">
    <div class="container">
        <div class="section-header center reveal">
            <h2 class="section-title">6 Complete Body Systems</h2>
            <p class="section-subtitle">Click any system to start exploring with interactive 3D models and hotspot information panels.</p>
        </div>
        <div class="cards-grid">
            <?php
            $systems = $pdo->query("SELECT * FROM body_systems ORDER BY sort_order")->fetchAll();
            foreach ($systems as $sys): ?>
            <a href="learn.php?system=<?= $sys['slug'] ?>" style="text-decoration:none;">
                <div class="card reveal" style="border-top:4px solid <?= $sys['color'] ?>;cursor:pointer;">
                    <div class="card-icon"><i class="fas <?= $sys['icon'] ?>" style="color:<?= $sys['color'] ?>"></i></div>
                    <h3><?= $sys['name'] ?></h3>
                    <p><?= mb_substr($sys['description'], 0, 120) ?>...</p>
                    <div style="margin-top:12px;font-size:13px;color:var(--accent);font-weight:600;">
                        <?php
                        $cnt = $pdo->prepare("SELECT COUNT(*) FROM organs WHERE system_id = ?");
                        $cnt->execute([$sys['id']]);
                        echo $cnt->fetchColumn() . ' interactive organs →';
                        ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- BENEFITS -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header center reveal">
            <h2 class="section-title" style="color:var(--accent-lt)">Why Learn with BodyMap 3D?</h2>
        </div>
        <div class="cards-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px,1fr))">
            <?php $benefits = [
                ['👁️','Learn Visually','See anatomy in 3D, not just textbook diagrams. Visual learning improves memory by up to 65%.'],
                ['🔬','Explore Deeply','Click any organ to read scientific names, functions, diseases, and surprising fun facts.'],
                ['🧠','Improve Memory','Games and quizzes reinforce what you learn with active recall — the most effective study method.'],
                ['📱','Learn Anywhere','Fully responsive on mobile, tablet, and desktop. Study anytime, anywhere, on any device.'],
            ];
            foreach ($benefits as [$icon, $title, $desc]): ?>
            <div class="card reveal" style="background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);">
                <div class="card-icon"><?= $icon ?></div>
                <h3 style="color:var(--accent-lt)"><?= $title ?></h3>
                <p style="color:#AABBD0;"><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section">
    <div class="container">
        <div class="section-header center reveal">
            <h2 class="section-title">What Students Say</h2>
        </div>
        <div class="cards-grid">
            <?php $testimonials = [
                ['"BodyMap 3D completely changed how I study anatomy. The 3D heart model is incredible!"', 'Sara K.', 'Grade 10 Biology Student', '⭐⭐⭐⭐⭐'],
                ['"I scored an A on my biology test after one week of using the Quiz Zone. Highly recommend!"', 'Ahmed M.', 'Grade 11 Science Student', '⭐⭐⭐⭐⭐'],
                ['"The voice narration feature helps me learn while I look at the models. Best study tool ever!"', 'Liya T.', 'Grade 9 Student', '⭐⭐⭐⭐⭐'],
            ];
            foreach ($testimonials as [$quote, $name, $role, $stars]): ?>
            <div class="card reveal">
                <div style="font-size:22px;margin-bottom:10px;"><?= $stars ?></div>
                <p style="font-style:italic;color:var(--text-lt);font-size:15px;margin-bottom:16px;"><?= $quote ?></p>
                <div style="font-weight:700;color:var(--primary);"><?= $name ?></div>
                <div style="font-size:13px;color:var(--text-lt);"><?= $role ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="section section-dark" style="padding:60px 24px;text-align:center;">
    <div class="container">
        <h2 style="font-family:'Poppins',sans-serif;color:#fff;font-size:36px;margin-bottom:16px;">Ready to Explore the Human Body?</h2>
        <p style="color:#AABBD0;font-size:18px;margin-bottom:32px;">Join students learning anatomy in a smarter, more visual way.</p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="learn.php" class="btn btn-primary"><i class="fas fa-cube"></i> Open 3D Learning Center</a>
            <a href="register.php" class="btn btn-outline"><i class="fas fa-user-plus"></i> Create Free Account</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
