<?php

declare(strict_types=1);

function drawEquipmentHero(): void
{ ?>
    <header class="container pt-nav--tight">
        <section class="page-hero__panel">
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
        </section>
    </header>
<?php }

function drawEquipmentLayout(array $items): void
{ ?>
    <section class="container equipment-layout">

        <aside class="equipment-map card">
            <h2 class="equipment-map__title eyebrow">Floor Plan</h2>
            <svg class="gym-map" viewBox="0 0 360 230" xmlns="http://www.w3.org/2000/svg">

                <rect class="gym-map__room" x="4" y="4" width="96" height="130"/>
                <text class="gym-map__label" x="52" y="58">Studio A</text>
                <text class="gym-map__sublabel" x="52" y="74">East wing · GF</text>
                <text class="gym-map__cap" x="52" y="90">cap. 20</text>

                <rect class="gym-map__room gym-map__room--main" x="104" y="4" width="252" height="130"/>
                <text class="gym-map__label" x="230" y="58">Main Gym Floor</text>
                <text class="gym-map__sublabel" x="230" y="74">Centre · Ground Floor</text>
                <text class="gym-map__cap" x="230" y="90">cap. 40</text>

                <rect class="gym-map__room" x="4" y="138" width="96" height="88"/>
                <text class="gym-map__label" x="52" y="176">Studio B</text>
                <text class="gym-map__sublabel" x="52" y="192">West wing · GF</text>
                <text class="gym-map__cap" x="52" y="208">cap. 15</text>

                <rect class="gym-map__room gym-map__room--upper" x="104" y="138" width="134" height="88"/>
                <text class="gym-map__label" x="171" y="176">Cycling Studio</text>
                <text class="gym-map__sublabel" x="171" y="192">1st Floor</text>
                <text class="gym-map__cap" x="171" y="208">cap. 18</text>

                <rect class="gym-map__entry" x="242" y="138" width="114" height="88"/>
                <text class="gym-map__entry-label" x="299" y="178">Entry /</text>
                <text class="gym-map__entry-label" x="299" y="196">Reception</text>

            </svg>
            <p class="equipment-map__note">Cycling Studio is located on the 1st floor.</p>
        </aside>

        <section class="equipment-list">
            <h2 class="section-title equipment-list__title">Equipment</h2>

            <?php foreach ($items as $entry):
                $item  = $entry['item'];
                $rooms = $entry['rooms'];
            ?>
                <details class="equipment-item card">
                    <summary class="equipment-item__head">
                        <span class="equipment-item__name">
                            <?= htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="equipment-item__toggle">+</span>
                        <span class="equipment-item__badges">
                            <span class="badge badge--tag equipment-badge--<?= htmlspecialchars($item->type, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(ucfirst($item->type), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="badge equipment-badge--status--<?= htmlspecialchars($item->status, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars(ucfirst($item->status), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <strong class="equipment-item__qty">
                                <?= $item->total_quantity ?> units
                            </strong>
                        </span>
                    </summary>

                    <?php if (!empty($rooms)): ?>
                        <ul class="equipment-item__rooms">
                            <?php foreach ($rooms as $room): ?>
                                <li class="equipment-item__room">
                                    <span class="equipment-item__room-name">
                                        <?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="equipment-item__room-qty">
                                        <?= $room['quantity'] ?> units
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="equipment-item__no-rooms">Not assigned to any room.</p>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>
        </section>

    </section>
<?php }
