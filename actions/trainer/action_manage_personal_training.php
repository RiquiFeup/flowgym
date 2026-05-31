<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');

$session = new Session();
$trainerId = $session->getUserId() ?? 0;
$redirect = '../../pages/trainer/trainer_profile.php?id=' . $trainerId;

requireValidPostRequest($session, '' . $redirect . '');

if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
    $session->addMessage('error', 'Only trainers can manage training requests.');
    finishAction($session, '../../pages/public/home.php');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    finishAction($session, '' . $redirect . '');
}

$bookingId = (int)($_POST['booking_id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$db = getDatabaseConnection();
PersonalTraining::syncAutomaticStatuses($db);

$changed = $bookingId > 0
    && PersonalTraining::manageTrainerBooking($db, $trainerId, $bookingId, $status);

$session->addMessage(
    $changed ? 'success' : 'error',
    $changed ? 'Personal training session updated.' : 'That booking update is not permitted.'
);
finishAction($session, '' . $redirect . '');
