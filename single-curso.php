<?php 
/** The theme for the Front page */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <?php
          display_page_navigation_menu();
          
                if (has_post_thumbnail()) {
                  echo '<div class="card-img-top mb-3">' . get_the_post_thumbnail(null, 'medium', array('class' => 'float-start me-3 portrait')) . '</div>';
                } else {
                  echo '<img src="' . esc_url(get_template_directory_uri() . '/img/no-portrait.webp') . '" alt="' . get_the_title() . '" class="float-start me-3 portrait">';
                }
                echo '<h3 class="card-title mb-3"><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';
                
                // Display palestrante
                if (get_field('palestrante')) {
                  echo '<p><strong>Palestrante:</strong> ' . esc_html(get_field('palestrante')) . '</p>';
                }

                $minicurriculo = get_field('mini-curriculo');
                if ($minicurriculo) {
                  echo '<p><strong>Mini-currículo:</strong><br> ' . wp_kses_post($minicurriculo) . '</p>';
                }
                
                // Display data_do_curso
                if (get_field('data_do_curso')) {
                  $date = get_field('data_do_curso');
                  if ($date) {
                    echo '<p><strong>Data:</strong> ' . date_i18n('j \d\e F \d\e Y', strtotime($date)) . ' às <span>'.date_i18n('H:i', strtotime($date)).'</span></p>';
                  } 
                }
                
                // Display carga_horaria
                if (get_field('carga_horaria')) {
                  echo '<p><strong>Carga horária:</strong> ' . esc_html(get_field('carga_horaria')) . ' horas</p>';
                }
                
                // Display local_do_curso
                $local = get_field('local_do_curso');
                if ($local) {
                  echo '<p><strong>Localização:</strong> ' . esc_html($local->post_title) . '</p>';
                }

                $ementa = get_field('ementa');
                if ($ementa) {
                  echo '<div class="ementa-container"><strong>Ementa do curso:</strong><br> ' . wp_kses_post($ementa) . '</div>';
                }

                // Display inscricao dates
                $inscricao = get_field('inscricao');
                if ($inscricao && isset($inscricao['inicio_das_inscricoes']) && isset($inscricao['encerramento_das_inscricoes'])) {
                    // Format the registration start and end dates
                    $start_date = $inscricao['inicio_das_inscricoes'];
                    $end_date = $inscricao['encerramento_das_inscricoes'];
                    
                    if ($start_date && $end_date) {
                    echo '<p><strong>Inscrições:</strong> ' . date_i18n('j \d\e F \d\e Y', strtotime($start_date)) . ' a ' . date_i18n('j \d\e F \d\e Y', strtotime($end_date)) . '</p>';
                    } else {
                    echo '<p><strong>Inscrições:</strong> ' . date_i18n('j \d\e F \d\e Y', strtotime($start_date)). '</p>';
                    }
                  
                  // Check if registration end date has already passed
                  $today = current_time('Ymd');
                  $end_date = $inscricao['encerramento_das_inscricoes'];
                  
                  // Convert date format if needed (assuming end_date is in a format strtotime can parse)
                  $end_timestamp = strtotime($end_date);
                  if ($end_timestamp !== false) {
                  $formatted_end_date = date('Ymd', $end_timestamp);

                  $wpforms = get_field('formulario_de_inscricao');
                  
                  // If end date is in the future, display WP Forms
                  if ($formatted_end_date >= $today) {
                    echo '<div class="wp-form-container mt-3">';
                    echo do_shortcode('[wpforms id="' . $wpforms . '"]');
                    echo '</div>';
                  }
                }
              }
                // Display gallery link if available
                $gallery = get_field('link_da_galeria');
                if ($gallery) {
                  echo '<div class="mt-3">';
                  echo '<a href="' . esc_url(get_permalink($gallery)) . '" class="btn btn-primary">Ver Galeria</a>';
                  echo '</div>';
                }
          
          ?>
        </div></div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>