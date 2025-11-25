<?php
$carriar_id    = ( isset( $post ) ) ? $post->ID : 0;
$carriar_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $carriar_id;
$carriar_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $carriar_id;
$carriar_meta  = get_post_meta( $carriar_id, 'page_type_metabox', true);

// Header Style
if ( $carriar_meta ) {
  $carriar_header_design  = $carriar_meta['select_header_design'];
} else {
  $carriar_header_design  = cs_get_option( 'select_header_design' );
}

if ( $carriar_header_design === 'default' ) {
  $carriar_header_design_actual  = cs_get_option( 'select_header_design' );
} else {
  $carriar_header_design_actual = ( $carriar_header_design ) ? $carriar_header_design : cs_get_option('select_header_design');
}
$carriar_header_design_actual = $carriar_header_design_actual ? $carriar_header_design_actual : 'style_two';

$carriar_cart_widget  = cs_get_option( 'carriar_cart_widget' );
$carriar_search  = cs_get_option( 'carriar_header_search' );

$carriar_menu_cta  = cs_get_option( 'carriar_menu_cta' );
$header_cta_text  = cs_get_option( 'header_cta_text' );
$header_cta_link  = cs_get_option( 'header_cta_link' );

?>
<div class="col-lg-1 col-md-2 col-2">
  <div class="header-search-form-wrapper header-right">
      <?php if ( $carriar_menu_cta ) { ?>
        <div class="close-form">
            <a class="theme-btn" href="<?php echo esc_url( $header_cta_link ); ?>">
              <?php echo esc_html( $header_cta_text ) ?>
            </a>
        </div>
      <?php }
      if ( $carriar_cart_widget && class_exists( 'WooCommerce' ) ) {
        get_template_part( 'theme-layouts/header/top','cart' );
      }
      if ( !$carriar_search ) { ?>
      <div class="cart-search-contact">
          <button class="search-toggle-btn"><i class="fi flaticon-search"></i></button>
          <div class="header-search-form">
              <form method="get" action="<?php echo esc_url( home_url('/') ); ?>" class="form" >
                  <div>
                      <input type="text" name="s" class="form-control" placeholder="<?php echo esc_attr__( 'Search here','carriar' ); ?>">
                      <button type="submit"><i class="fi flaticon-search"></i></button>
                  </div>
              </form>
          </div>
      </div>
    <?php } ?>
  </div>
</div>
