<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

if ($session->isLoggedIn()) {
    header('Location: ../pages/home.php');
    exit;
}

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/auth.tpl.php');

drawHeader($session, 'auth');
drawLoginForm($session);
drawFooter();
