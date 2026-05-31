<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');
require_once(__DIR__ . '/../../database/models/enrollment.class.php');
require_once(__DIR__ . '/../../database/models/personaltraining.class.php');
require_once(__DIR__ . '/../../database/models/review.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/member/booking.tpl.php');

$session = new Session();
$db      = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
PersonalTraining::syncAutomaticStatuses($db);

if (isset($_GET['week']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['week'])) {
    $ts = strtotime($_GET['week']);
} else {
    $ts = time();
}
$dayOfWeek = (int)date('N', $ts);
$mondayTs  = $ts - ($dayOfWeek - 1) * 86400;
$weekStart = date('Y-m-d', $mondayTs);

$days = array();
for ($i = 0; $i < 7; $i++) {
    $days[] = date('Y-m-d', $mondayTs + $i * 86400);
}

$today       = date('Y-m-d');
$todayColIdx = array_search($today, $days);

$filterCoach    = isset($_GET['coach'])    && ctype_digit((string)$_GET['coach'])  ? (int)$_GET['coach']      : 0;
$filterLevel    = isset($_GET['level'])    ? trim($_GET['level'])                  : '';
$filterCategory = isset($_GET['category']) ? trim($_GET['category'])               : '';
$filterSearch   = isset($_GET['search'])   ? trim($_GET['search'])                 : '';

$sessions      = ClassSession::searchWeekSessions($db, $weekStart, $filterCoach, $filterLevel, $filterCategory, $filterSearch);
$filterOptions = ClassSession::getFilterOptions($db, $weekStart);
$weekStats     = ClassSession::getWeekStats($db, $weekStart);


$enrollments      = array();
$ptBookings       = array();
$monthlyLimit     = null;
$monthlyUsed      = 0;
$activePlan       = null;
if ($session->isLoggedIn()) {
    $enrollments = Enrollment::getStatusForWeek($db, $session->getUserId(), $weekStart);
    if ($session->getRole() === 'member') {
        $activePlan   = Enrollment::getActivePlan($db, $session->getUserId());
        $ptBookings   = PersonalTraining::getMemberBookingsForWeek($db, $session->getUserId(), $weekStart);
        $monthlyLimit = Enrollment::getMemberClassLimit($db, $session->getUserId());
        $monthlyUsed  = Enrollment::getMonthlyEnrolledCount($db, $session->getUserId());
    }
}

$selectedSession  = null;
$enrollmentStatus = null;
$existingReview   = null;
$classReviews     = array();
if (isset($_GET['session_id']) && ctype_digit((string)$_GET['session_id'])) {
    $selectedSession = ClassSession::getByIdFull($db, (int)$_GET['session_id']);
    if ($selectedSession !== null) {
        $classReviews = Review::getByClassSession($db, $selectedSession->id);
        if ($session->isLoggedIn()) {
            $enrollmentStatus = Enrollment::getStatusForSession($db, $session->getUserId(), $selectedSession->id);
            if ($enrollmentStatus === 'enrolled' && strtotime($selectedSession->end_time) < time()) {
                $existingReview = Review::getByMemberAndSession($db, $session->getUserId(), $selectedSession->id);
            }
        }
    }
}

$grid = ClassSession::buildWeeklyGrid($sessions, $days);

$dayNames = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
$prevWeek = date('Y-m-d', $mondayTs - 7 * 86400);
$nextWeek = date('Y-m-d', $mondayTs + 7 * 86400);

drawHeader($session, 'member/booking', ['member/booking-responsive'], 'booking-page');
drawBookingHero($weekStats);
drawBookingSchedule(
    $days, $dayNames, $todayColIdx, $grid,
    $enrollments, $selectedSession, $enrollmentStatus,
    $filterOptions, $filterCoach, $filterLevel, $filterCategory, $filterSearch,
    $weekStart, $prevWeek, $nextWeek,
    $session->isLoggedIn(), $session->getRole(), $session->getCsrf(),
    $ptBookings, $existingReview, $monthlyLimit, $monthlyUsed, $classReviews, $activePlan
);
drawFooter();
