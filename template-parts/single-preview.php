<?php
/**
 * Single project: the preview window.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_label = (string) wp_chrome_meta( '_wp_chrome_preview_label' );
$wp_chrome_text  = (string) wp_chrome_meta( '_wp_chrome_preview_text' );
$wp_chrome_live  = (string) wp_chrome_meta( '_wp_chrome_live_url' );

if ( '' === $wp_chrome_label ) {
	$wp_chrome_label = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
}

if ( '' === $wp_chrome_text ) {
	$wp_chrome_text = get_the_title();
}
?>

<div class="reveal is-visible rounded-2xl border border-zinc-300 bg-white shadow-sm overflow-hidden">
	<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( 'colored' ); ?>

		<span class="ml-3 text-xs text-zinc-500 truncate"><?php echo esc_html( $wp_chrome_label ); ?></span>

		<?php
		if ( '' !== $wp_chrome_live ) {
			wp_chrome_status_pill( __( 'online', 'wp-chrome' ), 'emerald' );
		}
		?>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="aspect-preview bg-zinc-50 overflow-hidden">
			<?php
			the_post_thumbnail(
				'wp-chrome-preview',
				[
					'class'         => 'w-full h-full object-cover',
					'fetchpriority' => 'high',
					'decoding'      => 'async',
				]
			);
			?>
		</div>
	<?php else : ?>
		<div class="aspect-preview bg-chrome-grid-inner-lg grid place-items-center p-8">
			<div class="text-center">
				<p class="text-3xl md:text-4xl font-bold tracking-tight uppercase">
					<?php echo esc_html( $wp_chrome_text ); ?>
				</p>

				<?php wp_chrome_squiggle( 'mt-4 mx-auto w-full max-w-[320px]', 'load' ); ?>
			</div>
		</div>
	<?php endif; ?>
</div>
