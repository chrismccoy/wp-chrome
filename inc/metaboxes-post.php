<?php
/**
 * Metabox definitions for posts.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the metabox configuration array for posts.
 */
function wp_chrome_post_metabox_config() {
	$config = [
		[
			'id'          => 'wp_chrome_card',
			'title'       => esc_html__( 'Chrome card appearance', 'wp-chrome' ),
			'screens'     => [ 'post' ],
			'context'     => 'side',
			'priority'    => 'default',
			'description' => esc_html__( 'Controls how this post looks as a window in the work grid.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'             => '_wp_chrome_title_underline',
					'type'           => 'checkbox',
					'label'          => esc_html__( 'Title underline', 'wp-chrome' ),
					'checkbox_label' => esc_html__( 'Draw the squiggle under the card title', 'wp-chrome' ),
					'description'    => esc_html__( 'The squiggle animates on hover and on keyboard focus.', 'wp-chrome' ),
					'default'        => '1',
				],
				[
					'id'          => '_wp_chrome_dots',
					'type'        => 'select',
					'label'       => esc_html__( 'Window dots', 'wp-chrome' ),
					'choices'     => [
						'grey'    => esc_html__( 'Grey — the default', 'wp-chrome' ),
						'colored' => esc_html__( 'Red, amber, green — for featured work', 'wp-chrome' ),
					],
					'default'     => 'grey',
					'description' => esc_html__( 'Coloured dots read as emphasis. Use them sparingly.', 'wp-chrome' ),
				],
				[
					'id'             => '_wp_chrome_rich_border',
					'type'           => 'checkbox',
					'label'          => esc_html__( 'Emphasis ring', 'wp-chrome' ),
					'checkbox_label' => esc_html__( 'Add the brand ring around the card', 'wp-chrome' ),
				],
				[
					'id'             => '_wp_chrome_grid_bg',
					'type'           => 'checkbox',
					'label'          => esc_html__( 'Grid texture', 'wp-chrome' ),
					'checkbox_label' => esc_html__( 'Show the fine grid inside the card body', 'wp-chrome' ),
				],
			],
		],
		[
			'id'          => 'wp_chrome_project',
			'title'       => esc_html__( 'Project detail', 'wp-chrome' ),
			'screens'     => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'description' => esc_html__( 'The headline accent, the preview window, and the overview block on the single project page.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'          => '_wp_chrome_title_accent',
					'type'        => 'text',
					'label'       => esc_html__( 'Title accent', 'wp-chrome' ),
					'placeholder' => esc_html__( 'Type system for outdoors', 'wp-chrome' ),
					'description' => esc_html__( 'The part of the post title to show in the brand colour. Must match the title text exactly, or it is ignored.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_version',
					'type'        => 'text',
					'label'       => esc_html__( 'Version chip', 'wp-chrome' ),
					'placeholder' => 'v1.2',
					'description' => esc_html__( 'Shown beside the year in the chip row. Leave empty to show the year alone.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_preview_label',
					'type'        => 'text',
					'label'       => esc_html__( 'Preview address bar', 'wp-chrome' ),
					'placeholder' => 'fieldstudy.coop — live',
					'description' => esc_html__( 'Falls back to the site domain when empty.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_preview_text',
					'type'        => 'text',
					'label'       => esc_html__( 'Preview headline', 'wp-chrome' ),
					'placeholder' => 'FIELD STUDY',
					'description' => esc_html__( 'The large word inside the preview window. Ignored when the post has a featured image, which fills the window instead.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_overview_heading',
					'type'        => 'text',
					'label'       => esc_html__( 'Overview heading', 'wp-chrome' ),
					'placeholder' => esc_html__( 'One font, everything else follows.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_overview_body',
					'type'        => 'textarea',
					'rows'        => 5,
					'label'       => esc_html__( 'Overview text', 'wp-chrome' ),
					'description' => esc_html__( 'One or two paragraphs. Plain text.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_overview_cards',
					'type'        => 'repeater',
					'label'       => esc_html__( 'Overview cards', 'wp-chrome' ),
					'add_label'   => esc_html__( 'Add card', 'wp-chrome' ),
					'description' => esc_html__( 'Three cards sit side by side on desktop — Problem, Approach, Outcome in the reference design. Any number works; they wrap.', 'wp-chrome' ),
					'fields'      => [
						[
							'id'          => 'title',
							'type'        => 'text',
							'label'       => esc_html__( 'Card title', 'wp-chrome' ),
							'placeholder' => esc_html__( 'Problem', 'wp-chrome' ),
						],
						[
							'id'    => 'body',
							'type'  => 'textarea',
							'rows'  => 3,
							'label' => esc_html__( 'Card text', 'wp-chrome' ),
						],
					],
				],
			],
		],
		[
			'id'          => 'wp_chrome_rail',
			'title'       => esc_html__( 'Project rail', 'wp-chrome' ),
			'screens'     => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => esc_html__( 'The sticky column beside the project. Every block hides itself when left empty.', 'wp-chrome' ),
			'fields'      => [
				[
					'id'          => '_wp_chrome_rail_heading',
					'type'        => 'text',
					'label'       => esc_html__( 'Actions heading', 'wp-chrome' ),
					'placeholder' => esc_html__( 'Get this project', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_live_url',
					'type'        => 'url',
					'label'       => esc_html__( 'Live site URL', 'wp-chrome' ),
					'placeholder' => 'https://',
				],
				[
					'id'          => '_wp_chrome_live_label',
					'type'        => 'text',
					'label'       => esc_html__( 'Live site button text', 'wp-chrome' ),
					'placeholder' => esc_html__( 'View live site', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_github_url',
					'type'        => 'url',
					'label'       => esc_html__( 'Repository URL', 'wp-chrome' ),
					'placeholder' => 'https://github.com/',
				],
				[
					'id'          => '_wp_chrome_github_meta',
					'type'        => 'text',
					'label'       => esc_html__( 'Repository badge', 'wp-chrome' ),
					'placeholder' => '12k★',
					'description' => esc_html__( 'Small text on the right of the repository button.', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_rail_note',
					'type'        => 'text',
					'label'       => esc_html__( 'Licence note', 'wp-chrome' ),
					'placeholder' => esc_html__( 'MIT • Press kit included', 'wp-chrome' ),
				],
				[
					'id'          => '_wp_chrome_stack',
					'type'        => 'repeater',
					'label'       => esc_html__( 'Stack', 'wp-chrome' ),
					'add_label'   => esc_html__( 'Add stack group', 'wp-chrome' ),
					'description' => esc_html__( 'Rendered as the dark stack.json window.', 'wp-chrome' ),
					'fields'      => [
						[
							'id'          => 'title',
							'type'        => 'text',
							'label'       => esc_html__( 'Group title', 'wp-chrome' ),
							'placeholder' => esc_html__( 'Design', 'wp-chrome' ),
						],
						[
							'id'          => 'items',
							'type'        => 'textarea',
							'rows'        => 3,
							'label'       => esc_html__( 'Items', 'wp-chrome' ),
							'description' => esc_html__( 'One per line.', 'wp-chrome' ),
						],
					],
				],
				[
					'id'        => '_wp_chrome_features',
					'type'      => 'repeater',
					'label'     => esc_html__( 'Features', 'wp-chrome' ),
					'add_label' => esc_html__( 'Add feature', 'wp-chrome' ),
					'fields'    => [
						[
							'id'          => 'icon',
							'type'        => 'text',
							'label'       => esc_html__( 'Icon glyph', 'wp-chrome' ),
							'placeholder' => 'Aa',
							'description' => esc_html__( 'One or two characters. The first feature is tinted in the brand colour.', 'wp-chrome' ),
						],
						[
							'id'    => 'title',
							'type'  => 'text',
							'label' => esc_html__( 'Feature title', 'wp-chrome' ),
						],
						[
							'id'    => 'description',
							'type'  => 'text',
							'label' => esc_html__( 'Feature description', 'wp-chrome' ),
						],
					],
				],
				[
					'id'        => '_wp_chrome_requirements',
					'type'      => 'repeater',
					'label'     => esc_html__( 'Requirements', 'wp-chrome' ),
					'add_label' => esc_html__( 'Add requirement', 'wp-chrome' ),
					'fields'    => [
						[
							'id'             => 'checked',
							'type'           => 'checkbox',
							'label'          => esc_html__( 'Met', 'wp-chrome' ),
							'checkbox_label' => esc_html__( 'Filled check mark', 'wp-chrome' ),
							'description'    => esc_html__( 'Unchecked rows show an outlined mark instead.', 'wp-chrome' ),
						],
						[
							'id'    => 'title',
							'type'  => 'text',
							'label' => esc_html__( 'Requirement', 'wp-chrome' ),
						],
					],
				],
				[
					'id'        => '_wp_chrome_changelog',
					'type'      => 'repeater',
					'label'     => esc_html__( 'Changelog', 'wp-chrome' ),
					'add_label' => esc_html__( 'Add release', 'wp-chrome' ),
					'fields'    => [
						[
							'id'          => 'version',
							'type'        => 'text',
							'label'       => esc_html__( 'Version', 'wp-chrome' ),
							'placeholder' => 'v1.2',
						],
						[
							'id'          => 'date',
							'type'        => 'text',
							'label'       => esc_html__( 'Date', 'wp-chrome' ),
							'placeholder' => esc_html__( 'Dec 2024', 'wp-chrome' ),
						],
						[
							'id'    => 'title',
							'type'  => 'text',
							'label' => esc_html__( 'Release title', 'wp-chrome' ),
						],
						[
							'id'    => 'description',
							'type'  => 'text',
							'label' => esc_html__( 'Release note', 'wp-chrome' ),
						],
					],
				],
				[
					'id'          => '_wp_chrome_changelog_url',
					'type'        => 'url',
					'label'       => esc_html__( 'Full changelog URL', 'wp-chrome' ),
					'description' => esc_html__( 'Adds a "Full log" link under the releases.', 'wp-chrome' ),
				],
			],
		],
	];

	/**
	 * Filter the post metabox configuration.
	 */
	return apply_filters( 'wp_chrome_post_metabox_config', $config );
}

/**
 * Register the post metaboxes.
 */
function wp_chrome_register_post_metaboxes() {
	foreach ( wp_chrome_post_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->register();
	}
}

/**
 * Save the post metaboxes.
 */
function wp_chrome_save_post_metaboxes( $post_id ) {
	foreach ( wp_chrome_post_metabox_config() as $args ) {
		$metabox = new WP_Chrome_Metabox( $args );
		$metabox->save( $post_id );
	}
}
