<?php

declare(strict_types=1);

function drawPlansHero(): void
{ ?>
    <header class="container pt-nav--tight">
        <section class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">Membership</p>
                <h1 class="display-title" id="plans-heading">Find your plan.</h1>
                <p class="page-hero__copy lead">
                    No hidden fees. Commit for a year and save 40%, or stay flexible month to month.
                </p>
            </hgroup>
            <dl class="page-hero__stats">
                <div class="stat-box stat-box--dark">
                    <dt>Members</dt>
                    <dd>300+</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Classes / week</dt>
                    <dd>38</dd>
                </div>
                <div class="stat-box stat-box--dark">
                    <dt>Open daily</dt>
                    <dd>17 h</dd>
                </div>
            </dl>
        </section>
    </header>
<?php }

function drawPlanCards(array $plans): void
{
    usort($plans, function (Plan $a, Plan $b) {
        if ($a->access_level !== $b->access_level) {
            return $a->access_level === 'premium' ? -1 : 1;
        }
        return $b->duration_months <=> $a->duration_months;
    });
?>
    <section class="container" id="pricing">
        <h2 class="section-title" id="pricing-heading">Two plans. Full access.</h2>
        <div class="plans-cards-grid">
            <?php foreach ($plans as $plan):
                $isYearly = $plan->duration_months >= 12;
                $modifier = $isYearly ? 'yearly' : 'monthly';
                $billedNote = $isYearly
                    ? 'Billed €' . number_format($plan->price * 12, 2) . ' per year'
                    : 'Billed monthly · no commitment';
            ?>
                <article class="plan-card plan-card--<?= $modifier ?>">
                    <div class="plan-card__top">
                        <h3 class="plan-card__label">
                            <?= htmlspecialchars(strtoupper($plan->name), ENT_QUOTES, 'UTF-8') ?>
                            <span><?= $isYearly ? '(40% off)' : '(Cancel Anytime)' ?></span>
                        </h3>
                        <?php if ($plan->access_level === 'premium'): ?>
                            <span class="badge badge--tag <?= $isYearly ? 'badge--dark' : '' ?>">Best value</span>
                        <?php endif; ?>
                    </div>

                    <div class="plan-card__pricing">
                        <p class="plan-card__price">
                            <strong>€<?= number_format($plan->getPricePerMonth(), 2) ?></strong>
                            <span>per / mo</span>
                        </p>
                        <p class="plan-card__billed"><?= htmlspecialchars($billedNote, ENT_QUOTES, 'UTF-8') ?></p>
                    </div>

                    <?php if ($plan->description): ?>
                        <p class="plan-card__desc"><?= htmlspecialchars($plan->description, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <a href="../pages/register.php?plan=<?= $plan->id ?>"
                       class="btn <?= $isYearly ? 'outline dark' : 'dark full' ?>">
                        <?= $isYearly ? 'Start 1 Month Free' : 'Get Started' ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php }

function drawCompareTable(array $plans): void
{
    $grouped = [];
    foreach ($plans as $plan) {
        $billing = $plan->duration_months >= 12 ? 'yearly' : 'monthly';
        $grouped[$plan->access_level][$billing] = $plan;
    }
    krsort($grouped);
?>
    <section class="container" id="compare">
        <h2 class="section-title" id="compare-heading">Compare in detail.</h2>
        <div class="plans-compare-wrap">
            <table class="table plans-compare-table">
                <thead>
                    <tr>
                        <th scope="col">Plan</th>
                        <th scope="col">Monthly</th>
                        <th scope="col" class="col-featured">
                            Yearly
                            <span class="badge badge--tag">Save 40%</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grouped as $level => $row):
                        $monthly = $row['monthly'] ?? null;
                        $yearly  = $row['yearly']  ?? null;
                    ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars(ucfirst($level), ENT_QUOTES, 'UTF-8') ?></th>
                            <td><?= $monthly ? '€' . number_format($monthly->getPricePerMonth(), 2) . ' / mo' : '—' ?></td>
                            <td class="col-featured"><?= $yearly ? '€' . number_format($yearly->getPricePerMonth(), 2) . ' / mo' : '—' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <th scope="row">Group classes</th>
                        <td>Unlimited</td>
                        <td class="col-featured">Unlimited</td>
                    </tr>
                    <tr>
                        <th scope="row">Personal training</th>
                        <td>1 session / month</td>
                        <td class="col-featured">1 session / month</td>
                    </tr>
                    <tr>
                        <th scope="row">First month free</th>
                        <td>—</td>
                        <td class="col-featured">✓</td>
                    </tr>
                    <tr>
                        <th scope="row">Commitment</th>
                        <td>None — cancel anytime</td>
                        <td class="col-featured">12 months</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
<?php }

function drawFaq(): void
{ ?>
    <section class="container" id="faq">
        <h2 class="section-title" id="faq-heading">Common questions.</h2>
        <div class="faq-grid">
            <details class="faq-item card">
                <summary>Can I cancel my yearly plan early?</summary>
                <p>Yearly plans run for 12 months and cannot be cancelled early. You can freeze your membership for up to 2 months per year at no extra cost. If you're unsure, start with monthly — you can always upgrade.</p>
            </details>
            <details class="faq-item card">
                <summary>What if I don't use my PT session?</summary>
                <p>Personal training sessions expire at the end of each calendar month and do not roll over. Book yours early to secure your preferred trainer and time slot.</p>
            </details>
            <details class="faq-item card">
                <summary>Are there any joining fees?</summary>
                <p>None. The price you see is the price you pay. Yearly members also receive their first month completely free — no credit card required to get started.</p>
            </details>
            <details class="faq-item card">
                <summary>Can I switch from Monthly to Yearly?</summary>
                <p>Yes. Upgrade any time from your profile page. The yearly rate kicks in at your next billing cycle and the 40% saving applies immediately.</p>
            </details>
        </div>
    </section>
<?php }
