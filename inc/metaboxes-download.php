<?php
/**
 * Metabox definitions for the download attached to a post.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the metabox configuration array for downloads.
 */
function wp_chrome_download_metabox_config() {
	$config = [
		[
			'id'          => 'wp_chrome_download',
			'title'       => esc_html__( 'Download', 'wp-chrome' ),
			'screens'     => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => esc_html__( 'Turn this on to list the post on the Downloads page. The file size and extension are read from the file itself.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'             => '_wp_chrome_download_enabled',
					'type'           => 'checkbox',
					'label'          => esc_html__( 'Downloads page', 'wp-chrome' ),
					'checkbox_label' => esc_html__( 'List this post on the Downloads page', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_download_file',
					'type'        => 'file',
					'label'       => esc_html__( 'File', 'wp-chrome' ),
					'description' => esc_html__( 'The download itself. Its name, extension, and size are read from the media library, so there is nothing to type twice.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_download_title',
					'type'        => 'text',
					'label'       => esc_html__( 'Download title', 'wp-chrome' ),
					'placeholder' => esc_html__( 'Field Study — Figma + Tokens', 'wp-chrome' ),
					'description' => esc_html__( 'Falls back to the post title when empty.', 'wp-chrome' ),
				],
				[
					'id'    => '_wp_chrome_download_desc',
					'type'  => 'textarea',
					'rows'  => 2,
					'label' => esc_html__( 'Download description', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_download_icon',
					'type'        => 'select',
					'label'       => esc_html__( 'Icon', 'wp-chrome' ),
					'choices'     => [
						'auto'     => esc_html__( 'Auto — match the file extension', 'wp-chrome' ),
						'archive'  => esc_html__( 'Archive', 'wp-chrome' ),
						'document' => esc_html__( 'Document', 'wp-chrome' ),
						'design'   => esc_html__( 'Design file', 'wp-chrome' ),
						'image'    => esc_html__( 'Image', 'wp-chrome' ),
						'generic'  => esc_html__( 'Generic file', 'wp-chrome' ),
					],
					'default'     => 'auto',
					'description' => esc_html__( 'Override only when the automatic match is wrong.', 'wp-chrome' ),
				],
			],
		],
	];

	/**
	 * Filter the download metabox configuration.
	 */
	return apply_filters( 'wp_chrome_download_metabox_config', $config );
}

/**
 * Register the download metabox.
 */
function wp_chrome_register_download_metaboxes() {
	foreach ( wp_chrome_download_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->register();
	}
}

/**
 * Save the download metabox, then cache the file's size and extension.
 */
function wp_chrome_save_download_metaboxes( $post_id ) {
	foreach ( wp_chrome_download_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->save( $post_id );
	}

	$attachment_id = absint( get_post_meta( $post_id, '_wp_chrome_download_file', true ) );

	if ( $attachment_id < 1 ) {
		delete_post_meta( $post_id, '_wp_chrome_download_size' );
		delete_post_meta( $post_id, '_wp_chrome_download_filename' );
		delete_post_meta( $post_id, '_wp_chrome_download_extension' );
		return;
	}

	$path = get_attached_file( $attachment_id );

	if ( ! is_string( $path ) || ! file_exists( $path ) ) {
		delete_post_meta( $post_id, '_wp_chrome_download_size' );
		delete_post_meta( $post_id, '_wp_chrome_download_filename' );
		delete_post_meta( $post_id, '_wp_chrome_download_extension' );
		return;
	}

	$filename = basename( $path );

	$extension = strtolower( (string) pathinfo( $filename, PATHINFO_EXTENSION ) );

	update_post_meta( $post_id, '_wp_chrome_download_filename', sanitize_file_name( $filename ) );
	update_post_meta( $post_id, '_wp_chrome_download_extension', sanitize_key( $extension ) );
	update_post_meta( $post_id, '_wp_chrome_download_size', absint( filesize( $path ) ) );
}
