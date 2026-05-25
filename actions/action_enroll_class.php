<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/booking.php');
    exit;
}

if (!$session->isLoggedIn()) {
    $session->addMessage('error', 'Please log in to book a class.');
    header('Location: ../pages/login.php');
    exit;
}

if ($session->getRole() !== 'member') {
    $session->addMessage('error', 'Only members can book classes.');
    header('Location: ../pages/booking.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';

$db        = getDatabaseConnection();
$sessionId = (int)($_POST['session_id'] ?? 0);
$memberId  = $session->getUserId();

if ($sessionId <= 0) {
    $session->addMessage('error', 'Invalid class session.');
    header('Location: ../pages/booking.php');
    exit;
}

$stmt = $db->prepare('
    SELECT id, capacity
    FROM class_sessions
    WHERE id = ?
      AND status IN (\'scheduled\', \'ongoing\')
      AND start_time > CURRENT_TIMESTAMP
');
$stmt->execute(array($sessionId));
$classSession = $stmt->fetch();

if (!$classSession) {
    $session->addMessage('error', 'Session not found or no longer available.');
    header('Location: ../pages/booking.php');
    exit;
}

$stmt = $db->prepare('SELECT id, status FROM class_enrollments WHERE class_session_id = ? AND member_id = ?');
$stmt->execute(array($sessionId, $memberId));
$existing = $stmt->fetch();

if ($existing && $existing['status'] !== 'cancelled') {
    $stmt = $db->prepare('UPDATE class_enrollments SET status = \'cancelled\', waitlist_position = NULL WHERE id = ?');
    $stmt->execute(array((int)$existing['id']));
    $session->addMessage('success', 'Booking cancelled.');
} else {
    $stmt = $db->prepare('
        SELECT COUNT(*) FROM class_enrollments
        WHERE class_session_id = ? AND status IN (\'enrolled\', \'waitlist\')
    ');
    $stmt->execute(array($sessionId));
    $count = (int)$stmt->fetchColumn();

    $status   = $count < (int)$classSession['capacity'] ? 'enrolled' : 'waitlist';
    $position = $status === 'waitlist' ? ($count - (int)$classSession['capacity'] + 1) : null;

    if ($existing) {
        $stmt = $db->prepare('UPDATE class_enrollments SET status = ?, waitlist_position = ? WHERE id = ?');
        $stmt->execute(array($status, $position, (int)$existing['id']));
    } else {
        $stmt = $db->prepare('INSERT INTO class_enrollments (member_id, class_session_id, status, waitlist_position) VALUES (?, ?, ?, ?)');
        $stmt->execute(array($memberId, $sessionId, $status, $position));
    }

    $session->addMessage('success', $status === 'enrolled' ? 'Class booked!' : 'Added to waitlist.');
}

header('Location: ../pages/booking.php');
exit;
