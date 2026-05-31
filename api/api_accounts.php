<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../utils/imageupload.class.php');
require_once(__DIR__ . '/../database/core/connection.db.php');
require_once(__DIR__ . '/../database/models/user.class.php');
require_once(__DIR__ . '/../database/models/plan.class.php');

$session = new Session();
$message = static fn(string $type, string $text): array => array('type' => $type, 'text' => $text);
$send = static fn(bool $success, string $text, ?string $redirect = null, array $refresh = array('.account-table-section'))
    => AjaxResponse::send($success, $text, array($message($success ? 'success' : 'error', $text)), $redirect, $refresh);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $session->getRole() !== 'admin') {
    AjaxResponse::send(false, 'Invalid request.', array($message('error', 'Invalid request.')));
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    AjaxResponse::send(false, 'Invalid request.', array($message('error', 'Invalid request.')));
}

$db = getDatabaseConnection();
$action = trim((string)($_POST['action'] ?? ''));

if ($action === 'toggle_account_status') {
    $id = (int)($_POST['id'] ?? 0);
    $isActive = (int)($_POST['is_active'] ?? -1);

    if ($id <= 0 || !in_array($isActive, array(0, 1), true)) {
        $send(false, 'Account not found.');
    }

    if ($id === $session->getUserId() && $isActive === 0) {
        $send(false, 'You cannot deactivate your own administrator account.');
    }

    $changed = User::setManagedAccountActive($db, $id, $isActive);
    $send($changed, $changed ? ($isActive === 1 ? 'Account reactivated.' : 'Account deactivated.') : 'Account not found.');
}

if ($action === 'save_account') {
    $id = (int)($_POST['id'] ?? 0);
    $existing = $id > 0 ? User::getManagedAccount($db, $id) : null;

    if ($id > 0 && $existing === null) {
        $send(false, 'Account not found.');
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

    if ((!$isEdit && !in_array($role, array('member', 'trainer', 'admin'), true))
        || $name === ''
        || !preg_match('/^[a-z0-9_.-]{3,30}$/', $username)
        || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $send(false, 'Enter a name, valid username and valid email.');
    }

    if ($dateOfBirth !== '') {
        $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
        if ($birthDate === false || $birthDate->format('Y-m-d') !== $dateOfBirth) {
            $send(false, 'Enter a valid date of birth.');
        }
    }

    if (!$isEdit && $password === '') {
        $send(false, 'A password is required for new accounts.');
    }

    $passwordHash = null;
    if ($password !== '' || $passwordConfirm !== '') {
        if (strlen($password) < 8 || $password !== $passwordConfirm) {
            $send(false, 'Passwords must match and have at least 8 characters.');
        }
        $passwordHash = User::hashPassword($password);
    }

    if ($isEdit && $id === $session->getUserId() && $isActive === 0) {
        $send(false, 'You cannot deactivate your own administrator account.');
    }

    $planId = null;
    $planDuration = null;
    if ($role === 'member') {
        $selectedPlanId = (int)($_POST['membership_plan_id'] ?? 0);
        if ($selectedPlanId > 0) {
            $plan = Plan::getPlan($db, $selectedPlanId);
            if ($plan === null) {
                $send(false, 'Select a valid membership plan.');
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
        $send(false, 'Enter valid trainer profile details.');
    }

    $photo = ImageUpload::saveManagedAccountPhoto();
    $photoError = ImageUpload::getUploadError('photo', $photo, 'Profile photo');
    if ($photoError !== null) {
        $send(false, $photoError);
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
            $send(true, 'Account updated.', null, array('.account-table-section'));
        }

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
        $send(true, ucfirst($role) . ' account created.', null, array('.account-table-section'));
    } catch (PDOException $exception) {
        if (str_contains($exception->getMessage(), 'UNIQUE constraint failed')) {
            $send(false, 'That username or email is already in use.');
        }
        $send(false, 'The account could not be saved.');
    }
}

AjaxResponse::send(false, 'Unknown account action.', array($message('error', 'Unknown account action.')));
