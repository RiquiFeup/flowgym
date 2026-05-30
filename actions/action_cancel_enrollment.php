<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../utils/ajax.php';
$session = new Session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    if (isAjaxRequest()) AjaxResponse::error(403, 'Invalid request');
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/booking.php');
    exit;
}

if (!$session->isLoggedIn()) {
    if (isAjaxRequest()) AjaxResponse::error(403, 'Please log in');
    $session->addMessage('error', 'Please log in.');
    header('Location: ../pages/login.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/classsession.class.php';
require_once __DIR__ . '/../database/enrollment.class.php';

$db        = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
$sessionId = (int)($_POST['session_id'] ?? 0);
$week      = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['week'] ?? '') ? $_POST['week'] : '';

if ($sessionId <= 0) {
    if (isAjaxRequest()) AjaxResponse::error(400, 'Invalid session');
    $session->addMessage('error', 'Invalid session.');
    header('Location: ../pages/booking.php');
    exit;
}

Enrollment::cancel($db, $session->getUserId(), $sessionId);

if (isAjaxRequest()) {
    $spotsLeft = Enrollment::getSpotsLeft($db, $sessionId);
    $used      = Enrollment::getMonthlyEnrolledCount($db, $session->getUserId());
    AjaxResponse::send(
        true,
        '',
        array(),
        null,
        array('status' => 'cancelled', 'spots_left' => $spotsLeft, 'monthly_used' => $used)
    );
}

$session->addMessage('success', 'Booking cancelled.');

$params = array('session_id' => $sessionId);
if ($week !== '') $params['week'] = $week;
header('Location: ../pages/booking.php?' . http_build_query($params));
exit;
