<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../utils/imageupload.class.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');

$session = new Session();

requireValidPostRequest($session, '../../pages/public/home.php');
if (!$session->isLoggedIn()) { finishAction($session, '../../pages/public/home.php'); }

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request. Please try again.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$username = strtolower(trim($_POST['username'] ?? ''));
$email = strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');
$currentPassword = $_POST['current_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($firstName === '' || $lastName === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $session->addMessage('error', 'Please fill in your name, username, and a valid email.');
    finishAction($session, '../../pages/member/edit-profile.php');
}

if (!preg_match('/^[a-z0-9_.-]{3,30}$/', $username)) {
    $session->addMessage('error', 'Username must have 3-30 characters (letters, numbers, ., _, -).');
    finishAction($session, '../../pages/member/edit-profile.php');
}

$db = getDatabaseConnection();
$userId = $session->getUserId();
$passwordHash = null;

if ($newPassword !== '' || $confirmPassword !== '') {
    if ($newPassword !== $confirmPassword) {
        $session->addMessage('error', 'The new password confirmation does not match.');
        finishAction($session, '../../pages/member/edit-profile.php');
    }

    if (strlen($newPassword) < 8) {
        $session->addMessage('error', 'New password must have at least 8 characters.');
        finishAction($session, '../../pages/member/edit-profile.php');
    }

    $currentHash = User::getPasswordHash($db, $userId);
    if ($currentHash === null || !password_verify($currentPassword, $currentHash)) {
        $session->addMessage('error', 'Current password is incorrect.');
        finishAction($session, '../../pages/member/edit-profile.php');
    }

    $passwordHash = User::hashPassword($newPassword);
}

$photo = ImageUpload::saveProfilePhoto($userId);
$photoError = ImageUpload::getUploadError('photo', $photo, 'Profile photo');

if ($photoError !== null) {
    $session->addMessage('error', $photoError);
    finishAction($session, '../../pages/member/edit-profile.php');
}

try {
    User::updateProfile(
        $db,
        $userId,
        $firstName . ' ' . $lastName,
        $username,
        $email,
        $phone !== '' ? $phone : null,
        $passwordHash,
        $photo
    );

    $session->updateCurrentUser($firstName . ' ' . $lastName, $photo);
    $session->addMessage('success', 'Profile updated successfully.');
} catch (PDOException $exception) {
    $session->addMessage('error', 'That username or email is already in use.');
}

finishAction($session, '../../pages/member/edit-profile.php');
