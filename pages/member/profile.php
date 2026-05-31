<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');
require_once(__DIR__ . '/../../database/models/userclassbooking.class.php');
require_once(__DIR__ . '/../../database/models/usertrainingbooking.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/member/profile.tpl.php');

if (!$session->isLoggedIn()) {
    header('Location: /pages/public/home.php');
    exit;
}

$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

$profile = User::getProfile($db, $session->getUserId());

if ($profile === null) {
    header('Location: /pages/public/home.php');
    exit;
}

$classBookings = UserClassBooking::getUpcomingForMember($db, $session->getUserId());
$trainingBookings = UserTrainingBooking::getRecentForMember($db, $session->getUserId());

drawHeader($session, 'member/profile');
drawUserProfile($profile, $classBookings, $trainingBookings, $session->getCsrf());
drawFooter();
