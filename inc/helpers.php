<?php
        /**
         * Display sidebar navigation menu for parent/child pages
         * 
         * @return void
         */
        function display_page_navigation_menu() {
            // Check if the current page has children
            $children = get_pages(array(
              'parent' => get_the_ID(),
              'sort_column' => 'menu_order,post_title'
            ));

            // Check if current page is a child
            $parent_id = wp_get_post_parent_id(get_the_ID());

            if(!$parent_id) {
              // Top-level parent page with children - display children as buttons in single column
              echo '<div class="col-md-3 mb-4">';
              $content = get_the_content();
                $content = apply_filters('the_content', $content);
                echo $content;
              echo '</div>';
              echo '<div class="col-md-9">'; // Full width content
              echo '<ul class="child-buttons-container text-center">';
              foreach ($children as $child) {
                echo '<li><a href="' . get_permalink($child->ID) . '" class="btn-custom">' . $child->post_title . '</a></li>';
              }
              echo '</ul>';
            } elseif ($parent_id) {
                // Page is a child - display siblings menu
                $siblings = get_pages(array(
                    'parent' => $parent_id,
                    'sort_column' => 'menu_order,post_title'
                ));

                echo '<div class="col-md-3">';
                echo '<div class="sidebar-menu">';
                if(wp_is_mobile()) {
                echo '<button id="toggle-submenu" class="btn btn-sm w-100 btn-outline-dark mb-2"><i class="fa-solid fa-bars me-2"></i>Menu para ' . get_the_title() . '</button>';
              }
                echo '<ul class="list-unstyled" id="submenu">';
                if (!$children) {
                  foreach ($siblings as $sibling) {
                      $active = ($sibling->ID == get_the_ID()) ? ' class="active"' : '';
                      echo '<li' . $active . '><a href="' . get_permalink($sibling->ID) . '">' . $sibling->post_title . '</a></li>';
                  }
                } else {
                  foreach ($children as $child) {
                    echo '<li><a href="' . get_permalink($child->ID) . '" class="btn-custom">' . $child->post_title . '</a></li>';
                  }
                }
                echo '</ul>';
                echo '</div>';
                echo '</div>';
                echo '<div class="col-md-9">';
                $content = get_the_content();
                $content = apply_filters('the_content', $content);
                echo $content;
                if(wp_is_mobile()) {
                echo '<script>jQuery("#toggle-submenu").on("click", function() { jQuery("#submenu").slideToggle(); });</script>'; // Content column
              }
            }

            
            
        }

        // First, let's create the sidebar function
            if (!function_exists('servidor2025_display_sidebar')):
              function servidor2025_display_sidebar() {
            // Check if current post is from 'galeria' post type
            $is_galeria = get_post_type() === 'galeria';
            ?>
            <div class="sidebar">
            <?php if (!$is_galeria): // Only show categories for regular posts ?>
            <div class="sidebar-widget categories-widget mb-4">
              <h3 class="widget-title"><?php _e('Categorias', 'servidor2025'); ?></h3>
              <ul class="list-unstyled">
              <?php 
              wp_list_categories(array(
          'title_li'     => '',
          'show_count'   => true,
          'hierarchical' => true,
          'taxonomy'     => 'category',
          'hide_empty'   => true
              )); 
              ?>
              </ul>
            </div>
            <?php endif; ?>
            
            <div class="sidebar-widget archives-widget">
              <h3 class="widget-title"><?php _e('Arquivos', 'servidor2025'); ?></h3>
              <ul class="list-unstyled">
              <?php 
              wp_get_archives(array(
          'type'            => 'monthly',
          'show_post_count' => true,
          'post_type'       => $is_galeria ? 'galeria' : 'post'
              )); 
              ?>
              </ul>
            </div>
            </div>
            <?php
              }
            endif;
            
 ?>