        <?php
        if(!wp_is_mobile()) {
        wp_nav_menu(array(
          'depth'          => '3',
          'theme_location'  => 'primary',
          'container'       => 'nav',
          'container_id'    => 'navmenu',
          'container_class' => 'navmenu',
          'menu_class'      => 'menu',
          //'items_wrap'      => '<ul>%3$s</ul>',
          //'walker'          => new WP_Bootstrap_Walker(),
        ));
        } else {
          wp_nav_menu(array(
            'depth'          => '1',
            'theme_location'  => 'mobile',
            'container'       => 'nav',
            'container_id'    => 'navmenu',
            'container_class' => 'navmenu',
            'menu_class'      => 'menu',
            //'items_wrap'      => '<ul>%3$s</ul>',
            //'walker'          => new WP_Bootstrap_Walker(),
          ));
        }
        ?>

        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>