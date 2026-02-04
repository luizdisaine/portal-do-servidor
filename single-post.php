<?php 
/** The theme for the Front page */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-lg-8 me-auto">
            <article id="<?php echo $post->ID ?>">
            <h1><?php the_title(); ?></h1>
            <?php 
            if (has_post_thumbnail()) : ?>
                          <div class="post-thumbnail mb-2">
                            <a href="<?php the_permalink(); ?>">
                              <?php the_post_thumbnail('large', array('class' => 'img-fluid align-left')); ?>
                            </a>
                          </div>
                        <?php else : ?>
                          <div class="post-thumbnail mb-2">
                            <a href="<?php the_permalink(); ?>">
                              <img src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.svg'); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid">
                            </a>
                          </div>
                        <?php endif;
            
            the_content(); ?>
            </article>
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