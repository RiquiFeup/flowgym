<?php

declare(strict_types=1);

function drawTrainersHero(): void
{ ?>
    <header class="container pt-nav--tight">
        <section class="page-hero__panel">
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
        </section>
    </header>
<?php }

function drawTrainersFilters(): void
{ ?>
    <search class="container">
        <form class="filters-bar trainers-filters">
            <label class="form-input form-input--inline" for="filter-search">
                <span>Search</span>
                <input id="filter-search" type="search" placeholder="Search coach name">
            </label>
            <label class="form-input form-input--inline" for="filter-specialty">
                <span>Specialty</span>
                <select id="filter-specialty">
                    <option value="" disabled selected hidden>E.g. Yoga, HIIT, Strength...</option>
                    <option value="all">All specialties</option>
                    <option value="yoga">Yoga</option>
                    <option value="hiit">HIIT</option>
                    <option value="strength">Strength</option>
                </select>
            </label>
        </form>
    </search>
<?php }

function drawTrainersList(array $trainers): void
{ ?>
    <section class="container trainers-list-section">
        <ul class="trainers-grid grid-3">
            <?php foreach ($trainers as $trainer) { 
                $photo_src = $trainer->photo 
                    ? htmlspecialchars('../assets/' . $trainer->photo, ENT_QUOTES, 'UTF-8') 
                    : '../assets/profile-avatar.png';
            ?>
                <li>
                    <article class="trainer-card card card--bare">
                        <a href="../pages/trainer-profile.php?id=<?= $trainer->id ?>" 
                           class="trainer-card__link" 
                           aria-label="View <?= htmlspecialchars($trainer->name, ENT_QUOTES, 'UTF-8') ?>'s profile">
                           
                            <figure class="trainer-card__figure card--media">
                                <img src="<?= $photo_src ?>" 
                                     alt="Photo of <?= htmlspecialchars($trainer->name, ENT_QUOTES, 'UTF-8') ?>" 
                                     class="trainer-card__img" />
                                
                                <span class="badge badge--overlay badge--trainer trainer-card__badge">
                                    <?= htmlspecialchars($trainer->name, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </figure>
                        </a>
                    </article>
                </li>
            <?php } ?>
        </ul>
    </section>
<?php } ?>
