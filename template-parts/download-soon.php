<?php
/**
 * Coming-soon card, closing the downloads grid.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_soon_title = wp_chrome_mod( 'wp_chrome_downloads_soon_title' );

if ( '' === $wp_chrome_soon_title ) {
	return;
}

$wp_chrome_soon_file  = wp_chrome_mod( 'wp_chrome_downloads_soon_file' );
$wp_chrome_soon_label = wp_chrome_mod( 'wp_chrome_downloads_soon_label' );
$wp_chrome_soon_prose = wp_chrome_mod( 'wp_chrome_downloads_soon_prose' );
?>

<article class="download-card reveal group relative rounded-xl border border-dashed border-zinc-400 bg-zinc-50/60 hover:bg-white transition-all overflow-hidden">
	<div class="flex items-center gap-2 px-3.5 py-2.5 border-b border-zinc-200">
		<?php wp_chrome_window_dots( 'grey', 'w-2 h-2' ); ?>

		<?php if ( '' !== $wp_chrome_soon_file ) : ?>
			<span class="ml-2 text-[11px] font-mono text-zinc-500 truncate">
				<?php echo esc_html( $wp_chrome_soon_file ); ?>
			</span>
		<?php endif; ?>
	</div>

	<div class="p-4 flex gap-4 items-start">
		<span class="shrink-0 w-10 h-10 rounded-lg bg-white border border-zinc-300 text-zinc-400 grid place-items-center" aria-hidden="true">…</span>

		<div class="min-w-0 flex-1">
			<?php if ( '' !== $wp_chrome_soon_label ) : ?>
				<p class="text-[11px] tracking-widest uppercase text-zinc-500">
					<?php echo esc_html( $wp_chrome_soon_label ); ?>
				</p>
			<?php endif; ?>

			<h2 class="mt-1 text-sm font-semibold leading-tight">
				<?php echo esc_html( $wp_chrome_soon_title ); ?>
			</h2>

			<?php if ( '' !== $wp_chrome_soon_prose ) : ?>
				<p class="mt-1 text-xs text-zinc-500 leading-relaxed">
					<?php echo esc_html( $wp_chrome_soon_prose ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</article>
