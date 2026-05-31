<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
require_once(__DIR__ . '/../../utils/imageupload.class.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');
require_once(__DIR__ . '/../../database/models/plan.class.php');

$session = new Session();
$session->requireAdmin();

requireValidPostRequest($session, '../../pages/admin/account-management.php');

$db = getDatabaseConnection();
$id = (int)($_POST['id'] ?? 0);
$existing = $id > 0 ? User::getManagedAccount($db, $id) : null;

if ($id > 0 && $existing === null) {
    $session->addMessage('error', 'Account not found.');
    finishAction($session, '../../pages/admin/account-management.php');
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
$redirect = '../../pages/admin/account-management.php' . ($id > 0 ? '?edit=' . $id : '');

if ((!$isEdit && !in_array($role, array('member', 'trainer', 'admin'), true))
    || $name === ''
    || !preg_match('/^[a-z0-9_.-]{3,30}$/', $username)
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $session->addMessage('error', 'Enter a name, valid username and valid email.');
    finishAction($session, '' . $redirect . '');
}

if ($dateOfBirth !== '') {
    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
    if ($birthDate === false || $birthDate->format('Y-m-d') !== $dateOfBirth) {
        $session->addMessage('error', 'Enter a valid date of birth.');
        finishAction($session, '' . $redirect . '');
    }
}

if (!$isEdit && $password === '') {
    $session->addMessage('error', 'A password is required for new accounts.');
    finishAction($session, '' . $redirect . '');
}

$passwordHash = null;
if ($password !== '' || $passwordConfirm !== '') {
    if (strlen($password) < 8 || $password !== $passwordConfirm) {
        $session->addMessage('error', 'Passwords must match and have at least 8 characters.');
        finishAction($session, '' . $redirect . '');
    }
    $passwordHash = User::hashPassword($password);
}

if ($isEdit && $id === $session->getUserId() && $isActive === 0) {
    $session->addMessage('error', 'You cannot deactivate your own administrator account.');
    finishAction($session, '' . $redirect . '');
}

$planId = null;
$planDuration = null;
if ($role === 'member') {
    $selectedPlanId = (int)($_POST['membership_plan_id'] ?? 0);
    if ($selectedPlanId > 0) {
        $plan = Plan::getPlan($db, $selectedPlanId);
        if ($plan === null) {
            $session->addMessage('error', 'Select a valid membership plan.');
            finishAction($session, '' . $redirect . '');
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
    finishAction($session, '' . $redirect . '');
}

$photo = ImageUpload::saveManagedAccountPhoto();
$photoError = ImageUpload::getUploadError('photo', $photo, 'Profile photo');
if ($photoError !== null) {
    $session->addMessage('error', $photoError);
    finishAction($session, '' . $redirect . '');
}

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
    finishAction($session, '' . $redirect . '');
}

finishAction($session, '../../pages/admin/account-management.php');
