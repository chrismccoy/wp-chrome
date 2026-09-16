<?php
/**
 * Not found.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_chrome_cards = [];

for ( $wp_chrome_n = 1; $wp_chrome_n <= 3; $wp_chrome_n++ ) {
	$wp_chrome_cards[] = [
		'label' => wp_chrome_mod( 'wp_chrome_404_card' . $wp_chrome_n . '_label' ),
		'title' => wp_chrome_mod( 'wp_chrome_404_card' . $wp_chrome_n . '_title' ),
		'prose' => wp_chrome_mod( 'wp_chrome_404_card' . $wp_chrome_n . '_prose' ),
	];
}

$wp_chrome_status  = wp_chrome_mod( 'wp_chrome_404_status_text' );
$wp_chrome_bar     = wp_chrome_mod( 'wp_chrome_404_statusbar_left' );
$wp_chrome_address = wp_chrome_mod( 'wp_chrome_404_address' );
$wp_chrome_host    = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
?>

<main id="primary" class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-white">
	<div class="absolute inset-0 -z-10 bg-chrome-grid-masked" aria-hidden="true"></div>

	<div class="max-w-content mx-auto px-6 pt-28 pb-20">
		<div class="reveal is-visible">
			<div class="relative max-w-4xl mx-auto">
				<div
					class="absolute -inset-6 bg-gradient-to-tr from-indigo-200/50 via-violet-200/30 to-transparent rounded-[2rem] blur-2xl"
					aria-hidden="true"
				></div>

				<div class="relative rounded-2xl border border-zinc-300 bg-white shadow-xl shadow-zinc-900/10 overflow-hidden">

					<div class="flex items-center gap-2 px-5 py-3.5 border-b border-zinc-200 bg-zinc-50/80">
						<?php wp_chrome_window_dots( 'colored', 'w-3 h-3' ); ?>

						<div class="ml-4 flex items-center gap-2 flex-1 max-w-md">
							<div class="flex-1 flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-zinc-300 text-xs text-zinc-500">
								<span aria-hidden="true">↺</span>
								<span class="truncate"><?php echo esc_html( $wp_chrome_host . '/' . ltrim( $wp_chrome_address, '/' ) ); ?></span>
							</div>
						</div>

						<?php wp_chrome_status_pill( __( 'not found', 'wp-chrome' ), 'rose' ); ?>
					</div>

					<div class="min-h-[520px] bg-chrome-grid-inner-lg p-10 md:p-16 flex flex-col">
						<div class="flex-1">
							<div class="flex flex-wrap items-start justify-between gap-6">
								<div>
									<p class="text-[12px] tracking-widest uppercase font-semibold text-zinc-500">
										<?php esc_html_e( 'Error • 404', 'wp-chrome' ); ?>
									</p>

									<h1 class="mt-3 text-6xl md:text-8xl font-extrabold tracking-[-0.04em] leading-[0.85]">404</h1>

									<?php wp_chrome_squiggle( 'mt-6 w-full max-w-[340px]', 'load' ); ?>
								</div>

								<?php
								$wp_chrome_code_title = wp_chrome_mod( 'wp_chrome_404_code_title' );
								$wp_chrome_code_prose = wp_chrome_mod( 'wp_chrome_404_code_prose' );

								if ( '' !== $wp_chrome_code_title || '' !== $wp_chrome_code_prose ) :
									?>
									<div class="rounded-xl border border-zinc-300 bg-white px-4 py-3 text-xs font-mono text-zinc-500 shadow-sm max-w-[240px]">
										<?php if ( '' !== $wp_chrome_code_title ) : ?>
											<p class="text-zinc-900 font-semibold"><?php echo esc_html( $wp_chrome_code_title ); ?></p>
										<?php endif; ?>

										<?php if ( '' !== $wp_chrome_code_prose ) : ?>
											<p class="mt-1 leading-relaxed"><?php echo esc_html( $wp_chrome_code_prose ); ?></p>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>

							<div class="mt-12 max-w-xl">
								<h2 class="text-xl md:text-2xl font-semibold leading-snug">
									<?php echo esc_html( wp_chrome_mod( 'wp_chrome_404_heading' ) ); ?>
								</h2>

								<?php $wp_chrome_prose = wp_chrome_mod( 'wp_chrome_404_prose' ); ?>

								<?php if ( '' !== $wp_chrome_prose ) : ?>
									<p class="mt-3 text-zinc-600 leading-relaxed"><?php echo esc_html( $wp_chrome_prose ); ?></p>
								<?php endif; ?>
							</div>

							<div class="mt-10 grid sm:grid-cols-3 gap-3 max-w-2xl">
								<?php foreach ( $wp_chrome_cards as $wp_chrome_i => $wp_chrome_card ) : ?>
									<?php if ( '' === $wp_chrome_card['label'] && '' === $wp_chrome_card['title'] ) : ?>
										<?php continue; ?>
									<?php endif; ?>

									<div class="rounded-xl border border-zinc-300 p-4 <?php echo 2 === $wp_chrome_i ? 'bg-white border-dashed' : 'bg-zinc-50/70'; ?>">
										<?php if ( '' !== $wp_chrome_card['label'] ) : ?>
											<p class="text-[11px] uppercase tracking-widest font-semibold text-zinc-500">
												<?php echo esc_html( $wp_chrome_card['label'] ); ?>
											</p>
										<?php endif; ?>

										<?php if ( '' !== $wp_chrome_card['title'] ) : ?>
											<p class="mt-1 text-sm font-medium <?php echo 2 === $wp_chrome_i ? 'font-mono' : ''; ?>">
												<?php echo esc_html( $wp_chrome_card['title'] ); ?>
											</p>
										<?php endif; ?>

										<?php if ( '' !== $wp_chrome_card['prose'] ) : ?>
											<p class="mt-1 text-xs text-zinc-500"><?php echo esc_html( $wp_chrome_card['prose'] ); ?></p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>

							<div class="mt-10 max-w-xl">
								<?php get_search_form(); ?>
							</div>
						</div>

						<div class="mt-12 flex flex-wrap gap-3 pt-8 border-t border-zinc-200">
							<a
								href="<?php echo esc_url( home_url( '/' ) ); ?>"
								class="px-6 py-3 rounded-lg bg-brand text-white text-sm font-semibold hover:bg-brand-dark shadow-sm transition-colors"
							>
								<?php esc_html_e( '← Back to work', 'wp-chrome' ); ?>
							</a>

							<?php
							$wp_chrome_posts_page = absint( get_option( 'page_for_posts' ) );

							if ( $wp_chrome_posts_page > 0 ) :
								?>
								<a
									href="<?php echo esc_url( get_permalink( $wp_chrome_posts_page ) ); ?>"
									class="px-6 py-3 rounded-lg bg-white border border-zinc-300 text-sm font-semibold hover:border-zinc-400 hover:bg-zinc-50 transition-colors"
								>
									<?php esc_html_e( 'Browse archive', 'wp-chrome' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>

					<div class="flex items-center justify-between px-5 py-2.5 border-t border-zinc-200 bg-zinc-50/80 text-[11px] text-zinc-500">
						<span>
							<?php
							printf(
								esc_html__( '%1$d windows available • %2$s', 'wp-chrome' ),
								absint( wp_chrome_published_count() ),
								esc_html( $wp_chrome_bar )
							);
							?>
						</span>

						<?php if ( '' !== $wp_chrome_status ) : ?>
							<span class="hidden sm:inline-flex items-center gap-1.5">
								<span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
								<?php echo esc_html( $wp_chrome_status ); ?>
							</span>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
