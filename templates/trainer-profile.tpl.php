<?php

declare(strict_types=1);

function drawTrainerProfile(
    Trainer $trainer,
    array $taughtClasses,
    array $openSlots,
    array $memberBookings,
    array $assignedSchedule,
    int $selectedClassId,
    array $selectedRoster,
    array $trainerSlots,
    array $trainerBookings,
    Session $session,
    bool $isOwner,
    bool $isMember
): void { ?>
    <section class="trainer-profile-page pt-nav--compact">
        <?php drawTrainerProfileHero($trainer, $isOwner, $session); ?>

        <section class="container trainer-profile-grid" aria-label="Trainer information and availability">
            <?php drawTrainerAbout($trainer, $taughtClasses); ?>
            <?php drawTrainerOpenSlots($trainer, $openSlots, $memberBookings, $session, $isMember); ?>
        </section>

        <?php if ($isOwner) { ?>
            <section class="container trainer-owner stack-lg" aria-label="Trainer management">
                <header class="trainer-owner__header">
                    <p class="eyebrow">Trainer workspace</p>
                    <h2 class="section-title">Manage your sessions</h2>
                </header>
                <?php drawTrainerAssignedSchedule($trainer, $assignedSchedule, $selectedClassId, $selectedRoster, $session); ?>
                <section class="trainer-owner-grid">
                    <?php drawTrainerAvailabilityManager($trainer, $trainerSlots, $session); ?>
                    <?php drawTrainerRequests($trainer, $trainerBookings, $session); ?>
                </section>
            </section>
        <?php } ?>
    </section>
<?php }

function drawTrainerProfileHero(Trainer $trainer, bool $isOwner, Session $session): void
{
    $photo = $trainer->photo !== null ? '../assets/' . $trainer->photo : '../assets/profile-avatar.png';
?>
    <header class="container trainer-profile-hero">
        <figure class="trainer-profile-photo card--media">
            <img src="<?= e($photo) ?>" alt="Photo of <?= e($trainer->name) ?>">
        </figure>
        <section class="trainer-profile-intro">
            <p class="eyebrow">Personal Trainer</p>
            <h1 class="display-title"><?= e($trainer->name) ?></h1>
            <p class="trainer-profile-handle">@<?= e($trainer->username) ?></p>
            <p class="lead"><?= e($trainer->bio ?? 'This trainer has not added a biography yet.') ?></p>
            <?php if ($isOwner) { ?>
                <div class="trainer-profile-actions">
                    <a href="../pages/edit-profile.php" class="btn dark">Edit profile</a>
                    <form action="../actions/action_logout.php" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                        <button type="submit" class="btn outline">Logout</button>
                    </form>
                </div>
            <?php } ?>
        </section>
        <dl class="trainer-profile-stats profile-stats card card--bare">
            <div class="stat-box">
                <dd class="stats-value"><?= e($trainer->years_experience) ?></dd>
                <dt class="stats-label">Years experience</dt>
            </div>
            <div class="stat-box">
                <dd class="stats-value"><?= e($trainer->getSpecialtiesCount()) ?></dd>
                <dt class="stats-label">Specialties</dt>
            </div>
        </dl>
    </header>
<?php }

function drawTrainerAbout(Trainer $trainer, array $taughtClasses): void
{ ?>
    <article class="card trainer-profile-card">
        <header class="card__header">
            <h2 class="card__title">Expertise</h2>
        </header>
        <h3 class="trainer-profile-label">Specializations</h3>
        <ul class="trainer-tag-list">
            <?php foreach ($trainer->getSpecializations() as $specialty) { ?>
                <li class="badge badge--tag"><?= e(ucfirst($specialty)) ?></li>
            <?php } ?>
            <?php if ($trainer->getSpecialtiesCount() === 0) { ?>
                <li class="profile-empty">No specializations listed.</li>
            <?php } ?>
        </ul>
        <h3 class="trainer-profile-label">Certifications</h3>
        <ul class="trainer-detail-list">
            <?php foreach ($trainer->getCertifications() as $certification) { ?>
                <li><?= e($certification) ?></li>
            <?php } ?>
            <?php if (count($trainer->getCertifications()) === 0) { ?>
                <li class="profile-empty">No certifications listed.</li>
            <?php } ?>
        </ul>
        <h3 class="trainer-profile-label">Classes taught</h3>
        <ul class="trainer-detail-list">
            <?php foreach ($taughtClasses as $class) { ?>
                <li>
                    <strong><?= e($class['name']) ?></strong>
                    <span><?= e(ucfirst($class['category'] ?? '') . ' / ' . ucfirst($class['difficulty_level'])) ?></span>
                </li>
            <?php } ?>
            <?php if (count($taughtClasses) === 0) { ?>
                <li class="profile-empty">No assigned classes yet.</li>
            <?php } ?>
        </ul>
    </article>
<?php }

function drawTrainerOpenSlots(
    Trainer $trainer,
    array $slots,
    array $memberBookings,
    Session $session,
    bool $isMember
): void { ?>
    <article class="card trainer-profile-card">
        <header class="card__header">
            <h2 class="card__title">Personal Training</h2>
            <span class="badge badge--tag"><?= e(count($slots)) ?> open slots</span>
        </header>
        <p class="card__subtitle">Choose an available one-on-one training session with <?= e($trainer->name) ?>.</p>
        <ul class="trainer-slot-list">
            <?php foreach ($slots as $slot) { ?>
                <li>
                    <div>
                        <strong><?= e($trainer->formatDate($slot['start_time'], 'D, j M')) ?></strong>
                        <span><?= e($trainer->formatDate($slot['start_time'], 'H:i') . ' - ' . $trainer->formatDate($slot['end_time'], 'H:i')) ?></span>
                    </div>
                    <?php if ($isMember) { ?>
                        <form class="trainer-slot-form" action="../actions/action_book_personal_training.php" method="post"
                            data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page">
                            <input type="hidden" name="action" value="book_personal_training">
                            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                            <input type="hidden" name="slot_id" value="<?= e($slot['id']) ?>">
                            <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
                            <input class="form-input" type="text" name="notes" maxlength="180" placeholder="Focus notes (optional)">
                            <button type="submit" class="btn dark small">Request</button>
                        </form>
                    <?php } elseif (!$session->isLoggedIn()) { ?>
                        <a href="../pages/login.php" class="btn outline small">Sign in to book</a>
                    <?php } ?>
                </li>
            <?php } ?>
            <?php if (count($slots) === 0) { ?>
                <li class="profile-empty">No open personal training slots right now.</li>
            <?php } ?>
        </ul>
        <?php if ($isMember && count($memberBookings) > 0) { ?>
            <h3 class="trainer-profile-label">Your sessions with this trainer</h3>
            <ul class="trainer-booking-list">
                <?php foreach ($memberBookings as $booking) { ?>
                    <li>
                        <div>
                            <strong><?= e($trainer->formatDate($booking['start_time'], 'j M, H:i')) ?></strong>
                            <span class="badge badge--status-<?= e($booking['status']) ?>"><?= e(ucfirst($booking['status'])) ?></span>
                        </div>
                        <?php if (in_array($booking['status'], array('pending', 'confirmed'), true)
                            && strtotime($booking['end_time']) > time()) { ?>
                            <form action="../actions/action_cancel_personal_training.php" method="post"
                                data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page">
                                <input type="hidden" name="action" value="cancel_personal_training">
                                <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                                <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                                <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
                                <button type="submit" class="btn outline small">Cancel</button>
                            </form>
                        <?php } ?>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </article>
<?php }

function drawTrainerAssignedSchedule(
    Trainer $trainer,
    array $sessions,
    int $selectedClassId,
    array $roster,
    Session $session
): void { ?>
    <article class="card trainer-owner-card">
        <header class="card__header">
            <h3 class="card__title">Assigned Class Schedule</h3>
            <span class="badge badge--tag"><?= e(count($sessions)) ?> sessions</span>
        </header>
        <div class="trainer-table-shell">
            <table class="table trainer-table">
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>When</th>
                        <th>Room</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $class) { ?>
                        <tr>
                            <td><strong><?= e($class['class_name']) ?></strong></td>
                            <td><?= e($trainer->formatDate($class['start_time'], 'j M, H:i')) ?></td>
                            <td><?= e($class['room_name']) ?></td>
                            <td class="trainer-members-cell">
                                <span><?= e($class['enrolled_count']) ?>/<?= e($class['capacity']) ?></span>
                                <a class="btn outline small trainer-view-link" href="../pages/trainer_profile.php?id=<?= e($trainer->id) ?>&amp;class_session_id=<?= e($class['id']) ?>#selected-class-roster">
                                    View
                                </a>
                            </td>
                            <td><span class="badge badge--tag"><?= e(ucfirst($class['status'])) ?></span></td>
                            <td>
                                <?php if ($class['status'] === 'scheduled' || $class['status'] === 'ongoing') { ?>
                                    <form class="trainer-inline-actions" action="../actions/action_update_trainer_class_status.php" method="post"
                                        data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page">
                                        <input type="hidden" name="action" value="update_class_status">
                                        <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                                        <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
                                        <input type="hidden" name="session_id" value="<?= e($class['id']) ?>">
                                        <?php if ($class['status'] === 'scheduled') { ?>
                                            <button class="btn small" type="submit" name="status" value="ongoing">Start</button>
                                        <?php } else { ?>
                                            <button class="btn small" type="submit" name="status" value="completed">Complete</button>
                                        <?php } ?>
                                        <button class="btn outline small" type="submit" name="status" value="cancelled">Cancel</button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php if ($selectedClassId > 0) { ?>
            <section class="trainer-roster" id="selected-class-roster">
                <h4>Selected class roster</h4>
                <ul class="trainer-detail-list">
                    <?php foreach ($roster as $member) { ?>
                        <li>
                            <strong><?= e($member['name']) ?></strong>
                            <span><?= e($member['email']) ?> / <?= e(ucfirst($member['status'])) ?></span>
                        </li>
                    <?php } ?>
                    <?php if (count($roster) === 0) { ?>
                        <li class="profile-empty">No enrolled members for this class.</li>
                    <?php } ?>
                </ul>
            </section>
        <?php } ?>
    </article>
<?php }

function drawTrainerAvailabilityManager(Trainer $trainer, array $slots, Session $session): void
{ ?>
    <article class="card trainer-owner-card">
        <header class="card__header">
            <h3 class="card__title">Availability</h3>
        </header>
        <form class="form trainer-availability-form" action="../actions/action_save_availability.php" method="post"
            data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page" data-ajax-reset="true">
            <input type="hidden" name="action" value="save_availability">
            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
            <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
            <label class="form-group">
                <span class="form-label">Start</span>
                <input class="form-input" type="datetime-local" name="start_time" required>
            </label>
            <label class="form-group">
                <span class="form-label">End</span>
                <input class="form-input" type="datetime-local" name="end_time" required>
            </label>
            <button type="submit" class="btn dark">Add available slot</button>
        </form>
        <ul class="trainer-booking-list">
            <?php foreach ($slots as $slot) { ?>
                <li>
                    <div>
                        <strong><?= e($trainer->formatDate($slot['start_time'], 'j M, H:i')) ?></strong>
                        <span><?= e((int)$slot['is_active'] === 1 ? ($slot['booking_status'] ?? 'Open') : 'Inactive') ?></span>
                    </div>
                    <?php if ((int)$slot['is_active'] === 1 && $slot['booking_status'] === null) { ?>
                        <form action="../actions/action_deactivate_availability.php" method="post"
                            data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page">
                            <input type="hidden" name="action" value="deactivate_availability">
                            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                            <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
                            <input type="hidden" name="slot_id" value="<?= e($slot['id']) ?>">
                            <button type="submit" class="btn outline small">Remove</button>
                        </form>
                    <?php } ?>
                </li>
            <?php } ?>
        </ul>
    </article>
<?php }

function drawTrainerRequests(Trainer $trainer, array $bookings, Session $session): void
{ ?>
    <article class="card trainer-owner-card">
        <header class="card__header">
            <h3 class="card__title">Personal Session Requests</h3>
        </header>
        <ul class="trainer-booking-list">
            <?php foreach ($bookings as $booking) { ?>
                <li>
                    <div>
                        <strong><?= e($booking['member_name']) ?></strong>
                        <span><?= e($trainer->formatDate($booking['start_time'], 'j M, H:i')) ?></span>
                        <span class="badge badge--status-<?= e($booking['status']) ?>"><?= e(ucfirst($booking['status'])) ?></span>
                    </div>
                    <?php if ($booking['status'] === 'pending' || $booking['status'] === 'confirmed') { ?>
                        <form class="trainer-inline-actions" action="../actions/action_manage_personal_training.php" method="post"
                            data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".trainer-profile-page">
                            <input type="hidden" name="action" value="manage_personal_training">
                            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                            <input type="hidden" name="trainer_id" value="<?= e($trainer->id) ?>">
                            <input type="hidden" name="booking_id" value="<?= e($booking['id']) ?>">
                            <?php if ($booking['status'] === 'pending') { ?>
                                <button type="submit" name="status" value="confirmed" class="btn small">Confirm</button>
                            <?php } else { ?>
                                <button type="submit" name="status" value="completed" class="btn small">Complete</button>
                            <?php } ?>
                            <button type="submit" name="status" value="cancelled" class="btn outline small">Cancel</button>
                        </form>
                    <?php } ?>
                </li>
            <?php } ?>
            <?php if (count($bookings) === 0) { ?>
                <li class="profile-empty">No personal session requests yet.</li>
            <?php } ?>
        </ul>
    </article>
<?php }
