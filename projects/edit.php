<?php
/**
 * Edit Project — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

if (!is_logged_in()) redirect('/auth/login.php');

$project_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$project_id) redirect('/projects/index.php');

$categories = ['Machine Learning', 'Deep Learning', 'NLP', 'Computer Vision', 'Generative AI'];
$error = '';
$project = null;

try {
    $pdo  = get_db_connection();
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();

    if (!$project) {
        $_SESSION['crud_error'] = 'Project not found.';
        redirect('/projects/index.php');
    }

    if (!is_admin() && $_SESSION['user_id'] !== $project['user_id']) {
        $_SESSION['crud_error'] = 'You are not authorized to edit this project.';
        redirect('/projects/index.php');
    }
} catch (\PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title']       ?? '');
    $category    = sanitize($_POST['category']    ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $github_link = sanitize($_POST['github_link'] ?? '');
    $technologies= sanitize($_POST['technologies']?? '');

    if (!$title || !$category || !$description || !$technologies) {
        $error = 'All fields except GitHub link are required.';
    } elseif (!in_array($category, $categories)) {
        $error = 'Invalid category selected.';
    } elseif ($github_link && !filter_var($github_link, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid GitHub URL.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE projects SET title=?, description=?, category=?, github_link=?, technologies=? WHERE id=?");
            if ($stmt->execute([$title, $description, $category, $github_link ?: null, $technologies, $project_id])) {
                $_SESSION['crud_success'] = "Project \"$title\" updated successfully.";
                redirect('/projects/index.php');
            } else {
                $error = 'Failed to update project.';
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
    <title>Edit Project — AI Portfolio Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:var(--bg); min-height:100vh; padding:60px 16px;">
<div class="container" style="max-width:720px;">

  <a href="index.php" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
  </a>

  <h1 style="font-size:1.8rem; font-weight:800; margin:20px 0 4px;">Edit Project</h1>
  <p style="color:var(--text-sub); margin-bottom:36px; font-size:0.9rem;">
    Update the details for this project.
  </p>

  <?php if ($error): ?>
    <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
  <?php endif; ?>

  <?php if ($project): ?>
  <div class="contact-card">
    <form method="POST" action="edit.php?id=<?= $project_id ?>">
      <div class="mb-4">
        <label class="form-label-custom">Project Title</label>
        <input type="text" class="form-input-custom" name="title"
               value="<?= sanitize($_POST['title'] ?? $project['title']) ?>" required>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Category</label>
        <select class="form-input-custom" name="category" required>
          <?php $cur_cat = $_POST['category'] ?? $project['category']; ?>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat ?>" <?= $cur_cat === $cat ? 'selected' : '' ?>><?= $cat ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Technologies <small style="color:var(--text-muted);">(comma separated)</small></label>
        <input type="text" class="form-input-custom" name="technologies"
               value="<?= sanitize($_POST['technologies'] ?? $project['technologies']) ?>" required>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">GitHub Link <small style="color:var(--text-muted);">(optional)</small></label>
        <input type="url" class="form-input-custom" name="github_link"
               value="<?= sanitize($_POST['github_link'] ?? $project['github_link']) ?>">
      </div>

      <div class="mb-5">
        <label class="form-label-custom">Description</label>
        <textarea class="form-input-custom" name="description"><?= sanitize($_POST['description'] ?? $project['description']) ?></textarea>
      </div>

      <div class="d-flex gap-3 justify-content-end">
        <a href="index.php" class="btn-secondary-custom">Cancel</a>
        <button type="submit" class="btn-primary-custom">
          <i class="bi bi-save2-fill me-1"></i> Save Changes
        </button>
      </div>
    </form>
  </div>
  <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
