<?php 
/** The theme for the Front page */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
<?php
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
                            
                        <?php endif; ?>
                        </div>

                        <?php if ($gallery) : ?>
                            <ul class="galeria-images list-unstyled d-flex flex-wrap gap-2">
                                <?php 
                                // Get only the first 5 images
                                foreach ($gallery as $image) : ?>
                                    <li class="galeria-image">
                                        <a href="<?php echo esc_url($image['url']); ?>" class="lightbox">
                                            <img src="<?php echo esc_url($image['sizes']['thumbnail']); ?>" 
                                                 alt="<?php echo esc_attr($image['alt']); ?>">
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            
                            
                    <?php endif; ?>
                    <?php if ($related_post) : ?>
                                <a href="<?php echo esc_url(get_permalink($related_post->ID)); ?>" class="btn btn-secondary btn-sm ms-0 mt-3">
                                    <?php _e('Ver publicação de referência', 'servidor2025'); ?>
                                </a>
                            <?php endif; ?>
                    </article>
        </div></div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>