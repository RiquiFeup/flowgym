<?php

declare(strict_types=1);

require_once(__DIR__ . '/../utils/session.php');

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
        <link rel="stylesheet" href="../css/style.css">
        <link rel="stylesheet" href="../css/admin.css">
        <?php if ($safeSection !== '' && file_exists(__DIR__ . '/../css/pages/' . $safeSection . '.css')): ?>
            <link rel="stylesheet" href="../css/pages/<?= e($safeSection) ?>.css">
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
                <a href="../pages/home.php" class="admin-sidebar__brand">FlowGym</a>
                <span class="admin-sidebar__role-tag">Admin Panel</span>
            </div>

            <nav class="admin-nav">
                <ul class="admin-nav__list">
                    <li>
                        <a href="../pages/equipment-management.php"
                            class="admin-nav__item <?= e($section === 'equipment-management' ? 'admin-nav__item--active' : '') ?>">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="4" width="16" height="2.5" rx="1.25" fill="currentColor" />
                                <rect x="2" y="8.75" width="16" height="2.5" rx="1.25" fill="currentColor" />
                                <rect x="2" y="13.5" width="10" height="2.5" rx="1.25" fill="currentColor" />
                            </svg>
                            Equipment
                        </a>
                    </li>
                    <li>
                        <a href="../pages/account-management.php"
                            class="admin-nav__item <?= e($section === 'account-management' ? 'admin-nav__item--active' : '') ?>">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="10" cy="7" r="3.5" stroke="currentColor" stroke-width="1.5" />
                                <path d="M3 17c0-3.314 3.134-6 7-6s7 2.686 7 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            Users
                        </a>
                    </li>
                    <li>
                        <a href="../pages/admin-messages.php"
                            class="admin-nav__item <?= e($section === 'admin-messages' ? 'admin-nav__item--active' : '') ?>">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 5a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm2 0v.01L10 11l6-5.99V5H4z" fill="currentColor"/>
                            </svg>
                            Messages
                        </a>
                    </li>
                    <li>
                        <span class="admin-nav__item admin-nav__item--disabled">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="2" width="14" height="16" rx="2" stroke="currentColor" stroke-width="1.5" />
                                <path d="M7 7h6M7 10h6M7 13h3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            Plans
                        </span>
                    </li>
                    <li>
                        <a href="../pages/classes-management.php"
                            class="admin-nav__item <?= e($section === 'classes-management' ? 'admin-nav__item--active' : '') ?>">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="2" y="3" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.5" />
                                <path d="M6 3v2M14 3v2M2 9h16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            Schedule
                        </a>
                    </li>
                    <li>
                        <span class="admin-nav__item admin-nav__item--disabled">
                            <svg class="admin-nav__icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 17V9M7 17V5M11 17V11M15 17V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            Reports
                        </span>
                    </li>
                </ul>
            </nav>

            <footer class="admin-sidebar__footer">
                <?php
                $photo = $session->getPhoto() !== null
                    ? '../assets/' . $session->getPhoto()
                    : '../assets/profile-avatar.png';
                ?>
                <a href="../pages/edit-profile.php" class="admin-sidebar__user">
                    <img src="<?= e($photo) ?>"
                        alt="Profile"
                        class="admin-sidebar__avatar">
                    <span class="admin-sidebar__username"><?= e($session->getName()) ?></span>
                </a>
                <form action="../actions/action_logout.php" method="post">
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
            <a href="../pages/home.php" class="btn small outline dark">← Back to site</a>
        </header>
    <?php
}

function drawAdminMessages(Session $session): void
{
    $messages = $session->getMessages();
    if (empty($messages)) return;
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
