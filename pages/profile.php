<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/classsession.class.php');
require_once(__DIR__ . '/../database/personaltraining.class.php');
require_once(__DIR__ . '/../database/userclassbooking.class.php');
require_once(__DIR__ . '/../database/usertrainingbooking.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/profile.tpl.php');

if (!$session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$profile = User::getProfile($db, $session->getUserId());

if ($profile === null) {
    header('Location: ../pages/home.php');
    exit;
}

$classBookings = UserClassBooking::getUpcomingForMember($db, $session->getUserId());
$trainingBookings = UserTrainingBooking::getRecentForMember($db, $session->getUserId());

drawHeader($session, 'profile');
drawUserProfile($profile, $classBookings, $trainingBookings, $session->getCsrf());
drawFooter();
