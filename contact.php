<?php
require_once 'includes/config.php';
$pageTitle = 'Contact';
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name']    ?? '');
    $email   = sanitize($_POST['email']   ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $pdo = getDB();
        $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)")
            ->execute([$name, $email, $subject, $message]);
        $success = '✅ Your message was sent successfully! We will reply within 24 hours.';
    }
}
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>📬 Contact Us</h1>
    <p>Questions, feedback, or suggestions — we'd love to hear from you</p>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">
            <div>
                <div class="card">
                    <h2 style="margin-bottom:24px;">Send a Message</h2>
                    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
                    <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Name <span style="color:var(--danger);">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email <span style="color:var(--danger);">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="What is this about?">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Message <span style="color:var(--danger);">*</span></label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Write your message..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
            <div>
                <?php $infos = [
                    ['fa-envelope','Email','info@bodymap3d.com'],
                    ['fa-phone',  'Phone','+1 (555) 123-4567'],
                    ['fa-map-marker-alt','Location','Science Education Department'],
                    ['fa-clock',  'Response Time','Within 24 hours'],
                ];
                foreach ($infos as [$icon, $label, $val]): ?>
                <div class="card" style="margin-bottom:16px;display:flex;align-items:center;gap:16px;">
                    <div style="width:50px;height:50px;background:rgba(0,122,122,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas <?= $icon ?>" style="color:var(--accent);font-size:20px;"></i>
                    </div>
                    <div>
                        <div style="font-size:13px;color:var(--text-lt);"><?= $label ?></div>
                        <div style="font-weight:600;"><?= $val ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="card">
                    <h3 style="margin-bottom:16px;">Quick Links</h3>
                    <?php $links = [
                        ['3D Learning Center','learn.php','fa-cube'],
                        ['Quiz Zone','quiz.php','fa-question-circle'],
                        ['Game Zone','games.php','fa-gamepad'],
                        ['Dashboard','dashboard.php','fa-chart-bar'],
                    ];
                    foreach ($links as [$name, $href, $icon]): ?>
                    <a href="<?= SITE_URL ?>/<?= $href ?>" style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:8px;text-decoration:none;color:var(--text);transition:background 0.2s;margin-bottom:4px;"
                       onmouseenter="this.style.background='var(--light)'" onmouseleave="this.style.background=''">
                        <i class="fas <?= $icon ?>" style="color:var(--accent);width:20px;"></i> <?= $name ?>
                        <i class="fas fa-chevron-right" style="margin-left:auto;font-size:11px;color:var(--text-lt);"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
