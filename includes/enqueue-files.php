<?php
/*
 * All CSS and JS files are enqueued from this file
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

/**
 * Enqueue Files for FrontEnd
 */
function carriar_google_font_url() {
    $font_url = '';
    if ( 'off' !== esc_html__( 'on', 'carriar' ) ) {
        $font_url = add_query_arg( 'family', urlencode( 'Quicksand:wght@400;500;600;700&display=swap' ), "//fonts.googleapis.com/css2" );
    }
     return str_replace( array("%3A","%40", "%3B", "%26", "%3D"), array(":", "@", ";", "&", "="), $font_url );
}

if ( ! function_exists( 'carriar_scripts_styles' ) ) {
  function carriar_scripts_styles() {

    // Styles
    wp_enqueue_style( 'themify-icons', CARRIAR_CSS .'/themify-icons.css', array(), '4.6.3', 'all' );
    wp_enqueue_style( 'flaticon', CARRIAR_CSS .'/flaticon.css', array(), '1.0.0', 'all' );
    wp_enqueue_style( 'bootstrap', CARRIAR_CSS .'/bootstrap.min.css', array(), '5.0.1', 'all' );
    wp_enqueue_style( 'animate', CARRIAR_CSS .'/animate.css', array(), '3.5.1', 'all' );
    wp_enqueue_style( 'odometer', CARRIAR_CSS .'/odometer.css', array(), '0.4.8', 'all' );
    wp_enqueue_style( 'progresscircle', CARRIAR_CSS .'/progresscircle.css', array(), '1.0.0', 'all' );
    wp_enqueue_style( 'owl-carousel', CARRIAR_CSS .'/owl.carousel.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'owl-theme', CARRIAR_CSS .'/owl.theme.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'slick', CARRIAR_CSS .'/slick.css', array(), '1.6.0', 'all' );
    wp_enqueue_style( 'swiper', CARRIAR_CSS .'/swiper.min.css', array(), '4.0.7', 'all' );
    wp_enqueue_style( 'slick-theme', CARRIAR_CSS .'/slick-theme.css', array(), '1.6.0', 'all' );
    wp_enqueue_style( 'owl-transitions', CARRIAR_CSS .'/owl.transitions.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'fancybox', CARRIAR_CSS .'/fancybox.css', array(), '2.0.0', 'all' );
    wp_enqueue_style( 'carriar-style', CARRIAR_CSS .'/styles.css', array(), CARRIAR_VERSION, 'all' );
    wp_enqueue_style( 'element', CARRIAR_CSS .'/elements.css', array(), CARRIAR_VERSION, 'all' );
    if ( !function_exists('cs_framework_init') ) {
      wp_enqueue_style('carriar-default-style', get_template_directory_uri() . '/style.css', array(),  CARRIAR_VERSION, 'all' );
    }
    wp_enqueue_style( 'consoel-google-fonts', esc_url( carriar_google_font_url() ), array(), CARRIAR_VERSION, 'all' );
    // Scripts
    wp_enqueue_script( 'bootstrap', CARRIAR_SCRIPTS . '/bootstrap.min.js', array( 'jquery' ), '5.0.1', true );
    wp_enqueue_script( 'imagesloaded');
    wp_enqueue_script( 'isotope', CARRIAR_SCRIPTS . '/isotope.min.js', array( 'jquery' ), '2.2.2', true );
    wp_enqueue_script( 'fancybox', CARRIAR_SCRIPTS . '/fancybox.min.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'instafeed', CARRIAR_SCRIPTS . '/instafeed.min.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'circle-progress', CARRIAR_SCRIPTS . '/progresscircle.js', array( 'jquery' ), '2.1.5', true );
    wp_enqueue_script( 'masonry');
    wp_enqueue_script( 'owl-carousel', CARRIAR_SCRIPTS . '/owl-carousel.js', array( 'jquery' ), '2.0.0', true );
    wp_enqueue_script( 'jquery-easing', CARRIAR_SCRIPTS . '/jquery-easing.js', array( 'jquery' ), '1.4.0', true );
    wp_enqueue_script( 'wow', CARRIAR_SCRIPTS . '/wow.min.js', array( 'jquery' ), '1.4.0', true );
    wp_enqueue_script( 'odometer', CARRIAR_SCRIPTS . '/odometer.min.js', array( 'jquery' ), '0.4.8', true );
    wp_enqueue_script( 'magnific-popup', CARRIAR_SCRIPTS . '/magnific-popup.js', array( 'jquery' ), '1.1.0', true );
    wp_enqueue_script( 'slick-slider', CARRIAR_SCRIPTS . '/slick-slider.js', array( 'jquery' ), '1.6.0', true );
    wp_enqueue_script( 'moving-animation', CARRIAR_SCRIPTS . '/moving-animation.js', array( 'jquery' ), '1.0.0', true );
    wp_enqueue_script( 'swiper', CARRIAR_SCRIPTS . '/swiper.min.js', array( 'jquery' ), '4.0.7', true );
    wp_enqueue_script( 'wc-quantity-increment', CARRIAR_SCRIPTS . '/wc-quantity-increment.js', array( 'jquery' ), '1.0.0', true );
    wp_enqueue_script( 'carriar-scripts', CARRIAR_SCRIPTS . '/scripts.js', array( 'jquery' ), CARRIAR_VERSION, true );
    // Comments
    wp_enqueue_script( 'carriar-inline-validate', CARRIAR_SCRIPTS . '/jquery.validate.min.js', array( 'jquery' ), '1.9.0', true );
    wp_add_inline_script( 'carriar-validate', 'jQuery(document).ready(function($) {$("#commentform").validate({rules: {author: {required: true,minlength: 2},email: {required: true,email: true},comment: {required: true,minlength: 10}}});});' );

    // Responsive Active
    $carriar_viewport = cs_get_option('theme_responsive');
    if( !$carriar_viewport ) {
      wp_enqueue_style( 'carriar-responsive', CARRIAR_CSS .'/responsive.css', array(), CARRIAR_VERSION, 'all' );
    }

    // Adds support for pages with threaded comments
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
      wp_enqueue_script( 'comment-reply' );
    }

  }
  add_action( 'wp_enqueue_scripts', 'carriar_scripts_styles' );
}

/**
 * Enqueue Files for BackEnd
 */
if ( ! function_exists( 'carriar_admin_scripts_styles' ) ) {
  function carriar_admin_scripts_styles() {

    wp_enqueue_style( 'carriar-admin-main', CARRIAR_CSS . '/admin-styles.css', true );
    wp_enqueue_style( 'flaticon', CARRIAR_CSS . '/flaticon.css', true );
    wp_enqueue_style( 'themify-icons', CARRIAR_CSS . '/themify-icons.css', true );
    wp_enqueue_script( 'carriar-admin-scripts', CARRIAR_SCRIPTS . '/admin-scripts.js', true );

  }
  add_action( 'admin_enqueue_scripts', 'carriar_admin_scripts_styles' );
}
