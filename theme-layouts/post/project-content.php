<?php
/**
 * Single Event.
 */
$carriar_large_image =  wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'fullsize', false, '' );
$carriar_large_image = $carriar_large_image[0];
$image_alt = get_post_meta( $carriar_large_image, '_wp_attachment_image_alt', true);
$project_options = get_post_meta( get_the_ID(), 'project_options', true );
$project_page_options = get_post_meta( get_the_ID(), 'project_page_options', true );

$carriar_prev_pro = cs_get_option('prev_service');
$carriar_next_pro = cs_get_option('next_servic');
$carriar_prev_pro = ($carriar_prev_pro) ? $carriar_prev_pro : esc_html__('Previous project', 'carriar');
$carriar_next_pro = ($carriar_next_pro) ? $carriar_next_pro : esc_html__('Next project', 'carriar');
$carriar_prev_post = get_previous_post( '', false);
$carriar_next_post = get_next_post( '', false);

?>        
<div class="content-area">
			<div class="project-thumb">
				<?php if ( isset( $carriar_large_image ) ): ?>
        <img src="<?php echo esc_url( $carriar_large_image ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
      	<?php endif ?>
			</div>
			<div class="project-article">
     		<?php the_content(); ?>
     </div>
</div> 

 