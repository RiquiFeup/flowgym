<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');

requireValidPostRequest($session, '../../pages/auth/login.php');

$identifier = trim((string)($_POST['identifier'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($identifier === '' || $password === '') {
    $session->addMessage('error', 'Please enter your email or username and password.');
    finishAction($session, '../../pages/auth/login.php');
}

$db = getDatabaseConnection();
$user = User::getUserWithPassword($db, $identifier, $password);

if ($user !== null) {
    session_regenerate_id(true);
    $session->setUser($user->id, $user->name, $user->role, $user->photo);
    $session->rotateCsrf();

    $session->addMessage('success', 'Welcome back, ' . $user->name . '!');
    finishAction($session, '../../pages/public/home.php');
}

$session->addMessage('error', 'Invalid credentials. Please try again.');
finishAction($session, '../../pages/auth/login.php');
