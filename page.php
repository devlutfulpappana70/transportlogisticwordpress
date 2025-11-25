<?php
/*
 * The template for displaying all pages.
 * Author & Copyright: wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */
$carriar_id    = (isset($post)) ? $post->ID : 0;
$carriar_id    = (is_home()) ? get_option('page_for_posts') : $carriar_id;
$carriar_meta  = get_post_meta($carriar_id, 'page_type_metabox', true);
if ($carriar_meta) {
	$carriar_content_padding = $carriar_meta['content_spacings'];
} else {
	$carriar_content_padding = 'section-padding';
}
// Top and Bottom Padding
if ($carriar_content_padding && $carriar_content_padding !== 'padding-default') {
	$carriar_content_top_spacings = isset($carriar_meta['content_top_spacings']) ? $carriar_meta['content_top_spacings'] : '';
	$carriar_content_bottom_spacings = isset($carriar_meta['content_bottom_spacings']) ? $carriar_meta['content_bottom_spacings'] : '';
	if ($carriar_content_padding === 'padding-custom') {
		$carriar_content_top_spacings = $carriar_content_top_spacings ? 'padding-top:' . carriar_check_px($carriar_content_top_spacings) . ';' : '';
		$carriar_content_bottom_spacings = $carriar_content_bottom_spacings ? 'padding-bottom:' . carriar_check_px($carriar_content_bottom_spacings) . ';' : '';
		$carriar_custom_padding = $carriar_content_top_spacings . $carriar_content_bottom_spacings;
	} else {
		$carriar_custom_padding = '';
	}
	$padding_class = '';
} else {
	$carriar_custom_padding = '';
	$padding_class = '';
}

// Page Layout
$page_layout_options = get_post_meta(get_the_ID(), 'page_layout_options', true);
if ($page_layout_options) {
	$carriar_page_layout = $page_layout_options['page_layout'];
	$page_sidebar_widget = $page_layout_options['page_sidebar_widget'];
} else {
	$carriar_page_layout = 'right-sidebar';
	$page_sidebar_widget = '';
}
$page_sidebar_widget = $page_sidebar_widget ? $page_sidebar_widget : 'sidebar-1';
if ($carriar_page_layout === 'extra-width') {
	$carriar_page_column = 'extra-width';
	$carriar_page_container = 'container-fluid';
} elseif ($carriar_page_layout === 'full-width') {
	$carriar_page_column = 'col-md-12';
	$carriar_page_container = 'container ';
} elseif (($carriar_page_layout === 'left-sidebar' || $carriar_page_layout === 'right-sidebar') && is_active_sidebar($page_sidebar_widget)) {
	if ($carriar_page_layout === 'left-sidebar') {
		$carriar_page_column = 'col-md-8 order-12';
	} else {
		$carriar_page_column = 'col-md-8';
	}
	$carriar_page_container = 'container ';
} else {
	$carriar_page_column = 'col-md-12';
	$carriar_page_container = 'container ';
}
$carriar_theme_page_comments = cs_get_option('theme_page_comments');
get_header();
?>
<div class="page-wrap <?php echo esc_attr($padding_class . '' . $carriar_content_padding); ?>">
	<div class="<?php echo esc_attr($carriar_page_container . '' . $carriar_page_layout); ?>" style="<?php echo esc_attr($carriar_custom_padding); ?>">
		<div class="row">
			<div class="<?php echo esc_attr($carriar_page_column); ?>">
				<div class="page-wraper clearfix">
					<?php
					while (have_posts()) : the_post();
						the_content();
						if (!$carriar_theme_page_comments && (comments_open() || get_comments_number())) :
							comments_template();
						endif;
					endwhile; // End of the loop.
					?>
				</div>
				<div class="page-link-wrap">
					<?php carriar_wp_link_pages(); ?>
				</div>
			</div>
			<?php
			// Sidebar
			if (($carriar_page_layout === 'left-sidebar' || $carriar_page_layout === 'right-sidebar') && is_active_sidebar($page_sidebar_widget)) {
				get_sidebar();
			}
			?>
		</div>
	</div>
</div>
<?php
get_footer();
