<?php
/**
 * Search form.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_field_id = wp_unique_id( 'wp-chrome-search-' );
?>

<form role="search" method="get" class="mt-6 max-w-xl" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $wp_chrome_field_id ); ?>" class="block text-xs font-semibold tracking-widest uppercase text-zinc-500">
		<?php esc_html_e( 'Search projects', 'wp-chrome' ); ?>
	</label>

	<div class="mt-2 flex items-center gap-2 rounded-lg border border-zinc-300 bg-white p-1.5 focus-within:border-brand focus-within:shadow-focus-brand transition-shadow">
		<input
			type="search"
			id="<?php echo esc_attr( $wp_chrome_field_id ); ?>"
			class="flex-1 min-w-0 bg-transparent px-3 py-2 text-sm text-zinc-900 outline-none placeholder:text-zinc-500"
			placeholder="<?php echo esc_attr__( 'Type a keyword…', 'wp-chrome' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			name="s"
		/>
		<button
			type="submit"
			class="shrink-0 px-4 py-2 rounded-md bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-colors"
		>
			<?php esc_html_e( 'Search', 'wp-chrome' ); ?>
		</button>
	</div>
</form>
