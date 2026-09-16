<?php
/**
 * Site footer
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="border-t border-zinc-200 bg-white">
	<div class="max-w-content mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4">
		<p class="text-xs text-zinc-500">
			<?php
			printf(
				esc_html__( '© %1$s %2$s', 'wp-chrome' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name', 'display' ) )
			);
			?>
		</p>

		<p class="text-xs text-zinc-500">
			<?php
			$wp_chrome_count = wp_chrome_published_count();

			printf(
				esc_html( _n( '%d window open', '%d windows open', $wp_chrome_count, 'wp-chrome' ) ),
				absint( $wp_chrome_count )
			);
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
