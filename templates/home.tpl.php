<?php

declare(strict_types=1);

function drawHero(bool $isLoggedIn)
{ ?>
    <section class="hero container pt-nav">
        <header class="hero-content">
            <h1 id="hero-heading" class="hero-title text-display-xl">
                More than a gym,<br />
                a community<br />
                <span class="text-highlight">built for people</span>
            </h1>
            <?php if ($isLoggedIn) { ?>
                <a href="../pages/booking.html" class="btn btn--outline-dark hero-btn">Book a Class</a>
            <?php } else { ?>
                <a href="../pages/register.php" class="btn btn--outline-dark hero-btn">Join Now</a>
            <?php } ?>
        </header>

        <div class="hero-visuals">
            <ul class="card card--dark hero-info-card">
                <li><time datetime="06:00">6AM</time>-<time datetime="23:00">11PM</time></li>
                <li>Functional zones</li>
                <li>Elite coaching</li>
            </ul>

            <figure class="hero-athlete">
                <img src="../assets/img_2.png" alt="Female athlete training with dumbbells" />
            </figure>
        </div>
    </section>
<?php } ?>

<?php function drawAbout()
{ ?>
    <section class="about container grid-2">
        <figure class="about-images">
            <img class="about-img about-img--back" src="../assets/img_1.jpg" alt="People training in the gym" />
            <img class="about-img about-img--front" src="../assets/img_3.jpg" alt="Athlete performing rows" />
        </figure>

        <div class="about-content">
            <h2 id="about-heading" class="about-title text-display-lg">
                WE BELIEVE<br />IN <em>Training</em>
            </h2>

            <p class="about-body">
                At FlowGym, we believe that fitness is a journey best shared. Our
                state-of-the-art facility is designed to be your second home, where
                community meets performance. Whether you're looking to build elite
                strength, improve mobility, or simply find a space to progress
                alongside like-minded people.
            </p>

            <ul class="grid-3">
                <li class="stat-box stat-box--card">
                    <strong class="stats-value">300+</strong>
                    <span class="stats-label">Clients</span>
                </li>
                <li class="stat-box stat-box--card">
                    <strong class="stats-value">09</strong>
                    <span class="stats-label">Trainers</span>
                </li>
                <li class="stat-box stat-box--card">
                    <strong class="stats-value">01</strong>
                    <span class="stats-label">Location</span>
                </li>
            </ul>

            <a href="../pages/booking.html" class="btn">View Our Services</a>
        </div>
    </section>
<?php } ?>

<?php function drawPlans(array $plans)
{ ?>
    <section class="plans container">
        <h2 id="plans-heading" class="section-title">Paid Plans</h2>

        <?php
        foreach ($plans as $index => $plan) {
            $planType = $plan->duration_months >= 12 ? 'yearly' : 'monthly';

            if ($index === 1) { ?>
                <img src="../assets/img_5.png" alt="Athlete training with heavy dumbbells" class="plan-img" />
            <?php } ?>

            <article class="plan-card plan-card--<?= $planType ?>">
                <h3 class="plan-card__label">
                    <?= htmlspecialchars(strtoupper($plan->name), ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($plan->duration_months >= 12) { ?>
                        <span>(40% off)</span>
                    <?php } else { ?>
                        <span>(Cancel Anytime)</span>
                    <?php } ?>
                </h3>
                <p class="plan-card__price">
                    <strong>$<?= number_format($plan->getPricePerMonth(), 2) ?></strong>
                    <span>per/mo</span>
                </p>
                <a href="../pages/register.php?plan=<?= $plan->id ?>" class="btn btn--small">
                    Start 1 Month Free
                </a>
            </article>
        <?php } ?>
    </section>
<?php } ?>

<?php function drawClasses()
{ ?>
    <section class="classes container">
        <h2 id="classes-heading" class="section-title">Classes &amp; Trainers</h2>

        <div class="classes-row">
            <figure class="card--media">
                <span class="badge badge--overlay">Book / Train / Progress</span>
                <img src="../assets/img_4.avif" alt="Gym internal classes" />
            </figure>

            <div class="classes-body">
                <p class="classes-heading text-display-sm">
                    Experience the <strong>energy</strong> of our expert-led classes,
                    from <strong>HIIT</strong> to
                    <strong>functional strength</strong> and
                    <strong>recovery</strong>.
                </p>
                <a href="../pages/booking.html" class="btn">Book Your Spot</a>
            </div>
        </div>

        <div class="classes-row classes-row--reverse">
            <div class="classes-body">
                <p class="classes-heading text-display-sm">
                    Our <strong>dedicated coaches</strong> are athletes themselves,
                    committed to helping you <strong>break barriers</strong>.
                </p>
                <a href="../pages/trainers.php" class="btn">Meet All Trainers</a>
            </div>
            <figure class="card--media">
                <img src="../assets/img_1.jpg" alt="Our trainers and facilities" />
            </figure>
        </div>
    </section>
<?php } ?>
