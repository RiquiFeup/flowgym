<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/equipment.class.php');
require_once(__DIR__ . '/../../database/models/room.class.php');
require_once(__DIR__ . '/../../templates/admin/admin.tpl.php');
require_once(__DIR__ . '/../../templates/admin/equipment-management.tpl.php');

$session = new Session();

if ($session->getRole() !== 'admin') {
    $session->addMessage('error', 'Access denied.');
    header('Location: /pages/public/home.php');
    exit;
}

$db    = getDatabaseConnection();
$items = Equipment::getAll($db);
$rooms = Room::getAll($db);

$editId      = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing     = $editId > 0 ? Equipment::getById($db, $editId) : null;
$assignments = $editing ? Equipment::getRoomAssignments($db, $editing->id) : [];

drawAdminHeader($session, 'equipment-management', 'Equipment Management');
drawEquipmentForm($editing, $rooms, $assignments, $session->getCsrf());
drawEquipmentTable($items, $session->getCsrf());
closeAdminPage();
