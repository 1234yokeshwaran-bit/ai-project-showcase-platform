<?php
/**
 * Create Project — Yokeshwaran Portfolio
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

if (!is_logged_in()) redirect('/auth/login.php');

$categories = ['Machine Learning', 'Deep Learning', 'NLP', 'Computer Vision', 'Generative AI'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = sanitize($_POST['title']       ?? '');
    $category    = sanitize($_POST['category']    ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $github_link = sanitize($_POST['github_link'] ?? '');
    $technologies= sanitize($_POST['technologies']?? '');
    $user_id     = $_SESSION['user_id'];

    if (!$title || !$category || !$description || !$technologies) {
        $error = 'All fields except GitHub link are required.';
    } elseif (!in_array($category, $categories)) {
        $error = 'Invalid category selected.';
    } elseif ($github_link && !filter_var($github_link, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid GitHub URL.';
    } else {
        try {
            $pdo  = get_db_connection();
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, github_link, technologies, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$title, $description, $category, $github_link ?: null, $technologies, $user_id])) {
                $_SESSION['crud_success'] = "Project \"$title\" created successfully.";
                redirect('/projects/index.php');
            } else {
                $error = 'Failed to save project. Please try again.';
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
    <title>New Project — AI Portfolio Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body style="background:var(--bg); min-height:100vh; padding:60px 16px;">
<div class="container" style="max-width:720px;">

  <a href="index.php" style="color:var(--text-muted); font-size:0.85rem; text-decoration:none;">
    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
  </a>

  <h1 style="font-size:1.8rem; font-weight:800; margin:20px 0 4px;">Create New Project</h1>
  <p style="color:var(--text-sub); margin-bottom:36px; font-size:0.9rem;">
    Add a new AI or development project to your portfolio.
  </p>

  <?php if ($error): ?>
    <div class="alert-custom-error d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
  <?php endif; ?>

  <div class="contact-card">
    <form method="POST">
      <div class="mb-4">
        <label class="form-label-custom">Project Title</label>
        <input type="text" class="form-input-custom" name="title"
               placeholder="e.g. Smart Home Automation System"
               value="<?= sanitize($_POST['title'] ?? '') ?>" required>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Category</label>
        <select class="form-input-custom" name="category" required>
          <option value="" disabled <?= empty($_POST['category']) ? 'selected' : '' ?>>Select a category</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">Technologies Used <small style="color:var(--text-muted);">(comma separated)</small></label>
        <input type="text" class="form-input-custom" name="technologies"
               placeholder="Python, TensorFlow, OpenCV, Flask"
               value="<?= sanitize($_POST['technologies'] ?? '') ?>" required>
      </div>

      <div class="mb-4">
        <label class="form-label-custom">GitHub Repository Link <small style="color:var(--text-muted);">(optional)</small></label>
        <input type="url" class="form-input-custom" name="github_link"
               placeholder="https://github.com/yokeshwaran/project"
               value="<?= sanitize($_POST['github_link'] ?? '') ?>">
      </div>

      <div class="mb-5">
        <label class="form-label-custom">Project Description</label>
        <textarea class="form-input-custom" name="description"
                  placeholder="Describe the problem, your approach, models used, and results..."><?= sanitize($_POST['description'] ?? '') ?></textarea>
      </div>

      <div class="d-flex gap-3 justify-content-end">
        <a href="index.php" class="btn-secondary-custom">Cancel</a>
        <button type="submit" class="btn-primary-custom">
          <i class="bi bi-cloud-upload-fill me-1"></i> Publish Project
        </button>
      </div>
    </form>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
