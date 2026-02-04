<?php 
/** Template Name: Ofertas do Clube de Desconto - Empresas cadastradas */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
        <?php
        display_page_navigation_menu();
        the_content();
        
        // Query the 'curso' post type
        $args = array(
            'post_type'      => 'desconto',
            'posts_per_page' => -1,
            'orderby'        => 'slug',
            'order'          => 'ASC'
        );

        $cursos_query = new WP_Query($args);

        // Check if there are any curso posts
        if ($cursos_query->have_posts()) : 
            echo '<div class="cursos-container">';
            echo '<div class="row desconto-row mb-5">';
            
            while ($cursos_query->have_posts()) : $cursos_query->the_post();
                
                echo '<div class="col-lg-4 pb-4">';
                echo '<div class="card h-100">';
                echo '<div class="card-header p-3">';
                $site_url = get_field('site');
                if (has_post_thumbnail()) {
                    if (!empty($site_url)) {
                        echo '<a href="' . esc_url($site_url) . '" target="_blank" rel="noopener noreferrer">';
                        the_post_thumbnail('medium', array('class' => 'card-img-top img-fluid'));
                        echo '</a>';
                    } else {
                        the_post_thumbnail('medium', array('class' => 'card-img-top img-fluid'));
                    }
                } else {
                    if (!empty($site_url)) {
                        echo '<a href="' . esc_url($site_url) . '" target="_blank" rel="noopener noreferrer">';
                        echo '<img src="' . esc_url(get_template_directory_uri() . '/img/no-image.svg') . '" alt="' . get_the_title() . '" class="card-img-top img-fluid">';
                        echo '</a>';
                    } else {
                        echo '<img src="' . esc_url(get_template_directory_uri() . '/img/no-image.svg') . '" alt="' . get_the_title() . '" class="card-img-top img-fluid">';
                    }
                }
                echo '</div>';
                echo '<div class="card-body">';
                echo '<h6 class="card-title">' . get_the_title() . '</h6>';
                echo '<div class="desconto-excerpt card-text">' . get_the_content() . '</div>';
                echo '</div>';
                echo '<div class="card-footer p-3 text-center">';
                // Check if 'nome' field exists and is not empty
                $nome = get_field('contato_nome');
                $telefone = get_field('contato_telefone_de_contato');

                if (!empty($nome)) {
                    // Show both name and phone if name exists
                    echo '<p class="mb-1"><strong>' . esc_html($nome) . '</strong></p>';
                }
                
                // Show phone number if it exists
                if (!empty($telefone)) {
                    // Remove non-numeric characters
                    $telefone_clean = preg_replace('/[^0-9]/', '', $telefone);
                    
                    // Format as (99)9 9999-9999
                    if (strlen($telefone_clean) >= 10) {
                        $ddd = substr($telefone_clean, 0, 2);
                        $part1 = substr($telefone_clean, 2, 1);
                        $part2 = substr($telefone_clean, 3, 4);
                        $part3 = substr($telefone_clean, 7, 4);
                        $formatted_phone = "($ddd)$part1 $part2-$part3";
                        
                        echo '<p class="mb-0">' . esc_html($formatted_phone) . '</p>';
                    } else {
                        // If phone format is invalid, just display as is
                        echo '<p class="mb-0">' . esc_html($telefone) . '</p>';
                    }
                }
                echo '</div>';
                echo '</div>';               
                echo '</div>';

            endwhile;
            echo '</div>';            
            echo '</div>';
            
            // Restore original post data
            wp_reset_postdata();
        else :
            echo '<p>'.__('Não há descontos disponíveis no momento.','servidor2025').'</p>';
        endif;
        
        ?>
        </div>
        </div>
        </div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>