<?php

declare(strict_types=1);
require_once __DIR__ . '/../utils/session.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/equipment-management.php');
    exit;
}

$session->requireAdmin();

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/equipment.class.php';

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

$photoError = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $photoError = 'Equipment saved, but the photo upload failed.';
    } else {
        $photo = saveEquipmentPhoto($savedId);
        if ($photo === null) {
            $photoError = 'Equipment saved, but the photo must be a valid JPEG, PNG or GIF.';
        } else {
            Equipment::updatePhoto($db, $savedId, $photo);
        }
    }
}

$quantities = is_array($_POST['quantities'] ?? null) ? $_POST['quantities'] : [];
foreach ($quantities as $roomId => $qty) {
    Equipment::upsertRoomQuantity($db, (int)$roomId, $savedId, (int)$qty);
}

if ($photoError !== null) {
    $session->addMessage('error', $photoError);
} else {
    $session->addMessage('success', $id > 0 ? 'Equipment updated.' : 'Equipment added.');
}
header('Location: ../pages/equipment-management.php');
exit;

function saveEquipmentPhoto(int $equipmentId): ?string
{
    $tempFileName = $_FILES['photo']['tmp_name'];

    $original = @imagecreatefromjpeg($tempFileName);
    if (!$original) {
        $original = @imagecreatefrompng($tempFileName);
    }
    if (!$original) {
        $original = @imagecreatefromgif($tempFileName);
    }
    if (!$original) {
        return null;
    }

    $width = imagesx($original);
    $height = imagesy($original);
    $mediumWidth = $width;
    $mediumHeight = $height;

    if ($mediumWidth > 400) {
        $mediumWidth = 400;
        $mediumHeight = (int)round($height * ($mediumWidth / $width));
    }

    $medium = imagecreatetruecolor($mediumWidth, $mediumHeight);
    imagecopyresized($medium, $original, 0, 0, 0, 0, $mediumWidth, $mediumHeight, $width, $height);

    $directory = __DIR__ . '/../assets/equipment/';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        return null;
    }

    $filename = 'equip_' . $equipmentId . '-' . bin2hex(random_bytes(4)) . '.jpg';
    $saved = imagejpeg($medium, $directory . $filename);

    return $saved ? 'equipment/' . $filename : null;
}
