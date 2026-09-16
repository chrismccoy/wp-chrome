<?php
/**
 * WP-CLI demo content importer for the WP Chrome theme.
 *
 * Run from the WordPress root:
 *
 *   wp eval-file demo-import.php
 *   wp eval-file demo-import.php import nomedia
 *   wp eval-file demo-import.php reset
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

require_once __DIR__ . '/demo-data.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

const WP_CHROME_DEMO_MANIFEST = 'wp_chrome_demo_manifest';

/**
 * Write a progress line.
 */
function wp_chrome_demo_log( $message ) {
	WP_CLI::log( $message );
}

/**
 * Remove everything a previous import created.
 */
function wp_chrome_demo_reset() {
	$manifest = get_option( WP_CHROME_DEMO_MANIFEST, [] );

	if ( empty( $manifest ) ) {
		WP_CLI::warning( 'No demo manifest found. Nothing to remove.' );
		return;
	}

	$counts = [
		'posts'       => 0,
		'pages'       => 0,
		'attachments' => 0,
		'terms'       => 0,
		'menus'       => 0,
	];

	wp_defer_term_counting( true );

	foreach ( [ 'posts', 'pages' ] as $group ) {
		foreach ( (array) ( $manifest[ $group ] ?? [] ) as $id ) {
			if ( get_post( $id ) ) {
				wp_delete_post( (int) $id, true );
				++$counts[ $group ];
			}
		}
	}

	foreach ( (array) ( $manifest['attachments'] ?? [] ) as $id ) {
		if ( get_post( $id ) ) {
			wp_delete_attachment( (int) $id, true );
			++$counts['attachments'];
		}
	}

	foreach ( (array) ( $manifest['terms'] ?? [] ) as $entry ) {
		if ( get_term( (int) $entry['id'], $entry['taxonomy'] ) ) {
			wp_delete_term( (int) $entry['id'], $entry['taxonomy'] );
			++$counts['terms'];
		}
	}

	foreach ( (array) ( $manifest['menus'] ?? [] ) as $id ) {
		if ( is_nav_menu( (int) $id ) ) {
			wp_delete_nav_menu( (int) $id );
			++$counts['menus'];
		}
	}

	wp_defer_term_counting( false );

	if ( function_exists( 'wp_chrome_customizer_fields' ) ) {
		foreach ( array_keys( wp_chrome_customizer_fields() ) as $setting ) {
			remove_theme_mod( $setting );
		}
	}

	remove_theme_mod( 'nav_menu_locations' );
	delete_option( WP_CHROME_DEMO_MANIFEST );

	wp_chrome_refresh_published_count();

	wp_chrome_demo_log(
		sprintf(
			'Removed %d posts, %d pages, %d attachments, %d terms, %d menu.',
			$counts['posts'],
			$counts['pages'],
			$counts['attachments'],
			$counts['terms'],
			$counts['menus']
		)
	);

	WP_CLI::success( 'Demo content removed.' );
}

/**
 * Colour pairs used when drawing placeholder artwork, one per category.
 */
function wp_chrome_demo_palettes() {
	return [
		'branding'       => [ [ 250, 250, 251 ], [ 79, 70, 229 ], [ 199, 210, 254 ] ],
		'design-systems' => [ [ 248, 250, 252 ], [ 24, 24, 27 ], [ 165, 180, 252 ] ],
		'editorial'      => [ [ 252, 251, 248 ], [ 63, 63, 70 ], [ 214, 211, 209 ] ],
		'product'        => [ [ 249, 250, 251 ], [ 67, 56, 202 ], [ 186, 230, 253 ] ],
		'packaging'      => [ [ 253, 250, 246 ], [ 154, 52, 18 ], [ 253, 215, 170 ] ],
		'type-design'    => [ [ 250, 250, 249 ], [ 24, 24, 27 ], [ 212, 212, 216 ] ],
		'wayfinding'     => [ [ 247, 250, 252 ], [ 15, 118, 110 ], [ 153, 246, 228 ] ],
		'motion'         => [ [ 250, 249, 252 ], [ 109, 40, 217 ], [ 216, 180, 254 ] ],
		'web'            => [ [ 249, 250, 251 ], [ 79, 70, 229 ], [ 191, 219, 254 ] ],
		'data'           => [ [ 250, 250, 250 ], [ 22, 101, 52 ], [ 187, 247, 208 ] ],
	];
}

/**
 * Draw a placeholder artwork PNG and return its path.
 */
function wp_chrome_demo_draw( $filename, $width, $height, $category, $caption, $variant ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return false;
	}

	$palettes = wp_chrome_demo_palettes();
	$palette  = $palettes[ $category ] ?? $palettes['branding'];

	$image = imagecreatetruecolor( $width, $height );

	$ground = imagecolorallocate( $image, $palette[0][0], $palette[0][1], $palette[0][2] );
	$block  = imagecolorallocate( $image, $palette[1][0], $palette[1][1], $palette[1][2] );
	$accent = imagecolorallocate( $image, $palette[2][0], $palette[2][1], $palette[2][2] );
	$rule   = imagecolorallocate( $image, 226, 226, 232 );
	$ink    = imagecolorallocate( $image, 24, 24, 27 );

	imagefilledrectangle( $image, 0, 0, $width, $height, $ground );

	for ( $x = 0; $x < $width; $x += 32 ) {
		imageline( $image, $x, 0, $x, $height, $rule );
	}

	for ( $y = 0; $y < $height; $y += 32 ) {
		imageline( $image, 0, $y, $width, $y, $rule );
	}

	$margin = (int) round( $width * 0.08 );
	$inner  = $width - ( $margin * 2 );
	$top    = (int) round( $height * 0.16 );

	switch ( $variant % 4 ) {
		case 0:
			$bar = (int) round( $height * 0.09 );
			imagefilledrectangle( $image, $margin, $top, $margin + $inner, $top + $bar, $block );
			imagefilledrectangle( $image, $margin, $top + ( $bar * 2 ), $margin + (int) ( $inner * 0.72 ), $top + ( $bar * 3 ), $accent );
			imagefilledrectangle( $image, $margin, $top + ( $bar * 4 ), $margin + (int) ( $inner * 0.45 ), $top + ( $bar * 5 ), $block );
			break;

		case 1:
			$columns = 6;
			$gutter  = (int) round( $inner * 0.02 );
			$column  = (int) ( ( $inner - ( $gutter * ( $columns - 1 ) ) ) / $columns );

			for ( $c = 0; $c < $columns; $c++ ) {
				$x1     = $margin + ( $c * ( $column + $gutter ) );
				$factor = 0.35 + ( ( ( $c + $variant ) % 4 ) * 0.16 );
				$y2     = $top + (int) ( ( $height - $top - $margin ) * $factor );
				imagefilledrectangle( $image, $x1, $top, $x1 + $column, $y2, 0 === $c % 2 ? $block : $accent );
			}
			break;

		case 2:
			$box = (int) round( $height * 0.52 );
			imagefilledrectangle( $image, $margin, $top, $margin + (int) ( $inner * 0.58 ), $top + $box, $accent );
			imagefilledrectangle( $image, $margin + (int) ( $inner * 0.62 ), $top, $margin + $inner, $top + (int) ( $box * 0.45 ), $block );
			imagefilledrectangle( $image, $margin + (int) ( $inner * 0.62 ), $top + (int) ( $box * 0.55 ), $margin + (int) ( $inner * 0.85 ), $top + $box, $block );
			break;

		default:
			$steps = 5;

			for ( $s = 0; $s < $steps; $s++ ) {
				$inset = (int) ( $s * ( $height * 0.06 ) );
				imagerectangle(
					$image,
					$margin + $inset,
					$top + $inset,
					$margin + $inner - $inset,
					$height - $margin - $inset,
					0 === $s % 2 ? $block : $accent
				);
			}
			break;
	}

	$label = strtoupper( substr( $caption, 0, 34 ) );
	$small = imagecreatetruecolor( max( 1, imagefontwidth( 5 ) * strlen( $label ) ), imagefontheight( 5 ) );
	$sbg   = imagecolorallocate( $small, $palette[0][0], $palette[0][1], $palette[0][2] );
	$sfg   = imagecolorallocate( $small, 24, 24, 27 );

	imagefilledrectangle( $small, 0, 0, imagesx( $small ), imagesy( $small ), $sbg );
	imagestring( $small, 5, 0, 0, $label, $sfg );

	$scale      = max( 2, (int) round( $width / 640 ) );
	$label_w    = imagesx( $small ) * $scale;
	$label_h    = imagesy( $small ) * $scale;
	$label_x    = $margin;
	$label_y    = $height - $margin - $label_h;

	imagecopyresampled( $image, $small, $label_x, $label_y, 0, 0, $label_w, $label_h, imagesx( $small ), imagesy( $small ) );
	imagedestroy( $small );

	imageline( $image, $margin, $label_y - 14, $margin + $inner, $label_y - 14, $ink );

	$uploads = wp_upload_dir();
	$path    = trailingslashit( $uploads['path'] ) . $filename;

	wp_mkdir_p( $uploads['path'] );
	imagepng( $image, $path, 6 );
	imagedestroy( $image );

	return file_exists( $path ) ? $path : false;
}

/**
 * Create an image attachment from generated artwork.
 */
function wp_chrome_demo_image_attachment( $filename, $width, $height, $category, $caption, $alt, $parent, $variant ) {
	$path = wp_chrome_demo_draw( $filename, $width, $height, $category, $caption, $variant );

	if ( ! $path ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		[
			'post_mime_type' => 'image/png',
			'post_title'     => $caption,
			'post_content'   => '',
			'post_excerpt'   => $alt,
			'post_status'    => 'inherit',
		],
		$path,
		$parent
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	$metadata = wp_generate_attachment_metadata( $attachment_id, $path );
	wp_update_attachment_metadata( $attachment_id, $metadata );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );

	return (int) $attachment_id;
}

/**
 * Create a downloadable file attachment with real bytes on disk.
 */
function wp_chrome_demo_file_attachment( $basename, $extension, $kilobytes, $title, $parent ) {
	$uploads = wp_upload_dir();
	wp_mkdir_p( $uploads['path'] );

	$filename = sanitize_file_name( $basename . '.' . $extension );
	$path     = trailingslashit( $uploads['path'] ) . $filename;

	$header = sprintf(
		"WP Chrome demo file\n%s\nGenerated %s\n\n",
		$title,
		gmdate( 'c' )
	);

	$filler = str_repeat( 'Placeholder payload for demonstration purposes only. ', 20 ) . "\n";
	$body   = $header . str_repeat( $filler, max( 1, (int) ceil( ( $kilobytes * 1024 ) / strlen( $filler ) ) ) );

	if ( false === file_put_contents( $path, $body ) ) {
		return 0;
	}

	$mimes = [
		'zip'    => 'application/zip',
		'pdf'    => 'application/pdf',
		'txt'    => 'text/plain',
		'png'    => 'image/png',
		'fig'    => 'application/octet-stream',
		'sketch' => 'application/octet-stream',
		'ai'     => 'application/postscript',
		'psd'    => 'image/vnd.adobe.photoshop',
	];

	$attachment_id = wp_insert_attachment(
		[
			'post_mime_type' => $mimes[ $extension ] ?? 'application/octet-stream',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		],
		$path,
		$parent
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	return (int) $attachment_id;
}

/**
 * Build the changelog rows for one project.
 */
function wp_chrome_demo_changelog( $version, $timestamp, $index ) {
	$notes  = wp_chrome_demo_changelog_notes();
	$count  = count( $notes );
	$digits = explode( '.', ltrim( $version, 'v' ) );
	$major  = (int) ( $digits[0] ?? 1 );
	$minor  = (int) ( $digits[1] ?? 0 );

	$rows = [];

	for ( $step = 0; $step < 3; $step++ ) {
		$note = $notes[ ( $index + $step ) % $count ];

		if ( 2 === $step ) {
			$label = 'v1.0';
			$title = 'Launch — first public release';
			$desc  = 'Everything below this line is history.';
		} else {
			$minor_now = max( 0, $minor - $step );
			$label     = 'v' . $major . '.' . $minor_now;
			$title     = $note[0];
			$desc      = $note[1];
		}

		$rows[] = [
			'version'     => $label,
			'date'        => gmdate( 'M Y', $timestamp - ( $step * 86400 * 74 ) ),
			'title'       => $title,
			'description' => $desc,
		];
	}

	return $rows;
}

/**
 * Import the full demo site.
 */
function wp_chrome_demo_import( $with_media ) {
	$existing = get_option( WP_CHROME_DEMO_MANIFEST, [] );

	if ( ! empty( $existing ) ) {
		WP_CLI::error( 'Demo content is already installed. Run the importer with "reset" first.' );
	}

	$admin = get_users(
		[
			'role'    => 'administrator',
			'number'  => 1,
			'orderby' => 'ID',
			'order'   => 'ASC',
		]
	);

	if ( empty( $admin ) ) {
		WP_CLI::error( 'No administrator account found.' );
	}

	wp_set_current_user( $admin[0]->ID );

	$manifest = [
		'posts'       => [],
		'pages'       => [],
		'attachments' => [],
		'terms'       => [],
		'menus'       => [],
	];

	$persona = wp_chrome_demo_persona();

	wp_chrome_demo_log( 'Setting site options…' );

	update_option( 'blogname', $persona['name'] );
	update_option( 'blogdescription', $persona['tagline'] );
	update_option( 'show_on_front', 'posts' );
	update_option( 'posts_per_page', 12 );
	update_option( 'timezone_string', 'America/Toronto' );

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	wp_chrome_demo_log( 'Creating categories and tags…' );

	$category_ids = [];

	foreach ( wp_chrome_demo_categories() as $slug => $data ) {
		$term = term_exists( $slug, 'category' );

		if ( ! $term ) {
			$term = wp_insert_term(
				$data['name'],
				'category',
				[
					'slug'        => $slug,
					'description' => $data['description'],
				]
			);

			if ( ! is_wp_error( $term ) ) {
				$manifest['terms'][] = [
					'id'       => (int) $term['term_id'],
					'taxonomy' => 'category',
				];
			}
		}

		if ( ! is_wp_error( $term ) ) {
			$category_ids[ $slug ] = (int) $term['term_id'];
		}
	}

	$tag_ids = [];

	foreach ( wp_chrome_demo_tags() as $slug => $name ) {
		$term = term_exists( $slug, 'post_tag' );

		if ( ! $term ) {
			$term = wp_insert_term( $name, 'post_tag', [ 'slug' => $slug ] );

			if ( ! is_wp_error( $term ) ) {
				$manifest['terms'][] = [
					'id'       => (int) $term['term_id'],
					'taxonomy' => 'post_tag',
				];
			}
		}

		if ( ! is_wp_error( $term ) ) {
			$tag_ids[ $slug ] = (int) $term['term_id'];
		}
	}

	$projects     = wp_chrome_demo_projects();
	$stacks       = wp_chrome_demo_stacks();
	$features     = wp_chrome_demo_features();
	$requirements = wp_chrome_demo_requirements();
	$download_copy = wp_chrome_demo_download_copy();

	$total = count( $projects );

	wp_chrome_demo_log( sprintf( 'Creating %d projects…', $total ) );

	$now = current_time( 'timestamp' );

	wp_defer_term_counting( true );

	remove_action( 'transition_post_status', 'wp_chrome_flush_count_transient', 10 );

	foreach ( $projects as $index => $project ) {
		$timestamp = $now - ( $index * 50 * DAY_IN_SECONDS ) - ( ( $index % 7 ) * HOUR_IN_SECONDS * 5 );

		$paragraphs = [
			'<p>' . $project['lead'] . '</p>',
			'<p>' . $project['problem'] . ' ' . $project['approach'] . '</p>',
			'<p>' . $project['outcome'] . '</p>',
		];

		$post_id = wp_insert_post(
			[
				'post_title'   => $project['title'],
				'post_name'    => sanitize_title( $project['ptext'] ),
				'post_content' => implode( "\n\n", $paragraphs ),
				'post_excerpt' => $project['lead'],
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'post_author'  => $admin[0]->ID,
				'post_date'    => gmdate( 'Y-m-d H:i:s', $timestamp ),
			],
			true
		);

		if ( is_wp_error( $post_id ) ) {
			WP_CLI::warning( 'Could not create: ' . $project['title'] );
			continue;
		}

		$manifest['posts'][] = (int) $post_id;

		wp_set_post_categories( $post_id, [ $category_ids[ $project['cat'] ] ] );

		$post_tag_ids = [];

		foreach ( $project['tags'] as $tag_slug ) {
			if ( isset( $tag_ids[ $tag_slug ] ) ) {
				$post_tag_ids[] = $tag_ids[ $tag_slug ];
			}
		}

		wp_set_post_terms( $post_id, $post_tag_ids, 'post_tag' );

		update_post_meta( $post_id, '_wp_chrome_title_underline', ( 0 === $index % 9 ) ? '0' : '1' );
		update_post_meta( $post_id, '_wp_chrome_dots', ( 0 === $index % 4 ) ? 'colored' : 'grey' );

		if ( 0 === $index % 7 ) {
			update_post_meta( $post_id, '_wp_chrome_rich_border', '1' );
		}

		if ( 0 === $index % 3 ) {
			update_post_meta( $post_id, '_wp_chrome_grid_bg', '1' );
		}

		update_post_meta( $post_id, '_wp_chrome_title_accent', $project['accent'] );
		update_post_meta( $post_id, '_wp_chrome_version', $project['ver'] );
		update_post_meta( $post_id, '_wp_chrome_preview_label', $project['addr'] );
		update_post_meta( $post_id, '_wp_chrome_preview_text', $project['ptext'] );
		update_post_meta( $post_id, '_wp_chrome_overview_heading', $project['oh'] );
		update_post_meta(
			$post_id,
			'_wp_chrome_overview_body',
			$project['problem'] . ' ' . $project['approach'] . ' ' . $project['outcome']
		);
		update_post_meta(
			$post_id,
			'_wp_chrome_overview_cards',
			[
				[ 'title' => 'Problem', 'body' => $project['problem'] ],
				[ 'title' => 'Approach', 'body' => $project['approach'] ],
				[ 'title' => 'Outcome', 'body' => $project['outcome'] ],
			]
		);

		update_post_meta( $post_id, '_wp_chrome_rail_heading', 'Get this project' );

		if ( $project['live'] ) {
			update_post_meta( $post_id, '_wp_chrome_live_url', 'https://' . strtok( $project['addr'], ' ' ) );
			update_post_meta( $post_id, '_wp_chrome_live_label', 'View live site' );
		}

		if ( $project['repo'] ) {
			update_post_meta(
				$post_id,
				'_wp_chrome_github_url',
				'https://github.com/kestrelco/' . sanitize_title( $project['ptext'] )
			);
			update_post_meta( $post_id, '_wp_chrome_github_meta', ( ( $index % 9 ) + 1 ) . '.' . ( $index % 10 ) . 'k★' );
		}

		update_post_meta(
			$post_id,
			'_wp_chrome_rail_note',
			( 0 === $index % 2 ) ? 'MIT • Press kit included' : 'CC BY-NC 4.0 • Source files on request'
		);

		update_post_meta( $post_id, '_wp_chrome_stack', $stacks[ $project['cat'] ] );
		update_post_meta( $post_id, '_wp_chrome_features', $features[ $project['cat'] ] );
		update_post_meta( $post_id, '_wp_chrome_requirements', $requirements[ $project['cat'] ] );
		update_post_meta( $post_id, '_wp_chrome_changelog', wp_chrome_demo_changelog( $project['ver'], $timestamp, $index ) );

		if ( $project['repo'] ) {
			update_post_meta(
				$post_id,
				'_wp_chrome_changelog_url',
				'https://github.com/kestrelco/' . sanitize_title( $project['ptext'] ) . '/releases'
			);
		}

		if ( $with_media ) {
			if ( ( $index % 10 ) < 7 ) {
				$featured = wp_chrome_demo_image_attachment(
					'kestrel-' . sanitize_title( $project['ptext'] ) . '-preview.png',
					1600,
					1000,
					$project['cat'],
					$project['ptext'],
					$project['ptext'] . ' — project preview',
					$post_id,
					$index
				);

				if ( $featured ) {
					set_post_thumbnail( $post_id, $featured );
					$manifest['attachments'][] = $featured;
				}
			}

			if ( 0 === $index % 4 ) {
				$shot_ids = [];
				$shots    = 3 + ( $index % 3 );

				for ( $shot = 0; $shot < $shots; $shot++ ) {
					$wide = ( 0 === $shot % 3 );

					$shot_id = wp_chrome_demo_image_attachment(
						sprintf( 'kestrel-%s-shot-%d.png', sanitize_title( $project['ptext'] ), $shot + 1 ),
						$wide ? 1560 : 760,
						$wide ? 640 : 512,
						$project['cat'],
						$project['ptext'] . ' ' . ( $shot + 1 ),
						sprintf( '%s, screenshot %d of %d', $project['ptext'], $shot + 1, $shots ),
						$post_id,
						$index + $shot + 1
					);

					if ( $shot_id ) {
						wp_update_post(
							[
								'ID'           => $shot_id,
								'post_excerpt' => [
									'Type scale across the full range',
									'Applied to the primary surface',
									'Detail at production size',
									'Alternate colourway',
									'Full-width composition',
								][ $shot % 5 ],
							]
						);

						$shot_ids[]                = $shot_id;
						$manifest['attachments'][] = $shot_id;
					}
				}

				if ( ! empty( $shot_ids ) ) {
					wp_update_post(
						[
							'ID'           => $post_id,
							'post_content' => implode( "\n\n", $paragraphs ) . "\n\n" .
								'[wp_chrome_gallery ids="' . implode( ',', $shot_ids ) . '" heading="Screenshots"]',
						]
					);
				}
			}

			if ( '' !== $project['file'] ) {
				$extension = $project['file'];
				$copy      = $download_copy[ $extension ] ?? $download_copy['zip'];
				$kilobytes = 180 + ( ( $index % 12 ) * 640 );

				$file_id = wp_chrome_demo_file_attachment(
					'kestrel-' . sanitize_title( $project['ptext'] ),
					$extension,
					$kilobytes,
					$project['ptext'] . ' — ' . $copy['label'],
					$post_id
				);

				if ( $file_id ) {
					$manifest['attachments'][] = $file_id;

					update_post_meta( $post_id, '_wp_chrome_download_enabled', '1' );
					update_post_meta( $post_id, '_wp_chrome_download_file', (string) $file_id );
					update_post_meta( $post_id, '_wp_chrome_download_title', $project['ptext'] . ' — ' . $copy['label'] );
					update_post_meta( $post_id, '_wp_chrome_download_desc', $copy['desc'] );
					update_post_meta( $post_id, '_wp_chrome_download_icon', 'auto' );

					$path = get_attached_file( $file_id );

					if ( $path && file_exists( $path ) ) {
						update_post_meta( $post_id, '_wp_chrome_download_filename', basename( $path ) );
						update_post_meta( $post_id, '_wp_chrome_download_extension', strtolower( (string) pathinfo( $path, PATHINFO_EXTENSION ) ) );
						update_post_meta( $post_id, '_wp_chrome_download_size', (int) filesize( $path ) );
					}
				}
			}
		}

		if ( 0 === ( $index + 1 ) % 10 ) {
			wp_chrome_demo_log( sprintf( '  %d of %d…', $index + 1, $total ) );
		}
	}

	wp_defer_term_counting( false );

	add_action( 'transition_post_status', 'wp_chrome_flush_count_transient', 10, 3 );
	wp_chrome_refresh_published_count();

	wp_chrome_demo_log( 'Creating pages…' );

	$page_ids = [];

	foreach ( wp_chrome_demo_pages() as $page ) {
		$page_id = wp_insert_post(
			[
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_content' => $page['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_author'  => $admin[0]->ID,
			],
			true
		);

		if ( is_wp_error( $page_id ) ) {
			continue;
		}

		$manifest['pages'][]      = (int) $page_id;
		$page_ids[ $page['slug'] ] = (int) $page_id;

		update_post_meta( $page_id, '_wp_chrome_page_pill', $page['pill'] );
		update_post_meta( $page_id, '_wp_chrome_page_title_accent', $page['accent'] );
		update_post_meta( $page_id, '_wp_chrome_page_lead', $page['lead'] );
		update_post_meta( $page_id, '_wp_chrome_page_eyebrow', $page['eyebrow'] );
		update_post_meta( $page_id, '_wp_chrome_page_heading', $page['heading'] );
		update_post_meta( $page_id, '_wp_chrome_page_status', $page['status'] );
		update_post_meta( $page_id, '_wp_chrome_page_info_cards', $page['cards'] ? '1' : '0' );
	}

	$contact_id = wp_insert_post(
		[
			'post_title'   => 'Start a new window.',
			'post_name'    => 'contact',
			'post_content' => "<p>We reply to everything within a working day, usually sooner. If your project has a fixed date, say so in the first line — it changes what we can take on.</p>\n\n<p>For press enquiries and speaking requests, the same form is fine.</p>",
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_author'  => $admin[0]->ID,
		],
		true
	);

	if ( ! is_wp_error( $contact_id ) ) {
		$manifest['pages'][]    = (int) $contact_id;
		$page_ids['contact']    = (int) $contact_id;

		update_post_meta( $contact_id, '_wp_page_template', 'template-pages/template-contact.php' );
		update_post_meta( $contact_id, '_wp_chrome_page_pill', 'Contact' );
		update_post_meta( $contact_id, '_wp_chrome_page_title_accent', 'new window.' );
		update_post_meta( $contact_id, '_wp_chrome_page_lead', 'Tell us what you are building and when it needs to exist. Six to fourteen weeks is our usual shape.' );
	}

	$downloads_id = wp_insert_post(
		[
			'post_title'   => 'Files from the windows.',
			'post_name'    => 'downloads',
			'post_content' => "<p>Source files are released for projects where the client agreed to it. Everything here is free to study and adapt under the licence noted on each project page.</p>",
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_author'  => $admin[0]->ID,
		],
		true
	);

	if ( ! is_wp_error( $downloads_id ) ) {
		$manifest['pages'][]     = (int) $downloads_id;
		$page_ids['downloads']   = (int) $downloads_id;

		update_post_meta( $downloads_id, '_wp_page_template', 'template-pages/template-downloads.php' );
		update_post_meta( $downloads_id, '_wp_chrome_page_pill', 'Downloads' );
	}

	wp_chrome_demo_log( 'Building the primary menu…' );

	$menu_name = 'Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( ! is_wp_error( $menu_id ) ) {
			$manifest['menus'][] = (int) $menu_id;
		}
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( ! is_wp_error( $menu_id ) ) {
		wp_update_nav_menu_item(
			$menu_id,
			0,
			[
				'menu-item-title'  => 'Work',
				'menu-item-url'    => home_url( '/' ),
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			]
		);

		foreach ( [ 'about' => 'Studio', 'downloads' => 'Downloads', 'contact' => 'Contact' ] as $slug => $label ) {
			if ( empty( $page_ids[ $slug ] ) ) {
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				[
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				]
			);
		}

		set_theme_mod( 'nav_menu_locations', [ 'primary' => $menu_id ] );
	}

	wp_chrome_demo_log( 'Writing Customizer copy…' );

	$mods = [
		'wp_chrome_header_cta_label'       => 'See the work',
		'wp_chrome_header_cta_url'         => home_url( '/' ),

		'wp_chrome_card_thumbnails'        => '1',

		'wp_chrome_index_pill'             => 'Portfolio',
		'wp_chrome_index_heading'          => 'Every project is a window.',
		'wp_chrome_index_prose'            => 'Forty pieces of work from a six-person studio in ' . $persona['city'] . '. Identity, design systems, and the artefacts that carry them — opened one window at a time.',

		'wp_chrome_archive_heading'        => 'All work, chronological.',
		'wp_chrome_archive_prose'          => 'Everything from ' . $persona['founded'] . ' onward, newest first. Filter by category to narrow it, or follow a tag to see the thread running between projects.',

		'wp_chrome_downloads_heading'      => 'Files from the windows.',
		'wp_chrome_downloads_prose'        => 'Source files, artwork, and specification packs from projects the client agreed to release. Filter by category; each file names its own size and format.',

		'wp_chrome_downloads_soon_file'    => 'coming-soon.zip',
		'wp_chrome_downloads_soon_label'   => 'More soon',
		'wp_chrome_downloads_soon_title'   => 'More downloads incoming',
		'wp_chrome_downloads_soon_prose'   => 'New projects release their source files as the client signs off.',

		'wp_chrome_page_whatwedo_title'    => 'What we do',
		'wp_chrome_page_whatwedo_body'     => 'Identity, design systems, editorial, and environment. Four practices, and the overlaps between them.',
		'wp_chrome_page_contact_title'     => 'Contact',
		'wp_chrome_page_contact_body'      => $persona['email'] . ' — usually a reply within a working day. Based in ' . $persona['city'] . ', ' . $persona['timezone'] . '.',

		'wp_chrome_contact_budget_options' => "Under $10k\n$10k — $25k\n$25k — $60k\n$60k+\nNot sure yet",
		'wp_chrome_contact_recipient'      => $persona['email'],
		'wp_chrome_contact_footnote'       => 'No newsletter, no follow-up sequence. One reply from a person.',
		'wp_chrome_contact_success'        => 'Message sent. You will hear back within a working day.',
		'wp_chrome_contact_direct_title'   => 'Direct',
		'wp_chrome_contact_direct_body'    => $persona['email'] . "\n" . '@kestrelco',
		'wp_chrome_contact_direct_note'    => 'Based in ' . $persona['city'] . ' • ' . $persona['timezone'] . ' • Remote friendly',
		'wp_chrome_contact_next_title'     => 'What happens next',
		'wp_chrome_contact_next_items'     => "Reply within one working day\nA 20-minute call, no deck\nA written proposal with a fixed price",

		'wp_chrome_404_address'            => 'this-window-was-closed',
		'wp_chrome_404_heading'            => 'This browser window is empty.',
		'wp_chrome_404_prose'              => 'A broken link, or a project that moved. Every window is still open on the home page, and the search below reaches all forty.',
		'wp_chrome_404_code_title'         => 'CHROME_NOT_FOUND',
		'wp_chrome_404_code_prose'         => 'The window you tried to open does not exist. It may have been moved, renamed, or closed.',
		'wp_chrome_404_statusbar_left'     => 'Press Esc to close',
		'wp_chrome_404_status_text'        => 'kestrel.studio is online',
		'wp_chrome_404_card1_label'        => 'Try',
		'wp_chrome_404_card1_title'        => 'Search for it',
		'wp_chrome_404_card1_prose'        => 'A project name or a material works best',
		'wp_chrome_404_card2_label'        => 'Try',
		'wp_chrome_404_card2_title'        => 'Browse by category',
		'wp_chrome_404_card2_prose'        => 'Ten practices, forty projects',
		'wp_chrome_404_card3_label'        => 'Code',
		'wp_chrome_404_card3_title'        => '404',
		'wp_chrome_404_card3_prose'        => 'kestrel.studio • ' . gmdate( 'Y' ),
	];

	foreach ( $mods as $setting => $value ) {
		set_theme_mod( $setting, $value );
	}

	update_option( WP_CHROME_DEMO_MANIFEST, $manifest, false );

	$download_query = new WP_Query(
		[
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_wp_chrome_download_enabled',
			'meta_value'     => '1',
		]
	);

	$downloads = (int) $download_query->found_posts;

	wp_chrome_demo_log( '' );
	wp_chrome_demo_log( sprintf( 'Projects:    %d', count( $manifest['posts'] ) ) );
	wp_chrome_demo_log( sprintf( 'Pages:       %d', count( $manifest['pages'] ) ) );
	wp_chrome_demo_log( sprintf( 'Attachments: %d', count( $manifest['attachments'] ) ) );
	wp_chrome_demo_log( sprintf( 'Terms:       %d', count( $manifest['terms'] ) ) );
	wp_chrome_demo_log( sprintf( 'Downloads:   %d posts listed on the Downloads page', $downloads ) );
	wp_chrome_demo_log( sprintf( 'Customizer:  %d settings written', count( $mods ) ) );
	wp_chrome_demo_log( '' );
	wp_chrome_demo_log( 'Home page shows the work grid. Pages: ' . implode( ', ', array_keys( $page_ids ) ) . '.' );

	if ( ! $with_media ) {
		WP_CLI::warning( 'Media generation was skipped, so no featured images, galleries, or downloads were created.' );
	}

	WP_CLI::success( 'Demo site imported.' );
}

$wp_chrome_demo_args = isset( $args ) && is_array( $args ) ? $args : [];
$wp_chrome_demo_mode = $wp_chrome_demo_args[0] ?? 'import';

if ( 'reset' === $wp_chrome_demo_mode ) {
	wp_chrome_demo_reset();
} elseif ( 'import' === $wp_chrome_demo_mode ) {
	$wp_chrome_demo_media = ! in_array( 'nomedia', $wp_chrome_demo_args, true )
		&& function_exists( 'imagecreatetruecolor' );

	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		WP_CLI::warning( 'The GD extension is not available, so artwork cannot be generated.' );
	}

	wp_chrome_demo_import( $wp_chrome_demo_media );
} else {
	WP_CLI::error( 'Unknown mode. Use "import", "import nomedia", or "reset".' );
}
