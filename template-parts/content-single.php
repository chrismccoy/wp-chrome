<?php
/**
 * Single project body.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_category = wp_chrome_primary_category();
$wp_chrome_version  = (string) wp_chrome_meta( '_wp_chrome_version' );
$wp_chrome_accent   = (string) wp_chrome_meta( '_wp_chrome_title_accent' );
$wp_chrome_minutes  = wp_chrome_reading_time();
$wp_chrome_total    = wp_chrome_published_count();
?>

<section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-white pt-28 pb-8">
	<div class="absolute inset-0 -z-10 bg-chrome-grid-masked" aria-hidden="true"></div>

	<div class="max-w-content mx-auto px-6">
		<div class="reveal is-visible">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xs font-medium text-zinc-500 hover:text-brand transition-colors">
				<?php esc_html_e( '← Back to work', 'wp-chrome' ); ?>
			</a>

			<div class="mt-5 flex flex-wrap gap-2">
				<?php if ( $wp_chrome_category instanceof WP_Term ) : ?>
					<a
						href="<?php echo esc_url( get_category_link( $wp_chrome_category->term_id ) ); ?>"
						class="px-2.5 py-1 rounded-full border border-indigo-200 bg-indigo-50 text-brand text-xs font-medium transition-colors hover:border-brand"
					>
						<?php echo esc_html( $wp_chrome_category->name ); ?>
					</a>
				<?php endif; ?>

				<?php foreach ( wp_chrome_tags() as $wp_chrome_tag ) : ?>
					<a
						href="<?php echo esc_url( get_tag_link( $wp_chrome_tag->term_id ) ); ?>"
						class="px-2.5 py-1 rounded-full border border-zinc-300 bg-white text-zinc-600 text-xs transition-colors hover:border-zinc-400"
					>
						<?php echo esc_html( $wp_chrome_tag->name ); ?>
					</a>
				<?php endforeach; ?>

				<span class="px-2.5 py-1 rounded-full border border-zinc-300 bg-white text-zinc-600 text-xs">
					<?php
					echo esc_html( get_the_date( 'Y' ) );

					if ( '' !== $wp_chrome_version ) {
						echo esc_html( ' • ' . $wp_chrome_version );
					}
					?>
				</span>

				<span class="px-2.5 py-1 rounded-full border border-zinc-300 bg-white text-zinc-600 text-xs">
					<?php
					printf(
						esc_html( _n( '%d min read', '%d min read', $wp_chrome_minutes, 'wp-chrome' ) ),
						absint( $wp_chrome_minutes )
					);
					?>
				</span>
			</div>

			<h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.02] max-w-3xl">
				<?php wp_chrome_accented_title( get_the_title(), $wp_chrome_accent ); ?>
			</h1>

			<?php
			$wp_chrome_lead = wp_chrome_excerpt();

			if ( '' !== $wp_chrome_lead ) :
				?>
				<p class="mt-4 text-lg text-zinc-600 leading-relaxed max-w-2xl">
					<?php echo esc_html( $wp_chrome_lead ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="max-w-content mx-auto px-6 pb-16">
	<div class="grid lg:grid-cols-single gap-8 items-start">
		<div class="min-w-0">
			<?php get_template_part( 'template-parts/single-preview' ); ?>

			<?php get_template_part( 'template-parts/single-overview' ); ?>

			<div class="entry-content mt-8">
				<?php the_content(); ?>
			</div>

			<?php
			wp_link_pages(
				[
					'before'   => '<nav class="mt-8 flex items-center gap-2 text-sm" aria-label="' . esc_attr__( 'Project pages', 'wp-chrome' ) . '"><span class="text-zinc-500">' . esc_html__( 'Pages:', 'wp-chrome' ) . '</span>',
					'after'    => '</nav>',
					'separator' => ' ',
				]
			);
			?>
		</div>

		<?php get_template_part( 'template-parts/single-rail' ); ?>
	</div>

	<div class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-zinc-200 pt-8">
		<p class="text-xs text-zinc-500">
			<?php
			if ( $wp_chrome_category instanceof WP_Term ) {
				printf(
					esc_html__( '%1$d windows • %2$s • %3$s', 'wp-chrome' ),
					absint( $wp_chrome_total ),
					esc_html( $wp_chrome_category->name ),
					esc_html( get_the_title() )
				);
			} else {
				printf(
					esc_html__( '%1$d windows • %2$s', 'wp-chrome' ),
					absint( $wp_chrome_total ),
					esc_html( get_the_title() )
				);
			}
			?>
		</p>

		<?php wp_chrome_post_navigation(); ?>
	</div>
</section>
