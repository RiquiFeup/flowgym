<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/classtype.class.php');
require_once(__DIR__ . '/../../database/models/classsession.class.php');
require_once(__DIR__ . '/../../database/models/room.class.php');
require_once(__DIR__ . '/../../database/models/trainer.class.php');
require_once(__DIR__ . '/../../templates/admin/admin.tpl.php');
require_once(__DIR__ . '/../../templates/admin/classes-management.tpl.php');

$session = new Session();

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    $session->addMessage('error', 'Please log in as an administrator to access this page.');
    header('Location: /pages/auth/login.php');
    exit;
}

$db = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);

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

$selectedClassId = isset($_GET['class_session_id']) && ctype_digit((string)$_GET['class_session_id'])
    ? (int)$_GET['class_session_id']
    : 0;
$selectedRoster = $selectedClassId > 0 ? ClassSession::getRosterForAdmin($db, $selectedClassId) : array();

$csrf = $session->getCsrf();

drawAdminHeader($session, 'classes-management', 'Schedule & Classes Management');

drawClassTypeForm($editingType, $csrf);
drawClassTypeTable($types, $csrf);

drawClassSessionForm($editingSession, $types, $trainers, $rooms, $csrf);
drawClassSessionTable($sessions, $csrf, $selectedClassId);
drawAdminClassRoster($selectedClassId, $selectedRoster);


closeAdminPage();
