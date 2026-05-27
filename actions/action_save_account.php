<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/plan.class.php');

$session = new Session();
$session->requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/account-management.php');
    exit;
}

$db = getDatabaseConnection();
$id = (int)($_POST['id'] ?? 0);
$existing = $id > 0 ? User::getManagedAccount($db, $id) : null;

if ($id > 0 && $existing === null) {
    $session->addMessage('error', 'Account not found.');
    header('Location: ../pages/account-management.php');
    exit;
}

$isEdit = $existing !== null;
$role = $isEdit ? (string)$existing['role'] : trim((string)($_POST['role'] ?? ''));
$name = trim((string)($_POST['name'] ?? ''));
$username = strtolower(trim((string)($_POST['username'] ?? '')));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$phone = trim((string)($_POST['phone'] ?? ''));
$dateOfBirth = trim((string)($_POST['date_of_birth'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$passwordConfirm = (string)($_POST['password_confirm'] ?? '');
$isActive = (int)($_POST['is_active'] ?? 1) === 1 ? 1 : 0;
$redirect = '../pages/account-management.php' . ($id > 0 ? '?edit=' . $id : '');

if ((!$isEdit && !in_array($role, array('member', 'trainer', 'admin'), true))
    || $name === ''
    || !preg_match('/^[a-z0-9_.-]{3,30}$/', $username)
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $session->addMessage('error', 'Enter a name, valid username and valid email.');
    header('Location: ' . $redirect);
    exit;
}

if ($dateOfBirth !== '') {
    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
    if ($birthDate === false || $birthDate->format('Y-m-d') !== $dateOfBirth) {
        $session->addMessage('error', 'Enter a valid date of birth.');
        header('Location: ' . $redirect);
        exit;
    }
}

if (!$isEdit && $password === '') {
    $session->addMessage('error', 'A password is required for new accounts.');
    header('Location: ' . $redirect);
    exit;
}

$passwordHash = null;
if ($password !== '' || $passwordConfirm !== '') {
    if (strlen($password) < 8 || $password !== $passwordConfirm) {
        $session->addMessage('error', 'Passwords must match and have at least 8 characters.');
        header('Location: ' . $redirect);
        exit;
    }
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
}

if ($isEdit && $id === $session->getUserId() && $isActive === 0) {
    $session->addMessage('error', 'You cannot deactivate your own administrator account.');
    header('Location: ' . $redirect);
    exit;
}

$planId = null;
$planDuration = null;
if ($role === 'member') {
    $selectedPlanId = (int)($_POST['membership_plan_id'] ?? 0);
    if ($selectedPlanId > 0) {
        $plan = Plan::getPlan($db, $selectedPlanId);
        if ($plan === null) {
            $session->addMessage('error', 'Select a valid membership plan.');
            header('Location: ' . $redirect);
            exit;
        }
        $planId = $plan->id;
        $planDuration = $plan->duration_months;
    }
}

$bio = trim((string)($_POST['bio'] ?? ''));
$specializations = trim((string)($_POST['specializations'] ?? ''));
$certifications = trim((string)($_POST['certifications'] ?? ''));
$yearsExperience = (int)($_POST['years_experience'] ?? 0);

if ($role === 'trainer'
    && (strlen($bio) > 600 || strlen($specializations) > 250 || strlen($certifications) > 250
        || $yearsExperience < 0 || $yearsExperience > 70)) {
    $session->addMessage('error', 'Enter valid trainer profile details.');
    header('Location: ' . $redirect);
    exit;
}

$photo = saveManagedAccountPhoto();

try {
    if ($isEdit) {
        User::updateManagedAccount(
            $db,
            $id,
            $role,
            $name,
            $username,
            $email,
            $passwordHash,
            $dateOfBirth !== '' ? $dateOfBirth : null,
            $phone !== '' ? $phone : null,
            $photo,
            $isActive,
            $planId,
            $planDuration,
            $bio !== '' ? $bio : null,
            $specializations !== '' ? $specializations : null,
            $certifications !== '' ? $certifications : null,
            $yearsExperience
        );

        if ($id === $session->getUserId()) {
            $session->updateCurrentUser($name, $photo);
        }
        $session->addMessage('success', 'Account updated.');
    } else {
        User::createManagedAccount(
            $db,
            $name,
            $username,
            $email,
            (string)$passwordHash,
            $role,
            $dateOfBirth !== '' ? $dateOfBirth : null,
            $phone !== '' ? $phone : null,
            $photo,
            $isActive,
            $planId,
            $planDuration,
            $bio !== '' ? $bio : null,
            $specializations !== '' ? $specializations : null,
            $certifications !== '' ? $certifications : null,
            $yearsExperience
        );
        $session->addMessage('success', ucfirst($role) . ' account created.');
    }
} catch (PDOException $exception) {
    if (str_contains($exception->getMessage(), 'UNIQUE constraint failed')) {
        $session->addMessage('error', 'That username or email is already in use.');
    } else {
        $session->addMessage('error', 'The account could not be saved.');
    }
    header('Location: ' . $redirect);
    exit;
}

header('Location: ../pages/account-management.php');
exit;

function saveManagedAccountPhoto(): ?string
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

    $filename = 'profile-admin-' . bin2hex(random_bytes(8)) . '.jpg';
    $destination = __DIR__ . '/../assets/' . $filename;
    $saved = imagejpeg($medium, $destination);

    return $saved ? $filename : null;
}
