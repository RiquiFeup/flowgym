<?php

declare(strict_types=1);

function drawLoginForm(Session $session): void
{ ?>
    <section class="auth-shell container pt-nav--compact">
        <article class="card auth-card">
            <header class="card__header auth-card__header">
                <h1 class="card__title" id="login-title">Welcome back</h1>
                <p class="card__subtitle">Log in to manage your classes, bookings, and profile.</p>
            </header>

            <form class="form" action="/actions/auth/action_login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">

                <fieldset class="form-fieldset">
                    <legend class="form-legend">Account credentials</legend>

                    <div class="form-group">
                        <label class="form-label" for="identifier">Email or username</label>
                        <input
                            class="form-input"
                            type="text"
                            id="identifier"
                            name="identifier"
                            autocomplete="username"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="form-input-wrap form-input--suffixed">
                            <input
                                class="form-input"
                                type="password"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required>
                            <button type="button"
                                    class="form-input-toggle"
                                    >Show</button>
                        </div>
                    </div>
                </fieldset>

                <footer class="form-actions auth-form__actions">
                    <button type="submit" class="btn btn--dark btn--full">Log in</button>
                </footer>
            </form>

            <p class="card__subtitle card__subtitle--right">
                New to FlowGym?
                <a href="/pages/auth/register.php"><strong>Create your account</strong></a>
            </p>
        </article>

        <aside class="auth-visual">
            <figure class="card--media auth-visual__media">
                <img src="/assets/login.png" alt="Athlete training at FlowGym">
                <figcaption class="badge badge--overlay">Move Better. Live Better.</figcaption>
            </figure>
        </aside>
    </section>
<?php } ?>

<?php function drawRegisterForm(Session $session): void
{ ?>
    <section class="auth-shell container pt-nav--compact">
        <article class="card auth-card">
            <header class="card__header auth-card__header">
                <h1 class="card__title" id="register-title">Create your account</h1>
                <p class="card__subtitle">Join FlowGym to book classes, track your plan, and manage your profile.</p>
            </header>

            <form class="form" action="/actions/auth/action_register.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= e($session->getCsrf()) ?>">

                <fieldset class="form-fieldset">
                    <legend class="form-legend">Profile details</legend>

                    <div class="form-row form-row--two">
                        <div class="form-group">
                            <label class="form-label" for="name">Full name</label>
                            <input
                                class="form-input"
                                type="text"
                                id="name"
                                name="name"
                                autocomplete="name"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="username">Username</label>
                            <input
                                class="form-input"
                                type="text"
                                id="username"
                                name="username"
                                autocomplete="username"
                                required>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-fieldset">
                    <legend class="form-legend">Account credentials</legend>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input
                            class="form-input"
                            type="email"
                            id="email"
                            name="email"
                            autocomplete="email"
                            required>
                    </div>

                    <div class="form-row form-row--two">
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <div class="form-input-wrap form-input--suffixed">
                                <input
                                    class="form-input"
                                    type="password"
                                    id="password"
                                    name="password"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required>
                                <button type="button" class="form-input-toggle">Show</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirm">Confirm password</label>
                            <div class="form-input-wrap form-input--suffixed">
                                <input
                                    class="form-input"
                                    type="password"
                                    id="password_confirm"
                                    name="password_confirm"
                                    autocomplete="new-password"
                                    minlength="8"
                                    required>
                                <button type="button" class="form-input-toggle">Show</button>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <footer class="form-actions auth-form__actions">
                    <button type="submit" class="btn btn--dark btn--full">Create account</button>
                </footer>
            </form>

            <p class="card__subtitle card__subtitle--right">
                Already have an account?
                <a href="/pages/auth/login.php"><strong>Log in</strong></a>
            </p>
        </article>

        <aside class="auth-visual">
            <figure class="card--media auth-visual__media">
                <img src="/assets/login.png" alt="Athlete training at FlowGym">
                <figcaption class="badge badge--overlay">Move Better. Live Better.</figcaption>
            </figure>
        </aside>
    </section>
<?php } ?>
