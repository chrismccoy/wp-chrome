<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme's Customizer panel, sections, settings, and controls.
 */
function wp_chrome_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'wp_chrome',
		[
			'title'       => __( 'WP Chrome', 'wp-chrome' ),
			'description' => esc_html__( 'Wording that appears across the theme. Anything left empty is hidden rather than shown blank.', 'wp-chrome' ),
			'priority'    => 30,
		]
	);

	$sections = [
		'wp_chrome_header'    => [
			'title'       => __( 'Header', 'wp-chrome' ),
			'description' => esc_html__( 'The button on the right of the navigation bar.', 'wp-chrome' ),
		],
		'wp_chrome_cards'     => [
			'title'       => __( 'Cards', 'wp-chrome' ),
			'description' => esc_html__( 'How a post looks as a window in any grid — the work grid, the archives, and the search results.', 'wp-chrome' ),
		],
		'wp_chrome_index'     => [
			'title'       => __( 'Home', 'wp-chrome' ),
			'description' => esc_html__( 'The hero above the work grid.', 'wp-chrome' ),
		],
		'wp_chrome_archive'   => [
			'title'       => __( 'Archive', 'wp-chrome' ),
			'description' => esc_html__( 'The hero on the chronological archive.', 'wp-chrome' ),
		],
		'wp_chrome_downloads' => [
			'title'       => __( 'Downloads', 'wp-chrome' ),
			'description' => esc_html__( 'The hero on the Downloads page template.', 'wp-chrome' ),
		],
		'wp_chrome_pages'     => [
			'title'       => __( 'Pages', 'wp-chrome' ),
			'description' => esc_html__( 'The two info cards. Each page decides whether to show them.', 'wp-chrome' ),
		],
		'wp_chrome_contact'   => [
			'title'       => __( 'Contact', 'wp-chrome' ),
			'description' => esc_html__( 'The form options and the column beside it.', 'wp-chrome' ),
		],
		'wp_chrome_404'       => [
			'title'       => __( 'Not found', 'wp-chrome' ),
			'description' => esc_html__( 'Every string inside the 404 window.', 'wp-chrome' ),
		],
	];

	foreach ( $sections as $section_id => $section_args ) {
		$wp_customize->add_section(
			$section_id,
			[
				'title'       => $section_args['title'],
				'description' => $section_args['description'],
				'panel'       => 'wp_chrome',
			]
		);
	}

	$defaults = wp_chrome_defaults();

	foreach ( wp_chrome_customizer_fields() as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			[
				'default'           => isset( $defaults[ $setting_id ] ) ? $defaults[ $setting_id ] : '',
				'sanitize_callback' => wp_chrome_customizer_sanitizer( $field['type'] ),
				'transport'         => 'refresh',
			]
		);

		$control_args = [
			'label'       => $field['label'],
			'section'     => $field['section'],
			'type'        => wp_chrome_customizer_control_type( $field['type'] ),
			'description' => isset( $field['description'] ) ? $field['description'] : '',
		];

		if ( 'textarea' === $field['type'] ) {
			$control_args['input_attrs'] = [ 'rows' => isset( $field['rows'] ) ? absint( $field['rows'] ) : 3 ];
		}

		$wp_customize->add_control( $setting_id, $control_args );
	}
}

/**
 * Pick the sanitize callback for a field type.
 */
function wp_chrome_customizer_sanitizer( $type ) {
	switch ( $type ) {
		case 'textarea':
			return 'sanitize_textarea_field';

		case 'url':
			return 'esc_url_raw';

		case 'checkbox':
			return 'wp_chrome_sanitize_checkbox';

		case 'text':
		default:
			return 'sanitize_text_field';
	}
}

/**
 * Pick the control type the Customizer renders for a field type.
 */
function wp_chrome_customizer_control_type( $type ) {
	switch ( $type ) {
		case 'textarea':
			return 'textarea';

		case 'url':
			return 'url';

		case 'checkbox':
			return 'checkbox';

		default:
			return 'text';
	}
}

/**
 * Reduce a checkbox submission to the '1' or '' that wp_chrome_mod() reads.
 */
function wp_chrome_sanitize_checkbox( $value ) {
	return ( $value && 'false' !== $value ) ? '1' : '';
}

/**
 * Every Customizer field the theme registers.
 */
function wp_chrome_customizer_fields() {
	$fields = [

		'wp_chrome_header_cta_label'      => [
			'section' => 'wp_chrome_header',
			'type'    => 'text',
			'label'   => __( 'Button text', 'wp-chrome' ),
		],
		'wp_chrome_header_cta_url'        => [
			'section'     => 'wp_chrome_header',
			'type'        => 'url',
			'label'       => __( 'Button link', 'wp-chrome' ),
			'description' => esc_html__( 'Clear the field to fall back to the home page.', 'wp-chrome' ),
		],

		'wp_chrome_card_thumbnails'       => [
			'section'     => 'wp_chrome_cards',
			'type'        => 'checkbox',
			'label'       => __( 'Show featured images on cards', 'wp-chrome' ),
			'description' => esc_html__( 'Places the featured image between the window bar and the title. A post with no featured image keeps the typographic card either way.', 'wp-chrome' ),
		],

		'wp_chrome_index_pill'            => [
			'section' => 'wp_chrome_index',
			'type'    => 'text',
			'label'   => __( 'Pill label', 'wp-chrome' ),
		],
		'wp_chrome_index_heading'         => [
			'section' => 'wp_chrome_index',
			'type'    => 'text',
			'label'   => __( 'Heading', 'wp-chrome' ),
		],
		'wp_chrome_index_prose'           => [
			'section' => 'wp_chrome_index',
			'type'    => 'textarea',
			'label'   => __( 'Lead paragraph', 'wp-chrome' ),
		],

		'wp_chrome_archive_heading'       => [
			'section' => 'wp_chrome_archive',
			'type'    => 'text',
			'label'   => __( 'Heading', 'wp-chrome' ),
		],
		'wp_chrome_archive_prose'         => [
			'section' => 'wp_chrome_archive',
			'type'    => 'textarea',
			'label'   => __( 'Lead paragraph', 'wp-chrome' ),
		],

		'wp_chrome_downloads_heading'     => [
			'section' => 'wp_chrome_downloads',
			'type'    => 'text',
			'label'   => __( 'Heading', 'wp-chrome' ),
		],
		'wp_chrome_downloads_prose'       => [
			'section' => 'wp_chrome_downloads',
			'type'    => 'textarea',
			'label'   => __( 'Lead paragraph', 'wp-chrome' ),
		],
		'wp_chrome_downloads_soon_title'  => [
			'section'     => 'wp_chrome_downloads',
			'type'        => 'text',
			'label'       => __( 'Coming-soon card — heading', 'wp-chrome' ),
			'description' => esc_html__( 'The dashed card after the last download. Clear this to remove the card.', 'wp-chrome' ),
		],
		'wp_chrome_downloads_soon_label'  => [
			'section' => 'wp_chrome_downloads',
			'type'    => 'text',
			'label'   => __( 'Coming-soon card — eyebrow', 'wp-chrome' ),
		],
		'wp_chrome_downloads_soon_prose'  => [
			'section' => 'wp_chrome_downloads',
			'type'    => 'text',
			'label'   => __( 'Coming-soon card — text', 'wp-chrome' ),
		],
		'wp_chrome_downloads_soon_file'   => [
			'section'     => 'wp_chrome_downloads',
			'type'        => 'text',
			'label'       => __( 'Coming-soon card — filename', 'wp-chrome' ),
			'description' => esc_html__( 'Shown in the window bar, where a real card names its file.', 'wp-chrome' ),
		],

		'wp_chrome_page_whatwedo_title'   => [
			'section' => 'wp_chrome_pages',
			'type'    => 'text',
			'label'   => __( 'First card title', 'wp-chrome' ),
		],
		'wp_chrome_page_whatwedo_body'    => [
			'section' => 'wp_chrome_pages',
			'type'    => 'textarea',
			'label'   => __( 'First card text', 'wp-chrome' ),
		],
		'wp_chrome_page_contact_title'    => [
			'section' => 'wp_chrome_pages',
			'type'    => 'text',
			'label'   => __( 'Second card title', 'wp-chrome' ),
		],
		'wp_chrome_page_contact_body'     => [
			'section' => 'wp_chrome_pages',
			'type'    => 'textarea',
			'label'   => __( 'Second card text', 'wp-chrome' ),
		],

		'wp_chrome_contact_budget_options' => [
			'section'     => 'wp_chrome_contact',
			'type'        => 'textarea',
			'rows'        => 5,
			'label'       => __( 'Budget options', 'wp-chrome' ),
			'description' => esc_html__( 'One per line. Leave empty to drop the budget field from the form entirely. These options are stored as written and are not translated.', 'wp-chrome' ),
		],
		'wp_chrome_contact_recipient'      => [
			'section'     => 'wp_chrome_contact',
			'type'        => 'text',
			'label'       => __( 'Send messages to', 'wp-chrome' ),
			'description' => esc_html__( 'An email address. Clear the field to fall back to the site administrator address.', 'wp-chrome' ),
		],
		'wp_chrome_contact_footnote'       => [
			'section' => 'wp_chrome_contact',
			'type'    => 'text',
			'label'   => __( 'Note under the button', 'wp-chrome' ),
		],
		'wp_chrome_contact_success'        => [
			'section' => 'wp_chrome_contact',
			'type'    => 'textarea',
			'label'   => __( 'Confirmation message', 'wp-chrome' ),
		],
		'wp_chrome_contact_direct_title'   => [
			'section' => 'wp_chrome_contact',
			'type'    => 'text',
			'label'   => __( 'Side card title', 'wp-chrome' ),
		],
		'wp_chrome_contact_direct_body'    => [
			'section' => 'wp_chrome_contact',
			'type'    => 'textarea',
			'label'   => __( 'Side card text', 'wp-chrome' ),
		],
		'wp_chrome_contact_direct_note'    => [
			'section' => 'wp_chrome_contact',
			'type'    => 'text',
			'label'   => __( 'Side card footnote', 'wp-chrome' ),
		],
		'wp_chrome_contact_next_title'     => [
			'section' => 'wp_chrome_contact',
			'type'    => 'text',
			'label'   => __( 'Steps card title', 'wp-chrome' ),
		],
		'wp_chrome_contact_next_items'     => [
			'section'     => 'wp_chrome_contact',
			'type'        => 'textarea',
			'label'       => __( 'Steps', 'wp-chrome' ),
			'description' => esc_html__( 'One per line. Rendered as a numbered list.', 'wp-chrome' ),
		],

		'wp_chrome_404_address'            => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Address bar text', 'wp-chrome' ),
		],
		'wp_chrome_404_heading'            => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Heading', 'wp-chrome' ),
		],
		'wp_chrome_404_prose'              => [
			'section' => 'wp_chrome_404',
			'type'    => 'textarea',
			'label'   => __( 'Paragraph', 'wp-chrome' ),
		],
		'wp_chrome_404_code_title'         => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Error box title', 'wp-chrome' ),
		],
		'wp_chrome_404_code_prose'         => [
			'section' => 'wp_chrome_404',
			'type'    => 'textarea',
			'label'   => __( 'Error box text', 'wp-chrome' ),
		],
		'wp_chrome_404_statusbar_left'     => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Status bar, left', 'wp-chrome' ),
		],
		'wp_chrome_404_status_text'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Status bar, right', 'wp-chrome' ),
		],
		'wp_chrome_404_card1_label'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 1 — label', 'wp-chrome' ),
		],
		'wp_chrome_404_card1_title'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 1 — title', 'wp-chrome' ),
		],
		'wp_chrome_404_card1_prose'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 1 — text', 'wp-chrome' ),
		],
		'wp_chrome_404_card2_label'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 2 — label', 'wp-chrome' ),
		],
		'wp_chrome_404_card2_title'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 2 — title', 'wp-chrome' ),
		],
		'wp_chrome_404_card2_prose'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 2 — text', 'wp-chrome' ),
		],
		'wp_chrome_404_card3_label'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 3 — label', 'wp-chrome' ),
		],
		'wp_chrome_404_card3_title'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 3 — title', 'wp-chrome' ),
		],
		'wp_chrome_404_card3_prose'        => [
			'section' => 'wp_chrome_404',
			'type'    => 'text',
			'label'   => __( 'Card 3 — text', 'wp-chrome' ),
		],
	];

	/**
	 * Filter the Customizer field definitions.
	 */
	return apply_filters( 'wp_chrome_customizer_fields', $fields );
}
