<?php
require_once 'includes/config.php';
$pageTitle = 'Register';
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = sanitize($_POST['username']  ?? '');
    $email     = sanitize($_POST['email']     ?? '');
    $fullname  = sanitize($_POST['fullname']  ?? '');
    $password  = $_POST['password']  ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$username || !$email || !$password) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $password2) {
        $error = 'Passwords do not match.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        $pdo = getDB();
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, full_name, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $fullname, $hash]);
            $userId = $pdo->lastInsertId();
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            redirect(SITE_URL . '/dashboard.php');
        }
    }
}
include 'includes/header.php';
?>

<div class="page-hero" style="padding:100px 24px 40px;">
    <h1>Create Free Account</h1>
    <p>Join BodyMap 3D and start tracking your anatomy learning journey</p>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container" style="max-width:480px;">
        <div class="card">
            <h2 style="margin-bottom:24px;text-align:center;">🧬 Register</h2>
            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" placeholder="Your full name">
                </div>
                <div class="form-group">
                    <label class="form-label">Username <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span style="color:var(--danger);">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password <span style="color:var(--danger);">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password2" class="form-control" placeholder="Repeat password">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:16px;">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            <p style="text-align:center;margin-top:20px;color:var(--text-lt);">
                Already have an account? <a href="login.php" style="color:var(--accent);font-weight:600;">Login</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
