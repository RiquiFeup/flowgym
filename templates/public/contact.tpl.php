<?php

declare(strict_types=1);

function drawContactForm(string $csrf): void
{ ?>
    <section class="container pt-nav--compact">
        <header class="page-hero__panel page-hero__panel--contact">
            <hgroup>
                <p class="eyebrow">Contact</p>
                <h1 class="display-title">Get in touch.</h1>
                <p class="page-hero__copy lead">
                    Have a question? We'd love to hear from you. Fill out the form below and we'll get back to you as soon as possible.
                </p>
            </hgroup>
        </header>
    </section>

    <section class="auth-shell contact-section container">
        <article class="card auth-card">
            <form action="../../actions/public/action_contact.php" method="post" class="form">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">

                <div class="form-row--two">
                    <div class="form-group">
                        <label class="form-label" for="name">Name <span class="form-label__optional">*</span></label>
                        <input class="form-input" id="name" type="text" name="name" required placeholder="John Doe">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email <span class="form-label__optional">*</span></label>
                        <input class="form-input" id="email" type="email" name="email" required placeholder="john@example.com">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Subject</label>
                    <input class="form-input" id="subject" type="text" name="subject" placeholder="How can we help?">
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Message <span class="form-label__optional">*</span></label>
                    <textarea class="form-input" id="message" name="message" required rows="5" placeholder="Write your message here..."></textarea>
                </div>

                <footer class="form-actions">
                    <button type="submit" class="btn">Send Message</button>
                </footer>
            </form>
        </article>

        <aside class="auth-visual">
            <figure class="card--media auth-visual__media">
                <img src="../../assets/login.png" alt="Athlete training at FlowGym">
            </figure>
        </aside>
    </section>
<?php } ?>