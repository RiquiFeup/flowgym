<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/profile.tpl.php');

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

$classBookings = User::getUpcomingClassBookings($db, $session->getUserId());
$trainingBookings = User::getTrainingBookings($db, $session->getUserId());

drawHeader($session, 'profile');
drawUserProfile($profile, $classBookings, $trainingBookings, $session->getCsrf());
drawFooter();
