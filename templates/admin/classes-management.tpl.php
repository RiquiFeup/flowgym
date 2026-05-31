<?php

declare(strict_types=1);

function drawClassTypeForm(?ClassType $editing, string $csrf): void
{
    $isEdit = $editing !== null;
    $action = '../actions/admin/action_save_class_type.php';
    $title  = $isEdit ? 'Edit Class Catalog' : 'Add Class to Catalog';
?>
    <section class="mgmt-form-section" id="class-type-form-section">
        <div class="card mgmt-form-card">
            <h2 class="card__title"><?= e($title) ?></h2>
            <form action="<?= e($action) ?>" method="post" class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= e($editing->id) ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields">
                    <div class="form-group">
                        <label class="form-label" for="ct_name">Class Name</label>
                        <input class="form-input" id="ct_name" type="text" name="name" required
                               value="<?= e($isEdit ? $editing->name : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_category">Category</label>
                        <input class="form-input" id="ct_category" type="text" name="category"
                               value="<?= e($isEdit ? ($editing->category ?? '') : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_difficulty">Difficulty</label>
                        <select class="form-input" id="ct_difficulty" name="difficulty_level" required>
                            <?php foreach (['beginner', 'intermediate', 'advanced'] as $diff): ?>
                                <option value="<?= e($diff) ?>" <?= e(($isEdit && $editing->difficulty_level === $diff) ? 'selected' : '') ?>>
                                    <?= e(ucfirst($diff)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_duration">Duration (mins)</label>
                        <input class="form-input" id="ct_duration" type="number" name="default_duration_minutes" required min="15" step="15"
                               value="<?= e($isEdit ? $editing->default_duration_minutes : 60) ?>">
                    </div>

                    <div class="form-group mgmt-form__full">
                        <label class="form-label" for="ct_description">Description</label>
                        <textarea class="form-input mgmt-textarea" id="ct_description" name="description"><?= e($isEdit ? ($editing->description ?? '') : '') ?></textarea>
                    </div>
                </div>

                <footer class="mgmt-form__actions">
                    <button type="submit" class="btn">
                        <?= e($isEdit ? 'Save Changes' : 'Add Class Type') ?>
                    </button>
                    <?php if ($isEdit): ?>
                        <a href="../../pages/admin/classes-management.php" class="btn outline dark">Cancel</a>
                    <?php endif; ?>
                </footer>
            </form>
        </div>
    </section>
<?php
}

function drawClassTypeTable(array $types, string $csrf): void
{
?>
    <section class="mgmt-table-section">
        <h2 class="section-title">Class Catalog</h2>
        <div class="card card--flush">
            <table class="table mgmt-table classes-table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Duration</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($types as $t): ?>
                        <tr>
                            <td><?= e($t->name) ?></td>
                            <td><?= e($t->category ?? '-') ?></td>
                            <td>
                                <span class="badge badge--tag">
                                    <?= e(ucfirst($t->difficulty_level)) ?>
                                </span>
                            </td>
                            <td><?= e($t->default_duration_minutes) ?> mins</td>
                            <td class="mgmt-actions">
                                <a href="../../pages/admin/classes-management.php?edit_type=<?= e($t->id) ?>" class="btn small outline dark">Edit</a>
                                <form action="../../actions/admin/action_delete_class_type.php" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= e($t->id) ?>">
                                    <button type="submit" class="btn small dark">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php
}

function drawClassSessionForm(?ClassSession $editing, array $types, array $trainers, array $rooms, string $csrf): void
{
    $isEdit = $editing !== null;
    $action = '../actions/trainer/action_save_class_session.php';
    $title  = $isEdit ? 'Edit Scheduled Session' : 'Schedule a Session';
?>
    <section class="mgmt-form-section mt-12" id="session-form-section">
        <div class="card mgmt-form-card">
            <h2 class="card__title"><?= e($title) ?></h2>
            <form action="<?= e($action) ?>" method="post" class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= e($editing->id) ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields">
                    <div class="form-group">
                        <label class="form-label" for="cs_type">Class Type</label>
                        <select class="form-input" id="cs_type" name="class_type_id" required>
                            <option value="">-- Select Class --</option>
                            <?php foreach ($types as $t): ?>
                                <option value="<?= e($t->id) ?>" <?= e(($isEdit && $editing->class_type_id === $t->id) ? 'selected' : '') ?>>
                                    <?= e($t->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_trainer">Trainer</label>
                        <select class="form-input" id="cs_trainer" name="trainer_id" required>
                            <option value="">-- Select Trainer --</option>
                            <?php foreach ($trainers as $tr): ?>
                                <option value="<?= e($tr->id) ?>" <?= e(($isEdit && $editing->trainer_id === $tr->id) ? 'selected' : '') ?>>
                                    <?= e($tr->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_room">Room</label>
                        <select class="form-input" id="cs_room" name="room_id" required>
                            <option value="">-- Select Room --</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= e($r->id) ?>" <?= e(($isEdit && $editing->room_id === $r->id) ? 'selected' : '') ?>>
                                    <?= e($r->name) ?> (Cap: <?= e($r->capacity) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_capacity">Capacity</label>
                        <input class="form-input" id="cs_capacity" type="number" name="capacity" required min="1"
                               value="<?= e($isEdit ? $editing->capacity : 20) ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_start">Start Time</label>
                        <input class="form-input" id="cs_start" type="datetime-local" name="start_time" required
                               value="<?= e($isEdit ? date('Y-m-d\TH:i', strtotime($editing->start_time)) : '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_end">End Time</label>
                        <input class="form-input" id="cs_end" type="datetime-local" name="end_time" required
                               value="<?= e($isEdit ? date('Y-m-d\TH:i', strtotime($editing->end_time)) : '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="cs_status">Status</label>
                        <select class="form-input" id="cs_status" name="status" required>
                            <?php foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $st): ?>
                                <option value="<?= e($st) ?>" <?= e(($isEdit && $editing->status === $st) ? 'selected' : '') ?>>
                                    <?= e(ucfirst($st)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <footer class="mgmt-form__actions">
                    <button type="submit" class="btn">
                        <?= e($isEdit ? 'Save Session' : 'Schedule Session') ?>
                    </button>
                    <?php if ($isEdit): ?>
                        <a href="../../pages/admin/classes-management.php" class="btn outline dark">Cancel</a>
                    <?php endif; ?>
                </footer>
            </form>
        </div>
    </section>
<?php
}

function drawClassSessionTable(array $sessions, string $csrf, int $selectedClassId = 0): void
{
?>
    <section class="mgmt-table-section">
        <h2 class="section-title">Scheduled Sessions</h2>
        <div class="card card--flush">
            <table class="table mgmt-table classes-table classes-table--sessions">
                <thead>
                    <tr>
                        <th scope="col">Class</th>
                        <th scope="col">Trainer</th>
                        <th scope="col">Room</th>
                        <th scope="col">Date & Time</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td><strong><?= e($s->class_name) ?></strong></td>
                            <td><?= e($s->trainer_name) ?></td>
                            <td><?= e($s->room_name) ?></td>
                            <td>
                                <?= e(date('M d, Y H:i', strtotime($s->start_time))) ?><br>
                                <small class="text-muted">to <?= e(date('H:i', strtotime($s->end_time))) ?></small>
                            </td>
                            <td>
                                <span class="badge equipment-badge--status--<?= e($s->status === 'scheduled' ? 'available' : ($s->status === 'cancelled' ? 'maintenance' : 'reserved')) ?>">
                                    <?= e(ucfirst($s->status)) ?>
                                </span>
                            </td>
                            <td class="mgmt-actions">
                                <a href="../../pages/admin/classes-management.php?class_session_id=<?= e($s->id) ?>#selected-class-roster"
                                   class="btn small outline dark<?= $selectedClassId === $s->id ? ' is-active' : '' ?>">View</a>
                                <a href="../../pages/admin/classes-management.php?edit_session=<?= e($s->id) ?>" class="btn small outline dark">Edit</a>
                                <form action="../../actions/trainer/action_delete_class_session.php" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="id" value="<?= e($s->id) ?>">
                                    <button type="submit" class="btn small dark">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php
}

function drawAdminClassRoster(int $selectedClassId, array $roster): void
{
    if ($selectedClassId <= 0) {
        return;
    }
?>
    <section class="mgmt-table-section" id="selected-class-roster">
        <h2 class="section-title">Class Roster</h2>
        <div class="card card--flush">
            <table class="table mgmt-table classes-table classes-table--roster">
                <thead>
                    <tr>
                        <th scope="col">Member</th>
                        <th scope="col">Email</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Waitlist</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roster as $member): ?>
                        <tr>
                            <td><strong><?= e($member['name']) ?></strong></td>
                            <td><?= e($member['email']) ?></td>
                            <td><?= e($member['plan_name'] ?? 'No active plan') ?></td>
                            <td><span class="badge badge--tag"><?= e(ucfirst($member['status'])) ?></span></td>
                            <td><?= $member['status'] === 'waitlist' ? e($member['waitlist_position'] ?? '-') : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($roster) === 0): ?>
                        <tr>
                            <td colspan="5">No enrolled or waitlisted members for this class.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php
}
