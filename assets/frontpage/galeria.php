
<!-- Gallery Section -->
 <?php
            // Get all published posts and pages
            $args = array(
              'post_type' => array('galeria'),
              'post_status' => 'publish',
              'posts_per_page' => 12,
              'orderby' => 'date',
              'order' => 'DESC'
            );

            $gallery_items = new WP_Query($args);
            ?>
    <?php if ($gallery_items->have_posts()) : ?>
        <!-- Section Title -->
        <section id="gallery" class="gallery section">

      <div class="container section-title" data-aos="fade-up">
        <h2><?php _e('Galeria','servidor2025'); ?></h2>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "centeredSlides": true,
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 0
                },
                "768": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                },
                "1200": {
                  "slidesPerView": 5,
                  "spaceBetween": 20
                }
              }
            }
          </script>
          <div class="swiper-wrapper align-items-center">
            <?php
                    while ($gallery_items->have_posts()) : $gallery_items->the_post();
                    $image_url = '';
                    $image_alt = get_the_title();
                    $post_slug = get_post_field('post_name');
                    
                    // First try to get the first attached image
                    $args = array(
                      'post_type' => 'attachment',
                      'post_mime_type' => 'image',
                      'posts_per_page' => 1,
                      'post_parent' => get_the_ID(),
                      'order' => 'ASC'
                    );

                    $attachments = get_children($args);
                    if (!empty($attachments)) {
                      $attachment = array_shift($attachments);
                      $image_url = wp_get_attachment_url($attachment->ID);
                      $image_alt = get_post_meta($attachment->ID, '_wp_attachment_image_alt', true) ?: get_the_title();
                    } else {
                      // If no attached images, fall back to featured image
                      if (has_post_thumbnail()) {
                        $thumb_id = get_post_thumbnail_id();
                        $image_url = wp_get_attachment_url($thumb_id);
                      }
                    }
                    
                    // Only create a slide if we found an image
                    if (!empty($image_url)) :
                      ?>
                      <div class="swiper-slide">
                      <a href="<?php echo esc_url(get_permalink()); ?>">
                        <img src="<?php echo esc_url($image_url); ?>" class="img-fluid" alt="<?php echo esc_attr($image_alt); ?>">
                      </a>
                      </div>
                      <?php
                    endif;
                    endwhile;
                    wp_reset_postdata();
            ?>
          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Gallery Section -->
    <?php endif; ?>