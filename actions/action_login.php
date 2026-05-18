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

  $db = getDatabaseConnection();

  $user = User::getUserWithPassword($db, $_POST['identifier'], $_POST['password']);

  if ($user) {
    session_regenerate_id(true);
    $session->setUser($user->id, $user->name, $user->role);
    $session->rotateCsrf();
    
    $session->addMessage('success', 'Welcome back, ' . $user->name . '!');
    header('Location: ../pages/home.php');
  } else {
    $session->addMessage('error', 'Invalid credentials. Please try again.');
    header('Location: ../pages/login.php');
  }
