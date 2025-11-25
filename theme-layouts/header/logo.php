<?php
// Metabox
global $post;
$carriar_id    = ( isset( $post ) ) ? $post->ID : false;
$carriar_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $carriar_id;
$carriar_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $carriar_id;
$carriar_id    = ( ! is_tag() && ! is_archive() && ! is_search() && ! is_404() && ! is_singular('service') ) ? $carriar_id : false;
$carriar_meta  = get_post_meta( $carriar_id, 'page_type_metabox', true );
// Header Style

$carriar_logo = cs_get_option( 'carriar_logo' );

$logo_url = wp_get_attachment_url( $carriar_logo );
$carriar_logo_alt = get_post_meta( $carriar_logo, '_wp_attachment_image_alt', true );

if ( $logo_url ) {
  $logo_url = $logo_url;
} else {
 $logo_url = CARRIAR_IMAGES.'/logo.svg';
}

if ( has_nav_menu( 'primary' ) ) {
  $logo_padding = ' has_menu ';
}
else {
   $logo_padding = ' dont_has_menu ';
}


// Logo Spacings
// Logo Spacings
$carriar_brand_logo_top = cs_get_option( 'carriar_logo_top' );
$carriar_brand_logo_bottom = cs_get_option( 'carriar_logo_bottom' );
if ( $carriar_brand_logo_top ) {
  $carriar_brand_logo_top = 'padding-top:'. carriar_check_px( $carriar_brand_logo_top ) .';';
} else { $carriar_brand_logo_top = ''; }
if ( $carriar_brand_logo_bottom ) {
  $carriar_brand_logo_bottom = 'padding-bottom:'. carriar_check_px( $carriar_brand_logo_bottom ) .';';
} else { $carriar_brand_logo_bottom = ''; }
?>
<div class="site-logo <?php echo esc_attr( $logo_padding ); ?>"  style="<?php echo esc_attr( $carriar_brand_logo_top ); echo esc_attr( $carriar_brand_logo_bottom ); ?>">
   <?php if ( $carriar_logo ) {
    ?>
      <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
       <img src="<?php echo esc_url( $logo_url ); ?>" alt=" <?php echo esc_attr( $carriar_logo_alt ); ?>">
     </a>
   <?php } elseif( has_custom_logo() ) {
      the_custom_logo();
    } else {
    ?>
    <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
       <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo get_bloginfo('name'); ?>">
     </a>
   <?php
  } ?>
</div>