<?php
/**
 * Single project: the overview block.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_heading = (string) wp_chrome_meta( '_wp_chrome_overview_heading' );
$wp_chrome_body    = (string) wp_chrome_meta( '_wp_chrome_overview_body' );
$wp_chrome_cards   = wp_chrome_meta( '_wp_chrome_overview_cards', null, [] );

if ( ! is_array( $wp_chrome_cards ) ) {
	$wp_chrome_cards = [];
}

if ( '' === $wp_chrome_heading && '' === $wp_chrome_body && empty( $wp_chrome_cards ) ) {
	return;
}

$wp_chrome_grid_classes = [
	1 => 'sm:grid-cols-1',
	2 => 'sm:grid-cols-2',
	3 => 'sm:grid-cols-3',
];

$wp_chrome_columns = min( 3, max( 1, count( $wp_chrome_cards ) ) );
$wp_chrome_grid    = $wp_chrome_grid_classes[ $wp_chrome_columns ];
?>

<div class="reveal mt-8 rounded-2xl border border-zinc-300 bg-white p-7 md:p-8 shadow-sm">
	<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
		<?php esc_html_e( 'Overview', 'wp-chrome' ); ?>
	</p>

	<?php if ( '' !== $wp_chrome_heading ) : ?>
		<h2 class="mt-3 text-2xl font-bold leading-tight"><?php echo esc_html( $wp_chrome_heading ); ?></h2>
	<?php endif; ?>

	<?php if ( '' !== $wp_chrome_body ) : ?>
		<p class="mt-4 text-[15px] leading-7 text-zinc-600"><?php echo nl2br( esc_html( $wp_chrome_body ) ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $wp_chrome_cards ) ) : ?>
		<div class="mt-6 grid gap-4 <?php echo esc_attr( $wp_chrome_grid ); ?>">
			<?php foreach ( $wp_chrome_cards as $wp_chrome_card ) : ?>
				<?php
				$wp_chrome_card_title = isset( $wp_chrome_card['title'] ) ? (string) $wp_chrome_card['title'] : '';
				$wp_chrome_card_body  = isset( $wp_chrome_card['body'] ) ? (string) $wp_chrome_card['body'] : '';

				if ( '' === $wp_chrome_card_title && '' === $wp_chrome_card_body ) {
					continue;
				}
				?>
				<div class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-4">
					<?php if ( '' !== $wp_chrome_card_title ) : ?>
						<p class="text-xs font-semibold"><?php echo esc_html( $wp_chrome_card_title ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== $wp_chrome_card_body ) : ?>
						<p class="mt-1 text-sm text-zinc-600 leading-relaxed"><?php echo esc_html( $wp_chrome_card_body ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
