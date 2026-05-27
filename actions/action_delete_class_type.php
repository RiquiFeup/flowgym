<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classtype.class.php');

$session = new Session();

$session->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ../pages/classes-management.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

if (!$id) {
    $session->addMessage('error', 'Invalid class type ID.');
    handleAjaxRedirect($session);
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

handleAjaxRedirect($session);
    header('Location: ../pages/classes-management.php');
exit;
