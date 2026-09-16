<?php
/**
 * Schema.org structured data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD graph for the current request.
 */
function wp_chrome_schema_output() {
	$nodes = [];

	if ( is_front_page() || is_home() ) {
		$nodes[] = wp_chrome_schema_website();
	}

	if ( is_singular( 'post' ) ) {
		$nodes[] = wp_chrome_schema_article();
	}

	if ( is_category() || is_tag() || is_archive() ) {
		$collection = wp_chrome_schema_collection();

		if ( ! empty( $collection ) ) {
			$nodes[] = $collection;
		}
	}

	$breadcrumbs = wp_chrome_schema_breadcrumbs();

	if ( ! empty( $breadcrumbs ) ) {
		$nodes[] = $breadcrumbs;
	}

	$nodes = array_values( array_filter( $nodes ) );

	if ( empty( $nodes ) ) {
		return;
	}

	$graph = [
		'@context' => 'https://schema.org',
		'@graph'   => $nodes,
	];

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * Build the WebSite node, including the site search action.
 */
function wp_chrome_schema_website() {
	return [
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name', 'display' ),
		'description'     => get_bloginfo( 'description', 'display' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			],
			'query-input' => 'required name=search_term_string',
		],
	];
}

/**
 * Build the Article node for the current post.
 */
function wp_chrome_schema_article() {
	$post_id = get_the_ID();

	$node = [
		'@type'            => 'Article',
		'@id'              => get_permalink( $post_id ) . '#article',
		'headline'         => get_the_title( $post_id ),
		'url'              => get_permalink( $post_id ),
		'datePublished'    => get_the_date( DATE_W3C, $post_id ),
		'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'mainEntityOfPage' => [
			'@type' => 'WebPage',
			'@id'   => get_permalink( $post_id ),
		],
		'author'           => [
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
		],
		'publisher'        => [
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name', 'display' ),
			'url'   => home_url( '/' ),
		],
	];

	if ( has_excerpt( $post_id ) ) {
		$node['description'] = wp_strip_all_tags( get_the_excerpt( $post_id ) );
	}

	if ( has_post_thumbnail( $post_id ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'wp-chrome-preview' );

		if ( is_array( $image ) ) {
			$node['image'] = [
				'@type'  => 'ImageObject',
				'url'    => $image[0],
				'width'  => absint( $image[1] ),
				'height' => absint( $image[2] ),
			];
		}
	}

	$keywords = [];

	foreach ( wp_chrome_tags( $post_id ) as $tag ) {
		$keywords[] = $tag->name;
	}

	if ( ! empty( $keywords ) ) {
		$node['keywords'] = implode( ', ', $keywords );
	}

	$category = wp_chrome_primary_category( $post_id );

	if ( $category instanceof WP_Term ) {
		$node['articleSection'] = $category->name;
	}

	return $node;
}

/**
 * Build the CollectionPage node for an archive.
 */
function wp_chrome_schema_collection() {
	$title = wp_chrome_archive_title();

	if ( '' === $title ) {
		return [];
	}

	$node = [
		'@type'      => 'CollectionPage',
		'name'       => $title,
		'inLanguage' => get_bloginfo( 'language' ),
	];

	$description = wp_chrome_archive_description();

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	$term = get_queried_object();

	if ( $term instanceof WP_Term ) {
		$link = get_term_link( $term );

		if ( ! is_wp_error( $link ) ) {
			$node['url'] = $link;
			$node['@id'] = $link . '#collection';
		}
	}

	return $node;
}

/**
 * Build the BreadcrumbList node for the current request.
 */
function wp_chrome_schema_breadcrumbs() {
	if ( is_front_page() ) {
		return [];
	}

	$crumbs = [
		[
			'name' => get_bloginfo( 'name', 'display' ),
			'url'  => home_url( '/' ),
		],
	];

	if ( is_singular( 'post' ) ) {
		$category = wp_chrome_primary_category();

		if ( $category instanceof WP_Term ) {
			$crumbs[] = [
				'name' => $category->name,
				'url'  => get_category_link( $category->term_id ),
			];
		}

		$crumbs[] = [
			'name' => get_the_title(),
			'url'  => get_permalink(),
		];
	} elseif ( is_page() ) {
		$crumbs[] = [
			'name' => get_the_title(),
			'url'  => get_permalink(),
		];
	} elseif ( is_category() || is_tag() || is_archive() ) {
		$title = wp_chrome_archive_title();
		$term  = get_queried_object();
		$url   = home_url( '/' );

		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			if ( ! is_wp_error( $link ) ) {
				$url = $link;
			}
		}

		$crumbs[] = [
			'name' => $title,
			'url'  => $url,
		];
	} elseif ( is_search() ) {
		$crumbs[] = [
			'name' => sprintf(
				__( 'Search results for %s', 'wp-chrome' ),
				get_search_query()
			),
			'url'  => get_search_link(),
		];
	} else {
		return [];
	}

	$elements = [];
	$position = 1;

	foreach ( $crumbs as $crumb ) {
		$elements[] = [
			'@type'    => 'ListItem',
			'position' => $position,
			'name'     => $crumb['name'],
			'item'     => $crumb['url'],
		];

		++$position;
	}

	return [
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $elements,
	];
}
