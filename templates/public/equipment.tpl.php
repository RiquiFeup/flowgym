<?php

declare(strict_types=1);

function drawEquipmentHero(): void
{ ?>
    <section class="container pt-nav--tight">
        <header class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">Facilities</p>
                <h1 class="display-title" id="equipment-heading">Our Equipment</h1>
                <p class="page-hero__copy lead">
                    Top-tier machines and tools, maintained for performance and safety.
                </p>
            </hgroup>
            <dl class="page-hero__stats">
                <div class="stat-box stat-box--dark">
                    <dt>Cardio</dt>
                    <dd>3 types</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Strength</dt>
                    <dd>4 types</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Flexibility</dt>
                    <dd>1 type</dd>
                </div>
            </dl>
        </header>
    </section>
<?php }

function drawEquipmentLayout(array $items): void
{ ?>
    <section class="container equipment-layout">

        <aside class="equipment-map card">
            <h2 class="equipment-map__title eyebrow">Floor Plan</h2>
            <object class="gym-map"
                    data="../../assets/map.svg"
                    type="image/svg+xml">
            </object>
            <p class="equipment-map__note">Cycling Studio is located on the 1st floor.</p>
        </aside>

        <section class="equipment-list">
            <h2 class="section-title equipment-list__title">Equipment</h2>

            <div class="equipment-search-bar">
                <label class="form-input form-input--inline equipment-search-bar__search" for="equipment-search">
                    <span>Search</span>
                    <input id="equipment-search" type="search" placeholder="Search equipment...">
                </label>
                <label class="form-input form-input--inline" for="equipment-type-filter">
                    <span>Type</span>
                    <select id="equipment-type-filter">
                        <option value="">All types</option>
                        <option value="cardio">Cardio</option>
                        <option value="strength">Strength</option>
                        <option value="flexibility">Flexibility</option>
                        <option value="other">Other</option>
                    </select>
                </label>
            </div>

            <ul class="equipment-items-list" id="equipment-items-list">
            <?php foreach ($items as $entry):
                $item  = $entry['item'];
                $rooms = $entry['rooms'];
            ?>
                <details class="equipment-item card">
                    <summary class="equipment-item__head">
                        <span class="equipment-item__name">
                            <?= e($item->name) ?>
                        </span>
                        <span class="equipment-item__toggle">+</span>
                        <span class="equipment-item__badges">
                            <span class="badge badge--tag equipment-badge--<?= e($item->type) ?>">
                                <?= e(ucfirst($item->type)) ?>
                            </span>
                            <span class="badge equipment-badge--status--<?= e($item->status) ?>">
                                <?= e(ucfirst($item->status)) ?>
                            </span>
                            <strong class="equipment-item__qty">
                                <?= e($item->total_quantity) ?> units
                            </strong>
                        </span>
                    </summary>

                    <?php if (!empty($rooms)): ?>
                        <ul class="equipment-item__rooms">
                            <?php foreach ($rooms as $room): ?>
                                <li class="equipment-item__room">
                                    <span class="equipment-item__room-name">
                                        <?= e($room['name']) ?>
                                    </span>
                                    <span class="equipment-item__room-qty">
                                        <?= e($room['quantity']) ?> units
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="equipment-item__no-rooms">Not assigned to any room.</p>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>
            </ul>
        </section>

    </section>
<?php }
