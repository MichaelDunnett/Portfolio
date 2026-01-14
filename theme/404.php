<?php
get_header();
?>
<section class="section">
    <div class="container">
        <h1><?php esc_html_e('Page not found', 'luxury-media-portfolio'); ?></h1>
        <p><?php esc_html_e('The page you are looking for does not exist. Try searching or return home.', 'luxury-media-portfolio'); ?></p>
        <?php get_search_form(); ?>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to Home', 'luxury-media-portfolio'); ?></a>
    </div>
</section>
<?php
get_footer();
