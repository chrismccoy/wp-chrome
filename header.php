<?php
/**
 * Document header
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_cta_label = wp_chrome_mod( 'wp_chrome_header_cta_label' );
$wp_chrome_cta_url   = wp_chrome_mod( 'wp_chrome_header_cta_url' );

if ( '' === $wp_chrome_cta_url ) {
	$wp_chrome_cta_url = home_url( '/' );
}

$wp_chrome_has_menu = has_nav_menu( 'primary' );

$wp_chrome_menu = '';

if ( $wp_chrome_has_menu ) {
	add_filter( 'nav_menu_item_id', '__return_empty_string' );

	$wp_chrome_menu = (string) wp_nav_menu(
		[
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'wp-chrome-menu',
			'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			'depth'          => 1,
			'fallback_cb'    => false,
			'echo'           => false,
		]
	);

	remove_filter( 'nav_menu_item_id', '__return_empty_string' );
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-white text-zinc-900 antialiased' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'wp-chrome' ); ?></a>

<header class="fixed top-0 inset-x-0 z-nav border-b border-zinc-200 bg-white/85 backdrop-blur">
	<div class="max-w-content mx-auto px-6 h-16 flex items-center justify-between gap-4">
		<?php wp_chrome_site_mark(); ?>

		<?php if ( '' !== $wp_chrome_menu ) : ?>
			<nav class="hidden md:block nav-menu-desktop" aria-label="<?php echo esc_attr__( 'Primary', 'wp-chrome' ); ?>">
				<?php echo $wp_chrome_menu; ?>
			</nav>
		<?php endif; ?>

		<div class="flex items-center gap-2">
			<?php if ( '' !== $wp_chrome_menu ) : ?>
				<button
					type="button"
					class="md:hidden grid place-items-center w-11 h-11 -mr-1 rounded-lg border border-zinc-300 bg-white text-zinc-700 transition-colors hover:border-zinc-400"
					data-wp-chrome-nav-toggle
					aria-expanded="false"
					aria-controls="wp-chrome-nav-panel"
				>
					<span class="sr-only"><?php esc_html_e( 'Menu', 'wp-chrome' ); ?></span>
					<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false">
						<path d="M4 7h16M4 12h16M4 17h16" data-wp-chrome-nav-open-icon></path>
						<path d="M6 6l12 12M18 6L6 18" data-wp-chrome-nav-close-icon hidden></path>
					</svg>
				</button>
			<?php endif; ?>

			<a
				href="<?php echo esc_url( $wp_chrome_cta_url ); ?>"
				class="px-4 py-2 text-sm font-semibold text-white bg-brand rounded-lg hover:bg-brand-dark shadow-sm transition-colors"
			>
				<?php echo esc_html( $wp_chrome_cta_label ); ?>
			</a>
		</div>
	</div>

	<?php if ( '' !== $wp_chrome_menu ) : ?>
		<div id="wp-chrome-nav-panel" class="nav-panel" data-open="false" data-wp-chrome-nav-panel>
			<div>
				<nav class="max-w-content mx-auto px-6 py-4 nav-menu-mobile" aria-label="<?php echo esc_attr__( 'Primary, mobile', 'wp-chrome' ); ?>">
					<?php echo $wp_chrome_menu; ?>
				</nav>
			</div>
		</div>
	<?php endif; ?>
</header>
