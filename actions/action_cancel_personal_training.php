<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/personaltraining.class.php');

$session = new Session();
$trainerId = (int)($_POST['trainer_id'] ?? 0);
$redirect = $trainerId > 0 ? '../pages/trainer_profile.php?id=' . $trainerId : '../pages/profile.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
    $session->addMessage('error', 'Only members can cancel their training sessions.');
    handleAjaxRedirect($session);
    header('Location: ../pages/login.php');
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
}

$bookingId = (int)($_POST['booking_id'] ?? 0);
$db = getDatabaseConnection();
PersonalTraining::syncAutomaticStatuses($db);

$cancelled = $bookingId > 0
    && PersonalTraining::cancelMemberBooking($db, $session->getUserId(), $bookingId);

$session->addMessage(
    $cancelled ? 'success' : 'error',
    $cancelled ? 'Personal training session cancelled.' : 'This session cannot be cancelled.'
);
handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
