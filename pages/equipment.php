<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/Equipment.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipment.tpl.php');

$db    = getDatabaseConnection();
$items = Equipment::getAllWithRooms($db);

drawHeader($session, 'equipment');
drawEquipmentHero();
drawEquipmentLayout($items);
drawFooter();
