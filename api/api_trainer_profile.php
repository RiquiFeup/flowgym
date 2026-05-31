<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/core/connection.db.php');
require_once(__DIR__ . '/../database/models/trainer.class.php');
require_once(__DIR__ . '/../database/models/classsession.class.php');
require_once(__DIR__ . '/../database/models/personaltraining.class.php');

$session = new Session();
$message = static fn(string $type, string $text): array => array('type' => $type, 'text' => $text);
$send = static fn(bool $success, string $text)
    => AjaxResponse::send($success, $text, array($message($success ? 'success' : 'error', $text)), null, array('.trainer-profile-page'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    AjaxResponse::send(false, 'Invalid request.', array($message('error', 'Invalid request.')));
}

if (!$session->isLoggedIn()) {
    AjaxResponse::send(false, 'Please log in to continue.', array($message('error', 'Please log in to continue.')));
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    AjaxResponse::send(false, 'Invalid request.', array($message('error', 'Invalid request.')));
}

$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$action = trim((string)($_POST['action'] ?? ''));

if ($action === 'book_personal_training') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
        $send(false, 'Please log in as a member to request training.');
    }

    $notes = trim((string)($_POST['notes'] ?? ''));
    if (strlen($notes) > 180) {
        $send(false, 'Session notes must be 180 characters or fewer.');
    }

    $slotId = (int)($_POST['slot_id'] ?? 0);
    $result = $slotId > 0
        ? PersonalTraining::bookSlot($db, (int)$session->getUserId(), $slotId, $notes !== '' ? $notes : null)
        : 'unavailable';

    $messages = array(
        'booked' => array(true, 'Personal training request sent for approval.'),
        'unavailable' => array(false, 'That training slot is no longer available.'),
        'member_conflict' => array(false, 'You already have a personal session during that time.'),
        'no_active_plan' => array(false, 'You need an active Premium plan to request personal training.'),
        'pt_not_in_plan' => array(false, 'Personal training is only included in the Premium plan.'),
        'pt_limit_reached' => array(false, 'You have already used your personal training session for this month.'),
    );
    $response = $messages[$result] ?? array(false, 'Unable to request that session.');
    $send($response[0], $response[1]);
}

if ($action === 'cancel_personal_training') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
        $send(false, 'Only members can cancel their training sessions.');
    }

    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $cancelled = $bookingId > 0
        && PersonalTraining::cancelMemberBooking($db, (int)$session->getUserId(), $bookingId);

    $send($cancelled, $cancelled ? 'Personal training session cancelled.' : 'This session cannot be cancelled.');
}

if ($action === 'save_availability') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
        $send(false, 'Only trainers can publish availability.');
    }

    $result = PersonalTraining::addSlot(
        $db,
        (int)$session->getUserId(),
        PersonalTraining::normalizeDateTimeInput($_POST['start_time'] ?? ''),
        PersonalTraining::normalizeDateTimeInput($_POST['end_time'] ?? '')
    );

    $messages = array(
        'created' => array(true, 'Availability slot published.'),
        'invalid' => array(false, 'Availability must be a valid future time period.'),
        'availability_conflict' => array(false, 'That time overlaps another availability slot.'),
        'class_conflict' => array(false, 'That time overlaps one of your assigned classes.'),
        'booking_conflict' => array(false, 'That time overlaps a personal training booking.'),
    );
    $response = $messages[$result] ?? array(false, 'Unable to publish availability.');
    $send($response[0], $response[1]);
}

if ($action === 'deactivate_availability') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
        $send(false, 'Only trainers can remove availability.');
    }

    $slotId = (int)($_POST['slot_id'] ?? 0);
    $removed = $slotId > 0
        && PersonalTraining::deactivateSlot($db, (int)$session->getUserId(), $slotId);

    $send($removed, $removed ? 'Availability slot removed.' : 'A booked or unavailable slot cannot be removed.');
}

if ($action === 'manage_personal_training') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
        $send(false, 'Only trainers can manage training requests.');
    }

    $changed = PersonalTraining::manageTrainerBooking(
        $db,
        (int)$session->getUserId(),
        (int)($_POST['booking_id'] ?? 0),
        trim((string)($_POST['status'] ?? ''))
    );

    $send($changed, $changed ? 'Personal training session updated.' : 'That booking update is not permitted.');
}

if ($action === 'update_class_status') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
        $send(false, 'Only trainers can update assigned class status.');
    }

    $changed = ClassSession::updateTrainerOwnedStatus(
        $db,
        (int)$session->getUserId(),
        (int)($_POST['session_id'] ?? 0),
        trim((string)($_POST['status'] ?? ''))
    );

    $send($changed, $changed ? 'Class status updated.' : 'That class status change is not permitted.');
}

if ($action === 'update_trainer_profile') {
    if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
        $send(false, 'Only trainers can edit a trainer profile.');
    }

    $bio = trim((string)($_POST['bio'] ?? ''));
    $specializations = trim((string)($_POST['specializations'] ?? ''));
    $certifications = trim((string)($_POST['certifications'] ?? ''));
    $yearsExperience = (int)($_POST['years_experience'] ?? -1);

    if (strlen($bio) > 600 || strlen($specializations) > 250 || strlen($certifications) > 250
        || $yearsExperience < 0 || $yearsExperience > 70) {
        $send(false, 'Please enter valid public trainer details.');
    }

    Trainer::updatePublicProfile(
        $db,
        (int)$session->getUserId(),
        $bio !== '' ? $bio : null,
        $specializations !== '' ? $specializations : null,
        $certifications !== '' ? $certifications : null,
        $yearsExperience
    );
    $send(true, 'Trainer profile updated.');
}

AjaxResponse::send(false, 'Unknown trainer action.', array($message('error', 'Unknown trainer action.')));
