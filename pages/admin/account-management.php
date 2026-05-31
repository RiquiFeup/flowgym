<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');
require_once(__DIR__ . '/../../database/core/connection.db.php');
require_once(__DIR__ . '/../../database/models/user.class.php');
require_once(__DIR__ . '/../../database/models/plan.class.php');
require_once(__DIR__ . '/../../templates/admin/admin.tpl.php');
require_once(__DIR__ . '/../../templates/admin/account-management.tpl.php');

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
        header('Location: /pages/admin/account-management.php');
        exit;
    }
}

drawAdminHeader($session, 'account-management', 'Account Management');
drawAccountForm($editing, $plans, $session);
drawAccountsTable($accounts, $session);
closeAdminPage();
