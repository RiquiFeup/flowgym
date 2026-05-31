<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/trainer.class.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/trainer/trainer-profile.tpl.php');

$session = new Session();
$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$trainerId = isset($_GET['id']) && ctype_digit((string)$_GET['id']) ? (int)$_GET['id'] : 0;
$trainer = $trainerId > 0 ? Trainer::getById($db, $trainerId) : null;

if ($trainer === null) {
    $session->addMessage('error', 'Trainer not found.');
    header('Location: /pages/public/trainers.php');
    exit;
}

$isOwner = $session->isLoggedIn()
    && $session->getRole() === 'trainer'
    && $session->getUserId() === $trainer->id;
$isMember = $session->isLoggedIn() && $session->getRole() === 'member';
$taughtClasses = Trainer::getTaughtClasses($db, $trainer->id);
$openSlots = PersonalTraining::getOpenSlots($db, $trainer->id);
$memberBookings = $isMember
    ? PersonalTraining::getMemberBookingsForTrainer($db, $session->getUserId(), $trainer->id)
    : array();

$assignedSchedule = array();
$selectedRoster = array();
$selectedClassId = 0;
$trainerSlots = array();
$trainerBookings = array();

if ($isOwner) {
    $assignedSchedule = ClassSession::getAssignedScheduleForTrainer($db, $trainer->id);
    $trainerSlots = PersonalTraining::getTrainerSlots($db, $trainer->id);
    $trainerBookings = PersonalTraining::getTrainerBookings($db, $trainer->id);
    $selectedClassId = isset($_GET['class_session_id']) && ctype_digit((string)$_GET['class_session_id'])
        ? (int)$_GET['class_session_id']
        : 0;
    if ($selectedClassId > 0) {
        $selectedRoster = ClassSession::getRosterForTrainer($db, $trainer->id, $selectedClassId);
    }
}

drawHeader($session, 'trainer/trainer-profile');
drawTrainerProfile(
    $trainer,
    $taughtClasses,
    $openSlots,
    $memberBookings,
    $assignedSchedule,
    $selectedClassId,
    $selectedRoster,
    $trainerSlots,
    $trainerBookings,
    $session,
    $isOwner,
    $isMember
);
drawFooter();
