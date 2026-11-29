<?php
/**
 * Custom post types.
 *
 * The front page is assembled from these rather than from hard-coded markup,
 * so the service grid, photo grids, apprenticeship pathways and FAQ can all
 * be edited in wp-admin. All four are non-public: they have no archives and
 * no single-post URLs, because they exist only as parts of the one-page site.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the post types.
 */
function nation_builders_register_post_types() {
	$shared = array(
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'hierarchical'        => false,
		'can_export'          => true,
	);

	register_post_type(
		'nb_service',
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'Services', 'nation-builders' ),
					'singular_name'      => __( 'Service', 'nation-builders' ),
					'add_new_item'       => __( 'Add New Service', 'nation-builders' ),
					'edit_item'          => __( 'Edit Service', 'nation-builders' ),
					'new_item'           => __( 'New Service', 'nation-builders' ),
					'view_item'          => __( 'View Service', 'nation-builders' ),
					'search_items'       => __( 'Search Services', 'nation-builders' ),
					'not_found'          => __( 'No services yet.', 'nation-builders' ),
					'not_found_in_trash' => __( 'No services in the trash.', 'nation-builders' ),
					'menu_name'          => __( 'Services', 'nation-builders' ),
				),
				'menu_icon'     => 'dashicons-lightbulb',
				'menu_position' => 21,
				'supports'      => array( 'title', 'excerpt', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nb_photo',
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'Photo Cards', 'nation-builders' ),
					'singular_name'      => __( 'Photo Card', 'nation-builders' ),
					'add_new_item'       => __( 'Add New Photo Card', 'nation-builders' ),
					'edit_item'          => __( 'Edit Photo Card', 'nation-builders' ),
					'menu_name'          => __( 'Photo Cards', 'nation-builders' ),
					'not_found'          => __( 'No photo cards yet.', 'nation-builders' ),
					'not_found_in_trash' => __( 'No photo cards in the trash.', 'nation-builders' ),
				),
				'menu_icon'     => 'dashicons-format-gallery',
				'menu_position' => 22,
				'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nb_pathway',
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'Pathways', 'nation-builders' ),
					'singular_name'      => __( 'Pathway', 'nation-builders' ),
					'add_new_item'       => __( 'Add New Pathway', 'nation-builders' ),
					'edit_item'          => __( 'Edit Pathway', 'nation-builders' ),
					'menu_name'          => __( 'Pathways', 'nation-builders' ),
					'not_found'          => __( 'No pathways yet.', 'nation-builders' ),
					'not_found_in_trash' => __( 'No pathways in the trash.', 'nation-builders' ),
				),
				'menu_icon'     => 'dashicons-chart-line',
				'menu_position' => 23,
				'supports'      => array( 'title', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		'nb_faq',
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'FAQs', 'nation-builders' ),
					'singular_name'      => __( 'FAQ', 'nation-builders' ),
					'add_new_item'       => __( 'Add New FAQ', 'nation-builders' ),
					'edit_item'          => __( 'Edit FAQ', 'nation-builders' ),
					'menu_name'          => __( 'FAQs', 'nation-builders' ),
					'not_found'          => __( 'No FAQs yet.', 'nation-builders' ),
					'not_found_in_trash' => __( 'No FAQs in the trash.', 'nation-builders' ),
				),
				'menu_icon'     => 'dashicons-editor-help',
				'menu_position' => 24,
				'supports'      => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);
}
add_action( 'init', 'nation_builders_register_post_types' );

/**
 * Register post meta so it is sanitized consistently and exposed to the REST
 * API for the block editor and for exports.
 */
function nation_builders_register_meta() {
	$text = array(
		'single'            => true,
		'type'              => 'string',
		'show_in_rest'      => true,
		'sanitize_callback' => 'sanitize_text_field',
		'auth_callback'     => 'nation_builders_can_edit_meta',
	);

	$multiline = array_merge( $text, array( 'sanitize_callback' => 'nation_builders_sanitize_lines' ) );

	register_post_meta( 'nb_service', '_nb_icon', array_merge( $text, array( 'sanitize_callback' => 'nation_builders_sanitize_icon' ) ) );
	register_post_meta( 'nb_service', '_nb_tag', $text );
	register_post_meta( 'nb_service', '_nb_items', $multiline );

	register_post_meta( 'nb_photo', '_nb_section', array_merge( $text, array( 'sanitize_callback' => 'nation_builders_sanitize_section' ) ) );
	register_post_meta( 'nb_photo', '_nb_position', $text );
	register_post_meta( 'nb_photo', '_nb_service', $text );
	register_post_meta( 'nb_photo', '_nb_photo_key', $text );

	register_post_meta( 'nb_pathway', '_nb_track', $text );
	register_post_meta( 'nb_pathway', '_nb_intro', $multiline );
	register_post_meta( 'nb_pathway', '_nb_list_heading', $text );
	register_post_meta( 'nb_pathway', '_nb_items', $multiline );
	register_post_meta( 'nb_pathway', '_nb_career', $multiline );
}
add_action( 'init', 'nation_builders_register_meta' );

/**
 * Whether the current user may read and write this theme's post meta.
 *
 * @return bool
 */
function nation_builders_can_edit_meta() {
	return current_user_can( 'edit_posts' );
}

/**
 * Sanitize a newline-separated list, preserving the line breaks.
 *
 * @param string $value Raw value.
 * @return string
 */
function nation_builders_sanitize_lines( $value ) {
	$lines = preg_split( '/\R/', (string) $value );
	$lines = array_map( 'sanitize_text_field', $lines );

	return implode( "\n", $lines );
}

/**
 * Sanitize an icon key against the icon library.
 *
 * @param string $value Raw value.
 * @return string
 */
function nation_builders_sanitize_icon( $value ) {
	$icons = nation_builders_icons();

	return isset( $icons[ $value ] ) ? $value : 'bolt';
}

/**
 * Sanitize the photo-card section key.
 *
 * @param string $value Raw value.
 * @return string
 */
function nation_builders_sanitize_section( $value ) {
	return in_array( $value, array( 'fieldwork', 'technology' ), true ) ? $value : 'fieldwork';
}

/**
 * Fetch the posts of one of this theme's post types, in editor order.
 *
 * @param string $post_type Post type name.
 * @param array  $args      Extra WP_Query arguments.
 * @return WP_Post[]
 */
function nation_builders_get_items( $post_type, $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'        => $post_type,
				'post_status'      => 'publish',
				'numberposts'      => 100,
				'orderby'          => array(
					'menu_order' => 'ASC',
					'date'       => 'ASC',
				),
				'suppress_filters' => false,
			),
			$args
		)
	);
}

/**
 * Split a stored newline-separated list into an array of non-empty lines.
 *
 * @param string $value Stored value.
 * @return string[]
 */
function nation_builders_lines( $value ) {
	$lines = preg_split( '/\R/', (string) $value );
	$lines = array_map( 'trim', $lines );

	return array_values( array_filter( $lines, 'strlen' ) );
}
