<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/User.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/edit-profile.tpl.php');

if (!$session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

$db = getDatabaseConnection();
$profile = User::getProfile($db, $session->getUserId());

if ($profile === null) {
    header('Location: ../pages/home.php');
    exit;
}

drawHeader($session, 'edit-profile');
drawEditProfile($profile, $session);
drawFooter();
