<?php
/**
 * Admin Dashboard
 * Anti Gravity AI Portfolio Hub
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

// Access Control: Admins only
if (!is_logged_in() || !is_admin()) {
    redirect('/auth/login.php');
}

$error = '';
$success = $_SESSION['crud_success'] ?? '';
unset($_SESSION['crud_success']);

// ─── Statistics ───────────────────────────────────────────────────────────────
$stats = [];
try {
    $pdo = get_db_connection();

    // Total projects
    $stats['total_projects'] = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();

    // Total users
    $stats['total_users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

    // Per-category counts
    $catStmt = $pdo->query("SELECT category, COUNT(*) as cnt FROM projects GROUP BY category");
    $catRows  = $catStmt->fetchAll();
    $cat_counts = [];
    foreach ($catRows as $row) {
        $cat_counts[$row['category']] = $row['cnt'];
    }

    $categories = ['Machine Learning', 'Deep Learning', 'NLP', 'Computer Vision', 'Generative AI'];

    // All projects with owner info
    $projectStmt = $pdo->query("SELECT p.*, u.username FROM projects p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
    $all_projects = $projectStmt->fetchAll();

    // All users
    $userStmt = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM projects WHERE user_id = u.id) as project_count FROM users u ORDER BY u.created_at DESC");
    $all_users = $userStmt->fetchAll();

} catch (\PDOException $e) {
    $error = 'Database error: ' . $e->getMessage();
}

// ─── Handle Admin Actions ─────────────────────────────────────────────────────
// Delete user (admin action)
if (isset($_GET['delete_user']) && filter_var($_GET['delete_user'], FILTER_VALIDATE_INT)) {
    $del_uid = (int)$_GET['delete_user'];
    if ($del_uid === $_SESSION['user_id']) {
        $error = 'You cannot delete your own admin account.';
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$del_uid]);
            $_SESSION['crud_success'] = 'User deleted successfully.';
            redirect('/admin/dashboard.php');
        } catch (\PDOException $e) {
            $error = 'Failed to delete user: ' . $e->getMessage();
        }
    }
}

// Category icon mapping
$cat_icons = [
    'Machine Learning'  => 'bi-cpu',
    'Deep Learning'     => 'bi-layers',
    'NLP'               => 'bi-chat-quote',
    'Computer Vision'   => 'bi-eye',
    'Generative AI'     => 'bi-stars',
];

$cat_colors = [
    'Machine Learning'  => '#3b82f6',
    'Deep Learning'     => '#8b5cf6',
    'NLP'               => '#10b981',
    'Computer Vision'   => '#f59e0b',
    'Generative AI'     => '#ec4899',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Anti Gravity AI Portfolio Hub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">

    <style>
        /* ── Stat Cards ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 28px 24px;
            backdrop-filter: blur(10px);
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--stat-glow, rgba(59,130,246,0.06));
            pointer-events: none;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            border-color: var(--stat-border, rgba(59,130,246,0.25));
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: var(--stat-icon-bg, rgba(59,130,246,0.12));
            color: var(--stat-color, #3b82f6);
            margin-bottom: 16px;
        }
        .stat-value {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .stat-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* ── Section Headers ── */
        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            padding-bottom: 14px;
            margin-bottom: 24px;
            border-bottom: 1px solid var(--border-color);
        }

        /* ── Admin Table ── */
        .admin-table-wrap {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            backdrop-filter: blur(10px);
            overflow: hidden;
        }
        .admin-table th {
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 14px 20px;
        }
        .admin-table td {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: var(--text-secondary);
            padding: 14px 20px;
            vertical-align: middle;
            font-size: 0.9rem;
        }
        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td   { background: rgba(255,255,255,0.02); }

        /* ── Category progress bars ── */
        .cat-row { margin-bottom: 16px; }
        .cat-bar-bg {
            height: 6px;
            border-radius: 10px;
            background: rgba(255,255,255,0.06);
            overflow: hidden;
            margin-top: 6px;
        }
        .cat-bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* ── Role badge ── */
        .role-admin  { background: rgba(239,68,68,0.12); color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
        .role-user   { background: rgba(99,102,241,0.1); color: #818cf8; border: 1px solid rgba(99,102,241,0.2); }
        .role-badge  { font-size: 0.72rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.04em; }

        /* ── Top bar ── */
        .admin-topbar {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 24px;
            margin-bottom: 36px;
        }

        /* ── Search input ── */
        #projectSearch {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 9px 16px;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s ease;
        }
        #projectSearch:focus {
            border-color: var(--accent-blue);
            outline: none;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        }
        #projectSearch::placeholder { color: var(--text-muted); }
    </style>
</head>
<body class="py-5">
    <div class="glow-blob blob-top-left"></div>
    <div class="glow-blob blob-bottom-right"></div>

    <div class="container mt-4" style="max-width: 1200px;">

        <!-- ─── Top Bar ─────────────────────────────────────────── -->
        <div class="d-flex flex-wrap justify-content-between align-items-center admin-topbar">
            <div>
                <a href="<?= BASE_URL ?>/" class="text-secondary text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i> Back to Live Site
                </a>
                <h1 class="mt-2 mb-1 fw-extrabold">
                    <span class="gradient-text">Admin Dashboard</span>
                </h1>
                <p class="text-secondary mb-0">
                    <i class="bi bi-shield-fill-check text-danger me-1"></i>
                    Signed in as <strong><?= sanitize($_SESSION['username']) ?></strong>
                    <span class="role-badge role-admin ms-2">Admin</span>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0">
                <a href="<?= BASE_URL ?>/projects/create.php" class="btn btn-premium">
                    <i class="bi bi-plus-circle me-1"></i> New Project
                </a>
                <a href="<?= BASE_URL ?>/projects/index.php" class="btn btn-premium-outline">
                    <i class="bi bi-speedometer2 me-1"></i> Project List
                </a>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="btn btn-danger py-2 px-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>

        <!-- ─── Alerts ───────────────────────────────────────────── -->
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

        <!-- ─── Overview Stat Cards ──────────────────────────────── -->
        <div class="row g-4 mb-5">
            <!-- Total Projects -->
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="--stat-color:#3b82f6;--stat-icon-bg:rgba(59,130,246,0.12);--stat-glow:rgba(59,130,246,0.05);--stat-border:rgba(59,130,246,0.3);">
                    <div class="stat-icon"><i class="bi bi-folder2"></i></div>
                    <div class="stat-value gradient-text"><?= $stats['total_projects'] ?? 0 ?></div>
                    <div class="stat-label">Total Projects</div>
                </div>
            </div>
            <!-- Total Users -->
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="--stat-color:#8b5cf6;--stat-icon-bg:rgba(139,92,246,0.12);--stat-glow:rgba(139,92,246,0.05);--stat-border:rgba(139,92,246,0.3);">
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                    <div class="stat-value" style="background:linear-gradient(135deg,#8b5cf6,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= $stats['total_users'] ?? 0 ?></div>
                    <div class="stat-label">Registered Users</div>
                </div>
            </div>
            <!-- AI Categories -->
            <div class="col-6 col-lg-3">
                <div class="stat-card" style="--stat-color:#10b981;--stat-icon-bg:rgba(16,185,129,0.12);--stat-glow:rgba(16,185,129,0.05);--stat-border:rgba(16,185,129,0.3);">
                    <div class="stat-icon"><i class="bi bi-tags"></i></div>
                    <div class="stat-value" style="background:linear-gradient(135deg,#10b981,#3b82f6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= count($categories) ?></div>
                    <div class="stat-label">AI Categories</div>
                </div>
            </div>
            <!-- Most Active Category -->
            <div class="col-6 col-lg-3">
                <?php
                    $top_cat = !empty($cat_counts) ? array_search(max($cat_counts), $cat_counts) : 'N/A';
                    $top_cat_count = $cat_counts[$top_cat] ?? 0;
                ?>
                <div class="stat-card" style="--stat-color:#f59e0b;--stat-icon-bg:rgba(245,158,11,0.12);--stat-glow:rgba(245,158,11,0.05);--stat-border:rgba(245,158,11,0.3);">
                    <div class="stat-icon"><i class="bi bi-trophy"></i></div>
                    <div class="stat-value" style="background:linear-gradient(135deg,#f59e0b,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= $top_cat_count ?></div>
                    <div class="stat-label">Top Category: <?= sanitize($top_cat) ?></div>
                </div>
            </div>
        </div>

        <!-- ─── Middle Row: Category Breakdown + Quick Stats ───── -->
        <div class="row g-4 mb-5">
            <!-- Category Breakdown -->
            <div class="col-lg-5">
                <div class="admin-table-wrap p-4 h-100">
                    <div class="section-title">
                        <i class="bi bi-bar-chart-fill me-2 text-info"></i>Projects by Category
                    </div>
                    <?php if (!empty($cat_counts)): ?>
                        <?php $max_cnt = max($cat_counts) ?: 1; ?>
                        <?php foreach ($categories as $cat): ?>
                            <?php $cnt = $cat_counts[$cat] ?? 0; ?>
                            <div class="cat-row">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi <?= $cat_icons[$cat] ?? 'bi-cpu' ?> small" style="color:<?= $cat_colors[$cat] ?>"></i>
                                        <span class="small fw-500"><?= sanitize($cat) ?></span>
                                    </div>
                                    <span class="small fw-bold" style="color:<?= $cat_colors[$cat] ?>"><?= $cnt ?></span>
                                </div>
                                <div class="cat-bar-bg">
                                    <div class="cat-bar-fill" style="width:<?= $max_cnt > 0 ? round($cnt / $max_cnt * 100) : 0 ?>%;background:<?= $cat_colors[$cat] ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-secondary small">No projects yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Registered Users List -->
            <div class="col-lg-7">
                <div class="admin-table-wrap h-100">
                    <div class="px-4 pt-4">
                        <div class="section-title">
                            <i class="bi bi-people-fill me-2 text-info"></i>Registered Users
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table admin-table mb-0">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Projects</th>
                                    <th>Joined</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($all_users)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-secondary">No users found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($all_users as $u): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:30px;height:30px;background:rgba(139,92,246,0.15);font-size:0.85rem;font-weight:700;color:#a78bfa;">
                                                        <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                                    </div>
                                                    <span class="fw-600 text-white"><?= sanitize($u['username']) ?></span>
                                                </div>
                                            </td>
                                            <td class="text-truncate" style="max-width:160px;" title="<?= sanitize($u['email']) ?>">
                                                <?= sanitize($u['email']) ?>
                                            </td>
                                            <td>
                                                <span class="role-badge <?= $u['role'] === 'admin' ? 'role-admin' : 'role-user' ?>">
                                                    <?= sanitize($u['role']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-dark border border-secondary border-opacity-25 text-secondary">
                                                    <?= $u['project_count'] ?>
                                                </span>
                                            </td>
                                            <td class="small text-muted"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                                            <td class="text-end">
                                                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                                                    <a href="dashboard.php?delete_user=<?= $u['id'] ?>"
                                                       class="btn btn-outline-danger btn-sm"
                                                       title="Delete user"
                                                       onclick="return confirm('Delete user <?= sanitize($u['username']) ?> and all their projects?');">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted small">You</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── All Projects Table ───────────────────────────────── -->
        <div class="mb-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div class="section-title mb-0" style="border:none;padding:0;">
                    <i class="bi bi-grid-3x3-gap-fill me-2 text-info"></i>All Projects
                </div>
                <input type="text" id="projectSearch" placeholder="Search projects…" class="form-control" style="max-width:280px;">
            </div>

            <div class="admin-table-wrap">
                <div class="table-responsive">
                    <table class="table admin-table mb-0" id="projectsTable">
                        <thead>
                            <tr>
                                <th style="width:5%;">#</th>
                                <th style="width:25%;">Title</th>
                                <th style="width:17%;">Category</th>
                                <th style="width:22%;">Technologies</th>
                                <th style="width:12%;">Author</th>
                                <th style="width:10%;">Date</th>
                                <th style="width:9%;" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($all_projects)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-secondary">
                                        <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                                        No projects found. <a href="<?= BASE_URL ?>/projects/create.php" class="text-info">Create one now.</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($all_projects as $i => $p): ?>
                                    <tr class="project-row">
                                        <td class="text-muted"><?= $i + 1 ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/projects/view.php?id=<?= $p['id'] ?>" class="text-white fw-600 text-decoration-none">
                                                <?= sanitize($p['title']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="small fw-600" style="color:<?= $cat_colors[$p['category']] ?? '#a1a1aa' ?>">
                                                <i class="bi <?= $cat_icons[$p['category']] ?? 'bi-cpu' ?> me-1"></i>
                                                <?= sanitize($p['category']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                                $tags = array_slice(array_filter(array_map('trim', explode(',', $p['technologies']))), 0, 3);
                                                foreach ($tags as $tag):
                                            ?>
                                                <span class="badge bg-dark border border-secondary border-opacity-20 text-secondary me-1">
                                                    <?= sanitize($tag) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </td>
                                        <td class="small">
                                            <i class="bi bi-person me-1 text-secondary"></i><?= sanitize($p['username']) ?>
                                        </td>
                                        <td class="small text-muted"><?= date('M d, Y', strtotime($p['created_at'])) ?></td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <a href="<?= BASE_URL ?>/projects/edit.php?id=<?= $p['id'] ?>" class="btn btn-outline-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                                <a href="<?= BASE_URL ?>/projects/delete.php?id=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm" title="Delete"
                                                   onclick="return confirm('Delete project: <?= sanitize($p['title']) ?>?');">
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

    </div><!-- /container -->

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ── Live project search ──────────────────────────────────────
        document.getElementById('projectSearch').addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('#projectsTable .project-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });

        // ── Animate category bars on load ────────────────────────────
        window.addEventListener('load', () => {
            document.querySelectorAll('.cat-bar-fill').forEach(bar => {
                const w = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => { bar.style.width = w; }, 100);
            });
        });
    </script>
</body>
</html>
