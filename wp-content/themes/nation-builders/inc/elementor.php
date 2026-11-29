<?php
/**
 * Elementor support.
 *
 * Everything here is inert when Elementor is not installed.
 *
 * Two things:
 *
 *  1. The plumbing Elementor expects of a theme: a declared content width,
 *     Theme Builder locations so Elementor Pro can replace the header, footer,
 *     single or archive, and a full-width page template.
 *  2. Getting out of the way on the front page. If the owner has genuinely
 *     built their front page in Elementor, that is what they want to see —
 *     the theme renders their content instead of its own sections. The
 *     separate guard in front-page-guard.php only complains about the other
 *     case: a builder page template assigned to a page with no builder
 *     content, which silently empties the page.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Elementor is loaded.
 *
 * @return bool
 */
function nation_builders_elementor_active() {
	return did_action( 'elementor/loaded' ) > 0;
}

/**
 * Whether a page was actually built in Elementor, as opposed to merely having
 * one of Elementor's page templates assigned to it.
 *
 * @param int|null $post_id Post to check; the current post by default.
 * @return bool
 */
function nation_builders_built_with_elementor( $post_id = null ) {
	if ( ! nation_builders_elementor_active() || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$documents = \Elementor\Plugin::$instance->documents;

	if ( ! $documents ) {
		return false;
	}

	$document = $documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}

/**
 * Whether Elementor's editor or its preview frame is loading this page now.
 *
 * Read from the request on purpose: Elementor's own preview and editor
 * classes have moved between versions, and calling them from a template has
 * been known to throw and drop the editor into safe mode. These two query
 * parameters have been stable for years.
 *
 * Without this check, a page that has no Elementor content yet would keep
 * previewing the theme's own sections inside the editor, leaving nowhere to
 * drop a widget.
 *
 * @param int $post_id Post being edited, or 0 for any.
 * @return bool
 */
function nation_builders_elementor_editing( $post_id = 0 ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['elementor-preview'] ) ) {
		$previewing = (int) $_GET['elementor-preview'];

		if ( $previewing && ( ! $post_id || $previewing === (int) $post_id ) ) {
			return true;
		}
	}

	if ( isset( $_GET['action'] ) && 'elementor' === $_GET['action'] ) {
		return true;
	}
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	return false;
}

/**
 * Whether the front page should show the owner's Elementor content rather
 * than the theme's sections.
 *
 * @return bool
 */
function nation_builders_front_page_is_owner_built() {
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return false;
	}

	$front_id = (int) get_option( 'page_on_front' );

	if ( ! $front_id ) {
		return false;
	}

	return nation_builders_built_with_elementor( $front_id )
		|| nation_builders_elementor_editing( $front_id );
}

/**
 * Let Elementor Pro take over a region. True when it did, so the caller can
 * skip its own markup. Always false without Pro.
 *
 * @param string $location Theme Builder location name.
 * @return bool
 */
function nation_builders_do_location( $location ) {
	return function_exists( 'elementor_theme_do_location' )
		&& elementor_theme_do_location( $location );
}

/**
 * Register the Theme Builder locations Elementor Pro can fill.
 */
add_action(
	'elementor/theme/register_locations',
	function ( $manager ) {
		$manager->register_all_core_location();
	}
);
