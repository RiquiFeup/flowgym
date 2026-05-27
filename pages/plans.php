<?php

declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
require_once __DIR__ . '/../database/connection.db.php';
require_once __DIR__ . '/../database/plan.class.php';
require_once __DIR__ . '/../templates/common.tpl.php';
require_once __DIR__ . '/../templates/plans.tpl.php';

$session = new Session();

$db    = getDatabaseConnection();
$plans = Plan::getAllPlans($db);

$normalPlan  = null;
$premiumPlan = null;
foreach ($plans as $plan) {
    if ($plan->access_level === 'basic')   $normalPlan  = $plan;
    if ($plan->access_level === 'premium') $premiumPlan = $plan;
}

drawHeader($session, 'plans');
drawPlansHero();
drawPlanCards($normalPlan, $premiumPlan);
drawCompareTable($normalPlan, $premiumPlan);
drawFaq();
drawFooter();
