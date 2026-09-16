<?php
/**
 * Theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'WP_CHROME_DIR', get_template_directory() );
define( 'WP_CHROME_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1152;
}

require WP_CHROME_DIR . '/inc/template-functions.php';
require WP_CHROME_DIR . '/inc/template-tags.php';
require WP_CHROME_DIR . '/inc/setup.php';
require WP_CHROME_DIR . '/inc/enqueue.php';
require WP_CHROME_DIR . '/inc/shortcodes.php';
require WP_CHROME_DIR . '/inc/schema.php';
require WP_CHROME_DIR . '/inc/rest-contact.php';

$wp_chrome_needs_admin = is_admin()
	|| ( function_exists( 'is_customize_preview' ) && is_customize_preview() )
	|| ( defined( 'WP_CLI' ) && WP_CLI );

if ( $wp_chrome_needs_admin ) {
	require WP_CHROME_DIR . '/inc/customizer.php';
	require WP_CHROME_DIR . '/inc/class-wp-chrome-metabox.php';
	require WP_CHROME_DIR . '/inc/metaboxes-post.php';
	require WP_CHROME_DIR . '/inc/metaboxes-page.php';
	require WP_CHROME_DIR . '/inc/metaboxes-download.php';
}

add_action( 'after_setup_theme', 'wp_chrome_setup' );
add_action( 'wp_enqueue_scripts', 'wp_chrome_scripts' );
add_action( 'admin_enqueue_scripts', 'wp_chrome_admin_scripts' );

add_action( 'wp_head', 'wp_chrome_schema_output' );

add_action( 'rest_api_init', 'wp_chrome_register_contact_route' );

add_action( 'pre_get_posts', 'wp_chrome_guard_short_search' );

add_action( 'wp', 'wp_chrome_prime_singular_media' );
add_action( 'wp', 'wp_chrome_prime_card_thumbnails' );

add_action( 'transition_post_status', 'wp_chrome_flush_count_transient', 10, 3 );

add_action( 'created_category', 'wp_chrome_flush_archive_chips' );
add_action( 'edited_category', 'wp_chrome_flush_archive_chips' );
add_action( 'delete_category', 'wp_chrome_flush_archive_chips' );

add_action( 'init', 'wp_chrome_register_shortcodes' );

if ( $wp_chrome_needs_admin ) {
	add_action( 'customize_register', 'wp_chrome_customize_register' );

	add_action( 'add_meta_boxes', 'wp_chrome_register_post_metaboxes' );
	add_action( 'add_meta_boxes', 'wp_chrome_register_page_metaboxes' );
	add_action( 'add_meta_boxes', 'wp_chrome_register_download_metaboxes' );

	add_action( 'save_post_post', 'wp_chrome_save_post_metaboxes' );
	add_action( 'save_post_post', 'wp_chrome_save_download_metaboxes' );
	add_action( 'save_post_page', 'wp_chrome_save_page_metaboxes' );
}
