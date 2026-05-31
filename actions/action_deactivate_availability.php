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
    $session->addMessage('error', 'Only trainers can remove availability.');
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

$slotId = (int)($_POST['slot_id'] ?? 0);
$db = getDatabaseConnection();
PersonalTraining::syncAutomaticStatuses($db);

$removed = $slotId > 0
    && PersonalTraining::deactivateSlot($db, $trainerId, $slotId);

$session->addMessage(
    $removed ? 'success' : 'error',
    $removed ? 'Availability slot removed.' : 'A booked or unavailable slot cannot be removed.'
);
handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
