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

if (!$id) {
    $session->addMessage('error', 'Invalid class type ID.');
    header('Location: ../pages/classes-management.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    ClassType::deleteClassType($db, $id);
    $session->addMessage('success', 'Class type deleted from catalog.');
} catch (PDOException $e) {
    $session->addMessage('error', 'Cannot delete this class type as it might be used in scheduled sessions.');
}

header('Location: ../pages/classes-management.php');
exit;
