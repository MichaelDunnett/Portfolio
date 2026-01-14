<section class="section testimonials" data-section>
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Testimonials</p>
            <h2>Trusted by property professionals and luxury hosts</h2>
        </div>
        <div class="testimonial-controls" aria-hidden="false">
            <button type="button" class="btn btn-secondary" data-testimonial-prev aria-label="Previous testimonial">Prev</button>
            <button type="button" class="btn btn-secondary" data-testimonial-next aria-label="Next testimonial">Next</button>
        </div>
        <div class="card-grid testimonial-grid" data-testimonial-grid>
            <?php
            $testimonials = new WP_Query(array(
                'post_type' => 'testimonial',
                'posts_per_page' => 6,
            ));
            if ($testimonials->have_posts()) :
                while ($testimonials->have_posts()) :
                    $testimonials->the_post();
                    ?>
                    <article <?php post_class('card testimonial-card'); ?>>
                        <p class="testimonial-text">"<?php echo esc_html(get_the_content()); ?>"</p>
                        <p class="testimonial-name"><?php the_title(); ?></p>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php esc_html_e('Add testimonials to build trust.', 'luxury-media-portfolio'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
