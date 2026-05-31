<?php

declare(strict_types=1);

require_once __DIR__ . '/../../utils/session.php';
require_once __DIR__ . '/../../utils/ajax.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    AjaxResponse::error(405, 'Method not allowed');
}

if (!$session->isLoggedIn() || $session->getRole() !== 'member') {
    AjaxResponse::error(403, 'Access denied');
}

if (!$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    AjaxResponse::error(403, 'Invalid CSRF token');
}

require_once __DIR__ . '/../../database/core/connection.db.php';
require_once __DIR__ . '/../../database/models/classsession.class.php';
require_once __DIR__ . '/../../database/models/enrollment.class.php';
require_once __DIR__ . '/../../database/models/review.class.php';

$sessionId = isset($_POST['session_id']) && ctype_digit((string)$_POST['session_id']) ? (int)$_POST['session_id'] : 0;
$rating    = isset($_POST['rating'])     && ctype_digit((string)$_POST['rating'])     ? (int)$_POST['rating']     : 0;
$comment   = trim((string)($_POST['comment'] ?? '')) ?: null;

if ($sessionId <= 0 || $rating < 1 || $rating > 5) {
    AjaxResponse::error(400, 'Invalid input');
}

$db           = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
$classSession = ClassSession::getByIdFull($db, $sessionId);

if ($classSession === null || strtotime($classSession->end_time) > time()) {
    AjaxResponse::error(400, 'Session not available for review');
}

$memberId   = $session->getUserId();
$enrollment = Enrollment::getStatusForSession($db, $memberId, $sessionId);
if ($enrollment !== 'enrolled') {
    AjaxResponse::error(403, 'You were not enrolled in this session');
}

Review::save($db, $memberId, $sessionId, $rating, $comment);
AjaxResponse::send(true, '', array(), null, array('rating' => $rating, 'comment' => $comment));
