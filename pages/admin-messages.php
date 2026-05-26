<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/contactmessage.class.php');
require_once(__DIR__ . '/../templates/admin.tpl.php');
require_once(__DIR__ . '/../templates/admin-messages.tpl.php');

$session = new Session();

if ($session->getRole() !== 'admin') {
    $session->addMessage('error', 'Access denied.');
    header('Location: ../pages/home.php');
    exit;
}

$db = getDatabaseConnection();
$messages = ContactMessage::getAll($db);

drawAdminHeader($session, 'admin-messages', 'Messages Management');
drawMessagesTable($messages);
closeAdminPage();
