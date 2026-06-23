<?php
/**
 * View Project — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

$project_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$project_id) redirect('/');

$project = null;
try {
    $pdo  = get_db_connection();
    $stmt = $pdo->prepare("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();
} catch (\PDOException $e) { /* silent */ }

if (!$project) redirect('/');

$can_modify = is_logged_in() && (is_admin() || $_SESSION['user_id'] === $project['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($project['title']) ?> — Yokeshwaran Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:var(--bg); min-height:100vh; padding:60px 16px;">
<div class="container" style="max-width:820px;">

  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <a href="<?= BASE_URL ?>/#projects" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
      <i class="bi bi-arrow-left me-1"></i> All Projects
    </a>
    <?php if (is_logged_in()): ?>
      <a href="<?= BASE_URL ?>/projects/index.php" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
        <i class="bi bi-speedometer2 me-1"></i> Dashboard
      </a>
    <?php endif; ?>
  </div>

  <div class="about-card">
    <!-- Header -->
    <div style="border-bottom:1px solid var(--border); padding-bottom:24px; margin-bottom:28px;">
      <span class="category-chip"><?= sanitize($project['category']) ?></span>
      <h1 style="font-size:2rem; font-weight:800; margin:16px 0 12px;"><?= sanitize($project['title']) ?></h1>

      <div class="d-flex flex-wrap gap-4 mt-2">
        <span style="font-size:0.875rem; color:var(--text-muted);">
          <i class="bi bi-person me-1" style="color:var(--blue);"></i>
          <?= sanitize($project['username']) ?>
        </span>
        <span style="font-size:0.875rem; color:var(--text-muted);">
          <i class="bi bi-calendar3 me-1" style="color:var(--blue);"></i>
          <?= date('F d, Y', strtotime($project['created_at'])) ?>
        </span>
        <?php if (!empty($project['github_link'])): ?>
          <a href="<?= sanitize($project['github_link']) ?>" target="_blank"
             style="font-size:0.875rem; color:var(--blue); text-decoration:none;">
            <i class="bi bi-github me-1"></i> View on GitHub
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Technologies -->
    <div style="margin-bottom:28px;">
      <h4 style="font-size:0.85rem; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:14px;">
        Built With
      </h4>
      <div>
        <?php foreach (explode(',', $project['technologies']) as $t): ?>
          <?php if (trim($t)): ?>
            <span class="skill-badge"><?= sanitize(trim($t)) ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Description -->
    <div style="margin-bottom:<?= $can_modify ? '32px' : '0' ?>;">
      <h4 style="font-size:0.85rem; font-weight:700; text-transform:uppercase; letter-spacing:0.07em; color:var(--text-muted); margin-bottom:14px;">
        Project Description
      </h4>
      <p style="color:var(--text-sub); font-size:1.05rem; line-height:1.8; white-space:pre-line; margin:0;">
        <?= sanitize($project['description']) ?>
      </p>
    </div>

    <!-- Actions (owner/admin only) -->
    <?php if ($can_modify): ?>
      <div style="border-top:1px solid var(--border); padding-top:24px; display:flex; justify-content:flex-end; gap:12px;">
        <a href="edit.php?id=<?= $project['id'] ?>" class="btn-secondary-custom">
          <i class="bi bi-pencil-square"></i> Edit Project
        </a>
        <a href="delete.php?id=<?= $project['id'] ?>"
           style="display:inline-flex; align-items:center; gap:6px; background:rgba(248,81,73,0.1); color:#f85149; border:1px solid rgba(248,81,73,0.3); padding:10px 20px; border-radius:var(--radius); font-weight:600; font-size:0.9rem; text-decoration:none; transition:var(--transition);"
           onclick="return confirm('Delete this project? This action cannot be undone.');">
          <i class="bi bi-trash-fill"></i> Delete
        </a>
      </div>
    <?php endif; ?>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
