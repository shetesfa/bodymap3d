<?php
require_once 'includes/config.php';
$pageTitle = 'Quiz Zone';
$pdo = getDB();

$difficulty = isset($_GET['level']) ? sanitize($_GET['level']) : 'beginner';
if (!in_array($difficulty, ['beginner','intermediate','advanced'])) $difficulty = 'beginner';

$limits = ['beginner' => 5, 'intermediate' => 10, 'advanced' => 20];
$limit  = $limits[$difficulty];

$stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE difficulty = ? ORDER BY RAND() LIMIT ?");
$stmt->bindValue(1, $difficulty);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->execute();
$questions = $stmt->fetchAll();

$points = ['beginner' => 20, 'intermediate' => 10, 'advanced' => 5];
$pointsEach = $points[$difficulty];

include 'includes/header.php';
?>

<div class="page-hero">
    <h1>📝 Quiz Zone</h1>
    <p>Test your anatomy knowledge — choose your difficulty level</p>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container" style="max-width:800px;">

        <!-- Difficulty Tabs -->
        <div class="system-tabs" style="justify-content:center;margin-bottom:30px;">
            <?php foreach (['beginner' => ['🌱','Beginner','5 Questions'], 'intermediate' => ['📚','Intermediate','10 Questions'], 'advanced' => ['🔬','Advanced','20 Questions']] as $lvl => [$icon,$label,$count]): ?>
            <a href="quiz.php?level=<?= $lvl ?>" style="text-decoration:none;">
                <div class="system-tab <?= $lvl === $difficulty ? 'active' : '' ?>">
                    <?= $icon ?> <?= $label ?>
                    <small style="font-size:11px;font-weight:400;display:block;"><?= $count ?></small>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Quiz Info Card -->
        <div class="card" style="margin-bottom:24px;text-align:center;" id="quiz-intro">
            <?php $icons = ['beginner' => '🌱', 'intermediate' => '📚', 'advanced' => '🔬']; ?>
            <div style="font-size:52px;margin-bottom:12px;"><?= $icons[$difficulty] ?></div>
            <h2 style="color:var(--primary);margin-bottom:8px;"><?= ucfirst($difficulty) ?> Quiz</h2>
            <p style="color:var(--text-lt);"><?= $limit ?> questions · <?= $pointsEach ?> points each · Total: <?= $limit * $pointsEach ?> points</p>
            <button class="btn btn-primary" style="margin-top:20px;font-size:18px;padding:16px 40px;" onclick="startQuiz()">
                ▶ Start Quiz
            </button>
        </div>

        <!-- Quiz Area (hidden until start) -->
        <div id="quiz-area" style="display:none;">
            <!-- Progress -->
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <span id="quiz-progress-text" style="font-size:14px;font-weight:600;color:var(--text-lt);">Question 1 of <?= $limit ?></span>
                <span style="font-size:14px;font-weight:600;">Score: <span id="quiz-score" style="color:var(--accent);">0</span></span>
            </div>
            <div class="progress-bar" style="margin-bottom:24px;">
                <div class="progress-fill" id="quiz-progress-fill" style="width:0%"></div>
            </div>

            <!-- Question -->
            <div class="card" style="margin-bottom:20px;">
                <div style="font-size:13px;font-weight:600;color:var(--accent);text-transform:uppercase;letter-spacing:1px;margin-bottom:12px;" id="quiz-qtype">Multiple Choice</div>
                <div style="font-size:20px;font-weight:600;color:var(--primary);line-height:1.4;" id="quiz-question">Loading...</div>
            </div>

            <!-- Options -->
            <div class="quiz-options" id="quiz-options"></div>

            <!-- Explanation -->
            <div class="explanation-box" id="quiz-explanation"></div>

            <!-- Next Button -->
            <div style="text-align:right;margin-top:20px;">
                <button class="btn btn-primary" id="quiz-next-btn" onclick="nextQuestion()" style="display:none;">
                    Next Question <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- Results (hidden until done) -->
        <div id="quiz-results" style="display:none;" class="card">
            <div style="text-align:center;">
                <div id="result-emoji" style="font-size:72px;margin-bottom:16px;">🎉</div>
                <h2 style="color:var(--primary);margin-bottom:8px;">Quiz Complete!</h2>
                <div style="font-family:'Poppins',sans-serif;font-size:52px;font-weight:700;color:var(--accent);margin:16px 0;" id="result-score">0</div>
                <div style="font-size:18px;color:var(--text-lt);margin-bottom:8px;" id="result-grade">—</div>
                <div style="margin-bottom:24px;" id="result-stats"></div>
                <div id="result-badges"></div>
                <div style="display:flex;gap:12px;justify-content:center;margin-top:24px;flex-wrap:wrap;">
                    <a href="quiz.php?level=<?= $difficulty ?>" class="btn btn-primary"><i class="fas fa-redo"></i> Try Again</a>
                    <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-chart-bar"></i> View Dashboard</a>
                    <?php if ($difficulty !== 'advanced'): ?>
                    <?php $next = ['beginner' => 'intermediate', 'intermediate' => 'advanced'][$difficulty]; ?>
                    <a href="quiz.php?level=<?= $next ?>" class="btn btn-outline"><i class="fas fa-arrow-up"></i> Try <?= ucfirst($next) ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
const questions = <?= json_encode($questions) ?>;
const pointsEach = <?= $pointsEach ?>;
let qIdx = 0, score = 0, correctCount = 0;

function startQuiz() {
    document.getElementById('quiz-intro').style.display = 'none';
    document.getElementById('quiz-area').style.display = '';
    qIdx = 0; score = 0; correctCount = 0;
    loadQuestion();
}

function loadQuestion() {
    if (qIdx >= questions.length) { showResults(); return; }
    const q = questions[qIdx];
    document.getElementById('quiz-progress-text').textContent = `Question ${qIdx + 1} of ${questions.length}`;
    document.getElementById('quiz-progress-fill').style.width = (qIdx / questions.length * 100) + '%';
    document.getElementById('quiz-question').textContent = q.question;
    document.getElementById('quiz-explanation').style.display = 'none';
    document.getElementById('quiz-next-btn').style.display = 'none';

    const opts = document.getElementById('quiz-options');
    opts.innerHTML = '';
    const letters = ['a','b','c','d'];
    const labels = ['A', 'B', 'C', 'D'];
    letters.forEach((l, i) => {
        const btn = document.createElement('button');
        btn.className = 'quiz-option';
        btn.innerHTML = `<span class="option-letter">${labels[i]}</span>${q['option_' + l]}`;
        btn.onclick = () => checkAnswer(l, btn);
        opts.appendChild(btn);
    });
}

function checkAnswer(selected, btn) {
    const q = questions[qIdx];
    document.querySelectorAll('.quiz-option').forEach(b => { b.disabled = true; b.onclick = null; });
    const expl = document.getElementById('quiz-explanation');
    expl.style.display = 'block';
    expl.textContent = '📖 ' + (q.explanation || '');
    if (selected === q.correct_answer) {
        btn.classList.add('selected','correct');
        score += pointsEach; correctCount++;
        document.getElementById('quiz-score').textContent = score;
    } else {
        btn.classList.add('selected','wrong');
        // Highlight correct
        const letters = ['a','b','c','d'];
        document.querySelectorAll('.quiz-option').forEach((b, i) => {
            if (letters[i] === q.correct_answer) b.classList.add('selected','correct');
        });
    }
    document.getElementById('quiz-next-btn').style.display = '';
    // Track attempt
    <?php if (isLoggedIn()): ?>
    if (qIdx === questions.length - 1) {
        // Save at end
    }
    <?php endif; ?>
}

function nextQuestion() {
    qIdx++;
    loadQuestion();
}

function showResults() {
    document.getElementById('quiz-area').style.display = 'none';
    document.getElementById('quiz-results').style.display = '';
    const maxScore = questions.length * pointsEach;
    const pct = Math.round(score / maxScore * 100);
    document.getElementById('result-score').textContent = score + '/' + maxScore;
    const [emoji, grade] = pct >= 90 ? ['🏆','Excellent! You are an anatomy expert!'] :
                           pct >= 70 ? ['😊','Great job! Keep exploring!'] :
                           pct >= 50 ? ['📚','Good effort! Review and try again.'] :
                                       ['💪','Keep studying! You can do better!'];
    document.getElementById('result-emoji').textContent = emoji;
    document.getElementById('result-grade').textContent = grade;
    document.getElementById('result-stats').innerHTML = `
        <span style="background:var(--light);padding:6px 14px;border-radius:20px;font-size:14px;margin:4px;display:inline-block;">✅ ${correctCount} Correct</span>
        <span style="background:var(--light);padding:6px 14px;border-radius:20px;font-size:14px;margin:4px;display:inline-block;">❌ ${questions.length - correctCount} Wrong</span>
        <span style="background:var(--light);padding:6px 14px;border-radius:20px;font-size:14px;margin:4px;display:inline-block;">📊 ${pct}%</span>
    `;

    // Save score via API
    <?php if (isLoggedIn()): ?>
    fetch('api/save_quiz.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ difficulty: '<?= $difficulty ?>', score: score, total: questions.length, percentage: pct, time_taken: 0 })
    }).then(r => r.json()).then(d => {
        if (d.new_badges?.length) {
            document.getElementById('result-badges').innerHTML =
                '<div style="margin-top:16px;padding:16px;background:rgba(0,122,122,0.1);border-radius:10px;">' +
                '<h4 style="color:var(--accent);margin-bottom:8px;">🎉 New Badge Earned!</h4>' +
                d.new_badges.map(b => `<span style="font-size:24px;">${b}</span>`).join(' ') + '</div>';
        }
    });
    <?php endif; ?>
}
</script>

<?php include 'includes/footer.php'; ?>
