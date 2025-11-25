<?php
/*
 * The template for displaying the footer.
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

$carriar_id    = (isset($post)) ? $post->ID : 0;
$carriar_id    = (is_home()) ? get_option('page_for_posts') : $carriar_id;
$carriar_id    = (is_woocommerce_shop()) ? wc_get_page_id('shop') : $carriar_id;
$carriar_meta  = get_post_meta($carriar_id, 'page_type_metabox', true);
$carriar_ft_bg = cs_get_option('carriar_ft_bg');
$carriar_attachment = wp_get_attachment_image_src($carriar_ft_bg, 'full');
$carriar_attachment = $carriar_attachment ? $carriar_attachment[0] : '';
if ($carriar_meta) {
	$carriar_footer_design  = $carriar_meta['select_footer_design'];
	if ($carriar_footer_design != 'theme') {
		$carriar_footer_design = $carriar_footer_design;
	} else {
		$carriar_footer_design = cs_get_option('select_footer_design');
	}
} else {
	$carriar_footer_design  = cs_get_option('select_footer_design');
}

if (is_numeric($carriar_footer_design)) {
	$footer_class = 'footer-builder';
} else {
	$footer_class = 'wpo-site-footer clearfix';
}

if ($carriar_attachment && !is_numeric($carriar_footer_design)) {
	$bg_url = ' style="';
	$bg_url .= ($carriar_attachment) ? 'background-image: url( ' . esc_url($carriar_attachment) . ' );' : '';
	$bg_url .= '"';
} else {
	$bg_url = '';
}

if ($carriar_meta) {
	$carriar_hide_footer  = $carriar_meta['hide_footer'];
} else {
	$carriar_hide_footer = '';
}
if (!$carriar_hide_footer) { // Hide Footer Metabox
	$hide_copyright = cs_get_option('hide_copyright');

?>
	<!-- Footer -->
	<footer class="<?php echo esc_attr($footer_class); ?>" <?php echo wp_kses($bg_url, array('img' => array('src' => array(), 'alt' => array()),)); ?>>
		<?php if (is_numeric($carriar_footer_design)) {
			$footer_builder = new WP_Query(
				array(
					'post_type' => 'footerbuilder',
					'posts_per_page' => 1,
					'p' => $carriar_footer_design,
					'orderby' => 'none',
					'order' => 'DESC'
				)
			);

			if ($footer_builder->have_posts()) {
				while ($footer_builder->have_posts()) {
					$footer_builder->the_post();
					the_content();
				}
			}
			wp_reset_postdata();
		} else {
			$footer_widget_block = cs_get_option('footer_widget_block');
			if ($footer_widget_block) {
				get_template_part('theme-layouts/footer/footer', 'widgets');
			}
			if (!$hide_copyright) {
				get_template_part('theme-layouts/footer/footer', 'copyright');
			}
		} ?>
	</footer>
	<!-- Footer -->
<?php } // Hide Footer Metabox 
?>
</div><!--carriar-theme-wrapper -->
<?php wp_footer(); ?>
</body>

</html>