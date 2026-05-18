<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/User.class.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Pedido inválido.');
    header('Location: ../pages/login.php');
    exit;
}

$identifier = trim((string)($_POST['identifier'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($identifier === '' || $password === '') {
    $session->addMessage('error', 'Please enter your email or username and password.');
    header('Location: ../pages/login.php');
    exit;
}

$db = getDatabaseConnection();
$user = User::getUserWithPassword($db, $identifier, $password);

if ($user !== null) {
    session_regenerate_id(true);
    $session->setUser($user->id, $user->name, $user->role, $user->photo);
    $session->rotateCsrf();

    $session->addMessage('success', 'Welcome back, ' . $user->name . '!');
    header('Location: ../pages/home.php');
    exit;
}

$session->addMessage('error', 'Invalid credentials. Please try again.');
header('Location: ../pages/login.php');
exit;
