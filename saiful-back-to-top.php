<?php
/**
 * Plugin Name: Saiful Back to Top Button
 * Description: Adds a stylish, smooth-scrolling "Back to Top" button to your WordPress site.
 * Version:     1.0
 * Author:      Saiful Islam
 * License:     GPL2
 *
 * @package SaifulBackToTop
 */

// Security Check: Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue plugin styles and scripts.
 */
function saiful_btt_enqueue_assets() {
	// Enqueue CSS file.
	wp_enqueue_style(
		'saiful-btt-style',
		plugin_dir_url( __FILE__ ) . 'css/style.css',
		array(),
		'1.0'
	);

	// Enqueue JavaScript file.
	wp_enqueue_script(
		'saiful-btt-script',
		plugin_dir_url( __FILE__ ) . 'js/script.js',
		array(),
		'1.0',
		true // Setting to true loads the script in the footer.
	);
}
add_action( 'wp_enqueue_scripts', 'saiful_btt_enqueue_assets' );

/**
 * Render the Back to Top button HTML in the footer.
 */
function saiful_btt_render_button() {
	?>
	<button id="saifulBackToTop" title="<?php esc_attr_e( 'Go to top', 'saiful-btt' ); ?>">
		<i class="fas fa-arrow-up"></i>
	</button>
	<?php
}
add_action( 'wp_footer', 'saiful_btt_render_button' );