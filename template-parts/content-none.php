<?php
/**
 * Empty state.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'heading' => __( 'No windows open yet.', 'wp-chrome' ),
		'prose'   => __( 'Published projects appear here as browser windows, newest first.', 'wp-chrome' ),
	]
);
?>

<div class="chrome reveal is-visible max-w-xl mx-auto rounded-2xl border border-dashed border-zinc-400 bg-zinc-50/60 overflow-hidden">
	<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( 'grey' ); ?>
		<span class="ml-3 text-xs text-zinc-500"><?php esc_html_e( '/empty', 'wp-chrome' ); ?></span>
	</div>

	<div class="p-7 min-h-[220px] flex flex-col items-start justify-center">
		<h2 class="text-[22px] font-semibold leading-tight"><?php echo esc_html( $args['heading'] ); ?></h2>

		<?php wp_chrome_squiggle( 'mt-3 w-40' ); ?>

		<p class="mt-4 text-sm text-zinc-600 leading-relaxed"><?php echo esc_html( $args['prose'] ); ?></p>

		<a
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			class="mt-6 px-5 py-2.5 rounded-lg bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-colors"
		>
			<?php esc_html_e( 'Browse work', 'wp-chrome' ); ?>
		</a>
	</div>
</div>
