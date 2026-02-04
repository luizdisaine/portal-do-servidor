<!-- Hero Section -->
    <section id="hero" class="hero section">

      <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

        <?php
        // WP_Query arguments for posts and pages
        $args = array(
            'post_type' => array('post', 'page', 'evento'),
            'posts_per_page' => 5, // Adjust number as needed
            'meta_query' => array(
                array(
                    'key' => '_thumbnail_id', // Only get posts with featured images
                    'compare' => 'EXISTS'
                ),
                array(
                    'key' => 'destaque',
                    'compare' => '=',
                    'value' => '1' // Ensure the thumbnail is not empty
                )
            )
        );

        /* Check for 'curso' posts with open inscricao period and, if any, output a carousel item inviting to 'capacitacoes' */
        $all_cursos = get_posts( array(
            'post_type'      => 'curso',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ) );

        $cursos = array();
        $today = date('Ymd'); // ACF commonly stores dates as Ymd

        // Normalizes various ACF date return formats to Ymd (YYYYMMDD)
        $normalize_date = function( $d ) {
            if ( empty( $d ) ) {
            return '';
            }
            $d = trim( $d );
            // Already Ymd (e.g. 20251029)
            if ( preg_match( '/^\d{8}$/', $d ) ) {
            return $d;
            }
            // YYYY-MM-DD or YYYY/MM/DD
            if ( preg_match( '/^(\d{4})[\/-](\d{2})[\/-](\d{2})$/', $d, $m ) ) {
            return $m[1] . $m[2] . $m[3];
            }
            // DD/MM/YYYY or DD-MM-YYYY
            if ( preg_match( '/^(\d{2})[\/-](\d{2})[\/-](\d{4})$/', $d, $m ) ) {
            return $m[3] . $m[2] . $m[1];
            }
            // Fallback: strip non-digits and accept if 8 digits
            $digits = preg_replace( '/\D/', '', $d );
            if ( strlen( $digits ) === 8 ) {
            return $digits;
            }
            return '';
        };

        foreach ( $all_cursos as $post ) {
            // Try group field 'inscricao' first, then fallback to individual fields
            $inscricao = get_field( 'inscricao', $post->ID );
            $start_raw = '';
            $end_raw = '';

            if ( is_array( $inscricao ) ) {
            $start_raw = $inscricao['inicio_das_inscricoes'] ?? '';
            $end_raw   = $inscricao['encerramento_das_inscricoes'] ?? '';
            }

            if ( empty( $start_raw ) ) {
            $start_raw = get_field( 'inicio_das_inscricoes', $post->ID );
            }
            if ( empty( $end_raw ) ) {
            $end_raw = get_field( 'encerramento_das_inscricoes', $post->ID );
            }

            $start = $normalize_date( $start_raw );
            $end   = $normalize_date( $end_raw );

            // Determine if the current date is within the interval.
            // Cases:
            //  - both start and end provided: start <= today <= end
            //  - only start provided: start <= today (open-ended)
            //  - only end provided: today <= end (already open)
            if ( $start && $end ) {
            if ( $start <= $today && $today <= $end ) {
                $cursos[] = $post;
            }
            } elseif ( $start && ! $end ) {
            if ( $start <= $today ) {
                $cursos[] = $post;
            }
            } elseif ( ! $start && $end ) {
            if ( $today <= $end ) {
                $cursos[] = $post;
            }
            }
        }

        // The Query
        $carousel_query = new WP_Query($args);

        // Variable to track the first item
        $first_item = true;

        // The Loop
        if ($carousel_query->have_posts()) {
            while ($carousel_query->have_posts()) {
                $carousel_query->the_post();
                
                // Get the featured image URL (full size)
                $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                
                // Get the title
                $title = get_the_title();
                
                // Get the excerpt
                $excerpt = get_the_excerpt();
                
                // Get the permalink
                $permalink = get_the_permalink();
                
                // Output carousel item
                if ($first_item) {
                    echo '<div class="carousel-item active">';
                    $first_item = false;
                } else {
                    echo '<div class="carousel-item">';
                }
                ?>
                        <div class="row h-100">
                            <div class="col-lg-6">
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                            </div>
                            <div class="col-lg-6 caption">
                                <h2><?php 
                                    $programas = get_field('programa');
                                    if ($programas) {
                                        echo '<span class="d-block">';
                                        foreach ($programas as $programa) {
                                            if (get_field('pagina', $programa)) {
                                                $url = get_the_permalink(get_field('pagina', $programa)[0]->ID);
                                            } elseif (get_field('url_orgao', $programa)) {
                                                $url = get_field('url_orgao', $programa);
                                            }
                                            echo '<a href="'.$url.'" class="programa">'.esc_html(get_the_title($programa)) .'</a>'. ' ';
                                        }
                                        echo '</span>';
                                    } else {
                                } echo esc_html($title); ?></h2>
                                <?php if (empty($excerpt)): ?>
                                    <p><?php echo esc_html(wp_trim_words(get_the_content(), 18, '...')); ?></p>
                                <?php else: ?>
                                    <p><?php echo esc_html($excerpt); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo esc_url($permalink); ?>" class="btn-get-started"><?php _e('Leia Mais','servidor2025'); ?><i class="fa-solid fa-arrow-up-right-from-square ms-2"></i></a>
                            </div>
                        </div>
                </div><!-- End Carousel Item -->
                <?php
            }
            
            // Restore original Post Data
            wp_reset_postdata();
            
            if ( ! empty( $cursos ) ) {
            //if ( $add_capacitacoes_slide ) {
            // build link to capacitacoes page (fallback to /capacitacoes/)
            $cap_page = get_page_by_path( 'capacitacoes' );
            $cap_link = $cap_page ? get_permalink( $cap_page ) : site_url( '/capacitacoes/' );

            // optional image inside theme; adjust path if needed
            $img_src = esc_url( get_template_directory_uri() . '/img/capacitacoes.jpg' );
            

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

            

            <?php if ($carousel_query->post_count > 1): ?>
            <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>

            <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>

            <ol class="carousel-indicators"></ol>
            <?php endif; ?>

        <?php } else {
            // If no posts found with thumbnails, show default content
            ?>
            <div class="carousel-item active">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-carousel/hero-carousel-1.jpg" alt="">
                <div class="container">
                    <h2><?php _e('Bem-vindo ao Portal do Servidor','servidor2025'); ?></h2>
                    <p><?php _e('Nenhum conteúdo em destaque encontrado. Por favor, adicione posts ou páginas com imagens destacadas.','servidor2025'); ?></p>
                    <a href="#about" class="btn-get-started"><?php _e('Leia Mais','servidor2025'); ?></a>
                </div>
            </div>
            <?php
        }
        ?>

      </div>

    </section><!-- /Hero Section -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to get dominant color from an image
        function getDominantColor(img) {
            // Downscale to speed up processing and reduce noise
            const W = 40, H = 40;
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = W;
            canvas.height = H;

            try {
            ctx.drawImage(img, 0, 0, W, H);
            } catch (e) {
            // Cross-origin or other draw error -> fallback to a neutral translucent color
            return 'rgba(0,0,0,0.4)';
            }

            const data = ctx.getImageData(0, 0, W, H).data;

            // Helper: convert RGB (0-255) to HSL (h:0-1, s:0-1, l:0-1)
            function rgbToHsl(r, g, b) {
            r /= 255; g /= 255; b /= 255;
            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            let h = 0, s = 0;
            const l = (max + min) / 2;
            if (max !== min) {
                const d = max - min;
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
                }
                h /= 6;
            }
            return { h, s, l };
            }

            // Bucket pixels by coarse H+S to find the most "vivid" cluster (avoiding greys)
            const buckets = Object.create(null);
            let fallbackTotal = { r: 0, g: 0, b: 0, count: 0 };

            for (let i = 0; i < data.length; i += 4) {
            const a = data[i + 3];
            if (a < 100) continue; // skip transparent pixels
            const r = data[i], g = data[i + 1], b = data[i + 2];

            fallbackTotal.r += r;
            fallbackTotal.g += g;
            fallbackTotal.b += b;
            fallbackTotal.count++;

            const hsl = rgbToHsl(r, g, b);

            // skip very light/very dark or nearly desaturated pixels as "gray noise"
            if (hsl.l > 0.95 || hsl.l < 0.03 || hsl.s < 0.12) continue;

            // coarse bucket keys reduce unique colors and help group similar hues
            const key = Math.round(hsl.h * 360 / 6) + '-' + Math.round(hsl.s * 100 / 10);
            if (!buckets[key]) buckets[key] = { count: 0, r: 0, g: 0, b: 0 };
            buckets[key].count++;
            buckets[key].r += r;
            buckets[key].g += g;
            buckets[key].b += b;
            }

            // Choose the bucket with the highest count
            let best = null;
            for (const k in buckets) {
            if (!best || buckets[k].count > buckets[best].count) best = k;
            }

            if (best) {
            const b = buckets[best];
            const avgR = Math.round(b.r / b.count);
            const avgG = Math.round(b.g / b.count);
            const avgB = Math.round(b.b / b.count);
            return `rgb(${avgR}, ${avgG}, ${avgB})`;
            }

            // Fallback: average of all non-transparent pixels (if no vivid bucket found)
            if (fallbackTotal.count > 0) {
            const avgR = Math.round(fallbackTotal.r / fallbackTotal.count);
            const avgG = Math.round(fallbackTotal.g / fallbackTotal.count);
            const avgB = Math.round(fallbackTotal.b / fallbackTotal.count);
            return `rgb(${avgR}, ${avgG}, ${avgB})`;
            }

            // Last resort
            return 'rgba(0,0,0,0.4)';
        }

        // Process all carousel images
        const carouselItems = document.querySelectorAll('#hero .carousel-item');

        carouselItems.forEach(item => {
            const img = item.querySelector('img');
            if (!img) return;

            // If possible, ensure crossOrigin is set before loading external images
            // Note: setting crossOrigin after load has no effect; keep as hint for templates.
            if (!img.crossOrigin) img.crossOrigin = 'Anonymous';

            // Wait for image to load before processing
            if (img.complete && img.naturalWidth !== 0) {
            applyColor(img, item);
            } else {
            img.onload = function() {
                applyColor(img, item);
            };
            img.onerror = function() {
                // ignore errors, keep default background
            };
            }
        });
        
        function applyColor(img, item) {
            try {
                const color = getDominantColor(img);
                // Apply a semi-transparent version of the color as background
                item.style.backgroundColor = color.replace('rgb', 'rgba').replace(')', ', 0.7)');

                // Determine brightness from the RGB part of the color string
                const caption = item.querySelector('.caption');
                if (caption) {
                    const m = color.match(/rgba?\s*\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})/i);
                    if (m) {
                        const r = parseInt(m[1], 10);
                        const g = parseInt(m[2], 10);
                        const b = parseInt(m[3], 10);

                        // Perceived luminance (0..1)
                        const lum = (0.299 * r + 0.587 * g + 0.114 * b) / 255;

                        // If background is bright, add text-dark; otherwise remove it
                        if (lum > 0.6) {
                            caption.classList.add('text-dark');
                        } else {
                            caption.classList.remove('text-dark');
                        }
                    }
                }
            } catch (e) {
                console.error('Error getting dominant color:', e);
            }
        }
    });
    </script>