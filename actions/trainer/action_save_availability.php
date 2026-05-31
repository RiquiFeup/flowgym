<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');

$session = new Session();
$trainerId = $session->getUserId() ?? 0;
$redirect = '../../pages/trainer/trainer_profile.php?id=' . $trainerId;

requireValidPostRequest($session, '' . $redirect . '');

if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
    $session->addMessage('error', 'Only trainers can publish availability.');
    finishAction($session, '../../pages/public/home.php');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    finishAction($session, '' . $redirect . '');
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

finishAction($session, '' . $redirect . '');
