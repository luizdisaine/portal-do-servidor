<?php 
/**
 * Template Name: Página de eventos 
 * 
 * The template for displaying the events page
 */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
          <?php
          display_page_navigation_menu();
        // Get the program IDs from the ACF relationship field
        $programa_ids = get_field('programa', false, false);

        // Make sure we have an array of IDs even if only one is selected
        if (!is_array($programa_ids)) {
            $programa_ids = $programa_ids ? array($programa_ids) : array();
        }

        // Get today's date in Ymd format for comparison
        $today = wp_date('Ymd');

        // Base query arguments
        $args = array(
            'post_type' => 'evento',
            'posts_per_page' => -1,
        );

        // Set up meta query for programa relationship
        $meta_query = array();
        if (!empty($programa_ids)) {
            $programa_meta_query = array('relation' => 'OR');
            foreach ($programa_ids as $id) {
                $programa_meta_query[] = array(
                    'key' => 'programa',
                    'compare' => 'LIKE',
                    'value' => '"' . $id . '"'
                );
            }
            $meta_query[] = $programa_meta_query;
        }

        // Upcoming events query
        $upcoming_args = $args;
        $upcoming_args['meta_query'] = $meta_query;
        
        // Events are considered upcoming if:
        // 1. data_do_evento_inicio is today or in the future, OR
        // 2. data_do_evento_fim exists and is today or in the future
        $date_meta_query = array(
            'relation' => 'OR',
            array(
            'key' => 'data_do_evento_inicio',
            'value' => $today,
            'compare' => '>=',
            ),
            array(
            'relation' => 'AND',
            array(
                'key' => 'data_do_evento_fim',
                'compare' => 'EXISTS',
            ),
            array(
                'key' => 'data_do_evento_fim',
                'value' => $today,
                'compare' => '>=',
            )
            )
        );
        
        $upcoming_args['meta_query'][] = $date_meta_query;
        $upcoming_args['orderby'] = 'meta_value';
        $upcoming_args['meta_key'] = 'data_do_evento_inicio';
        $upcoming_args['order'] = 'ASC'; // Closest to furthest

        // Past events query
        $past_args = $args;
        $past_args['meta_query'] = $meta_query;

        // Events are considered past if:
        // 1. data_do_evento_inicio is in the past AND
        // 2. Either data_do_evento_fim doesn't exist OR it exists and is in the past
        $past_args['meta_query'][] = array(
            'relation' => 'AND',
            array(
                'key' => 'data_do_evento_inicio',
                'value' => $today,
                'compare' => '<',
            ),
            array(
                'relation' => 'OR',
                array(
                    'key' => 'data_do_evento_fim',
                    'compare' => 'NOT EXISTS',
                ),
                array(
                    'key' => 'data_do_evento_fim',
                    'value' => $today,
                    'compare' => '<',
                )
            )
        );

        $past_args['orderby'] = 'meta_value';
        $past_args['meta_key'] = 'data_do_evento_inicio';
        $past_args['order'] = 'DESC'; // Most recent to oldest

        // Execute the upcoming events query
        $upcoming_events = new WP_Query($upcoming_args);

        // Display upcoming events in cards
        if ($upcoming_events->have_posts()) : ?>
            <h2><?php _e('Próximos eventos', 'servidor2025'); ?></h2>
            <div class="row events-container">
                <?php while ($upcoming_events->have_posts()) : $upcoming_events->the_post(); ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 event-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="card-img-top">
                                    <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php the_title(); ?></h5>
                                <div class="event-date">
                                    <?php echo date_i18n(get_option('date_format'), strtotime(get_field('data_do_evento_inicio'))); if(get_field('data_do_evento_fim')) {
                                        echo ' a '.date_i18n(get_option('date_format'), strtotime(get_field('data_do_evento_fim')));
                                    } ?>
                                </div>
                                <div class="card-text"><?php the_excerpt(); ?></div>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary mt-2"><?php _e('Leia mais','servidor2025'); ?></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php 
        endif;
        wp_reset_postdata();

        // Execute the past events query
        $past_events = new WP_Query($past_args);

        // Display past events as a list
        if ($past_events->have_posts()) : ?>
            <h2 class="mt-5"><?php _e('Eventos anteriores', 'servidor2025'); ?></h2>
            <ul class="list-group past-events-list">
                <?php while ($past_events->have_posts()) : $past_events->the_post(); ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                <small class="text-muted">
                                    <?php echo date_i18n(get_option('date_format'), strtotime(get_field('data_do_evento_inicio'))); if(get_field('data_do_evento_fim')) {
                                        echo ' a '.date_i18n(get_option('date_format'), strtotime(get_field('data_do_evento_fim'))); } ?>
                                </small>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="btn btn-sm btn-outline-secondary"><?php _e('Ver', 'servidor2025'); ?></a>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php 
        endif;
        wp_reset_postdata();
          ?>
        </div></div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>