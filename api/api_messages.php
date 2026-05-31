<?php
declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
$session = new Session();

if ($session->getRole() !== 'admin') {
    AjaxResponse::error(403, 'Forbidden');
}

require_once(__DIR__ . '/../database/core/connection.db.php');
require_once(__DIR__ . '/../database/models/contactmessage.class.php');

$db = getDatabaseConnection();
$messages = ContactMessage::getAll($db);

AjaxResponse::sendJson(array_map(fn($m) => $m->toArray(), $messages));

