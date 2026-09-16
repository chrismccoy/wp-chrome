<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_chrome_paged = (int) max( 1, get_query_var( 'paged' ) );
$wp_chrome_total = (int) $GLOBALS['wp_query']->found_posts;
$wp_chrome_query = get_search_query();
?>

<section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-white pt-28 pb-16">
	<div class="absolute inset-0 -z-10 bg-chrome-grid-masked" aria-hidden="true"></div>

	<div class="max-w-content mx-auto px-6">
		<div class="reveal is-visible max-w-2xl">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xs font-medium text-zinc-500 hover:text-brand transition-colors">
				<?php esc_html_e( '← Back to work', 'wp-chrome' ); ?>
			</a>

			<h1 class="mt-5 text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05]">
				<?php
				if ( '' === $wp_chrome_query ) {
					esc_html_e( 'Search the windows.', 'wp-chrome' );
				} else {
					printf(
						esc_html__( 'Results for %s', 'wp-chrome' ),
						'<span class="text-brand">' . esc_html( $wp_chrome_query ) . '</span>'
					);
				}
				?>
			</h1>

			<?php get_search_form(); ?>
		</div>
	</div>
</section>

<main id="primary" class="max-w-content mx-auto px-6 py-12">
	<?php if ( have_posts() ) : ?>

		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 reveal-stagger">
			<?php
			$wp_chrome_index = 0;

			while ( have_posts() ) :
				the_post();

				get_template_part(
					'template-parts/content-search',
					null,
					[
						'best_match' => ( 0 === $wp_chrome_index && 1 === $wp_chrome_paged ),
						'query'      => $wp_chrome_query,
					]
				);

				++$wp_chrome_index;
			endwhile;
			?>
		</div>

		<div class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-zinc-200 pt-8">
			<p class="text-xs text-zinc-500">
				<?php
				printf(
					esc_html( _n( '%d result', '%d results', $wp_chrome_total, 'wp-chrome' ) ),
					absint( $wp_chrome_total )
				);
				?>
			</p>

			<?php wp_chrome_pagination(); ?>
		</div>

	<?php else : ?>

		<?php
		if ( wp_chrome_search_too_short() ) {
			get_template_part(
				'template-parts/content-none',
				null,
				[
					'heading' => __( 'That search is too short.', 'wp-chrome' ),
					'prose'   => sprintf(
						_n(
							'Use at least %d character so the search has something to match.',
							'Use at least %d characters so the search has something to match.',
							wp_chrome_minimum_search_length(),
							'wp-chrome'
						),
						absint( wp_chrome_minimum_search_length() )
					),
				]
			);
		} else {
			get_template_part(
				'template-parts/content-none',
				null,
				[
					'heading' => __( 'Nothing matched that.', 'wp-chrome' ),
					'prose'   => __( 'Try a different keyword, or browse the archive to see everything at once.', 'wp-chrome' ),
				]
			);
		}
		?>

	<?php endif; ?>
</main>

<?php
get_footer();
