<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/ClassType.class.php');

$session = new Session();

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    $session->addMessage('error', 'You do not have permission to perform this action.');
    header('Location: ../pages/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/classes-management.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');
$difficulty_level = trim($_POST['difficulty_level'] ?? 'beginner');
$default_duration_minutes = (int)($_POST['default_duration_minutes'] ?? 60);

if ($name === '' || $default_duration_minutes <= 0) {
    $session->addMessage('error', 'Invalid input data.');
    header('Location: ../pages/classes-management.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    if ($id) {
        ClassType::updateClassType($db, $id, $name, $description ?: null, $category ?: null, $difficulty_level, $default_duration_minutes);
        $session->addMessage('success', 'Class catalog updated successfully.');
    } else {
        ClassType::insertClassType($db, $name, $description ?: null, $category ?: null, $difficulty_level, $default_duration_minutes);
        $session->addMessage('success', 'New class type added to catalog.');
    }
} catch (PDOException $e) {
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

header('Location: ../pages/classes-management.php');
exit;
