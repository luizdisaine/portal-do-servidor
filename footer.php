<footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row">
        <div class="col-lg-3 col-md-4 col-sm-12">
          <div class="row gy-4">
            <div class="col-lg-12 col-md-12 footer-about">
              <h1><?php bloginfo('name'); ?></h1>
              <div class="footer-contact pt-3">
                <p>Av. Queiroz Júnior, 620</p>
                <p>Itabirito - MG | 35450-228</p>
                <p class="mt-3"><strong>Phone:</strong> <span>31 3561 3227</span></p>
                <p><strong>Email:</strong> <span>rh@pmi.mg.gov.br</span></p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-9 col-md-8 col-sm-12">
          <div class="row">
            <?php get_sidebar( 'footer' ); ?>
          </div>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p><?php echo date('Y'); ?> © <span>Copyright</span> <?php _e('Prefeitura de Itabirito.','servidor2025'); ?><span><?php _e('Todos os direitos reservados.','servidor2025') ?></span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

<?php
  // WP Footer
  wp_footer();

?>

</body>

</html>