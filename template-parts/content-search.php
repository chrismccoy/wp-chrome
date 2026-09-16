<?php
/**
 * Search result card.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'best_match' => false,
		'query'      => '',
	]
);

$wp_chrome_classes = 'chrome reveal group relative flex flex-col rounded-2xl border border-zinc-300 bg-white shadow-sm hover:border-brand/40 transition-all overflow-hidden';

if ( $args['best_match'] ) {
	$wp_chrome_classes .= ' ring-2 ring-brand/10';
}

$wp_chrome_has_image = ( wp_chrome_card_thumbnails_enabled() && has_post_thumbnail() );

$wp_chrome_body_classes = $wp_chrome_has_image
	? 'p-6 search-hit'
	: 'p-7 min-h-[220px] flex flex-col flex-1 search-hit';

$wp_chrome_title     = get_the_title();
$wp_chrome_term      = trim( (string) $args['query'] );
$wp_chrome_highlight = esc_html( $wp_chrome_title );

if ( '' !== $wp_chrome_term ) {
	$wp_chrome_needle = esc_html( $wp_chrome_term );
	$wp_chrome_length = strlen( $wp_chrome_needle );

	if ( $wp_chrome_length > 0 ) {
		$wp_chrome_built  = '';
		$wp_chrome_cursor = 0;

		while ( true ) {
			$wp_chrome_at = stripos( $wp_chrome_highlight, $wp_chrome_needle, $wp_chrome_cursor );

			if ( false === $wp_chrome_at ) {
				break;
			}

			$wp_chrome_built .= substr( $wp_chrome_highlight, $wp_chrome_cursor, $wp_chrome_at - $wp_chrome_cursor );
			$wp_chrome_built .= '<mark class="bg-indigo-50 text-brand px-1 rounded">'
				. substr( $wp_chrome_highlight, $wp_chrome_at, $wp_chrome_length )
				. '</mark>';

			$wp_chrome_cursor = $wp_chrome_at + $wp_chrome_length;
		}

		$wp_chrome_built    .= substr( $wp_chrome_highlight, $wp_chrome_cursor );
		$wp_chrome_highlight = $wp_chrome_built;
	}
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( $wp_chrome_classes ); ?>>
	<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( $args['best_match'] ? 'colored' : 'grey' ); ?>

		<span class="ml-3 text-xs text-zinc-500 truncate">
			<?php echo esc_html( '/' . get_post_field( 'post_name', get_the_ID() ) ); ?>
		</span>

		<?php if ( $args['best_match'] ) : ?>
			<span class="ml-auto shrink-0 text-[10px] px-2 py-0.5 rounded-full bg-indigo-50 text-brand border border-indigo-200">
				<?php esc_html_e( 'best match', 'wp-chrome' ); ?>
			</span>
		<?php endif; ?>
	</div>

	<?php wp_chrome_card_image( $args['best_match'], $wp_chrome_has_image ); ?>

	<div class="<?php echo esc_attr( $wp_chrome_body_classes ); ?>">
		<?php
		$wp_chrome_category = wp_chrome_primary_category();
		?>
		<p class="text-[11px] uppercase tracking-widest text-zinc-500">
			<?php
			esc_html_e( 'Search', 'wp-chrome' );

			if ( $wp_chrome_category instanceof WP_Term ) {
				echo '<span aria-hidden="true"> • </span>';
				printf(
					'<a href="%1$s" class="relative z-10 hover:text-brand">%2$s</a>',
					esc_url( get_category_link( $wp_chrome_category->term_id ) ),
					esc_html( $wp_chrome_category->name )
				);
			}
			?>
		</p>

		<h2 class="<?php echo esc_attr( $wp_chrome_has_image ? 'mt-2 text-[20px] font-semibold leading-tight' : 'mt-3 text-xl font-semibold leading-tight' ); ?>">
			<?php
			echo wp_kses(
				$wp_chrome_highlight,
				[
					'mark' => [ 'class' => true ],
				]
			);
			?>
		</h2>

		<?php wp_chrome_squiggle( $wp_chrome_has_image ? 'mt-2 w-40' : 'mt-3 w-40' ); ?>

		<?php wp_chrome_card_tags( null, $wp_chrome_has_image ? 'mt-3' : 'mt-auto pt-8' ); ?>
	</div>

	<a
		href="<?php the_permalink(); ?>"
		class="absolute inset-0"
		aria-label="
		<?php
		echo esc_attr(
			sprintf(
				__( 'Open %s', 'wp-chrome' ),
				$wp_chrome_title
			)
		);
		?>
		"
	></a>
</article>
