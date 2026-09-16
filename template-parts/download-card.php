<?php
/**
 * Download card.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_download = wp_chrome_download_data();

if ( null === $wp_chrome_download ) {
	return;
}

$wp_chrome_category = wp_chrome_primary_category();
$wp_chrome_slugs    = [];

foreach ( get_the_category() as $wp_chrome_term ) {
	$wp_chrome_slugs[] = $wp_chrome_term->slug;
}
?>

<article
	id="download-<?php the_ID(); ?>"
	class="download-card reveal group relative rounded-xl border border-zinc-300 bg-white shadow-sm hover:shadow-lg hover:border-zinc-400 transition-all overflow-hidden"
	data-wp-chrome-categories="<?php echo esc_attr( implode( ' ', $wp_chrome_slugs ) ); ?>"
>
	<div class="flex items-center gap-2 px-3.5 py-2.5 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( 'grey', 'w-2 h-2' ); ?>

		<span class="ml-2 text-[11px] font-mono text-zinc-500 truncate">
			<?php echo esc_html( $wp_chrome_download['filename'] ); ?>
		</span>

		<?php if ( '' !== $wp_chrome_download['label'] ) : ?>
			<span class="ml-auto shrink-0 text-[10px] px-1.5 py-0.5 rounded border <?php echo esc_attr( $wp_chrome_download['badge'] ); ?>">
				<?php echo esc_html( $wp_chrome_download['label'] ); ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="p-4 flex gap-4 items-start">
		<span class="shrink-0 w-10 h-10 rounded-lg border grid place-items-center <?php echo esc_attr( $wp_chrome_download['tile'] ); ?>">
			<?php wp_chrome_download_icon( $wp_chrome_download['icon'] ); ?>
		</span>

		<div class="min-w-0 flex-1">
			<p class="text-[11px] tracking-widest uppercase text-zinc-500">
				<?php
				if ( $wp_chrome_category instanceof WP_Term ) {
					echo esc_html( $wp_chrome_category->name );

					if ( '' !== $wp_chrome_download['size'] ) {
						echo esc_html( ' • ' );
					}
				}

				echo esc_html( $wp_chrome_download['size'] );
				?>
			</p>

			<h2 class="mt-1 text-sm font-semibold leading-tight truncate">
				<?php echo esc_html( $wp_chrome_download['title'] ); ?>
			</h2>

			<?php if ( '' !== $wp_chrome_download['excerpt'] ) : ?>
				<p class="mt-1 text-xs text-zinc-600 leading-relaxed">
					<?php echo esc_html( $wp_chrome_download['excerpt'] ); ?>
				</p>
			<?php endif; ?>

			<div class="mt-3 flex flex-wrap gap-2">
				<a
					href="<?php echo esc_url( $wp_chrome_download['url'] ); ?>"
					class="px-3 py-1.5 rounded-lg bg-brand text-white text-xs font-semibold hover:bg-brand-dark transition-colors"
					download
				>
					<?php esc_html_e( 'Download', 'wp-chrome' ); ?>
					<span aria-hidden="true">↓</span>
					<span class="sr-only"><?php echo esc_html( $wp_chrome_download['title'] ); ?></span>
				</a>

				<a
					href="<?php echo esc_url( $wp_chrome_download['permalink'] ); ?>"
					class="px-3 py-1.5 rounded-lg border border-zinc-300 bg-white text-xs font-medium hover:border-zinc-400 transition-colors"
				>
					<?php esc_html_e( 'View project', 'wp-chrome' ); ?>
					<span class="sr-only"><?php echo esc_html( get_the_title() ); ?></span>
				</a>
			</div>
		</div>
	</div>
</article>
