<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classtype.class.php');

$session = new Session();

$session->requireAdmin();

requireValidPostRequest($session, '../../pages/admin/classes-management.php');

$id                       = isset($_POST['id']) ? (int)$_POST['id'] : null;
$name                     = trim($_POST['name'] ?? '');
$description              = trim($_POST['description'] ?? '');
$category                 = trim($_POST['category'] ?? '');
$difficulty_level         = trim($_POST['difficulty_level'] ?? 'beginner');
$default_duration_minutes = (int)($_POST['default_duration_minutes'] ?? 60);

if ($name === '' || $default_duration_minutes <= 0) {
    $session->addMessage('error', 'Invalid input data.');
    finishAction($session, '../../pages/admin/classes-management.php');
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
} catch (PDOException $e) {
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

finishAction($session, '../../pages/admin/classes-management.php');
