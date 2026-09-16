<?php
/**
 * Asset registration for the front end and the post editor screens.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a cache-busting version string for a theme file.
 */
function wp_chrome_asset_version( $relative_path ) {
	$absolute = WP_CHROME_DIR . $relative_path;

	if ( file_exists( $absolute ) ) {
		return (string) filemtime( $absolute );
	}

	return (string) wp_get_theme()->get( 'Version' );
}

/**
 * Enqueue front-end styles and scripts.
 */
function wp_chrome_scripts() {
	wp_enqueue_style(
		'wp-chrome-style',
		WP_CHROME_URI . '/assets/css/theme.css',
		[],
		wp_chrome_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'wp-chrome-reveal',
		WP_CHROME_URI . '/assets/js/reveal.js',
		[],
		wp_chrome_asset_version( '/assets/js/reveal.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_enqueue_script(
		'wp-chrome-navigation',
		WP_CHROME_URI . '/assets/js/navigation.js',
		[],
		wp_chrome_asset_version( '/assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_page_template( 'template-pages/template-downloads.php' ) ) {
		wp_enqueue_script(
			'wp-chrome-downloads-filter',
			WP_CHROME_URI . '/assets/js/downloads-filter.js',
			[],
			wp_chrome_asset_version( '/assets/js/downloads-filter.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'wp-chrome-downloads-filter',
			'wpChromeDownloads',
			[
				'countTemplate' => esc_html__( 'Showing %d', 'wp-chrome' ),
				'allLabel'      => esc_html__( 'all', 'wp-chrome' ),
			]
		);
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'wp-chrome-contact-form',
			WP_CHROME_URI . '/assets/js/contact-form.js',
			[],
			wp_chrome_asset_version( '/assets/js/contact-form.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'wp-chrome-contact-form',
			'wpChromeContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'wp-chrome/v1/contact' ) ),
				'strings'  => [
					'sending'      => esc_html__( 'Sending…', 'wp-chrome' ),
					'send'         => esc_html__( 'Send message', 'wp-chrome' ),
					'networkError' => esc_html__( 'The message could not be sent. Check your connection and try again.', 'wp-chrome' ),
					'required'     => esc_html__( 'This field is required.', 'wp-chrome' ),
					'invalidEmail' => esc_html__( 'Enter a valid email address.', 'wp-chrome' ),
				],
			]
		);
	}
}

/**
 * Enqueue metabox styles and scripts on post and page edit screens.
 */
function wp_chrome_admin_scripts( $hook_suffix ) {
	if ( 'post.php' !== $hook_suffix && 'post-new.php' !== $hook_suffix ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen ) {
		return;
	}

	if ( ! in_array( $screen->post_type, [ 'post', 'page' ], true ) ) {
		return;
	}

	if ( 'post' === $screen->post_type ) {
		wp_enqueue_media();
	}

	wp_enqueue_style(
		'wp-chrome-admin',
		WP_CHROME_URI . '/assets/css/admin.css',
		[],
		wp_chrome_asset_version( '/assets/css/admin.css' )
	);

	wp_enqueue_script(
		'wp-chrome-admin-metabox',
		WP_CHROME_URI . '/assets/js/admin-metabox.js',
		[],
		wp_chrome_asset_version( '/assets/js/admin-metabox.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'wp-chrome-admin-metabox',
		'wpChromeAdmin',
		[
			'strings' => [
				'remove'       => esc_html__( 'Remove row', 'wp-chrome' ),
				'moveUp'       => esc_html__( 'Move row up', 'wp-chrome' ),
				'moveDown'     => esc_html__( 'Move row down', 'wp-chrome' ),
				'dragHandle'   => esc_html__( 'Reorder row', 'wp-chrome' ),
				'confirmEmpty' => esc_html__( 'Remove this row?', 'wp-chrome' ),
				'selectFile'   => esc_html__( 'Select file', 'wp-chrome' ),
				'useFile'      => esc_html__( 'Use this file', 'wp-chrome' ),
				'noFile'       => esc_html__( 'No file selected', 'wp-chrome' ),
			],
		]
	);
}
