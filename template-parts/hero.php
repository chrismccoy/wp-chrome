<?php
/**
 * Shared hero.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'pill'       => '',
		'back_label' => '',
		'back_url'   => '',
		'heading'    => '',
		'accent'     => '',
		'prose'      => '',
		'padding'    => 'pt-28 pb-16',
		'chips'      => [],
	]
);

if ( '' === $args['heading'] ) {
	return;
}
?>

<section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-white <?php echo esc_attr( $args['padding'] ); ?>">
	<div class="absolute inset-0 -z-10 bg-chrome-grid-masked" aria-hidden="true"></div>

	<div class="max-w-content mx-auto px-6">
		<div class="reveal is-visible max-w-2xl">
			<?php if ( '' !== $args['back_label'] && '' !== $args['back_url'] ) : ?>
				<a href="<?php echo esc_url( $args['back_url'] ); ?>" class="text-xs font-medium text-zinc-500 hover:text-brand transition-colors">
					<?php echo esc_html( $args['back_label'] ); ?>
				</a>
			<?php endif; ?>

			<?php if ( '' !== $args['pill'] ) : ?>
				<p class="<?php echo '' !== $args['back_label'] ? 'mt-5' : ''; ?>">
					<span class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-zinc-300 bg-white text-zinc-600 text-xs font-medium">
						<?php echo esc_html( $args['pill'] ); ?>
					</span>
				</p>
			<?php endif; ?>

			<h1 class="mt-5 text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05]">
				<?php wp_chrome_accented_title( $args['heading'], $args['accent'] ); ?>
			</h1>

			<?php if ( '' !== $args['prose'] ) : ?>
				<p class="mt-4 text-lg text-zinc-600 leading-relaxed"><?php echo esc_html( $args['prose'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $args['chips'] ) ) : ?>
			<nav class="mt-8 flex flex-wrap items-center gap-2" aria-label="<?php echo esc_attr__( 'Categories', 'wp-chrome' ); ?>">
				<?php foreach ( $args['chips'] as $wp_chrome_chip ) : ?>
					<?php if ( ! $wp_chrome_chip instanceof WP_Term ) : ?>
						<?php continue; ?>
					<?php endif; ?>

					<a
						href="<?php echo esc_url( get_category_link( $wp_chrome_chip->term_id ) ); ?>"
						class="filter-btn"
						<?php echo is_category( $wp_chrome_chip->term_id ) ? 'aria-current="page"' : ''; ?>
					>
						<?php echo esc_html( $wp_chrome_chip->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div>
</section>
