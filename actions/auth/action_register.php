<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');

requireValidPostRequest($session, '../../pages/auth/register.php');

$name = trim((string)($_POST['name'] ?? ''));
$username = strtolower(trim((string)($_POST['username'] ?? '')));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$passwordConfirm = (string)($_POST['password_confirm'] ?? '');

if ($name === '' || $username === '' || $email === '' || $password === '' || $passwordConfirm === '') {
  $session->addMessage('error', 'Please fill in all required fields.');
  finishAction($session, '../../pages/auth/register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $session->addMessage('error', 'Please enter a valid email address.');
  finishAction($session, '../../pages/auth/register.php');
}

if (!preg_match('/^[a-z0-9_.-]{3,30}$/', $username)) {
  $session->addMessage('error', 'Username must have 3-30 characters (letters, numbers, ., _, -).');
  finishAction($session, '../../pages/auth/register.php');
}

if (strlen($password) < 8) {
  $session->addMessage('error', 'Password must have at least 8 characters.');
  finishAction($session, '../../pages/auth/register.php');
}

if ($password !== $passwordConfirm) {
  $session->addMessage('error', 'Passwords do not match.');
  finishAction($session, '../../pages/auth/register.php');
}

$db = getDatabaseConnection();

try {
  $userId = User::registerUser($db, $name, $username, $email, $password);
} catch (PDOException $e) {
  if (str_contains((string)$e->getMessage(), 'UNIQUE constraint failed')) {
    $session->addMessage('error', 'This email or username is already in use.');
    finishAction($session, '../../pages/auth/register.php');
  }

  throw $e;
}

session_regenerate_id(true);
$session->setUser($userId, $name, 'member', null);
$session->rotateCsrf();
$session->addMessage('success', 'Account created successfully. Welcome to FlowGym.');
finishAction($session, '../../pages/public/home.php');
