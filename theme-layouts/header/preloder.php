<?php
	// Logo Image
	// Metabox - Header Transparent
	$carriar_id    = ( isset( $post ) ) ? $post->ID : 0;
	$carriar_id    = ( is_home() ) ? get_option( 'page_for_posts' ) : $carriar_id;
	$carriar_id    = ( is_woocommerce_shop() ) ? wc_get_page_id( 'shop' ) : $carriar_id;
	$carriar_meta  = get_post_meta( $carriar_id, 'page_type_metabox'. true );
    $carriar_preloader_image  = cs_get_option( 'preloader_image' );

    $carriar_preloader_url = wp_get_attachment_url( $carriar_preloader_image );
    $carriar_preloader_alt = get_post_meta( $carriar_preloader_image, '_wp_attachment_image_alt', true );

    if ( $carriar_preloader_url ) {
        $carriar_preloader_url = $carriar_preloader_url;
    } else {
        $carriar_preloader_url = CARRIAR_IMAGES.'/loading.svg';
    }

?>
<!-- start preloader -->
<div class="preloader">
    <div class="vertical-centered-box">
        <div class="content">
            <div class="loader-circle"></div>
            <div class="loader-line-mask">
                <div class="loader-line"></div>
            </div>
           <img src="<?php echo esc_url( $carriar_preloader_url ); ?>" alt="<?php echo esc_attr( $carriar_preloader_alt ); ?>">
        </div>
    </div>
</div>
<!-- end preloader -->