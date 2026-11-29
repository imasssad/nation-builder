<?php
/**
 * Edit screens for the custom post types.
 *
 * Deliberately built on core's own meta box API rather than a field plugin,
 * so the theme has no dependency on ACF or similar.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * The field definitions for each post type.
 *
 * @return array<string,array<string,array<string,mixed>>>
 */
function nation_builders_meta_fields() {
	$icon_choices = array();

	foreach ( nation_builders_icons() as $key => $icon ) {
		$icon_choices[ $key ] = $icon['label'];
	}

	$service_choices = array( '' => __( '— none —', 'nation-builders' ) );

	foreach ( nation_builders_get_items( 'nb_service' ) as $service ) {
		$service_choices[ $service->post_title ] = $service->post_title;
	}

	return array(
		'nb_service' => array(
			'_nb_icon'  => array(
				'label'   => __( 'Icon', 'nation-builders' ),
				'type'    => 'select',
				'choices' => $icon_choices,
				'help'    => __( 'The glyph shown above the service name.', 'nation-builders' ),
			),
			'_nb_tag'   => array(
				'label' => __( 'Tag', 'nation-builders' ),
				'type'  => 'text',
				'help'  => __( 'The small label at the foot of the card, e.g. “Residential / Commercial”.', 'nation-builders' ),
			),
			'_nb_items' => array(
				'label' => __( 'Bullet list', 'nation-builders' ),
				'type'  => 'textarea',
				'rows'  => 6,
				'help'  => __( 'One item per line.', 'nation-builders' ),
			),
		),
		'nb_photo'   => array(
			'_nb_section'   => array(
				'label'   => __( 'Section', 'nation-builders' ),
				'type'    => 'select',
				'choices' => array(
					'fieldwork'  => __( 'From the classroom to the jobsite', 'nation-builders' ),
					'technology' => __( 'Technology-enhanced education', 'nation-builders' ),
				),
				'help'    => __( 'Which grid this card appears in.', 'nation-builders' ),
			),
			'_nb_position'  => array(
				'label' => __( 'Image focal point', 'nation-builders' ),
				'type'  => 'text',
				'help'  => __( 'A CSS object-position value such as “center 60%”. Leave empty to centre the crop.', 'nation-builders' ),
			),
			'_nb_service'   => array(
				'label'   => __( 'Preselected service', 'nation-builders' ),
				'type'    => 'select',
				'choices' => $service_choices,
				'help'    => __( 'The service chosen in the quote form when this card’s Request Quote button is used.', 'nation-builders' ),
			),
			'_nb_photo_key' => array(
				'label' => __( 'Source photo reference', 'nation-builders' ),
				'type'  => 'text',
				'help'  => __( 'The original file reference from the design. Used for tracing only; safe to leave as is.', 'nation-builders' ),
			),
		),
		'nb_pathway' => array(
			'_nb_track'        => array(
				'label' => __( 'Track label', 'nation-builders' ),
				'type'  => 'text',
				'help'  => __( 'e.g. “PATHWAY 01 / RESIDENTIAL”.', 'nation-builders' ),
			),
			'_nb_intro'        => array(
				'label' => __( 'Introduction', 'nation-builders' ),
				'type'  => 'textarea',
				'rows'  => 3,
			),
			'_nb_list_heading' => array(
				'label' => __( 'List heading', 'nation-builders' ),
				'type'  => 'text',
			),
			'_nb_items'        => array(
				'label' => __( 'Core learning & field experience', 'nation-builders' ),
				'type'  => 'textarea',
				'rows'  => 8,
				'help'  => __( 'One item per line.', 'nation-builders' ),
			),
			'_nb_career'       => array(
				'label' => __( 'Potential career progression', 'nation-builders' ),
				'type'  => 'textarea',
				'rows'  => 3,
			),
		),
	);
}

/**
 * Add the meta boxes.
 */
function nation_builders_add_meta_boxes() {
	foreach ( array_keys( nation_builders_meta_fields() ) as $post_type ) {
		add_meta_box(
			'nation-builders-details',
			__( 'Details', 'nation-builders' ),
			'nation_builders_render_meta_box',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'nation_builders_add_meta_boxes' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Post being edited.
 */
function nation_builders_render_meta_box( $post ) {
	$all    = nation_builders_meta_fields();
	$fields = isset( $all[ $post->post_type ] ) ? $all[ $post->post_type ] : array();

	wp_nonce_field( 'nation_builders_save_meta', 'nation_builders_meta_nonce' );

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $fields as $key => $field ) {
		$value = (string) get_post_meta( $post->ID, $key, true );
		$id    = 'nb-field-' . sanitize_html_class( $key );

		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

		if ( 'select' === $field['type'] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" class="regular-text">';

			foreach ( $field['choices'] as $choice => $label ) {
				printf(
					'<option value="%s"%s>%s</option>',
					esc_attr( $choice ),
					selected( $value, $choice, false ),
					esc_html( $label )
				);
			}

			echo '</select>';
		} elseif ( 'textarea' === $field['type'] ) {
			printf(
				'<textarea id="%s" name="%s" rows="%d" class="large-text code">%s</textarea>',
				esc_attr( $id ),
				esc_attr( $key ),
				isset( $field['rows'] ) ? (int) $field['rows'] : 4,
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input type="text" id="%s" name="%s" value="%s" class="regular-text" />',
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( $value )
			);
		}

		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}

		echo '</td></tr>';
	}

	echo '</tbody></table>';

	if ( 'nb_service' === $post->post_type ) {
		echo '<p class="description">' . esc_html__( 'The short paragraph under the service name is the Excerpt field below.', 'nation-builders' ) . '</p>';
	}

	if ( 'nb_photo' === $post->post_type ) {
		echo '<p class="description">' . esc_html__( 'The card’s photograph is the Featured image. Its alternative text comes from the media library, so set it there.', 'nation-builders' ) . '</p>';
	}
}

/**
 * Save the meta box.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 */
function nation_builders_save_meta( $post_id, $post ) {
	$all = nation_builders_meta_fields();

	if ( ! isset( $all[ $post->post_type ] ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['nation_builders_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nation_builders_meta_nonce'] ) ), 'nation_builders_save_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( $all[ $post->post_type ] ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		// Sanitizing is handled by the callbacks registered in post-types.php.
		update_post_meta( $post_id, $key, wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}
}
add_action( 'save_post', 'nation_builders_save_meta', 10, 2 );

/**
 * Show the useful columns in the post list tables.
 *
 * @param array  $columns   Existing columns.
 * @param string $post_type Post type.
 * @return array
 */
function nation_builders_list_columns( $columns, $post_type ) {
	if ( 'nb_photo' === $post_type ) {
		$columns = array_slice( $columns, 0, 2, true )
			+ array( 'nb_section' => __( 'Section', 'nation-builders' ) )
			+ array_slice( $columns, 2, null, true );
	}

	if ( 'nb_service' === $post_type ) {
		$columns = array_slice( $columns, 0, 2, true )
			+ array( 'nb_tag' => __( 'Tag', 'nation-builders' ) )
			+ array_slice( $columns, 2, null, true );
	}

	return $columns;
}
add_filter( 'manage_posts_columns', 'nation_builders_list_columns', 10, 2 );

/**
 * Fill the custom columns.
 *
 * @param string $column  Column name.
 * @param int    $post_id Post ID.
 */
function nation_builders_list_column_content( $column, $post_id ) {
	if ( 'nb_section' === $column ) {
		$sections = array(
			'fieldwork'  => __( 'Classroom to jobsite', 'nation-builders' ),
			'technology' => __( 'Technology', 'nation-builders' ),
		);
		$section  = get_post_meta( $post_id, '_nb_section', true );

		echo esc_html( isset( $sections[ $section ] ) ? $sections[ $section ] : $section );
	}

	if ( 'nb_tag' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_nb_tag', true ) );
	}
}
add_action( 'manage_posts_custom_column', 'nation_builders_list_column_content', 10, 2 );
