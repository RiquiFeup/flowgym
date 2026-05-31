<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');

$session = new Session();

requireValidPostRequest($session, '../../pages/public/home.php');
if (!$session->isLoggedIn()) { finishAction($session, '../../pages/public/home.php'); }

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request. Please try again.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$weightKg = UserProfile::parseOptionalMeasurement($_POST['weight'] ?? '');
$heightCm = UserProfile::parseOptionalMeasurement($_POST['height'] ?? '');
$bodyFatPct = UserProfile::parseOptionalMeasurement($_POST['body_fat'] ?? '');

if (
    $weightKg === false ||
    $heightCm === false ||
    $bodyFatPct === false ||
    ($weightKg !== null && $weightKg <= 0) ||
    ($heightCm !== null && $heightCm <= 0) ||
    ($bodyFatPct !== null && ($bodyFatPct < 0 || $bodyFatPct > 100))
) {
    $session->addMessage('error', 'Please enter valid physical stats.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$db = getDatabaseConnection();
User::updatePhysicalStats($db, $session->getUserId(), $weightKg, $heightCm, $bodyFatPct);
$session->addMessage('success', 'Physical stats updated successfully.');

finishAction($session, '../../pages/member/edit-profile.php');
