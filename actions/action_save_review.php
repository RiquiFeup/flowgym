<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
$session = new Session();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array('success' => false, 'error' => 'Method not allowed'));
    exit;
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(array('success' => false, 'error' => 'Invalid CSRF token'));
    exit;
}

if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
    http_response_code(403);
    echo json_encode(array('success' => false, 'error' => 'Access denied'));
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/classsession.class.php';
require_once __DIR__ . '/../database/enrollment.class.php';
require_once __DIR__ . '/../database/review.class.php';

$sessionId = isset($_POST['session_id']) && ctype_digit((string)$_POST['session_id']) ? (int)$_POST['session_id'] : 0;
$rating    = isset($_POST['rating'])     && ctype_digit((string)$_POST['rating'])     ? (int)$_POST['rating']     : 0;
$comment   = trim((string)($_POST['comment'] ?? '')) ?: null;

if ($sessionId <= 0 || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'error' => 'Invalid input'));
    exit;
}

$db           = getDatabaseConnection();
$classSession = ClassSession::getByIdFull($db, $sessionId);

if ($classSession === null || strtotime($classSession->end_time) > time()) {
    http_response_code(400);
    echo json_encode(array('success' => false, 'error' => 'Session not available for review'));
    exit;
}

$memberId   = $session->getUserId();
$enrollment = Enrollment::getStatusForSession($db, $memberId, $sessionId);
if ($enrollment !== 'enrolled') {
    http_response_code(403);
    echo json_encode(array('success' => false, 'error' => 'You were not enrolled in this session'));
    exit;
}

Review::save($db, $memberId, $sessionId, $rating, $comment);
echo json_encode(array('success' => true, 'rating' => $rating, 'comment' => $comment));
