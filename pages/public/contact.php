<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/public/contact.tpl.php');

drawHeader($session, 'public/contact');
drawContactForm($session->getCsrf());
drawFooter();
