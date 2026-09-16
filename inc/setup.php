<?php
/**
 * Theme setup: supports, menus, and image sizes.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, navigation menus, and image sizes.
 */
function wp_chrome_setup() {
	load_theme_textdomain( 'wp-chrome', WP_CHROME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'      => 64,
			'width'       => 64,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'wp-chrome' ),
		]
	);

	// Grid card image, aspect-card (16/10) at 2x.
	add_image_size( 'wp-chrome-card', 1600, 1000, true );

	// Single-post preview window, aspect-[16/8.5] at 2x.
	add_image_size( 'wp-chrome-preview', 1560, 829, true );

	// Screenshot gallery, full-width slot.
	add_image_size( 'wp-chrome-shot-wide', 1560, 640, true );

	// Screenshot gallery, half-width slot.
	add_image_size( 'wp-chrome-shot-half', 760, 512, true );
}

/**
 * Expose the theme's custom image sizes in the media picker.
 */
function wp_chrome_custom_image_sizes( $sizes ) {
	return array_merge(
		$sizes,
		[
			'wp-chrome-card'       => esc_html__( 'Chrome card image', 'wp-chrome' ),
			'wp-chrome-preview'    => esc_html__( 'Chrome preview window', 'wp-chrome' ),
			'wp-chrome-shot-wide'  => esc_html__( 'Screenshot, wide', 'wp-chrome' ),
			'wp-chrome-shot-half'  => esc_html__( 'Screenshot, half', 'wp-chrome' ),
		]
	);
}
add_filter( 'image_size_names_choose', 'wp_chrome_custom_image_sizes' );
