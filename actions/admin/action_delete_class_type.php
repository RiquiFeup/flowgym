<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classtype.class.php');

$session = new Session();

$session->requireAdmin();

requireValidPostRequest($session, '../../pages/admin/classes-management.php');

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;

if (!$id) {
    $session->addMessage('error', 'Invalid class type ID.');
    finishAction($session, '../../pages/admin/classes-management.php');
}

try {
    $db = getDatabaseConnection();
    ClassType::deleteClassType($db, $id);
    $session->addMessage('success', 'Class type deleted from catalog.');
} catch (PDOException $e) {
    $session->addMessage('error', 'Cannot delete this class type as it might be used in scheduled sessions.');
}

finishAction($session, '../../pages/admin/classes-management.php');
