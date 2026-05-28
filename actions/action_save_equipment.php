<?php

declare(strict_types=1);
require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../utils/imageupload.class.php';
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
    if ($isAjax) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Invalid input. Check name, type and status.'));
        exit;
    }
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

$photoError = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $photoError = 'Equipment saved, but the photo upload failed.';
    } else {
        $photo = ImageUpload::saveEquipmentPhoto($savedId);
        if ($photo === null) {
            $photoError = 'Equipment saved, but the photo must be a valid JPEG, PNG or GIF.';
        } else {
            Equipment::updatePhoto($db, $savedId, $photo);
        }
    }
}

$quantities = is_array($_POST['quantities'] ?? null) ? $_POST['quantities'] : array();
foreach ($quantities as $roomId => $qty) {
    Equipment::upsertRoomQuantity($db, (int)$roomId, $savedId, (int)$qty);
}

if ($isAjax) {
    header('Content-Type: application/json');
    $msg = $photoError ?? ($id > 0 ? 'Equipment updated.' : 'Equipment added.');
    echo json_encode(array('success' => true, 'message' => $msg));
    exit;
}

if ($photoError !== null) {
    $session->addMessage('error', $photoError);
} else {
    $session->addMessage('success', $id > 0 ? 'Equipment updated.' : 'Equipment added.');
}
header('Location: ../pages/equipment-management.php');
exit;
