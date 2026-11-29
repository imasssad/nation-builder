<?php
/**
 * Nation Builders theme setup.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/*
 * Read the version from the stylesheet header rather than repeating it here.
 * It is the cache-buster on style.css and the scripts, so a copy that drifts
 * from the header means an updated theme ships stale CSS to every browser
 * that already has the old file.
 */
define( 'NATION_BUILDERS_VERSION', wp_get_theme( get_template() )->get( 'Version' ) ?: '1.0.0' );

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/content-defaults.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/nav-walker.php';
require_once get_template_directory() . '/inc/inquiry-form.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/schema.php';
require_once get_template_directory() . '/inc/elementor.php';

/*
 * Loaded on the front end too, not only in wp-admin: besides the admin
 * notice, it holds the check for whether a page builder has taken the front
 * page over, which the front end needs in order to take it back.
 */
require_once get_template_directory() . '/inc/front-page-guard.php';

if ( is_admin() ) {
	require_once get_template_directory() . '/inc/meta-boxes.php';
	require_once get_template_directory() . '/inc/admin-page.php';
	require_once get_template_directory() . '/inc/setup-content.php';
}

/**
 * Theme supports and registrations.
 */
function nation_builders_setup() {
	load_theme_textdomain( 'nation-builders', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 48,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Header navigation', 'nation-builders' ),
			'footer'  => __( 'Footer links', 'nation-builders' ),
		)
	);
}
add_action( 'after_setup_theme', 'nation_builders_setup' );

/**
 * Content width, used by oEmbed and wide images.
 */
function nation_builders_content_width() {
	$GLOBALS['content_width'] = 1168;
}
add_action( 'after_setup_theme', 'nation_builders_content_width', 0 );

/**
 * Styles and scripts.
 */
function nation_builders_enqueue() {
	wp_enqueue_style(
		'nation-builders',
		get_stylesheet_uri(),
		array(),
		NATION_BUILDERS_VERSION
	);

	wp_enqueue_script(
		'nation-builders-nav',
		get_template_directory_uri() . '/assets/js/nav.js',
		array(),
		NATION_BUILDERS_VERSION,
		true
	);

	if ( ! is_front_page() ) {
		return;
	}

	wp_enqueue_script(
		'nation-builders-lightbox',
		get_template_directory_uri() . '/assets/js/lightbox.js',
		array(),
		NATION_BUILDERS_VERSION,
		true
	);

	wp_enqueue_script(
		'nation-builders-inquiry',
		get_template_directory_uri() . '/assets/js/inquiry.js',
		array(),
		NATION_BUILDERS_VERSION,
		true
	);

	wp_localize_script(
		'nation-builders-inquiry',
		'nbInquiry',
		array(
			'modes'    => nation_builders_inquiry_modes(),
			'headings' => nation_builders_inquiry_headings(),
		)
	);

	if ( ! nation_builders_using_plugin_form() ) {
		wp_enqueue_script(
			'nation-builders-inquiry-fallback',
			get_template_directory_uri() . '/assets/js/inquiry-fallback.js',
			array( 'nation-builders-inquiry' ),
			NATION_BUILDERS_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'nation_builders_enqueue' );

/**
 * The design's progressive-enhancement rules, inlined in the head so the
 * navigation and photo captions still read correctly without JavaScript.
 */
function nation_builders_noscript_styles() {
	?>
	<noscript>
		<style>
			.navlinks{display:flex!important;position:static!important;flex-wrap:wrap;max-height:none!important}
			.nav{flex-wrap:wrap}
			.menu{display:none!important}
		</style>
	</noscript>
	<?php
}
add_action( 'wp_head', 'nation_builders_noscript_styles', 30 );

/**
 * A favicon and touch icon, so the tab is never the WordPress default.
 *
 * Skipped the moment the owner sets their own under Settings -> General ->
 * Site Icon, which also produces the other sizes WordPress wants.
 */
function nation_builders_head_icons() {
	if ( has_site_icon() ) {
		return;
	}

	$path = get_template_directory_uri() . '/assets/favicon';

	printf( '<link rel="icon" href="%s/favicon.svg" type="image/svg+xml" />' . "\n", esc_url( $path ) );
	printf( '<link rel="apple-touch-icon" href="%s/apple-touch-icon.png" />' . "\n", esc_url( $path ) );
}
add_action( 'wp_head', 'nation_builders_head_icons', 4 );

/**
 * Add the admin-bar class so the sticky header can clear the bar.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function nation_builders_body_classes( $classes ) {
	if ( is_admin_bar_showing() ) {
		$classes[] = 'admin-bar';
	}

	if ( is_front_page() ) {
		$classes[] = 'nb-front';
	}

	return $classes;
}
add_filter( 'body_class', 'nation_builders_body_classes', 10 );

/**
 * Mirror the admin-bar class onto <html>, which the scroll-padding rule uses.
 *
 * @param string $output Existing language_attributes() output.
 * @return string
 */
function nation_builders_html_classes( $output ) {
	if ( is_admin_bar_showing() ) {
		$output .= ' class="admin-bar"';
	}

	return $output;
}
add_filter( 'language_attributes', 'nation_builders_html_classes' );

/**
 * Keep WebP uploads working on hosts that do not allow them by default.
 *
 * The design's eleven photographs are WebP.
 *
 * @param array $mimes Allowed mime types.
 * @return array
 */
function nation_builders_allow_webp( $mimes ) {
	$mimes['webp'] = 'image/webp';

	return $mimes;
}
add_filter( 'upload_mimes', 'nation_builders_allow_webp' );
