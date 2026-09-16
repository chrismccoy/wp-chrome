<?php
/**
 * Helper functions.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default text for every Customizer setting the theme registers.
 */
function wp_chrome_defaults() {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	$defaults = [

		'wp_chrome_header_cta_label'       => __( 'View work', 'wp-chrome' ),
		'wp_chrome_header_cta_url'         => home_url( '/' ),

		'wp_chrome_card_thumbnails'        => '1',

		'wp_chrome_index_pill'             => __( 'Portfolio', 'wp-chrome' ),
		'wp_chrome_index_heading'          => __( 'Each post is a browser window.', 'wp-chrome' ),
		'wp_chrome_index_prose'            => __( 'Playing with your chrome mockup as a portfolio grid. Every card is a post — darker borders for definition, indigo squiggle on hover, same brand system.', 'wp-chrome' ),

		'wp_chrome_archive_heading'        => __( 'All work, chronological.', 'wp-chrome' ),
		'wp_chrome_archive_prose'          => __( 'Browse everything from 2020—2024. Same chrome, organized by date. Filter by category or tag to narrow it.', 'wp-chrome' ),

		'wp_chrome_downloads_heading'      => __( 'Files from the windows.', 'wp-chrome' ),
		'wp_chrome_downloads_prose'        => __( 'Only posts with downloads enabled. Filter by category. Each download is a mini chrome window with file type icon.', 'wp-chrome' ),

		'wp_chrome_downloads_soon_file'    => 'coming-soon.zip',
		'wp_chrome_downloads_soon_label'   => __( 'More soon', 'wp-chrome' ),
		'wp_chrome_downloads_soon_title'   => __( 'More downloads incoming', 'wp-chrome' ),
		'wp_chrome_downloads_soon_prose'   => __( 'Check the archive for new posts with files.', 'wp-chrome' ),

		'wp_chrome_page_whatwedo_title'    => __( 'What we do', 'wp-chrome' ),
		'wp_chrome_page_whatwedo_body'     => __( 'Branding, design systems, and portfolio sites that don\'t look like templates.', 'wp-chrome' ),
		'wp_chrome_page_contact_title'     => __( 'Contact', 'wp-chrome' ),
		'wp_chrome_page_contact_body'      => __( 'hello@example.com — Usually replies within a day.', 'wp-chrome' ),

		'wp_chrome_contact_budget_options' => "Under $5k\n$5k — $15k\n$15k — $40k\n$40k+",
		'wp_chrome_contact_recipient'      => (string) get_option( 'admin_email' ),
		'wp_chrome_contact_footnote'       => __( 'No spam, no newsletter. Just a reply.', 'wp-chrome' ),
		'wp_chrome_contact_success'        => __( 'Message sent. I\'ll reply within a day.', 'wp-chrome' ),
		'wp_chrome_contact_direct_title'   => __( 'Direct', 'wp-chrome' ),
		'wp_chrome_contact_direct_body'    => __( 'hello@example.com', 'wp-chrome' ),
		'wp_chrome_contact_direct_note'    => __( 'Based in Montreal • EST • Remote friendly', 'wp-chrome' ),
		'wp_chrome_contact_next_title'     => __( 'What happens next', 'wp-chrome' ),
		'wp_chrome_contact_next_items'     => "Reply within 24h\n15min intro call\nProposal in a chrome window",

		'wp_chrome_404_address'            => __( 'this-page-does-not-exist', 'wp-chrome' ),
		'wp_chrome_404_heading'            => __( 'This browser window is empty.', 'wp-chrome' ),
		'wp_chrome_404_prose'              => __( 'Looks like you followed a broken link or typed a path that doesn\'t exist. The good news — every window is still open on the homepage.', 'wp-chrome' ),
		'wp_chrome_404_code_title'         => 'CHROME_NOT_FOUND',
		'wp_chrome_404_code_prose'         => __( 'The window you tried to open doesn\'t exist. It may have been moved, renamed, or closed.', 'wp-chrome' ),
		'wp_chrome_404_statusbar_left'     => __( 'Press Esc to close', 'wp-chrome' ),
		'wp_chrome_404_status_text'        => __( 'Site is online', 'wp-chrome' ),
		'wp_chrome_404_card1_label'        => __( 'Try', 'wp-chrome' ),
		'wp_chrome_404_card1_title'        => __( 'Search for it', 'wp-chrome' ),
		'wp_chrome_404_card1_prose'        => __( 'Use the search box with a keyword', 'wp-chrome' ),
		'wp_chrome_404_card2_label'        => __( 'Try', 'wp-chrome' ),
		'wp_chrome_404_card2_title'        => __( 'Browse archive', 'wp-chrome' ),
		'wp_chrome_404_card2_prose'        => __( 'Everything, chronologically', 'wp-chrome' ),
		'wp_chrome_404_card3_label'        => __( 'Code', 'wp-chrome' ),
		'wp_chrome_404_card3_title'        => '404',
		'wp_chrome_404_card3_prose'        => __( 'Nothing is served at this address', 'wp-chrome' ),
	];

	/**
	 * Filter the default text for the theme's Customizer settings.
	 */
	$cached = (array) apply_filters( 'wp_chrome_defaults', $defaults );

	return $cached;
}

/**
 * Read a Customizer value, falling back to the theme's registered default.
 */
function wp_chrome_mod( $name ) {
	$defaults = wp_chrome_defaults();

	return (string) get_theme_mod( $name, isset( $defaults[ $name ] ) ? $defaults[ $name ] : '' );
}

/**
 * Read one of the theme's post meta values.
 */
function wp_chrome_meta( $key, $post_id = null, $fallback = '' ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return $fallback;
	}

	$value = get_post_meta( $post_id, $key, true );

	if ( '' === $value || null === $value || [] === $value ) {
		return $fallback;
	}

	return $value;
}

/**
 * Split a title around its accent phrase.
 */
function wp_chrome_split_title( $title, $accent ) {
	$empty = [
		'before' => $title,
		'accent' => '',
		'after'  => '',
	];

	if ( '' === $accent || '' === $title ) {
		return $empty;
	}

	$position = strpos( $title, $accent );

	if ( false === $position ) {
		return $empty;
	}

	return [
		'before' => substr( $title, 0, $position ),
		'accent' => $accent,
		'after'  => substr( $title, $position + strlen( $accent ) ),
	];
}

/**
 * Count the words in a post and convert them to a reading time.
 */
function wp_chrome_reading_time( $post_id = null ) {
	static $cache = [];

	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return 1;
	}

	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}

	$content = get_post_field( 'post_content', $post_id );
	$content = wp_strip_all_tags( strip_shortcodes( (string) $content ) );
	$content = str_replace( [ "\r\n", "\r", "\n", "\t" ], ' ', $content );

	$words = array_filter( explode( ' ', $content ), 'strlen' );
	$count = count( $words );

	/**
	 * Filter the assumed reading speed.
	 */
	$speed = (int) apply_filters( 'wp_chrome_words_per_minute', 200 );
	$speed = $speed > 0 ? $speed : 200;

	$minutes = (int) max( 1, (int) ceil( $count / $speed ) );

	$cache[ $post_id ] = $minutes;

	return $minutes;
}

/**
 * Get the post's primary category.
 */
function wp_chrome_primary_category( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return null;
	}

	$terms = get_the_category( $post_id );

	if ( empty( $terms ) || ! $terms[0] instanceof WP_Term ) {
		return null;
	}

	return $terms[0];
}

/**
 * Get the post's tags.
 */
function wp_chrome_tags( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$terms = get_the_tags( $post_id );

	return is_array( $terms ) ? $terms : [];
}

/**
 * Build the item list for a pagination control.
 */
function wp_chrome_pagination_items( $query = null ) {
	if ( ! $query instanceof WP_Query ) {
		$query = $GLOBALS['wp_query'];
	}

	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return [];
	}

	$current = (int) max( 1, get_query_var( 'paged' ) );
	$current = min( $current, $total );

	$window = [];

	$window[] = 1;
	$window[] = $total;

	for ( $page = $current - 1; $page <= $current + 1; $page++ ) {
		if ( $page >= 1 && $page <= $total ) {
			$window[] = $page;
		}
	}

	$window = array_values( array_unique( $window ) );
	sort( $window, SORT_NUMERIC );

	$items    = [];
	$previous = 0;

	if ( $current > 1 ) {
		$items[] = [
			'type'       => 'prev',
			'number'     => $current - 1,
			'url'        => get_pagenum_link( $current - 1 ),
			'is_current' => false,
		];
	}

	foreach ( $window as $page ) {
		if ( $previous > 0 && $page - $previous > 1 ) {
			$items[] = [
				'type'       => 'ellipsis',
				'number'     => 0,
				'url'        => '',
				'is_current' => false,
			];
		}

		$items[] = [
			'type'       => 'page',
			'number'     => $page,
			'url'        => get_pagenum_link( $page ),
			'is_current' => ( $page === $current ),
		];

		$previous = $page;
	}

	if ( $current < $total ) {
		$items[] = [
			'type'       => 'next',
			'number'     => $current + 1,
			'url'        => get_pagenum_link( $current + 1 ),
			'is_current' => false,
		];
	}

	return $items;
}

/**
 * Map a file extension to one of the theme's icon keys.
 */
function wp_chrome_icon_for_extension( $extension ) {
	$map = [
		'zip'    => 'archive',
		'rar'    => 'archive',
		'7z'     => 'archive',
		'tar'    => 'archive',
		'gz'     => 'archive',
		'pdf'    => 'document',
		'doc'    => 'document',
		'docx'   => 'document',
		'txt'    => 'document',
		'md'     => 'document',
		'fig'    => 'design',
		'sketch' => 'design',
		'ai'     => 'design',
		'eps'    => 'design',
		'xd'     => 'design',
		'psd'    => 'image',
		'png'    => 'image',
		'jpg'    => 'image',
		'jpeg'   => 'image',
		'gif'    => 'image',
		'svg'    => 'image',
		'webp'   => 'image',
	];

	/**
	 * Filter the extension-to-icon map.
	 */
	$map = (array) apply_filters( 'wp_chrome_icon_map', $map );

	$extension = strtolower( (string) $extension );

	return isset( $map[ $extension ] ) ? $map[ $extension ] : 'generic';
}

/**
 * Badge colours for the file-type chip, keyed to the exact extension.
 */
function wp_chrome_download_badge_map() {
	$map = [
		// Archives, cool blues.
		'zip'    => 'bg-indigo-50 text-brand border-indigo-200',
		'rar'    => 'bg-blue-50 text-blue-700 border-blue-200',
		'7z'     => 'bg-sky-50 text-sky-700 border-sky-200',
		'tar'    => 'bg-cyan-50 text-cyan-700 border-cyan-200',
		'gz'     => 'bg-teal-50 text-teal-700 border-teal-200',

		// Documents, reds and warm neutrals.
		'pdf'    => 'bg-rose-50 text-rose-700 border-rose-200',
		'doc'    => 'bg-red-50 text-red-700 border-red-200',
		'docx'   => 'bg-red-50 text-red-700 border-red-200',
		'txt'    => 'bg-slate-50 text-slate-700 border-slate-200',
		'md'     => 'bg-stone-50 text-stone-700 border-stone-200',

		// Design files, purples and ambers.
		'fig'    => 'bg-violet-50 text-violet-700 border-violet-200',
		'sketch' => 'bg-amber-50 text-amber-700 border-amber-200',
		'ai'     => 'bg-orange-50 text-orange-700 border-orange-200',
		'eps'    => 'bg-yellow-50 text-yellow-700 border-yellow-200',
		'xd'     => 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',

		// Images, greens plus two outliers.
		'psd'    => 'bg-purple-50 text-purple-700 border-purple-200',
		'png'    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
		'webp'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
		'jpg'    => 'bg-green-50 text-green-700 border-green-200',
		'jpeg'   => 'bg-green-50 text-green-700 border-green-200',
		'gif'    => 'bg-lime-50 text-lime-700 border-lime-200',
		'svg'    => 'bg-pink-50 text-pink-700 border-pink-200',
	];

	/**
	 * Filter the extension-to-badge-colour map.
	 */
	return (array) apply_filters( 'wp_chrome_download_badge_map', $map );
}

/**
 * Badge classes for one extension, falling back to neutral.
 */
function wp_chrome_download_badge_classes( $extension ) {
	$map       = wp_chrome_download_badge_map();
	$extension = strtolower( (string) $extension );

	if ( isset( $map[ $extension ] ) ) {
		return $map[ $extension ];
	}

	/**
	 * Filter the badge colour used by an unrecognised extension.
	 */
	return (string) apply_filters(
		'wp_chrome_download_badge_fallback',
		'bg-zinc-50 text-zinc-600 border-zinc-300',
		$extension
	);
}

/**
 * Tile colours for the icon square, keyed to the icon family.
 */
function wp_chrome_download_tile_classes( $icon_key ) {
	$map = [
		'archive'  => 'bg-amber-50 border-amber-100 text-amber-700',
		'document' => 'bg-emerald-50 border-emerald-100 text-emerald-700',
		'design'   => 'bg-sky-50 border-sky-100 text-sky-700',
		'image'    => 'bg-fuchsia-50 border-fuchsia-100 text-fuchsia-700',
		'generic'  => 'bg-zinc-100 border-zinc-200 text-zinc-700',
	];

	$map      = (array) apply_filters( 'wp_chrome_download_tile_map', $map );
	$icon_key = (string) $icon_key;

	return isset( $map[ $icon_key ] ) ? $map[ $icon_key ] : $map['generic'];
}

/**
 * Resolve which icon a download should use.
 */
function wp_chrome_download_icon_key( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$choice  = (string) wp_chrome_meta( '_wp_chrome_download_icon', $post_id, 'auto' );

	if ( 'auto' !== $choice && '' !== $choice ) {
		return $choice;
	}

	$extension = (string) wp_chrome_meta( '_wp_chrome_download_extension', $post_id, '' );

	return wp_chrome_icon_for_extension( $extension );
}

/**
 * Collect a download post's display data.
 */
function wp_chrome_download_data( $post_id = null ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return null;
	}

	$attachment_id = absint( wp_chrome_meta( '_wp_chrome_download_file', $post_id, 0 ) );

	if ( $attachment_id < 1 ) {
		return null;
	}

	$url = wp_get_attachment_url( $attachment_id );

	if ( ! $url ) {
		return null;
	}

	$size      = absint( wp_chrome_meta( '_wp_chrome_download_size', $post_id, 0 ) );
	$extension = (string) wp_chrome_meta( '_wp_chrome_download_extension', $post_id, '' );
	$title     = (string) wp_chrome_meta( '_wp_chrome_download_title', $post_id, '' );

	return [
		'url'       => $url,
		'filename'  => (string) wp_chrome_meta( '_wp_chrome_download_filename', $post_id, '' ),
		'extension' => $extension,
		'label'     => strtoupper( $extension ),
		'size'      => $size > 0 ? size_format( $size ) : '',
		'title'     => '' !== $title ? $title : get_the_title( $post_id ),
		'excerpt'   => (string) wp_chrome_meta( '_wp_chrome_download_desc', $post_id, '' ),
		'icon'      => wp_chrome_download_icon_key( $post_id ),
		'badge'     => wp_chrome_download_badge_classes( $extension ),
		'tile'      => wp_chrome_download_tile_classes( wp_chrome_download_icon_key( $post_id ) ),
		'permalink' => get_permalink( $post_id ),
	];
}

/**
 * How many downloads the Downloads page renders.
 */
function wp_chrome_downloads_limit() {
	/**
	 * Filter the number of downloads listed on the Downloads page.
	 */
	$limit = (int) apply_filters( 'wp_chrome_downloads_limit', 48 );

	return $limit > 0 ? $limit : 48;
}

/**
 * Query arguments for the downloads listing.
 */
function wp_chrome_downloads_query_args() {
	$args = [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => wp_chrome_downloads_limit() + 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => [
			[
				'key'     => '_wp_chrome_download_enabled',
				'value'   => '1',
				'compare' => '=',
			],
		],
	];

	/**
	 * Filter the downloads query arguments.
	 */
	return apply_filters( 'wp_chrome_downloads_query_args', $args );
}

/**
 * List the categories that the download posts actually belong to.
 */
function wp_chrome_download_categories( $post_ids = null ) {
	if ( null !== $post_ids ) {
		return wp_chrome_categories_for_posts( $post_ids );
	}

	$args           = wp_chrome_downloads_query_args();
	$args['fields'] = 'ids';

	/**
	 * Filter the ceiling on the download-category scan.
	 */
	$args['posts_per_page'] = (int) apply_filters( 'wp_chrome_download_category_scan_limit', 500 );

	$query = new WP_Query( $args );

	if ( empty( $query->posts ) ) {
		return [];
	}

	return wp_chrome_categories_for_posts( $query->posts );
}

/**
 * The categories a given set of posts belongs to, ordered by name.
 */
function wp_chrome_categories_for_posts( $posts ) {
	$ids = [];

	foreach ( (array) $posts as $post ) {
		$ids[] = $post instanceof WP_Post ? (int) $post->ID : absint( $post );
	}

	$ids = array_values( array_unique( array_filter( $ids ) ) );

	if ( empty( $ids ) ) {
		return [];
	}

	$objects = wp_get_object_terms( $ids, 'category', [ 'fields' => 'all' ] );

	if ( is_wp_error( $objects ) || empty( $objects ) ) {
		return [];
	}

	$by_id = [];
	$names = [];

	foreach ( $objects as $term ) {
		$by_id[ $term->term_id ] = $term;
		$names[ $term->term_id ] = $term->name;
	}

	asort( $names, SORT_NATURAL | SORT_FLAG_CASE );

	$ordered = [];

	foreach ( array_keys( $names ) as $term_id ) {
		$ordered[] = $by_id[ $term_id ];
	}

	return $ordered;
}

/**
 * Category chips for the archive hero.
 */
function wp_chrome_archive_chips() {
	$cached = get_transient( 'wp_chrome_archive_cats' );

	if ( is_array( $cached ) ) {
		return wp_chrome_hydrate_terms( $cached );
	}

	/**
	 * Filter how many category chips the archive hero shows.
	 */
	$limit = (int) apply_filters( 'wp_chrome_archive_chip_limit', 12 );

	$terms = get_categories(
		[
			'hide_empty' => true,
			'number'     => $limit > 0 ? $limit : 12,
			'orderby'    => 'name',
			'order'      => 'ASC',
		]
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		set_transient( 'wp_chrome_archive_cats', [], 12 * HOUR_IN_SECONDS );
		return [];
	}

	$ids = [];

	foreach ( $terms as $term ) {
		$ids[] = (int) $term->term_id;
	}

	set_transient( 'wp_chrome_archive_cats', $ids, 12 * HOUR_IN_SECONDS );

	return $terms;
}

/**
 * Clear the archive chip cache when the category list changes.
 */
function wp_chrome_flush_archive_chips() {
	delete_transient( 'wp_chrome_archive_cats' );
}

/**
 * Turn an ordered list of category ids into term objects.
 */
function wp_chrome_hydrate_terms( $term_ids ) {
	$term_ids = array_values( array_filter( array_map( 'absint', (array) $term_ids ) ) );

	if ( empty( $term_ids ) ) {
		return [];
	}

	$terms = get_terms(
		[
			'taxonomy'   => 'category',
			'include'    => $term_ids,
			'hide_empty' => false,
		]
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return [];
	}

	$by_id = [];

	foreach ( $terms as $term ) {
		$by_id[ $term->term_id ] = $term;
	}

	$ordered = [];

	foreach ( $term_ids as $term_id ) {
		if ( isset( $by_id[ $term_id ] ) ) {
			$ordered[] = $by_id[ $term_id ];
		}
	}

	return $ordered;
}

/**
 * Parse the Customizer's budget options into value/label pairs.
 */
function wp_chrome_budget_options() {
	$raw = wp_chrome_mod( 'wp_chrome_contact_budget_options' );

	if ( '' === trim( $raw ) ) {
		return [];
	}

	$raw   = str_replace( [ "\r\n", "\r" ], "\n", $raw );
	$lines = explode( "\n", $raw );

	$options = [];

	foreach ( $lines as $line ) {
		$label = trim( $line );

		if ( '' === $label ) {
			continue;
		}

		$key = sanitize_key( sanitize_title( $label ) );

		if ( '' === $key ) {
			continue;
		}

		$options[ $key ] = $label;
	}

	return $options;
}

/**
 * Split a textarea value into trimmed, non-empty lines.
 */
function wp_chrome_lines( $value ) {
	$value = str_replace( [ "\r\n", "\r" ], "\n", (string) $value );
	$lines = explode( "\n", $value );
	$out   = [];

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( '' !== $line ) {
			$out[] = $line;
		}
	}

	return $out;
}

/**
 * The current archive's title, stripped and built once per request.
 */
function wp_chrome_archive_title() {
	static $title = null;

	if ( null === $title ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	}

	return $title;
}

/**
 * The current archive's description, stripped and built once per request.
 */
function wp_chrome_archive_description() {
	static $description = null;

	if ( null === $description ) {
		$description = wp_strip_all_tags( get_the_archive_description() );
	}

	return $description;
}

/**
 * Count published posts, for the "N windows" strings in the design.
 */
function wp_chrome_published_count() {
	$stored = get_option( 'wp_chrome_post_count', false );

	if ( false !== $stored ) {
		return absint( $stored );
	}

	return wp_chrome_refresh_published_count();
}

/**
 * Recount published posts and store the result.
 */
function wp_chrome_refresh_published_count() {
	$counts = wp_count_posts( 'post' );
	$count  = isset( $counts->publish ) ? absint( $counts->publish ) : 0;

	update_option( 'wp_chrome_post_count', $count, true );

	return $count;
}

/**
 * Load a set of posts into the object cache in one pass.
 */
function wp_chrome_prime_attachments( $ids ) {
	$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );

	if ( empty( $ids ) ) {
		return;
	}

	new WP_Query(
		[
			'post_type'              => 'attachment',
			'post_status'            => 'inherit',
			'post__in'               => $ids,
			'posts_per_page'         => count( $ids ),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		]
	);
}

/**
 * Load a single post's attachments before anything reaches for them.
 */
function wp_chrome_prime_singular_media() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$post_id = get_queried_object_id();

	if ( ! $post_id ) {
		return;
	}

	$ids = [
		absint( get_post_meta( $post_id, '_thumbnail_id', true ) ),
		absint( get_post_meta( $post_id, '_wp_chrome_download_file', true ) ),
	];

	wp_chrome_prime_attachments( $ids );
}

/**
 * Whether cards show the post's featured image.
 */
function wp_chrome_card_thumbnails_enabled() {
	return '1' === wp_chrome_mod( 'wp_chrome_card_thumbnails' );
}

/**
 * The sizes attribute describing how wide a card image actually renders.
 */
function wp_chrome_card_image_sizes() {
	/**
	 * Filter the sizes attribute for card images.
	 */
	return (string) apply_filters(
		'wp_chrome_card_image_sizes',
		'(min-width: 1024px) 352px, (min-width: 768px) calc(50vw - 48px), calc(100vw - 48px)'
	);
}

/**
 * The largest card-shaped crop this attachment actually has.
 */
function wp_chrome_card_image_size( $attachment_id ) {
	$attachment_id = absint( $attachment_id );

	if ( $attachment_id < 1 ) {
		return 'wp-chrome-card';
	}

	$meta = wp_get_attachment_metadata( $attachment_id );

	if ( is_array( $meta ) && ! empty( $meta['sizes']['wp-chrome-card'] ) ) {
		return 'wp-chrome-card';
	}

	/**
	 * Filter the size used when the card crop has not been generated.
	 */
	return (string) apply_filters( 'wp_chrome_card_image_fallback_size', 'medium_large', $attachment_id );
}

/**
 * Load every card image in a grid with one query rather than two per card.
 */
function wp_chrome_prime_card_thumbnails() {
	if ( is_singular() || ! wp_chrome_card_thumbnails_enabled() ) {
		return;
	}

	$query = $GLOBALS['wp_query'];

	if ( ! $query instanceof WP_Query || empty( $query->posts ) ) {
		return;
	}

	$ids = [];

	foreach ( $query->posts as $post ) {
		if ( $post instanceof WP_Post ) {
			$ids[] = absint( get_post_meta( $post->ID, '_thumbnail_id', true ) );
		}
	}

	wp_chrome_prime_attachments( $ids );
}

/**
 * Get the post's excerpt once per request.
 */
function wp_chrome_excerpt( $post_id = null ) {
	static $cache = [];

	$post_id = $post_id ? absint( $post_id ) : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	if ( ! isset( $cache[ $post_id ] ) ) {
		$cache[ $post_id ] = (string) get_the_excerpt( $post_id );
	}

	return $cache[ $post_id ];
}

/**
 * Shortest search term the site will run a query for.
 */
function wp_chrome_minimum_search_length() {
	/**
	 * Filter the minimum search term length.
	 */
	return (int) apply_filters( 'wp_chrome_minimum_search_length', 3 );
}

/**
 * Report whether the current search term is too short to run.
 */
function wp_chrome_search_too_short() {
	$term = trim( (string) get_search_query() );

	if ( '' === $term ) {
		return false;
	}

	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $term ) : strlen( $term );

	return $length < wp_chrome_minimum_search_length();
}

/**
 * Stop very short search terms before they reach the database.
 */
function wp_chrome_guard_short_search( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	if ( ! wp_chrome_search_too_short() ) {
		return;
	}

	$query->set( 'no_found_rows', true );

	add_filter( 'posts_pre_query', 'wp_chrome_empty_search_results', 10, 2 );
}

/**
 * Return an empty result set for a search that was turned away.
 */
function wp_chrome_empty_search_results( $posts, $query ) {
	if ( ! $query->is_main_query() || ! $query->is_search() ) {
		return $posts;
	}

	remove_filter( 'posts_pre_query', 'wp_chrome_empty_search_results', 10 );

	$query->found_posts   = 0;
	$query->max_num_pages = 0;

	return [];
}

/**
 * Refresh derived counts when a post enters or leaves publication.
 */
function wp_chrome_flush_count_transient( $new_status, $old_status, $post ) {
	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type ) {
		return;
	}

	if ( $new_status === $old_status ) {
		return;
	}

	if ( 'publish' !== $new_status && 'publish' !== $old_status ) {
		return;
	}

	wp_chrome_refresh_published_count();
}
