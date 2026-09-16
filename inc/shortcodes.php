<?php
/**
 * Shortcodes.
 *
 * [wp_chrome_gallery] renders attachments as chrome windows
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme's shortcodes.
 */
function wp_chrome_register_shortcodes() {
	add_shortcode( 'wp_chrome_gallery', 'wp_chrome_gallery_shortcode' );
}

/**
 * Render the screenshot gallery.
 *
 * Usage: [wp_chrome_gallery ids="12,13,14" heading="Screenshots"]
 *
 * Layout: repeating every three images: wide, half, half. A trailing
 * single image runs full width; a trailing pair sits side by side.
 */
function wp_chrome_gallery_shortcode( $atts ) {
	$atts = shortcode_atts(
		[
			'ids'     => '',
			'heading' => __( 'Screenshots', 'wp-chrome' ),
			'note'    => '',
		],
		$atts,
		'wp_chrome_gallery'
	);

	$candidates = [];

	foreach ( explode( ',', (string) $atts['ids'] ) as $raw_id ) {
		$id = absint( trim( $raw_id ) );

		if ( $id > 0 ) {
			$candidates[] = $id;
		}
	}

	if ( empty( $candidates ) ) {
		return '';
	}

	wp_chrome_prime_attachments( $candidates );

	$ids = [];

	foreach ( $candidates as $id ) {
		if ( 'attachment' === get_post_type( $id ) ) {
			$ids[] = $id;
		}
	}

	if ( empty( $ids ) ) {
		return '';
	}

	$total = count( $ids );
	$note  = (string) $atts['note'];

	if ( '' === $note ) {
		$note = sprintf(
			_n( '%d screenshot', '%d screenshots', $total, 'wp-chrome' ),
			$total
		);
	}

	ob_start();
	?>
	<div class="mt-8">
		<div class="reveal flex items-end justify-between">
			<h2 class="text-sm font-semibold tracking-widest uppercase text-zinc-500">
				<?php echo esc_html( (string) $atts['heading'] ); ?>
			</h2>
			<span class="text-xs text-zinc-500"><?php echo esc_html( $note ); ?></span>
		</div>

		<div class="mt-4 grid gap-6">
			<?php
			$index = 0;

			while ( $index < $total ) {
				$in_cycle = $index % 3;

				if ( 0 === $in_cycle ) {
					wp_chrome_gallery_window( $ids[ $index ], 'wide' );
					++$index;
					continue;
				}

				$remaining = $total - $index;

				if ( 1 === $remaining ) {
					wp_chrome_gallery_window( $ids[ $index ], 'wide' );
					++$index;
					continue;
				}
				?>
				<div class="grid md:grid-cols-2 gap-6">
					<?php
					wp_chrome_gallery_window( $ids[ $index ], 'half' );
					wp_chrome_gallery_window( $ids[ $index + 1 ], 'half' );
					?>
				</div>
				<?php
				$index += 2;
			}
			?>
		</div>
	</div>
	<?php

	return (string) ob_get_clean();
}

/**
 * Output one screenshot inside a chrome window frame.
 */
function wp_chrome_gallery_window( $attachment_id, $slot ) {
	$attachment_id = absint( $attachment_id );

	if ( $attachment_id < 1 ) {
		return;
	}

	$size     = ( 'half' === $slot ) ? 'wp-chrome-shot-half' : 'wp-chrome-shot-wide';
	$filename = basename( (string) get_attached_file( $attachment_id ) );
	$meta     = wp_get_attachment_metadata( $attachment_id );

	$dimensions = '';

	if ( is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
		$dimensions = sprintf(
			'%1$d×%2$d',
			absint( $meta['width'] ),
			absint( $meta['height'] )
		);
	}

	$caption = wp_get_attachment_caption( $attachment_id );
	?>
	<figure class="chrome reveal rounded-2xl border border-zinc-300 overflow-hidden bg-white shadow-sm">
		<div class="flex items-center gap-2 px-4 py-2.5 border-b border-zinc-200 bg-zinc-50/80">
			<?php wp_chrome_window_dots( 'grey', 'w-2 h-2' ); ?>
			<span class="ml-3 text-[11px] text-zinc-500 truncate">
				<?php
				echo esc_html( '/' . $filename );

				if ( '' !== $dimensions ) {
					echo esc_html( ' • ' . $dimensions );
				}
				?>
			</span>
		</div>

		<?php
		echo wp_get_attachment_image(
			$attachment_id,
			$size,
			false,
			[
				'class'   => 'w-full h-auto block bg-zinc-50',
				'loading' => 'lazy',
				'decoding' => 'async',
			]
		);
		?>

		<?php if ( '' !== $caption ) : ?>
			<figcaption class="px-4 py-2.5 border-t border-zinc-200 bg-zinc-50/80 text-[11px] text-zinc-500">
				<?php echo esc_html( $caption ); ?>
			</figcaption>
		<?php endif; ?>
	</figure>
	<?php
}
