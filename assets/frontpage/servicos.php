<!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2><?php _e('Procedimentos','servidor2025'); ?></h2>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

        <?php
        // Register a custom walker to format menu items as service boxes
        class Service_Walker_Nav_Menu extends Walker_Nav_Menu {
            function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
                $icon_class = '';
                // Extract icon class from menu item classes (assuming classes like "fas-heartbeat", "fas-pills", etc.)
                foreach ($item->classes as $class) {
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
                
                // Default icon if none found
                if (empty($icon_class)) {
                    $icon_class = 'fas fa-star';
                }
              
              // If no icon class found, use a default
              $icons[] = !empty($icon_class) ? $icon_class : 'fas fa-link';
              
                
                $delay = 100 * ($id % 6 + 1); // Generate delay based on item position
                
                $output .= '<div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="' . $delay . '">';
                $output .= '<div class="service-item position-relative">';
                $output .= '<div class="icon"><i class="' . esc_attr($icon_class) . '"></i></div>';
                $output .= '<a href="' . esc_url($item->url) . '" class="stretched-link">';
                $output .= '<h3>' . esc_html($item->title) . '</h3></a>';
                $output .= '<p>' . esc_html($item->description) . '</p>';
                $output .= '</div></div><!-- End Service Item -->';
            }
        }

        // Display the services menu
        wp_nav_menu([
            'theme_location' => 'servicos', // Make sure to register this location in your theme's functions.php
            'container'      => false,
            'items_wrap'     => '%3$s', // Don't wrap the items in ul
            'walker'         => new Service_Walker_Nav_Menu(),
            'fallback_cb'    => function() {
                // Fallback content if no menu is assigned
                echo '
                <div class="col-lg-12 text-center">
                    <p>' . __('Por favor, atribua um menu à localização "Menu de Serviços" no painel do WordPress.','servidor2025') . '</p>
                </div>';
            }
        ]);
        ?>

        </div>

      </div>

    </section><!-- /Services Section -->