<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/core/connection.db.php');
require_once(__DIR__ . '/../database/models/trainer.class.php');

$db = getDatabaseConnection();

$filterSearch    = isset($_GET['search'])    ? trim($_GET['search'])    : '';
$filterSpecialty = isset($_GET['specialty']) ? trim($_GET['specialty']) : '';

$filtered = Trainer::search($db, $filterSearch, $filterSpecialty);

$trainers = array();
foreach ($filtered as $t) {
    $trainers[] = array(
        'id'              => $t->id,
        'name'            => $t->name,
        'photo'           => $t->photo,
        'specializations' => $t->specializations,
    );
}

AjaxResponse::sendJson($trainers);
