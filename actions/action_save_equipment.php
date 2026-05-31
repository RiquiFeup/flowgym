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

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/equipment.class.php';

$id          = (int)($_POST['id'] ?? 0);
$name        = trim((string)($_POST['name'] ?? ''));
$type        = trim((string)($_POST['type'] ?? ''));
$description = trim((string)($_POST['description'] ?? '')) ?: null;
$status      = trim((string)($_POST['status'] ?? 'available'));

$validTypes    = array('cardio', 'strength', 'flexibility', 'other');
$validStatuses = array('available', 'reserved', 'maintenance');

if ($name === '' || !in_array($type, $validTypes, true) || !in_array($status, $validStatuses, true)) {
    if (isAjaxRequest()) AjaxResponse::error(400, 'Invalid input. Check name, type and status.');
    $session->addMessage('error', 'Invalid input. Check name, type and status.');
    header('Location: ../pages/equipment-management.php' . ($id > 0 ? '?edit=' . $id : ''));
    exit;
}

$db = getDatabaseConnection();

if ($id > 0) {
    Equipment::update($db, $id, $name, $type, $description, $status);
    $savedId = $id;
} else {
    $savedId = Equipment::create($db, $name, $type, $description, $status);
}

$quantities = is_array($_POST['quantities'] ?? null) ? $_POST['quantities'] : array();
foreach ($quantities as $roomId => $qty) {
    Equipment::upsertRoomQuantity($db, (int)$roomId, $savedId, (int)$qty);
}

$msg     = $photoError ?? ($id > 0 ? 'Equipment updated.' : 'Equipment added.');
$msgType = $photoError !== null ? 'error' : 'success';
$session->addMessage($msgType, $msg);

if (isAjaxRequest()) {
    AjaxResponse::send(true, $msg);
}

header('Location: ../pages/equipment-management.php');
exit;
