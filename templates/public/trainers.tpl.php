<?php

declare(strict_types=1);

function drawTrainersHero(): void
{ ?>
    <section class="container pt-nav--tight">
        <header class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">The Best Team</p>
                <h1 class="display-title" id="trainers-heading">Our Trainers</h1>
                <p class="page-hero__copy lead">
                    Meet the elite coaches dedicated to helping you break barriers.
                </p>
            </hgroup>
            <dl class="page-hero__stats">
                <div class="stat-box stat-box--dark">
                    <dt>Total Coaches</dt>
                    <dd>09 Trainers</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Experience</dt>
                    <dd>15+ Years</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Certifications</dt>
                    <dd>20+ Active</dd>
                </div>
            </dl>
        </header>
    </section>
<?php }

function drawTrainersFilters(array $specialties, string $filterSearch, string $filterSpecialty): void
{ ?>
    <search class="container">
        <form class="filters-bar trainers-filters" method="get" action="trainers.php">
            <label class="form-input form-input--inline" for="filter-search">
                <span>Search</span>
                <input id="filter-search" name="search" type="search" placeholder="Search coach name" value="<?= e($filterSearch) ?>">
            </label>
            <label class="form-input form-input--inline" for="filter-specialty">
                <span>Specialty</span>
                <select id="filter-specialty" name="specialty">
                    <option value="all" <?= ($filterSpecialty === '' || $filterSpecialty === 'all') ? 'selected' : '' ?>>
                        All specialties
                    </option>
                    <?php foreach ($specialties as $spec) { ?>
                        <option value="<?= e($spec) ?>" <?= $filterSpecialty === $spec ? 'selected' : '' ?>>
                            <?= e(ucfirst($spec)) ?>
                        </option>
                    <?php } ?>
                </select>
            </label>
            <button type="submit" class="btn">Filter</button>
        </form>
    </search>
<?php }

function drawTrainersList(array $trainers): void
{ ?>
    <section class="container trainers-list-section">
        <ul class="trainers-grid grid-3">
            <?php foreach ($trainers as $trainer) {
                $photoSrc = $trainer->photo
                    ? '../../assets/' . $trainer->photo
                    : '../../assets/profile-avatar.png';
            ?>
                <li>
                    <article class="trainer-card card card--bare">
                        <a href="../../pages/trainer/trainer_profile.php?id=<?= e($trainer->id) ?>">
                            <figure class="trainer-card__figure card--media">
                                <img
                                    src="<?= e($photoSrc) ?>"
                                    alt="Photo of <?= e($trainer->name) ?>"
                                    class="trainer-card__img" />

                                <span class="badge badge--overlay badge--trainer trainer-card__badge">
                                    <?= e($trainer->name) ?>
                                </span>
                            </figure>
                        </a>
                    </article>
                </li>
            <?php } ?>
        </ul>
    </section>
<?php } ?>