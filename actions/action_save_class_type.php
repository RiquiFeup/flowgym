<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classtype.class.php');

$session = new Session();

$session->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    if (isAjaxRequest()) AjaxResponse::error(403, 'Invalid request.');
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/classes-management.php');
    exit;
}

$id                       = isset($_POST['id']) ? (int)$_POST['id'] : null;
$name                     = trim($_POST['name'] ?? '');
$description              = trim($_POST['description'] ?? '');
$category                 = trim($_POST['category'] ?? '');
$difficulty_level         = trim($_POST['difficulty_level'] ?? 'beginner');
$default_duration_minutes = (int)($_POST['default_duration_minutes'] ?? 60);

if ($name === '' || $default_duration_minutes <= 0) {
    if (isAjaxRequest()) AjaxResponse::error(400, 'Invalid input data.');
    $session->addMessage('error', 'Invalid input data.');
    header('Location: ../pages/classes-management.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    if ($id) {
        ClassType::updateClassType($db, $id, $name, $description ?: null, $category ?: null, $difficulty_level, $default_duration_minutes);
        $msg = 'Class catalog updated successfully.';
    } else {
        ClassType::insertClassType($db, $name, $description ?: null, $category ?: null, $difficulty_level, $default_duration_minutes);
        $msg = 'New class type added to catalog.';
    }
    $session->addMessage('success', $msg);
    if (isAjaxRequest()) AjaxResponse::send(true, $msg);
} catch (PDOException $e) {
    if (isAjaxRequest()) AjaxResponse::error(500, 'Database error.');
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

header('Location: ../pages/classes-management.php');
exit;
