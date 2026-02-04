<?php
/**
 * Archive template for 'galeria' custom post type
 */
get_header(); ?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-lg-8 me-auto">

        <?php if ( have_posts() ) : ?>
            <div class="galeria-grid">
                <?php while ( have_posts() ) : the_post(); 
                    // Get the related post object from ACF
                    $related_post = get_field('conteudo_de_referencia'); // Update this field name to match your ACF field
                    // Get the title from the related post, or use a fallback
                    $title = '';
                    if ($related_post) {
                        $title = $related_post->post_title;
                    }
                    
                    // Get the gallery images
                    $gallery = get_field('imagens'); // Update this field name to match your ACF gallery field
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('galeria-item mb-3'); ?>>
                        <div class="gallery-head d-flex align-items-center mb-2">
                            <?php if ($title) : ?>
                            <h3 class="galeria-title d-table-cell"><?php echo esc_html($title); ?></h3>
                            <?php if ($related_post) : ?>
                                <a href="<?php echo esc_url(get_permalink($related_post->ID)); ?>" class="btn btn-secondary btn-sm ms-5">
                                    <?php _e('Ver publicação', 'servidor2025'); ?>
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        </div>

                        <?php if ($gallery) : ?>
                            <ul class="galeria-images list-unstyled d-flex flex-wrap gap-2">
                                <?php 
                                // Get only the first 5 images
                                $displayed_images = array_slice($gallery, 0, 5); 
                                foreach ($displayed_images as $image) : ?>
                                    <li class="galeria-image">
                                        <a href="<?php echo esc_url($image['url']); ?>" class="lightbox">
                                            <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" 
                                                 alt="<?php echo esc_attr($image['alt']); ?>">
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <?php if (count($gallery) > 5) : ?>
                                <div class="mt-2">
                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">
                                        <?php _e('View all', 'servidor2025'); ?> (<?php echo count($gallery); ?> <?php _e('images', 'servidor2025'); ?>)
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else : ?>
                            <p>No gallery images found.</p>
                        <?php endif; ?>
                    </article>
                    <hr>
                <?php endwhile; ?>
            </div>

            <?php the_posts_pagination(); ?>

        <?php else : ?>
            <p><?php _e('No galleries found.', 'servidor2025'); ?></p>
        <?php endif; ?>
          </div>
          <div class="col-lg-3">
            <?php           

            // Now call the function to display the sidebar
            servidor2025_display_sidebar(); ?>
          </div>
        </div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

<?php get_footer(); ?>