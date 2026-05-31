<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/equipment.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/public/equipment.tpl.php');

$db    = getDatabaseConnection();
$items = Equipment::getAllWithRooms($db);

drawHeader($session, 'public/equipment');
drawEquipmentHero();
drawEquipmentLayout($items);
drawFooter();
