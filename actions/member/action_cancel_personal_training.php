<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');

$session = new Session();
$trainerId = (int)($_POST['trainer_id'] ?? 0);
$redirect = $trainerId > 0 ? '../../pages/trainer/trainer_profile.php?id=' . $trainerId : '../../pages/member/profile.php';

requireValidPostRequest($session, '' . $redirect . '');

if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
    $session->addMessage('error', 'Only members can cancel their training sessions.');
    finishAction($session, '../../pages/auth/login.php');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    finishAction($session, '' . $redirect . '');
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
finishAction($session, '' . $redirect . '');
