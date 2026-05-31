<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');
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
    $session->addMessage('error', 'Only trainers can publish availability.');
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

$startTime = PersonalTraining::normalizeDateTimeInput($_POST['start_time'] ?? '');
$endTime = PersonalTraining::normalizeDateTimeInput($_POST['end_time'] ?? '');
$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$result = PersonalTraining::addSlot($db, $trainerId, $startTime, $endTime);

$messages = array(
    'created' => array('success', 'Availability slot published.'),
    'invalid' => array('error', 'Availability must be a valid future time period.'),
    'availability_conflict' => array('error', 'That time overlaps another availability slot.'),
    'class_conflict' => array('error', 'That time overlaps one of your assigned classes.'),
    'booking_conflict' => array('error', 'That time overlaps a personal training booking.'),
);
$message = $messages[$result] ?? array('error', 'Unable to publish availability.');
$session->addMessage($message[0], $message[1]);

handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
