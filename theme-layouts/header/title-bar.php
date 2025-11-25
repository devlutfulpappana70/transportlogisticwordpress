<?php
	// Metabox
	$carriar_id    = ( isset( $post ) ) ? $post->ID : 0;
	$carriar_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $carriar_id;
	$carriar_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $carriar_id;
	$carriar_meta  = get_post_meta( $carriar_id, 'page_type_metabox', true );
	if ($carriar_meta && is_page()) {
		$carriar_title_bar_padding = $carriar_meta['title_area_spacings'];
	} else { $carriar_title_bar_padding = ''; }
	// Padding - Theme Options
	if ($carriar_title_bar_padding && $carriar_title_bar_padding !== 'padding-default') {
		$carriar_title_top_spacings = $carriar_meta['title_top_spacings'];
		$carriar_title_bottom_spacings = $carriar_meta['title_bottom_spacings'];
		if ($carriar_title_bar_padding === 'padding-custom') {
			$carriar_title_top_spacings = $carriar_title_top_spacings ? 'padding-top:'. carriar_check_px($carriar_title_top_spacings) .';' : '';
			$carriar_title_bottom_spacings = $carriar_title_bottom_spacings ? 'padding-bottom:'. carriar_check_px($carriar_title_bottom_spacings) .';' : '';
			$carriar_custom_padding = $carriar_title_top_spacings . $carriar_title_bottom_spacings;
		} else {
			$carriar_custom_padding = '';
		}
	} else {
		$carriar_title_bar_padding = cs_get_option('title_bar_padding');
		$carriar_titlebar_top_padding = cs_get_option('titlebar_top_padding');
		$carriar_titlebar_bottom_padding = cs_get_option('titlebar_bottom_padding');
		if ($carriar_title_bar_padding === 'padding-custom') {
			$carriar_titlebar_top_padding = $carriar_titlebar_top_padding ? 'padding-top:'. carriar_check_px($carriar_titlebar_top_padding) .';' : '';
			$carriar_titlebar_bottom_padding = $carriar_titlebar_bottom_padding ? 'padding-bottom:'. carriar_check_px($carriar_titlebar_bottom_padding) .';' : '';
			$carriar_custom_padding = $carriar_titlebar_top_padding . $carriar_titlebar_bottom_padding;
		} else {
			$carriar_custom_padding = '';
		}
	}
	// Banner Type - Meta Box
	if ($carriar_meta && is_page()) {
		$carriar_banner_type = $carriar_meta['banner_type'];
	} else { $carriar_banner_type = ''; }
	// Header Style
	if ($carriar_meta) {
	  $carriar_header_design  = $carriar_meta['select_header_design'];
	  $carriar_hide_breadcrumbs  = $carriar_meta['hide_breadcrumbs'];
	} else {
	  $carriar_header_design  = cs_get_option('select_header_design');
	  $carriar_hide_breadcrumbs = cs_get_option('need_breadcrumbs');
	}
	if ( $carriar_header_design === 'default') {
	  $carriar_header_design_actual  = cs_get_option('select_header_design');
	} else {
	  $carriar_header_design_actual = ( $carriar_header_design ) ? $carriar_header_design : cs_get_option('select_header_design');
	}
	if ( $carriar_header_design_actual == 'style_two') {
		$overly_class = ' overly';
	} else {
		$overly_class = ' ';
	}
	// Overlay Color - Theme Options
		if ($carriar_meta && is_page()) {
			$carriar_bg_overlay_color = $carriar_meta['titlebar_bg_overlay_color'];
			$title_color = isset($carriar_meta['title_color']) ? $carriar_meta['title_color'] : '';
		} else { $carriar_bg_overlay_color = ''; }
		if (!empty($carriar_bg_overlay_color)) {
			$carriar_bg_overlay_color = $carriar_bg_overlay_color;
			$title_color = $title_color;
		} else {
			$carriar_bg_overlay_color = cs_get_option('titlebar_bg_overlay_color');
			$title_color = cs_get_option('title_color');
		}
		$e_uniqid        = uniqid();
		$inline_style  = '';
		if ( $carriar_bg_overlay_color ) {
		 $inline_style .= '.page-title-'.$e_uniqid .'.page-title {';
		 $inline_style .= ( $carriar_bg_overlay_color ) ? 'background-color:'. $carriar_bg_overlay_color.';' : '';
		 $inline_style .= '}';
		}
		if ( $title_color ) {
		 $inline_style .= '.page-title-'.$e_uniqid .'.page-title h2, .page-title-'.$e_uniqid .'.page-title .breadcrumb li, .page-title-'.$e_uniqid .'.page-title .breadcrumbs ul li a {';
		 $inline_style .= ( $title_color ) ? 'color:'. $title_color.';' : '';
		 $inline_style .= '}';
		}
		// add inline style
		add_inline_style( $inline_style );
		$styled_class  = ' page-title-'.$e_uniqid;
	// Background - Type
	if( $carriar_meta ) {
		$title_bar_bg = $carriar_meta['title_area_bg'];
	} else {
		$title_bar_bg = '';
	}
	$carriar_custom_header = get_custom_header();
	$header_text_color = get_theme_mod( 'header_textcolor' );
	$background_color = get_theme_mod( 'background_color' );
	if( isset( $title_bar_bg['image'] ) && ( $title_bar_bg['image'] ||  $title_bar_bg['color'] ) ) {
	  extract( $title_bar_bg );
	  $carriar_background_image       = ( ! empty( $image ) ) ? 'background-image: url(' . esc_url($image) . ');' : '';
	  $carriar_background_repeat      = ( ! empty( $image ) && ! empty( $repeat ) ) ? ' background-repeat: ' . esc_attr( $repeat) . ';' : '';
	  $carriar_background_position    = ( ! empty( $image ) && ! empty( $position ) ) ? ' background-position: ' . esc_attr($position) . ';' : '';
	  $carriar_background_size    = ( ! empty( $image ) && ! empty( $size ) ) ? ' background-size: ' . esc_attr($size) . ';' : '';
	  $carriar_background_attachment    = ( ! empty( $image ) && ! empty( $size ) ) ? ' background-attachment: ' . esc_attr( $attachment ) . ';' : '';
	  $carriar_background_color       = ( ! empty( $color ) ) ? ' background-color: ' . esc_attr( $color ) . ';' : '';
	  $carriar_background_style       = ( ! empty( $image ) ) ? $carriar_background_image . $carriar_background_repeat . $carriar_background_position . $carriar_background_size . $carriar_background_attachment : '';
	  $carriar_title_bg = ( ! empty( $carriar_background_style ) || ! empty( $carriar_background_color ) ) ? $carriar_background_style . $carriar_background_color : '';
	} elseif( $carriar_custom_header->url ) {
		$carriar_title_bg = 'background-image:  url('. esc_url( $carriar_custom_header->url ) .');';
	} else {
		$carriar_title_bg = '';
	}
	if($carriar_banner_type === 'hide-title-area') { // Hide Title Area
	} elseif($carriar_meta && $carriar_banner_type === 'revolution-slider') { // Hide Title Area
		echo do_shortcode($carriar_meta['page_revslider']);
	} else {
	?>
 <!-- start page-title -->
  <section class="wpo-page-title <?php echo esc_attr( $overly_class.$styled_class.' '.$carriar_banner_type ); ?>" style="<?php echo esc_attr( $carriar_title_bg.' '.$carriar_custom_padding ); ?>">
	    <div class="container">
	        <div class="row">
	            <div class="col col-xs-12">
	                <div class="wpo-breadcumb-wrap">
	                    <h2><?php echo carriar_title_area(); ?></h2>
	                    <?php if ( !$carriar_hide_breadcrumbs && function_exists( 'breadcrumb_trail' )) { breadcrumb_trail();  } ?>
	                </div>
	            </div>
	        </div> <!-- end row -->
	    </div> <!-- end container -->
	</section>
  <!-- end page-title -->
<?php } ?>