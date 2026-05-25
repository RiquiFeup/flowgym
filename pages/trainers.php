<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/trainers.tpl.php');

$db = getDatabaseConnection();

$filterSearch    = isset($_GET['search'])    ? trim($_GET['search'])    : '';
$filterSpecialty = isset($_GET['specialty']) ? trim($_GET['specialty']) : '';

$allTrainers = Trainer::getAll($db);


$specialties = array();
foreach ($allTrainers as $t) {
    if (!empty($t->specializations)) {
        foreach (explode(',', $t->specializations) as $spec) {
            $spec = trim($spec);
            if ($spec !== '' && !in_array($spec, $specialties, true)) {
                $specialties[] = $spec;
            }
        }
    }
}
sort($specialties);

$trainers = array();
foreach ($allTrainers as $t) {
    if ($filterSearch !== '') {
        if (stripos($t->name ?? '', $filterSearch) === false) continue;
    }
    if ($filterSpecialty !== '' && $filterSpecialty !== 'all') {
        $specs = array_map('trim', explode(',', $t->specializations ?? ''));
        if (!in_array($filterSpecialty, $specs, true)) continue;
    }
    $trainers[] = $t;
}

drawHeader($session, 'trainers');
drawTrainersHero();
drawTrainersFilters($specialties, $filterSearch, $filterSpecialty);
drawTrainersList($trainers);
drawFooter();
