<?php
/*
 * All Carriar Theme Related Functions Files are Linked here
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

/* Theme All Carriar Setup */
require_once( CARRIAR_FRAMEWORK . '/theme-support.php' );
require_once( CARRIAR_FRAMEWORK . '/backend-functions.php' );
require_once( CARRIAR_FRAMEWORK . '/frontend-functions.php' );
require_once( CARRIAR_FRAMEWORK . '/enqueue-files.php' );
require_once( CARRIAR_CS_FRAMEWORK . '/custom-style.php' );
require_once( CARRIAR_CS_FRAMEWORK . '/config.php' );

/* Install Plugins */
require_once( CARRIAR_FRAMEWORK . '/theme-options/plugins/activation.php' );

/* Breadcrumbs */
require_once( CARRIAR_FRAMEWORK . '/theme-options/plugins/breadcrumb-trail.php' );

/* Aqua Resizer */
require_once( CARRIAR_FRAMEWORK . '/theme-options/plugins/aq_resizer.php' );

/* Bootstrap Menu Walker */
require_once( CARRIAR_FRAMEWORK . '/core/wp_bootstrap_navwalker.php' );

/* Sidebars */
require_once( CARRIAR_FRAMEWORK . '/core/sidebars.php' );

if ( class_exists( 'WooCommerce' ) ) :
	require_once( CARRIAR_FRAMEWORK . '/woocommerce-extend.php' );
endif;