<?php

declare(strict_types=1);
require_once __DIR__ . '/../../utils/session.php';
require_once __DIR__ . '/../../utils/ajax.php';
$session = new Session();

requireValidPostRequest($session, '../../pages/admin/equipment-management.php');

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    $session->addMessage('error', 'Access denied.');
    finishAction($session, '../../pages/public/home.php');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    finishAction($session, '../../pages/admin/equipment-management.php');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    $session->addMessage('error', 'Equipment not found.');
    finishAction($session, '../../pages/admin/equipment-management.php');
}

require_once __DIR__ . '/../../database/core/connection.db.php';
require_once __DIR__ . '/../../database/models/equipment.class.php';

$db = getDatabaseConnection();
Equipment::delete($db, $id);

$session->addMessage('success', 'Equipment deleted.');
finishAction($session, '../../pages/admin/equipment-management.php');
