<?php
require_once 'includes/config.php';
$pageTitle = '3D Learning Center';
$pdo = getDB();

$slug = isset($_GET['system']) ? sanitize($_GET['system']) : 'skeletal';
$system = $pdo->prepare("SELECT * FROM body_systems WHERE slug = ?");
$system->execute([$slug]);
$system = $system->fetch();
if (!$system) { $system = $pdo->query("SELECT * FROM body_systems ORDER BY sort_order LIMIT 1")->fetch(); }

$organs = $pdo->prepare("SELECT * FROM organs WHERE system_id = ?");
$organs->execute([$system['id']]);
$organs = $organs->fetchAll();

$allSystems = $pdo->query("SELECT * FROM body_systems ORDER BY sort_order")->fetchAll();

// Track progress if logged in
if (isLoggedIn()) {
    $pdo->prepare("INSERT INTO user_progress (user_id, system_id, organs_explored) VALUES (?, ?, 0)
                   ON DUPLICATE KEY UPDATE last_visited = NOW()")->execute([$_SESSION['user_id'], $system['id']]);
}

include 'includes/header.php';
?>

<div class="page-hero">
    <h1><i class="fas <?= $system['icon'] ?>"></i> 3D Learning Center</h1>
    <p>Click any organ hotspot to explore — rotate, zoom, and listen to narration</p>
</div>

<section class="section" style="padding-top:40px;background:var(--light);">
    <div class="container">

        <!-- System Tabs -->
        <div class="system-tabs">
            <?php foreach ($allSystems as $s): ?>
            <a href="learn.php?system=<?= $s['slug'] ?>" style="text-decoration:none;">
                <div class="system-tab <?= $s['id'] === $system['id'] ? 'active' : '' ?>">
                    <span class="tab-dot" style="background:<?= $s['color'] ?>"></span>
                    <i class="fas <?= $s['icon'] ?>"></i>
                    <?= $s['name'] ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">

            <!-- 3D VIEWER -->
            <div>
                <div class="viewer-container" id="viewer-wrapper">
                    <div class="viewer-loading" id="viewer-loading">
                        <div class="spinner"></div>
                        <p>Loading <?= $system['name'] ?> Model...</p>
                    </div>
                    <canvas id="bodymap-canvas"></canvas>

                    <!-- Info Panel -->
                    <div class="info-panel" id="info-panel">
                        <button class="info-panel-close" onclick="closeInfoPanel()">×</button>
                        <div class="info-organ-name" id="info-organ-name">—</div>
                        <div class="info-scientific" id="info-scientific"></div>
                        <p class="info-desc" id="info-desc"></p>
                        <div class="info-fun-fact" id="info-fun-fact"></div>
                        <div id="info-diseases" style="font-size:13px;color:#AABBD0;margin-bottom:12px;"></div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <button class="info-voice-btn" id="info-voice-btn"><i class="fas fa-volume-up"></i> Listen</button>
                            <button class="viewer-btn btn-sm" onclick="pauseSpeech()"><i class="fas fa-pause"></i></button>
                            <button class="viewer-btn btn-sm" onclick="stopSpeech()"><i class="fas fa-stop"></i></button>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="viewer-controls">
                    <button class="viewer-btn" onclick="resetView()"><i class="fas fa-undo"></i> Reset</button>
                    <button class="viewer-btn" id="btn-autorotate" onclick="toggleAutoRotate()"><i class="fas fa-sync-alt"></i> Auto Rotate</button>
                    <button class="viewer-btn" onclick="toggleFullscreen()"><i class="fas fa-expand"></i> Full Screen</button>
                    <select class="viewer-btn" onchange="speakText('',this.value)" style="cursor:pointer;" title="Voice Language">
                        <option value="en-US">🇺🇸 English</option>
                        <option value="ar-SA">🇸🇦 Arabic</option>
                        <option value="fr-FR">🇫🇷 French</option>
                        <option value="de-DE">🇩🇪 German</option>
                    </select>
                </div>

                <!-- Hotspot Buttons -->
                <div class="hotspot-list">
                    <?php foreach ($organs as $organ): ?>
                    <button class="hotspot-btn" id="hotspot-<?= $organ['id'] ?>"
                        onclick='showOrgan(<?= json_encode([
                            "id"          => $organ["id"],
                            "name"        => $organ["name"],
                            "scientific"  => $organ["scientific_name"],
                            "description" => $organ["description"],
                            "fun_fact"    => $organ["fun_fact"],
                            "diseases"    => $organ["diseases"],
                        ]) ?>)'>
                        <?= $organ['name'] ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div>
                <!-- Search -->
                <div class="organ-search" style="margin-bottom:16px;">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search organs..." oninput="searchOrgans(this.value)">
                </div>

                <!-- System Info -->
                <div class="card" style="margin-bottom:16px;">
                    <h3 style="color:<?= $system['color'] ?>"><i class="fas <?= $system['icon'] ?>"></i> <?= $system['name'] ?></h3>
                    <p style="font-size:14px;margin-top:8px;"><?= $system['description'] ?></p>
                    <div style="margin-top:14px;font-size:14px;font-weight:600;color:var(--accent);">
                        <?= count($organs) ?> interactive organs
                    </div>
                </div>

                <!-- Organ List -->
                <div class="card">
                    <h3 style="margin-bottom:14px;">Organs in this System</h3>
                    <?php foreach ($organs as $organ): ?>
                    <div style="padding:10px;border-radius:8px;margin-bottom:8px;background:var(--light);cursor:pointer;transition:background 0.2s;"
                         onclick='showOrgan(<?= json_encode([
                            "id"          => $organ["id"],
                            "name"        => $organ["name"],
                            "scientific"  => $organ["scientific_name"],
                            "description" => $organ["description"],
                            "fun_fact"    => $organ["fun_fact"],
                            "diseases"    => $organ["diseases"],
                         ]) ?>)'
                         onmouseenter="this.style.background='rgba(0,122,122,0.1)'"
                         onmouseleave="this.style.background='var(--light)'">
                        <div style="font-weight:600;font-size:14px;"><?= $organ['name'] ?></div>
                        <div style="font-size:12px;color:var(--text-lt);font-style:italic;"><?= $organ['scientific_name'] ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <?php if (isLoggedIn()): ?>
                <div style="margin-top:16px;text-align:center;">
                    <button onclick="markSystemComplete(<?= $system['id'] ?>)" class="btn btn-primary btn-sm" style="width:100%;">
                        <i class="fas fa-check"></i> Mark System as Complete
                    </button>
                </div>
                <?php else: ?>
                <div class="card" style="margin-top:16px;text-align:center;border:2px dashed var(--accent);">
                    <p style="font-size:14px;margin-bottom:12px;">Login to track your progress and earn badges!</p>
                    <a href="login.php" class="btn btn-primary btn-sm">Login / Register</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
// Override showOrgan to also show diseases and track progress
window.showOrgan = function(data) {
    // Show organ details in info panel
    document.getElementById('info-organ-name').textContent = data.name;
    document.getElementById('info-scientific').textContent = data.scientific || '';
    document.getElementById('info-desc').textContent = data.description;
    document.getElementById('info-fun-fact').textContent = '💡 ' + (data.fun_fact || '');
    document.getElementById('info-panel').classList.add('visible');
    document.getElementById('info-voice-btn').onclick = () =>
        speakText(`${data.name}. ${data.description}. Fun fact: ${data.fun_fact}`);
    // Highlight active hotspot button
    document.querySelectorAll('.hotspot-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('hotspot-' + data.id)?.classList.add('active');

    // Show diseases
    const diseasesEl = document.getElementById('info-diseases');
    if (data.diseases) diseasesEl.innerHTML = '<strong>Related Conditions:</strong> ' + data.diseases;
    else diseasesEl.textContent = '';

    // Track organ exploration if logged in
    if (<?= isLoggedIn() ? 'true' : 'false' ?>) {
        fetch('api/track_organ.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ system_id: <?= $system['id'] ?>, organ_id: data.id })
        });
    }
};

window.markSystemComplete = function(systemId) {
    fetch('api/track_organ.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ system_id: systemId, complete: true })
    }).then(r => r.json()).then(d => {
        if (d.success) {
            alert('✅ System marked as complete! Check your dashboard for new badges.');
        }
    });
};

// Load 3D viewer
document.addEventListener('DOMContentLoaded', () => {
    const modelFile = '<?= $system['model_file'] ?>';
    const modelUrl = modelFile ? 'assets/models/' + modelFile : '';
    console.log('[BodyMap3D] Loading model:', modelUrl);
    initViewer('bodymap-canvas', modelUrl);
});
</script>

<!-- Three.js loaded AFTER main.js so window.initViewer exists -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>

<?php include 'includes/footer.php'; ?>