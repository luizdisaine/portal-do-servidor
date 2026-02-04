<?php 
/** The theme for the Front page */
get_header();
?>

    <!-- Starter Section Section -->
    <section id="starter-section" class="starter-section section">

      <div class="container" data-aos="fade-up">
        <div class="row">
<?php
                    // Get the event details from ACF
                    $event_date = get_field('data_do_evento_inicio');
                    $event_location_post = get_field('local_do_evento');
                    $event_location = '';
                    if ($event_location_post) {
                        // If it's a post object
                        if (is_object($event_location_post)) {
                            $event_location = $event_location_post->post_title;
                        } 
                        // If it's just the ID
                        else if (is_numeric($event_location_post)) {
                            $event_location = get_the_title($event_location_post);
                        }
                    }
                    $event_url = get_field('url_do_evento');
                    $event_registration = get_field('formulario_de_inscricao');
                    $form_id = null;
                    if ($event_registration) {
                        // If it's a post object
                        if (is_object($event_registration)) {
                            $form_id = $event_registration->ID;
                        } 
                        // If it's just the ID
                        else if (is_numeric($event_registration)) {
                            $form_id = $event_registration;
                        }
                    }

                    // Format date if it exists
                    $formatted_date = '';
                    if ($event_date) {
                        $formatted_date = date_i18n('j \d\e F \d\e Y', strtotime($event_date));
                    }
                    
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('evento-item mb-5'); ?>>
                        <div class="evento-head mb-4">
                            <h1 class="evento-title"><?php the_title(); ?></h1>
                            
                            <?php if ($formatted_date || $event_location) : ?>
                            <div class="evento-meta d-flex flex-wrap gap-3 mt-2">
                                <?php if ($formatted_date) : ?>
                                    <div class="evento-date">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?php echo esc_html($formatted_date); if(get_field('data_do_evento_fim')) {
                                        echo ' a '.date_i18n(get_option('date_format'), strtotime(get_field('data_do_evento_fim'))); } ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($event_location) : ?>
                                    <div class="evento-location">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        <?php echo esc_html($event_location); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php the_content(); ?>

                        <?php if($event_url) {
                            echo '<p><a href="' . esc_url($event_url) . '" class="btn btn-primary" target="_blank" rel="noopener">' . __('Visitar página do evento', 'servidor2025') . '</a></p>';
                        } ?>
                        
                        <div class="evento-navigation mt-4">
                            <a href="<?php echo esc_url(get_post_type_archive_link('evento')); ?>" class="btn btn-secondary">
                                <?php _e('Voltar para todos os eventos', 'servidor2025'); ?>
                            </a>
                        </div>
                    </article>
                        </div></div>
      </div>

    </section><!-- /Starter Section Section -->

  </main>

  <?php get_footer(); ?>