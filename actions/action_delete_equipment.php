<?php

declare(strict_types=1);
require_once __DIR__ . '/../utils/session.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

if ($session->getRole() !== 'admin') {
    $session->addMessage('error', 'Access denied.');
    header('Location: ../pages/home.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    $session->addMessage('error', 'Equipment not found.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/Equipment.class.php';

$db = getDatabaseConnection();
Equipment::delete($db, $id);

$session->addMessage('success', 'Equipment deleted.');
header('Location: ../pages/equipment-management.php');
exit;
