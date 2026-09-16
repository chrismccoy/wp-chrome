<?php
/**
 * Template Name: Downloads
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wp_chrome_page_content = trim( (string) get_post_field( 'post_content', get_queried_object_id() ) );

if ( '' !== $wp_chrome_page_content ) {
	$wp_chrome_page_content = apply_filters( 'the_content', $wp_chrome_page_content );
}

$wp_chrome_query = new WP_Query( wp_chrome_downloads_query_args() );
$wp_chrome_limit = wp_chrome_downloads_limit();

$wp_chrome_truncated = ( $wp_chrome_query->post_count > $wp_chrome_limit );
$wp_chrome_posts     = array_slice( $wp_chrome_query->posts, 0, $wp_chrome_limit );
$wp_chrome_total     = count( $wp_chrome_posts );

$wp_chrome_categories = wp_chrome_download_categories( $wp_chrome_posts );

if ( ! empty( $wp_chrome_posts ) ) {
	$wp_chrome_attachment_ids = [];

	foreach ( $wp_chrome_posts as $wp_chrome_post ) {
		$wp_chrome_file = absint( get_post_meta( $wp_chrome_post->ID, '_wp_chrome_download_file', true ) );

		if ( $wp_chrome_file > 0 ) {
			$wp_chrome_attachment_ids[] = $wp_chrome_file;
		}
	}

	if ( ! empty( $wp_chrome_attachment_ids ) ) {
		wp_chrome_prime_attachments( $wp_chrome_attachment_ids );
	}
}
?>

<section class="relative overflow-hidden bg-gradient-to-b from-indigo-50 via-white to-white pt-28 pb-10">
	<div class="absolute inset-0 -z-10 bg-chrome-grid-masked" aria-hidden="true"></div>

	<div class="max-w-content mx-auto px-6">
		<div class="reveal is-visible max-w-2xl">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-xs font-medium text-zinc-500 hover:text-brand transition-colors">
				<?php esc_html_e( '← Back to work', 'wp-chrome' ); ?>
			</a>

			<?php
			$wp_chrome_heading = wp_chrome_mod( 'wp_chrome_downloads_heading' );

			if ( '' === $wp_chrome_heading ) {
				$wp_chrome_heading = get_the_title();
			}
			?>
			<h1 class="mt-5 text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05]">
				<?php echo esc_html( $wp_chrome_heading ); ?>
			</h1>

			<?php $wp_chrome_prose = wp_chrome_mod( 'wp_chrome_downloads_prose' ); ?>

			<?php if ( '' !== $wp_chrome_prose ) : ?>
				<p class="mt-4 text-lg text-zinc-600 leading-relaxed"><?php echo esc_html( $wp_chrome_prose ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $wp_chrome_categories ) ) : ?>
			<div class="mt-8 flex flex-wrap items-center gap-2" role="group" aria-label="<?php echo esc_attr__( 'Filter downloads by category', 'wp-chrome' ); ?>">
				<button type="button" class="filter-btn" data-wp-chrome-filter="all" aria-pressed="true">
					<?php esc_html_e( 'All', 'wp-chrome' ); ?>
				</button>

				<?php foreach ( $wp_chrome_categories as $wp_chrome_term ) : ?>
					<button
						type="button"
						class="filter-btn"
						data-wp-chrome-filter="<?php echo esc_attr( $wp_chrome_term->slug ); ?>"
						aria-pressed="false"
					>
						<?php echo esc_html( $wp_chrome_term->name ); ?>
					</button>
				<?php endforeach; ?>

				<span class="ml-3 text-xs text-zinc-500" data-wp-chrome-filter-count>
					<?php
					printf(
						esc_html__( 'Showing %d', 'wp-chrome' ),
						absint( $wp_chrome_total )
					);
					?>
				</span>
			</div>
		<?php endif; ?>
	</div>
</section>

<main id="primary" class="max-w-content mx-auto px-6 pb-16">
	<?php if ( ! empty( $wp_chrome_posts ) ) : ?>

		<div
			class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 reveal-stagger"
			data-wp-chrome-filter-grid
			aria-live="polite"
		>
			<?php
			global $post;

			foreach ( $wp_chrome_posts as $post ) {
				setup_postdata( $post );

				get_template_part( 'template-parts/download-card' );
			}

			wp_reset_postdata();

			get_template_part( 'template-parts/download-soon' );
			?>
		</div>

		<div class="mt-14 flex flex-wrap items-center justify-between gap-4 border-t border-zinc-200 pt-8">
			<p class="text-xs text-zinc-500">
				<?php
				printf(
					esc_html( _n( '%d file', '%d files', $wp_chrome_total, 'wp-chrome' ) ),
					absint( $wp_chrome_total )
				);

				if ( $wp_chrome_truncated ) {
					echo ' ';
					printf(
						esc_html__( '— the most recent %d. Older files stay on their project pages.', 'wp-chrome' ),
						absint( $wp_chrome_limit )
					);
				}
				?>
			</p>

			<p class="text-xs text-zinc-500" data-wp-chrome-filter-label>
				<?php esc_html_e( 'Showing every category', 'wp-chrome' ); ?>
			</p>
		</div>

	<?php else : ?>

		<?php
		get_template_part(
			'template-parts/content-none',
			null,
			[
				'heading' => __( 'No files yet.', 'wp-chrome' ),
				'prose'   => __( 'Downloads appear here once a project has a file attached and its download switch turned on.', 'wp-chrome' ),
			]
		);
		?>

	<?php endif; ?>

	<?php
	wp_reset_postdata();

	if ( '' !== $wp_chrome_page_content ) :
		?>
		<div class="mt-12 entry-content max-w-2xl">
			<?php echo $wp_chrome_page_content; ?>
		</div>
		<?php
	endif;
	?>
</main>

<?php
get_footer();
