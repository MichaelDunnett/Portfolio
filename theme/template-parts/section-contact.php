<?php
$whatsapp_link = lmp_whatsapp_link();
$email = lmp_get_option('lmp_email_address', 'YOUR EMAIL');
?>
<section class="section contact" id="contact" data-section>
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Contact</p>
            <h2>Ready to elevate your next listing?</h2>
            <p class="lead">Share your project details and receive a tailored quote within 24 hours.</p>
        </div>
        <div class="contact-actions">
            <a class="btn btn-primary" href="<?php echo esc_url($whatsapp_link ? $whatsapp_link : '#'); ?>">WhatsApp</a>
            <a class="btn btn-secondary" href="<?php echo esc_url('mailto:' . antispambot($email)); ?>">Email</a>
        </div>
        <form class="contact-form" data-contact-form novalidate>
            <div class="field">
                <label for="contact-name">Name</label>
                <input id="contact-name" name="name" type="text" required autocomplete="name">
            </div>
            <div class="field">
                <label for="contact-email">Email</label>
                <input id="contact-email" name="email" type="email" required autocomplete="email">
            </div>
            <div class="field">
                <label for="contact-message">Project details</label>
                <textarea id="contact-message" name="message" rows="4" required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Send Enquiry</button>
            <p class="form-status" role="status" aria-live="polite"></p>
            <p class="form-fallback">If the form does not send, email directly at <a href="<?php echo esc_url('mailto:' . antispambot($email)); ?>"><?php echo esc_html(antispambot($email)); ?></a>.</p>
        </form>
    </div>
</section>
