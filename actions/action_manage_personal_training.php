<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/personaltraining.class.php');

$session = new Session();
$trainerId = $session->getUserId() ?? 0;
$redirect = '../pages/trainer_profile.php?id=' . $trainerId;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
    $session->addMessage('error', 'Only trainers can manage training requests.');
    handleAjaxRedirect($session);
    header('Location: ../pages/home.php');
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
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
handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
