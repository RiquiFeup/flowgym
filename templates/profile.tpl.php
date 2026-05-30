<?php

declare(strict_types=1);

function drawUserProfile(UserProfile $profile, array $classBookings, array $trainingBookings, string $csrf): void
{ ?>
    <section class="user-profile-page pt-nav--compact">
        <?php drawUserProfileHero($profile, $csrf); ?>

        <section class="container user-profile-grid">
            <?php drawUserClassBookings($profile, $classBookings); ?>
            <?php drawUserTrainingOverview($profile, $trainingBookings, $csrf); ?>
            <?php drawUserMembershipSummary($profile); ?>
            <?php drawUserPhysicalStatsSummary($profile); ?>
        </section>
    </section>
<?php }

function drawUserProfileHero(UserProfile $profile, string $csrf): void
{
    $photo = $profile->photo !== null ? '../assets/' . $profile->photo : '../assets/profile-avatar.png';
?>
    <section class="container user-profile-hero">
        <section class="user-profile-avatar-block">
            <figure class="user-profile-avatar">
                <img
                    src="<?= e($photo) ?>"
                    alt="Profile photo of <?= e($profile->name) ?>"
                >
            </figure>
            <a href="../pages/edit-profile.php" class="btn dark user-profile-edit">Edit profile</a>
        </section>

        <h1 class="display-title"><?= e($profile->name) ?></h1>
        <p class="user-profile-handle">@<?= e($profile->username) ?></p>

        <p class="user-profile-bio">
            <?= e($profile->getBio()) ?>
        </p>

        <div class="user-profile-actions">
            <form action="../actions/action_logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <button type="submit" class="btn outline">Logout</button>
            </form>
        </div>

        <dl class="profile-stats profile-stats--center card card--bare user-profile-stats">
            <div class="stat-box">
                <dt class="stats-label">Classes</dt>
                <dd class="stats-value"><?= e($profile->classes_attended) ?></dd>
            </div>
            <div class="stat-box">
                <dt class="stats-label">Bookings</dt>
                <dd class="stats-value"><?= e($profile->active_bookings) ?></dd>
            </div>
            <div class="stat-box">
                <dt class="stats-label">Reviews</dt>
                <dd class="stats-value"><?= e($profile->reviews_left) ?></dd>
            </div>
        </dl>
    </section>
<?php }

function drawUserMembershipSummary(UserProfile $profile): void
{ ?>
    <article class="card user-profile-card">
        <header class="card__header">
            <h2 class="card__title">Membership</h2>
            <span class="badge badge--tag">
                <?= e(ucfirst($profile->subscription_status ?? 'inactive')) ?>
            </span>
        </header>
        <div class="user-profile-card__body">
            <p class="user-profile-plan"><?= e($profile->getPlanTier()) ?></p>
            <p class="card__subtitle"><?= e($profile->getSubscriptionEndDate()) ?></p>
            <a href="../pages/plans.php" class="btn ghost full">View plans</a>
        </div>
    </article>
<?php }

function drawUserPhysicalStatsSummary(UserProfile $profile): void
{ ?>
    <article class="card user-profile-card">
        <header class="card__header">
            <h2 class="card__title">Physical Stats</h2>
            <a href="../pages/edit-profile.php" class="btn ghost">Edit stats</a>
        </header>
        <section class="user-profile-card__body" aria-label="Physical measurements">
            <ul class="profile-stat-grid">
                <li>
                    <span class="profile-stat-grid__label">Weight</span>
                    <strong class="profile-stat-grid__value"><?= e($profile->weight_kg !== null ? (string)$profile->weight_kg . ' kg' : 'Not set') ?></strong>
                </li>
                <li>
                    <span class="profile-stat-grid__label">Height</span>
                    <strong class="profile-stat-grid__value"><?= e($profile->height_cm !== null ? (string)$profile->height_cm . ' cm' : 'Not set') ?></strong>
                </li>
                <li>
                    <span class="profile-stat-grid__label">Body fat</span>
                    <strong class="profile-stat-grid__value"><?= e($profile->body_fat_pct !== null ? (string)$profile->body_fat_pct . '%' : 'Not set') ?></strong>
                </li>
                <li>
                    <span class="profile-stat-grid__label">Updated</span>
                    <strong class="profile-stat-grid__value"><?= e($profile->getPhysicalStatsUpdatedDate()) ?></strong>
                </li>
            </ul>
        </section>
    </article>
<?php }

function drawUserTrainingOverview(UserProfile $profile, array $trainingBookings, string $csrf): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="training-heading">Training</h2>
            <a href="../pages/trainers.php" class="btn ghost">Find trainer</a>
        </header>

        <div class="user-profile-card__body">
            <?php drawUserTrainingBookingsList($profile, $trainingBookings, $csrf); ?>
        </div>
    </article>
<?php }

function drawUserClassBookings(UserProfile $profile, array $bookings): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="classes-heading">Class Bookings</h2>
            <a href="../pages/booking.php" class="btn ghost">Book class</a>
        </header>

        <div class="user-profile-card__body">
            <?php drawUserClassBookingsList($profile, $bookings); ?>
        </div>
    </article>
<?php }

function drawUserClassBookingsList(UserProfile $profile, array $bookings): void
{ ?>
    <?php if (count($bookings) === 0) { ?>
        <p class="profile-empty">No classes booked yet.</p>
    <?php } else { ?>
        <ul class="profile-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <time datetime="<?= e($booking->start_time) ?>">
                        <?= e($profile->formatDate($booking->start_time, 'j M')) ?>
                    </time>
                    <p>
                        <strong><?= e($booking->class_name) ?></strong>
                        <span>
                            <?= e($profile->formatDate($booking->start_time, 'H:i') . ' - ' . $profile->formatDate($booking->end_time, 'H:i')) ?>
                            · <?= e($booking->trainer_name) ?>
                            · <?= e($booking->room_name) ?>
                        </span>
                    </p>
                    <span class="badge badge--status-<?= e($booking->status) ?>"><?= e(ucfirst($booking->status)) ?></span>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php }

function drawUserTrainingBookingsList(UserProfile $profile, array $bookings, string $csrf): void
{ ?>
    <?php if (count($bookings) === 0) { ?>
        <p class="profile-empty">No personal training sessions yet.</p>
    <?php } else { ?>
        <ul class="profile-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <time datetime="<?= e($booking->start_time) ?>">
                        <?= e($profile->formatDate($booking->start_time, 'j M')) ?>
                    </time>
                    <p>
                        <strong><?= e($booking->trainer_name) ?></strong>
                        <span>
                            <?= e($profile->formatDate($booking->start_time, 'H:i') . ' - ' . $profile->formatDate($booking->end_time, 'H:i')) ?>
                            <?php if ($booking->notes !== null) { ?>
                                · <?= e($booking->notes) ?>
                            <?php } ?>
                        </span>
                    </p>
                    <div class="profile-list__actions">
                        <span class="badge badge--status-<?= e($booking->status) ?>"><?= e(ucfirst($booking->status)) ?></span>
                        <?php if (in_array($booking->status, array('pending', 'confirmed'), true)
                            && strtotime($booking->end_time) > time()) { ?>
                            <form action="../actions/action_cancel_personal_training.php" method="post"
                                data-ajax-form data-api-url="../api/api_profile.php" data-refresh-selector=".user-profile-page">
                                <input type="hidden" name="action" value="cancel_personal_training">
                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                <input type="hidden" name="booking_id" value="<?= e($booking->id) ?>">
                                <button type="submit" class="btn outline small">Cancel</button>
                            </form>
                        <?php } ?>
                    </div>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php } ?>
