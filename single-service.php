<?php
/*
 * The template for displaying all single posts.
 * Author & Copyright: wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
get_header();
// Metabox
$carriar_id    = (isset($post)) ? $post->ID : 0;
$carriar_id    = (is_home()) ? get_option('page_for_posts') : $carriar_id;
$carriar_id    = (is_woocommerce_shop()) ? wc_get_page_id('shop') : $carriar_id;
$carriar_meta  = get_post_meta($carriar_id, 'page_type_metabox', true);
if ($carriar_meta) {
	$carriar_content_padding = $carriar_meta['content_spacings'];
} else {
	$carriar_content_padding = '';
}
// Padding - Metabox
if ($carriar_content_padding && $carriar_content_padding !== 'padding-default') {
	$carriar_content_top_spacings = $carriar_meta['content_top_spacings'];
	$carriar_content_bottom_spacings = $carriar_meta['content_bottom_spacings'];
	if ($carriar_content_padding === 'padding-custom') {
		$carriar_content_top_spacings = $carriar_content_top_spacings ? 'padding-top:' . carriar_check_px($carriar_content_top_spacings) . ';' : '';
		$carriar_content_bottom_spacings = $carriar_content_bottom_spacings ? 'padding-bottom:' . carriar_check_px($carriar_content_bottom_spacings) . ';' : '';
		$carriar_custom_padding = $carriar_content_top_spacings . $carriar_content_bottom_spacings;
	} else {
		$carriar_custom_padding = '';
	}
} else {
	$carriar_custom_padding = '';
}
// Theme Options
$carriar_sidebar_position = cs_get_option('service_sidebar_position');
$carriar_single_comment = cs_get_option('service_comment_form');
$carriar_sidebar_position = $carriar_sidebar_position ? $carriar_sidebar_position : 'sidebar-hide';
// Sidebar Position
if ($carriar_sidebar_position === 'sidebar-hide') {
	$carriar_layout_class = 'col-md-12 col col-xs-12';
	$carriar_sidebar_class = 'hide-sidebar';
} elseif ($carriar_sidebar_position === 'sidebar-left') {
	$carriar_layout_class = 'col col-lg-8 col-lg-push-4';
	$carriar_sidebar_class = 'left-sidebar';
} else {
	$carriar_layout_class = 'col-lg-8';
	$carriar_sidebar_class = 'right-sidebar';
} ?>
<div class="service-single-section section-padding <?php echo esc_attr($carriar_content_padding . ' ' . $carriar_sidebar_class); ?>" style="<?php echo esc_attr($carriar_custom_padding); ?>">
	<div class="container">
		<div class="row">
			<div class="<?php echo esc_attr($carriar_layout_class); ?>">
				<div class="service-single-content">
					<?php
					if (have_posts()) :
						/* Start the Loop */
						while (have_posts()) : the_post();
							if (post_password_required()) {
								echo '<div class="password-form">' . get_the_password_form() . '</div>';
							} else {
								get_template_part('theme-layouts/post/service', 'content');
								$carriar_single_comment = !$carriar_single_comment ? comments_template() : '';
							}
						endwhile;
					else :
						get_template_part('theme-layouts/post/content', 'none');
					endif; ?>
				</div><!-- Blog Div -->
				<?php
				wp_reset_postdata(); ?>
			</div><!-- Content Area -->
			<?php
			if ($carriar_sidebar_position !== 'sidebar-hide') {
				get_sidebar(); // Sidebar
			} ?>
		</div>
	</div>
</div>
<?php
get_footer();
