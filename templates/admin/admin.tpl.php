<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');

function drawAdminHead(string $section = '', string $pageTitle = 'Admin'): void
{
    $safeSection = preg_match('/^[a-z0-9_-]+$/', $section) ? $section : '';
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="FlowGym Admin Panel">
        <title><?= e($pageTitle) ?> · FlowGym Admin</title>
        <link rel="stylesheet" href="../../css/style.css">
        <link rel="stylesheet" href="../../css/admin/admin.css">
        <?php if (file_exists(__DIR__ . '/../../css/admin/admin-responsive.css')): ?>
            <link rel="stylesheet" href="../../css/admin/admin-responsive.css">
        <?php endif; ?>
        <?php if ($safeSection !== '' && file_exists(__DIR__ . '/../../css/admin/' . $safeSection . '.css')): ?>
            <link rel="stylesheet" href="../../css/admin/<?= e($safeSection) ?>.css">
        <?php endif; ?>
        <?php if ($safeSection !== '' && file_exists(__DIR__ . '/../../css/admin/' . $safeSection . '-responsive.css')): ?>
            <link rel="stylesheet" href="../../css/admin/<?= e($safeSection) ?>-responsive.css">
        <?php endif; ?>
        <?php if ($safeSection !== '' && file_exists(__DIR__ . '/../../js/admin/' . $safeSection . '.js')): ?>
            <script type="module" src="../../js/admin/<?= e($safeSection) ?>.js?v=<?= e(filemtime(__DIR__ . '/../../js/admin/' . $safeSection . '.js')) ?>"></script>
        <?php endif; ?>
    </head>

    <body class="admin-body">
    <?php
}

function drawAdminSidebar(Session $session, string $section = ''): void
{
    ?>
        <aside class="admin-sidebar">
            <div class="admin-sidebar__top">
                <a href="../../pages/public/home.php" class="admin-sidebar__brand">FlowGym</a>
                <span class="admin-sidebar__role-tag">Admin Panel</span>
            </div>

            <nav class="admin-nav">
                <ul class="admin-nav__list">
                    <li>
                        <a href="../../pages/admin/equipment-management.php"
                            class="admin-nav__item <?= e($section === 'equipment-management' ? 'admin-nav__item--active' : '') ?>">
                            <?= file_get_contents(__DIR__ . '/../../assets/icon-equipment.svg') ?>
                            Equipment
                        </a>
                    </li>
                    <li>
                        <a href="../../pages/admin/account-management.php"
                            class="admin-nav__item <?= e($section === 'account-management' ? 'admin-nav__item--active' : '') ?>">
                            <?= file_get_contents(__DIR__ . '/../../assets/icon-users.svg') ?>
                            Users
                        </a>
                    </li>
                    <li>
                        <a href="../../pages/admin/admin-messages.php"
                            class="admin-nav__item <?= e($section === 'admin-messages' ? 'admin-nav__item--active' : '') ?>">
                            <?= file_get_contents(__DIR__ . '/../../assets/icon-messages.svg') ?>
                            Messages
                        </a>
                    </li>
                    <li>
                        <a href="../../pages/admin/classes-management.php"
                            class="admin-nav__item <?= e($section === 'classes-management' ? 'admin-nav__item--active' : '') ?>">
                            <?= file_get_contents(__DIR__ . '/../../assets/icon-schedule.svg') ?>
                            Schedule
                        </a>
                    </li>
                </ul>
            </nav>

            <footer class="admin-sidebar__footer">
                <?php
                $photoFile = $session->getPhoto();
                $photo = ($photoFile !== null && file_exists(__DIR__ . '/../../assets/' . $photoFile))
                    ? '../../assets/' . $photoFile
                    : '../../assets/profile-avatar.png';
                ?>
                <a href="../../pages/member/edit-profile.php" class="admin-sidebar__user">
                    <img src="<?= e($photo) ?>"
                        alt="Profile"
                        class="admin-sidebar__avatar">
                    <span class="admin-sidebar__username"><?= e($session->getName()) ?></span>
                </a>
                <form action="../../actions/auth/action_logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                    <button type="submit" class="btn secondary">Logout</button>
                </form>
            </footer>
        </aside>
    <?php
}

function drawAdminTopbar(string $pageTitle = 'Admin'): void
{
    ?>
        <header class="admin-topbar">
            <h1 class="admin-topbar__title"><?= e($pageTitle) ?></h1>
            <a href="../../pages/public/home.php" class="btn small outline dark">← Back to site</a>
        </header>
    <?php
}

function drawAdminMessages(Session $session): void
{
    $messages = $session->getMessages();
    ?>
        <section class="admin-messages">
            <?php foreach ($messages as $message): ?>
                <article class="message message--<?= e($message['type']) ?>">
                    <?= e($message['text']) ?>
                </article>
            <?php endforeach; ?>
        </section>
    <?php
}

function drawAdminHeader(Session $session, string $section = '', string $pageTitle = 'Admin'): void
{
    drawAdminHead($section, $pageTitle);
    ?>
        <div class="admin-shell">
            <?php drawAdminSidebar($session, $section); ?>
            <div class="admin-main">
                <?php drawAdminTopbar($pageTitle); ?>
                <?php drawAdminMessages($session); ?>
                <main class="admin-content">
                <?php
            }

            function closeAdminPage(): void
            {
                ?>
                </main>
            </div>
        </div>
    </body>

    </html>
<?php
            }
