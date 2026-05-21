<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/Equipment.class.php';
require_once __DIR__ . '/../database/Room.class.php';
require_once __DIR__ . '/../templates/admin.tpl.php';
require_once __DIR__ . '/../templates/equipment-management.tpl.php';
if ($session->getRole() !== 'admin') {
    $session->addMessage('error', 'Access denied.');
    header('Location: ../pages/home.php');
    exit;
}

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/Equipment.class.php');
require_once(__DIR__ . '/../database/Room.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipment-management.tpl.php');

$db    = getDatabaseConnection();
$items = Equipment::getAll($db);
$rooms = Room::getAll($db);

$editId      = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing     = $editId > 0 ? Equipment::getById($db, $editId) : null;
$assignments = $editing ? Equipment::getRoomAssignments($db, $editing->id) : [];

drawAdminHeader($session, 'equipment-management', 'Equipment Management');
drawEquipmentForm($editing, $rooms, $assignments, $session->getCsrf());
drawEquipmentTable($items, $session->getCsrf());
drawAdminFooter();
