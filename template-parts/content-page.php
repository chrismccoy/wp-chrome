<?php
/**
 * Static page body.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_eyebrow = (string) wp_chrome_meta( '_wp_chrome_page_eyebrow' );
$wp_chrome_heading = (string) wp_chrome_meta( '_wp_chrome_page_heading' );
$wp_chrome_status  = (string) wp_chrome_meta( '_wp_chrome_page_status' );
$wp_chrome_cards   = '1' === (string) wp_chrome_meta( '_wp_chrome_page_info_cards' );
?>

<?php
get_template_part(
	'template-parts/hero',
	null,
	[
		'pill'    => (string) wp_chrome_meta( '_wp_chrome_page_pill' ),
		'heading' => get_the_title(),
		'accent'  => (string) wp_chrome_meta( '_wp_chrome_page_title_accent' ),
		'prose'   => (string) wp_chrome_meta( '_wp_chrome_page_lead' ),
		'padding' => 'pt-28 pb-14',
	]
);
?>

<section class="max-w-content mx-auto px-6 pb-16">
	<div class="reveal is-visible">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'chrome relative rounded-2xl border border-zinc-300 bg-white shadow-sm overflow-hidden' ); ?>>
			<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
				<?php wp_chrome_window_dots( 'colored' ); ?>

				<span class="ml-3 text-xs text-zinc-500 font-medium truncate">
					<?php echo esc_html( '/' . get_post_field( 'post_name', get_the_ID() ) ); ?>
				</span>

				<?php
				if ( '' !== $wp_chrome_status ) {
					wp_chrome_status_pill( $wp_chrome_status, 'emerald' );
				}
				?>
			</div>

			<div class="p-8 md:p-10 lg:p-12">
				<div class="max-w-2xl">
					<?php if ( '' !== $wp_chrome_eyebrow ) : ?>
						<p class="text-[11px] tracking-widest uppercase text-zinc-500">
							<?php echo esc_html( $wp_chrome_eyebrow ); ?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $wp_chrome_heading ) : ?>
						<h2 class="mt-3 text-2xl md:text-3xl font-bold leading-tight tracking-tight">
							<?php echo esc_html( $wp_chrome_heading ); ?>
						</h2>

						<?php wp_chrome_squiggle( 'mt-4 w-full max-w-[260px]' ); ?>
					<?php endif; ?>

					<div class="entry-content mt-6">
						<?php the_content(); ?>
					</div>

					<?php
					wp_link_pages(
						[
							'before'    => '<nav class="mt-8 flex items-center gap-2 text-sm" aria-label="' . esc_attr__( 'Page sections', 'wp-chrome' ) . '"><span class="text-zinc-500">' . esc_html__( 'Pages:', 'wp-chrome' ) . '</span>',
							'after'     => '</nav>',
							'separator' => ' ',
						]
					);
					?>
				</div>

				<?php
				if ( $wp_chrome_cards ) {
					get_template_part( 'template-parts/page-info-cards' );
				}
				?>
			</div>
		</article>
	</div>
</section>
