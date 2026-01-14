<?php
get_header();
?>
<section class="section">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article <?php post_class('content'); ?>>
                <p class="eyebrow"><?php echo esc_html(get_the_date()); ?></p>
                <h1><?php the_title(); ?></h1>
                <div class="content-body">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</section>
<?php
get_footer();
