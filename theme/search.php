<?php
get_header();
?>
<section class="section">
    <div class="container">
        <h1><?php printf(esc_html__('Search results for: %s', 'luxury-media-portfolio'), esc_html(get_search_query())); ?></h1>
        <?php if (have_posts()) : ?>
            <div class="card-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('card'); ?>>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e('No results found.', 'luxury-media-portfolio'); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
