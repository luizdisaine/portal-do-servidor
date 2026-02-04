<?php 
/** The theme for the Front page */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <div class="col-lg-12 mb-4">
            <header class="archive-header">
              <h1 class="archive-title">
                <?php
                if (is_category()) {
                  echo single_cat_title('Category: ', false);
                } elseif (is_tag()) {
                  echo single_tag_title('Tag: ', false);
                } elseif (is_date()) {
                  if (is_day()) {
                    echo 'Archives for ' . get_the_date();
                  } elseif (is_month()) {
                    echo 'Archives for ' . get_the_date('F Y');
                  } elseif (is_year()) {
                    echo 'Archives for ' . get_the_date('Y');
                  }
                } else {
                  echo 'Archives';
                }
                ?>
              </h1>
            </header>
          </div>

          <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
              <div class="col-lg-4 col-md-6 mb-4">
                <article id="post-<?php the_ID(); ?>" <?php post_class('archive-item'); ?>>
                  <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                      <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                      </a>
                    </div>
                  <?php endif; ?>
                  <header class="entry-header">
                    <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div class="entry-meta">
                      <span class="posted-on"><?php the_time('F j, Y'); ?></span>
                      <span class="byline"> by <?php the_author(); ?></span>
                    </div>
                  </header>
                  <div class="entry-summary">
                    <?php the_excerpt(); ?>
                  </div>
                  <footer class="entry-footer">
                    <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                  </footer>
                </article>
              </div>
            <?php endwhile; ?>
            
            <div class="col-12">
              <div class="pagination">
                <?php the_posts_pagination(array(
                  'mid_size' => 2,
                  'prev_text' => '&laquo; Previous',
                  'next_text' => 'Next &raquo;',
                )); ?>
              </div>
            </div>
          <?php else : ?>
            <div class="col-12">
              <p>No posts found.</p>
            </div>
          <?php endif; ?>
        </div></div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>