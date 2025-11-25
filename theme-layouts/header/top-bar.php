<?php
// Metabox
global $post;
$carriar_id    = ( isset( $post ) ) ? $post->ID : false;
$carriar_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $carriar_id;
$carriar_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $carriar_id;
$carriar_id    = ( ! is_tag() && ! is_archive() && ! is_search() && ! is_404() && ! is_singular('testimonial') ) ? $carriar_id : false;
$carriar_meta  = get_post_meta( $carriar_id, 'page_type_metabox', true );
  if ($carriar_meta) {
    $carriar_topbar_options = $carriar_meta['topbar_options'];
  } else {
    $carriar_topbar_options = '';
  }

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

// Define Theme Options and Metabox varials in right way!
if ($carriar_meta) {
  if ($carriar_topbar_options === 'custom' && $carriar_topbar_options !== 'default') {
    $carriar_top_left          = $carriar_meta['top_left'];
    $carriar_top_right          = $carriar_meta['top_right'];
    $carriar_hide_topbar        = $carriar_topbar_options;
    $carriar_topbar_bg          = $carriar_meta['topbar_bg'];
    if ($carriar_topbar_bg) {
      $carriar_topbar_bg = 'background-color: '. $carriar_topbar_bg .';';
    } else {$carriar_topbar_bg = '';}
  } else {
    $carriar_top_left          = cs_get_option('top_left');
    $carriar_top_right          = cs_get_option('top_right');
    $carriar_hide_topbar        = cs_get_option('top_bar');
    $carriar_topbar_bg          = '';
  }
} else {
  // Theme Options fields
  $carriar_top_left         = cs_get_option('top_left');
  $carriar_top_right          = cs_get_option('top_right');
  $carriar_hide_topbar        = cs_get_option('top_bar');
  $carriar_topbar_bg          = '';
}
// All options
if ( $carriar_meta && $carriar_topbar_options === 'custom' && $carriar_topbar_options !== 'default' ) {
  $carriar_top_right = ( $carriar_top_right ) ? $carriar_meta['top_right'] : cs_get_option('top_right');
  $carriar_top_left = ( $carriar_top_left ) ? $carriar_meta['top_left'] : cs_get_option('top_left');
} else {
  $carriar_top_right = cs_get_option('top_right');
  $carriar_top_left = cs_get_option('top_left');
}
if ( $carriar_meta && $carriar_topbar_options !== 'default' ) {
  if ( $carriar_topbar_options === 'hide_topbar' ) {
    $carriar_hide_topbar = 'hide';
  } else {
    $carriar_hide_topbar = 'show';
  }
} else {
  $carriar_hide_topbar_check = cs_get_option( 'top_bar' );
  if ( $carriar_hide_topbar_check === true ) {
     $carriar_hide_topbar = 'hide';
  } else {
     $carriar_hide_topbar = 'show';
  }
}
if ( $carriar_meta ) {
  $carriar_topbar_bg = ( $carriar_topbar_bg ) ? $carriar_meta['topbar_bg'] : '';
} else {
  $carriar_topbar_bg = '';
}
if ( $carriar_topbar_bg ) {
  $carriar_topbar_bg = 'background-color: '. $carriar_topbar_bg .';';
} else { $carriar_topbar_bg = ''; }

if( $carriar_hide_topbar === 'show' && ( $carriar_top_left || $carriar_top_right ) ) {
?>
 <div class="topbar" style="<?php echo esc_attr( $carriar_topbar_bg ); ?>">
    <div class="container-fluid">
        <div class="row">
            <div class="col col-md-7 col-sm-12 col-12">
               <?php echo do_shortcode( $carriar_top_left ); ?>
            </div>
            <div class="col col-md-5 col-sm-12 col-12">
                <?php echo do_shortcode( $carriar_top_right ); ?>
            </div>
        </div>
    </div>
</div> <!-- end topbar -->
<?php } // Hide Topbar - From Metabox