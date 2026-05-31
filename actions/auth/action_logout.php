<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../utils/ajax.php');
$session = new Session();

requireValidPostRequest($session, '../../pages/public/home.php');

$session->logout();
$session->addMessage('success', 'You have been logged out.');

finishAction($session, '../../pages/auth/login.php');
