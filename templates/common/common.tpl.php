<?php

declare(strict_types=1);

require_once(__DIR__ . '/../../utils/session.php');

function drawHeader(Session $session, string $page = '', array $extraCss = array(), string $mainClass = ''): void
{
    $safePage    = preg_match('#^[a-z0-9_/-]+$#', $page)      ? $page      : '';
    $safeMain    = preg_match('#^[a-z0-9_-]+$#', $mainClass) ? $mainClass : '';
    $safeExtraCss = array_filter($extraCss, fn($c) => preg_match('#^[a-z0-9_/-]+$#', $c));
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="FlowGym - book classes, meet trainers, find your plan.">
        <title>FlowGym</title>
        <link rel="stylesheet" href="../../css/style.css">
        <?php if ($safePage !== '' && file_exists(__DIR__ . '/../../css/' . $safePage . '.css')) { ?>
            <link rel="stylesheet" href="../../css/<?= e($safePage) ?>.css">
        <?php } ?>
        <?php if ($safePage !== '' && file_exists(__DIR__ . '/../../css/' . $safePage . '-responsive.css')) { ?>
            <link rel="stylesheet" href="../../css/<?= e($safePage) ?>-responsive.css">
        <?php } ?>
        <?php foreach ($safeExtraCss as $extra) {
            if (file_exists(__DIR__ . '/../../css/' . $extra . '.css')) { ?>
                <link rel="stylesheet" href="../../css/<?= e($extra) ?>.css">
        <?php } } ?>
        <?php if ($safePage !== '' && file_exists(__DIR__ . '/../../js/' . $safePage . '.js')) { ?>
            <script type="module" src="../../js/<?= e($safePage) ?>.js?v=<?= e(filemtime(__DIR__ . '/../../js/' . $safePage . '.js')) ?>"></script>
        <?php } ?>
    </head>

    <body>
        <header class="header">
            <nav class="navbar">
                <input type="checkbox" id="nav-toggle" class="nav-toggle__input">
                <a href="../../pages/public/home.php" class="logo">FlowGym</a>
                <label for="nav-toggle" class="nav-toggle__btn">
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                </label>

                <ul class="nav-list">
                    <li><a href="../../pages/public/home.php">Home</a></li>
                    <li><a href="../../pages/member/booking.php">Booking</a></li>
                    <li><a href="../../pages/public/equipment.php">Equipment</a></li>
                    <li><a href="../../pages/public/trainers.php">Trainers</a></li>
                    <li><a href="../../pages/public/plans.php">Plans</a></li>
                    <li><a href="../../pages/public/contact.php">Contact</a></li>
                </ul>

                <?php
                if ($session->isLoggedIn()) {
                    drawUserProfileButton($session);
                } else {
                    drawJoinButton();
                }
                ?>
            </nav>
        </header>

        <aside id="messages">
            <?php foreach ($session->getMessages() as $message) { ?>
                <article class="message message--<?= e($message['type']) ?>">
                    <?= e($message['text']) ?>
                </article>
            <?php } ?>
        </aside>

        <main id="main-content"<?= $safeMain !== '' ? ' class="' . e($safeMain) . '"' : '' ?>>
        <?php
}

function drawFooter(): void
{
        ?>
        </main>

        <footer class="footer" id="contact">
            <div class="footer-inner">
                <section class="footer-brand">
                    <a href="../../pages/public/home.php" class="logo logo--light">FlowGym</a>
                    <p class="footer-tagline">Move Better. Live Better.</p>
                </section>

                <nav>
                    <ul class="footer-nav">
                        <li><a href="../../pages/member/booking.php">Booking</a></li>
                        <li><a href="../../pages/public/trainers.php">Trainers</a></li>
                        <li><a href="../../pages/public/plans.php">Plans</a></li>
                    </ul>
                </nav>

                <address>
                    <a href="mailto:flow@flowgym.com">flow@flowgym.com</a>
                    <a href="tel:+351910000000">+351 910 000 000</a>
                    Rua do Porto, 123 - Porto, Portugal
                </address>
            </div>

            <p>&copy; 2026 FlowGym. All rights reserved.</p>
        </footer>
    </body>

    </html>
<?php
}

function drawJoinButton(): void
{
?>
    <a href="../../pages/auth/register.php" class="btn secondary nav-cta">Join Now</a>
<?php
}

function drawUserProfileButton(Session $session): void
{
    $photoFile = $session->getPhoto();
    $photo = ($photoFile !== null && file_exists(__DIR__ . '/../../assets/' . $photoFile))
        ? '../../assets/' . $photoFile
        : '../../assets/profile-avatar.png';
    if ($session->getRole() === 'admin') {
        $profileHref = '../../pages/admin/account-management.php';
    } elseif ($session->getRole() === 'trainer') {
        $profileHref = '../../pages/trainer/trainer_profile.php?id=' . $session->getUserId();
    } else {
        $profileHref = '../../pages/member/profile.php';
    }
?>
    <a href="<?= e($profileHref) ?>" class="avatar avatar--sm nav-profile-avatar">
        <img src="<?= e($photo) ?>" alt="Profile">
    </a>
<?php
}
