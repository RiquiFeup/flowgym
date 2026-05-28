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
        $photo = saveEquipmentPhoto($savedId);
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

    $base = __DIR__ . '/../assets/equipment/';
    $dirs = array('originals', 'thumbs_small', 'thumbs_medium');
    foreach ($dirs as $dir) {
        if (!is_dir($base . $dir) && !mkdir($base . $dir, 0755, true)) {
            return null;
        }
    }

    $width  = imagesx($original);
    $height = imagesy($original);

    imagejpeg($original, $base . 'originals/' . $equipmentId . '.jpg');

    $square = min($width, $height);
    $small  = imagecreatetruecolor(200, 200);
    imagecopyresized(
        $small, $original,
        0, 0,
        (int)(($width  > $square) ? ($width  - $square) / 2 : 0),
        (int)(($height > $square) ? ($height - $square) / 2 : 0),
        200, 200,
        $square, $square
    );
    imagejpeg($small, $base . 'thumbs_small/' . $equipmentId . '.jpg');

    $mediumWidth  = $width;
    $mediumHeight = $height;
    if ($mediumWidth > 400) {
        $mediumWidth  = 400;
        $mediumHeight = (int)round($height * ($mediumWidth / $width));
    }
    $medium = imagecreatetruecolor($mediumWidth, $mediumHeight);
    imagecopyresized($medium, $original, 0, 0, 0, 0, $mediumWidth, $mediumHeight, $width, $height);
    $saved = imagejpeg($medium, $base . 'thumbs_medium/' . $equipmentId . '.jpg');

    return $saved ? 'equipment/thumbs_medium/' . $equipmentId . '.jpg' : null;
}
