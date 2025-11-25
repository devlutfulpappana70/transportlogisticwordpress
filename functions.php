<?php
/*
 * Carriar Theme's Functions
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

/**
 * Define - Folder Paths
 */

define('CARRIAR_THEMEROOT_URI', get_template_directory_uri());
define('CARRIAR_CSS', CARRIAR_THEMEROOT_URI . '/assets/css');
define('CARRIAR_IMAGES', CARRIAR_THEMEROOT_URI . '/assets/images');
define('CARRIAR_SCRIPTS', CARRIAR_THEMEROOT_URI . '/assets/js');
define('CARRIAR_FRAMEWORK', get_template_directory() . '/includes');
define('CARRIAR_LAYOUT', get_template_directory() . '/theme-layouts');
define('CARRIAR_CS_IMAGES', CARRIAR_THEMEROOT_URI . '/includes/theme-options/framework-extend/images');
define('CARRIAR_CS_FRAMEWORK', get_template_directory() . '/includes/theme-options/framework-extend'); // Called in Icons field *.json
define('CARRIAR_ADMIN_PATH', get_template_directory() . '/includes/theme-options/cs-framework'); // Called in Icons field *.json

/**
 * Define - Global Theme Info's
 */
if (is_child_theme()) { // If Child Theme Active
	$carriar_theme_child = wp_get_theme();
	$carriar_get_parent = $carriar_theme_child->Template;
	$carriar_theme = wp_get_theme($carriar_get_parent);
} else { // Parent Theme Active
	$carriar_theme = wp_get_theme();
}
define('CARRIAR_NAME', $carriar_theme->get('Name'));
define('CARRIAR_VERSION', $carriar_theme->get('Version'));
define('CARRIAR_BRAND_URL', $carriar_theme->get('AuthorURI'));
define('CARRIAR_BRAND_NAME', $carriar_theme->get('Author'));

/**
 * All Main Files Include
 */
require_once(CARRIAR_FRAMEWORK . '/init.php');

/**
 * thumbnail size
 */
add_image_size('carriar-post-image-one', 600, 393, true);
add_image_size('carriar-post-image-two', 600, 809, true);
add_image_size('carriar-post-image-three', 600, 709, true);
