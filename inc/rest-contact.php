<?php
/**
 * REST endpoint for the contact form.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the contact route.
 */
function wp_chrome_register_contact_route() {
	register_rest_route(
		'wp-chrome/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'wp_chrome_handle_contact',
			'permission_callback' => '__return_true',
			'args'                => [
				'name'      => [
					'required' => true,
					'type'     => 'string',
				],
				'email'     => [
					'required' => true,
					'type'     => 'string',
				],
				'message'   => [
					'required' => true,
					'type'     => 'string',
				],
				'budget'    => [
					'required' => false,
					'type'     => 'string',
				],
				'website'   => [
					'required' => false,
					'type'     => 'string',
				],
				'elapsed'   => [
					'required' => false,
					'type'     => 'integer',
				],
			],
		]
	);
}

/**
 * How many messages one address may send per hour.
 */
function wp_chrome_contact_rate_limit() {
	/**
	 * Filter the hourly submission ceiling per client.
	 */
	return (int) apply_filters( 'wp_chrome_contact_rate_limit', 5 );
}

/**
 * Build the transient key that counts one client's submissions.
 */
function wp_chrome_contact_rate_key() {
	return 'wp_chrome_ct_' . md5( wp_chrome_contact_client_ip() );
}

/**
 * Work out which address identifies the client.
 */
function wp_chrome_contact_client_ip() {
	$address = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';

	/**
	 * Filter the $_SERVER key holding the real client address.
	 */
	$header = (string) apply_filters( 'wp_chrome_contact_proxy_header', '' );

	if ( '' !== $header && ! empty( $_SERVER[ $header ] ) ) {
		$hops      = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) );
		$candidate = trim( (string) reset( $hops ) );

		if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
			$address = $candidate;
		}
	}

	if ( '' === $address ) {
		$address = 'unknown';
	}

	/**
	 * Filter the resolved client address.
	 */
	return (string) apply_filters( 'wp_chrome_contact_client_ip', $address );
}

/**
 * Validate a submission and email it to the site.
 */
function wp_chrome_handle_contact( WP_REST_Request $request ) {
	$success_message = wp_chrome_mod( 'wp_chrome_contact_success' );

	$rate_key = wp_chrome_contact_rate_key();
	$sent     = absint( get_transient( $rate_key ) );

	if ( $sent >= wp_chrome_contact_rate_limit() ) {
		return wp_chrome_contact_response(
			false,
			__( 'Too many messages from this connection. Try again in an hour.', 'wp-chrome' ),
			[],
			429
		);
	}

	$honeypot = sanitize_text_field( (string) $request->get_param( 'website' ) );

	if ( '' !== $honeypot ) {
		return wp_chrome_contact_response( true, $success_message );
	}

	$elapsed = absint( $request->get_param( 'elapsed' ) );

	if ( $elapsed > 0 && $elapsed < 3 ) {
		return wp_chrome_contact_response( true, $success_message );
	}

	$name    = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$email   = sanitize_email( (string) $request->get_param( 'email' ) );
	$message = sanitize_textarea_field( (string) $request->get_param( 'message' ) );
	$budget  = sanitize_key( (string) $request->get_param( 'budget' ) );

	$errors = [];

	if ( '' === $name ) {
		$errors['name'] = __( 'Enter your name.', 'wp-chrome' );
	}

	if ( ! is_email( $email ) ) {
		$errors['email'] = __( 'Enter a valid email address.', 'wp-chrome' );
	}

	if ( '' === $message ) {
		$errors['message'] = __( 'Write a message before sending.', 'wp-chrome' );
	}

	$budget_options = wp_chrome_budget_options();
	$budget_label   = '';

	if ( ! empty( $budget_options ) && '' !== $budget ) {
		if ( ! array_key_exists( $budget, $budget_options ) ) {
			$errors['budget'] = __( 'Choose one of the listed options.', 'wp-chrome' );
		} else {
			$budget_label = $budget_options[ $budget ];
		}
	}

	if ( ! empty( $errors ) ) {
		return wp_chrome_contact_response(
			false,
			__( 'Some details need fixing before this can send.', 'wp-chrome' ),
			$errors,
			422
		);
	}

	$recipient = sanitize_email( wp_chrome_mod( 'wp_chrome_contact_recipient' ) );

	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) get_option( 'admin_email' ) );
	}

	if ( ! is_email( $recipient ) ) {
		return wp_chrome_contact_response(
			false,
			__( 'This site has no contact address set, so the message could not be sent.', 'wp-chrome' ),
			[],
			500
		);
	}

	$subject = sprintf(
		__( 'New message from %1$s via %2$s', 'wp-chrome' ),
		$name,
		get_bloginfo( 'name', 'display' )
	);

	$body_lines = [
		sprintf(
			__( 'Name: %s', 'wp-chrome' ),
			$name
		),
		sprintf(
			__( 'Email: %s', 'wp-chrome' ),
			$email
		),
	];

	if ( '' !== $budget_label ) {
		$body_lines[] = sprintf(
			__( 'Budget: %s', 'wp-chrome' ),
			$budget_label
		);
	}

	$body_lines[] = '';
	$body_lines[] = $message;

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %1$s <%2$s>', $name, $email ),
	];

	set_transient( $rate_key, $sent + 1, HOUR_IN_SECONDS );

	add_action( 'phpmailer_init', 'wp_chrome_contact_mail_timeout' );

	$mailed = wp_mail( $recipient, $subject, implode( "\n", $body_lines ), $headers );

	remove_action( 'phpmailer_init', 'wp_chrome_contact_mail_timeout' );

	if ( ! $mailed ) {
		return wp_chrome_contact_response(
			false,
			__( 'The message could not be sent just now. Try again shortly.', 'wp-chrome' ),
			[],
			500
		);
	}

	return wp_chrome_contact_response( true, $success_message );
}

/**
 * Cap the SMTP timeout for a contact-form send.
 */
function wp_chrome_contact_mail_timeout( $phpmailer ) {
	/**
	 * Filter the SMTP timeout, in seconds, for contact-form mail.
	 */
	$seconds = (int) apply_filters( 'wp_chrome_contact_mail_timeout', 10 );

	if ( $seconds > 0 && isset( $phpmailer->Timeout ) ) {
		$phpmailer->Timeout = $seconds;
	}
}

/**
 * Shape a consistent JSON response for the contact endpoint.
 */
function wp_chrome_contact_response( $ok, $message, $errors = [], $status = 200 ) {
	return new WP_REST_Response(
		[
			'ok'      => (bool) $ok,
			'message' => (string) $message,
			'errors'  => (array) $errors,
		],
		absint( $status )
	);
}
