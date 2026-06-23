<?php
/**
 * User Login — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

if (is_logged_in()) redirect('/');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_input = sanitize($_POST['login_input'] ?? '');
    $password    = $_POST['password'] ?? '';

    if (!$login_input || !$password) {
        $error = 'Please enter your username/email and password.';
    } else {
        try {
            $pdo  = get_db_connection();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$login_input, $login_input]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $_SESSION['role']     = $user['role'];
                redirect('/');
            } else {
                $error = 'Invalid username/email or password.';
            }
        } catch (\PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — AI Portfolio Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
  <div class="w-100" style="max-width:440px;">

    <div class="text-center mb-5">
      <a href="<?= BASE_URL ?>/" style="font-size:1.5rem; font-weight:800; color:var(--text); text-decoration:none;">
        Yokeshwaran<span style="color:var(--blue);">.</span>
      </a>
    </div>

    <div class="auth-card">
      <h2 style="font-size:1.4rem; font-weight:800; margin-bottom:6px;">Welcome back</h2>
      <p style="color:var(--text-muted); font-size:0.875rem; margin-bottom:28px;">Sign in to manage your portfolio projects.</p>

      <?php if ($error): ?>
        <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
        </div>
      <?php endif; ?>

      <form method="POST" autocomplete="off">
        <div class="mb-3">
          <label class="form-label-custom">Username or Email</label>
          <input type="text" class="auth-input" name="login_input" placeholder="yokesh or you@example.com"
                 value="<?= sanitize($_POST['login_input'] ?? '') ?>" required>
        </div>
        <div class="mb-5">
          <label class="form-label-custom">Password</label>
          <input type="password" class="auth-input" name="password" placeholder="Your password" required>
        </div>
        <button type="submit" class="btn-primary-custom w-100 justify-content-center">
          <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
        </button>
      </form>

      <div style="margin-top:20px; padding:14px; background:var(--bg); border:1px solid var(--border-light); border-radius:8px;">
        <p style="font-size:0.78rem; color:var(--text-muted); margin:0 0 4px;">
          <i class="bi bi-info-circle me-1"></i> Default admin credentials:
        </p>
        <code style="font-size:0.8rem; color:var(--blue);">Username: yokesh &nbsp;|&nbsp; Password: admin123</code>
      </div>

      <p style="text-align:center; margin-top:24px; font-size:0.875rem; color:var(--text-muted);">
        Don't have an account?
        <a href="register.php" style="color:var(--blue); text-decoration:none; font-weight:600;">Sign up</a>
      </p>
    </div>

    <p class="text-center mt-4">
      <a href="<?= BASE_URL ?>/" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> Back to Portfolio
      </a>
    </p>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
