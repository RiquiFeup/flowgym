<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/User.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

if (!hash_equals($session->getCsrf(), $_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request. Please try again.');
    header('Location: ../pages/edit-profile.php');
    exit;
}

$weightKg = parseOptionalFloat($_POST['weight'] ?? '');
$heightCm = parseOptionalFloat($_POST['height'] ?? '');
$bodyFatPct = parseOptionalFloat($_POST['body_fat'] ?? '');

if (
    $weightKg === false ||
    $heightCm === false ||
    $bodyFatPct === false ||
    ($weightKg !== null && $weightKg <= 0) ||
    ($heightCm !== null && $heightCm <= 0) ||
    ($bodyFatPct !== null && ($bodyFatPct < 0 || $bodyFatPct > 100))
) {
    $session->addMessage('error', 'Please enter valid physical stats.');
    header('Location: ../pages/edit-profile.php');
    exit;
}

$db = getDatabaseConnection();
User::updatePhysicalStats($db, $session->getUserId(), $weightKg, $heightCm, $bodyFatPct);
$session->addMessage('success', 'Physical stats updated successfully.');

header('Location: ../pages/edit-profile.php');
exit;

function parseOptionalFloat(string $value): float|false|null
{
    $value = trim($value);
    if ($value === '') {
        return null;
    }

    return is_numeric($value) ? (float)$value : false;
}
