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

function drawEquipmentGrid(array $items): void
{ ?>
    <section class="container equipment-section" id="equipment-list">
        <ul class="grid-3 equipment-grid">
            <?php foreach ($items as $item):
                $photo = $item->photo
                    ? htmlspecialchars('../assets/' . $item->photo, ENT_QUOTES, 'UTF-8')
                    : null;
            ?>
                <li>
                    <article class="card equipment-card">
                        <figure class="equipment-card__visual equipment-card__visual--<?= htmlspecialchars($item->type, ENT_QUOTES, 'UTF-8') ?>">
                            <?php if ($photo): ?>
                                <img src="<?= $photo ?>"
                                     alt="<?= htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8') ?>"
                                     class="equipment-card__img">
                            <?php endif; ?>
                        </figure>

                        <div class="equipment-card__body">
                            <header class="equipment-card__header">
                                <h2 class="equipment-card__name">
                                    <?= htmlspecialchars($item->name, ENT_QUOTES, 'UTF-8') ?>
                                </h2>
                                <span class="badge badge--tag equipment-badge--<?= htmlspecialchars($item->type, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($item->type), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </header>

                            <?php if ($item->description): ?>
                                <p class="equipment-card__desc">
                                    <?= htmlspecialchars($item->description, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endif; ?>

                            <footer class="equipment-card__footer">
                                <span class="badge equipment-badge--status--<?= htmlspecialchars($item->status, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars(ucfirst($item->status), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <?php if ($item->total_quantity > 0): ?>
                                    <span class="equipment-card__qty">
                                        <?= $item->total_quantity ?> units
                                    </span>
                                <?php endif; ?>
                            </footer>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php }
