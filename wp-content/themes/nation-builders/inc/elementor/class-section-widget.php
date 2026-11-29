<?php
/**
 * One Elementor widget per section of the site.
 *
 * Rather than eleven near-identical classes there is one class told which
 * section it is. It renders the same template part the front page uses, so a
 * section cannot drift between the two: fix it once and both change.
 *
 * Each widget carries the site's own wording as its defaults, so dropping one
 * onto a page gives a finished block straight away. Anything typed into the
 * widget applies to that placement only, and clearing a field falls back to
 * the site-wide wording from the Customizer.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * A section of the Nation Builders design, as an Elementor widget.
 */
class Nation_Builders_Section_Widget extends \Elementor\Widget_Base {

	/**
	 * Section slug, matching the template part name.
	 *
	 * @var string
	 */
	private $slug = '';

	/**
	 * Widget label in the panel.
	 *
	 * @var string
	 */
	private $label = '';

	/**
	 * Elementor icon class.
	 *
	 * @var string
	 */
	private $icon = 'eicon-section';

	/**
	 * Customizer keys exposed as text controls.
	 *
	 * @var string[]
	 */
	private $fields = array();

	/**
	 * Customizer keys exposed as image controls.
	 *
	 * @var string[]
	 */
	private $images = array();

	/**
	 * Post type this section lists, or '' when it lists nothing.
	 *
	 * @var string
	 */
	private $lists = '';

	/**
	 * Where that list is edited, for the panel note.
	 *
	 * @var string
	 */
	private $lists_menu = '';

	/**
	 * Build the widget from the spec passed at registration.
	 *
	 * @param array      $data Elementor widget data.
	 * @param array|null $args Registration arguments; this theme's keys ride along.
	 */
	public function __construct( $data = array(), $args = null ) {
		$this->slug       = isset( $args['nb_slug'] ) ? $args['nb_slug'] : '';
		$this->label      = isset( $args['nb_label'] ) ? $args['nb_label'] : '';
		$this->icon       = isset( $args['nb_icon'] ) ? $args['nb_icon'] : 'eicon-section';
		$this->fields     = isset( $args['nb_fields'] ) ? $args['nb_fields'] : array();
		$this->images     = isset( $args['nb_images'] ) ? $args['nb_images'] : array();
		$this->lists      = isset( $args['nb_lists'] ) ? $args['nb_lists'] : '';
		$this->lists_menu = isset( $args['nb_lists_menu'] ) ? $args['nb_lists_menu'] : '';

		parent::__construct( $data, $args );
	}

	/**
	 * Widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'nb-' . $this->slug;
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return $this->label;
	}

	/**
	 * Panel icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return $this->icon;
	}

	/**
	 * Panel category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'nation-builders' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'nation builders', 'section', $this->slug );
	}

	/**
	 * The sections are full-bleed bands that style themselves, so Elementor
	 * must not wrap them in a content width.
	 *
	 * @return string
	 */
	public function get_html_wrapper_class() {
		return 'elementor-widget elementor-widget-' . $this->get_name() . ' nb-section-widget';
	}

	/**
	 * The control name for a Customizer key.
	 *
	 * @param string $key Field key.
	 * @return string
	 */
	private function control_name( $key ) {
		return 'nb_' . $key;
	}

	/**
	 * Register the panel controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'nb_content',
			array(
				'label' => __( 'Content', 'nation-builders' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'nb_intro',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Leave a field empty to use the site-wide wording from the Customizer. Anything typed here applies to this placement only.', 'nation-builders' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		foreach ( $this->fields as $key ) {
			$spec = nation_builders_field_spec( $key );

			if ( ! $spec ) {
				continue;
			}

			$control = array(
				'label'       => $spec['label'],
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => nation_builders_default( $key ),
				'label_block' => true,
			);

			if ( 'textarea' === $spec['type'] || 'html' === $spec['type'] ) {
				$control['type'] = \Elementor\Controls_Manager::TEXTAREA;
				$control['rows'] = 4;
			}

			if ( 'url' === $spec['type'] ) {
				$control['type'] = \Elementor\Controls_Manager::TEXT;
			}

			if ( $spec['help'] ) {
				$control['description'] = $spec['help'];
			}

			$this->add_control( $this->control_name( $key ), $control );
		}

		foreach ( $this->images as $key ) {
			$spec = nation_builders_field_spec( $key );

			$this->add_control(
				$this->control_name( $key ),
				array(
					'label'   => $spec ? $spec['label'] : $key,
					'type'    => \Elementor\Controls_Manager::MEDIA,
					'default' => array( 'url' => '' ),
				)
			);
		}

		if ( $this->lists ) {
			$this->add_control(
				'nb_limit',
				array(
					'label'       => __( 'How many to show', 'nation-builders' ),
					'type'        => \Elementor\Controls_Manager::NUMBER,
					'min'         => 0,
					'step'        => 1,
					'default'     => '',
					'description' => sprintf(
						/* translators: %s: admin menu name, e.g. "Services". */
						__( 'Leave empty for all of them. The entries themselves are edited under %s in the admin menu, so they stay the same everywhere they appear.', 'nation-builders' ),
						$this->lists_menu
					),
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Render the section.
	 */
	protected function render() {
		$settings  = $this->get_settings_for_display();
		$overrides = array();

		foreach ( $this->fields as $key ) {
			$name = $this->control_name( $key );

			if ( ! isset( $settings[ $name ] ) ) {
				continue;
			}

			// Compared against the empty string rather than with empty(),
			// because "0" is a value a field may legitimately hold.
			if ( '' === (string) $settings[ $name ] ) {
				continue;
			}

			$overrides[ $key ] = $settings[ $name ];
		}

		foreach ( $this->images as $key ) {
			$name = $this->control_name( $key );

			if ( empty( $settings[ $name ]['id'] ) ) {
				continue;
			}

			$overrides[ $key ] = (int) $settings[ $name ]['id'];
		}

		if ( $this->lists && isset( $settings['nb_limit'] ) && '' !== (string) $settings['nb_limit'] ) {
			$overrides[ $this->slug . '_limit' ] = (int) $settings['nb_limit'];
		}

		$previous = nation_builders_set_overrides( $overrides );

		/*
		 * In the builder each section is one widget, and its edit handle sits
		 * at the far right of a full-width band where it is easy to miss, so
		 * the section says what it is. Never rendered on the live site.
		 */
		if ( nation_builders_elementor_editing() ) {
			printf(
				'<span class="nb-edit-badge" aria-hidden="true">%s</span>',
				esc_html(
					sprintf(
						/* translators: %s: section name, e.g. "Services". */
						__( '%s — click to edit this section', 'nation-builders' ),
						$this->label
					)
				)
			);
		}

		get_template_part( 'template-parts/' . $this->slug );

		nation_builders_set_overrides( $previous );
	}

	/*
	 * render_plain_content() is deliberately not overridden. Elementor uses it
	 * on save to write the widget's text into post_content, which is what
	 * keeps builder pages findable by WordPress search and excerpts.
	 */
}
