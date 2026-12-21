<?php
/**
 * ACF Practice Area Sample – theme setup.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Save and load ACF field groups as JSON inside the theme,
 * so field changes are version-controlled in Git.
 */
add_filter( 'acf/settings/save_json', function () {
	return get_stylesheet_directory() . '/acf-json';
} );

add_filter( 'acf/settings/load_json', function ( $paths ) {
	$paths[] = get_stylesheet_directory() . '/acf-json';
	return $paths;
} );

/**
 * Enqueue the compiled stylesheet only on the Practice Area template.
 */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_page_template( 'page-templates/template-practice-area.php' ) ) {
		wp_enqueue_style(
			'acf-pa-practice-area',
			get_stylesheet_directory_uri() . '/assets/css/practice-area.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
} );

/**
 * Show a notice in the admin if ACF Pro is not active.
 */
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'get_field' ) ) {
		echo '<div class="notice notice-warning"><p>'
			. esc_html__( 'ACF Practice Area Sample needs Advanced Custom Fields Pro.', 'acf-pa' )
			. '</p></div>';
	}
} );
