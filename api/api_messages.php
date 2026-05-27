<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($session->getRole() !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/contactmessage.class.php');

$db = getDatabaseConnection();
$messages = ContactMessage::getAll($db);

$result = array_map(fn($m) => $m->toArray(), $messages);

header('Content-Type: application/json');
echo json_encode($result);
exit;

