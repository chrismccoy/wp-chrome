<?php
/**
 * Metabox framework.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers, renders, and saves one metabox.
 */
class WP_Chrome_Metabox {

	/**
	 * Metabox identifier, used as the HTML id and the nonce action seed.
	 */
	protected $id;

	/**
	 * Metabox title shown in the editor.
	 */
	protected $title;

	/**
	 * Post types this metabox appears on.
	 */
	protected $screens;

	/**
	 * Field definitions.
	 */
	protected $fields;

	/**
	 * Editor context: normal, side, or advanced.
	 */
	protected $context;

	/**
	 * Editor priority: high, core, default, or low.
	 */
	protected $priority;

	/**
	 * Optional explanatory line rendered above the fields.
	 */
	protected $description;

	/**
	 * Build a metabox from a configuration array.
	 */
	public function __construct( array $args ) {
		$this->id          = isset( $args['id'] ) ? (string) $args['id'] : '';
		$this->title       = isset( $args['title'] ) ? (string) $args['title'] : '';
		$this->screens     = isset( $args['screens'] ) ? (array) $args['screens'] : [ 'post' ];
		$this->fields      = isset( $args['fields'] ) ? (array) $args['fields'] : [];
		$this->context     = isset( $args['context'] ) ? (string) $args['context'] : 'normal';
		$this->priority    = isset( $args['priority'] ) ? (string) $args['priority'] : 'default';
		$this->description = isset( $args['description'] ) ? (string) $args['description'] : '';
	}

	/**
	 * Register the metabox with the editor.
	 */
	public function register() {
		add_meta_box(
			$this->id,
			$this->title,
			[ $this, 'render' ],
			$this->screens,
			$this->context,
			$this->priority
		);
	}

	/**
	 * Output the metabox body.
	 */
	public function render( $post ) {
		wp_nonce_field( 'wp_chrome_save_' . $this->id, 'wp_chrome_nonce_' . $this->id );

		echo '<div class="wp-chrome-metabox">';

		if ( '' !== $this->description ) {
			echo '<p class="wp-chrome-metabox__intro">' . esc_html( $this->description ) . '</p>';
		}

		foreach ( $this->fields as $field ) {
			if ( empty( $field['id'] ) || empty( $field['type'] ) ) {
				continue;
			}

			$value = get_post_meta( $post->ID, $field['id'], true );

			if ( '' === $value && isset( $field['default'] ) ) {
				$value = $field['default'];
			}

			if ( 'repeater' === $field['type'] ) {
				$this->render_repeater( $field, is_array( $value ) ? $value : [] );
				continue;
			}

			$this->render_row( $field, $value, $field['id'], $field['id'] );
		}

		echo '</div>';
	}

	/**
	 * Output one labelled field row.
	 */
	protected function render_row( $field, $value, $name, $control ) {
		$label = isset( $field['label'] ) ? $field['label'] : '';
		$help  = isset( $field['description'] ) ? $field['description'] : '';

		echo '<div class="wp-chrome-field wp-chrome-field--' . esc_attr( $field['type'] ) . '">';

		if ( '' !== $label ) {
			if ( 'checkbox' === $field['type'] ) {
				printf(
					'<span class="wp-chrome-field__label">%s</span>',
					esc_html( $label )
				);
			} else {
				printf(
					'<label class="wp-chrome-field__label" for="%1$s">%2$s</label>',
					esc_attr( $control ),
					esc_html( $label )
				);
			}
		}

		echo '<div class="wp-chrome-field__control">';

		$this->render_control( $field, $value, $name, $control );

		if ( '' !== $help ) {
			echo '<p class="wp-chrome-field__help">' . esc_html( $help ) . '</p>';
		}

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Output the bare form control for a field.
	 */
	protected function render_control( $field, $value, $name, $control ) {
		$placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';

		switch ( $field['type'] ) {
			case 'textarea':
				printf(
					'<textarea class="widefat" id="%1$s" name="%2$s" rows="%3$d" placeholder="%4$s">%5$s</textarea>',
					esc_attr( $control ),
					esc_attr( $name ),
					isset( $field['rows'] ) ? absint( $field['rows'] ) : 4,
					esc_attr( $placeholder ),
					esc_textarea( (string) $value )
				);
				break;

			case 'select':
				printf(
					'<select class="widefat" id="%1$s" name="%2$s">',
					esc_attr( $control ),
					esc_attr( $name )
				);

				$choices = isset( $field['choices'] ) ? (array) $field['choices'] : [];

				foreach ( $choices as $choice_value => $choice_label ) {
					printf(
						'<option value="%1$s"%2$s>%3$s</option>',
						esc_attr( $choice_value ),
						selected( (string) $value, (string) $choice_value, false ),
						esc_html( $choice_label )
					);
				}

				echo '</select>';
				break;

			case 'checkbox':
				printf(
					'<label class="wp-chrome-field__checkbox"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>',
					esc_attr( $control ),
					esc_attr( $name ),
					checked( '1', (string) $value, false ),
					esc_html( isset( $field['checkbox_label'] ) ? $field['checkbox_label'] : __( 'Enabled', 'wp-chrome' ) )
				);
				break;

			case 'number':
				printf(
					'<input type="number" class="small-text" id="%1$s" name="%2$s" value="%3$s" step="%4$s" min="%5$s">',
					esc_attr( $control ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( isset( $field['step'] ) ? $field['step'] : '1' ),
					esc_attr( isset( $field['min'] ) ? $field['min'] : '0' )
				);
				break;

			case 'file':
				$attachment_id = absint( $value );
				$file_label    = $attachment_id ? basename( (string) get_attached_file( $attachment_id ) ) : '';

				printf(
					'<div class="wp-chrome-file" data-wp-chrome-file>
						<input type="hidden" id="%1$s" name="%2$s" value="%3$d" data-wp-chrome-file-input>
						<span class="wp-chrome-file__name" data-wp-chrome-file-name>%4$s</span>
						<button type="button" class="button" data-wp-chrome-file-select>%5$s</button>
						<button type="button" class="button-link wp-chrome-file__clear" data-wp-chrome-file-clear>%6$s</button>
					</div>',
					esc_attr( $control ),
					esc_attr( $name ),
					$attachment_id,
					esc_html( '' !== $file_label ? $file_label : __( 'No file selected', 'wp-chrome' ) ),
					esc_html__( 'Select file', 'wp-chrome' ),
					esc_html__( 'Clear', 'wp-chrome' )
				);
				break;

			case 'url':
			case 'email':
			case 'text':
			default:
				printf(
					'<input type="%1$s" class="widefat" id="%2$s" name="%3$s" value="%4$s" placeholder="%5$s">',
					esc_attr( 'text' === $field['type'] ? 'text' : $field['type'] ),
					esc_attr( $control ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( $placeholder )
				);
				break;
		}
	}

	/**
	 * Output a sortable repeater group.
	 */
	protected function render_repeater( $field, $rows ) {
		$add_label = isset( $field['add_label'] ) ? $field['add_label'] : __( 'Add row', 'wp-chrome' );

		echo '<div class="wp-chrome-repeater" data-wp-chrome-repeater>';

		printf(
			'<div class="wp-chrome-repeater__header"><span class="wp-chrome-field__label">%1$s</span></div>',
			esc_html( isset( $field['label'] ) ? $field['label'] : '' )
		);

		if ( ! empty( $field['description'] ) ) {
			echo '<p class="wp-chrome-field__help">' . esc_html( $field['description'] ) . '</p>';
		}

		echo '<div class="wp-chrome-repeater__rows" data-wp-chrome-repeater-rows>';

		$index = 0;

		foreach ( $rows as $row ) {
			$this->render_repeater_row( $field, is_array( $row ) ? $row : [], (string) $index );
			++$index;
		}

		echo '</div>';

		echo '<template data-wp-chrome-repeater-template>';
		$this->render_repeater_row( $field, [], '__INDEX__' );
		echo '</template>';

		printf(
			'<div class="wp-chrome-repeater__footer"><button type="button" class="button button-primary" data-wp-chrome-repeater-add>%1$s</button></div>',
			esc_html( $add_label )
		);

		echo '</div>';
	}

	/**
	 * Output a single repeater row.
	 */
	protected function render_repeater_row( $field, $row, $index ) {
		$sub_fields = isset( $field['fields'] ) ? (array) $field['fields'] : [];

		echo '<div class="wp-chrome-repeater__row" data-wp-chrome-repeater-row draggable="true">';

		printf(
			'<div class="wp-chrome-repeater__handle" data-wp-chrome-repeater-handle tabindex="0" role="button" aria-label="%1$s" title="%1$s"><span aria-hidden="true">⠿</span></div>',
			esc_attr__( 'Reorder row. Press the up or down arrow key to move it.', 'wp-chrome' )
		);

		echo '<div class="wp-chrome-repeater__body">';

		foreach ( $sub_fields as $sub_field ) {
			if ( empty( $sub_field['id'] ) || empty( $sub_field['type'] ) ) {
				continue;
			}

			$sub_value = isset( $row[ $sub_field['id'] ] ) ? $row[ $sub_field['id'] ] : '';

			if ( '' === $sub_value && isset( $sub_field['default'] ) && '__INDEX__' === $index ) {
				$sub_value = $sub_field['default'];
			}

			$name    = $field['id'] . '[' . $index . '][' . $sub_field['id'] . ']';
			$control = $field['id'] . '_' . $index . '_' . $sub_field['id'];

			$this->render_row( $sub_field, $sub_value, $name, $control );
		}

		echo '</div>';

		printf(
			'<button type="button" class="button-link wp-chrome-repeater__remove" data-wp-chrome-repeater-remove aria-label="%1$s" title="%1$s"><span aria-hidden="true">&times;</span></button>',
			esc_attr__( 'Remove row', 'wp-chrome' )
		);

		echo '</div>';
	}

	/**
	 * Validate the request and save every field.
	 */
	public function save( $post_id ) {
		$nonce_key = 'wp_chrome_nonce_' . $this->id;

		if ( ! isset( $_POST[ $nonce_key ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ $nonce_key ] ) );

		if ( ! wp_verify_nonce( $nonce, 'wp_chrome_save_' . $this->id ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( $this->fields as $field ) {
			if ( empty( $field['id'] ) || empty( $field['type'] ) ) {
				continue;
			}

			if ( 'repeater' === $field['type'] ) {
				$this->save_repeater( $post_id, $field );
				continue;
			}

			if ( 'checkbox' === $field['type'] ) {
				if ( isset( $_POST[ $field['id'] ] ) ) {
					update_post_meta( $post_id, $field['id'], '1' );
					continue;
				}

				if ( isset( $field['default'] ) && '' !== $field['default'] ) {
					update_post_meta( $post_id, $field['id'], '0' );
				} else {
					delete_post_meta( $post_id, $field['id'] );
				}

				continue;
			}

			if ( ! isset( $_POST[ $field['id'] ] ) ) {
				delete_post_meta( $post_id, $field['id'] );
				continue;
			}

			$raw   = wp_unslash( $_POST[ $field['id'] ] );
			$clean = $this->sanitize_value( $field, $raw );

			if ( '' === $clean ) {
				delete_post_meta( $post_id, $field['id'] );
				continue;
			}

			update_post_meta( $post_id, $field['id'], $clean );
		}
	}

	/**
	 * Save a repeater group, discarding rows whose every value is empty.
	 */
	protected function save_repeater( $post_id, $field ) {
		if ( ! isset( $_POST[ $field['id'] ] ) || ! is_array( $_POST[ $field['id'] ] ) ) {
			delete_post_meta( $post_id, $field['id'] );
			return;
		}

		$raw_rows   = wp_unslash( $_POST[ $field['id'] ] );
		$sub_fields = isset( $field['fields'] ) ? (array) $field['fields'] : [];
		$clean_rows = [];

		foreach ( $raw_rows as $raw_row ) {
			if ( ! is_array( $raw_row ) ) {
				continue;
			}

			$clean_row = [];
			$has_value = false;

			foreach ( $sub_fields as $sub_field ) {
				if ( empty( $sub_field['id'] ) || empty( $sub_field['type'] ) ) {
					continue;
				}

				if ( 'checkbox' === $sub_field['type'] ) {
					$value = ! empty( $raw_row[ $sub_field['id'] ] ) ? '1' : '0';
					$clean_row[ $sub_field['id'] ] = $value;

					if ( '1' === $value ) {
						$has_value = true;
					}

					continue;
				}

				$value = isset( $raw_row[ $sub_field['id'] ] ) ? $raw_row[ $sub_field['id'] ] : '';
				$value = $this->sanitize_value( $sub_field, $value );

				$clean_row[ $sub_field['id'] ] = $value;

				if ( '' !== $value ) {
					$has_value = true;
				}
			}

			if ( $has_value ) {
				$clean_rows[] = $clean_row;
			}
		}

		if ( empty( $clean_rows ) ) {
			delete_post_meta( $post_id, $field['id'] );
			return;
		}

		update_post_meta( $post_id, $field['id'], $clean_rows );
	}

	/**
	 * Sanitise one submitted value according to its field type.
	 */
	protected function sanitize_value( $field, $raw ) {
		if ( is_array( $raw ) ) {
			return '';
		}

		switch ( $field['type'] ) {
			case 'textarea':
				return sanitize_textarea_field( $raw );

			case 'url':
				return esc_url_raw( $raw );

			case 'email':
				$email = sanitize_email( $raw );
				return is_email( $email ) ? $email : '';

			case 'number':
				return '' === trim( (string) $raw ) ? '' : (string) absint( $raw );

			case 'file':
				$attachment_id = absint( $raw );
				return ( $attachment_id > 0 && 'attachment' === get_post_type( $attachment_id ) )
					? (string) $attachment_id
					: '';

			case 'select':
				$choices = isset( $field['choices'] ) ? (array) $field['choices'] : [];
				$key     = sanitize_text_field( $raw );
				return array_key_exists( $key, $choices ) ? $key : '';

			case 'checkbox':
				return '1' === (string) $raw ? '1' : '0';

			case 'text':
			default:
				return sanitize_text_field( $raw );
		}
	}
}
