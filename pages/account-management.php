<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');
require_once(__DIR__ . '/../database/connection.db.php');
require_once(__DIR__ . '/../database/user.class.php');
require_once(__DIR__ . '/../database/plan.class.php');
require_once(__DIR__ . '/../templates/admin.tpl.php');
require_once(__DIR__ . '/../templates/account-management.tpl.php');

$session = new Session();
$session->requireAdmin();

$db = getDatabaseConnection();
$accounts = User::getManagedAccounts($db);
$plans = Plan::getAllPlans($db);
$editing = null;

if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $editing = User::getManagedAccount($db, (int)$_GET['edit']);
    if ($editing === null) {
        $session->addMessage('error', 'Account not found.');
        header('Location: ../pages/account-management.php');
        exit;
    }
}

drawAdminHeader($session, 'account-management', 'Account Management');
drawAccountForm($editing, $plans, $session);
drawAccountsTable($accounts, $session);
closeAdminPage();
