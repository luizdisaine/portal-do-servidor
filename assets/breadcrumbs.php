<nav class="breadcrumbs">
  <div class="container">
    <ol>
      <?php
      // Always start with home
      echo '<li><a href="' . home_url() . '">Home</a></li>';
      
      if (is_home() && !is_front_page()) {
        // Blog page
        echo '<li class="current">' . get_the_title(get_option('page_for_posts')) . '</li>';
      } elseif (is_category()) {
        // Category archive
        $category = get_queried_object();
        echo '<li class="current">' . $category->name . '</li>';
      } elseif (is_tag()) {
        // Tag archive
        $tag = get_queried_object();
        echo '<li class="current">' . $tag->name . '</li>';
      } elseif (is_author()) {
        // Author archive
        echo '<li class="current">' . get_the_author() . '</li>';
      } elseif (is_year()) {
        // Year archive
        echo '<li class="current">' . get_the_date('Y') . '</li>';
      } elseif (is_month()) {
        // Month archive
        echo '<li class="current">' . get_the_date('F Y') . '</li>';
      } elseif (is_day()) {
        // Day archive
        echo '<li class="current">' . get_the_date() . '</li>';
      } elseif (is_post_type_archive()) {
        // Custom post type archive
        $post_type = get_queried_object();
        // Make sure we have a valid post type object
        if ($post_type && isset($post_type->labels) && isset($post_type->labels->name)) {
          echo '<li class="current">' . $post_type->labels->name . '</li>';
        } else {
          // Fallback if post type object is not properly set
          $post_type_slug = get_query_var('post_type');
          if (is_string($post_type_slug)) {
            $post_type_obj = get_post_type_object($post_type_slug);
            if ($post_type_obj) {
              echo '<li class="current">' . $post_type_obj->labels->name . '</li>';
            } else {
              echo '<li class="current">' . ucfirst($post_type_slug) . '</li>';
            }
          }
        }
      } elseif (is_tax()) {
        // Custom taxonomy
        $term = get_queried_object();
        echo '<li class="current">' . $term->name . '</li>';
      } elseif (is_singular()) {
        // Single post/page/custom post type
        
        // If it's a post, we may want to show category
        if (is_singular('post')) {
          $categories = get_the_category();
          if (!empty($categories)) {
            echo '<li><a href="' . get_category_link($categories[0]->term_id) . '">' . $categories[0]->name . '</a></li>';
          }
        }
        
        // If it's galeria custom post type
        elseif (is_singular('galeria')) {
          echo '<li><a href="' . get_post_type_archive_link('galeria') . '">Galeria</a></li>';
        }
        
        // If it's evento custom post type
        elseif (is_singular('evento')) {
          // Check if evento is linked to a programa
          if (function_exists('get_field')) {
            $programa = get_field('programa',false,false); // Replace 'programa' with your actual field name
            if ($programa) {
              // Get the programa's associated page
              $pagina = get_field('pagina', $programa[0]); // Replace 'pagina' with your actual field name
              
              if ($pagina) {
                // Add the page link first
                echo '<li><a href="' . get_permalink($pagina[0]) . '">' . get_the_title($pagina[0]) . '</a></li>';
              }
              
            } else {
              // If not linked to programa, just show the evento archive
              echo '<li><a href="' . get_post_type_archive_link('evento') . '">Eventos</a></li>';
            }
          } else {
            // Fallback if ACF is not active
            echo '<li><a href="' . get_post_type_archive_link('evento') . '">Eventos</a></li>';
          }
        }
        
        // If it's any other custom post type
        elseif (get_post_type() !== 'page') {
          $post_type_obj = get_post_type_object(get_post_type());
          if ($post_type_obj && isset($post_type_obj->labels) && isset($post_type_obj->labels->name)) {
            echo '<li><a href="' . get_post_type_archive_link(get_post_type()) . '">' . $post_type_obj->labels->name . '</a></li>';
          }
        }
        
        // For hierarchical post types (like pages), show the ancestry
        if (is_page() || (get_post_type_object(get_post_type())->hierarchical)) {
          $ancestors = get_post_ancestors(get_the_ID());
          if ($ancestors) {
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor) {
              echo '<li><a href="' . get_permalink($ancestor) . '">' . get_the_title($ancestor) . '</a></li>';
            }
          }
        }
        
        // Current post title
        echo '<li class="current">' . get_the_title() . '</li>';
      } elseif (is_search()) {
        // Search results
        echo '<li class="current">Search Results for: ' . get_search_query() . '</li>';
      } elseif (is_404()) {
        // 404 page
        echo '<li class="current">Page not found</li>';
      }
      ?>
    </ol>
  </div>
</nav>