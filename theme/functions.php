<?php
if (!defined('ABSPATH')) {
    exit;
}

define('LMP_THEME_VERSION', '1.0.0');

function lmp_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array('height' => 60, 'width' => 200, 'flex-height' => true, 'flex-width' => true));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'luxury-media-portfolio'),
        'footer' => __('Footer Menu', 'luxury-media-portfolio'),
    ));
}
add_action('after_setup_theme', 'lmp_theme_setup');

function lmp_enqueue_assets() {
    $css = get_template_directory_uri() . '/assets/css/theme.css';
    $js = get_template_directory_uri() . '/assets/js/theme.js';
    wp_enqueue_style('lmp-theme', $css, array(), LMP_THEME_VERSION);
    wp_enqueue_script('lmp-theme', $js, array(), LMP_THEME_VERSION, true);
    wp_script_add_data('lmp-theme', 'defer', true);
}
add_action('wp_enqueue_scripts', 'lmp_enqueue_assets');

function lmp_register_cpts() {
    register_post_type('project', array(
        'labels' => array(
            'name' => __('Projects', 'luxury-media-portfolio'),
            'singular_name' => __('Project', 'luxury-media-portfolio'),
        ),
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-camera',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail'),
        'rewrite' => array('slug' => 'projects'),
        'show_in_rest' => true,
    ));

    register_post_type('testimonial', array(
        'labels' => array(
            'name' => __('Testimonials', 'luxury-media-portfolio'),
            'singular_name' => __('Testimonial', 'luxury-media-portfolio'),
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title', 'editor'),
        'rewrite' => array('slug' => 'testimonials'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'lmp_register_cpts');

function lmp_register_taxonomies() {
    register_taxonomy('project_type', array('project'), array(
        'labels' => array(
            'name' => __('Project Type', 'luxury-media-portfolio'),
            'singular_name' => __('Project Type', 'luxury-media-portfolio'),
        ),
        'public' => true,
        'hierarchical' => true,
        'rewrite' => array('slug' => 'project-type'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'lmp_register_taxonomies');

function lmp_customize_register($wp_customize) {
    $wp_customize->add_section('lmp_contact', array(
        'title' => __('Theme Contact Options', 'luxury-media-portfolio'),
        'priority' => 30,
    ));

    $wp_customize->add_setting('lmp_whatsapp_number', array(
        'default' => 'YOUR WHATSAPP NUMBER',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_setting('lmp_email_address', array(
        'default' => 'YOUR EMAIL',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_setting('lmp_primary_cta_label', array(
        'default' => 'Get a Quote',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_setting('lmp_service_area', array(
        'default' => 'Durban South Coast',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('lmp_whatsapp_number', array(
        'label' => __('WhatsApp Number', 'luxury-media-portfolio'),
        'section' => 'lmp_contact',
        'type' => 'text',
    ));

    $wp_customize->add_control('lmp_email_address', array(
        'label' => __('Email Address', 'luxury-media-portfolio'),
        'section' => 'lmp_contact',
        'type' => 'email',
    ));

    $wp_customize->add_control('lmp_primary_cta_label', array(
        'label' => __('Primary CTA Label', 'luxury-media-portfolio'),
        'section' => 'lmp_contact',
        'type' => 'text',
    ));

    $wp_customize->add_control('lmp_service_area', array(
        'label' => __('Service Area Text', 'luxury-media-portfolio'),
        'section' => 'lmp_contact',
        'type' => 'text',
    ));
}
add_action('customize_register', 'lmp_customize_register');

function lmp_get_option($key, $default = '') {
    return get_theme_mod($key, $default);
}

function lmp_whatsapp_link() {
    $number = preg_replace('/[^0-9]/', '', lmp_get_option('lmp_whatsapp_number'));
    if (empty($number)) {
        return '';
    }
    return 'https://wa.me/' . $number;
}

function lmp_output_meta() {
    $title = wp_get_document_title();
    $description = get_bloginfo('description');
    if (is_singular()) {
        $post_excerpt = get_the_excerpt();
        if (!empty($post_excerpt)) {
            $description = $post_excerpt;
        }
    }
    $description = wp_strip_all_tags($description);
    global $wp;
    $url = $wp ? home_url(add_query_arg(array(), $wp->request)) : home_url('/');
    $url = esc_url($url);
    $image = esc_url(home_url('/path-to-og-image.jpg'));

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular() ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . $image . '">' . "\n";

    $schema_person = array(
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => 'YOUR NAME',
        'email' => 'YOUR EMAIL',
        'areaServed' => 'YOUR CITY, COUNTRY',
        'telephone' => 'YOUR WHATSAPP NUMBER',
        'url' => home_url('/'),
    );

    $schema_service = array(
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'YOUR NAME',
        'areaServed' => 'YOUR CITY, COUNTRY',
        'email' => 'YOUR EMAIL',
        'telephone' => 'YOUR WHATSAPP NUMBER',
        'url' => home_url('/'),
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema_person) . '</script>' . "\n";
    echo '<script type="application/ld+json">' . wp_json_encode($schema_service) . '</script>' . "\n";
}
add_action('wp_head', 'lmp_output_meta', 1);

function lmp_seed_content() {
    // Seed core pages and sample content if none exist.
    $home = get_page_by_title('Home');
    if (!$home) {
        $home_id = wp_insert_post(array(
            'post_title' => 'Home',
            'post_status' => 'publish',
            'post_type' => 'page',
        ));
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_id);
    }

    $blog = get_page_by_title('Blog');
    if (!$blog) {
        $blog_id = wp_insert_post(array(
            'post_title' => 'Blog',
            'post_status' => 'publish',
            'post_type' => 'page',
        ));
        update_option('page_for_posts', $blog_id);
    }

    $projects = get_posts(array('post_type' => 'project', 'posts_per_page' => 1));
    if (empty($projects)) {
        for ($i = 1; $i <= 3; $i++) {
            wp_insert_post(array(
                'post_title' => 'Project Showcase ' . $i,
                'post_status' => 'publish',
                'post_type' => 'project',
                'post_excerpt' => 'Short case study excerpt for a premium property listing.',
                'post_content' => 'Detailed project story and deliverables overview.',
            ));
        }
    }

    $testimonials = get_posts(array('post_type' => 'testimonial', 'posts_per_page' => 1));
    if (empty($testimonials)) {
        for ($i = 1; $i <= 3; $i++) {
            wp_insert_post(array(
                'post_title' => 'Client ' . $i,
                'post_status' => 'publish',
                'post_type' => 'testimonial',
                'post_content' => 'Incredible visuals and fast turnaround. Our listings performed immediately.',
            ));
        }
    }
}
add_action('after_switch_theme', 'lmp_seed_content');

function lmp_excerpt_length($length) {
    return 18;
}
add_filter('excerpt_length', 'lmp_excerpt_length');
