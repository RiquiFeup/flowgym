<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/contactmessage.class.php');

$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    handleAjaxRedirect($session);
    header('Location: ../pages/contact.php');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    $session->addMessage('error', 'Please fill in all required fields.');
    handleAjaxRedirect($session);
    header('Location: ../pages/contact.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $session->addMessage('error', 'Invalid email address.');
    handleAjaxRedirect($session);
    header('Location: ../pages/contact.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    ContactMessage::insert($db, $name, $email, $subject, $message);
    $session->addMessage('success', 'Your message has been sent to flowgym@email.com! We will get back to you soon.');
} catch (PDOException $e) {
    $session->addMessage('error', 'Failed to send message. Please try again later.');
}

handleAjaxRedirect($session);
    header('Location: ../pages/contact.php');
exit;
