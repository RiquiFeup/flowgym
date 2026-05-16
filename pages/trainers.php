<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/Trainer.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/trainers.tpl.php');

$db       = getDatabaseConnection();
$trainers = Trainer::getAll($db);

drawHeader($session, 'trainers');
drawTrainersHero();
drawTrainersFilters();
drawTrainersList($trainers);
drawFooter();
