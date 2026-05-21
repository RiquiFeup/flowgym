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

function drawUserProfile(UserProfile $profile, array $classBookings, array $trainingBookings): void
{ ?>
    <div class="user-profile-page pt-nav--compact">
        <?php drawUserProfileHero($profile); ?>

        <section class="container user-profile-grid" aria-label="Gym activity">
            <?php drawUserClassBookings($classBookings); ?>
            <?php drawUserTrainingOverview($trainingBookings); ?>
            <?php drawUserMembershipSummary($profile); ?>
            <?php drawUserPhysicalStatsSummary($profile); ?>
        </section>
    </div>
<?php }

function drawUserProfileHero(UserProfile $profile): void
{
    $photo = $profile->photo !== null ? '../assets/' . $profile->photo : '../assets/profile-avatar.png';
?>
    <section class="container user-profile-hero" aria-label="Profile summary">
        <figure class="user-profile-avatar">
            <img
                src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                alt="Profile photo of <?= htmlspecialchars($profile->name, ENT_QUOTES, 'UTF-8') ?>"
            >
        </figure>

        <h1 class="display-title"><?= htmlspecialchars($profile->name, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="user-profile-handle">@<?= htmlspecialchars($profile->username, ENT_QUOTES, 'UTF-8') ?></p>

        <p class="user-profile-bio">
            <?= htmlspecialchars(profilePageBio($profile), ENT_QUOTES, 'UTF-8') ?>
        </p>

        <a href="../pages/edit-profile.php" class="btn dark user-profile-edit">Edit profile</a>

        <dl class="profile-stats profile-stats--center card card--bare user-profile-stats">
            <div class="stat-box">
                <dt class="stats-label">Classes</dt>
                <dd class="stats-value"><?= $profile->classes_attended ?></dd>
            </div>
            <div class="stat-box">
                <dt class="stats-label">Bookings</dt>
                <dd class="stats-value"><?= $profile->active_bookings ?></dd>
            </div>
            <div class="stat-box">
                <dt class="stats-label">Reviews</dt>
                <dd class="stats-value"><?= $profile->reviews_left ?></dd>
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
                <?= htmlspecialchars(ucfirst($profile->subscription_status ?? 'inactive'), ENT_QUOTES, 'UTF-8') ?>
            </span>
        </header>
        <div class="user-profile-card__body">
            <p class="user-profile-plan"><?= htmlspecialchars(profilePagePlanTier($profile), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="card__subtitle"><?= htmlspecialchars(profilePageSubscriptionRenewal($profile), ENT_QUOTES, 'UTF-8') ?></p>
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
                    <dd><?= htmlspecialchars($profile->weight_kg !== null ? (string)$profile->weight_kg . ' kg' : 'Not set', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Height</dt>
                    <dd><?= htmlspecialchars($profile->height_cm !== null ? (string)$profile->height_cm . ' cm' : 'Not set', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Body fat</dt>
                    <dd><?= htmlspecialchars($profile->body_fat_pct !== null ? (string)$profile->body_fat_pct . '%' : 'Not set', ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
                <div>
                    <dt>Updated</dt>
                    <dd><?= htmlspecialchars(profilePageStatsUpdated($profile), ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
            </dl>
        </div>
    </article>
<?php }

function drawUserTrainingOverview(array $trainingBookings): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="training-heading">Training</h2>
            <a href="../pages/trainers.php" class="btn ghost">Find trainer</a>
        </header>

        <div class="user-profile-card__body">
            <?php drawUserTrainingBookingsList($trainingBookings); ?>
        </div>
    </article>
<?php }

function drawUserClassBookings(array $bookings): void
{ ?>
    <article class="card user-profile-card user-profile-card--wide">
        <header class="card__header">
            <h2 class="card__title" id="classes-heading">Class Bookings</h2>
            <a href="../pages/booking.html" class="btn ghost">Book class</a>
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
                    <time datetime="<?= htmlspecialchars($booking->start_time, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars(profilePageDate($booking->start_time, 'j M'), ENT_QUOTES, 'UTF-8') ?>
                    </time>
                    <p>
                        <strong><?= htmlspecialchars($booking->class_name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span>
                            <?= htmlspecialchars(profilePageDate($booking->start_time, 'H:i') . ' - ' . profilePageDate($booking->end_time, 'H:i'), ENT_QUOTES, 'UTF-8') ?>
                            · <?= htmlspecialchars($booking->trainer_name, ENT_QUOTES, 'UTF-8') ?>
                            · <?= htmlspecialchars($booking->room_name, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </p>
                    <span class="badge badge--tag"><?= htmlspecialchars(ucfirst($booking->status), ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php }

function drawUserTrainingBookingsList(array $bookings): void
{ ?>
    <?php if (count($bookings) === 0) { ?>
        <p class="profile-empty">No personal training sessions yet.</p>
    <?php } else { ?>
        <ul class="profile-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <time datetime="<?= htmlspecialchars($booking->start_time, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars(profilePageDate($booking->start_time, 'j M'), ENT_QUOTES, 'UTF-8') ?>
                    </time>
                    <p>
                        <strong><?= htmlspecialchars($booking->trainer_name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span>
                            <?= htmlspecialchars(profilePageDate($booking->start_time, 'H:i') . ' - ' . profilePageDate($booking->end_time, 'H:i'), ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($booking->notes !== null) { ?>
                                · <?= htmlspecialchars($booking->notes, ENT_QUOTES, 'UTF-8') ?>
                            <?php } ?>
                        </span>
                    </p>
                    <span class="badge badge--tag"><?= htmlspecialchars(ucfirst($booking->status), ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>
<?php } ?>
