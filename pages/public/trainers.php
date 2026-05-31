<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/trainer.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/public/trainers.tpl.php');

$db = getDatabaseConnection();

$filterSearch    = isset($_GET['search'])    ? trim($_GET['search'])    : '';
$filterSpecialty = isset($_GET['specialty']) ? trim($_GET['specialty']) : '';

$specialties = Trainer::getAllSpecialties($db);
$trainers    = Trainer::search($db, $filterSearch, $filterSpecialty);


drawHeader($session, 'public/trainers');
drawTrainersHero();
drawTrainersFilters($specialties, $filterSearch, $filterSpecialty);
drawTrainersList($trainers);
drawFooter();
