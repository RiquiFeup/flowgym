<?php

declare(strict_types=1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Pedido inválido.');
    header('Location: ../pages/home.php');
    exit;
  }

  $session->logout();
  $session->addMessage('success', 'You have been logged out.');

  header('Location: ../pages/login.php');
