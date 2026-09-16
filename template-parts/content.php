<?php
/**
 * Archive card: one post as a browser window.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args,
	[
		'position' => 1,
		'featured' => false,
	]
);

$wp_chrome_underline = '1' === (string) wp_chrome_meta( '_wp_chrome_title_underline', null, '1' );
$wp_chrome_dots      = (string) wp_chrome_meta( '_wp_chrome_dots', null, 'grey' );
$wp_chrome_ring      = '1' === (string) wp_chrome_meta( '_wp_chrome_rich_border' );
$wp_chrome_grid      = '1' === (string) wp_chrome_meta( '_wp_chrome_grid_bg' );

$wp_chrome_classes = 'chrome reveal group relative flex flex-col rounded-2xl border border-zinc-300 bg-white shadow-sm hover:shadow-lg hover:shadow-zinc-900/5 hover:border-brand/40 hover:-translate-y-0.5 transition-all overflow-hidden';

if ( $wp_chrome_ring ) {
	$wp_chrome_classes .= ' ring-2 ring-brand/10';
}

$wp_chrome_has_image = ( wp_chrome_card_thumbnails_enabled() && has_post_thumbnail() );

$wp_chrome_body_classes = $wp_chrome_has_image ? 'p-6' : 'p-7 min-h-[240px] flex flex-col flex-1';

if ( $wp_chrome_grid ) {
	$wp_chrome_body_classes .= ' bg-chrome-grid-inner';
}

$wp_chrome_title_classes = $wp_chrome_has_image
	? 'mt-2 text-[20px] font-semibold leading-tight'
	: 'mt-3 text-[22px] font-semibold leading-tight';

$wp_chrome_tag_classes = $wp_chrome_has_image ? 'mt-3' : 'mt-auto pt-8';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( $wp_chrome_classes ); ?>>
	<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( $wp_chrome_dots ); ?>

		<span class="ml-3 text-xs text-zinc-500 font-medium truncate">
			<?php echo esc_html( '/' . get_post_field( 'post_name', get_the_ID() ) ); ?>
		</span>

		<?php
		if ( $args['featured'] ) {
			wp_chrome_status_pill( __( 'new', 'wp-chrome' ), 'brand' );
		}
		?>
	</div>

	<?php wp_chrome_card_image( 1 === (int) $args['position'], $wp_chrome_has_image ); ?>

	<div class="<?php echo esc_attr( $wp_chrome_body_classes ); ?>">
		<?php wp_chrome_card_eyebrow( $args['position'] ); ?>

		<h2 class="<?php echo esc_attr( $wp_chrome_title_classes ); ?>">
			<?php the_title(); ?>
		</h2>

		<?php
		if ( $wp_chrome_underline ) {
			wp_chrome_squiggle( $wp_chrome_has_image ? 'mt-2 w-full max-w-[180px]' : 'mt-3 w-full max-w-[220px]' );
		}
		?>

		<?php wp_chrome_card_tags( null, $wp_chrome_tag_classes ); ?>
	</div>

	<a
		href="<?php the_permalink(); ?>"
		class="absolute inset-0"
		aria-label="
		<?php
		echo esc_attr(
			sprintf(
				__( 'Open %s', 'wp-chrome' ),
				get_the_title()
			)
		);
		?>
		"
	></a>
</article>
