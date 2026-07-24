<?php
require_once 'includes/config.php';
$pageTitle = 'Game Zone';
$pdo = getDB();
// Load all organs for games
$allOrgans = $pdo->query("SELECT o.*, b.name as system_name FROM organs o JOIN body_systems b ON o.system_id = b.id")->fetchAll();
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>🎮 Game Zone</h1>
    <p>Test your anatomy knowledge with 4 interactive games</p>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container">

        <!-- Game Selector -->
        <div class="system-tabs" style="margin-bottom:30px;">
            <div class="system-tab active" onclick="switchGame('organ-hunt', this)">🔍 Organ Hunt</div>
            <div class="system-tab" onclick="switchGame('time-challenge', this)">⏱ Time Challenge</div>
            <div class="system-tab" onclick="switchGame('drag-drop', this)">🏷 Drag & Drop</div>
            <div class="system-tab" onclick="switchGame('system-match', this)">🔗 System Match</div>
        </div>

        <!-- ======================== GAME 1: ORGAN HUNT ======================== -->
        <div id="game-organ-hunt" class="game-card">
            <div class="game-header">
                <h2>🔍 Organ Hunt</h2>
                <div class="game-score-board">
                    <span>Score: <strong id="oh-score">0</strong></span>
                    <span>Q: <strong id="oh-qnum">1</strong>/<?= count($allOrgans) <= 10 ? count($allOrgans) : 10 ?></span>
                </div>
            </div>
            <div class="game-body">
                <div class="question-box" id="oh-question">Press Start to begin!</div>
                <div class="answers-grid" id="oh-answers"></div>
                <div class="feedback-box" id="oh-feedback"></div>
                <div style="text-align:center;margin-top:16px;">
                    <button class="btn btn-primary" id="oh-start-btn" onclick="startOrganHunt()">▶ Start Game</button>
                </div>
            </div>
        </div>

        <!-- ======================== GAME 2: TIME CHALLENGE ======================== -->
        <div id="game-time-challenge" class="game-card" style="display:none;">
            <div class="game-header">
                <h2>⏱ Time Challenge</h2>
                <div class="game-score-board">
                    <span>Score: <strong id="tc-score">0</strong></span>
                    <span>Streak: <strong id="tc-streak">0</strong>🔥</span>
                </div>
            </div>
            <div class="game-body" style="text-align:center;">
                <div class="timer-display" id="tc-timer">60</div>
                <div class="question-box" id="tc-question" style="margin:20px 0;">Press Start to begin!</div>
                <div class="answers-grid" id="tc-answers" style="max-width:500px;margin:0 auto 16px;"></div>
                <button class="btn btn-primary" id="tc-start-btn" onclick="startTimeChallenge()">▶ Start Challenge</button>
            </div>
        </div>

        <!-- ======================== GAME 3: DRAG & DROP ======================== -->
        <div id="game-drag-drop" class="game-card" style="display:none;">
            <div class="game-header">
                <h2>🏷 Drag & Drop Anatomy</h2>
                <div class="game-score-board">
                    <span>Correct: <strong id="dd-score">0</strong>/5</span>
                </div>
            </div>
            <div class="game-body">
                <p style="margin-bottom:20px;color:var(--text-lt);">Drag each organ label to its correct description on the right.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div>
                        <h4 style="margin-bottom:12px;color:var(--accent);">Organ Labels</h4>
                        <div id="dd-labels">
                            <?php $ddOrgans = [['Heart','heart'],['Brain','brain'],['Liver','liver'],['Lungs','lungs'],['Kidneys','kidneys']];
                            foreach ($ddOrgans as [$label, $key]): ?>
                            <div class="drag-label" draggable="true" data-organ="<?= $key ?>"
                                 ondragstart="dragStart(event)"><?= $label ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div>
                        <h4 style="margin-bottom:12px;color:var(--accent);">Drop Zones</h4>
                        <?php $zones = [
                            ['heart',   'Pumps blood throughout the body'],
                            ['brain',   'Controls all body functions and thought'],
                            ['liver',   'Detoxifies blood and produces bile'],
                            ['lungs',   'Responsible for breathing and gas exchange'],
                            ['kidneys', 'Filters waste and produces urine'],
                        ];
                        foreach ($zones as [$target, $hint]): ?>
                        <div class="drop-zone" data-target="<?= $target ?>"
                             ondragover="allowDrop(event)" ondrop="dropOrgan(event)"
                             style="margin-bottom:10px;">
                            <?= $hint ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="feedback-box" id="dd-feedback" style="margin-top:16px;"></div>
                <button class="btn btn-outline btn-sm" onclick="resetDragDrop()" style="margin-top:12px;">🔄 Reset</button>
            </div>
        </div>

        <!-- ======================== GAME 4: SYSTEM MATCH ======================== -->
        <div id="game-system-match" class="game-card" style="display:none;">
            <div class="game-header">
                <h2>🔗 Body System Match</h2>
                <div class="game-score-board">
                    <span>Score: <strong id="sm-score">0</strong></span>
                </div>
            </div>
            <div class="game-body">
                <p style="margin-bottom:20px;color:var(--text-lt);">Match each organ to its correct body system.</p>
                <div id="sm-game-area">
                    <button class="btn btn-primary" onclick="startSystemMatch()">▶ Start Match</button>
                </div>
                <div class="feedback-box" id="sm-feedback" style="margin-top:16px;"></div>
            </div>
        </div>

        <!-- LEADERBOARD -->
        <div class="card" style="margin-top:30px;">
            <h3 style="margin-bottom:16px;"><i class="fas fa-trophy" style="color:var(--warning);"></i> Today's Top Players</h3>
            <div id="leaderboard">
                <?php
                $top = $pdo->query("SELECT u.username, g.game_name, MAX(g.score) as best_score
                    FROM game_scores g JOIN users u ON g.user_id = u.id
                    GROUP BY u.username, g.game_name ORDER BY best_score DESC LIMIT 5")->fetchAll();
                if ($top): foreach ($top as $i => $row): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px;border-radius:8px;background:var(--light);margin-bottom:8px;">
                    <span style="font-size:24px;"><?= ['🥇','🥈','🥉','4️⃣','5️⃣'][$i] ?></span>
                    <div style="flex:1;"><strong><?= sanitize($row['username']) ?></strong> <span style="font-size:12px;color:var(--text-lt);"><?= $row['game_name'] ?></span></div>
                    <span style="font-weight:700;color:var(--accent);"><?= $row['best_score'] ?> pts</span>
                </div>
                <?php endforeach; else: ?>
                <p style="color:var(--text-lt);">No scores yet. Be the first to play!</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<script>
// ======================== SHARED DATA ========================
const gameOrgans = <?= json_encode(array_map(fn($o) => [
    'id'     => $o['id'],
    'name'   => $o['name'],
    'desc'   => $o['description'],
    'system' => $o['system_name'],
], $allOrgans)) ?>;

function switchGame(id, btn) {
    ['organ-hunt','time-challenge','drag-drop','system-match'].forEach(g => {
        document.getElementById('game-' + g).style.display = g === id ? '' : 'none';
    });
    document.querySelectorAll('.system-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
}

// ======================== GAME 1: ORGAN HUNT ========================
let ohQ = [], ohIdx = 0, ohScore = 0;

function startOrganHunt() {
    ohQ = shuffle([...gameOrgans]).slice(0, 10);
    ohIdx = 0; ohScore = 0;
    document.getElementById('oh-score').textContent = 0;
    document.getElementById('oh-start-btn').style.display = 'none';
    loadOHQuestion();
}

function loadOHQuestion() {
    if (ohIdx >= ohQ.length) { ohGameOver(); return; }
    const q = ohQ[ohIdx];
    document.getElementById('oh-qnum').textContent = ohIdx + 1;
    document.getElementById('oh-question').textContent = 'Which organ does this describe?\n"' + q.desc.slice(0,100) + '..."';
    document.getElementById('oh-feedback').textContent = '';
    document.getElementById('oh-feedback').className = 'feedback-box';
    const wrongs = shuffle(gameOrgans.filter(o => o.id !== q.id)).slice(0, 3);
    const opts = shuffle([q, ...wrongs]);
    const grid = document.getElementById('oh-answers');
    grid.innerHTML = '';
    opts.forEach(opt => {
        const btn = document.createElement('button');
        btn.className = 'answer-btn';
        btn.textContent = opt.name;
        btn.onclick = () => checkOHAnswer(opt.id === q.id, btn);
        grid.appendChild(btn);
    });
}

function checkOHAnswer(correct, btn) {
    document.querySelectorAll('.answer-btn').forEach(b => b.onclick = null);
    const fb = document.getElementById('oh-feedback');
    if (correct) {
        btn.classList.add('correct');
        ohScore += 10;
        document.getElementById('oh-score').textContent = ohScore;
        fb.textContent = '✅ Correct! +10 points';
        fb.className = 'feedback-box feedback-correct';
    } else {
        btn.classList.add('wrong');
        fb.textContent = '❌ Wrong! Try the next one.';
        fb.className = 'feedback-box feedback-wrong';
    }
    setTimeout(() => { ohIdx++; loadOHQuestion(); }, 1400);
}

function ohGameOver() {
    document.getElementById('oh-question').textContent = '🎉 Game Over! Score: ' + ohScore + '/100';
    document.getElementById('oh-answers').innerHTML = '';
    document.getElementById('oh-start-btn').textContent = '🔄 Play Again';
    document.getElementById('oh-start-btn').style.display = '';
    saveScore('Organ Hunt', ohScore);
}

// ======================== GAME 2: TIME CHALLENGE ========================
let tcInterval, tcScore = 0, tcStreak = 0, tcTime = 60, tcRunning = false;

function startTimeChallenge() {
    tcScore = 0; tcStreak = 0; tcTime = 60; tcRunning = true;
    document.getElementById('tc-start-btn').style.display = 'none';
    const timerEl = document.getElementById('tc-timer');
    timerEl.className = 'timer-display';
    tcInterval = setInterval(() => {
        tcTime--;
        timerEl.textContent = tcTime;
        if (tcTime <= 10) timerEl.className = 'timer-display danger';
        else if (tcTime <= 20) timerEl.className = 'timer-display warning';
        if (tcTime <= 0) { clearInterval(tcInterval); endTimeChallenge(); }
    }, 1000);
    loadTCQuestion();
}

function loadTCQuestion() {
    if (!tcRunning) return;
    const q = gameOrgans[Math.floor(Math.random() * gameOrgans.length)];
    document.getElementById('tc-question').textContent = q.desc.slice(0, 90) + '...';
    const wrongs = shuffle(gameOrgans.filter(o => o.id !== q.id)).slice(0, 3);
    const opts = shuffle([q, ...wrongs]);
    const grid = document.getElementById('tc-answers');
    grid.innerHTML = '';
    opts.forEach(opt => {
        const btn = document.createElement('button');
        btn.className = 'answer-btn';
        btn.textContent = opt.name;
        btn.onclick = () => {
            grid.querySelectorAll('button').forEach(b => b.onclick = null);
            if (opt.id === q.id) { tcScore += 5 + tcStreak; tcStreak++; }
            else tcStreak = 0;
            document.getElementById('tc-score').textContent = tcScore;
            document.getElementById('tc-streak').textContent = tcStreak;
            setTimeout(loadTCQuestion, 600);
        };
        grid.appendChild(btn);
    });
}

function endTimeChallenge() {
    tcRunning = false;
    document.getElementById('tc-question').textContent = '⏱ Time Up! Final Score: ' + tcScore;
    document.getElementById('tc-answers').innerHTML = '';
    const startBtn = document.getElementById('tc-start-btn');
    startBtn.textContent = '🔄 Play Again';
    startBtn.style.display = '';
    saveScore('Time Challenge', tcScore);
}

// ======================== GAME 3: DRAG & DROP ========================
let ddScore = 0, draggedOrgan = '';

function dragStart(e) { draggedOrgan = e.target.dataset.organ; }
function allowDrop(e) { e.preventDefault(); e.currentTarget.classList.add('drag-over'); }

document.addEventListener('dragleave', e => { e.target.classList?.remove('drag-over'); });

function dropOrgan(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('drag-over');
    const zone = e.currentTarget;
    if (zone.classList.contains('correct')) return;
    if (draggedOrgan === zone.dataset.target) {
        zone.classList.add('correct');
        zone.innerHTML = '<strong>✅ ' + draggedOrgan.charAt(0).toUpperCase() + draggedOrgan.slice(1) + ' — Correct!</strong>';
        ddScore++;
        document.getElementById('dd-score').textContent = ddScore;
        if (ddScore === 5) {
            const fb = document.getElementById('dd-feedback');
            fb.textContent = '🎉 Perfect! All 5 organs correctly placed!';
            fb.className = 'feedback-box feedback-correct';
            saveScore('Drag & Drop', 100);
        }
    } else {
        zone.classList.add('wrong');
        setTimeout(() => zone.classList.remove('wrong'), 600);
    }
}

function resetDragDrop() {
    ddScore = 0;
    document.getElementById('dd-score').textContent = 0;
    document.getElementById('dd-feedback').textContent = '';
    document.querySelectorAll('.drop-zone').forEach(z => {
        z.classList.remove('correct','wrong');
        z.innerHTML = z.dataset.hint || z.innerHTML;
    });
}

// ======================== GAME 4: SYSTEM MATCH ========================
let smScore = 0;
const smData = [
    { organ: 'Heart',        system: 'Circulatory System' },
    { organ: 'Lungs',        system: 'Respiratory System' },
    { organ: 'Brain',        system: 'Nervous System' },
    { organ: 'Stomach',      system: 'Digestive System' },
    { organ: 'Femur',        system: 'Skeletal System' },
    { organ: 'Epidermis',    system: 'Skin System' },
    { organ: 'Liver',        system: 'Digestive System' },
    { organ: 'Spinal Cord',  system: 'Nervous System' },
    { organ: 'Alveoli',      system: 'Respiratory System' },
    { organ: 'Arteries',     system: 'Circulatory System' },
];

function startSystemMatch() {
    smScore = 0;
    document.getElementById('sm-score').textContent = 0;
    const shuffled = shuffle([...smData]).slice(0, 6);
    const systems = [...new Set(shuffled.map(d => d.system))];
    const area = document.getElementById('sm-game-area');
    area.innerHTML = shuffled.map((item, i) => `
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;" id="sm-row-${i}">
            <div style="background:var(--primary);color:#fff;padding:10px 16px;border-radius:8px;font-weight:600;min-width:120px;">${item.organ}</div>
            <i class="fas fa-arrow-right" style="color:var(--accent);"></i>
            <select class="form-control" style="max-width:220px;" data-correct="${item.system}" id="sm-sel-${i}">
                <option value="">-- Select System --</option>
                ${shuffle([...new Set([...systems, item.system])]).map(s => `<option value="${s}">${s}</option>`).join('')}
            </select>
            <span id="sm-icon-${i}" style="font-size:20px;"></span>
        </div>
    `).join('') + `<button class="btn btn-primary btn-sm" onclick="checkSystemMatch(${shuffled.length})" style="margin-top:8px;">Check Answers</button>`;
}

function checkSystemMatch(len) {
    smScore = 0;
    for (let i = 0; i < len; i++) {
        const sel = document.getElementById('sm-sel-' + i);
        const icon = document.getElementById('sm-icon-' + i);
        if (sel.value === sel.dataset.correct) {
            icon.textContent = '✅'; smScore++;
            sel.style.borderColor = 'var(--success)';
        } else {
            icon.textContent = '❌';
            sel.style.borderColor = 'var(--danger)';
        }
    }
    document.getElementById('sm-score').textContent = smScore * 10;
    const fb = document.getElementById('sm-feedback');
    fb.textContent = smScore === len ? '🎉 Perfect Match!' : `${smScore}/${len} correct. Try again!`;
    fb.className = 'feedback-box ' + (smScore === len ? 'feedback-correct' : 'feedback-wrong');
    if (smScore === len) saveScore('System Match', 100);
}

// ======================== UTILITIES ========================
function shuffle(arr) { return [...arr].sort(() => Math.random() - 0.5); }

function saveScore(game, score) {
    <?php if (isLoggedIn()): ?>
    fetch('api/save_score.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ game_name: game, score: score })
    });
    <?php endif; ?>
}
</script>

<?php include 'includes/footer.php'; ?>
