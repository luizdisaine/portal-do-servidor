<?php
/**
 * Register custom menus for the theme
 */

if (!function_exists('servidor2025_register_menus')) {
    /**
     * Register navigation menus
     */
    function servidor2025_register_menus() {
        register_nav_menus(
            array(
                'primary' => __('Menu primário', 'servidor2025'),
                'shortcuts' => __('Atalhos', 'servidor2025'),
                'servicos' => __('Serviços', 'servidor2025'),
                'mobile' => __('Menu Mobile', 'servidor2025'),
                // You can add more menus here as needed
            )
        );
    }
}
add_action('after_setup_theme', 'servidor2025_register_menus');