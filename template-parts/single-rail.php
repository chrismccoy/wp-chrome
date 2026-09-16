<?php
/**
 * Single project: the sticky rail.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_live_url     = (string) wp_chrome_meta( '_wp_chrome_live_url' );
$wp_chrome_live_label   = (string) wp_chrome_meta( '_wp_chrome_live_label', null, __( 'View live site', 'wp-chrome' ) );
$wp_chrome_repo_url     = (string) wp_chrome_meta( '_wp_chrome_github_url' );
$wp_chrome_repo_meta    = (string) wp_chrome_meta( '_wp_chrome_github_meta' );
$wp_chrome_rail_heading = (string) wp_chrome_meta( '_wp_chrome_rail_heading', null, __( 'Get this project', 'wp-chrome' ) );
$wp_chrome_rail_note    = (string) wp_chrome_meta( '_wp_chrome_rail_note' );

$wp_chrome_download     = wp_chrome_download_data();

$wp_chrome_stack        = wp_chrome_meta( '_wp_chrome_stack', null, [] );
$wp_chrome_features     = wp_chrome_meta( '_wp_chrome_features', null, [] );
$wp_chrome_requirements = wp_chrome_meta( '_wp_chrome_requirements', null, [] );
$wp_chrome_changelog    = wp_chrome_meta( '_wp_chrome_changelog', null, [] );
$wp_chrome_log_url      = (string) wp_chrome_meta( '_wp_chrome_changelog_url' );

$wp_chrome_stack        = is_array( $wp_chrome_stack ) ? $wp_chrome_stack : [];
$wp_chrome_features     = is_array( $wp_chrome_features ) ? $wp_chrome_features : [];
$wp_chrome_requirements = is_array( $wp_chrome_requirements ) ? $wp_chrome_requirements : [];
$wp_chrome_changelog    = is_array( $wp_chrome_changelog ) ? $wp_chrome_changelog : [];

$wp_chrome_has_actions = ( '' !== $wp_chrome_live_url || '' !== $wp_chrome_repo_url || null !== $wp_chrome_download );

if (
	! $wp_chrome_has_actions
	&& empty( $wp_chrome_stack )
	&& empty( $wp_chrome_features )
	&& empty( $wp_chrome_requirements )
	&& empty( $wp_chrome_changelog )
) {
	return;
}
?>

<aside class="lg:sticky lg:top-24 space-y-6" aria-label="<?php echo esc_attr__( 'Project details', 'wp-chrome' ); ?>">

	<?php if ( $wp_chrome_has_actions ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-white shadow-sm p-5">
			<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
				<?php echo esc_html( $wp_chrome_rail_heading ); ?>
			</p>

			<div class="mt-4 grid gap-2.5">
				<?php if ( '' !== $wp_chrome_live_url ) : ?>
					<a
						href="<?php echo esc_url( $wp_chrome_live_url ); ?>"
						class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-colors"
						rel="noopener"
					>
						<?php echo esc_html( $wp_chrome_live_label ); ?>
						<span aria-hidden="true">↗</span>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $wp_chrome_repo_url ) : ?>
					<a
						href="<?php echo esc_url( $wp_chrome_repo_url ); ?>"
						class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg bg-zinc-900 text-white text-sm font-semibold hover:bg-zinc-800 transition-colors"
						rel="noopener"
					>
						<?php esc_html_e( 'Repository', 'wp-chrome' ); ?>
						<?php if ( '' !== $wp_chrome_repo_meta ) : ?>
							<span class="font-mono text-xs"><?php echo esc_html( $wp_chrome_repo_meta ); ?></span>
						<?php endif; ?>
					</a>
				<?php endif; ?>

				<?php if ( null !== $wp_chrome_download ) : ?>
					<a
						href="<?php echo esc_url( $wp_chrome_download['url'] ); ?>"
						class="w-full flex items-center justify-between px-4 py-2.5 rounded-lg border border-zinc-300 bg-white text-sm font-semibold hover:border-zinc-400 transition-colors"
					>
						<?php esc_html_e( 'Download files', 'wp-chrome' ); ?>
						<span aria-hidden="true">↓</span>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( '' !== $wp_chrome_rail_note ) : ?>
				<p class="mt-3 text-[11px] text-zinc-500"><?php echo esc_html( $wp_chrome_rail_note ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $wp_chrome_stack ) ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-zinc-900 text-white overflow-hidden shadow-sm">
			<div class="flex items-center gap-2 px-4 py-3 border-b border-white/10 bg-white/5">
				<span class="w-2.5 h-2.5 rounded-full bg-white/20" aria-hidden="true"></span>
				<span class="w-2.5 h-2.5 rounded-full bg-white/20" aria-hidden="true"></span>
				<span class="w-2.5 h-2.5 rounded-full bg-white/20" aria-hidden="true"></span>
				<span class="ml-3 text-xs text-white/60 font-mono">stack.json</span>
			</div>

			<div class="p-5 space-y-5">
				<?php foreach ( $wp_chrome_stack as $wp_chrome_group ) : ?>
					<?php
					$wp_chrome_group_title = isset( $wp_chrome_group['title'] ) ? (string) $wp_chrome_group['title'] : '';
					$wp_chrome_group_items = wp_chrome_lines( isset( $wp_chrome_group['items'] ) ? $wp_chrome_group['items'] : '' );

					if ( '' === $wp_chrome_group_title && empty( $wp_chrome_group_items ) ) {
						continue;
					}
					?>
					<div>
						<?php if ( '' !== $wp_chrome_group_title ) : ?>
							<p class="text-[11px] tracking-widest uppercase text-white/60 font-semibold">
								<?php echo esc_html( $wp_chrome_group_title ); ?>
							</p>
						<?php endif; ?>

						<?php if ( ! empty( $wp_chrome_group_items ) ) : ?>
							<ul class="mt-2 space-y-1 text-sm text-white/80">
								<?php foreach ( $wp_chrome_group_items as $wp_chrome_item ) : ?>
									<li><?php echo esc_html( $wp_chrome_item ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $wp_chrome_features ) ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-white p-5 shadow-sm">
			<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
				<?php esc_html_e( 'Features', 'wp-chrome' ); ?>
			</p>

			<ul class="mt-4 space-y-3">
				<?php foreach ( $wp_chrome_features as $wp_chrome_index => $wp_chrome_feature ) : ?>
					<?php
					$wp_chrome_icon  = isset( $wp_chrome_feature['icon'] ) ? (string) $wp_chrome_feature['icon'] : '';
					$wp_chrome_title = isset( $wp_chrome_feature['title'] ) ? (string) $wp_chrome_feature['title'] : '';
					$wp_chrome_desc  = isset( $wp_chrome_feature['description'] ) ? (string) $wp_chrome_feature['description'] : '';

					if ( '' === $wp_chrome_title ) {
						continue;
					}

					$wp_chrome_tile = ( 0 === $wp_chrome_index )
						? 'bg-indigo-50 border-indigo-100 text-brand font-bold'
						: 'bg-zinc-50 border-zinc-200 text-zinc-700';
					?>
					<li class="flex gap-3">
						<span class="mt-0.5 shrink-0 w-6 h-6 rounded-lg border grid place-items-center text-[11px] <?php echo esc_attr( $wp_chrome_tile ); ?>" aria-hidden="true">
							<?php echo esc_html( '' !== $wp_chrome_icon ? $wp_chrome_icon : '•' ); ?>
						</span>

						<span class="text-sm">
							<span class="font-medium"><?php echo esc_html( $wp_chrome_title ); ?></span>
							<?php if ( '' !== $wp_chrome_desc ) : ?>
								<br /><span class="text-zinc-600 text-xs leading-relaxed"><?php echo esc_html( $wp_chrome_desc ); ?></span>
							<?php endif; ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $wp_chrome_requirements ) ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-white p-5 shadow-sm">
			<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
				<?php esc_html_e( 'Requirements', 'wp-chrome' ); ?>
			</p>

			<ul class="mt-4 space-y-2.5 text-sm">
				<?php foreach ( $wp_chrome_requirements as $wp_chrome_requirement ) : ?>
					<?php
					$wp_chrome_title = isset( $wp_chrome_requirement['title'] ) ? (string) $wp_chrome_requirement['title'] : '';
					$wp_chrome_met   = ! empty( $wp_chrome_requirement['checked'] );

					if ( '' === $wp_chrome_title ) {
						continue;
					}

					$wp_chrome_mark = $wp_chrome_met
						? 'bg-zinc-900 text-white border-zinc-900'
						: 'bg-white text-zinc-400 border-zinc-300';
					?>
					<li class="flex gap-2">
						<span class="shrink-0 w-4 h-4 mt-0.5 rounded-full border grid place-items-center text-[9px] <?php echo esc_attr( $wp_chrome_mark ); ?>" aria-hidden="true">✓</span>
						<span class="text-zinc-700"><?php echo esc_html( $wp_chrome_title ); ?></span>
						<span class="sr-only">
							<?php
							echo esc_html(
								$wp_chrome_met
									? __( '(met)', 'wp-chrome' )
									: __( '(not met)', 'wp-chrome' )
							);
							?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( null !== $wp_chrome_download ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-white p-5 shadow-sm">
			<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
				<?php esc_html_e( 'Downloads', 'wp-chrome' ); ?>
			</p>

			<a
				href="<?php echo esc_url( $wp_chrome_download['url'] ); ?>"
				class="mt-4 flex items-center gap-3 rounded-xl border border-zinc-300 p-3 transition-colors hover:border-brand/40"
			>
				<span class="shrink-0 w-9 h-9 rounded-lg border grid place-items-center <?php echo esc_attr( $wp_chrome_download['tile'] ); ?>">
					<?php wp_chrome_download_icon( $wp_chrome_download['icon'] ); ?>
				</span>

				<span class="min-w-0 flex-1">
					<span class="block text-sm font-medium truncate"><?php echo esc_html( $wp_chrome_download['title'] ); ?></span>
					<span class="block text-[11px] text-zinc-500 font-mono">
						<?php
						echo esc_html( $wp_chrome_download['label'] );

						if ( '' !== $wp_chrome_download['size'] ) {
							echo esc_html( ' • ' . $wp_chrome_download['size'] );
						}
						?>
					</span>
				</span>

				<span class="shrink-0 text-zinc-400" aria-hidden="true">↓</span>
			</a>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $wp_chrome_changelog ) ) : ?>
		<div class="reveal rounded-2xl border border-zinc-300 bg-white p-5 shadow-sm">
			<p class="text-[11px] tracking-widest uppercase font-semibold text-zinc-500">
				<?php esc_html_e( 'Changelog', 'wp-chrome' ); ?>
			</p>

			<div class="mt-4 space-y-4">
				<?php foreach ( $wp_chrome_changelog as $wp_chrome_release ) : ?>
					<?php
					$wp_chrome_version = isset( $wp_chrome_release['version'] ) ? (string) $wp_chrome_release['version'] : '';
					$wp_chrome_date    = isset( $wp_chrome_release['date'] ) ? (string) $wp_chrome_release['date'] : '';
					$wp_chrome_title   = isset( $wp_chrome_release['title'] ) ? (string) $wp_chrome_release['title'] : '';
					$wp_chrome_desc    = isset( $wp_chrome_release['description'] ) ? (string) $wp_chrome_release['description'] : '';

					if ( '' === $wp_chrome_version && '' === $wp_chrome_title ) {
						continue;
					}
					?>
					<div>
						<?php if ( '' !== $wp_chrome_version || '' !== $wp_chrome_date ) : ?>
							<p class="font-mono text-[11px] text-zinc-500">
								<?php
								echo esc_html( $wp_chrome_version );

								if ( '' !== $wp_chrome_version && '' !== $wp_chrome_date ) {
									echo esc_html( ' • ' );
								}

								echo esc_html( $wp_chrome_date );
								?>
							</p>
						<?php endif; ?>

						<?php if ( '' !== $wp_chrome_title ) : ?>
							<p class="mt-1 text-sm font-medium"><?php echo esc_html( $wp_chrome_title ); ?></p>
						<?php endif; ?>

						<?php if ( '' !== $wp_chrome_desc ) : ?>
							<p class="mt-1 text-xs text-zinc-600"><?php echo esc_html( $wp_chrome_desc ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( '' !== $wp_chrome_log_url ) : ?>
				<a href="<?php echo esc_url( $wp_chrome_log_url ); ?>" class="mt-4 inline-block text-xs font-medium text-brand hover:underline">
					<?php esc_html_e( 'Full log →', 'wp-chrome' ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</aside>
