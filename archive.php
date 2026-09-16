<?php
/**
 * Archive: everything, chronological.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_chrome_paged    = (int) max( 1, get_query_var( 'paged' ) );
$wp_chrome_per_page = (int) max( 1, get_query_var( 'posts_per_page' ) );
$wp_chrome_offset   = ( $wp_chrome_paged - 1 ) * $wp_chrome_per_page;
$wp_chrome_total    = (int) $GLOBALS['wp_query']->found_posts;
$wp_chrome_heading  = wp_chrome_mod( 'wp_chrome_archive_heading' );

if ( is_date() || is_author() ) {
	$wp_chrome_heading = wp_strip_all_tags( get_the_archive_title() );
}
?>

<?php
get_template_part(
	'template-parts/hero',
	null,
	[
		'back_label' => __( '← Back to work', 'wp-chrome' ),
		'back_url'   => home_url( '/' ),
		'heading'    => $wp_chrome_heading,
		'prose'      => wp_chrome_mod( 'wp_chrome_archive_prose' ),
		'padding'    => 'pt-28 pb-16',
		'chips'      => wp_chrome_archive_chips(),
	]
);
?>

<main id="primary" class="max-w-content mx-auto px-6 py-12">
	<?php if ( have_posts() ) : ?>

		<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 reveal-stagger">
			<?php
			$wp_chrome_index = 0;

			while ( have_posts() ) :
				the_post();

				get_template_part(
					'template-parts/content',
					null,
					[
						'position' => $wp_chrome_offset + $wp_chrome_index + 1,
						'featured' => false,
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
					esc_html( _n( '%d window', '%d windows', $wp_chrome_total, 'wp-chrome' ) ),
					absint( $wp_chrome_total )
				);
				?>
			</p>

			<?php wp_chrome_pagination(); ?>
		</div>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>
</main>

<?php
get_footer();
