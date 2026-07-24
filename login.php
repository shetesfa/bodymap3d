<?php
// login.php
require_once 'includes/config.php';
$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);
            redirect(SITE_URL . '/dashboard.php');
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
include 'includes/header.php';
?>

<div class="page-hero" style="padding:100px 24px 40px;">
    <h1>Welcome Back</h1>
    <p>Login to track your progress and earn badges</p>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container" style="max-width:460px;">
        <div class="card">
            <h2 style="margin-bottom:24px;text-align:center;">🔐 Login</h2>
            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Username or Email</label>
                    <input type="text" name="username" class="form-control" placeholder="Enter username or email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:16px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            <p style="text-align:center;margin-top:20px;color:var(--text-lt);">
                Don't have an account? <a href="register.php" style="color:var(--accent);font-weight:600;">Register Free</a>
            </p>
            <p style="text-align:center;margin-top:8px;color:var(--text-lt);font-size:13px;">
                Demo: <strong>student1</strong> / <strong>student123</strong>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
