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

try {
    $result = Enrollment::cancel($db, $session->getUserId(), $sessionId);
} catch (PDOException $e) {
    $result = null;
    $errorMessage = 'Database error: ' . $e->getMessage();
}

if (isAjaxRequest()) {
    $used      = Enrollment::getMonthlyEnrolledCount($db, $session->getUserId());
    if ($result === null) {
        AjaxResponse::error(500, $errorMessage ?? 'A database error occurred.');
    }
    AjaxResponse::send(
        $result['cancelled'],
        '',
        array(),
        null,
        array(
            'status' => 'cancelled',
            'spots_left' => $result['spots_left'],
            'monthly_used' => $used,
            'promoted' => $result['promoted'],
        )
    );
}

if ($result === null) {
    $session->addMessage('error', $errorMessage ?? 'A database error occurred.');
} else {
    $session->addMessage($result['cancelled'] ? 'success' : 'error', $result['cancelled'] ? 'Booking cancelled.' : 'Booking could not be cancelled.');
}

$params = array('session_id' => $sessionId);
if ($week !== '') $params['week'] = $week;
header('Location: ../pages/booking.php?' . http_build_query($params));
exit;
