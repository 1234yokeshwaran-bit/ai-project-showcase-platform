<?php
/**
 * Database Seeder
 * Yokeshwaran P - AI & Full Stack Developer Portfolio
 */

require_once __DIR__ . '/connection.php';

try {
    $pdo = get_db_connection();
    echo "Connected to database successfully.\n";

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE projects;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "Cleared old tables.\n";

    // Insert admin user (Yokeshwaran)
    $adminUsername = 'yokesh';
    $adminEmail = 'yokeshwaran@example.com';
    $adminPassword = 'admin123';
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute([$adminUsername, $adminEmail, $hashedPassword]);
    $adminId = $pdo->lastInsertId();
    echo "Created admin user (ID: $adminId, username: yokesh, password: admin123).\n";

    // Sample projects
    $projects = [
        [
            'title' => 'Smart Home Automation System',
            'description' => 'An IoT-based smart home automation system that uses a Raspberry Pi and Arduino to control home appliances (lights, fans, locks) remotely via a mobile-friendly web dashboard. Integrates voice command recognition using Python speech recognition and automates schedules using cron jobs. Features real-time sensor monitoring (temperature, humidity, motion) and push notifications.',
            'category' => 'Machine Learning',
            'github_link' => 'https://github.com/yokeshwaran/smart-home-automation',
            'technologies' => 'Python, Raspberry Pi, Arduino, Flask, HTML/CSS, JavaScript, SQLite',
            'user_id' => $adminId
        ],
        [
            'title' => 'FAQ Chatbot',
            'description' => 'An intelligent FAQ chatbot built using Natural Language Processing (NLP) techniques to answer user queries from a knowledge base. Uses TF-IDF vectorization and cosine similarity for intent matching. Deployed as a web application with a modern chat interface that supports multi-turn conversations, fallback responses, and dynamic knowledge base updates through an admin panel.',
            'category' => 'NLP',
            'github_link' => 'https://github.com/yokeshwaran/faq-chatbot',
            'technologies' => 'Python, NLTK, Scikit-Learn, Flask, JavaScript, Bootstrap, MySQL',
            'user_id' => $adminId
        ],
        [
            'title' => 'AI Portfolio Hub',
            'description' => 'A full-stack web application to dynamically showcase AI and development projects, built as part of an internship at Anti Gravity. Features complete user authentication (registration, login, session management), role-based access control (admin/user), and full CRUD operations for projects. Built with PHP, MySQL, Bootstrap 5, and custom CSS with a premium dark theme and glassmorphism design.',
            'category' => 'Deep Learning',
            'github_link' => 'https://github.com/yokeshwaran/ai-portfolio-hub',
            'technologies' => 'PHP, MySQL, Bootstrap 5, HTML/CSS, JavaScript, XAMPP',
            'user_id' => $adminId
        ],
        [
            'title' => 'Real-Time Object Detection System',
            'description' => 'A computer vision project that performs real-time object detection using a fine-tuned YOLOv8 model on live webcam feed or video files. Detects and classifies multiple object categories with bounding boxes and confidence scores. Includes a web-based dashboard to upload videos, view detection results, and export annotated frames. Achieves 87% mAP on custom dataset.',
            'category' => 'Computer Vision',
            'github_link' => 'https://github.com/yokeshwaran/object-detection',
            'technologies' => 'Python, YOLOv8, PyTorch, OpenCV, Flask, HTML/CSS, JavaScript',
            'user_id' => $adminId
        ],
    ];

    $projectStmt = $pdo->prepare("INSERT INTO projects (title, description, category, github_link, technologies, user_id) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($projects as $project) {
        $projectStmt->execute([
            $project['title'],
            $project['description'],
            $project['category'],
            $project['github_link'],
            $project['technologies'],
            $project['user_id']
        ]);
        echo "Inserted project: {$project['title']}\n";
    }

    echo "\nSeeding completed successfully!\n";
    echo "Login: username=yokesh | password=admin123\n";
} catch (\PDOException $e) {
    die("Seeding failed: " . $e->getMessage() . "\n");
}
?>
