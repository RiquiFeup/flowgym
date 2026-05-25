<?php

declare(strict_types=1);

function profilePageDate(string $date, string $format): string
{
    return (new DateTime($date))->format($format);
}

function profilePagePlanName(UserProfile $profile): string
{
    return $profile->plan_name ?? 'No active plan';
}

function profilePagePlanTier(UserProfile $profile): string
{
    return $profile->plan_access_level !== null ? ucfirst($profile->plan_access_level) : 'Member';
}

function profilePageSubscriptionRenewal(UserProfile $profile): string
{
    if ($profile->subscription_end_date === null) {
        return 'No renewal scheduled';
    }

    return 'Renews ' . profilePageDate($profile->subscription_end_date, 'j F Y');
}

function profilePageStatsUpdated(UserProfile $profile): string
{
    if ($profile->physical_stats_updated_at === null) {
        return 'Not updated yet';
    }

    return profilePageDate($profile->physical_stats_updated_at, 'j F Y');
}

function profilePageBio(UserProfile $profile): string
{
    $plan = profilePagePlanName($profile);
    $memberSince = profilePageDate($profile->created_at, 'F Y');

    return 'FlowGym member since ' . $memberSince . '. Training with the ' . $plan . ' plan and keeping progress, classes, and personal sessions in one place.';
}

function drawUserProfile(UserProfile $profile, array $classBookings, array $trainingBookings, string $csrf): void
{ ?>
    <section class="user-profile-page pt-nav--compact">
        <?php drawUserProfileHero($profile, $csrf); ?>

        <section class="container user-profile-grid">
            <?php drawUserClassBookings($classBookings); ?>
            <?php drawUserTrainingOverview($trainingBookings, $csrf); ?>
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
        <figure class="user-profile-avatar">
            <img
                src="<?= e($photo) ?>"
                alt="Profile photo of <?= e($profile->name) ?>"
            >
        </figure>

        <h1 class="display-title"><?= e($profile->name) ?></h1>
        <p class="user-profile-handle">@<?= e($profile->username) ?></p>

        <p class="user-profile-bio">
            <?= e(profilePageBio($profile)) ?>
        </p>

        <div class="user-profile-actions">
            <a href="../pages/edit-profile.php" class="btn dark user-profile-edit">Edit profile</a>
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
            <p class="user-profile-plan"><?= e(profilePagePlanTier($profile)) ?></p>
            <p class="card__subtitle"><?= e(profilePageSubscriptionRenewal($profile)) ?></p>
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
        <div class="user-profile-card__body">
            <dl class="profile-stat-grid">
                <div>
                    <dt>Weight</dt>
                    <dd><?= e($profile->weight_kg !== null ? (string)$profile->weight_kg . ' kg' : 'Not set') ?></dd>
                </div>
                <div>
                    <dt>Height</dt>
                    <dd><?= e($profile->height_cm !== null ? (string)$profile->height_cm . ' cm' : 'Not set') ?></dd>
                </div>
                <div>
                    <dt>Body fat</dt>
                    <dd><?= e($profile->body_fat_pct !== null ? (string)$profile->body_fat_pct . '%' : 'Not set') ?></dd>
                </div>
                <div>
                    <dt>Updated</dt>
                    <dd><?= e(profilePageStatsUpdated($profile)) ?></dd>
                </div>
            </dl>
        </div>
    </article>
<?php }

function drawUserTrainingOverview(array $trainingBookings, string $csrf): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="training-heading">Training</h2>
            <a href="../pages/trainers.php" class="btn ghost">Find trainer</a>
        </header>

        <div class="user-profile-card__body">
            <?php drawUserTrainingBookingsList($trainingBookings, $csrf); ?>
        </div>
    </article>
<?php }

function drawUserClassBookings(array $bookings): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="classes-heading">Class Bookings</h2>
            <a href="../pages/booking.php" class="btn ghost">Book class</a>
        </header>

        <div class="user-profile-card__body">
            <?php drawUserClassBookingsList($bookings); ?>
        </div>
    </article>
<?php }

function drawUserClassBookingsList(array $bookings): void
{ ?>
    <?php if (count($bookings) === 0) { ?>
        <p class="profile-empty">No classes booked yet.</p>
    <?php } else { ?>
        <ul class="profile-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <time datetime="<?= e($booking->start_time) ?>">
                        <?= e(profilePageDate($booking->start_time, 'j M')) ?>
                    </time>
                    <p>
                        <strong><?= e($booking->class_name) ?></strong>
                        <span>
                            <?= e(profilePageDate($booking->start_time, 'H:i') . ' - ' . profilePageDate($booking->end_time, 'H:i')) ?>
                            · <?= e($booking->trainer_name) ?>
                            · <?= e($booking->room_name) ?>
                        </span>
                    </p>
                    <span class="badge badge--tag"><?= e(ucfirst($booking->status)) ?></span>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php }

function drawUserTrainingBookingsList(array $bookings, string $csrf): void
{ ?>
    <?php if (count($bookings) === 0) { ?>
        <p class="profile-empty">No personal training sessions yet.</p>
    <?php } else { ?>
        <ul class="profile-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <time datetime="<?= e($booking->start_time) ?>">
                        <?= e(profilePageDate($booking->start_time, 'j M')) ?>
                    </time>
                    <p>
                        <strong><?= e($booking->trainer_name) ?></strong>
                        <span>
                            <?= e(profilePageDate($booking->start_time, 'H:i') . ' - ' . profilePageDate($booking->end_time, 'H:i')) ?>
                            <?php if ($booking->notes !== null) { ?>
                                · <?= e($booking->notes) ?>
                            <?php } ?>
                        </span>
                    </p>
                    <span class="badge badge--tag"><?= e(ucfirst($booking->status)) ?></span>
                    <?php if (in_array($booking->status, array('pending', 'confirmed'), true)
                        && strtotime($booking->end_time) > time()) { ?>
                        <form action="../actions/action_cancel_personal_training.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                            <input type="hidden" name="booking_id" value="<?= e($booking->id) ?>">
                            <button type="submit" class="btn outline small">Cancel</button>
                        </form>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php } ?>
