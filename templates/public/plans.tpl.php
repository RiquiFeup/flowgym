<?php

declare(strict_types=1);

function drawPlansHero(): void
{ ?>
    <section class="container pt-nav--tight">
        <header class="page-hero__panel">
            <hgroup>
                <p class="eyebrow">Membership</p>
                <h1 class="display-title" id="plans-heading">Find your plan.</h1>
                <p class="page-hero__copy lead">
                    Two plans, zero hidden fees. Pick the one that fits your goals and cancel anytime.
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
        </header>
    </section>
<?php }

function drawPlanCards(?Plan $normal, ?Plan $premium): void
{
?>
    <section class="container" id="pricing">
        <h2 class="section-title" id="pricing-heading">Two plans. Full access.</h2>
        <div class="plans-cards-grid">

            <?php if ($normal !== null): ?>
            <article class="plan-card plan-card--normal">
                <header class="plan-card__top">
                    <h3 class="plan-card__label">
                        <?= e(strtoupper($normal->name)) ?>
                        <span>Cancel Anytime</span>
                    </h3>
                </header>

                <div class="plan-card__pricing">
                    <p class="plan-card__price">
                        <strong>€<?= e(number_format($normal->price, 2)) ?></strong>
                        <span>per / mo</span>
                    </p>
                    <p class="plan-card__billed">Billed monthly · no commitment</p>
                </div>

                <ul class="plan-perks">
                    <li class="plan-perk">
                        <span>Group classes</span>
                        <span>Up to 8 / month</span>
                    </li>
                    <li class="plan-perk">
                        <span>Personal training</span>
                        <span>—</span>
                    </li>
                    <li class="plan-perk">
                        <span>Cancel anytime</span>
                        <span class="plan-perk__yes">✓</span>
                    </li>
                </ul>

                <a href="../../pages/auth/register.php?plan=<?= e($normal->id) ?>" class="btn dark full">
                    Get Started
                </a>
            </article>
            <?php endif; ?>

            <?php if ($premium !== null): ?>
            <article class="plan-card plan-card--premium">
                <header class="plan-card__top">
                    <h3 class="plan-card__label">
                        <?= e(strtoupper($premium->name)) ?>
                        <span>Cancel Anytime</span>
                    </h3>
                    <span class="badge badge--tag badge--dark">Best value</span>
                </header>

                <div class="plan-card__pricing">
                    <p class="plan-card__price">
                        <strong>€<?= e(number_format($premium->price, 2)) ?></strong>
                        <span>per / mo</span>
                    </p>
                    <p class="plan-card__billed">Billed monthly · no commitment</p>
                </div>

                <ul class="plan-perks">
                    <li class="plan-perk">
                        <span>Group classes</span>
                        <span>Unlimited</span>
                    </li>
                    <li class="plan-perk">
                        <span>Personal training</span>
                        <span>1 / month</span>
                    </li>
                    <li class="plan-perk">
                        <span>Cancel anytime</span>
                        <span class="plan-perk__yes">✓</span>
                    </li>
                </ul>

                <a href="../../pages/auth/register.php?plan=<?= e($premium->id) ?>" class="btn outline dark full">
                    Get Started
                </a>
            </article>
            <?php endif; ?>

        </div>
    </section>
<?php }

function drawCompareTable(?Plan $normal, ?Plan $premium): void
{
?>
    <section class="container" id="compare">
        <h2 class="section-title" id="compare-heading">Compare in detail.</h2>
        <div class="plans-compare-wrap">
            <table class="table plans-compare-table">
                <thead>
                    <tr>
                        <th scope="col">Feature</th>
                        <th scope="col">Normal</th>
                        <th scope="col" class="col-featured">
                            Premium
                            <span class="badge badge--tag">Best value</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Monthly price</th>
                        <td><?= e($normal ? '€' . number_format($normal->price, 2) . ' / mo' : '—') ?></td>
                        <td class="col-featured"><?= e($premium ? '€' . number_format($premium->price, 2) . ' / mo' : '—') ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Group classes</th>
                        <td>Up to 8 / month</td>
                        <td class="col-featured">Unlimited</td>
                    </tr>
                    <tr>
                        <th scope="row">Personal training</th>
                        <td>—</td>
                        <td class="col-featured">1 session / month</td>
                    </tr>
                    <tr>
                        <th scope="row">Priority booking</th>
                        <td>—</td>
                        <td class="col-featured">✓</td>
                    </tr>
                    <tr>
                        <th scope="row">Shower &amp; changing rooms</th>
                        <td>✓</td>
                        <td class="col-featured">✓</td>
                    </tr>
                    <tr>
                        <th scope="row">Towel service</th>
                        <td>—</td>
                        <td class="col-featured">✓</td>
                    </tr>
                    <tr>
                        <th scope="row">Guest pass</th>
                        <td>—</td>
                        <td class="col-featured">1 / month</td>
                    </tr>
                    <tr>
                        <th scope="row">Dedicated locker</th>
                        <td>—</td>
                        <td class="col-featured">✓</td>
                    </tr>
                    <tr>
                        <th scope="row">Cancel anytime</th>
                        <td>✓</td>
                        <td class="col-featured">✓</td>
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
                <summary>What is the difference between Normal and Premium?</summary>
                <p>The Normal plan gives you access to the gym and up to 8 group classes per month. Premium unlocks unlimited classes and adds one personal training session with a trainer of your choice every month.</p>
            </details>
            <details class="faq-item card">
                <summary>Can I upgrade from Normal to Premium?</summary>
                <p>Yes. You can upgrade any time from your profile page. The new rate kicks in at your next billing cycle with no penalty or joining fee.</p>
            </details>
            <details class="faq-item card">
                <summary>What if I don't use my PT session?</summary>
                <p>Personal training sessions expire at the end of each calendar month and do not roll over. Book yours early to secure your preferred trainer and time slot.</p>
            </details>
            <details class="faq-item card">
                <summary>Are there any joining fees?</summary>
                <p>None. The price you see is the price you pay. There are no setup fees, no contracts, and no surprises — just straightforward monthly billing.</p>
            </details>
        </div>
    </section>
<?php }
