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

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/Equipment.class.php';

$id          = (int)($_POST['id'] ?? 0);
$name        = trim((string)($_POST['name'] ?? ''));
$type        = trim((string)($_POST['type'] ?? ''));
$description = trim((string)($_POST['description'] ?? '')) ?: null;
$status      = trim((string)($_POST['status'] ?? 'available'));

$validTypes    = ['cardio', 'strength', 'flexibility', 'other'];
$validStatuses = ['available', 'reserved', 'maintenance'];

if ($name === '' || !in_array($type, $validTypes, true) || !in_array($status, $validStatuses, true)) {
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

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $ext     = strtolower(pathinfo((string)$_FILES['photo']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($ext, $allowed, true)) {
        $dir = __DIR__ . '/../assets/equipment/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = 'equip_' . $savedId . '.' . $ext;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $dir . $filename)) {
            Equipment::updatePhoto($db, $savedId, 'equipment/' . $filename);
        }
    }
}

$quantities = is_array($_POST['quantities'] ?? null) ? $_POST['quantities'] : [];
foreach ($quantities as $roomId => $qty) {
    Equipment::upsertRoomQuantity($db, (int)$roomId, $savedId, (int)$qty);
}

$session->addMessage('success', $id > 0 ? 'Equipment updated.' : 'Equipment added.');
header('Location: ../pages/equipment-management.php');
exit;
