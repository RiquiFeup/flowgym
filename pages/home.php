<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/Plan.class.php');
require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/home.tpl.php');

$db      = getDatabaseConnection();
$plans   = Plan::getHomePlans($db);

drawHeader($session, 'home');
drawHero($session->isLoggedIn());
drawAbout();
drawPlans($plans);
drawClasses();
drawFooter();
