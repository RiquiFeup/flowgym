<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$session = new Session();
$session->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/account-management.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$isActive = (int)($_POST['is_active'] ?? -1);

if ($id <= 0 || !in_array($isActive, array(0, 1), true)) {
    $session->addMessage('error', 'Account not found.');
    header('Location: ../pages/account-management.php');
    exit;
}

if ($id === $session->getUserId() && $isActive === 0) {
    $session->addMessage('error', 'You cannot deactivate your own administrator account.');
    header('Location: ../pages/account-management.php');
    exit;
}

$db = getDatabaseConnection();
if (!User::setManagedAccountActive($db, $id, $isActive)) {
    $session->addMessage('error', 'Account not found.');
} else {
    $session->addMessage('success', $isActive === 1 ? 'Account reactivated.' : 'Account deactivated.');
}

header('Location: ../pages/account-management.php');
exit;
