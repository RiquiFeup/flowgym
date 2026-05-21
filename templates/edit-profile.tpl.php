<?php

declare(strict_types=1);

function getProfileFirstName(UserProfile $profile): string
{
    $parts = preg_split('/\s+/', trim($profile->name), 2);
    return $parts[0] ?? '';
}

function getProfileLastName(UserProfile $profile): string
{
    $parts = preg_split('/\s+/', trim($profile->name), 2);
    return $parts[1] ?? '';
}

function formatProfileDate(string $date, string $format): string
{
    return (new DateTime($date))->format($format);
}

function getProfilePlanDisplayName(UserProfile $profile): string
{
    return $profile->plan_name ?? 'No active plan';
}

function getProfilePlanTier(UserProfile $profile): string
{
    return $profile->plan_access_level !== null ? ucfirst($profile->plan_access_level) : 'Member';
}

function getProfileSubscriptionEndDate(UserProfile $profile): string
{
    if ($profile->subscription_end_date === null) {
        return 'No renewal scheduled';
    }

    return 'Renews ' . formatProfileDate($profile->subscription_end_date, 'j F Y');
}

function drawEditProfile(UserProfile $profile, Session $session): void
{ ?>
    <div class="profile-page pt-nav--compact">
        <?php drawProfileHero($profile); ?>

        <div class="container grid-sidebar">
            <?php drawProfileForm($profile, $session); ?>

            <aside class="profile-sidebar">
                <?php drawMembershipPanel($profile); ?>
                <?php drawPhysicalStatsForm($profile, $session); ?>
            </aside>
        </div>
    </div>
<?php }

function drawProfileHero(UserProfile $profile): void
{
    $photo = $profile->photo !== null ? '../assets/' . $profile->photo : '../assets/profile-avatar.png';
?>
    <section class="profile-hero">
        <div class="profile-hero__inner container">
            <div class="avatar-editor" id="profile-avatar-container">
                <img
                    src="<?= htmlspecialchars($photo, ENT_QUOTES, 'UTF-8') ?>"
                    alt="Profile photo of <?= htmlspecialchars($profile->name, ENT_QUOTES, 'UTF-8') ?>"
                    class="avatar-editor__img"
                    id="profile-avatar-img"
                    width="120"
                    height="120"
                />
                <label class="avatar-editor__change" for="avatar-upload">
                    <span>Change</span>
                </label>
                <input
                    type="file"
                    id="avatar-upload"
                    name="photo"
                    accept="image/*"
                    class="avatar-editor__input"
                    form="profile-edit-form"
                />
            </div>

            <div class="profile-hero__info">
                <div class="profile-hero__name-row">
                    <h1 class="profile-hero__name" id="profile-name">
                        <?= htmlspecialchars($profile->name, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <span class="badge badge--member">
                        <?= htmlspecialchars(ucfirst($profile->role), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
                <p class="profile-hero__meta">
                    <span>@<?= htmlspecialchars($profile->username, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="profile-hero__sep">&middot;</span>
                    <span>Member since <?= htmlspecialchars(formatProfileDate($profile->created_at, 'F Y'), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="profile-hero__sep">&middot;</span>
                    <span class="profile-hero__plan">
                        <?= htmlspecialchars(getProfilePlanDisplayName($profile), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </p>
            </div>

            <ul class="profile-stats card card--bare">
                <li class="stat-box">
                    <span class="stats-value"><?= $profile->classes_attended ?></span>
                    <span class="stats-label">Classes attended</span>
                </li>
                <li class="stat-box">
                    <span class="stats-value"><?= $profile->active_bookings ?></span>
                    <span class="stats-label">Active bookings</span>
                </li>
                <li class="stat-box">
                    <span class="stats-value"><?= $profile->reviews_left ?></span>
                    <span class="stats-label">Reviews left</span>
                </li>
            </ul>
        </div>
    </section>
<?php }

function drawProfileForm(UserProfile $profile, Session $session): void
{ ?>
    <section class="card">
        <header class="card__header">
            <h2 class="card__title" id="edit-profile-heading">Edit Profile</h2>
            <p class="card__subtitle">Update your personal information</p>
        </header>

        <form class="form" id="profile-edit-form" action="../actions/action_update_profile.php" method="post" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->getCsrf(), ENT_QUOTES, 'UTF-8') ?>" />

            <fieldset class="form-fieldset">
                <legend class="form-legend">Personal details</legend>

                <div class="form-row form-row--two">
                    <div class="form-group">
                        <label class="form-label" for="first-name">First name</label>
                        <input
                            class="form-input"
                            type="text"
                            id="first-name"
                            name="first_name"
                            value="<?= htmlspecialchars(getProfileFirstName($profile), ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="given-name"
                            required
                        />
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last-name">Last name</label>
                        <input
                            class="form-input"
                            type="text"
                            id="last-name"
                            name="last_name"
                            value="<?= htmlspecialchars(getProfileLastName($profile), ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="family-name"
                            required
                        />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="form-input-wrap">
                        <span class="form-input-prefix">@</span>
                        <input
                            class="form-input form-input--prefixed"
                            type="text"
                            id="username"
                            name="username"
                            value="<?= htmlspecialchars($profile->username, ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="username"
                            required
                        />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input
                        class="form-input"
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($profile->email, ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="email"
                        required
                    />
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">
                        Phone number
                        <span class="form-label__optional">(optional)</span>
                    </label>
                    <input
                        class="form-input"
                        type="tel"
                        id="phone"
                        name="phone"
                        value="<?= htmlspecialchars($profile->phone ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        autocomplete="tel"
                    />
                </div>

            </fieldset>

            <hr class="form-divider" />

            <fieldset class="form-fieldset">
                <legend class="form-legend">Change Password</legend>

                <div class="form-group">
                    <label class="form-label" for="current-password">Current password</label>
                    <div class="form-input-wrap">
                        <input
                            class="form-input form-input--suffixed"
                            type="password"
                            id="current-password"
                            name="current_password"
                            autocomplete="current-password"
                            placeholder="Password"
                        />
                        <button type="button" class="form-input-toggle">Show</button>
                    </div>
                </div>

                <div class="form-row form-row--two">
                    <div class="form-group">
                        <label class="form-label" for="new-password">New password</label>
                        <div class="form-input-wrap">
                            <input
                                class="form-input form-input--suffixed"
                                type="password"
                                id="new-password"
                                name="new_password"
                                autocomplete="new-password"
                                placeholder="New password"
                            />
                            <button type="button" class="form-input-toggle">Show</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="confirm-password">Confirm new password</label>
                        <div class="form-input-wrap">
                            <input
                                class="form-input form-input--suffixed"
                                type="password"
                                id="confirm-password"
                                name="confirm_password"
                                autocomplete="new-password"
                                placeholder="Confirm password"
                            />
                            <button type="button" class="form-input-toggle">Show</button>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div class="form-feedback" id="profile-form-feedback" role="alert"></div>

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
                    <?= htmlspecialchars(getProfilePlanTier($profile), ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p class="plan-tier__renewal">
                    <?= htmlspecialchars(getProfileSubscriptionEndDate($profile), ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
            <span class="plan-tier__badge">
                <?= htmlspecialchars(ucfirst($profile->subscription_status ?? 'inactive'), ENT_QUOTES, 'UTF-8') ?>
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

        <form class="form" id="physical-stats-form" action="../actions/action_update_physical_stats.php" method="post" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->getCsrf(), ENT_QUOTES, 'UTF-8') ?>" />

            <div class="form-row form-row--two">
                <div class="form-group">
                    <label class="form-label" for="weight">Weight (kg)</label>
                    <input
                        class="form-input"
                        type="number"
                        id="weight"
                        name="weight"
                        value="<?= htmlspecialchars((string)($profile->weight_kg ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        step="0.1"
                    />
                </div>
                <div class="form-group">
                    <label class="form-label" for="height">Height (cm)</label>
                    <input
                        class="form-input"
                        type="number"
                        id="height"
                        name="height"
                        value="<?= htmlspecialchars((string)($profile->height_cm ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        step="1"
                    />
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="body-fat">
                    Body Fat (%)
                    <span class="form-label__optional">(optional)</span>
                </label>
                <input
                    class="form-input"
                    type="number"
                    id="body-fat"
                    name="body_fat"
                    value="<?= htmlspecialchars((string)($profile->body_fat_pct ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    step="0.1"
                />
            </div>

            <footer class="form-actions">
                <button type="submit" class="btn dark" id="stats-save-btn">
                    Update Stats
                </button>
            </footer>
        </form>
    </section>
<?php } ?>
