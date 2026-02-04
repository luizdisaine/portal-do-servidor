<?php 
/** The theme for the Front page */
get_header();
?>
    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-lg-8 me-auto">
            <?php
                if (have_posts()) :
                    while (have_posts()) :
                  the_post();
                  ?>
                  <article id="post-<?php the_ID(); ?>" <?php post_class('row mb-3'); ?>>
                    <div class="col-lg-4">
                      <?php if (has_post_thumbnail()) : ?>
                          <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                              <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                            </a>
                          </div>
                        <?php else : ?>
                          <div class="post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                              <img src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.svg'); ?>" alt="<?php the_title_attribute(); ?>" class="img-fluid">
                            </a>
                          </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-8 d-flex flex-column">
                          <header class="entry-header">
                        <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                      </header>

                      <div class="entry-content">
                      <?php 
                      $excerpt = get_the_excerpt();
                      echo wp_trim_words($excerpt, 30, '...'); // Approximately 200 characters
                      ?>
                      </div>
                      <a href="<?php the_permalink(); ?>" class="btn btn-outline-warning mt-auto mb-3 w-25"><?php _e('Leia mais','servidor2025'); ?></a>
                    </div>
                  </article>
                  <?php
                    wp_reset_postdata(  );
                    endwhile;
                    
                    // Pagination
                    the_posts_navigation();
                    
                else :
                    ?>
                    <p><?php esc_html_e('No posts found.', 'servidor2025'); ?></p>
                    <?php
                endif;
              ?>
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