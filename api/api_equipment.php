<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/ajax.php';
require_once __DIR__ . '/../database/core/connection.db.php';
require_once __DIR__ . '/../database/models/equipment.class.php';

$search = trim($_GET['search'] ?? '');
$type   = trim($_GET['type']   ?? '');
$status = trim($_GET['status'] ?? '');

$db    = getDatabaseConnection();
$items = Equipment::search($db, $search, $type, $status);

AjaxResponse::sendJson($items);
