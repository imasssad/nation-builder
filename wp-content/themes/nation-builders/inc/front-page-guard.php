<?php
/**
 * Detects a front page that cannot render the design.
 *
 * WordPress picks front-page.php for the front page, but a page builder can
 * replace it afterwards through the template_include filter whenever the page
 * is assigned one of the builder's own page templates — Elementor's "Elementor
 * Canvas" and "Elementor Full Width" do exactly this. The visitor is then
 * served the header, the builder's (usually empty) content and the footer,
 * with none of the theme's sections, and nothing anywhere reports an error.
 *
 * This file notices that state and offers to put the page back on the default
 * template, which restores the design.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * The page template blocking the front page, or '' when nothing is wrong.
 *
 * @return string
 */
function nation_builders_blocking_front_template() {
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		return '';
	}

	$front_id = (int) get_option( 'page_on_front' );

	if ( ! $front_id ) {
		return '';
	}

	$template = (string) get_post_meta( $front_id, '_wp_page_template', true );

	// No template, the default, or one of this theme's own: all fine.
	if ( '' === $template || 'default' === $template || 0 === strpos( $template, 'page-templates/' ) ) {
		return '';
	}

	// A builder template on a page that really was built in the builder is
	// the owner's choice, and front-page.php defers to it. Only the empty
	// case — a builder template with no builder content behind it — leaves a
	// hole in the page, and only that is worth complaining about.
	if ( function_exists( 'nation_builders_built_with_elementor' )
		&& nation_builders_built_with_elementor( $front_id ) ) {
		return '';
	}

	return $template;
}

/**
 * Warn about it on every admin screen, with a one-click fix.
 */
function nation_builders_front_page_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$template = nation_builders_blocking_front_template();

	if ( '' === $template ) {
		return;
	}

	$front_id = (int) get_option( 'page_on_front' );

	$fix_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=nation_builders_fix_front_template' ),
		'nation_builders_fix_front_template'
	);

	echo '<div class="notice notice-error"><p><strong>';
	esc_html_e( 'Nation Builders: the front page is not showing the site.', 'nation-builders' );
	echo '</strong></p><p>';

	printf(
		/* translators: 1: page title, 2: page template slug. */
		esc_html__( 'The page set as your homepage (%1$s) is assigned the page template %2$s, which belongs to a page builder. That template replaces the theme\'s front page, so visitors see only the header and footer.', 'nation-builders' ),
		'<strong>' . esc_html( get_the_title( $front_id ) ) . '</strong>',
		'<code>' . esc_html( $template ) . '</code>'
	);

	echo '</p><p>';
	printf(
		'<a href="%s" class="button button-primary">%s</a> <a href="%s" class="button">%s</a>',
		esc_url( $fix_url ),
		esc_html__( 'Switch it to the default template', 'nation-builders' ),
		esc_url( (string) get_edit_post_link( $front_id ) ),
		esc_html__( 'Edit the page instead', 'nation-builders' )
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'nation_builders_front_page_notice' );

/**
 * Put the front page back on the default template.
 */
function nation_builders_fix_front_template() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change this.', 'nation-builders' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'nation_builders_fix_front_template' );

	$front_id = (int) get_option( 'page_on_front' );

	if ( $front_id && current_user_can( 'edit_post', $front_id ) ) {
		delete_post_meta( $front_id, '_wp_page_template' );
	}

	wp_safe_redirect( add_query_arg( 'nb_fixed', '1', admin_url( 'themes.php?page=nation-builders' ) ) );
	exit;
}
add_action( 'admin_post_nation_builders_fix_front_template', 'nation_builders_fix_front_template' );
