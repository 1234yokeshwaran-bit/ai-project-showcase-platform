<?php
/**
 * Delete Project Handler
 * Anti Gravity AI Portfolio Hub
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../database/connection.php';

// Access Control: Redirect if not logged in
if (!is_logged_in()) {
    redirect('/auth/login.php');
}

$project_id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$project_id) {
    redirect('/projects/index.php');
}

try {
    $pdo = get_db_connection();
    
    // Fetch project to check ownership
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$project_id]);
    $project = $stmt->fetch();
    
    if (!$project) {
        $_SESSION['crud_error'] = 'The requested project could not be found.';
        redirect('/projects/index.php');
    }
    
    // Authorization check: Only owner or admin can delete
    if (!is_admin() && $_SESSION['user_id'] !== $project['user_id']) {
        $_SESSION['crud_error'] = 'You are not authorized to delete this project.';
        redirect('/projects/index.php');
    }
    
    // Delete the project
    $deleteStmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    if ($deleteStmt->execute([$project_id])) {
        $_SESSION['crud_success'] = "Project '" . $project['title'] . "' has been deleted.";
    } else {
        $_SESSION['crud_error'] = 'Failed to delete project. Please try again.';
    }
} catch (\PDOException $e) {
    $_SESSION['crud_error'] = 'Database Error: ' . $e->getMessage();
}

redirect('/projects/index.php');
?>
