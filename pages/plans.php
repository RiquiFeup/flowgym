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

$plansForCards = $plans;
usort($plansForCards, function (Plan $a, Plan $b) {
    if ($a->access_level !== $b->access_level) {
        return $a->access_level === 'premium' ? -1 : 1;
    }

    return $b->duration_months <=> $a->duration_months;
});

$plansByAccessLevel = [];
foreach ($plans as $plan) {
    $billing = $plan->duration_months >= 12 ? 'yearly' : 'monthly';
    $plansByAccessLevel[$plan->access_level][$billing] = $plan;
}
krsort($plansByAccessLevel);

drawHeader($session, 'plans');
drawPlansHero();
drawPlanCards($plansForCards);
drawCompareTable($plansByAccessLevel);
drawFaq();
drawFooter();
