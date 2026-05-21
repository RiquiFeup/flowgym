<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
  $session->addMessage('error', 'Pedido inválido.');
  header('Location: ../pages/register.php');
  exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$username = strtolower(trim((string)($_POST['username'] ?? '')));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
$password = (string)($_POST['password'] ?? '');
$passwordConfirm = (string)($_POST['password_confirm'] ?? '');

if ($name === '' || $username === '' || $email === '' || $password === '' || $passwordConfirm === '') {
  $session->addMessage('error', 'Please fill in all required fields.');
  header('Location: ../pages/register.php');
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  $session->addMessage('error', 'Please enter a valid email address.');
  header('Location: ../pages/register.php');
  exit;
}

if (!preg_match('/^[a-z0-9_.-]{3,30}$/', $username)) {
  $session->addMessage('error', 'Username must have 3-30 characters (letters, numbers, ., _, -).');
  header('Location: ../pages/register.php');
  exit;
}

if (strlen($password) < 8) {
  $session->addMessage('error', 'Password must have at least 8 characters.');
  header('Location: ../pages/register.php');
  exit;
}

if ($password !== $passwordConfirm) {
  $session->addMessage('error', 'Passwords do not match.');
  header('Location: ../pages/register.php');
  exit;
}

$db = getDatabaseConnection();

try {
  $userId = User::registerUser($db, $name, $username, $email, $password);
} catch (PDOException $e) {
  if (str_contains((string)$e->getMessage(), 'UNIQUE constraint failed')) {
    $session->addMessage('error', 'This email or username is already in use.');
    header('Location: ../pages/register.php');
    exit;
  }

  throw $e;
}

session_regenerate_id(true);
$session->setUser($userId, $name, 'member', null);
$session->rotateCsrf();
$session->addMessage('success', 'Account created successfully. Welcome to FlowGym.');
header('Location: ../pages/home.php');
exit;
