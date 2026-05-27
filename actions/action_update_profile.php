<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request. Please try again.');
    header('Location: ../pages/edit-profile.php');
    exit;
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
    header('Location: ../pages/edit-profile.php');
    exit;
}

if (!preg_match('/^[a-z0-9_.-]{3,30}$/', $username)) {
    $session->addMessage('error', 'Username must have 3-30 characters (letters, numbers, ., _, -).');
    header('Location: ../pages/edit-profile.php');
    exit;
}

$db = getDatabaseConnection();
$userId = $session->getUserId();
$passwordHash = null;

if ($newPassword !== '' || $confirmPassword !== '') {
    if ($newPassword !== $confirmPassword) {
        $session->addMessage('error', 'The new password confirmation does not match.');
        header('Location: ../pages/edit-profile.php');
        exit;
    }

    if (strlen($newPassword) < 8) {
        $session->addMessage('error', 'New password must have at least 8 characters.');
        header('Location: ../pages/edit-profile.php');
        exit;
    }

    $currentHash = User::getPasswordHash($db, $userId);
    if ($currentHash === null || !password_verify($currentPassword, $currentHash)) {
        $session->addMessage('error', 'Current password is incorrect.');
        header('Location: ../pages/edit-profile.php');
        exit;
    }

    $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
}

$photo = saveProfilePhoto($userId);
$photoError = getProfilePhotoError($photo);

if ($photoError !== null) {
    $session->addMessage('error', $photoError);
    header('Location: ../pages/edit-profile.php');
    exit;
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

header('Location: ../pages/edit-profile.php');
exit;

function saveProfilePhoto(int $userId): ?string
{
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $tempFileName = $_FILES['photo']['tmp_name'];

    $original = @imagecreatefromjpeg($tempFileName);
    if (!$original) {
        $original = @imagecreatefrompng($tempFileName);
    }
    if (!$original) {
        $original = @imagecreatefromgif($tempFileName);
    }
    if (!$original) {
        return null;
    }

    $width = imagesx($original);
    $height = imagesy($original);
    $mediumWidth = $width;
    $mediumHeight = $height;

    if ($mediumWidth > 400) {
        $mediumWidth = 400;
        $mediumHeight = (int)round($height * ($mediumWidth / $width));
    }

    $medium = imagecreatetruecolor($mediumWidth, $mediumHeight);
    imagecopyresized($medium, $original, 0, 0, 0, 0, $mediumWidth, $mediumHeight, $width, $height);

    $filename = 'profile-' . $userId . '-' . bin2hex(random_bytes(4)) . '.jpg';
    $destination = __DIR__ . '/../assets/' . $filename;
    $saved = imagejpeg($medium, $destination);

    return $saved ? $filename : null;
}

function getProfilePhotoError(?string $photo): ?string
{
    if (!isset($_FILES['photo'])) {
        return null;
    }

    $error = (int)$_FILES['photo']['error'];
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        return 'Profile photo must be smaller than 2 MB.';
    }

    if ($error !== UPLOAD_ERR_OK || $photo === null) {
        return 'Please upload a valid JPEG, PNG or GIF profile photo.';
    }

    return null;
}
