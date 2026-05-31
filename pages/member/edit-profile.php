<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');
require_once(__DIR__ . '/../../database/models/trainer.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/member/edit-profile.tpl.php');

if (!$session->isLoggedIn()) {
    header('Location: /pages/public/home.php');
    exit;
}

$db = getDatabaseConnection();
$profile = User::getProfile($db, $session->getUserId());
$trainer = $session->getRole() === 'trainer' ? Trainer::getById($db, $session->getUserId()) : null;

if ($profile === null) {
    header('Location: /pages/public/home.php');
    exit;
}

drawHeader($session, 'member/edit-profile');
drawEditProfile($profile, $trainer, $session);
drawFooter();
