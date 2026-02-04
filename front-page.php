<?php
get_header();
?>
  <main class="main">

    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section">

      <div class="container">

        <div class="row gy-4">

          <?php
          // Check if there's a menu assigned to the "shortcut" location
          if (has_nav_menu('shortcuts')) {
            // Get menu items from "shortcut" location
            $menu_items = wp_get_nav_menu_items(get_nav_menu_locations()['shortcuts']);
            
            // Icons to use for menu items (will cycle through these)
            $icons = array();
            // Get custom icon class from each menu item
            if ($menu_items) {
              foreach ($menu_items as $item) {
              // Get classes from menu item
              $item_classes = $item->classes;
              // Look for classes that might be icon classes (starting with 'fa-', 'bi-', etc.)
              $icon_class = '';
              foreach ($item_classes as $class) {
                if (strpos($class, 'fa-') === 0) {
                  if (!empty($icon_class)) {
                    $icon_class .= ' ' . $class;
                  } else {
                    $icon_class = $class;
                  }
                } elseif (strpos($class, 'fas') === 0 || strpos($class, 'far') === 0 || 
                  strpos($class, 'fab') === 0 || strpos($class, 'bi-') === 0) {
                  $icon_class = $class;
                  break;
                }
                }
              
              // If no icon class found, use a default
              $icons[] = !empty($icon_class) ? $icon_class : 'fas fa-link';
              }
            }
            // Fallback icons if no menu items or no icons found
            //if (empty($icons)) {
            //  $icons = array('fas fa-heartbeat', 'fas fa-pills', 'fas fa-thermometer', 'fas fa-dna');
            //}
            
            if ($menu_items) {
              $count = 0;
              foreach ($menu_items as $item) {
                // Get icon (cycle through the array)
                $icon_class = $icons[$count % count($icons)];
                $delay = ($count + 1) * 100;
                ?>
                <div class="col-lg-3 col-md-4 col-sm-12" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                  <div class="service-item position-relative">
                    <div class="icon"><i class="<?php echo $icon_class; ?> icon"></i></div>
                    <h4><a href="<?php echo esc_url($item->url); ?>" class="stretched-link"><?php echo esc_html($item->title); ?></a></h4>
                    <p><?php echo esc_html($item->description ?: __('Saiba mais', 'servidor2025')); ?></p>
                  </div>
                </div><!-- End Service Item -->
                <?php
                $count++;
                
                // Limit to 4 items
                if ($count >= 4) break;
              }
            } else {
              // Fallback if no menu assigned
              echo '<div class="col-12 text-center"><p>' . __('Por favor, atribua um menu à localização "Atalhos" em Aparência > Menus.','servidor2025') . '</p></div>';
            }
          } else {
            // Fallback if the "shortcut" location isn't registered
            echo '<div class="col-12 text-center"><p>' . __('O menu Atalhos não está registrado. Entre em contato com o administrador do site.','servidor2025') . '</p></div>';
          }
          ?>

        </div>

      </div>

    </section><!-- /Featured Services Section -->

    <section id="latestnews">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="section-title text-center" data-aos="fade-up">
              <h2><?php _e('Últimas notícias','servidor2025'); ?></h2>
            </div>
          </div>

          <?php
          // Query for latest posts
          $latest_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'post_status' => 'publish'
          ));

          $post_count = $latest_posts->post_count;

            if ($latest_posts->have_posts()) :
            // Single post layout
            if ($post_count === 1) :
              while ($latest_posts->have_posts()) : $latest_posts->the_post();
              ?>
              <div class="col-md-6" data-aos="fade-right">
                <a href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('noticia', array('class' => 'w-100')); ?>
                <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.svg" class="img-fluid" alt="<?php the_title_attribute(); ?>">
                <?php endif; ?>
                </a>
              </div>
              <div class="col-md-6" data-aos="fade-left">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p class="post-meta"><?php echo get_the_date(); ?></p>
                <?php the_excerpt(); ?>
                <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outine-warning"><?php _e('Leia mais', 'servidor2025'); ?></a>
              </div>
              <?php
              endwhile;
            // Multiple posts layout
            else :
              while ($latest_posts->have_posts()) : $latest_posts->the_post();
              // Get excerpt and limit to 200 characters
              $excerpt = get_the_excerpt();
              $excerpt = substr($excerpt, 0, 200);
              if (strlen(get_the_excerpt()) > 200) {
                $excerpt .= '...';
              }
              ?>
              <div class="col-md-<?php echo ($post_count === 2) ? '6' : '4'; ?> mb-4" data-aos="fade-up">
                <div class="card h-100">
                <a href="<?php the_permalink(); ?>">
                  <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('noticia', array('class' => 'w-100 h-auto')); ?>
                  <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.svg" class="card-img-top" alt="<?php the_title_attribute(); ?>">
                  <?php endif; ?>
                </a>
                <div class="card-body">
                  <h5 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                  <p class="card-text small"><?php echo get_the_date(); ?></p>
                  <div class="card-text"><?php echo $excerpt; ?></div>
                  <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-warning"><?php _e('Leia mais', 'servidor2025'); ?></a>
                </div>
                </div>
              </div>
              <?php
              endwhile;
            endif;
            wp_reset_postdata();
          else :
            ?>
            <div class="col-12">
              <p><?php _e('Ainda não temos novidades.','servidor2025'); ?></p>
            </div>
          <?php endif; ?>

          <div class="col-12 text-center mt-4" data-aos="fade-up">
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="btn btn-outline-secondary"><?php _e('Veja todas as novidades.','servidor2025'); ?></a>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <?php
    // Check if the 'sobre' page exists
    $sobre_page = get_page_by_path('comunicacao/portal-do-servidor');
    if ($sobre_page): 
    ?>
      <section id="about" class="about section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2><?php echo apply_filters('the_title', $sobre_page->post_title); ?></h2>
        <?php echo apply_filters('the_excerpt', $sobre_page->post_excerpt); ?>
        </div><!-- End Section Title -->

        <div class="container">

        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
          <?php 
          // Get the featured image of the 'sobre' page
          $featured_image = get_the_post_thumbnail_url($sobre_page->ID, 'full');
          if ($featured_image) {
            // Display the image with a link to the page
            echo '<a href="' . get_permalink($sobre_page->ID) . '">';
            echo '<img src="' . esc_url($featured_image) . '" class="img-fluid" alt="' . esc_attr($sobre_page->post_title) . '">';
            echo '</a>';
          } else {
            // Fallback if no featured image is set
            echo '<img src="' . get_template_directory_uri() . '/assets/img/about.jpg" class="img-fluid" alt="About Us">';
          }
          ?>
          </div>
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
          <?php echo apply_filters('the_content', $sobre_page->post_content); ?>
          </div>
        </div>

        </div>

      </section><!-- /About Section -->
    <?php endif; ?>

    <?php
      get_template_part('assets/frontpage/servicos');
      get_template_part('assets/frontpage/galeria');
      get_template_part('assets/frontpage/contact-form'); ?>

  </main>
<?php get_footer(); ?>