<?php
$whatsapp_link = lmp_whatsapp_link();
$email = lmp_get_option('lmp_email_address', 'YOUR EMAIL');
?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <h2 class="footer-title"><?php bloginfo('name'); ?></h2>
            <p class="footer-area"><?php echo esc_html(lmp_get_option('lmp_service_area', 'Durban South Coast')); ?></p>
            <div class="footer-social">
                <a href="#" aria-label="Instagram">Instagram</a>
                <a href="#" aria-label="LinkedIn">LinkedIn</a>
                <a href="#" aria-label="YouTube">YouTube</a>
            </div>
        </div>
        <div class="footer-nav">
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'menu_class' => 'footer-menu',
                    'container' => false,
                ));
            } else {
                ?>
                <ul class="footer-menu">
                    <li><a href="#services"><?php esc_html_e('Services', 'luxury-media-portfolio'); ?></a></li>
                    <li><a href="#work"><?php esc_html_e('Work', 'luxury-media-portfolio'); ?></a></li>
                    <li><a href="#pricing"><?php esc_html_e('Pricing', 'luxury-media-portfolio'); ?></a></li>
                    <li><a href="#contact"><?php esc_html_e('Contact', 'luxury-media-portfolio'); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </div>
        <div class="footer-meta">
            <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'luxury-media-portfolio'); ?></p>
        </div>
    </div>
</footer>

<div class="mobile-bar" role="navigation" aria-label="Quick actions">
    <a class="btn btn-primary" href="<?php echo esc_url($whatsapp_link ? $whatsapp_link : '#contact'); ?>">
        <?php esc_html_e('WhatsApp Me', 'luxury-media-portfolio'); ?>
    </a>
    <a class="btn btn-secondary" href="<?php echo esc_url('mailto:' . antispambot($email)); ?>">
        <?php esc_html_e('Email Me', 'luxury-media-portfolio'); ?>
    </a>
</div>

<a class="floating-whatsapp" href="<?php echo esc_url($whatsapp_link ? $whatsapp_link : '#contact'); ?>" aria-label="WhatsApp">
    <span>WhatsApp</span>
</a>

<?php wp_footer(); ?>
</body>
</html>
