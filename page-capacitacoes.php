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
    the_content();
    
    // Query the 'curso' post type
    $args = array(
      'post_type'      => 'curso',
      'posts_per_page' => -1,
      'orderby'        => 'date',
      'order'          => 'DESC',
    );

    $cursos_query = new WP_Query($args);
    $today = current_time('Ymd');
    $upcoming_cursos = array();
    $past_cursos = array();

    // Separate posts into upcoming and past
    if ($cursos_query->have_posts()) {
      while ($cursos_query->have_posts()) {
        $cursos_query->the_post();
        $date = get_field('data_do_curso');
        
        if ($date) {
          $curso_date = strtotime($date);
          if ($curso_date !== false) {
            $formatted_date = date('Ymd', $curso_date);
            
            if ($formatted_date >= $today) {
              $upcoming_cursos[] = get_the_ID();
            } else {
              $past_cursos[] = get_the_ID();
            }
          }
        }
      }
      wp_reset_postdata();
    }

    // Display upcoming cursos
    if (!empty($upcoming_cursos)) : 
      echo '<h2 class="mb-4">' . __('Capacitações Próximas', 'servidor2025') . '</h2>';
      echo '<div class="cursos-container">';
      echo '<div class="row curso-row mb-5">';
      
      foreach ($upcoming_cursos as $curso_id) {
        $post = get_post($curso_id);
        setup_postdata($post);
        $date = get_field('data_do_curso', $curso_id);
        
        echo '<div class="col-md-6 mb-4">';
        echo '<div class="card h-100 shadow-sm">';
          echo '<div class="card-body">';
          if (has_post_thumbnail()) {
            echo '<div class="card-img-top mb-3">' . get_the_post_thumbnail(null, 'medium', array('class' => 'w-25 float-start me-2')) . '</div>';
          } else {
          echo '<img src="' . esc_url(get_template_directory_uri() . '/img/no-portrait.webp') . '" alt="' . get_the_title() . '" class="w-25 float-start me-2">';
          }
          echo '<h3 class="card-title"><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';

          // Display inscricao dates
          $inscricao = get_field('inscricao');
          if ($inscricao && isset($inscricao['inicio_das_inscricoes']) && isset($inscricao['encerramento_das_inscricoes'])) {
          
          // Check if registration end date has already passed
          $start_date = $inscricao['inicio_das_inscricoes'];
          $end_date = $inscricao['encerramento_das_inscricoes'];

                    // Convert date format if needed
          $start_timestamp = strtotime($start_date);
          $end_timestamp = strtotime($end_date);

          if ($start_timestamp !== false) {
            $formatted_start_date = date('Ymd', $start_timestamp);
            $formatted_end_date = date('Ymd', $end_timestamp);
            // If start date is in the future, display WP Forms
            if ($formatted_start_date <= $today && $formatted_end_date >= $today) {
            echo '<span class="text-uppercase"><strong><i class="me-2 fa-solid fa-pen-nib"></i>Inscrições abertas</strong></span><br>';
            } else if ($formatted_start_date > $today) {
            echo '<span class="text-uppercase"><strong><i>Inscrições em breve</i></strong></span><br>';
            } elseif ($formatted_end_date < $today) {
            echo '<span style="color:#FF0000">Inscrições encerradas</span>';
            }
          }
          }
          
          // Display palestrante
          if (get_field('palestrante')) {
          echo '<p class="mb-1"><strong>Palestrante:</strong> ' . esc_html(get_field('palestrante')) . '</p>';
          }
          
          // Display data_do_curso
          if ($date) {
          echo '<p class="mb-1"><strong>Data:</strong> ' . date_i18n('j \d\e F \d\e Y', strtotime($date)) . ' às <strong>'.date_i18n('H:i', strtotime($date)).'</strong></p>';
          }
          
          // Display carga_horaria
          if (get_field('carga_horaria')) {
          echo '<p class="mb-1"><strong>Carga horária:</strong> ' . esc_html(get_field('carga_horaria')) . ' horas</p>';
          }
          
          // Display local_do_curso
          $local = get_field('local_do_curso');
          if ($local) {
          echo '<p class="mb-1"><strong>Localização:</strong> ' . esc_html($local->post_title) . '</p>';
          }
          
          echo '</div>';
          echo '<div class="card-footer">';
          echo '<a href="' . get_permalink() . '" class="btn btn-primary">' . __('Saiba mais', 'servidor2025') . '</a>';
          echo '</div>';
        echo '</div>';
        echo '</div>';
      }
      wp_reset_postdata();
      
      echo '</div>';
      echo '</div>';
    endif;
    
    // Display past cursos
    if (!empty($past_cursos)) :
      echo '<h2 class="mt-5 mb-4">' . __('Capacitações Anteriores', 'servidor2025') . '</h2>';
      echo '<div class="past-cursos-container">';
      echo '<ul class="list-group">';
      
      foreach ($past_cursos as $curso_id) {
        $post = get_post($curso_id);
        setup_postdata($post);
        $date = get_field('data_do_curso', $curso_id);
        
        echo '<li class="list-group-item">';
        echo '<div class="d-flex justify-content-between align-items-center">';
        echo '<div>';
        echo '<h4><a href="' . get_permalink() . '">' . get_the_title() . '</a></h4>';
        if ($date) {
          echo '<small class="text-muted">' . date_i18n('j \d\e F \d\e Y', strtotime($date)) . '</small>';
        }
        echo '</div>';
        echo '<a href="' . get_permalink() . '" class="btn btn-sm btn-outline-secondary">Ver detalhes</a>';
        echo '</div>';
        echo '</li>';
      }
      wp_reset_postdata();
      
      echo '</ul>';
      echo '</div>';
    endif;
    
    if (empty($upcoming_cursos) && empty($past_cursos)) :
      echo '<p>'.__('Não há capacitações disponíveis no momento','servidor2025').'</p>';
    endif;
    ?>
    </div>
    </div>
  </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>