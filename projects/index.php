<?php
/**
 * User Dashboard - List Projects
 * Anti Gravity AI Portfolio Hub
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

// Access Control: Redirect if not logged in
if (!is_logged_in()) {
    redirect('/auth/login.php');
}

$user_id = $_SESSION['user_id'];
$is_admin = is_admin();

$projects = [];
$error = '';
$success = $_SESSION['crud_success'] ?? '';
unset($_SESSION['crud_success']); // Clear flash message

try {
    $pdo = get_db_connection();
    
    if ($is_admin) {
        // Admins can see and edit all projects, showing owner username
        $stmt = $pdo->query("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    } else {
        // Regular users can only see their own projects
        $stmt = $pdo->prepare("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id WHERE p.user_id = ? ORDER BY p.created_at DESC");
        $stmt->execute([$user_id]);
    }
    
    $projects = $stmt->fetchAll();
} catch (\PDOException $e) {
    $error = 'Database query failed: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Anti Gravity AI Portfolio Hub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        .table-custom {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
        }
        .table-custom th {
            background-color: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            font-weight: 600;
            padding: 16px;
        }
        .table-custom td {
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
            padding: 16px;
            vertical-align: middle;
        }
        .table-custom tr:last-child td {
            border-bottom: none;
        }
        .dashboard-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body class="py-5">
    <div class="glow-blob blob-top-left"></div>
    <div class="glow-blob blob-bottom-right"></div>

    <div class="container mt-5">
        <!-- Dashboard Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center dashboard-header">
            <div>
                <a href="<?= BASE_URL ?>/" class="text-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Back to Live Site</a>
                <h1 class="mt-2 fw-extrabold"><span class="gradient-text">Project Dashboard</span></h1>
                <p class="text-secondary mb-0">
                    Welcome back, <strong><?= sanitize($_SESSION['username']) ?></strong>. 
                    <?= $is_admin ? '<span class="badge bg-danger ms-1">Admin Access</span>' : '<span class="badge bg-secondary ms-1">Author Access</span>' ?>
                </p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <?php if ($is_admin): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn btn-warning py-2 px-3"><i class="bi bi-shield-fill-check me-1"></i> Admin Panel</a>
                <?php endif; ?>
                <a href="create.php" class="btn btn-premium"><i class="bi bi-plus-circle me-1"></i> Create Project</a>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-danger py-2 px-3"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
            </div>
        </div>

        <!-- Success/Error Alerts -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div><?= sanitize($success) ?></div>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div><?= sanitize($error) ?></div>
            </div>
        <?php endif; ?>

        <!-- Projects Table -->
        <div class="table-responsive table-custom">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th scope="col" style="width: 25%;">Project Title</th>
                        <th scope="col" style="width: 15%;">Category</th>
                        <th scope="col" style="width: 25%;">Technologies</th>
                        <?php if ($is_admin): ?>
                            <th scope="col" style="width: 12%;">Author</th>
                        <?php endif; ?>
                        <th scope="col" style="width: 10%;">Date Created</th>
                        <th scope="col" style="width: 13%;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($projects) === 0): ?>
                        <tr>
                            <td colspan="<?= $is_admin ? 6 : 5 ?>" class="text-center py-5 text-secondary">
                                <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                                <span>No projects found. Create your first project by clicking the button above!</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($projects as $project): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-white"><?= sanitize($project['title']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-25 text-info border border-info border-opacity-10 py-2 px-3 rounded-pill" style="font-size: 0.75rem;">
                                        <?= sanitize($project['category']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 280px;" title="<?= sanitize($project['technologies']) ?>">
                                        <?php 
                                        $tags = explode(',', $project['technologies']);
                                        foreach ($tags as $tag): 
                                            if (trim($tag) !== ''):
                                        ?>
                                            <span class="badge bg-dark border border-secondary border-opacity-25 text-secondary me-1"><?= sanitize(trim($tag)) ?></span>
                                        <?php 
                                            endif;
                                        endforeach; 
                                        ?>
                                    </div>
                                </td>
                                <?php if ($is_admin): ?>
                                    <td>
                                        <i class="bi bi-person me-1"></i><?= sanitize($project['username']) ?>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <span class="small text-muted"><?= date('M d, Y', strtotime($project['created_at'])) ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="view.php?id=<?= $project['id'] ?>" class="btn btn-outline-info btn-sm" title="View details"><i class="bi bi-eye"></i></a>
                                        <a href="edit.php?id=<?= $project['id'] ?>" class="btn btn-outline-warning btn-sm" title="Edit project"><i class="bi bi-pencil"></i></a>
                                        <a href="delete.php?id=<?= $project['id'] ?>" class="btn btn-outline-danger btn-sm" title="Delete project" onclick="return confirm('Are you sure you want to delete this project? This action cannot be undone.');"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
