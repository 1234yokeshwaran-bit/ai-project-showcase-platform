<?php
/**
 * Create Project
 * Anti Gravity AI Portfolio Hub
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

// Access Control: Redirect if not logged in
if (!is_logged_in()) {
    redirect('/auth/login.php');
}

$error = '';
$categories = ['Machine Learning', 'Deep Learning', 'NLP', 'Computer Vision', 'Generative AI'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $github_link = sanitize($_POST['github_link'] ?? '');
    $technologies = sanitize($_POST['technologies'] ?? '');
    $user_id = $_SESSION['user_id'];

    // Validation
    if (empty($title) || empty($category) || empty($description) || empty($technologies)) {
        $error = 'All fields except GitHub Link are required.';
    } elseif (!in_array($category, $categories)) {
        $error = 'Please select a valid category.';
    } elseif (!empty($github_link) && !filter_var($github_link, FILTER_VALIDATE_URL)) {
        $error = 'Please enter a valid URL for the GitHub Link.';
    } else {
        try {
            $pdo = get_db_connection();
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, category, github_link, technologies, user_id) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$title, $description, $category, $github_link ?: null, $technologies, $user_id])) {
                $_SESSION['crud_success'] = "Project '$title' created successfully!";
                redirect('/projects/index.php');
            } else {
                $error = 'Failed to save the project. Please try again.';
            }
        } catch (\PDOException $e) {
            $error = 'Database Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project - Anti Gravity AI Portfolio Hub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="py-5">
    <div class="glow-blob blob-top-left"></div>
    <div class="glow-blob blob-bottom-right"></div>

    <div class="container mt-5" style="max-width: 750px;">
        <div class="mb-4">
            <a href="index.php" class="text-secondary text-decoration-none small"><i class="bi bi-arrow-left me-1"></i> Back to Dashboard</a>
            <h1 class="mt-2 fw-extrabold"><span class="gradient-text">Create AI Project</span></h1>
            <p class="text-secondary">Publish a new machine learning, neural net, or software project to the portfolio hub.</p>
        </div>

        <div class="glass-card p-5">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div><?= $error ?></div>
                </div>
            <?php endif; ?>

            <form action="create.php" method="POST">
                <div class="mb-4">
                    <label for="title" class="form-label text-secondary">Project Title</label>
                    <input type="text" class="form-control custom-input" id="title" name="title" placeholder="e.g. SentientChat - Context-Aware Chatbot" value="<?= sanitize($_POST['title'] ?? '') ?>" required>
                </div>

                <div class="mb-4">
                    <label for="category" class="form-label text-secondary">Project Category</label>
                    <select class="form-select custom-input" id="category" name="category" required>
                        <option value="" disabled <?= empty($_POST['category']) ? 'selected' : '' ?>>Select category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="technologies" class="form-label text-secondary">Technologies Used (comma separated)</label>
                    <input type="text" class="form-control custom-input" id="technologies" name="technologies" placeholder="e.g. Python, TensorFlow, NLTK, Docker" value="<?= sanitize($_POST['technologies'] ?? '') ?>" required>
                    <div class="form-text text-muted small mt-1">Provide tech keywords separated by commas (e.g. PyTorch, FastAPI, OpenCV).</div>
                </div>

                <div class="mb-4">
                    <label for="github_link" class="form-label text-secondary">GitHub Repository Link (optional)</label>
                    <input type="url" class="form-control custom-input" id="github_link" name="github_link" placeholder="https://github.com/username/repository" value="<?= sanitize($_POST['github_link'] ?? '') ?>">
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label text-secondary">Project Description</label>
                    <textarea class="form-control custom-input" id="description" name="description" placeholder="Write a detailed description explaining models, pipelines, metrics, and application workflow..." required><?= sanitize($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-5">
                    <a href="index.php" class="btn btn-premium-outline px-4 py-3">Cancel</a>
                    <button type="submit" class="btn btn-premium px-5 py-3"><i class="bi bi-cloud-upload-fill me-2"></i> Publish Project</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
