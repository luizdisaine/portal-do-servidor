<?php
/**
 * Custom post type for Cursos
 */
function entrenos_register_curso_post_type() {
    $labels = array(
        'name'               => __('Cursos e Trilhas', 'servidor2025'),
        'singular_name'      => __('Curso', 'servidor2025'),
        'menu_name'          => __('Cursos e Trilhas', 'servidor2025'),
        'name_admin_bar'     => __('Curso', 'servidor2025'),
        'add_new'            => __('Adicionar Novo', 'servidor2025'),
        'add_new_item'       => __('Adicionar Novo Curso', 'servidor2025'),
        'new_item'           => __('Novo Curso', 'servidor2025'),
        'edit_item'          => __('Editar Curso', 'servidor2025'),
        'view_item'          => __('Ver Curso', 'servidor2025'),
        'all_items'          => __('Todos os Cursos', 'servidor2025'),
        'search_items'       => __('Pesquisar Cursos', 'servidor2025'),
        'parent_item_colon'  => __('Cursos Pai:', 'servidor2025'),
        'not_found'          => __('Nenhum curso encontrado.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhum curso encontrado na lixeira.', 'servidor2025')
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_in_rest'       => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'curso'),
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'menu_position'       => 5,
        'menu_icon'           => 'dashicons-book-alt',
        'supports'            => array('title', 'excerpt', 'thumbnail')
    );

    register_post_type('curso', $args);
}
add_action('init', 'entrenos_register_curso_post_type');

/**
 * Custom post type for Descontos
 */
function entrenos_register_desconto_post_type() {
    $labels = array(
        'name'               => __('Descontos', 'servidor2025'),
        'singular_name'      => __('Desconto', 'servidor2025'),
        'menu_name'          => __('Descontos', 'servidor2025'),
        'name_admin_bar'     => __('Desconto', 'servidor2025'),
        'add_new'            => __('Adicionar Novo', 'servidor2025'),
        'add_new_item'       => __('Adicionar Novo Desconto', 'servidor2025'),
        'new_item'           => __('Novo Desconto', 'servidor2025'),
        'edit_item'          => __('Editar Desconto', 'servidor2025'),
        'view_item'          => __('Ver Desconto', 'servidor2025'),
        'all_items'          => __('Todos os Descontos', 'servidor2025'),
        'search_items'       => __('Pesquisar Descontos', 'servidor2025'),
        'parent_item_colon'  => __('Descontos Pai:', 'servidor2025'),
        'not_found'          => __('Nenhum desconto encontrado.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhum desconto encontrado na lixeira.', 'servidor2025')
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_rest'       => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'desconto'),
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 6,
        'menu_icon'           => 'dashicons-tag',
        'supports'            => array('title', 'editor', 'thumbnail'),
    );

    register_post_type('desconto', $args);
}
add_action('init', 'entrenos_register_desconto_post_type');

/**
 * Register Atividade Taxonomy for Desconto post type
 */
function entrenos_register_atividade_taxonomy() {
    $labels = array(
        'name'              => __('Atividades', 'servidor2025'),
        'singular_name'     => __('Atividade', 'servidor2025'),
        'search_items'      => __('Buscar Atividades', 'servidor2025'),
        'all_items'         => __('Todas as Atividades', 'servidor2025'),
        'parent_item'       => __('Atividade Pai', 'servidor2025'),
        'parent_item_colon' => __('Atividade Pai:', 'servidor2025'),
        'edit_item'         => __('Editar Atividade', 'servidor2025'),
        'update_item'       => __('Atualizar Atividade', 'servidor2025'),
        'add_new_item'      => __('Adicionar Nova Atividade', 'servidor2025'),
        'new_item_name'     => __('Novo Nome de Atividade', 'servidor2025'),
        'menu_name'         => __('Atividades', 'servidor2025'),
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'atividade'),
    );

    register_taxonomy('atividade', 'desconto', $args);
}
add_action('init', 'entrenos_register_atividade_taxonomy');

/**
 * Custom post type for Galeria
 */
function entrenos_register_galeria_post_type() {
    $labels = array(
        'name'               => __('Galerias', 'servidor2025'),
        'singular_name'      => __('Galeria', 'servidor2025'),
        'menu_name'          => __('Galerias', 'servidor2025'),
        'name_admin_bar'     => __('Galeria', 'servidor2025'),
        'add_new'            => __('Adicionar Nova', 'servidor2025'),
        'add_new_item'       => __('Adicionar Nova Galeria', 'servidor2025'),
        'new_item'           => __('Nova Galeria', 'servidor2025'),
        'edit_item'          => __('Editar Galeria', 'servidor2025'),
        'view_item'          => __('Ver Galeria', 'servidor2025'),
        'all_items'          => __('Todas as Galerias', 'servidor2025'),
        'search_items'       => __('Pesquisar Galerias', 'servidor2025'),
        'parent_item_colon'  => __('Galerias Pai:', 'servidor2025'),
        'not_found'          => __('Nenhuma galeria encontrada.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhuma galeria encontrada na lixeira.', 'servidor2025')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_rest'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'galeria'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 7,
        'menu_icon'          => 'dashicons-format-gallery',
        'supports'           => array('thumbnail')
    );

    register_post_type('galeria', $args);
}
add_action('init', 'entrenos_register_galeria_post_type');

/**
 * Custom post type for Eventos
 */
function entrenos_register_evento_post_type() {
    $labels = array(
        'name'               => __('Eventos', 'servidor2025'),
        'singular_name'      => __('Evento', 'servidor2025'),
        'menu_name'          => __('Eventos', 'servidor2025'),
        'name_admin_bar'     => __('Evento', 'servidor2025'),
        'add_new'            => __('Adicionar Novo', 'servidor2025'),
        'add_new_item'       => __('Adicionar Novo Evento', 'servidor2025'),
        'new_item'           => __('Novo Evento', 'servidor2025'),
        'edit_item'          => __('Editar Evento', 'servidor2025'),
        'view_item'          => __('Ver Evento', 'servidor2025'),
        'all_items'          => __('Todos os Eventos', 'servidor2025'),
        'search_items'       => __('Pesquisar Eventos', 'servidor2025'),
        'parent_item_colon'  => __('Eventos Pai:', 'servidor2025'),
        'not_found'          => __('Nenhum evento encontrado.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhum evento encontrado na lixeira.', 'servidor2025')
    );
    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_rest'       => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'evento'),
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'menu_position'       => 8,
        'menu_icon'           => 'dashicons-calendar',
        'supports'            => array('title', 'editor', 'thumbnail', 'excerpt'),
    ); 
    register_post_type('evento', $args);
}
add_action('init', 'entrenos_register_evento_post_type');

/**
 * Custom post type for Local
 */
function entrenos_register_local_post_type() {
    $labels = array(
        'name'               => __('Locais', 'servidor2025'),
        'singular_name'      => __('Local', 'servidor2025'),
        'menu_name'          => __('Locais', 'servidor2025'),
        'name_admin_bar'     => __('Local', 'servidor2025'),
        'add_new'            => __('Adicionar Novo', 'servidor2025'),
        'add_new_item'       => __('Adicionar Novo Local', 'servidor2025'),
        'new_item'           => __('Novo Local', 'servidor2025'),
        'edit_item'          => __('Editar Local', 'servidor2025'),
        'view_item'          => __('Ver Local', 'servidor2025'),
        'all_items'          => __('Todos os Locais', 'servidor2025'),
        'search_items'       => __('Pesquisar Locais', 'servidor2025'),
        'parent_item_colon'  => __('Locais Pai:', 'servidor2025'),
        'not_found'          => __('Nenhum local encontrado.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhum local encontrado na lixeira.', 'servidor2025')
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array('slug' => 'local'),
        'capability_type'     => 'post',
        'has_archive'         => true,
        'hierarchical'        => false,
        'menu_position'       => 9,
        'menu_icon'           => 'dashicons-location',
        'supports'            => array('title', 'editor'),
    );

    register_post_type('local', $args);
}
add_action('init', 'entrenos_register_local_post_type');

/**
 * Custom post type for Programa
 */
function entrenos_register_programa_post_type() {
    $labels = array(
        'name'               => __('Programas', 'servidor2025'),
        'singular_name'      => __('Programa', 'servidor2025'),
        'menu_name'          => __('Programas', 'servidor2025'),
        'name_admin_bar'     => __('Programa', 'servidor2025'),
        'add_new'            => __('Adicionar Novo', 'servidor2025'),
        'add_new_item'       => __('Adicionar Novo Programa', 'servidor2025'),
        'new_item'           => __('Novo Programa', 'servidor2025'),
        'edit_item'          => __('Editar Programa', 'servidor2025'),
        'view_item'          => __('Ver Programa', 'servidor2025'),
        'all_items'          => __('Todos os Programas', 'servidor2025'),
        'search_items'       => __('Pesquisar Programas', 'servidor2025'),
        'parent_item_colon'  => __('Programas Pai:', 'servidor2025'),
        'not_found'          => __('Nenhum programa encontrado.', 'servidor2025'),
        'not_found_in_trash' => __('Nenhum programa encontrado na lixeira.', 'servidor2025')
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_rest'       => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'programa'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 10,
        'menu_icon'          => 'dashicons-media-document',
        'supports'           => array('title'),
    );

    register_post_type('programa', $args);
}
add_action('init', 'entrenos_register_programa_post_type');

/**
 * Restrict Local and Programa post types to administrators only
 */
function restrict_post_types_to_admin() {
    // Ensure function exists (avoids fatal in non-WP contexts)
    if (!function_exists('current_user_can')) {
        return;
    }

    // If current user is NOT administrator or editor, restrict access
    if (!(current_user_can('administrator') || current_user_can('editor'))) {
        // Remove Local post type menu
        remove_menu_page('edit.php?post_type=local');
        
        // Remove Programa post type menu
        remove_menu_page('edit.php?post_type=programa');
        
        // Block access to these post types
        global $pagenow, $typenow;
        
        if ($pagenow == 'edit.php' && isset($_GET['post_type']) && 
            ($_GET['post_type'] == 'local' || $_GET['post_type'] == 'programa')) {
            wp_die(__('You do not have permission to access this page.', 'servidor2025'));
        }
        
        if ($pagenow == 'post.php' && isset($_GET['post'])) {
            $post_type = get_post_type($_GET['post']);
            if ($post_type == 'local' || $post_type == 'programa') {
                wp_die(__('You do not have permission to edit this post.', 'servidor2025'));
            }
        }
    }
}
add_action('admin_menu', 'restrict_post_types_to_admin');
add_action('admin_init', 'restrict_post_types_to_admin');

/**
 * Auto-set Galeria post title and slug based on ACF post object
 */
function update_galeria_post_title_and_slug($post_id) {
    // Only run on galeria post type
    if (get_post_type($post_id) !== 'galeria') {
        return;
    }
    
    // Check if ACF is active
    if (!function_exists('get_field')) {
        return;
    }
    
    // Get the post object field
    $post_object = get_field('conteudo_de_referencia', $post_id);
    
    // If post object exists and has a title
    if ($post_object && isset($post_object->post_title)) {
        // Create new title with prefix
        $new_title = 'Galeria - ' . $post_object->post_title;
        
        // Create new slug based on post object's slug
        $new_slug = 'galeria-' . $post_object->post_name;
        
        // Update the post title and slug
        wp_update_post(array(
            'ID' => $post_id,
            'post_title' => $new_title,
            'post_name' => $new_slug
        ));
    }
}
add_action('acf/save_post', 'update_galeria_post_title_and_slug', 20);

