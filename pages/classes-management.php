<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classtype.class.php');
require_once(__DIR__ . '/../database/classsession.class.php');
require_once(__DIR__ . '/../database/room.class.php');
require_once(__DIR__ . '/../database/trainer.class.php');
require_once(__DIR__ . '/../templates/admin.tpl.php');
require_once(__DIR__ . '/../templates/classes-management.tpl.php');

$session = new Session();

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    $session->addMessage('error', 'Please log in as an administrator to access this page.');
    header('Location: ../pages/login.php');
    exit;
}

$db = getDatabaseConnection();

$types    = ClassType::getAllClassTypes($db);
$sessions = ClassSession::getAllClassSessions($db);
$trainers = Trainer::getAll($db);
$rooms    = Room::getAll($db);

$editingType = null;
if (isset($_GET['edit_type']) && is_numeric($_GET['edit_type'])) {
    $editingType = ClassType::getClassType($db, (int)$_GET['edit_type']);
}

$editingSession = null;
if (isset($_GET['edit_session']) && is_numeric($_GET['edit_session'])) {
    $editingSession = ClassSession::getClassSession($db, (int)$_GET['edit_session']);
}

$scheduleByDay = [];
foreach ($sessions as $classSession) {
    $date = date('Y-m-d', strtotime($classSession->start_time));
    $scheduleByDay[$date][] = $classSession;
}
ksort($scheduleByDay);

$csrf = $session->getCsrf();

drawAdminHeader($session, 'classes-management', 'Schedule & Classes Management');

drawClassTypeForm($editingType, $csrf);
drawClassTypeTable($types, $csrf);

drawClassSessionForm($editingSession, $types, $trainers, $rooms, $csrf);
drawClassSessionTable($sessions, $csrf);

drawClassSchedule($scheduleByDay);

drawAdminFooter();
