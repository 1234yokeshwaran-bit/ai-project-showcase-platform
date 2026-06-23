<?php
/**
 * User Registration — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

if (is_logged_in()) redirect('/');

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = sanitize($_POST['username'] ?? '');
    $email            = sanitize($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$username || !$email || !$password || !$confirm_password) {
        $error = 'All fields are required.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username must be between 3 and 50 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $pdo  = get_db_connection();
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'Username or email is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins  = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
                $ins->execute([$username, $email, $hash]);
                $success = 'Account created! You can now log in.';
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
    <title>Register — AI Portfolio Hub</title>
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
      <h2 style="font-size:1.4rem; font-weight:800; margin-bottom:6px;">Create an account</h2>
      <p style="color:var(--text-muted); font-size:0.875rem; margin-bottom:28px;">Sign up to manage portfolio projects.</p>

      <?php if ($error): ?>
        <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert-custom-success d-flex align-items-center gap-2 mb-4">
          <i class="bi bi-check-circle-fill"></i> <?= $success ?>
        </div>
        <a href="login.php" class="btn-primary-custom w-100 justify-content-center">Go to Login</a>
      <?php else: ?>
        <form method="POST" autocomplete="off">
          <div class="mb-3">
            <label class="form-label-custom">Username</label>
            <input type="text" class="auth-input" name="username" placeholder="e.g. yokesh"
                   value="<?= sanitize($_POST['username'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label-custom">Email Address</label>
            <input type="email" class="auth-input" name="email" placeholder="you@example.com"
                   value="<?= sanitize($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label-custom">Password</label>
            <input type="password" class="auth-input" name="password" placeholder="Min. 6 characters" required>
          </div>
          <div class="mb-5">
            <label class="form-label-custom">Confirm Password</label>
            <input type="password" class="auth-input" name="confirm_password" placeholder="Repeat password" required>
          </div>
          <button type="submit" class="btn-primary-custom w-100 justify-content-center">
            Create Account
          </button>
        </form>
      <?php endif; ?>

      <p style="text-align:center; margin-top:24px; font-size:0.875rem; color:var(--text-muted);">
        Already have an account?
        <a href="login.php" style="color:var(--blue); text-decoration:none; font-weight:600;">Sign in</a>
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
