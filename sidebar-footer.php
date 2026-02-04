<?php
/**
 * The sidebar containing the footer widget area
 *
 * @package servidor2025
 */

if ( ! is_active_sidebar( 'footer' ) ) {
    return;
}
dynamic_sidebar( 'footer' ); ?>
