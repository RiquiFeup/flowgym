<?php

declare(strict_types=1);

function drawBookingHero(int $sessionCount, int $trainerCount, array $categories): void
{
    $focus = !empty($categories)
        ? implode(' · ', array_map('ucfirst', $categories))
        : 'All categories';
?>
    <section class="container pt-nav--tight">
        <header class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">Booking</p>
                <h1 class="display-title" id="booking-heading">
                    Reserve your<br> next class.
                </h1>
                <p class="page-hero__copy lead">
                    Explore the upcoming schedule and book your spot in seconds.
                </p>
            </hgroup>
            <dl class="page-hero__stats">
                <div class="stat-box stat-box--dark">
                    <dt>Upcoming</dt>
                    <dd><?= e($sessionCount) ?> sessions</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Trainers</dt>
                    <dd><?= e($trainerCount) ?> available</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Focus</dt>
                    <dd><?= e($focus) ?></dd>
                </div>
            </dl>
        </header>
    </section>
<?php }

function drawBookingFilters(array $trainers, array $categories, array $levels): void
{ ?>
    <section class="container booking-filters-wrap" id="schedule">
        <form class="filters-bar" id="booking-filters" novalidate>
            <label class="form-input form-input--inline booking-filter--search" for="filter-search">
                <span>Search</span>
                <input id="filter-search" type="search" placeholder="Search class or trainer">
            </label>
            <label class="form-input form-input--inline" for="filter-trainer">
                <span>Trainer</span>
                <select id="filter-trainer">
                    <option value="">All trainers</option>
                    <?php foreach ($trainers as $t): ?>
                        <option value="<?= e($t) ?>"><?= e($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="form-input form-input--inline" for="filter-category">
                <span>Category</span>
                <select id="filter-category">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>"><?= e(ucfirst($c)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="form-input form-input--inline" for="filter-level">
                <span>Level</span>
                <select id="filter-level">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $l): ?>
                        <option value="<?= e($l) ?>"><?= e(ucfirst($l)) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
    </section>
<?php }

function drawBookingSchedule(array $byDay, bool $isLoggedIn, string $role, string $csrf): void
{
    $canBook = $isLoggedIn && $role === 'member';
?>
    <section class="section-shell section-shell--tight booking-schedule">
        <div class="container stack-lg">
            <?php if (empty($byDay)): ?>
                <p class="booking-empty">No upcoming sessions scheduled. Check back soon.</p>
            <?php else: ?>
                <div id="schedule-grid">
                    <?php foreach ($byDay as $date => $sessions): ?>
                        <section class="booking-day" data-date="<?= e($date) ?>">
                            <h2 class="section-title booking-day__title">
                                <?= e(date('l', strtotime($date))) ?>
                                <span class="booking-day__date"><?= e(date('j F', strtotime($date))) ?></span>
                            </h2>
                            <div class="schedule-grid">
                                <?php foreach ($sessions as $s):
                                    $spots      = max(0, $s->capacity - ($s->enrolled_count ?? 0));
                                    $category   = $s->category ?? '';
                                    $isEnrolled = $s->user_enrollment_status === 'enrolled';
                                    $isWaitlist = $s->user_enrollment_status === 'waitlist';
                                    $cardClass  = 'class-card booking-class-card';
                                    if ($category === 'strength') $cardClass .= ' class-card--strength';
                                    if ($category === 'combat')   $cardClass .= ' class-card--combat';
                                    if ($isEnrolled || $isWaitlist) $cardClass .= ' class-card--selected';
                                ?>
                                    <article
                                        class="<?= e($cardClass) ?>"
                                        data-search="<?= e(strtolower(($s->class_name ?? '') . ' ' . ($s->trainer_name ?? ''))) ?>"
                                        data-trainer="<?= e($s->trainer_name ?? '') ?>"
                                        data-category="<?= e($category) ?>"
                                        data-level="<?= e($s->difficulty_level ?? '') ?>"
                                    >
                                        <time class="class-card__time" datetime="<?= e(date('Y-m-d\TH:i', strtotime($s->start_time))) ?>">
                                            <?= e(date('H:i', strtotime($s->start_time))) ?>
                                        </time>
                                        <strong><?= e($s->class_name) ?></strong>
                                        <small><?= e($s->trainer_name) ?> · <?= e($spots) ?> spot<?= $spots !== 1 ? 's' : '' ?></small>

                                        <?php if ($canBook): ?>
                                            <form action="../actions/action_enroll_class.php" method="post" class="booking-card__form">
                                                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                                                <input type="hidden" name="session_id"  value="<?= e($s->id) ?>">
                                                <?php if ($isEnrolled): ?>
                                                    <button type="submit" class="btn outline small">Cancel</button>
                                                <?php elseif ($isWaitlist): ?>
                                                    <button type="submit" class="btn outline small">Leave waitlist</button>
                                                <?php elseif ($spots > 0): ?>
                                                    <button type="submit" class="btn small dark">Book</button>
                                                <?php else: ?>
                                                    <button type="submit" class="btn outline small">Waitlist</button>
                                                <?php endif; ?>
                                            </form>
                                        <?php elseif (!$isLoggedIn): ?>
                                            <a href="../pages/login.php" class="btn outline small">Sign in to book</a>
                                        <?php endif; ?>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
        (function () {
            const search   = document.getElementById('filter-search');
            const trainer  = document.getElementById('filter-trainer');
            const category = document.getElementById('filter-category');
            const level    = document.getElementById('filter-level');
            const grid     = document.getElementById('schedule-grid');

            if (!grid || !search) return;

            function applyFilters() {
                const q  = search.value.toLowerCase().trim();
                const tr = trainer.value;
                const ca = category.value;
                const lv = level.value;

                grid.querySelectorAll('.booking-day').forEach(function (day) {
                    var visible = false;
                    day.querySelectorAll('article[data-search]').forEach(function (card) {
                        var match =
                            (!q  || card.dataset.search.includes(q)) &&
                            (!tr || card.dataset.trainer  === tr) &&
                            (!ca || card.dataset.category === ca) &&
                            (!lv || card.dataset.level    === lv);
                        card.hidden = !match;
                        if (match) visible = true;
                    });
                    day.hidden = !visible;
                });
            }

            [search, trainer, category, level].forEach(function (el) {
                el.addEventListener('input', applyFilters);
            });
        })();
    </script>
<?php }
