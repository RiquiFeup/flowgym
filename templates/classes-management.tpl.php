<?php

declare(strict_types=1);

function drawClassTypeForm(?ClassType $editing, string $csrf): void
{
    $isEdit = $editing !== null;
    $action = '../actions/action_save_class_type.php';
    $title  = $isEdit ? 'Edit Class Catalog' : 'Add Class to Catalog';
?>
    <section class="mgmt-form-section">
        <div class="card mgmt-form-card">
            <h2 class="card__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
            <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" method="post" class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $editing->id ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields">
                    <div class="form-group">
                        <label class="form-label" for="ct_name">Class Name</label>
                        <input class="form-input" id="ct_name" type="text" name="name" required
                               value="<?= $isEdit ? htmlspecialchars($editing->name, ENT_QUOTES, 'UTF-8') : '' ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_category">Category</label>
                        <input class="form-input" id="ct_category" type="text" name="category"
                               value="<?= $isEdit ? htmlspecialchars($editing->category ?? '', ENT_QUOTES, 'UTF-8') : '' ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_difficulty">Difficulty</label>
                        <select class="form-input" id="ct_difficulty" name="difficulty_level" required>
                            <?php foreach (['beginner', 'intermediate', 'advanced'] as $diff): ?>
                                <option value="<?= $diff ?>" <?= ($isEdit && $editing->difficulty_level === $diff) ? 'selected' : '' ?>>
                                    <?= ucfirst($diff) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ct_duration">Duration (mins)</label>
                        <input class="form-input" id="ct_duration" type="number" name="default_duration_minutes" required min="15" step="15"
                               value="<?= $isEdit ? $editing->default_duration_minutes : 60 ?>">
                    </div>

                    <div class="form-group mgmt-form__full">
                        <label class="form-label" for="ct_description">Description</label>
                        <textarea class="form-input mgmt-textarea" id="ct_description" name="description"><?= $isEdit ? htmlspecialchars($editing->description ?? '', ENT_QUOTES, 'UTF-8') : '' ?></textarea>
                    </div>
                </div>

                <footer class="mgmt-form__actions">
                    <button type="submit" class="btn">
                        <?= $isEdit ? 'Save Changes' : 'Add Class Type' ?>
                    </button>
                    <?php if ($isEdit): ?>
                        <a href="../pages/classes-management.php" class="btn outline dark">Cancel</a>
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
            <table class="table mgmt-table">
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
                            <td><?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($t->category ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge badge--tag">
                                    <?= htmlspecialchars(ucfirst($t->difficulty_level), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= $t->default_duration_minutes ?> mins</td>
                            <td class="mgmt-actions">
                                <a href="../pages/classes-management.php?edit_type=<?= $t->id ?>" class="btn small outline dark">Edit</a>
                                <form action="../actions/action_delete_class_type.php" method="post" onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($t->name), ENT_QUOTES, 'UTF-8') ?>?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $t->id ?>">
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
    $action = '../actions/action_save_class_session.php';
    $title  = $isEdit ? 'Edit Scheduled Session' : 'Schedule a Session';
?>
    <section class="mgmt-form-section mt-12">
        <div class="card mgmt-form-card">
            <h2 class="card__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
            <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" method="post" class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $editing->id ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields">
                    <div class="form-group">
                        <label class="form-label" for="cs_type">Class Type</label>
                        <select class="form-input" id="cs_type" name="class_type_id" required>
                            <option value="">-- Select Class --</option>
                            <?php foreach ($types as $t): ?>
                                <option value="<?= $t->id ?>" <?= ($isEdit && $editing->class_type_id === $t->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t->name, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_trainer">Trainer</label>
                        <select class="form-input" id="cs_trainer" name="trainer_id" required>
                            <option value="">-- Select Trainer --</option>
                            <?php foreach ($trainers as $tr): ?>
                                <option value="<?= $tr->id ?>" <?= ($isEdit && $editing->trainer_id === $tr->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tr->name, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_room">Room</label>
                        <select class="form-input" id="cs_room" name="room_id" required>
                            <option value="">-- Select Room --</option>
                            <?php foreach ($rooms as $r): ?>
                                <option value="<?= $r->id ?>" <?= ($isEdit && $editing->room_id === $r->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r->name, ENT_QUOTES, 'UTF-8') ?> (Cap: <?= $r->capacity ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_capacity">Capacity</label>
                        <input class="form-input" id="cs_capacity" type="number" name="capacity" required min="1"
                               value="<?= $isEdit ? $editing->capacity : 20 ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_start">Start Time</label>
                        <input class="form-input" id="cs_start" type="datetime-local" name="start_time" required
                               value="<?= $isEdit ? date('Y-m-d\TH:i', strtotime($editing->start_time)) : '' ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="cs_end">End Time</label>
                        <input class="form-input" id="cs_end" type="datetime-local" name="end_time" required
                               value="<?= $isEdit ? date('Y-m-d\TH:i', strtotime($editing->end_time)) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="cs_status">Status</label>
                        <select class="form-input" id="cs_status" name="status" required>
                            <?php foreach (['scheduled', 'ongoing', 'completed', 'cancelled'] as $st): ?>
                                <option value="<?= $st ?>" <?= ($isEdit && $editing->status === $st) ? 'selected' : '' ?>>
                                    <?= ucfirst($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <footer class="mgmt-form__actions">
                    <button type="submit" class="btn">
                        <?= $isEdit ? 'Save Session' : 'Schedule Session' ?>
                    </button>
                    <?php if ($isEdit): ?>
                        <a href="../pages/classes-management.php" class="btn outline dark">Cancel</a>
                    <?php endif; ?>
                </footer>
            </form>
        </div>
    </section>
<?php
}

function drawClassSessionTable(array $sessions, string $csrf): void
{
?>
    <section class="mgmt-table-section">
        <h2 class="section-title">Scheduled Sessions</h2>
        <div class="card card--flush">
            <table class="table mgmt-table">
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
                            <td><strong><?= htmlspecialchars($s->class_name, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($s->trainer_name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($s->room_name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= date('M d, Y H:i', strtotime($s->start_time)) ?><br>
                                <small class="text-muted">to <?= date('H:i', strtotime($s->end_time)) ?></small>
                            </td>
                            <td>
                                <span class="badge equipment-badge--status--<?= $s->status === 'scheduled' ? 'available' : ($s->status === 'cancelled' ? 'maintenance' : 'reserved') ?>">
                                    <?= htmlspecialchars(ucfirst($s->status), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="mgmt-actions">
                                <a href="../pages/classes-management.php?edit_session=<?= $s->id ?>" class="btn small outline dark">Edit</a>
                                <form action="../actions/action_delete_class_session.php" method="post" onsubmit="return confirm('Delete this session?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $s->id ?>">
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

function drawClassSchedule(array $sessions): void
{
    // A simplified visual representation of the schedule.
    // Instead of a complex matrix, we group sessions by Date.
    $grouped = [];
    foreach ($sessions as $s) {
        $date = date('Y-m-d', strtotime($s->start_time));
        $grouped[$date][] = $s;
    }
    ksort($grouped);
?>
    <section class="mgmt-table-section mt-12">
        <h2 class="section-title">Schedule Overview</h2>
        
        <?php if (empty($grouped)): ?>
            <p class="text-muted">No upcoming sessions.</p>
        <?php else: ?>
            <div class="schedule-overview">
                <?php foreach ($grouped as $date => $daySessions): ?>
                    <section class="card schedule-day-card">
                        <header class="card__header schedule-day-header">
                            <h3 class="schedule-day-title"><?= date('l, F jS', strtotime($date)) ?></h3>
                        </header>
                        <div class="card__body schedule-day-body">
                            <div class="schedule-grid">
                                <?php foreach ($daySessions as $s): ?>
                                    <article class="schedule-item">
                                        <time datetime="<?= date('Y-m-d\TH:i:s', strtotime($s->start_time)) ?>" class="schedule-item__time">
                                            <?= date('H:i', strtotime($s->start_time)) ?> - <?= date('H:i', strtotime($s->end_time)) ?>
                                        </time>
                                        <strong class="schedule-item__name">
                                            <?= htmlspecialchars($s->class_name, ENT_QUOTES, 'UTF-8') ?>
                                        </strong>
                                        <ul class="schedule-item__details">
                                            <li>Trainer: <?= htmlspecialchars($s->trainer_name, ENT_QUOTES, 'UTF-8') ?></li>
                                            <li>Room: <?= htmlspecialchars($s->room_name, ENT_QUOTES, 'UTF-8') ?></li>
                                            <li>Status: <?= ucfirst($s->status) ?></li>
                                        </ul>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php
}
