<?php
/**
 * Project Dashboard — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

if (!is_logged_in()) redirect('/auth/login.php');

$user_id  = $_SESSION['user_id'];
$is_admin = is_admin();
$projects = [];
$error    = '';
$success  = $_SESSION['crud_success'] ?? '';
$flash_err = $_SESSION['crud_error']  ?? '';
unset($_SESSION['crud_success'], $_SESSION['crud_error']);

try {
    $pdo = get_db_connection();
    if ($is_admin) {
        $stmt = $pdo->query("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    } else {
        $stmt = $pdo->prepare("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$user_id]);
    }
    $projects = $stmt->fetchAll();
} catch (\PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — AI Portfolio Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:var(--bg); min-height:100vh; padding-top:40px; padding-bottom:60px;">

<div class="container mt-4" style="max-width:1100px;">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-5 pb-4" style="border-bottom:1px solid var(--border);">
    <div>
      <a href="<?= BASE_URL ?>/" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
        <i class="bi bi-arrow-left me-1"></i> Back to Portfolio
      </a>
      <h1 style="font-size:1.8rem; font-weight:800; margin-top:12px; margin-bottom:4px;">
        Project Dashboard
      </h1>
      <p style="color:var(--text-sub); margin:0; font-size:0.9rem;">
        Logged in as <strong><?= sanitize($_SESSION['username']) ?></strong>
        <?= $is_admin ? '&nbsp;<span style="background:rgba(47,129,247,0.15);color:var(--blue);border:1px solid var(--blue-border);padding:2px 10px;border-radius:100px;font-size:0.75rem;font-weight:700;">Admin</span>' : '' ?>
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="create.php" class="btn-primary-custom">
        <i class="bi bi-plus-circle"></i> New Project
      </a>
      <a href="<?= BASE_URL ?>/auth/logout.php" class="btn-secondary-custom">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </div>

  <!-- Alerts -->
  <?php if ($success): ?>
    <div class="alert-custom-success d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-check-circle-fill"></i> <?= sanitize($success) ?>
    </div>
  <?php endif; ?>
  <?php if ($flash_err || $error): ?>
    <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-exclamation-triangle-fill"></i> <?= sanitize($flash_err ?: $error) ?>
    </div>
  <?php endif; ?>

  <!-- Table -->
  <div style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden;">
    <div class="table-responsive">
      <table class="table table-dark mb-0 dash-table">
        <thead>
          <tr>
            <th>Project Title</th>
            <th>Category</th>
            <th>Technologies</th>
            <?php if ($is_admin): ?><th>Author</th><?php endif; ?>
            <th>Date</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="<?= $is_admin ? 6 : 5 ?>" class="text-center py-5" style="color:var(--text-muted);">
                <i class="bi bi-folder-x" style="font-size:2.5rem; display:block; margin-bottom:12px;"></i>
                No projects yet. <a href="create.php" style="color:var(--blue);">Create your first one.</a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($projects as $p): ?>
              <tr>
                <td style="color:var(--text); font-weight:600;"><?= sanitize($p['title']) ?></td>
                <td>
                  <span class="category-chip"><?= sanitize($p['category']) ?></span>
                </td>
                <td>
                  <?php foreach (array_slice(explode(',', $p['technologies']), 0, 3) as $t): ?>
                    <?php if (trim($t)): ?><span class="tech-tag"><?= sanitize(trim($t)) ?></span><?php endif; ?>
                  <?php endforeach; ?>
                </td>
                <?php if ($is_admin): ?>
                  <td style="color:var(--text-sub);"><?= sanitize($p['username']) ?></td>
                <?php endif; ?>
                <td style="color:var(--text-muted); font-size:0.82rem;">
                  <?= date('M d, Y', strtotime($p['created_at'])) ?>
                </td>
                <td class="text-end">
                  <div class="d-flex justify-content-end gap-2">
                    <a href="view.php?id=<?= $p['id'] ?>"   class="btn-icon-custom"><i class="bi bi-eye"></i></a>
                    <a href="edit.php?id=<?= $p['id'] ?>"   class="btn-icon-custom"><i class="bi bi-pencil"></i></a>
                    <a href="delete.php?id=<?= $p['id'] ?>" class="btn-icon-custom"
                       style="color:#f85149; border-color:rgba(248,81,73,0.3);"
                       onclick="return confirm('Delete this project? This cannot be undone.');">
                      <i class="bi bi-trash"></i>
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
