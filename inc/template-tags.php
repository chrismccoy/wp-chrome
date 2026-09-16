<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wp_chrome_squiggle' ) ) :
	/**
	 * Output the hand-drawn underline.
	 */
	function wp_chrome_squiggle( $classes = 'mt-3 w-full max-w-[220px]', $variant = 'hover' ) {
		$scope = ( 'load' === $variant ) ? 'draw-stroke' : 'draw';

		printf(
			'<svg viewBox="0 0 300 14" class="%1$s %2$s" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M2 9 C 60 2, 120 12, 180 6 S 280 9, 298 5" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" /></svg>',
			esc_attr( $scope ),
			esc_attr( $classes )
		);
	}
endif;

if ( ! function_exists( 'wp_chrome_window_dots' ) ) :
	/**
	 * Output the three traffic-light dots in a window header.
	 */
	function wp_chrome_window_dots( $style = 'grey', $size = 'w-2.5 h-2.5' ) {
		$colors = ( 'colored' === $style )
			? [ 'bg-rose-400', 'bg-amber-400', 'bg-emerald-400' ]
			: [ 'bg-zinc-400', 'bg-zinc-400', 'bg-zinc-400' ];

		foreach ( $colors as $color ) {
			printf(
				'<span class="%1$s rounded-full %2$s" aria-hidden="true"></span>',
				esc_attr( $size ),
				esc_attr( $color )
			);
		}
	}
endif;

if ( ! function_exists( 'wp_chrome_accented_title' ) ) :
	/**
	 * Output a title with one phrase in the brand colour.
	 */
	function wp_chrome_accented_title( $title, $accent ) {
		$parts = wp_chrome_split_title( $title, $accent );

		if ( '' === $parts['accent'] ) {
			echo esc_html( $parts['before'] );
			return;
		}

		echo esc_html( $parts['before'] );
		printf( '<span class="text-brand">%s</span>', esc_html( $parts['accent'] ) );
		echo esc_html( $parts['after'] );
	}
endif;

if ( ! function_exists( 'wp_chrome_site_mark' ) ) :
	/**
	 * Output the logo tile and wordmark.
	 */
	function wp_chrome_site_mark() {
		$name = get_bloginfo( 'name', 'display' );

		printf(
			'<a href="%1$s" class="flex items-center gap-2" rel="home">',
			esc_url( home_url( '/' ) )
		);

		if ( has_custom_logo() ) {
			$logo_id = absint( get_theme_mod( 'custom_logo' ) );

			echo wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				[
					'class' => 'w-7 h-7 rounded-lg object-cover',
					'alt'   => esc_attr( $name ),
				]
			);
		} else {
			$letter = function_exists( 'mb_substr' )
				? mb_substr( $name, 0, 1 )
				: substr( $name, 0, 1 );

			printf(
				'<span class="w-7 h-7 rounded-lg bg-brand text-white grid place-items-center font-bold text-sm" aria-hidden="true">%s</span>',
				esc_html( strtoupper( $letter ) )
			);
		}

		printf(
			'<span class="text-lg font-semibold tracking-tight">%s</span>',
			esc_html( $name )
		);

		echo '</a>';
	}
endif;

if ( ! function_exists( 'wp_chrome_card_tags' ) ) :
	/**
	 * Output a post's tags as slash-separated links.
	 */
	function wp_chrome_card_tags( $post_id = null, $classes = 'mt-auto pt-8' ) {
		$tags = wp_chrome_tags( $post_id );

		if ( empty( $tags ) ) {
			return;
		}

		printf(
			'<p class="%s text-sm text-zinc-500">',
			esc_attr( $classes )
		);

		$last = count( $tags ) - 1;

		foreach ( $tags as $index => $tag ) {
			printf(
				'<a href="%1$s" class="relative z-10 hover:text-brand">%2$s</a>',
				esc_url( get_tag_link( $tag->term_id ) ),
				esc_html( $tag->name )
			);

			if ( $index < $last ) {
				echo '<span aria-hidden="true"> / </span>';
			}
		}

		echo '</p>';
	}
endif;

if ( ! function_exists( 'wp_chrome_card_image' ) ) :
	/**
	 * Output a card's featured image slot, or nothing when there is no image.
	 */
	function wp_chrome_card_image( $priority = false, $has_image = null ) {
		if ( null === $has_image ) {
			$has_image = ( wp_chrome_card_thumbnails_enabled() && has_post_thumbnail() );
		}

		if ( ! $has_image ) {
			return;
		}

		$attr = [
			'class'    => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]',
			'loading'  => $priority ? 'eager' : 'lazy',
			'decoding' => 'async',
			'sizes'    => wp_chrome_card_image_sizes(),
		];

		if ( $priority ) {
			$attr['fetchpriority'] = 'high';
		}

		echo '<div class="aspect-card shrink-0 overflow-hidden bg-zinc-100">';

		the_post_thumbnail( wp_chrome_card_image_size( get_post_thumbnail_id() ), $attr );

		echo '</div>';
	}
endif;

if ( ! function_exists( 'wp_chrome_card_eyebrow' ) ) :
	/**
	 * Output a card's numbered eyebrow with a linked category.
	 */
	function wp_chrome_card_eyebrow( $position, $post_id = null ) {
		$category = wp_chrome_primary_category( $post_id );

		echo '<p class="text-[11px] uppercase tracking-widest text-zinc-500">';

		printf( '%s', esc_html( str_pad( (string) absint( $position ), 2, '0', STR_PAD_LEFT ) ) );

		if ( $category instanceof WP_Term ) {
			echo '<span aria-hidden="true"> — </span>';

			printf(
				'<a href="%1$s" class="relative z-10 hover:text-brand">%2$s</a>',
				esc_url( get_category_link( $category->term_id ) ),
				esc_html( $category->name )
			);
		}

		echo '</p>';
	}
endif;

if ( ! function_exists( 'wp_chrome_pagination' ) ) :
	/**
	 * Output the pagination control.
	 */
	function wp_chrome_pagination( $query = null ) {
		$items = wp_chrome_pagination_items( $query );

		if ( empty( $items ) ) {
			return;
		}

		$number_classes = 'w-9 h-9 grid place-items-center rounded-lg border border-zinc-300 text-zinc-700 bg-white hover:border-zinc-400 hover:bg-zinc-50 transition-colors';
		$arrow_classes  = 'ml-1 px-4 h-9 grid place-items-center rounded-lg border border-zinc-300 bg-white text-zinc-700 hover:border-zinc-400 hover:bg-zinc-50 transition-colors';

		printf(
			'<nav class="flex items-center gap-1.5 text-sm" aria-label="%s">',
			esc_attr__( 'Pagination', 'wp-chrome' )
		);

		foreach ( $items as $item ) {
			switch ( $item['type'] ) {
				case 'ellipsis':
					echo '<span class="px-2 text-zinc-500" aria-hidden="true">&hellip;</span>';
					break;

				case 'prev':
					printf(
						'<a href="%1$s" class="%2$s">%3$s</a>',
						esc_url( $item['url'] ),
						esc_attr( 'mr-1 px-4 h-9 grid place-items-center rounded-lg border border-zinc-300 bg-white text-zinc-700 hover:border-zinc-400 hover:bg-zinc-50 transition-colors' ),
						esc_html__( '← Previous', 'wp-chrome' )
					);
					break;

				case 'next':
					printf(
						'<a href="%1$s" class="%2$s">%3$s</a>',
						esc_url( $item['url'] ),
						esc_attr( $arrow_classes ),
						esc_html__( 'Next →', 'wp-chrome' )
					);
					break;

				case 'page':
				default:
					if ( $item['is_current'] ) {
						printf(
							'<span class="w-9 h-9 grid place-items-center rounded-lg bg-brand text-white font-semibold shadow-sm" aria-current="page"><span class="sr-only">%1$s </span>%2$s</span>',
							esc_html__( 'Page', 'wp-chrome' ),
							esc_html( (string) $item['number'] )
						);
						break;
					}

					printf(
						'<a href="%1$s" class="%2$s"><span class="sr-only">%3$s </span>%4$s</a>',
						esc_url( $item['url'] ),
						esc_attr( $number_classes ),
						esc_html__( 'Page', 'wp-chrome' ),
						esc_html( (string) $item['number'] )
					);
					break;
			}
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'wp_chrome_download_icon' ) ) :
	/**
	 * Output the inline SVG for a download's file type.
	 */
	function wp_chrome_download_icon( $key ) {
		$paths = [
			'archive'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M10 13H8M16 17H8M13 13h3"></path>',
			'document' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"></path>',
			'design'   => '<path d="M12 2 2 7l10 5 10-5z"></path><path d="m2 17 10 5 10-5M2 12l10 5 10-5"></path>',
			'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="m21 15-5-5L5 21"></path>',
			'generic'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path>',
		];

		$key  = isset( $paths[ $key ] ) ? $key : 'generic';
		$path = $paths[ $key ];

		printf(
			'<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
			wp_kses(
				$path,
				[
					'path'   => [
						'd' => true,
					],
					'rect'   => [
						'x'      => true,
						'y'      => true,
						'width'  => true,
						'height' => true,
						'rx'     => true,
					],
					'circle' => [
						'cx' => true,
						'cy' => true,
						'r'  => true,
					],
				]
			)
		);
	}
endif;

if ( ! function_exists( 'wp_chrome_status_pill' ) ) :
	/**
	 * Output the pulsing status indicator used in window headers.
	 */
	function wp_chrome_status_pill( $label, $tone = 'brand' ) {
		if ( '' === $label ) {
			return;
		}

		$tones = [
			'brand'   => [ 'text-brand', 'bg-brand' ],
			'emerald' => [ 'text-emerald-600', 'bg-emerald-500' ],
			'rose'    => [ 'text-rose-600', 'bg-rose-500' ],
		];

		$tone   = isset( $tones[ $tone ] ) ? $tone : 'brand';
		$colors = $tones[ $tone ];

		printf(
			'<span class="ml-auto flex items-center gap-1.5 text-[11px] font-medium %1$s"><span class="w-1.5 h-1.5 rounded-full %2$s animate-soft-pulse" aria-hidden="true"></span>%3$s</span>',
			esc_attr( $colors[0] ),
			esc_attr( $colors[1] ),
			esc_html( $label )
		);
	}
endif;

if ( ! function_exists( 'wp_chrome_post_navigation' ) ) :
	/**
	 * Output the previous and next links at the foot of a single post.
	 */
	function wp_chrome_post_navigation() {
		$previous = get_previous_post();
		$next     = get_next_post();

		if ( ! $previous && ! $next ) {
			return;
		}

		$link_classes = 'px-4 h-9 grid place-items-center rounded-lg border border-zinc-300 bg-white text-sm hover:border-brand hover:text-brand transition-colors';

		printf(
			'<nav class="flex flex-wrap gap-2" aria-label="%s">',
			esc_attr__( 'Project navigation', 'wp-chrome' )
		);

		printf(
			'<a href="%1$s" class="px-4 h-9 grid place-items-center rounded-lg border border-zinc-300 bg-white text-sm hover:border-zinc-400 transition-colors">%2$s</a>',
			esc_url( home_url( '/' ) ),
			esc_html__( '← All work', 'wp-chrome' )
		);

		if ( $previous instanceof WP_Post ) {
			printf(
				'<a href="%1$s" class="%2$s" rel="prev">%3$s</a>',
				esc_url( get_permalink( $previous ) ),
				esc_attr( $link_classes ),
				esc_html(
					sprintf(
						__( '← %s', 'wp-chrome' ),
						get_the_title( $previous )
					)
				)
			);
		}

		if ( $next instanceof WP_Post ) {
			printf(
				'<a href="%1$s" class="%2$s" rel="next">%3$s</a>',
				esc_url( get_permalink( $next ) ),
				esc_attr( $link_classes ),
				esc_html(
					sprintf(
						__( 'Next → %s', 'wp-chrome' ),
						get_the_title( $next )
					)
				)
			);
		}

		echo '</nav>';
	}
endif;
