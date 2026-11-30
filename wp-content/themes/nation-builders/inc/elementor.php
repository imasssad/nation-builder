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
 * Whether a page has actual Elementor content, not merely the flag.
 *
 * is_built_with_elementor() only reads _elementor_edit_mode, which is set the
 * first time a page is opened in the builder and never cleared. A page opened
 * once and left empty therefore reports true, and deferring to it would draw
 * nothing at all. This checks there is something to draw.
 *
 * @param int|null $post_id Post to check; the current post by default.
 * @return bool
 */
function nation_builders_elementor_has_content( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id || ! nation_builders_built_with_elementor( $post_id ) ) {
		return false;
	}

	$data = get_post_meta( $post_id, '_elementor_data', true );

	if ( is_string( $data ) ) {
		$data = json_decode( $data, true );
	}

	if ( ! is_array( $data ) || ! $data ) {
		return false;
	}

	// A section holding an empty column is still "data", and a page left in
	// that state draws nothing at all. Only a widget somewhere in the tree
	// counts as something to show.
	return nation_builders_elementor_tree_has_widget( $data );
}

/**
 * Whether Elementor can actually draw this widget type.
 *
 * A page keeps the widgets of whatever built it. Deactivate that plugin, or
 * change theme, and those widget types are gone: Elementor finds nothing
 * registered under the name and renders an empty wrapper. The node is still
 * in the data, so counting nodes says "there is content" about a page that
 * displays nothing.
 *
 * Unknown to us means unknown to Elementor too, so when the widgets manager
 * cannot be reached the answer is yes and the page is left alone — the
 * cautious way round, since wrongly overruling the owner's page is worse
 * than wrongly deferring to it.
 *
 * @param string $widget_type Elementor widget name.
 * @return bool
 */
function nation_builders_elementor_widget_exists( $widget_type ) {
	if ( '' === $widget_type ) {
		return true;
	}

	if ( ! class_exists( '\Elementor\Plugin' )
		|| ! isset( \Elementor\Plugin::$instance->widgets_manager ) ) {
		return true;
	}

	$manager = \Elementor\Plugin::$instance->widgets_manager;

	if ( ! method_exists( $manager, 'get_widget_types' ) ) {
		return true;
	}

	return (bool) $manager->get_widget_types( $widget_type );
}

/**
 * Whether an Elementor element tree contains a widget that can be drawn.
 *
 * Not merely a widget node: one Elementor still knows how to render. A page
 * left behind by a previous theme or a removed plugin is full of nodes
 * naming widget types that no longer exist, and deferring to it leaves the
 * site with a header, a footer and nothing in between.
 *
 * @param array $elements Elements, as stored in _elementor_data.
 * @return bool
 */
function nation_builders_elementor_tree_has_widget( $elements ) {
	foreach ( (array) $elements as $element ) {
		if ( ! is_array( $element ) ) {
			continue;
		}

		$type = isset( $element['elType'] ) ? $element['elType'] : '';

		if ( 'widget' === $type || ! empty( $element['widgetType'] ) ) {
			$name = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : '';

			if ( nation_builders_elementor_widget_exists( $name ) ) {
				return true;
			}

			continue;
		}

		if ( ! empty( $element['elements'] )
			&& nation_builders_elementor_tree_has_widget( $element['elements'] ) ) {
			return true;
		}
	}

	return false;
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

	// Deferring needs real content behind it. The editor is the exception:
	// it must be able to open an empty page, or there is nowhere to drop a
	// first widget.
	return nation_builders_elementor_has_content( $front_id )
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

/* ------------------------------------------------------------------ *
 * The site's sections, offered as widgets
 * ------------------------------------------------------------------ */

/**
 * The sections available in the Elementor panel.
 *
 * slug      the template part, so a widget and the front page always draw
 *           the same markup
 * label     what the panel calls it
 * icon      an Elementor panel icon
 * fields    Customizer keys exposed as controls; their labels and input
 *           types come from the Customizer schema
 * images    Customizer image keys exposed as media controls
 * lists     the post type this section lists, if any, which adds a
 *           "how many to show" control
 *
 * @return array<string,array<string,mixed>>
 */
function nation_builders_elementor_sections() {
	return array(
		'hero'            => array(
			'label'  => __( 'Hero', 'nation-builders' ),
			'icon'   => 'eicon-slides',
			'fields' => array( 'hero_eyebrow', 'hero_heading', 'hero_slogan', 'hero_slogan_accent', 'hero_intro', 'hero_main_caption_eyebrow', 'hero_main_caption', 'hero_lab_label', 'hero_people_label', 'hero_link_one_text', 'hero_link_one_url', 'hero_link_two_text', 'hero_link_two_url' ),
			'images' => array( 'hero_main_image', 'hero_lab_image', 'hero_people_image' ),
		),
		'strip'           => array(
			'label'  => __( 'Credential strip', 'nation-builders' ),
			'icon'   => 'eicon-menu-bar',
			'fields' => array( 'strip_one', 'strip_two', 'strip_three' ),
		),
		'mission'         => array(
			'label'  => __( 'Our community', 'nation-builders' ),
			'icon'   => 'eicon-info-box',
			'fields' => array( 'mission_eyebrow', 'mission_heading', 'mission_heading_accent', 'mission_sub', 'mission_body', 'mission_figure_caption', 'team_eyebrow', 'team_heading', 'team_description', 'principles_heading', 'principle_one_title', 'principle_one_body', 'principle_two_title', 'principle_two_body', 'principle_three_title', 'principle_three_body' ),
			'images' => array( 'mission_image' ),
		),
		'founder'         => array(
			'label'  => __( 'Meet the founder', 'nation-builders' ),
			'icon'   => 'eicon-person',
			'fields' => array( 'founder_eyebrow', 'founder_heading', 'founder_role', 'founder_bio', 'founder_quote', 'founder_image_position' ),
			'images' => array( 'founder_image' ),
		),
		'fieldwork'       => array(
			'label'  => __( 'Our training (photo grid)', 'nation-builders' ),
			'icon'   => 'eicon-gallery-grid',
			'fields' => array( 'fieldwork_eyebrow', 'fieldwork_heading', 'fieldwork_sub', 'fieldwork_cta_text', 'fieldwork_cta_url' ),
			'lists'  => 'nb_photo',
			'menu'   => __( 'Photo Cards', 'nation-builders' ),
		),
		'services'        => array(
			'label'  => __( 'Services grid', 'nation-builders' ),
			'icon'   => 'eicon-posts-grid',
			'fields' => array( 'services_eyebrow', 'services_heading', 'services_sub', 'services_fine' ),
			'lists'  => 'nb_service',
			'menu'   => __( 'Services', 'nation-builders' ),
		),
		'sectors'         => array(
			'label'  => __( 'Residential & commercial', 'nation-builders' ),
			'icon'   => 'eicon-columns',
			'fields' => array( 'sectors_heading', 'sector_one_title', 'sector_one_body', 'sector_two_title', 'sector_two_body' ),
		),
		'apprenticeships' => array(
			'label'  => __( 'Apprenticeship pathways', 'nation-builders' ),
			'icon'   => 'eicon-steps',
			'fields' => array( 'apprentice_eyebrow', 'apprentice_heading', 'apprentice_sub', 'stage_one', 'stage_two', 'stage_three', 'stage_four', 'apprentice_fine', 'apprentice_cta_one', 'apprentice_cta_two' ),
			'lists'  => 'nb_pathway',
			'menu'   => __( 'Pathways', 'nation-builders' ),
		),
		'technology'      => array(
			'label'  => __( 'Technology', 'nation-builders' ),
			'icon'   => 'eicon-video-camera',
			'fields' => array( 'technology_eyebrow', 'technology_heading', 'technology_sub' ),
			'lists'  => 'nb_photo',
			'menu'   => __( 'Photo Cards', 'nation-builders' ),
		),
		'quality'         => array(
			'label'  => __( 'How we work', 'nation-builders' ),
			'icon'   => 'eicon-check-circle',
			'fields' => array( 'quality_eyebrow', 'quality_heading', 'quality_sub', 'quality_one_title', 'quality_one_body', 'quality_two_title', 'quality_two_body', 'quality_three_title', 'quality_three_body', 'quality_four_title', 'quality_four_body' ),
		),
		'faq'             => array(
			'label'  => __( 'Project questions', 'nation-builders' ),
			'icon'   => 'eicon-help-o',
			'fields' => array( 'faq_eyebrow', 'faq_heading' ),
			'lists'  => 'nb_faq',
			'menu'   => __( 'FAQs', 'nation-builders' ),
		),
		'contact'         => array(
			'label'  => __( 'Contact & inquiry form', 'nation-builders' ),
			'icon'   => 'eicon-form-horizontal',
			'fields' => array( 'contact_eyebrow', 'contact_heading', 'contact_sub', 'contact_note' ),
		),
	);
}

/** A panel category of the theme's own. */
add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category(
			'nation-builders',
			array(
				'title' => __( 'Nation Builders', 'nation-builders' ),
				'icon'  => 'eicon-parallax',
			)
		);
	}
);

/** Register one widget per section. */
add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {
		require_once get_template_directory() . '/inc/elementor/class-section-widget.php';

		foreach ( nation_builders_elementor_sections() as $slug => $spec ) {
			$widgets_manager->register(
				new Nation_Builders_Section_Widget(
					array(),
					array(
						'nb_slug'       => $slug,
						'nb_label'      => $spec['label'],
						'nb_icon'       => $spec['icon'],
						'nb_fields'     => isset( $spec['fields'] ) ? $spec['fields'] : array(),
						'nb_images'     => isset( $spec['images'] ) ? $spec['images'] : array(),
						'nb_lists'      => isset( $spec['lists'] ) ? $spec['lists'] : '',
						'nb_lists_menu' => isset( $spec['menu'] ) ? $spec['menu'] : '',
					)
				)
			);
		}
	}
);

/** A small sheet that keeps the bands full-bleed and dresses Elementor's own widgets. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! nation_builders_elementor_active() ) {
			return;
		}

		wp_enqueue_style(
			'nation-builders-elementor',
			get_template_directory_uri() . '/assets/css/elementor.css',
			array( 'nation-builders' ),
			NATION_BUILDERS_VERSION
		);
	},
	20
);

/**
 * Write the theme's palette and type into Elementor's active kit, so anything
 * built alongside the sections matches them.
 *
 * Runs once. Whatever the owner changes afterwards in Site Settings is theirs
 * and is never overwritten.
 */
add_action(
	'elementor/init',
	function () {
		if ( get_option( 'nation_builders_kit_seeded' ) ) {
			return;
		}

		/*
		 * Writing to the kit is a privileged save: Elementor runs its own
		 * capability check inside update_settings() and throws when it
		 * fails. On the front end nobody is logged in, so it always fails —
		 * and an uncaught throw there takes the whole site down with a 500.
		 * Only attempt it from wp-admin, for a user who may, and catch
		 * anything that still goes wrong. A palette is a nicety; it is never
		 * worth an error page.
		 */
		if ( ! is_admin() || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		$plugin = \Elementor\Plugin::$instance;

		if ( empty( $plugin->kits_manager ) ) {
			return;
		}

		$kit = $plugin->kits_manager->get_active_kit();

		if ( ! $kit || ! method_exists( $kit, 'update_settings' ) ) {
			return;
		}

		try {
			$kit->update_settings(
			array(
				'system_colors'     => array(
					array(
						'_id'   => 'primary',
						'title' => __( 'Navy', 'nation-builders' ),
						'color' => '#101e2b',
					),
					array(
						'_id'   => 'secondary',
						'title' => __( 'Ink', 'nation-builders' ),
						'color' => '#132334',
					),
					array(
						'_id'   => 'text',
						'title' => __( 'Muted', 'nation-builders' ),
						'color' => '#52616e',
					),
					array(
						'_id'   => 'accent',
						'title' => __( 'Amber', 'nation-builders' ),
						'color' => '#ffab42',
					),
				),
				'custom_colors'     => array(
					array(
						'_id'   => 'nbpaper',
						'title' => __( 'Paper', 'nation-builders' ),
						'color' => '#f7f6f2',
					),
					array(
						'_id'   => 'nbdeep',
						'title' => __( 'Deep', 'nation-builders' ),
						'color' => '#0a1520',
					),
					array(
						'_id'   => 'nbline',
						'title' => __( 'Border', 'nation-builders' ),
						'color' => '#dce0df',
					),
				),
				'system_typography' => array(
					array(
						'_id'                    => 'primary',
						'title'                  => __( 'Headline', 'nation-builders' ),
						'typography_typography'  => 'custom',
						'typography_font_family' => 'Inter',
						'typography_font_weight' => '800',
					),
					array(
						'_id'                    => 'secondary',
						'title'                  => __( 'Subheading', 'nation-builders' ),
						'typography_typography'  => 'custom',
						'typography_font_family' => 'Inter',
						'typography_font_weight' => '700',
					),
					array(
						'_id'                    => 'text',
						'title'                  => __( 'Body', 'nation-builders' ),
						'typography_typography'  => 'custom',
						'typography_font_family' => 'Inter',
						'typography_font_weight' => '400',
					),
					array(
						'_id'                    => 'accent',
						'title'                  => __( 'Body emphasis', 'nation-builders' ),
						'typography_typography'  => 'custom',
						'typography_font_family' => 'Inter',
						'typography_font_weight' => '600',
					),
				),
			)
			);
		} catch ( \Throwable $e ) {
			// Elementor refused the write. Leave its defaults alone and do
			// not try again on every admin page load.
			update_option( 'nation_builders_kit_seeded', 1 );

			return;
		}

		update_option( 'nation_builders_kit_seeded', 1 );
	},
	20
);

/**
 * Take the front page back when a builder has emptied it.
 *
 * Elementor replaces the theme's template through template_include whenever
 * a page carries one of its page templates, and it does so after WordPress
 * has already chosen front-page.php. If that page then holds no widgets, the
 * visitor gets a header, a gap and a footer — a blank home page, which is
 * never what anyone intended.
 *
 * In exactly that case, and only then, the theme takes its template back. The
 * admin notice still explains what happened and offers to put the page on the
 * default template for good, so this is a safety net rather than a cure.
 *
 * Deliberately skipped while the Elementor editor is open: the editor has to
 * be able to work on an empty page, or there is nowhere to drop a widget.
 *
 * @param string $template Template chosen so far.
 * @return string
 */
function nation_builders_reclaim_front_page( $template ) {
	if ( is_admin() || ! is_front_page() ) {
		return $template;
	}

	if ( nation_builders_elementor_editing() ) {
		return $template;
	}

	$front_id = (int) get_option( 'page_on_front' );

	if ( ! $front_id || nation_builders_elementor_has_content( $front_id ) ) {
		return $template;
	}

	// Only when a builder really has taken the template over.
	if ( ! function_exists( 'nation_builders_blocking_front_template' )
		|| '' === nation_builders_blocking_front_template() ) {
		return $template;
	}

	$own = locate_template( 'front-page.php' );

	return $own ? $own : $template;
}
add_filter( 'template_include', 'nation_builders_reclaim_front_page', 999 );

/**
 * Replace a builder's empty output on the front page with the theme's sections.
 *
 * The last line of defence, behind the two checks that run before anything
 * is drawn: that the data names a widget at all, and that Elementor still
 * has that widget registered. Those catch the common leftovers, but neither
 * can know whether a widget that does exist will put anything on the screen
 * — one with no text set, or whose own conditions hide it, draws nothing.
 *
 * So this judges the finished output. Every widget Elementor draws carries a
 * data-widget_type attribute; if the content has none of those and no text
 * either, there is nothing on the page, and the theme's sections go in rather
 * than a blank space.
 *
 * @param string $content Post content, after the builder has had it.
 * @return string
 */
function nation_builders_fill_blank_front_page( $content ) {
	if ( is_admin() || ! is_front_page() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	// The editor must be able to work on an empty page.
	if ( nation_builders_elementor_editing() ) {
		return $content;
	}

	/*
	 * Only when a builder owns the template; left to itself the theme renders
	 * front-page.php and never reaches here. Deliberately the raw check, not
	 * nation_builders_blocking_front_template(), which excuses a page whose
	 * stored data claims widgets — that is precisely the case this is here
	 * to catch, so it must not be excused before the output is seen.
	 */
	if ( ! function_exists( 'nation_builders_front_page_builder_template' )
		|| '' === nation_builders_front_page_builder_template() ) {
		return $content;
	}

	if ( false !== strpos( (string) $content, 'data-widget_type' ) ) {
		return $content;
	}

	if ( '' !== trim( wp_strip_all_tags( (string) $content ) ) ) {
		return $content;
	}

	ob_start();
	nation_builders_render_sections();
	$sections = ob_get_clean();

	return $sections ? $sections : $content;
}
add_filter( 'the_content', 'nation_builders_fill_blank_front_page', 999 );
