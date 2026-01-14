<section class="section work" id="work" data-section>
    <div class="container">
        <div class="section-header">
            <p class="eyebrow">Featured Work</p>
            <h2>Recent projects with measurable buyer engagement</h2>
        </div>
        <div class="card-grid">
            <?php
            $projects = new WP_Query(array(
                'post_type' => 'project',
                'posts_per_page' => 6,
            ));
            if ($projects->have_posts()) :
                while ($projects->have_posts()) :
                    $projects->the_post();
                    $terms = get_the_terms(get_the_ID(), 'project_type');
                    ?>
                    <article <?php post_class('card project-card'); ?>>
                        <div class="media-frame">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large'); ?>
                            <?php else : ?>
                                <div class="image-placeholder">Featured image placeholder</div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <p class="eyebrow">
                                <?php
                                if (!empty($terms) && !is_wp_error($terms)) {
                                    echo esc_html($terms[0]->name);
                                } else {
                                    esc_html_e('Project Type', 'luxury-media-portfolio');
                                }
                                ?>
                            </p>
                            <h3><?php the_title(); ?></h3>
                            <p><?php echo esc_html(get_the_excerpt()); ?></p>
                            <div class="deliverables" aria-label="Deliverables">
                                <span class="deliverable-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" role="img" aria-hidden="true"><path d="M7 7h10l2 3v7H5v-7l2-3zm5 8a3 3 0 100-6 3 3 0 000 6z" fill="currentColor"/></svg>
                                </span>
                                <span class="deliverable-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" role="img" aria-hidden="true"><path d="M4 6h12v12H4zM18 8l4 2v4l-4 2z" fill="currentColor"/></svg>
                                </span>
                                <span class="deliverable-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" role="img" aria-hidden="true"><path d="M12 4l2 4h4l-3 3 2 5-5-3-5 3 2-5-3-3h4z" fill="currentColor"/></svg>
                                </span>
                                <span class="deliverables-text">Photo, video, drone</span>
                            </div>
                            <a class="btn btn-secondary" href="<?php the_permalink(); ?>">View Case Study</a>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php esc_html_e('Add projects to feature your latest work.', 'luxury-media-portfolio'); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
