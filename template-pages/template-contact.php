<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_chrome_direct_title = wp_chrome_mod( 'wp_chrome_contact_direct_title' );
$wp_chrome_direct_body  = wp_chrome_mod( 'wp_chrome_contact_direct_body' );
$wp_chrome_direct_note  = wp_chrome_mod( 'wp_chrome_contact_direct_note' );
$wp_chrome_next_title   = wp_chrome_mod( 'wp_chrome_contact_next_title' );
$wp_chrome_next_items   = wp_chrome_lines( wp_chrome_mod( 'wp_chrome_contact_next_items' ) );
?>

<?php
while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/hero',
		null,
		[
			'pill'    => (string) wp_chrome_meta( '_wp_chrome_page_pill' ),
			'heading' => get_the_title(),
			'accent'  => (string) wp_chrome_meta( '_wp_chrome_page_title_accent' ),
			'prose'   => (string) wp_chrome_meta( '_wp_chrome_page_lead' ),
			'padding' => 'pt-28 pb-12',
		]
	);
	?>

	<main id="primary" class="max-w-content mx-auto px-6 pb-16 grid lg:grid-cols-contact gap-6 items-start">
		<div class="reveal is-visible">
			<?php get_template_part( 'template-parts/contact-form' ); ?>
		</div>

		<div class="space-y-6 reveal-stagger">
			<?php if ( '' !== get_the_content() ) : ?>
				<div class="reveal rounded-2xl border border-zinc-300 bg-white p-6 shadow-sm entry-content">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $wp_chrome_direct_title || '' !== $wp_chrome_direct_body ) : ?>
				<div class="reveal rounded-2xl border border-zinc-300 bg-white p-6 shadow-sm">
					<?php if ( '' !== $wp_chrome_direct_title ) : ?>
						<p class="text-xs tracking-widest uppercase text-zinc-500 font-semibold">
							<?php echo esc_html( $wp_chrome_direct_title ); ?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $wp_chrome_direct_body ) : ?>
						<p class="mt-3 text-sm leading-relaxed text-zinc-700">
							<?php echo nl2br( esc_html( $wp_chrome_direct_body ) ); ?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $wp_chrome_direct_note ) : ?>
						<p class="mt-4 text-xs text-zinc-500"><?php echo esc_html( $wp_chrome_direct_note ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $wp_chrome_next_title && ! empty( $wp_chrome_next_items ) ) : ?>
				<div class="reveal rounded-2xl border border-zinc-300 bg-indigo-50/50 p-6">
					<p class="text-xs tracking-widest uppercase text-brand font-semibold">
						<?php echo esc_html( $wp_chrome_next_title ); ?>
					</p>

					<ol class="mt-3 space-y-2 text-sm text-zinc-700 list-decimal list-inside">
						<?php foreach ( $wp_chrome_next_items as $wp_chrome_item ) : ?>
							<li><?php echo esc_html( $wp_chrome_item ); ?></li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>
		</div>
	</main>

	<?php
endwhile;

get_footer();
