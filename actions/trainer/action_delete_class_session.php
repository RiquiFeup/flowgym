<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');

$session = new Session();

$session->requireAdmin();

requireValidPostRequest($session, '../../pages/admin/classes-management.php');

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

if (!$id) {
    $session->addMessage('error', 'Invalid session ID.');
    finishAction($session, '../../pages/admin/classes-management.php');
}

try {
    $db = getDatabaseConnection();
    ClassSession::deleteClassSession($db, $id);
    $session->addMessage('success', 'Class session cancelled/deleted.');
} catch (PDOException $e) {
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

finishAction($session, '../../pages/admin/classes-management.php');
