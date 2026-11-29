<?php
/**
 * Navigation walker.
 *
 * The design's header and footer navigation are flat rows of bare anchors,
 * not lists, and the stylesheet targets them directly (.navlinks a). This
 * walker makes wp_nav_menu() produce that markup so a WordPress-managed menu
 * drops straight into the original design.
 *
 * Only one level is rendered; a submenu would have nowhere to go in this
 * layout, so child items are ignored.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emits anchors instead of list items.
 */
class Nation_Builders_Anchor_Walker extends Walker_Nav_Menu {

	/**
	 * No wrapper for child levels.
	 *
	 * @param string   $output Walker output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * No wrapper for child levels.
	 *
	 * @param string   $output Walker output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Render one menu item as an anchor.
	 *
	 * @param string   $output Walker output.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}

		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes = array_filter( array_map( 'sanitize_html_class', $classes ) );

		$attributes = '';
		$url        = nation_builders_menu_url( $item->url );

		if ( '' !== $url ) {
			$attributes .= ' href="' . esc_url( $url ) . '"';
		}

		if ( ! empty( $item->target ) ) {
			$attributes .= ' target="' . esc_attr( $item->target ) . '"';
		}

		if ( ! empty( $item->xfn ) ) {
			$attributes .= ' rel="' . esc_attr( $item->xfn ) . '"';
		}

		if ( $classes ) {
			$attributes .= ' class="' . esc_attr( implode( ' ', $classes ) ) . '"';
		}

		// A menu item pointing at #contact should also switch the form to
		// quote mode, exactly as the hand-written links in the design did.
		if ( false !== strpos( $url, '#contact' ) ) {
			$attributes .= ' data-mode="quote"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * Anchors are self-contained.
	 *
	 * @param string   $output Walker output.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/**
 * Reduce a menu URL to a bare fragment when it points at this same page.
 *
 * Menu items have to store absolute URLs so they work from a post or a 404
 * page. On the front page that would make every nav click a full page load
 * instead of the in-page scroll the design relies on, so the home URL is
 * trimmed back off here.
 *
 * @param string $url Stored menu item URL.
 * @return string
 */
function nation_builders_menu_url( $url ) {
	$url = (string) $url;

	if ( '' === $url || ! is_front_page() ) {
		return $url;
	}

	$home = home_url( '/' );

	foreach ( array( $home, untrailingslashit( $home ) ) as $prefix ) {
		if ( 0 === strpos( $url, $prefix . '#' ) ) {
			return substr( $url, strlen( $prefix ) );
		}
	}

	return $url;
}

/**
 * The header navigation, falling back to the design's five links.
 */
function nation_builders_header_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_class'      => 'navlinks',
				'container_id'         => 'navlinks',
				'container_aria_label' => __( 'Main navigation', 'nation-builders' ),
				'items_wrap'           => '%3$s',
				'depth'                => 1,
				'walker'               => new Nation_Builders_Anchor_Walker(),
			)
		);

		return;
	}

	$links = array(
		'#services'        => __( 'Our services', 'nation-builders' ),
		'#mission'         => __( 'Our community', 'nation-builders' ),
		'#fieldwork'       => __( 'Our training', 'nation-builders' ),
		'#apprenticeships' => __( 'Apprenticeships', 'nation-builders' ),
		'#faq'             => __( 'Project questions', 'nation-builders' ),
	);

	echo '<nav class="navlinks" id="navlinks" aria-label="' . esc_attr__( 'Main navigation', 'nation-builders' ) . '">';

	foreach ( $links as $anchor => $label ) {
		printf(
			'<a href="%s">%s</a>',
			esc_url( nation_builders_anchor( $anchor ) ),
			esc_html( $label )
		);
	}

	echo '</nav>';
}

/**
 * The footer links, falling back to the design's three.
 */
function nation_builders_footer_nav() {
	if ( has_nav_menu( 'footer' ) ) {
		wp_nav_menu(
			array(
				'theme_location'  => 'footer',
				'container'       => 'div',
				'container_class' => 'footer-links',
				'items_wrap'      => '%3$s',
				'depth'           => 1,
				'walker'          => new Nation_Builders_Anchor_Walker(),
			)
		);

		return;
	}

	echo '<div class="footer-links">';

	printf(
		'<a href="%s">%s</a>',
		esc_url( nation_builders_anchor( '#services' ) ),
		esc_html__( 'Services', 'nation-builders' )
	);

	printf(
		'<a href="%s">%s</a>',
		esc_url( nation_builders_anchor( '#apprenticeships' ) ),
		esc_html__( 'Careers', 'nation-builders' )
	);

	printf(
		'<a href="%s" data-mode="quote">%s</a>',
		esc_url( nation_builders_anchor( '#contact' ) ),
		esc_html__( 'Contact', 'nation-builders' )
	);

	echo '</div>';
}
