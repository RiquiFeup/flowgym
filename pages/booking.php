<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/booking.tpl.php');

$session = new Session();
$db      = getDatabaseConnection();

$memberId = $session->isLoggedIn() ? $session->getUserId() : null;
$sessions = ClassSession::getUpcomingSessionsWithEnrollment($db, $memberId);

$byDay = array();
foreach ($sessions as $s) {
    $day          = date('Y-m-d', strtotime($s->start_time));
    $byDay[$day][] = $s;
}
ksort($byDay);

$trainers   = array_values(array_unique(array_filter(array_map(fn($s) => $s->trainer_name,   $sessions))));
$categories = array_values(array_unique(array_filter(array_map(fn($s) => $s->category,       $sessions))));
$levels     = array_values(array_unique(array_filter(array_map(fn($s) => $s->difficulty_level, $sessions))));

drawHeader($session, 'booking');
drawBookingHero(count($sessions), count($trainers), $categories);
drawBookingFilters($trainers, $categories, $levels);
drawBookingSchedule($byDay, $session->isLoggedIn(), $session->getRole(), $session->getCsrf());
drawFooter();
