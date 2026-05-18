<?php

declare(strict_types=1);

function drawLoginForm(Session $session): void
{ ?>
    <section class="auth-shell container pt-nav--compact" aria-labelledby="login-title">
        <article class="card auth-card">
            <header class="card__header auth-card__header">
                <h1 class="card__title" id="login-title">Welcome back</h1>
                <p class="card__subtitle">Log in to manage your classes, bookings, and profile.</p>
            </header>

            <form class="form" action="../actions/action_login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->getCsrf(), ENT_QUOTES, 'UTF-8') ?>">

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
                        <input
                            class="form-input"
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required>
                    </div>
                </fieldset>

                <footer class="form-actions auth-form__actions">
                    <button type="submit" class="btn btn--dark btn--full">Log in</button>
                </footer>
            </form>
        </article>

        <aside class="auth-visual" aria-label="FlowGym training image">
            <figure class="card--media auth-visual__media">
                <img src="../assets/login.png" alt="Athlete training at FlowGym">
                <figcaption class="badge badge--overlay">Move Better. Live Better.</figcaption>
            </figure>
        </aside>
    </section>
<?php } ?>
