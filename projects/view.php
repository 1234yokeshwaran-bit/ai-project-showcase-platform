<?php
/**
 * View Project Details
 * Anti Gravity AI Portfolio Hub
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

$project_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if (!$project_id) {
    redirect('/');
}

$project = null;
$error = '';

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare("SELECT p.*, u.username, u.email FROM projects p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();
    
    if (!$project) {
        $error = 'The requested project could not be found.';
    }
} catch (\PDOException $e) {
    $error = 'Database query failed: ' . $e->getMessage();
}

$can_modify = false;
if (is_logged_in() && $project) {
    $can_modify = (is_admin() || $_SESSION['user_id'] === $project['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $project ? sanitize($project['title']) : 'Error' ?> - Anti Gravity AI Portfolio Hub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        .details-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 24px;
            margin-bottom: 30px;
        }
        .meta-item {
            display: flex;
            align-items: center;
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-right: 25px;
            margin-bottom: 10px;
        }
        .meta-item i {
            color: var(--accent-blue);
            font-size: 1.1rem;
            margin-right: 8px;
        }
    </style>
</head>
<body class="py-5">
    <div class="glow-blob blob-top-left"></div>
    <div class="glow-blob blob-bottom-right"></div>

    <div class="container mt-5" style="max-width: 850px;">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <a href="<?= BASE_URL ?>/#projects" class="text-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Back to Projects</a>
            <?php if (is_logged_in()): ?>
                <a href="index.php" class="text-secondary text-decoration-none small"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($error) || !$project): ?>
            <div class="glass-card p-5 text-center">
                <i class="bi bi-exclamation-octagon display-3 text-danger mb-3"></i>
                <h3 class="fw-bold">Error</h3>
                <p class="text-secondary"><?= !empty($error) ? $error : 'Project not found.' ?></p>
                <a href="<?= BASE_URL ?>/" class="btn btn-premium btn-sm mt-3">Return Home</a>
            </div>
        <?php else: ?>
            <div class="glass-card p-5">
                <div class="details-header">
                    <span class="project-category-badge mb-3"><?= sanitize($project['category']) ?></span>
                    <h1 class="fw-extrabold text-white display-5 mb-3"><?= sanitize($project['title']) ?></h1>
                    
                    <div class="d-flex flex-wrap mt-3">
                        <div class="meta-item">
                            <i class="bi bi-person"></i>
                            <span>Created by: <strong><?= sanitize($project['username']) ?></strong></span>
                        </div>
                        <div class="meta-item">
                            <i class="bi bi-calendar3"></i>
                            <span>Published on: <?= date('F d, Y', strtotime($project['created_at'])) ?></span>
                        </div>
                        <?php if (!empty($project['github_link'])): ?>
                            <div class="meta-item">
                                <i class="bi bi-github"></i>
                                <a href="<?= sanitize($project['github_link']) ?>" target="_blank" class="text-info text-decoration-none">GitHub Repository</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-5">
                    <h4 class="fw-bold text-white mb-3">Technologies Built With</h4>
                    <div>
                        <?php 
                        $tags = explode(',', $project['technologies']);
                        foreach ($tags as $tag): 
                            if (trim($tag) !== ''):
                        ?>
                            <span class="tech-tag fs-6 py-2 px-3 me-2 mb-2"><?= sanitize(trim($tag)) ?></span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>

                <div class="mb-5">
                    <h4 class="fw-bold text-white mb-3">Project Description</h4>
                    <div class="project-description fs-5" style="line-height: 1.8; white-space: pre-line;">
                        <?= sanitize($project['description']) ?>
                    </div>
                </div>

                <?php if ($can_modify): ?>
                    <div class="gradient-divider mb-4"></div>
                    <div class="d-flex justify-content-end gap-3">
                        <a href="edit.php?id=<?= $project['id'] ?>" class="btn btn-warning py-2 px-4"><i class="bi bi-pencil-square me-1"></i> Edit Project</a>
                        <a href="delete.php?id=<?= $project['id'] ?>" class="btn btn-danger py-2 px-4" onclick="return confirm('Are you sure you want to delete this project? This cannot be undone.');"><i class="bi bi-trash-fill me-1"></i> Delete Project</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
