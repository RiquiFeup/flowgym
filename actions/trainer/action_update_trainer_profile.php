<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/trainer.class.php');

$session = new Session();

requireValidPostRequest($session, '../../pages/member/edit-profile.php');

if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
    $session->addMessage('error', 'Only trainers can edit a trainer profile.');
    finishAction($session, '../../pages/public/home.php');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$bio = trim($_POST['bio'] ?? '');
$specializations = trim($_POST['specializations'] ?? '');
$certifications = trim($_POST['certifications'] ?? '');
$yearsExperience = (int)($_POST['years_experience'] ?? -1);

if (strlen($bio) > 600 || strlen($specializations) > 250 || strlen($certifications) > 250
    || $yearsExperience < 0 || $yearsExperience > 70) {
    $session->addMessage('error', 'Please enter valid public trainer details.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$db = getDatabaseConnection();
Trainer::updatePublicProfile(
    $db,
    $session->getUserId(),
    $bio !== '' ? $bio : null,
    $specializations !== '' ? $specializations : null,
    $certifications !== '' ? $certifications : null,
    $yearsExperience
);

$session->addMessage('success', 'Trainer profile updated.');
finishAction($session, '../../pages/member/edit-profile.php');
