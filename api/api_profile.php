<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../utils/imageupload.class.php');
require_once(__DIR__ . '/../database/core/connection.db.php');
require_once(__DIR__ . '/../database/models/user.class.php');
require_once(__DIR__ . '/../database/models/classsession.class.php');
require_once(__DIR__ . '/../database/models/personaltraining.class.php');

$session = new Session();
$message = static fn(string $type, string $text): array => array('type' => $type, 'text' => $text);
$send = static fn(bool $success, string $text, array $refresh = array('.profile-page', '.user-profile-page', '.nav-profile-avatar'))
    => AjaxResponse::send($success, $text, array($message($success ? 'success' : 'error', $text)), null, $refresh);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->isLoggedIn()) {
    AjaxResponse::send(false, 'Please log in to continue.', array($message('error', 'Please log in to continue.')));
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    AjaxResponse::send(false, 'Invalid request. Please try again.', array($message('error', 'Invalid request. Please try again.')));
}

$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$action = trim((string)($_POST['action'] ?? ''));

if ($action === 'update_profile') {
    $firstName = trim((string)($_POST['first_name'] ?? ''));
    $lastName = trim((string)($_POST['last_name'] ?? ''));
    $username = strtolower(trim((string)($_POST['username'] ?? '')));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $currentPassword = (string)($_POST['current_password'] ?? '');
    $newPassword = (string)($_POST['new_password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if ($firstName === '' || $lastName === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $send(false, 'Please fill in your name, username, and a valid email.');
    }

    if (!preg_match('/^[a-z0-9_.-]{3,30}$/', $username)) {
        $send(false, 'Username must have 3-30 characters (letters, numbers, ., _, -).');
    }

    $passwordHash = null;
    if ($newPassword !== '' || $confirmPassword !== '') {
        if ($newPassword !== $confirmPassword) {
            $send(false, 'The new password confirmation does not match.');
        }

        if (strlen($newPassword) < 8) {
            $send(false, 'New password must have at least 8 characters.');
        }

        $currentHash = User::getPasswordHash($db, (int)$session->getUserId());
        if ($currentHash === null || !password_verify($currentPassword, $currentHash)) {
            $send(false, 'Current password is incorrect.');
        }

        $passwordHash = User::hashPassword($newPassword);
    }

    $photo = ImageUpload::saveProfilePhoto((int)$session->getUserId());
    $photoError = ImageUpload::getUploadError('photo', $photo, 'Profile photo');
    if ($photoError !== null) {
        $send(false, $photoError);
    }

    try {
        User::updateProfile(
            $db,
            (int)$session->getUserId(),
            $firstName . ' ' . $lastName,
            $username,
            $email,
            $phone !== '' ? $phone : null,
            $passwordHash,
            $photo
        );
        $session->updateCurrentUser($firstName . ' ' . $lastName, $photo);
        $send(true, 'Profile updated successfully.');
    } catch (PDOException $exception) {
        $send(false, 'That username or email is already in use.');
    }
}

if ($action === 'update_physical_stats') {
    $weightKg = UserProfile::parseOptionalMeasurement($_POST['weight'] ?? '');
    $heightCm = UserProfile::parseOptionalMeasurement($_POST['height'] ?? '');
    $bodyFatPct = UserProfile::parseOptionalMeasurement($_POST['body_fat'] ?? '');

    if (
        $weightKg === false ||
        $heightCm === false ||
        $bodyFatPct === false ||
        ($weightKg !== null && $weightKg <= 0) ||
        ($heightCm !== null && $heightCm <= 0) ||
        ($bodyFatPct !== null && ($bodyFatPct < 0 || $bodyFatPct > 100))
    ) {
        $send(false, 'Please enter valid physical stats.');
    }

    User::updatePhysicalStats($db, (int)$session->getUserId(), $weightKg, $heightCm, $bodyFatPct);
    $send(true, 'Physical stats updated successfully.');
}

if ($action === 'cancel_personal_training') {
    if ($session->getRole() !== 'member') {
        $send(false, 'Only members can cancel their training sessions.');
    }

    $bookingId = (int)($_POST['booking_id'] ?? 0);
    $cancelled = $bookingId > 0
        && PersonalTraining::cancelMemberBooking($db, (int)$session->getUserId(), $bookingId);

    $send(
        $cancelled,
        $cancelled ? 'Personal training session cancelled.' : 'This session cannot be cancelled.',
        array('.user-profile-page')
    );
}

AjaxResponse::send(false, 'Unknown profile action.', array($message('error', 'Unknown profile action.')));
