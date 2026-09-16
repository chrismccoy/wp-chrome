<?php
/**
 * Page info cards.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_cards = [
	[
		'title' => wp_chrome_mod( 'wp_chrome_page_whatwedo_title' ),
		'body'  => wp_chrome_mod( 'wp_chrome_page_whatwedo_body' ),
	],
	[
		'title' => wp_chrome_mod( 'wp_chrome_page_contact_title' ),
		'body'  => wp_chrome_mod( 'wp_chrome_page_contact_body' ),
	],
];

$wp_chrome_filled = [];

foreach ( $wp_chrome_cards as $wp_chrome_card ) {
	if ( '' !== $wp_chrome_card['title'] || '' !== $wp_chrome_card['body'] ) {
		$wp_chrome_filled[] = $wp_chrome_card;
	}
}

if ( empty( $wp_chrome_filled ) ) {
	return;
}
?>

<div class="mt-8 grid gap-4 sm:grid-cols-2 max-w-2xl">
	<?php foreach ( $wp_chrome_filled as $wp_chrome_card ) : ?>
		<div class="rounded-xl border border-zinc-300 bg-zinc-50/60 p-4">
			<?php if ( '' !== $wp_chrome_card['title'] ) : ?>
				<p class="text-xs font-semibold tracking-widest uppercase text-zinc-500">
					<?php echo esc_html( $wp_chrome_card['title'] ); ?>
				</p>
			<?php endif; ?>

			<?php if ( '' !== $wp_chrome_card['body'] ) : ?>
				<p class="mt-2 text-sm text-zinc-700 leading-relaxed">
					<?php echo esc_html( $wp_chrome_card['body'] ); ?>
				</p>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
