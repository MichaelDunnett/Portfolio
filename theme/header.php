<?php
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<a class="skip-link" href="#main"><?php esc_html_e('Skip to content', 'luxury-media-portfolio'); ?></a>
<header class="site-header" id="top">
    <div class="container header-inner">
        <div class="site-brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
            <span class="site-tagline"><?php bloginfo('description'); ?></span>
        </div>
        <button class="nav-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
            <?php esc_html_e('Menu', 'luxury-media-portfolio'); ?>
        </button>
        <nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e('Primary', 'luxury-media-portfolio'); ?>">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-list',
                    'container' => false,
                ));
            } else {
                ?>
                <ul class="nav-list">
                    <li><a class="nav-link" href="#work"><?php esc_html_e('Work', 'luxury-media-portfolio'); ?></a></li>
                    <li><a class="nav-link" href="#services"><?php esc_html_e('Services', 'luxury-media-portfolio'); ?></a></li>
                    <li><a class="nav-link" href="#pricing"><?php esc_html_e('Pricing', 'luxury-media-portfolio'); ?></a></li>
                    <li><a class="nav-link" href="#about"><?php esc_html_e('About', 'luxury-media-portfolio'); ?></a></li>
                    <li><a class="nav-link" href="#contact"><?php esc_html_e('Contact', 'luxury-media-portfolio'); ?></a></li>
                </ul>
                <?php
            }
            ?>
        </nav>
        <a class="btn btn-primary header-cta" href="#contact">
            <?php echo esc_html(lmp_get_option('lmp_primary_cta_label', 'Get a Quote')); ?>
        </a>
    </div>
</header>
<main id="main" class="site-main">
