<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');

function drawHeader(Session $session, string $page = '')
{ ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="description" content="FlowGym — book classes, meet trainers, find your plan." />
        <title>FlowGym</title>
        <link rel="stylesheet" href="../css/style.css" />
        <?php if ($page !== '' && file_exists(__DIR__ . '/../css/pages/' . $page . '.css')) { ?>
            <link rel="stylesheet" href="../css/pages/<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>.css" />
        <?php } ?>
        <?php if ($page !== '' && file_exists(__DIR__ . '/../css/pages/' . $page . '-responsive.css')) { ?>
            <link rel="stylesheet" href="../css/pages/<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>-responsive.css" />
        <?php } ?>
        <script src="../js/main.js" defer></script>
        <title>FlowGym</title>
        <link rel="stylesheet" href="../css/style.css" />
        <link rel="stylesheet" href="../css/pages/<?= $page ?>.css" />
    </head>

    <body>
        <header class="header">
            <nav class="navbar">
                <input type="checkbox" id="nav-toggle" class="nav-toggle__input">
                <a href="../pages/home.php" class="logo">FlowGym</a>
                <label for="nav-toggle" class="nav-toggle__btn" aria-label="Toggle navigation">
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                    <span class="nav-toggle__bar"></span>
                </label>

                <ul class="nav-list">
                    <li><a href="../pages/home.php">Home</a></li>
                    <li><a href="../pages/equipment.php">Equipment</a></li>
                    <li><a href="../pages/booking.html">Booking</a></li>
                    <li><a href="../pages/trainers.php">Trainers</a></li>
                    <li><a href="../pages/plans.php">Plans</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <?php if ($session->isLoggedIn()) { ?>
                        <li><a href="../pages/edit-profile.php"><?= htmlspecialchars($session->getName(), ENT_QUOTES, 'UTF-8') ?></a></li>
                    <?php } ?>
                </ul>

                <?php
                if ($session->isLoggedIn())
                    drawUserProfileButton($session);
                else
                    drawJoinButton();
                ?>
            </nav>
        </header>

        <section id="messages">
            <?php foreach ($session->getMessages() as $message) { ?>
                <article class="message message--<?= htmlspecialchars($message['type'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($message['text'], ENT_QUOTES, 'UTF-8') ?>
                </article>
            <?php } ?>
        </section>

        <main id="main-content">
        <?php } ?>

        <?php function drawFooter()
        { ?>
        </main>

        <footer class="footer" id="contact">
            <div class="footer-inner">
                <div class="footer-brand">
                    <a href="../pages/home.php" class="logo logo--light">FlowGym</a>
                    <p class="footer-tagline">Move Better. Live Better.</p>
                </div>

                <nav>
                    <ul class="footer-nav">
                        <li><a href="../pages/booking.html">Booking</a></li>
                        <li><a href="../pages/trainers.php">Trainers</a></li>
                        <li><a href="../pages/plans.php">Plans</a></li>
                        <li><a href="../pages/equipment.php">Equipment</a></li>
                    </ul>
                </nav>

                <address>
                    <a href="mailto:flow@flowgym.com">flow@flowgym.com</a>
                    <a href="tel:+351910000000">+351 910 000 000</a>
                    Rua do Porto, 123 — Porto, Portugal
                </address>
            </div>

            <p>&copy; 2026 FlowGym. All rights reserved.</p>
        </footer>
    </body>

    </html>
<?php } ?>

<?php function drawJoinButton()
{ ?>
    <a href="../pages/register.php" class="btn secondary nav-cta">Join Now</a>
<?php } ?>
<?php function drawJoinButton()
{ ?>
    <a href="../pages/register.php" class="btn secondary nav-cta">Join Now</a>
<?php } ?>

<?php function drawUserProfileButton(Session $session)
{ 
    $photo = $session->getPhoto() ? '../assets/users/' . $session->getPhoto() : '../assets/profile-avatar.png';
?>
    <a href="../pages/profile.php" class="avatar avatar--sm" aria-label="View Profile">
        <img src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>" alt="Profile avatar">
    </a>
<?php } ?>
<?php function drawLogoutForm(Session $session)
{ ?>
    <form action="../actions/action_logout.php" method="post" class="logout-form">
        <input type="hidden" name="csrf_token" value="<?= $session->getCsrf() ?>">
        <a href="../pages/edit-profile.php" class="nav-user">
            <?= htmlspecialchars($session->getName(), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <button type="submit" class="btn secondary small">Logout</button>
    </form>
<?php } ?>
