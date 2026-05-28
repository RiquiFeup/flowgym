<?php

declare(strict_types=1);
require_once __DIR__ . '/../utils/session.php';
$session = new Session();

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    if ($isAjax) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Invalid request'));
        exit;
    }
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

if ($session->getRole() !== 'admin') {
    if ($isAjax) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Access denied'));
        exit;
    }
    $session->requireAdmin();
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    if ($isAjax) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Equipment not found'));
        exit;
    }
    $session->addMessage('error', 'Equipment not found.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/equipment.class.php';

$db = getDatabaseConnection();
Equipment::delete($db, $id);

if ($isAjax) {
    header('Content-Type: application/json');
    echo json_encode(array('success' => true));
    exit;
}

$session->addMessage('success', 'Equipment deleted.');
header('Location: ../pages/equipment-management.php');
exit;
