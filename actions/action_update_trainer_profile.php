<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/trainer.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/edit-profile.php');
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'trainer') {
    $session->addMessage('error', 'Only trainers can edit a trainer profile.');
    header('Location: ../pages/home.php');
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/edit-profile.php');
    exit;
}

$bio = trim($_POST['bio'] ?? '');
$specializations = trim($_POST['specializations'] ?? '');
$certifications = trim($_POST['certifications'] ?? '');
$yearsExperience = (int)($_POST['years_experience'] ?? -1);

if (strlen($bio) > 600 || strlen($specializations) > 250 || strlen($certifications) > 250
    || $yearsExperience < 0 || $yearsExperience > 70) {
    $session->addMessage('error', 'Please enter valid public trainer details.');
    header('Location: ../pages/edit-profile.php');
    exit;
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
header('Location: ../pages/edit-profile.php');
exit;
