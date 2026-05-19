<?php

declare(strict_types=1);

function drawManagementHero(): void
{ ?>
    <header class="container pt-nav--tight">
        <section class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">Admin</p>
                <h1 class="display-title" id="mgmt-heading">Equipment Management</h1>
                <p class="page-hero__copy lead">Add, edit or remove equipment and manage room assignments.</p>
            </hgroup>
            <a href="../pages/equipment.php" class="btn outline dark">View Public Page</a>
        </section>
    </header>
<?php }

function drawEquipmentForm(?Equipment $editing, array $rooms, array $assignments, string $csrf): void
{
    $isEdit    = $editing !== null;
    $action    = $isEdit ? '../actions/action_save_equipment.php' : '../actions/action_save_equipment.php';
    $title     = $isEdit ? 'Edit Equipment' : 'Add Equipment';
    $assignMap = [];
    foreach ($assignments as $row) {
        $assignMap[(int)$row['id']] = (int)$row['quantity'];
    }
?>
    <section class="container mgmt-form-section">
        <div class="card mgmt-form-card">
            <h2 class="card__title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
            <form action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>"
                  method="post"
                  enctype="multipart/form-data"
                  class="mgmt-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $editing->id ?>">
                <?php endif; ?>

                <div class="mgmt-form__fields">
                    <label class="form-input" for="name">
                        <span>Name</span>
                        <input id="name" type="text" name="name" required
                               value="<?= $isEdit ? htmlspecialchars($editing->name, ENT_QUOTES, 'UTF-8') : '' ?>">
                    </label>

                    <label class="form-input" for="type">
                        <span>Type</span>
                        <select id="type" name="type" required>
                            <?php foreach (['cardio', 'strength', 'flexibility', 'other'] as $t): ?>
                                <option value="<?= $t ?>" <?= ($isEdit && $editing->type === $t) ? 'selected' : '' ?>>
                                    <?= ucfirst($t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="form-input" for="status">
                        <span>Status</span>
                        <select id="status" name="status" required>
                            <?php foreach (['available', 'reserved', 'maintenance'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($isEdit && $editing->status === $s) ? 'selected' : '' ?>>
                                    <?= ucfirst($s) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="form-input form-input--full" for="description">
                        <span>Description</span>
                        <textarea id="description" name="description" rows="2"><?= $isEdit ? htmlspecialchars($editing->description ?? '', ENT_QUOTES, 'UTF-8') : '' ?></textarea>
                    </label>

                    <label class="form-input form-input--full" for="photo">
                        <span>Photo <?= ($isEdit && $editing->photo) ? '(leave blank to keep current)' : '(optional)' ?></span>
                        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                    </label>
                </div>

                <?php if (!empty($rooms)): ?>
                    <fieldset class="mgmt-form__rooms">
                        <legend>Units per Room</legend>
                        <div class="mgmt-rooms-grid">
                            <?php foreach ($rooms as $room): ?>
                                <label class="form-input form-input--inline" for="qty_<?= $room->id ?>">
                                    <span><?= htmlspecialchars($room->name, ENT_QUOTES, 'UTF-8') ?></span>
                                    <input id="qty_<?= $room->id ?>"
                                           type="number" name="quantities[<?= $room->id ?>]"
                                           min="0" value="<?= $assignMap[$room->id] ?? 0 ?>">
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                <?php endif; ?>

                <div class="mgmt-form__actions">
                    <button type="submit" class="btn">
                        <?= $isEdit ? 'Save Changes' : 'Add Equipment' ?>
                    </button>
                    <?php if ($isEdit): ?>
                        <a href="../pages/equipment-management.php" class="btn outline dark">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </section>
<?php }

function drawEquipmentTable(array $items, string $csrf): void
{ ?>
    <section class="container mgmt-table-section">
        <h2 class="section-title">All Equipment</h2>
        <div class="card" style="padding: 0; overflow: hidden;">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Type</th>
                        <th scope="col">Status</th>
                        <th scope="col">Units</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge badge--tag equipment-badge--<?= htmlspecialchars($item->type, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($item->type), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge equipment-badge--status--<?= htmlspecialchars($item->status, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($item->status), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= $item->total_quantity ?></td>
                            <td class="mgmt-actions">
                                <a href="../pages/equipment-management.php?edit=<?= $item->id ?>"
                                   class="btn small outline dark">Edit</a>
                                <form action="../actions/action_delete_equipment.php" method="post"
                                      onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($item->name), ENT_QUOTES, 'UTF-8') ?>?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id" value="<?= $item->id ?>">
                                    <button type="submit" class="btn small dark">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php }
