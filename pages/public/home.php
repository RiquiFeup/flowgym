<?php

declare(strict_types=1);
require_once(__DIR__ . '/../../utils/session.php');
$session = new Session();

require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/plan.class.php');
require_once(__DIR__ . '/../../templates/common/common.tpl.php');
require_once(__DIR__ . '/../../templates/public/home.tpl.php');

$db      = getDatabaseConnection();
$plans   = Plan::getHomePlans($db);

drawHeader($session, 'public/home');
drawHero($session->isLoggedIn());
drawAbout();
drawPlans($plans);
drawClasses();
drawFooter();
