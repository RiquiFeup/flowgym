<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');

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
    $session->addMessage('error', 'Only trainers can update assigned class status.');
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

$sessionId = (int)($_POST['session_id'] ?? 0);
$status = trim($_POST['status'] ?? '');
$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);

if ($sessionId <= 0 || !ClassSession::updateTrainerOwnedStatus($db, $trainerId, $sessionId, $status)) {
    $session->addMessage('error', 'That class status change is not permitted.');
} else {
    $session->addMessage('success', 'Class status updated.');
}

handleAjaxRedirect($session);
    header('Location: ' . $redirect);
exit;
