<?php

declare(strict_types=1);

function drawEditProfile(UserProfile $profile, ?Trainer $trainer, Session $session): void
{
    $isTrainer = $trainer !== null;
?>
    <section class="profile-page pt-nav--compact">
        <?php drawProfileHero($profile, $trainer); ?>

        <section class="container grid-sidebar<?= $isTrainer ? ' profile-edit-layout--trainer' : '' ?>">
            <section class="stack-md">
                <?php drawProfileForm($profile, $session); ?>
                <?php if ($trainer !== null) { ?>
                    <?php drawTrainerPublicProfileForm($trainer, $session); ?>
                <?php } ?>
            </section>

            <?php if (!$isTrainer) { ?>
                <aside class="profile-sidebar">
                    <?php drawMembershipPanel($profile); ?>
                    <?php drawPhysicalStatsForm($profile, $session); ?>
                </aside>
            <?php } ?>
        </section>
    </section>
<?php }

function drawTrainerPublicProfileForm(Trainer $trainer, Session $session): void
{ ?>
    <section class="card">
        <header class="card__header">
            <h2 class="card__title">Trainer Profile</h2>
            <a href="../pages/trainer_profile.php?id=<?= e($trainer->id) ?>" class="btn ghost small">View page</a>
        </header>
        <form class="form" action="../actions/action_update_trainer_profile.php" method="post"
            data-ajax-form data-api-url="../api/api_trainer_profile.php" data-refresh-selector=".profile-page">
            <input type="hidden" name="action" value="update_trainer_profile">
            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
            <label class="form-group" for="trainer-bio">
                <span class="form-label">Bio</span>
                <textarea class="form-input" id="trainer-bio" name="bio" rows="4" maxlength="600"><?= e($trainer->bio ?? '') ?></textarea>
            </label>
            <label class="form-group" for="trainer-specializations">
                <span class="form-label">Specializations</span>
                <input class="form-input" id="trainer-specializations" name="specializations" type="text"
                    value="<?= e($trainer->specializations ?? '') ?>" placeholder="strength, mobility, hiit">
            </label>
            <label class="form-group" for="trainer-certifications">
                <span class="form-label">Certifications</span>
                <input class="form-input" id="trainer-certifications" name="certifications" type="text"
                    value="<?= e($trainer->certifications ?? '') ?>" placeholder="NASM-CPT, First Aid">
            </label>
            <label class="form-group" for="trainer-experience">
                <span class="form-label">Years of experience</span>
                <input class="form-input" id="trainer-experience" name="years_experience" type="number"
                    min="0" max="70" required value="<?= e($trainer->years_experience) ?>">
            </label>
            <footer class="form-actions">
                <button type="submit" class="btn dark">Update trainer profile</button>
            </footer>
        </form>
    </section>
<?php }

function drawProfileHero(UserProfile $profile, ?Trainer $trainer): void
{
    $isTrainer = $trainer !== null;
    $photo = $profile->photo !== null ? '../assets/' . $profile->photo : '../assets/profile-avatar.png';
?>
    <section class="profile-hero">
        <header class="profile-hero__inner container<?= $isTrainer ? ' profile-hero__inner--trainer' : '' ?>">
            <div class="<?= $isTrainer ? 'trainer-edit-identity' : 'profile-hero__identity' ?>">
                <figure class="avatar-editor" id="profile-avatar-container">
                    <img
                        src="<?= e($photo) ?>"
                        alt="Profile photo of <?= e($profile->name) ?>"
                        class="avatar-editor__img"
                        id="profile-avatar-img"
                    />
                    <label class="avatar-editor__change" for="avatar-upload">
                        <span>Change</span>
                    </label>
                    <input
                        type="file"
                        id="avatar-upload"
                        name="photo"
                        accept="image/jpeg,image/png,image/gif"
                        class="avatar-editor__input"
                        form="profile-edit-form"
                    />
                </figure>

                <div class="profile-hero__info">
                    <div class="profile-hero__name-row">
                        <h1 class="profile-hero__name" id="profile-name">
                            <?= e($profile->name) ?>
                        </h1>
                        <span class="badge badge--member">
                            <?= e(ucfirst($profile->role)) ?>
                        </span>
                    </div>
                    <p class="profile-hero__meta">
                        <span>@<?= e($profile->username) ?></span>
                        <span class="profile-hero__sep">&middot;</span>
                        <span><?= $isTrainer ? 'Trainer' : 'Member' ?> since <?= e($profile->formatDate($profile->created_at, 'F Y')) ?></span>
                        <?php if (!$isTrainer) { ?>
                            <span class="profile-hero__sep">&middot;</span>
                            <span class="profile-hero__plan">
                                <?= e($profile->getPlanDisplayName()) ?>
                            </span>
                        <?php } ?>
                    </p>
                </div>
            </div>

            <?php if ($trainer !== null) { ?>
                <dl class="profile-stats trainer-edit-stats card card--bare">
                    <div class="stat-box">
                        <dd class="stats-value"><?= e($trainer->years_experience) ?></dd>
                        <dt class="stats-label">Years experience</dt>
                    </div>
                    <div class="stat-box">
                        <dd class="stats-value"><?= e($trainer->getSpecialtiesCount()) ?></dd>
                        <dt class="stats-label">Specialties</dt>
                    </div>
                </dl>
            <?php } else { ?>
                <ul class="profile-stats card card--bare">
                    <li class="stat-box">
                        <span class="stats-value"><?= e($profile->classes_attended) ?></span>
                        <span class="stats-label">Classes attended</span>
                    </li>
                    <li class="stat-box">
                        <span class="stats-value"><?= e($profile->active_bookings) ?></span>
                        <span class="stats-label">Active bookings</span>
                    </li>
                    <li class="stat-box">
                        <span class="stats-value"><?= e($profile->reviews_left) ?></span>
                        <span class="stats-label">Reviews left</span>
                    </li>
                </ul>
            <?php } ?>
        </header>
    </section>
<?php }

function drawProfileForm(UserProfile $profile, Session $session): void
{ ?>
    <section class="card">
        <header class="card__header">
            <h2 class="card__title" id="edit-profile-heading">Edit Profile</h2>
            <p class="card__subtitle">Update your personal information</p>
        </header>

        <form class="form" id="profile-edit-form" action="../actions/action_update_profile.php" method="post"
            enctype="multipart/form-data" novalidate data-ajax-form data-api-url="../api/api_profile.php"
            data-refresh-selector=".profile-page">
            <input type="hidden" name="action" value="update_profile" />
            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>" />

            <fieldset class="form-fieldset">
                <legend class="form-legend">Personal details</legend>

                <fieldset class="form-row form-row--two" aria-label="Name">
                    <label class="form-group" for="first-name">
                        <span class="form-label">First name</span>
                        <input
                            class="form-input"
                            type="text"
                            id="first-name"
                            name="first_name"
                            value="<?= e($profile->getFirstName()) ?>"
                            autocomplete="given-name"
                            required
                        />
                    </label>
                    <label class="form-group" for="last-name">
                        <span class="form-label">Last name</span>
                        <input
                            class="form-input"
                            type="text"
                            id="last-name"
                            name="last_name"
                            value="<?= e($profile->getLastName()) ?>"
                            autocomplete="family-name"
                            required
                        />
                    </label>
                </fieldset>

                <label class="form-group" for="username">
                    <span class="form-label">Username</span>
                    <span class="form-input-wrap">
                        <span class="form-input-prefix">@</span>
                        <input
                            class="form-input form-input--prefixed"
                            type="text"
                            id="username"
                            name="username"
                            value="<?= e($profile->username) ?>"
                            autocomplete="username"
                            required
                        />
                    </span>
                </label>

                <label class="form-group" for="email">
                    <span class="form-label">Email address</span>
                    <input
                        class="form-input"
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($profile->email) ?>"
                        autocomplete="email"
                        required
                    />
                </label>

                <label class="form-group" for="phone">
                    <span class="form-label">
                        Phone number
                        <span class="form-label__optional">(optional)</span>
                    </span>
                    <input
                        class="form-input"
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= e($profile->phone ?? '') ?>"
                        autocomplete="tel"
                    />
                </label>

            </fieldset>

            <hr class="form-divider" />

            <fieldset class="form-fieldset">
                <legend class="form-legend">Change Password</legend>

                <fieldset class="form-group">
                    <legend class="form-label">Current password</legend>
                    <span class="form-input-wrap">
                        <input
                            class="form-input form-input--suffixed"
                            type="password"
                            id="current-password"
                            name="current_password"
                            autocomplete="current-password"
                            placeholder="Password"
                            aria-label="Current password"
                        />
                        <button type="button" class="form-input-toggle" aria-controls="current-password" aria-label="Show current password">Show</button>
                    </span>
                </fieldset>

                <fieldset class="form-row form-row--two" aria-label="New password">
                    <fieldset class="form-group">
                        <legend class="form-label">New password</legend>
                        <span class="form-input-wrap">
                            <input
                                class="form-input form-input--suffixed"
                                type="password"
                                id="new-password"
                                name="new_password"
                                autocomplete="new-password"
                                placeholder="New password"
                                aria-label="New password"
                            />
                            <button type="button" class="form-input-toggle" aria-controls="new-password" aria-label="Show new password">Show</button>
                        </span>
                    </fieldset>
                    <fieldset class="form-group">
                        <legend class="form-label">Confirm new password</legend>
                        <span class="form-input-wrap">
                            <input
                                class="form-input form-input--suffixed"
                                type="password"
                                id="confirm-password"
                                name="confirm_password"
                                autocomplete="new-password"
                                placeholder="Confirm password"
                                aria-label="Confirm new password"
                            />
                            <button type="button" class="form-input-toggle" aria-controls="confirm-password" aria-label="Show confirm new password">Show</button>
                        </span>
                    </fieldset>
                </fieldset>
            </fieldset>

            <output class="form-feedback" id="profile-form-feedback" role="alert" aria-live="polite"></output>

            <footer class="form-actions">
                <button type="reset" class="btn ghost" id="profile-reset-btn">
                    Discard changes
                </button>
                <button type="submit" class="btn dark" id="profile-save-btn">
                    Save changes
                </button>
            </footer>
        </form>
    </section>
<?php }

function drawMembershipPanel(UserProfile $profile): void
{ ?>
    <section class="card">
        <div class="plan-tier">
            <div>
                <h2 class="plan-tier__name" id="plan-heading">
                    <?= e($profile->getPlanTier()) ?>
                </h2>
                <p class="plan-tier__renewal">
                    <?= e($profile->getSubscriptionEndDate()) ?>
                </p>
            </div>
            <span class="plan-tier__badge">
                <?= e(ucfirst($profile->subscription_status ?? 'inactive')) ?>
            </span>
        </div>

        <ul class="plan-perks">
            <li class="plan-perk">
                Unlimited bookings <span class="plan-perk__yes">Included</span>
            </li>
            <li class="plan-perk">
                Trainer sessions <span class="plan-perk__yes">Included</span>
            </li>
            <li class="plan-perk">
                Equipment reserve <span class="plan-perk__yes">Included</span>
            </li>
            <li class="plan-perk">
                Waitlist priority <span class="plan-perk__yes">Included</span>
            </li>
        </ul>

        <a href="../pages/home.php#plans" class="btn dark full" id="manage-plan-btn">Manage plan</a>
    </section>
<?php }

function drawPhysicalStatsForm(UserProfile $profile, Session $session): void
{ ?>
    <section class="card">
        <header class="card__header">
            <h2 class="card__title" id="physical-stats-heading">Physical Stats</h2>
            <p class="card__subtitle card__subtitle--right">Edit your physical stats</p>
        </header>

        <form class="form" id="physical-stats-form" action="../actions/action_update_physical_stats.php" method="post"
            novalidate data-ajax-form data-api-url="../api/api_profile.php" data-refresh-selector=".profile-page">
            <input type="hidden" name="action" value="update_physical_stats" />
            <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>" />

            <fieldset class="form-row form-row--two" aria-label="Body measurements">
                <label class="form-group" for="weight">
                    <span class="form-label">Weight (kg)</span>
                    <input
                        class="form-input"
                        type="number"
                        id="weight"
                        name="weight"
                        value="<?= e($profile->weight_kg ?? '') ?>"
                        step="0.1"
                    />
                </label>
                <label class="form-group" for="height">
                    <span class="form-label">Height (cm)</span>
                    <input
                        class="form-input"
                        type="number"
                        id="height"
                        name="height"
                        value="<?= e($profile->height_cm ?? '') ?>"
                        step="1"
                    />
                </label>
            </fieldset>

            <label class="form-group" for="body-fat">
                <span class="form-label">
                    Body Fat (%)
                    <span class="form-label__optional">(optional)</span>
                </span>
                <input
                    class="form-input"
                    type="number"
                    id="body-fat"
                    name="body_fat"
                    value="<?= e($profile->body_fat_pct ?? '') ?>"
                    step="0.1"
                />
            </label>

            <footer class="form-actions">
                <button type="submit" class="btn dark" id="stats-save-btn">
                    Update Stats
                </button>
            </footer>
        </form>
    </section>
<?php } ?>
