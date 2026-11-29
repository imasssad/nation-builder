<?php
/**
 * SVG icon library.
 *
 * The inner paths are taken verbatim from the source site so the service
 * cards render the same glyphs. Each Service post stores one of these keys
 * in its _nb_icon meta field.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * All available service icons, keyed by slug.
 *
 * @return array<string,array{label:string,path:string}>
 */
function nation_builders_icons() {
	return array(
		'bolt'     => array(
			'label' => __( 'Lightning bolt', 'nation-builders' ),
			'path'  => '<path d="M13 2 4 14h7l-1 8 10-12h-8z"/>',
		),
		'panel'    => array(
			'label' => __( 'Electrical panel', 'nation-builders' ),
			'path'  => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h2m2 0h2M9 12h2m2 0h2M9 16h2m2 0h2"/>',
		),
		'home'     => array(
			'label' => __( 'House', 'nation-builders' ),
			'path'  => '<path d="M3 11 12 3l9 8v10H3zM9 21v-7h6v7"/>',
		),
		'building' => array(
			'label' => __( 'Commercial building', 'nation-builders' ),
			'path'  => '<path d="M4 21V3h12v18M16 10h4v11M8 7h4m-4 5h4m-4 5h4M2 21h20"/>',
		),
		'light'    => array(
			'label' => __( 'Light fixture', 'nation-builders' ),
			'path'  => '<path d="M8 16a6 6 0 1 1 8 0v2H8zM9 21h6M12 2V1M3 5l2 2m16-2-2 2"/>',
		),
		'fire'     => array(
			'label' => __( 'Flame', 'nation-builders' ),
			'path'  => '<path d="M12 22c-5 0-8-3-8-7 0-4 3-7 5-9 0 4 2 5 3 5 2-3 3-6 2-9 5 4 7 8 6 13-1 5-4 7-8 7zM12 22c-2 0-4-2-4-4s2-4 4-6c0 3 4 4 4 6s-2 4-4 4z"/>',
		),
		'shield'   => array(
			'label' => __( 'Shield', 'nation-builders' ),
			'path'  => '<path d="M12 3 3 6v6c0 5 4 8 9 10 5-2 9-5 9-10V6zM8 12l3 3 5-6"/>',
		),
		'smart'    => array(
			'label' => __( 'Smart home', 'nation-builders' ),
			'path'  => '<path d="M3 12 12 4l9 8v9H3zM8 13a6 6 0 0 1 8 0m-6 3a3 3 0 0 1 4 0"/><circle cx="12" cy="19" r=".6"/>',
		),
		'screen'   => array(
			'label' => __( 'Display screen', 'nation-builders' ),
			'path'  => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4m-2-13 5 3-5 3z"/>',
		),
		'network'  => array(
			'label' => __( 'Network', 'nation-builders' ),
			'path'  => '<rect x="9" y="2" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="16" y="16" width="6" height="6" rx="1"/><path d="M12 8v4H5v4m7-4h7v4"/>',
		),
		'ev'       => array(
			'label' => __( 'EV charger', 'nation-builders' ),
			'path'  => '<rect x="3" y="3" width="12" height="18" rx="2"/><path d="M7 7h4M15 16h3a3 3 0 0 0 3-3V8m-3 0h5m-4-4v4m3-4v4M9 10l-2 4h4l-2 4"/>',
		),
		'battery'  => array(
			'label' => __( 'Battery', 'nation-builders' ),
			'path'  => '<rect x="2" y="6" width="19" height="12" rx="2"/><path d="M21 10h2v4h-2M7 12h5m-2-3v6m5-3h3"/>',
		),
		'sun'      => array(
			'label' => __( 'Sun', 'nation-builders' ),
			'path'  => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/>',
		),
		'factory'  => array(
			'label' => __( 'Factory', 'nation-builders' ),
			'path'  => '<path d="M3 21V10l6-4v6l6-4v4l6-4v13zM6 17h2m3 0h2m3 0h2"/>',
		),
		'tool'     => array(
			'label' => __( 'Wrench', 'nation-builders' ),
			'path'  => '<path d="M14 7a5 5 0 0 0-6-5l3 3-2 3-4-3a5 5 0 0 0 6 6l7 9a2 2 0 0 0 3-3z"/>',
		),
		'control'  => array(
			'label' => __( 'Control panel', 'nation-builders' ),
			'path'  => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h10M7 16h10"/><circle cx="9" cy="8" r="1.5" fill="currentColor"/><circle cx="15" cy="12" r="1.5" fill="currentColor"/><circle cx="11" cy="16" r="1.5" fill="currentColor"/>',
		),
	);
}

/**
 * Print one icon as an inline SVG.
 *
 * @param string $key   Icon slug.
 * @param string $class Optional wrapper class on the <svg> element.
 */
function nation_builders_icon( $key, $class = '' ) {
	$icons = nation_builders_icons();

	if ( ! isset( $icons[ $key ] ) ) {
		$key = 'bolt';
	}

	printf(
		'<svg viewBox="0 0 24 24"%s>%s</svg>',
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		// The paths are a fixed, developer-authored allowlist above.
		$icons[ $key ]['path'] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}

/**
 * The decorative SVG wordmark used in the header and footer.
 */
function nation_builders_logo_mark() {
	?>
	<svg aria-hidden="true" class="logo-mark" viewBox="0 0 48 48">
		<rect x="1" y="1" width="46" height="46" rx="6" fill="#ffab42"></rect>
		<path d="M10 36V12h6l14 16V12h7v24h-6L17 20v16z" fill="#101e2b"></path>
		<path d="M25 7l-7 14h6l-3 12 10-16h-6l4-10z" fill="#fff" stroke="#ffab42" stroke-width="1"></path>
	</svg>
	<?php
}
