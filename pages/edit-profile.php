<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/edit-profile.tpl.php');

if (!$session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

$db = getDatabaseConnection();
$profile = User::getProfile($db, $session->getUserId());
$trainer = $session->getRole() === 'trainer' ? Trainer::getById($db, $session->getUserId()) : null;

if ($profile === null) {
    header('Location: ../pages/home.php');
    exit;
}

drawHeader($session, 'edit-profile');
drawEditProfile($profile, $trainer, $session);
drawFooter();
