<?php

declare(strict_types=1);

function drawAccountForm(?array $editing, array $plans, Session $session): void
{
    $isEdit = $editing !== null;
    $role = $isEdit ? (string)$editing['role'] : 'member';
    $editingSelf = $isEdit && (int)$editing['id'] === $session->getUserId();
?>
    <section class="mgmt-form-section">
        <div class="card mgmt-form-card">
            <header class="account-card-heading">
                <div>
                    <h2 class="card__title"><?= e($isEdit ? 'Edit Account' : 'Create Account') ?></h2>
                    <p class="account-card-copy">
                        <?= e($isEdit ? 'Update account access and user information.' : 'Create a member, trainer or admin account.') ?>
                    </p>
                </div>
                <?php if ($isEdit): ?>
                    <a href="../pages/account-management.php" class="btn small outline dark">Cancel</a>
                <?php endif; ?>
            </header>

            <form action="../actions/action_save_account.php" method="post" enctype="multipart/form-data" class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= e($editing['id']) ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields account-form-grid">
                    <div class="form-group">
                        <label class="form-label" for="account-name">Full name</label>
                        <input class="form-input" id="account-name" type="text" name="name" required
                            value="<?= e($isEdit ? $editing['name'] : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account-username">Username</label>
                        <input class="form-input" id="account-username" type="text" name="username" required
                            value="<?= e($isEdit ? $editing['username'] : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account-email">Email</label>
                        <input class="form-input" id="account-email" type="email" name="email" required
                            value="<?= e($isEdit ? $editing['email'] : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account-phone">Phone</label>
                        <input class="form-input" id="account-phone" type="tel" name="phone"
                            value="<?= e($isEdit ? ($editing['phone'] ?? '') : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account-birth-date">Date of birth</label>
                        <input class="form-input" id="account-birth-date" type="date" name="date_of_birth"
                            value="<?= e($isEdit ? ($editing['date_of_birth'] ?? '') : '') ?>">
                    </div>

                    <?php if ($isEdit): ?>
                        <div class="form-group">
                            <span class="form-label">Role</span>
                            <p class="account-readonly-field">
                                <span class="badge badge--<?= e($role) ?>"><?= e(ucfirst($role)) ?></span>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label class="form-label" for="account-role">Role</label>
                            <select class="form-input" id="account-role" name="role" required>
                                <option value="member">Member</option>
                                <option value="trainer">Trainer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label class="form-label" for="account-status">Account status</label>
                        <select class="form-input" id="account-status" name="is_active" <?= $editingSelf ? 'disabled' : '' ?>>
                            <option value="1" <?= e(!$isEdit || (int)$editing['is_active'] === 1 ? 'selected' : '') ?>>Active</option>
                            <?php if (!$editingSelf): ?>
                                <option value="0" <?= e($isEdit && (int)$editing['is_active'] === 0 ? 'selected' : '') ?>>Inactive</option>
                            <?php endif; ?>
                        </select>
                        <?php if ($editingSelf): ?>
                            <span class="account-help">Your signed-in admin account must remain active.</span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account-photo">Profile photo</label>
                        <input class="form-input" id="account-photo" type="file" name="photo"
                            accept="image/jpeg,image/png,image/webp,image/avif">
                    </div>
                </div>

                <fieldset class="account-panel">
                    <legend><?= e($isEdit ? 'Reset password' : 'Set password') ?></legend>
                    <div class="account-fields-two">
                        <div class="form-group">
                            <label class="form-label" for="account-password">
                                <?= e($isEdit ? 'New password (optional)' : 'Password') ?>
                            </label>
                            <input class="form-input" id="account-password" type="password" name="password"
                                minlength="8" <?= $isEdit ? '' : 'required' ?>>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="account-password-confirm">Confirm password</label>
                            <input class="form-input" id="account-password-confirm" type="password"
                                name="password_confirm" minlength="8" <?= $isEdit ? '' : 'required' ?>>
                        </div>
                    </div>
                </fieldset>

                <?php if ($role !== 'admin'): ?>
                    <fieldset class="account-panel" data-account-panel="member" <?= $role === 'member' ? '' : 'hidden' ?>>
                        <legend>Member Plan</legend>
                        <div class="form-group account-plan-field">
                            <label class="form-label" for="account-plan">Active membership plan</label>
                            <select class="form-input" id="account-plan" name="membership_plan_id">
                                <option value="0">No active plan</option>
                                <?php foreach ($plans as $plan): ?>
                                    <option value="<?= e($plan->id) ?>"
                                        <?= e($isEdit && (int)($editing['membership_plan_id'] ?? 0) === $plan->id ? 'selected' : '') ?>>
                                        <?= e($plan->name) ?> - EUR <?= e(number_format($plan->price, 2)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="account-help">Changing the plan begins a new active subscription today.</span>
                        </div>
                    </fieldset>

                    <fieldset class="account-panel" data-account-panel="trainer" <?= $role === 'trainer' ? '' : 'hidden' ?>>
                        <legend>Trainer Profile</legend>
                        <div class="account-fields-two">
                            <div class="form-group account-field-full">
                                <label class="form-label" for="account-bio">Bio</label>
                                <textarea class="form-input mgmt-textarea" id="account-bio" name="bio"
                                    maxlength="600"><?= e($isEdit ? ($editing['bio'] ?? '') : '') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="account-specializations">Specializations</label>
                                <input class="form-input" id="account-specializations" name="specializations"
                                    maxlength="250" value="<?= e($isEdit ? ($editing['specializations'] ?? '') : '') ?>"
                                    placeholder="yoga, mobility, strength">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="account-certifications">Certifications</label>
                                <input class="form-input" id="account-certifications" name="certifications"
                                    maxlength="250" value="<?= e($isEdit ? ($editing['certifications'] ?? '') : '') ?>"
                                    placeholder="ACE Certified, First Aid">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="account-experience">Years of experience</label>
                                <input class="form-input" id="account-experience" name="years_experience"
                                    type="number" min="0" max="70"
                                    value="<?= e($isEdit ? ($editing['years_experience'] ?? 0) : 0) ?>">
                            </div>
                        </div>
                    </fieldset>
                <?php endif; ?>

                <footer class="mgmt-form__actions account-form-actions">
                    <button type="submit" class="btn dark">
                        <?= e($isEdit ? 'Save account' : 'Create account') ?>
                    </button>
                </footer>
            </form>
        </div>
    </section>

    <?php if (!$isEdit): ?>
        <script>
            (function () {
                var roleSelect = document.getElementById('account-role');
                var panels = document.querySelectorAll('[data-account-panel]');
                function updatePanels() {
                    panels.forEach(function (panel) {
                        panel.hidden = panel.getAttribute('data-account-panel') !== roleSelect.value;
                    });
                }
                roleSelect.addEventListener('change', updatePanels);
                updatePanels();
            }());
        </script>
    <?php endif; ?>
<?php
}

function drawAccountsTable(array $accounts, Session $session): void
{
?>
    <section class="mgmt-table-section account-table-section">
        <header class="account-table-heading">
            <h2 class="section-title">All Accounts</h2>
            <span class="badge badge--tag"><?= e(count($accounts)) ?> accounts</span>
        </header>
        <div class="card card--flush account-table-wrap">
            <table class="table mgmt-table account-table">
                <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($accounts as $account): ?>
                        <tr>
                            <td>
                                <strong><?= e($account['name']) ?></strong>
                                <span class="account-cell-meta">@<?= e($account['username']) ?></span>
                            </td>
                            <td><?= e($account['email']) ?></td>
                            <td><span class="badge badge--<?= e($account['role']) ?>"><?= e(ucfirst($account['role'])) ?></span></td>
                            <td><?= e($account['role'] === 'member' ? ($account['plan_name'] ?? 'No active plan') : '-') ?></td>
                            <td>
                                <span class="badge badge--tag account-status--<?= e((int)$account['is_active'] === 1 ? 'active' : 'inactive') ?>">
                                    <?= e((int)$account['is_active'] === 1 ? 'Active' : 'Inactive') ?>
                                </span>
                            </td>
                            <td class="mgmt-actions">
                                <a href="../pages/account-management.php?edit=<?= e($account['id']) ?>"
                                    class="btn small outline dark">Edit</a>
                                <?php if ((int)$account['id'] !== $session->getUserId()): ?>
                                    <form action="../actions/action_toggle_account_status.php" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">
                                        <input type="hidden" name="id" value="<?= e($account['id']) ?>">
                                        <input type="hidden" name="is_active" value="<?= e((int)$account['is_active'] === 1 ? 0 : 1) ?>">
                                        <button type="submit" class="btn small <?= e((int)$account['is_active'] === 1 ? 'btn--danger' : 'dark') ?>">
                                            <?= e((int)$account['is_active'] === 1 ? 'Deactivate' : 'Reactivate') ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="account-cell-meta">Signed in</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php
}
