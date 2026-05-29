<?php

declare(strict_types=1);
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../utils/ajax.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isAjaxRequest()) AjaxResponse::error(405, 'Method not allowed');
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    if (isAjaxRequest()) AjaxResponse::error(403, 'Access denied');
    $session->addMessage('error', 'Access denied.');
    header('Location: ../pages/home.php');
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    if (isAjaxRequest()) AjaxResponse::error(403, 'Invalid request');
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    if (isAjaxRequest()) AjaxResponse::error(400, 'Equipment not found');
    $session->addMessage('error', 'Equipment not found.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/equipment.class.php';

$db = getDatabaseConnection();
Equipment::delete($db, $id);

if (isAjaxRequest()) {
    AjaxResponse::send(true, 'Equipment deleted.');
}

$session->addMessage('success', 'Equipment deleted.');
header('Location: ../pages/equipment-management.php');
exit;
