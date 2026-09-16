<?php
/**
 * Metabox definitions for pages.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the metabox configuration array for pages.
 */
function wp_chrome_page_metabox_config() {
	$config = [
		[
			'id'          => 'wp_chrome_page_hero',
			'title'       => esc_html__( 'Page hero', 'wp-chrome' ),
			'screens'     => [ 'page' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'description' => esc_html__( 'The pill, title accent, and lead paragraph above the window. Used by the default page template and by the Contact template.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'          => '_wp_chrome_page_pill',
					'type'        => 'text',
					'label'       => esc_html__( 'Pill label', 'wp-chrome' ),
					'placeholder' => esc_html__( 'Page', 'wp-chrome' ),
					'description' => esc_html__( 'The small outlined tag above the title. Leave empty to hide it.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_page_title_accent',
					'type'        => 'text',
					'label'       => esc_html__( 'Title accent', 'wp-chrome' ),
					'placeholder' => esc_html__( 'studio.', 'wp-chrome' ),
					'description' => esc_html__( 'The part of the page title to show in the brand colour. Must match the title text exactly, or it is ignored.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_page_lead',
					'type'        => 'textarea',
					'rows'        => 3,
					'label'       => esc_html__( 'Lead paragraph', 'wp-chrome' ),
					'description' => esc_html__( 'Sits under the title, above the window.', 'wp-chrome' ),
				],
			],
		],
		[
			'id'          => 'wp_chrome_page_window',
			'title'       => esc_html__( 'Page window', 'wp-chrome' ),
			'screens'     => [ 'page' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => esc_html__( 'The heading block inside the chrome window. The body text below it comes from the editor.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'          => '_wp_chrome_page_eyebrow',
					'type'        => 'text',
					'label'       => esc_html__( 'Eyebrow', 'wp-chrome' ),
					'placeholder' => esc_html__( 'Est. 2020 — Montreal', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_page_heading',
					'type'        => 'text',
					'label'       => esc_html__( 'Window heading', 'wp-chrome' ),
					'placeholder' => esc_html__( 'We design systems that feel like tools, not marketing.', 'wp-chrome' ),
					'description' => esc_html__( 'The squiggle is drawn under this heading.', 'wp-chrome' ),
				],
				[
					'id'             => '_wp_chrome_page_info_cards',
					'type'           => 'checkbox',
					'label'          => esc_html__( 'Info cards', 'wp-chrome' ),
					'checkbox_label' => esc_html__( 'Show the two info cards at the end of the window', 'wp-chrome' ),
					'description'    => esc_html__( 'Their wording is set once for the whole site in Appearance → Customize → WP Chrome → Pages.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_page_status',
					'type'        => 'text',
					'label'       => esc_html__( 'Window status', 'wp-chrome' ),
					'placeholder' => esc_html__( 'reading', 'wp-chrome' ),
					'description' => esc_html__( 'Small text beside the pulsing dot in the window header. Leave empty to hide it.', 'wp-chrome' ),
				],
			],
		],
	];

	/**
	 * Filter the page metabox configuration.
	 */
	return apply_filters( 'wp_chrome_page_metabox_config', $config );
}

/**
 * Register the page metaboxes.
 */
function wp_chrome_register_page_metaboxes() {
	foreach ( wp_chrome_page_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->register();
	}
}

/**
 * Save the page metaboxes.
 */
function wp_chrome_save_page_metaboxes( $post_id ) {
	foreach ( wp_chrome_page_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->save( $post_id );
	}
}
