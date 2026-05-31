<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/personaltraining.class.php');

$session = new Session();
$trainerId = (int)($_POST['trainer_id'] ?? 0);
$redirect = '../pages/trainer_profile.php?id=' . $trainerId;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
    $session->addMessage('error', 'Please log in as a member to request training.');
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

$slotId = (int)($_POST['slot_id'] ?? 0);
$notes = trim($_POST['notes'] ?? '');
if (strlen($notes) > 180) {
    $session->addMessage('error', 'Session notes must be 180 characters or fewer.');
    handleAjaxRedirect($session);
    header('Location: ' . $redirect);
    exit;
}

$db = getDatabaseConnection();
PersonalTraining::syncAutomaticStatuses($db);

try {
    $result = $slotId > 0
        ? PersonalTraining::bookSlot($db, $session->getUserId(), $slotId, $notes !== '' ? $notes : null)
        : 'unavailable';
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
        $result = 'member_conflict';
    } else {
        $result = 'database_error';
        $errorMessage = 'Database error: ' . $e->getMessage();
    }
}

$messages = array(
    'booked' => array('success', 'Personal training request sent for approval.'),
    'unavailable' => array('error', 'That training slot is no longer available.'),
    'member_conflict' => array('error', 'You already have a personal session during that time.'),
    'no_active_plan' => array('error', 'You need an active Premium plan to request personal training.'),
    'pt_not_in_plan' => array('error', 'Personal training is only included in the Premium plan.'),
    'pt_limit_reached' => array('error', 'You have already used your personal training session for this month.'),
    'database_error' => array('error', $errorMessage ?? 'A database error occurred.'),
);
$message = $messages[$result] ?? array('error', 'Unable to request that session.');
$session->addMessage($message[0], $message[1]);
handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
