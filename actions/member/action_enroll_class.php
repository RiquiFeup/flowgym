<?php

declare(strict_types=1);

require_once __DIR__ . '/../../utils/session.php';
require_once __DIR__ . '/../../utils/ajax.php';
$session = new Session();

requireValidPostRequest($session, '../../pages/member/booking.php');

if (!$session->isLoggedIn()) {
    $session->addMessage('error', 'Please log in to book a class.');
    finishAction($session, '../../pages/auth/login.php');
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
    finishAction($session, '../../pages/member/booking.php');
}

try {
    $status = Enrollment::enroll($db, $session->getUserId(), $sessionId);
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
        $status = 'exists';
    } else {
        $status = 'database_error';
        $errorMessage = 'Database error: ' . $e->getMessage();
    }
}

if (isAjaxRequest()) {
    $spotsLeft = Enrollment::getSpotsLeft($db, $sessionId);
    $used      = Enrollment::getMonthlyEnrolledCount($db, $session->getUserId());
    $ajaxMessages = array(
        'limit_reached' => 'You have reached your monthly class limit.',
        'no_active_plan' => 'You need an active membership plan to book classes.',
        'unavailable' => 'This class is no longer available for booking.',
        'error' => 'Unable to book this class.',
        'exists' => 'Already enrolled or on waitlist for this class.',
        'database_error' => $errorMessage ?? 'A database error occurred.',
    );
    AjaxResponse::send(
        !in_array($status, array('error', 'unavailable', 'no_active_plan', 'limit_reached', 'database_error', 'exists'), true),
        $ajaxMessages[$status] ?? '',
        array(),
        null,
        array('status' => $status, 'spots_left' => $spotsLeft, 'monthly_used' => $used)
    );
}

if ($status === 'enrolled') {
    $session->addMessage('success', 'Class booked!');
} elseif ($status === 'waitlist') {
    $session->addMessage('success', 'Added to waitlist.');
} elseif ($status === 'limit_reached') {
    $session->addMessage('error', 'You have reached your monthly class limit. Upgrade to Premium for unlimited classes.');
} elseif ($status === 'no_active_plan') {
    $session->addMessage('error', 'You need an active membership plan to book classes.');
} elseif ($status === 'unavailable') {
    $session->addMessage('error', 'This class is no longer available for booking.');
} elseif ($status === 'database_error') {
    $session->addMessage('error', $errorMessage ?? 'A database error occurred.');
} else {
    $session->addMessage('info', 'Already enrolled in this class.');
}

$url = '../../pages/member/booking.php?session_id=' . $sessionId;
if ($week !== '') $url .= '&week=' . urlencode($week);
finishAction($session, '' . $url . '');
