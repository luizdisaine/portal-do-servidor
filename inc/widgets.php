<?php
// Register widget areas
    register_sidebar(array(
        'name'          => 'Sidebar',
        'id'            => 'sidebar',
        'description'   => 'Main sidebar widget area',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    // Register footer widget areas
    register_sidebar(array(
        'name'          => 'Footer Widget Area 1',
        'id'            => 'footer',
        'description'   => 'Footer widget area 1',
        'before_widget' => '<div id="%1$s" class="col-lg-3 col-md-2 footer-links %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));