<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../utils/ajax.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');
require_once(__DIR__ . '/../database/enrollment.class.php');

$session = new Session();

$session->requireAdmin();
$fail = static function (Session $session, string $message): void {
    if (isAjaxRequest()) {
        AjaxResponse::send(false, $message, array(array('type' => 'error', 'text' => $message)));
    }
    $session->addMessage('error', $message);
    handleAjaxRedirect($session);
    header('Location: ../pages/classes-management.php');
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $fail($session, 'Invalid request.');
}

$id            = isset($_POST['id']) ? (int)$_POST['id'] : null;
$class_type_id = (int)($_POST['class_type_id'] ?? 0);
$trainer_id    = (int)($_POST['trainer_id'] ?? 0);
$room_id       = (int)($_POST['room_id'] ?? 0);
$start_time    = trim($_POST['start_time'] ?? '');
$end_time      = trim($_POST['end_time'] ?? '');
$capacity      = (int)($_POST['capacity'] ?? 0);
$status        = trim($_POST['status'] ?? 'scheduled');

if ($class_type_id <= 0 || $trainer_id <= 0 || $room_id <= 0 || $start_time === '' || $end_time === '' || $capacity <= 0) {
    $fail($session, 'Invalid input data.');
}

if (strtotime($end_time) <= strtotime($start_time)) {
    $fail($session, 'End time must be after start time.');
}

try {
    $db = getDatabaseConnection();
    $stmt = $db->prepare('SELECT default_duration_minutes FROM class_types WHERE id = ?');
    $stmt->execute(array($class_type_id));
    $expectedDuration = $stmt->fetchColumn();
    if ($expectedDuration === false) {
        $fail($session, 'Selected class type does not exist.');
    }

    $startTs = strtotime($start_time);
    $endTs   = strtotime($end_time);
    $actualDuration = (int)(($endTs - $startTs) / 60);
    if ($actualDuration !== (int)$expectedDuration) {
        $fail($session, 'Session duration must match the class duration of ' . (int)$expectedDuration . ' minutes.');
    }

    $startHour = (int)date('H', $startTs) * 60 + (int)date('i', $startTs);
    $endHour   = (int)date('H', $endTs)   * 60 + (int)date('i', $endTs);
    if (date('Y-m-d', $startTs) !== date('Y-m-d', $endTs) || $startHour < 7 * 60 || $endHour > 22 * 60) {
        $fail($session, 'Sessions must be scheduled inside gym hours: 07:00 to 22:00.');
    }

    if ($id) {
        ClassSession::updateClassSession($db, $id, $class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status);
        if ($status === 'scheduled') {
            Enrollment::promoteWaitlist($db, $id);
        }
        $msg = 'Class session updated successfully.';
    } else {
        ClassSession::insertClassSession($db, $class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status);
        $msg = 'New class session scheduled.';
    }
    $session->addMessage('success', $msg);
    if (isAjaxRequest()) AjaxResponse::send(true, $msg);
} catch (PDOException $e) {
    $fail($session, 'Database error: ' . $e->getMessage());
}

header('Location: ../pages/classes-management.php');
exit;
