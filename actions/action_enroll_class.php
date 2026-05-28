<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
$session = new Session();

$isAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) {
    if ($isAjax) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Invalid request'));
        exit;
    }
    $session->addMessage('error', 'Invalid request.');
    header('Location: ../pages/booking.php');
    exit;
}

if (!$session->isLoggedIn()) {
    if ($isAjax) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Please log in'));
        exit;
    }
    $session->addMessage('error', 'Please log in to book a class.');
    header('Location: ../pages/login.php');
    exit;
}

require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/enrollment.class.php';

$db        = getDatabaseConnection();
$sessionId = (int)($_POST['session_id'] ?? 0);
$week      = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['week'] ?? '') ? $_POST['week'] : '';

if ($sessionId <= 0) {
    if ($isAjax) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'error' => 'Invalid session'));
        exit;
    }
    $session->addMessage('error', 'Invalid session.');
    header('Location: ../pages/booking.php');
    exit;
}

$status = Enrollment::enroll($db, $session->getUserId(), $sessionId);

if ($isAjax) {
    header('Content-Type: application/json');
    $spotsStmt = $db->prepare('
        SELECT cs.capacity - (SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = cs.id AND status = \'enrolled\') AS spots_left
        FROM class_sessions cs WHERE cs.id = ?
    ');
    $spotsStmt->execute(array($sessionId));
    $spotsRow  = $spotsStmt->fetch();
    $spotsLeft = $spotsRow ? max(0, (int)$spotsRow['spots_left']) : 0;
    $used      = Enrollment::getMonthlyEnrolledCount($db, $session->getUserId());
    echo json_encode(array(
        'success'      => $status !== 'error',
        'status'       => $status,
        'spots_left'   => $spotsLeft,
        'monthly_used' => $used,
    ));
    exit;
}

if ($status === 'enrolled') {
    $session->addMessage('success', 'Class booked!');
} elseif ($status === 'waitlist') {
    $session->addMessage('success', 'Added to waitlist.');
} elseif ($status === 'limit_reached') {
    $session->addMessage('error', 'You have reached your monthly class limit. Upgrade to Premium for unlimited classes.');
} else {
    $session->addMessage('info', 'Already enrolled in this class.');
}

$params = array('session_id' => $sessionId);
if ($week !== '') $params['week'] = $week;
header('Location: ../pages/booking.php?' . http_build_query($params));
exit;
