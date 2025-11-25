<?php
/*
 * The search template file.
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
	$carriar_content_padding = isset($carriar_meta['content_spacings']) ? $carriar_meta['content_spacings'] : '';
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
$carriar_sidebar_position = cs_get_option('blog_sidebar_position');
$carriar_sidebar_position = $carriar_sidebar_position ? $carriar_sidebar_position : 'sidebar-right';
$carriar_blog_widget = cs_get_option('blog_widget');
$carriar_blog_widget = $carriar_blog_widget ? $carriar_blog_widget : 'sidebar-1';

if (isset($_GET['sidebar'])) {
	$carriar_sidebar_position = $_GET['sidebar'];
}

$carriar_sidebar_position = $carriar_sidebar_position ? $carriar_sidebar_position : 'sidebar-right';

// Sidebar Position
if ($carriar_sidebar_position === 'sidebar-hide') {
	$layout_class = 'col col col-md-10 col-md-offset-1';
	$carriar_sidebar_class = 'hide-sidebar';
} elseif ($carriar_sidebar_position === 'sidebar-left' && is_active_sidebar($carriar_blog_widget)) {
	$layout_class = 'col col-md-8 col-md-push-3';
	$carriar_sidebar_class = 'left-sidebar';
} elseif (is_active_sidebar($carriar_blog_widget)) {
	$layout_class = 'col col-md-8';
	$carriar_sidebar_class = 'right-sidebar';
} else {
	$layout_class = 'col col-md-12';
	$carriar_sidebar_class = 'hide-sidebar';
}
?>
<div class="wpo-blog-pg-section section-padding">
	<div class="container <?php echo esc_attr($carriar_content_padding . ' ' . $carriar_sidebar_class); ?>" style="<?php echo esc_attr($carriar_custom_padding); ?>">
		<div class="row">
			<div class="<?php echo esc_attr($layout_class); ?>">
				<div class="blog-content">
					<?php
					if (have_posts()) :
						/* Start the Loop */
						while (have_posts()) : the_post();
							get_template_part('theme-layouts/post/content', 'search');
						endwhile;
					else :
						get_template_part('theme-layouts/post/content', 'none');
					endif;
					carriar_posts_navigation();
					wp_reset_postdata(); ?>
				</div>
			</div><!-- Content Area -->
			<?php
			if ($carriar_sidebar_position !== 'sidebar-hide' && is_active_sidebar($carriar_blog_widget)) {
				get_sidebar(); // Sidebar
			} ?>
		</div>
	</div>
</div>
<?php
get_footer();
