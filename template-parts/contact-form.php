<?php
/**
 * Contact form.
 */

defined( 'ABSPATH' ) || exit;

$wp_chrome_budget   = wp_chrome_budget_options();
$wp_chrome_footnote = wp_chrome_mod( 'wp_chrome_contact_footnote' );
$wp_chrome_prefix   = wp_unique_id( 'wp-chrome-contact-' );
?>

<div class="rounded-2xl border border-zinc-300 bg-white shadow-sm overflow-hidden">
	<div class="flex items-center gap-2 px-4 py-3 border-b border-zinc-200 bg-zinc-50/80">
		<?php wp_chrome_window_dots( 'colored' ); ?>
		<span class="ml-3 text-xs text-zinc-500"><?php esc_html_e( '/contact/new-message', 'wp-chrome' ); ?></span>
	</div>

	<form
		class="p-7 md:p-8 space-y-5"
		method="post"
		action="<?php echo esc_url( rest_url( 'wp-chrome/v1/contact' ) ); ?>"
		data-wp-chrome-contact-form
		novalidate
	>
		<div
			class="hidden rounded-lg border p-4 text-sm"
			data-wp-chrome-contact-status
			role="status"
			aria-live="polite"
		></div>

		<div class="grid sm:grid-cols-2 gap-4">
			<div>
				<label class="block text-xs font-semibold tracking-widest uppercase text-zinc-500" for="<?php echo esc_attr( $wp_chrome_prefix ); ?>-name">
					<?php esc_html_e( 'Name', 'wp-chrome' ); ?>
				</label>
				<input
					type="text"
					class="input mt-2"
					id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-name"
					name="name"
					autocomplete="name"
					required
					aria-required="true"
					aria-describedby="<?php echo esc_attr( $wp_chrome_prefix ); ?>-name-error"
				/>
				<p class="field-error hidden" id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-name-error"></p>
			</div>

			<div>
				<label class="block text-xs font-semibold tracking-widest uppercase text-zinc-500" for="<?php echo esc_attr( $wp_chrome_prefix ); ?>-email">
					<?php esc_html_e( 'Email', 'wp-chrome' ); ?>
				</label>
				<input
					type="email"
					class="input mt-2"
					id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-email"
					name="email"
					autocomplete="email"
					required
					aria-required="true"
					aria-describedby="<?php echo esc_attr( $wp_chrome_prefix ); ?>-email-error"
				/>
				<p class="field-error hidden" id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-email-error"></p>
			</div>
		</div>

		<?php if ( ! empty( $wp_chrome_budget ) ) : ?>
			<div>
				<label class="block text-xs font-semibold tracking-widest uppercase text-zinc-500" for="<?php echo esc_attr( $wp_chrome_prefix ); ?>-budget">
					<?php esc_html_e( 'Budget', 'wp-chrome' ); ?>
				</label>
				<select
					class="input form-select mt-2"
					id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-budget"
					name="budget"
					aria-describedby="<?php echo esc_attr( $wp_chrome_prefix ); ?>-budget-error"
				>
					<option value=""><?php esc_html_e( 'Not sure yet', 'wp-chrome' ); ?></option>
					<?php foreach ( $wp_chrome_budget as $wp_chrome_key => $wp_chrome_label ) : ?>
						<option value="<?php echo esc_attr( $wp_chrome_key ); ?>">
							<?php echo esc_html( $wp_chrome_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<p class="field-error hidden" id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-budget-error"></p>
			</div>
		<?php endif; ?>

		<div>
			<label class="block text-xs font-semibold tracking-widest uppercase text-zinc-500" for="<?php echo esc_attr( $wp_chrome_prefix ); ?>-message">
				<?php esc_html_e( 'Message', 'wp-chrome' ); ?>
			</label>
			<textarea
				class="input mt-2 min-h-[140px]"
				id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-message"
				name="message"
				rows="6"
				required
				aria-required="true"
				aria-describedby="<?php echo esc_attr( $wp_chrome_prefix ); ?>-message-error"
				placeholder="<?php echo esc_attr__( 'What are you building, and when does it need to ship?', 'wp-chrome' ); ?>"
			></textarea>
			<p class="field-error hidden" id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-message-error"></p>
		</div>

		<div class="sr-only" aria-hidden="true">
			<label for="<?php echo esc_attr( $wp_chrome_prefix ); ?>-website">
				<?php esc_html_e( 'Leave this field empty', 'wp-chrome' ); ?>
			</label>
			<input
				type="text"
				id="<?php echo esc_attr( $wp_chrome_prefix ); ?>-website"
				name="website"
				tabindex="-1"
				autocomplete="off"
			/>
		</div>

		<button
			type="submit"
			class="w-full sm:w-auto px-6 py-2.5 rounded-lg bg-brand text-white text-sm font-semibold hover:bg-brand-dark transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
			data-wp-chrome-contact-submit
		>
			<?php esc_html_e( 'Send message', 'wp-chrome' ); ?>
		</button>

		<?php if ( '' !== $wp_chrome_footnote ) : ?>
			<p class="text-[11px] text-zinc-500"><?php echo esc_html( $wp_chrome_footnote ); ?></p>
		<?php endif; ?>
	</form>
</div>
