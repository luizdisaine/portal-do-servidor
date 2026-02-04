<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php if (is_front_page()) { bloginfo('name'); echo ' | '; bloginfo( 'description' ); } else { bloginfo('name'); echo ' | '; single_post_title(); } ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  <!-- Favicons -->
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- WP Head -->
  <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="d-none d-md-flex align-items-center">
          <i class="bi bi-clock me-1"></i><?php echo wp_date( 'j \d\e F \d\e Y' ); ?>
        </div>
        <div class="d-flex align-items-center">
          <i class="bi bi-phone me-1"></i> Fale com o RH! 31 3561 3227
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-end">
        <?php the_custom_logo();
        get_template_part( 'assets/nav/main' );
        ?>
      </div>

    </div>

  </header>
  <main class="main">
<?php 
  if(is_front_page()) {
  get_template_part( 'assets/carousel' );
  get_template_part( 'assets/search' );
  } else {
    get_template_part( 'assets/search' );
  ?>
    
    <!-- Page Title -->
    <div class="page-title">
      <?php
      $thumbnail_url = '';
      if (is_page() && !has_post_thumbnail()) {
          $parent_id = wp_get_post_parent_id(get_the_ID());
          if ($parent_id && has_post_thumbnail($parent_id)) {
          $thumbnail_url = get_the_post_thumbnail_url($parent_id);
          }
      } else if (has_post_thumbnail() && !is_singular('curso')) {
          $thumbnail_url = get_the_post_thumbnail_url();
      }
      ?>
      <?php if(!is_singular('post')) : ?>
      <div class="heading d-flex" style="background-image: url(<?php echo $thumbnail_url; ?>);" >
            <h1 class="heading-title m-auto">
              <?php 
                if (is_home() or is_archive()) {
                // If it's the blog page, show the title of the page set as "Posts page" in Settings
                // For archives, show the archive title
                if (is_home()) {
                  $posts_page_id = get_option('page_for_posts');
                  echo get_the_title($posts_page_id);
                } else {
                    // For post type archives, prepend the post type name to the archive title
                    if (is_post_type_archive()) {
                    $post_type = get_post_type_object(get_post_type());
                    echo $post_type->labels->name;
                    } else {
                    echo get_the_archive_title();
                    }
                }
              } else {
                the_title();
              }
              ?>
            </h1>
      </div>
      <?php 
      endif;
      get_template_part( 'assets/breadcrumbs' );
      } ?>
    </div><!-- End Page Title -->