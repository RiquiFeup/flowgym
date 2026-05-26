<?php

declare(strict_types=1);

function drawContactForm(string $csrf): void
{ ?>
    <section class="contact-section container">
        <div class="card contact-card">
            <header class="card__header">
                <h2 class="card__title">Contact Us</h2>
                <p class="card__subtitle">Have a question? We'd love to hear from you.</p>
            </header>

            <form action="../actions/action_contact.php" method="post" class="form">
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
                    <button type="submit" class="btn dark full">Send Message</button>
                </footer>
            </form>
        </div>
    </section>
<?php } ?>
