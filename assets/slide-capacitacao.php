<?php

/* Check for 'curso' posts with open inscricao period and, if any, output a carousel item inviting to 'capacitacoes' */
        $cursos = get_posts( array(
            'post_type'      => 'curso',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ) );

        if ( ! empty( $cursos ) ) {
            //if ( $add_capacitacoes_slide ) {
            // build link to capacitacoes page (fallback to /capacitacoes/)
            $cap_page = get_page_by_path( 'capacitacoes' );
            $cap_link = $cap_page ? get_permalink( $cap_page ) : site_url( '/capacitacoes/' );

            // optional image inside theme; adjust path if needed
            $img_src = esc_url( get_template_directory_uri() . '/assets/img/hero-carousel/capacitacoes.jpg' );

            echo '<div class="carousel-item">';
                echo '<div class="row h-100">';
                    echo '<div class="col-lg-6">';
                        echo '<img src="' . $img_src . '" alt="' . esc_attr__( 'Capacitações', 'servidor2025' ) . '">';
                    echo '</div>';
                    echo '<div class="col-lg-6 caption">';
                        echo '<h2>' . esc_html__( 'Capacitações com inscrições abertas', 'servidor2025' ) . '</h2>';
                        echo '<p>' . esc_html__( 'Há cursos com inscrições em andamento. Confira a nossa página de Capacitações para participar.', 'servidor2025' ) . '</p>';
                        echo '<a href="' . esc_url( $cap_link ) . '" class="btn-get-started">' . esc_html__( 'Ver Capacitações', 'servidor2025' ) . ' <i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        //}            
        }

        

?>