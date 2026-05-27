<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');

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
    $session->addMessage('error', 'Invalid session ID.');
    handleAjaxRedirect($session);
    header('Location: ../pages/classes-management.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    ClassSession::deleteClassSession($db, $id);
    $session->addMessage('success', 'Class session cancelled/deleted.');
} catch (PDOException $e) {
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

handleAjaxRedirect($session);
    header('Location: ../pages/classes-management.php');
exit;
