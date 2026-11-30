<?php
/**
 * First-run content setup.
 *
 * Activating the theme once copies the design's eleven photographs into the
 * media library and creates the Services, Photo Cards, Pathways and FAQs that
 * the source page showed, plus a front page and a navigation menu. After that
 * the site is edited entirely in wp-admin and this file does nothing.
 *
 * It is guarded three ways: a version option, a per-post-type emptiness check
 * and a per-file lookup on the attachments, so re-activating the theme never
 * duplicates anything.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

const NATION_BUILDERS_SEED_OPTION = 'nation_builders_seeded';
const NATION_BUILDERS_SEED_VERSION = '2';

/**
 * Run the first-run setup.
 *
 * Hooked twice on purpose. after_switch_theme is the normal path: core defers
 * it to the first request on which this theme is actually loaded. But that
 * request has no current user when the theme was activated from WP-CLI, and
 * the hook never fires a second time, so admin_init is a fallback that picks
 * the job up on the next visit to wp-admin. Both are no-ops once the version
 * option is set.
 */
function nation_builders_maybe_seed() {
	if ( NATION_BUILDERS_SEED_VERSION === get_option( NATION_BUILDERS_SEED_OPTION ) ) {
		return;
	}

	if ( wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}

	$attachments = nation_builders_import_photographs();

	nation_builders_seed_services();
	nation_builders_seed_photos( $attachments );
	nation_builders_seed_pathways();
	nation_builders_seed_faqs();
	nation_builders_seed_hero_images( $attachments );
	nation_builders_seed_front_page();
	nation_builders_seed_menu();

	update_option( NATION_BUILDERS_SEED_OPTION, NATION_BUILDERS_SEED_VERSION );
}
add_action( 'after_switch_theme', 'nation_builders_maybe_seed' );
add_action( 'admin_init', 'nation_builders_maybe_seed' );

/**
 * Copy the bundled photographs into the media library.
 *
 * @return array<string,int> Source photo reference => attachment ID.
 */
function nation_builders_import_photographs() {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$alt_text    = nation_builders_photo_alt_text();
	$directory   = get_template_directory() . '/assets/images';
	$attachments = array();

	foreach ( array_keys( $alt_text ) as $key ) {
		$filename = 'nb-' . $key . '.webp';
		$path     = $directory . '/' . $filename;

		$existing = nation_builders_find_imported_photo( $key );

		if ( $existing ) {
			$attachments[ $key ] = $existing;
			continue;
		}

		if ( ! file_exists( $path ) ) {
			continue;
		}

		$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		if ( false === $contents ) {
			continue;
		}

		$upload = wp_upload_bits( $filename, null, $contents );

		if ( ! empty( $upload['error'] ) ) {
			continue;
		}

		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/webp',
				'post_title'     => $alt_text[ $key ],
				'post_status'    => 'inherit',
			),
			$upload['file']
		);

		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			continue;
		}

		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
		);

		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt_text[ $key ] );
		update_post_meta( $attachment_id, '_nb_photo_key', $key );

		$attachments[ $key ] = $attachment_id;
	}

	return $attachments;
}

/**
 * Find a photograph this theme already imported.
 *
 * @param string $key Source photo reference.
 * @return int Attachment ID, or 0.
 */
function nation_builders_find_imported_photo( $key ) {
	$found = get_posts(
		array(
			'post_type'        => 'attachment',
			'post_status'      => 'inherit',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'meta_key'         => '_nb_photo_key', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => $key,            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'suppress_filters' => false,
		)
	);

	return $found ? (int) $found[0] : 0;
}

/**
 * Whether a post type already has content, in which case seeding is skipped.
 *
 * @param string $post_type Post type.
 * @return bool
 */
function nation_builders_has_content( $post_type ) {
	$existing = get_posts(
		array(
			'post_type'        => $post_type,
			'post_status'      => 'any',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'suppress_filters' => false,
		)
	);

	return ! empty( $existing );
}

/**
 * Create the sixteen Service posts.
 */
function nation_builders_seed_services() {
	if ( nation_builders_has_content( 'nb_service' ) ) {
		return;
	}

	$order = 0;

	foreach ( nation_builders_default_services() as $service ) {
		$order += 10;

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'nb_service',
				'post_status'  => 'publish',
				'post_title'   => $service['title'],
				'post_excerpt' => $service['summary'],
				'menu_order'   => $order,
			)
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_nb_icon', $service['icon'] );
		update_post_meta( $post_id, '_nb_tag', $service['tag'] );
		update_post_meta( $post_id, '_nb_items', implode( "\n", $service['items'] ) );
	}
}

/**
 * Create the eleven Photo Card posts.
 *
 * @param array<string,int> $attachments Source reference => attachment ID.
 */
function nation_builders_seed_photos( $attachments ) {
	if ( nation_builders_has_content( 'nb_photo' ) ) {
		return;
	}

	$order = 0;

	foreach ( nation_builders_default_photos() as $photo ) {
		$order += 10;

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'nb_photo',
				'post_status'  => 'publish',
				'post_title'   => $photo['title'],
				'post_excerpt' => $photo['caption'],
				'menu_order'   => $order,
			)
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_nb_section', $photo['section'] );
		update_post_meta( $post_id, '_nb_position', $photo['position'] );
		update_post_meta( $post_id, '_nb_service', $photo['service'] );
		update_post_meta( $post_id, '_nb_photo_key', $photo['photo'] );

		if ( isset( $attachments[ $photo['photo'] ] ) ) {
			set_post_thumbnail( $post_id, $attachments[ $photo['photo'] ] );
		}
	}
}

/**
 * Create the two Pathway posts.
 */
function nation_builders_seed_pathways() {
	if ( nation_builders_has_content( 'nb_pathway' ) ) {
		return;
	}

	$order = 0;

	foreach ( nation_builders_default_pathways() as $pathway ) {
		$order += 10;

		$post_id = wp_insert_post(
			array(
				'post_type'   => 'nb_pathway',
				'post_status' => 'publish',
				'post_title'  => $pathway['title'],
				'menu_order'  => $order,
			)
		);

		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_nb_track', $pathway['track'] );
		update_post_meta( $post_id, '_nb_intro', $pathway['intro'] );
		update_post_meta( $post_id, '_nb_list_heading', $pathway['heading'] );
		update_post_meta( $post_id, '_nb_items', implode( "\n", $pathway['items'] ) );
		update_post_meta( $post_id, '_nb_career', $pathway['career'] );
	}
}

/**
 * Create the seven FAQ posts.
 */
function nation_builders_seed_faqs() {
	if ( nation_builders_has_content( 'nb_faq' ) ) {
		return;
	}

	$order = 0;

	foreach ( nation_builders_default_faqs() as $faq ) {
		$order += 10;

		wp_insert_post(
			array(
				'post_type'    => 'nb_faq',
				'post_status'  => 'publish',
				'post_title'   => $faq['question'],
				'post_content' => $faq['answer'],
				'menu_order'   => $order,
			)
		);
	}
}

/**
 * Point the hero mosaic and mission figure at the imported photographs.
 *
 * @param array<string,int> $attachments Source reference => attachment ID.
 */
function nation_builders_seed_hero_images( $attachments ) {
	$map = array(
		'nb_hero_main_image'   => '2438',
		'nb_hero_lab_image'    => '9185',
		'nb_hero_people_image' => '6730',
		'nb_mission_image'     => '9180',
		'nb_founder_image'     => 'founder',
	);

	foreach ( $map as $mod => $key ) {
		if ( isset( $attachments[ $key ] ) && ! get_theme_mod( $mod ) ) {
			set_theme_mod( $mod, (int) $attachments[ $key ] );
		}
	}

	// The mission figure keeps the source crop.
	if ( ! get_theme_mod( 'nb_mission_image_position' ) ) {
		set_theme_mod( 'nb_mission_image_position', 'center 58%' );
	}
}

/**
 * Create a front page and set the site to use it.
 */
function nation_builders_seed_front_page() {
	if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
		return;
	}

	$existing = get_page_by_path( 'home' );

	if ( $existing ) {
		$page_id = $existing->ID;
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => __( 'Home', 'nation-builders' ),
				'post_name'    => 'home',
				'post_content' => '',
			)
		);
	}

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}
}

/**
 * Create the header navigation menu with the source site's five links.
 */
function nation_builders_seed_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		return;
	}

	$menu_name = __( 'Header navigation', 'nation-builders' );
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( is_wp_error( $menu_id ) ) {
			return;
		}

		$links = array(
			'#services'        => __( 'Our services', 'nation-builders' ),
			'#mission'         => __( 'Our community', 'nation-builders' ),
			'#fieldwork'       => __( 'Our training', 'nation-builders' ),
			'#apprenticeships' => __( 'Apprenticeships', 'nation-builders' ),
			'#faq'             => __( 'Project questions', 'nation-builders' ),
		);

		$order = 0;

		foreach ( $links as $anchor => $label ) {
			$order++;

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $label,
					'menu-item-url'       => home_url( '/' ) . $anchor,
					'menu-item-status'    => 'publish',
					'menu-item-type'      => 'custom',
					'menu-item-position'  => $order,
				)
			);
		}
	} else {
		$menu_id = $menu->term_id;
	}

	$locations             = (array) get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary']  = $menu_id;

	set_theme_mod( 'nav_menu_locations', $locations );
}
