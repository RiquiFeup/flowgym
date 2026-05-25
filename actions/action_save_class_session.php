<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/classsession.class.php');

$session = new Session();

if (!$session->isLoggedIn() || $session->getRole() !== 'admin') {
    $session->addMessage('error', 'You do not have permission to perform this action.');
    header('Location: ../pages/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/classes-management.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : null;
$class_type_id = (int)($_POST['class_type_id'] ?? 0);
$trainer_id = (int)($_POST['trainer_id'] ?? 0);
$room_id = (int)($_POST['room_id'] ?? 0);
$start_time = trim($_POST['start_time'] ?? '');
$end_time = trim($_POST['end_time'] ?? '');
$capacity = (int)($_POST['capacity'] ?? 0);
$status = trim($_POST['status'] ?? 'scheduled');

if ($class_type_id <= 0 || $trainer_id <= 0 || $room_id <= 0 || $start_time === '' || $end_time === '' || $capacity <= 0) {
    $session->addMessage('error', 'Invalid input data.');
    header('Location: ../pages/classes-management.php');
    exit;
}

if (strtotime($end_time) <= strtotime($start_time)) {
    $session->addMessage('error', 'End time must be after start time.');
    header('Location: ../pages/classes-management.php');
    exit;
}

try {
    $db = getDatabaseConnection();
    if ($id) {
        ClassSession::updateClassSession($db, $id, $class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status);
        $session->addMessage('success', 'Class session updated successfully.');
    } else {
        ClassSession::insertClassSession($db, $class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status);
        $session->addMessage('success', 'New class session scheduled.');
    }
} catch (PDOException $e) {
    $session->addMessage('error', 'Database error: ' . $e->getMessage());
}

header('Location: ../pages/classes-management.php');
exit;
