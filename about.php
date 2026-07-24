<?php
require_once 'includes/config.php';
$pageTitle = 'About Anatomy';
$pdo = getDB();
$systems = $pdo->query("SELECT bs.*, COUNT(o.id) as organ_count FROM body_systems bs LEFT JOIN organs o ON bs.id = o.system_id GROUP BY bs.id ORDER BY bs.sort_order")->fetchAll();
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>🧬 About Human Anatomy</h1>
    <p>The science of the structure of the human body — explore all 6 major systems</p>
</div>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <h2 class="section-title">What is Human Anatomy?</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">
            <div class="reveal">
                <p style="font-size:17px;line-height:1.8;margin-bottom:16px;">Human anatomy is the scientific study of the body's structures. The word <em>anatomy</em> comes from the Greek <em>anatomē</em>, meaning "dissection." Anatomy describes the form and structure of the human body and how all its parts work together.</p>
                <p style="font-size:17px;line-height:1.8;margin-bottom:16px;">The human body consists of trillions of cells organized into <strong>tissues</strong>, which form <strong>organs</strong>, which work together in <strong>organ systems</strong>. There are 11 major organ systems in the human body — BodyMap 3D covers the 6 most important ones.</p>
                <p style="font-size:17px;line-height:1.8;">Understanding anatomy helps us understand how the body works, why it gets sick, and how it heals. It is the foundation of medicine, biology, physical therapy, nursing, and many other health sciences.</p>
            </div>
            <div>
                <?php $facts = [
                    ['37 Trillion', 'Cells in the human body'],
                    ['206', 'Bones in the adult skeleton'],
                    ['600+', 'Muscles in the body'],
                    ['100,000 km', 'Blood vessel length if laid end to end'],
                    ['86 Billion', 'Neurons in the human brain'],
                    ['2 m²', 'Surface area of the skin'],
                ];
                foreach ($facts as [$num, $label]): ?>
                <div style="display:flex;align-items:center;gap:16px;padding:14px;border-radius:10px;background:var(--light);margin-bottom:10px;">
                    <div style="font-family:'Poppins',sans-serif;font-size:22px;font-weight:700;color:var(--accent);min-width:120px;"><?= $num ?></div>
                    <div style="color:var(--text-lt);font-size:15px;"><?= $label ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section-light">
    <div class="container">
        <div class="section-header center reveal">
            <h2 class="section-title">The 6 Body Systems in BodyMap 3D</h2>
            <p class="section-subtitle">Click any system to open the interactive 3D Learning Center for that system.</p>
        </div>
        <div class="cards-grid">
            <?php foreach ($systems as $sys): ?>
            <div class="card card-accent reveal" style="border-top-color:<?= $sys['color'] ?>">
                <div class="card-icon"><i class="fas <?= $sys['icon'] ?>" style="color:<?= $sys['color'] ?>"></i></div>
                <h3><?= $sys['name'] ?></h3>
                <p style="margin-bottom:14px;"><?= $sys['description'] ?></p>
                <div style="font-size:13px;color:var(--text-lt);margin-bottom:16px;">
                    <i class="fas fa-circle-dot" style="color:<?= $sys['color'] ?>"></i> <?= $sys['organ_count'] ?> interactive organs
                </div>
                <a href="learn.php?system=<?= $sys['slug'] ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-cube"></i> Explore in 3D
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
