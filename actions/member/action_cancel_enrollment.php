<?php

declare(strict_types=1);

require_once __DIR__ . '/../../utils/session.php';
require_once __DIR__ . '/../../utils/ajax.php';
$session = new Session();

requireValidPostRequest($session, '/pages/member/booking.php');

if (!$session->isLoggedIn()) {
    $session->addMessage('error', 'Please log in.');
    finishAction($session, '/pages/auth/login.php');
}

require_once __DIR__ . '/../../database/core/connection.db.php';
require_once __DIR__ . '/../../database/models/classsession.class.php';
require_once __DIR__ . '/../../database/models/enrollment.class.php';

$db        = getDatabaseConnection();
ClassSession::syncAutomaticStatuses($db);
$sessionId = (int)($_POST['session_id'] ?? 0);
$week      = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['week'] ?? '') ? $_POST['week'] : '';

if ($sessionId <= 0) {
    $session->addMessage('error', 'Invalid session.');
    finishAction($session, '/pages/member/booking.php');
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
    $message = match ($result['reason'] ?? null) {
        'class_started' => 'This class has already started and can no longer be cancelled.',
        'not_found' => 'Booking could not be cancelled.',
        default => $result['cancelled'] ? 'Booking cancelled.' : 'Booking could not be cancelled.',
    };
    AjaxResponse::send(
        $result['cancelled'],
        $message,
        array(array('type' => $result['cancelled'] ? 'success' : 'error', 'text' => $message)),
        null,
        array(
            'status' => $result['cancelled'] ? 'cancelled' : ($result['reason'] ?? 'error'),
            'spots_left' => $result['spots_left'],
            'monthly_used' => $used,
            'promoted' => $result['promoted'],
        )
    );
}

if ($result === null) {
    $session->addMessage('error', $errorMessage ?? 'A database error occurred.');
} else {
    $message = match ($result['reason'] ?? null) {
        'class_started' => 'This class has already started and can no longer be cancelled.',
        'not_found' => 'Booking could not be cancelled.',
        default => $result['cancelled'] ? 'Booking cancelled.' : 'Booking could not be cancelled.',
    };
    $session->addMessage($result['cancelled'] ? 'success' : 'error', $message);
}

$url = '/pages/member/booking.php?session_id=' . $sessionId;
if ($week !== '') $url .= '&week=' . urlencode($week);
finishAction($session, '' . $url . '');
