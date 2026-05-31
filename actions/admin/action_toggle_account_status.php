<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');

$session = new Session();
$session->requireAdmin();

requireValidPostRequest($session, '../../pages/admin/account-management.php');

$id = (int)($_POST['id'] ?? 0);
$isActive = (int)($_POST['is_active'] ?? -1);

if ($id <= 0 || !in_array($isActive, array(0, 1), true)) {
    $session->addMessage('error', 'Account not found.');
    finishAction($session, '../../pages/admin/account-management.php');
}

if ($id === $session->getUserId() && $isActive === 0) {
    $session->addMessage('error', 'You cannot deactivate your own administrator account.');
    finishAction($session, '../../pages/admin/account-management.php');
}

$db = getDatabaseConnection();
if (!User::setManagedAccountActive($db, $id, $isActive)) {
    $session->addMessage('error', 'Account not found.');
} else {
    $session->addMessage('success', $isActive === 1 ? 'Account reactivated.' : 'Account deactivated.');
}

finishAction($session, '../../pages/admin/account-management.php');
