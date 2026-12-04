<?php
/**
 * Customizer: every piece of section copy on the front page.
 *
 * Repeating content (services, photo cards, pathways, FAQs) lives in the
 * custom post types instead. What is here is the one-off copy — headings,
 * eyebrows, intro paragraphs, the legal fine print and the hero images.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * The Customizer layout: sections, and the fields inside each.
 *
 * Field types: text, textarea, html (limited markup allowed), url, image,
 * checkbox.
 *
 * @return array<string,array<string,mixed>>
 */
function nation_builders_customizer_schema() {
	return array(
		'nb_brand'        => array(
			'title'  => __( 'Brand', 'nation-builders' ),
			'fields' => array(
				'brand_name'    => array( 'label' => __( 'Wordmark', 'nation-builders' ) ),
				'brand_tagline' => array( 'label' => __( 'Wordmark subtitle', 'nation-builders' ) ),
			),
		),
		'nb_hero'         => array(
			'title'  => __( 'Hero', 'nation-builders' ),
			'fields' => array(
				'hero_eyebrow'              => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'hero_heading'              => array(
					'label' => __( 'Heading', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'hero_slogan'               => array( 'label' => __( 'Slogan', 'nation-builders' ) ),
				'hero_slogan_accent'        => array( 'label' => __( 'Slogan, highlighted half', 'nation-builders' ) ),
				'hero_intro'                => array(
					'label' => __( 'Introduction', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'hero_main_image'           => array(
					'label' => __( 'Main photograph', 'nation-builders' ),
					'type'  => 'image',
				),
				'hero_main_caption_eyebrow' => array( 'label' => __( 'Main photo overline', 'nation-builders' ) ),
				'hero_main_caption'         => array(
					'label' => __( 'Main photo caption', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'Each line becomes its own line of text.', 'nation-builders' ),
				),
				'hero_lab_image'            => array(
					'label' => __( 'Second photograph', 'nation-builders' ),
					'type'  => 'image',
				),
				'hero_lab_label'            => array( 'label' => __( 'Second photo label', 'nation-builders' ) ),
				'hero_people_image'         => array(
					'label' => __( 'Third photograph', 'nation-builders' ),
					'type'  => 'image',
				),
				'hero_people_label'         => array( 'label' => __( 'Third photo label', 'nation-builders' ) ),
				'hero_link_one_text'        => array( 'label' => __( 'First link text', 'nation-builders' ) ),
				'hero_link_one_url'         => array(
					'label' => __( 'First link URL', 'nation-builders' ),
					'type'  => 'url',
				),
				'hero_link_two_text'        => array( 'label' => __( 'Second link text', 'nation-builders' ) ),
				'hero_link_two_url'         => array(
					'label' => __( 'Second link URL', 'nation-builders' ),
					'type'  => 'url',
				),
				'strip_one'                 => array( 'label' => __( 'Strip item 1', 'nation-builders' ) ),
				'strip_two'                 => array( 'label' => __( 'Strip item 2', 'nation-builders' ) ),
				'strip_three'               => array( 'label' => __( 'Strip item 3', 'nation-builders' ) ),
			),
		),
		'nb_mission'      => array(
			'title'  => __( 'Our community', 'nation-builders' ),
			'fields' => array(
				'mission_eyebrow'           => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'mission_heading'           => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'mission_heading_accent'    => array( 'label' => __( 'Heading, highlighted half', 'nation-builders' ) ),
				'mission_sub'               => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'mission_body'              => array(
					'label' => __( 'Body paragraph', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'mission_image'             => array(
					'label' => __( 'Photograph', 'nation-builders' ),
					'type'  => 'image',
				),
				'mission_image_position'    => array(
					'label' => __( 'Photograph focal point', 'nation-builders' ),
					'help'  => __( 'A CSS object-position value, e.g. “center 58%”.', 'nation-builders' ),
				),
				'mission_figure_caption'    => array( 'label' => __( 'Photograph caption', 'nation-builders' ) ),
				'team_eyebrow'              => array( 'label' => __( 'Personnel eyebrow', 'nation-builders' ) ),
				'team_heading'              => array(
					'label' => __( 'Personnel heading', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'team_description'          => array(
					'label' => __( 'Personnel description', 'nation-builders' ),
					'type'  => 'html',
					'help'  => __( 'Basic formatting such as <strong> is allowed.', 'nation-builders' ),
				),
				'principles_heading'        => array(
					'label' => __( 'Principles heading', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'principle_one_title'       => array( 'label' => __( 'Principle 1 title', 'nation-builders' ) ),
				'principle_one_body'        => array(
					'label' => __( 'Principle 1 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'principle_two_title'       => array( 'label' => __( 'Principle 2 title', 'nation-builders' ) ),
				'principle_two_body'        => array(
					'label' => __( 'Principle 2 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'principle_three_title'     => array( 'label' => __( 'Principle 3 title', 'nation-builders' ) ),
				'principle_three_body'      => array(
					'label' => __( 'Principle 3 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
			),
		),
		'nb_founder'      => array(
			'title'       => __( 'Founder', 'nation-builders' ),
			'description' => __( 'Leave the biography empty and the section shows the name, role and photograph alone.', 'nation-builders' ),
			'fields'      => array(
				'founder_eyebrow'        => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'founder_heading'        => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'founder_role'           => array( 'label' => __( 'Role', 'nation-builders' ) ),
				'founder_image'          => array(
					'label' => __( 'Photograph', 'nation-builders' ),
					'type'  => 'image',
				),
				'founder_image_position' => array(
					'label' => __( 'Photograph focal point', 'nation-builders' ),
					'help'  => __( 'A CSS object-position value, e.g. "center 20%". Lower the percentage to show more of the top of the picture.', 'nation-builders' ),
				),
				'founder_bio'            => array(
					'label' => __( 'Biography', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'One paragraph per line. Empty by default, so nothing is claimed that has not been written here.', 'nation-builders' ),
				),
				'founder_quote'          => array(
					'label' => __( 'Pull quote', 'nation-builders' ),
					'help'  => __( 'The highlighted line beside the photograph. Clear it to hide it.', 'nation-builders' ),
				),
			),
		),
		'nb_fieldwork'    => array(
			'title'  => __( 'Our training', 'nation-builders' ),
			'fields' => array(
				'fieldwork_eyebrow'  => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'fieldwork_heading'  => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'fieldwork_sub'      => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'fieldwork_cta_text' => array( 'label' => __( 'Button text', 'nation-builders' ) ),
				'fieldwork_cta_url'  => array(
					'label' => __( 'Button URL', 'nation-builders' ),
					'type'  => 'url',
				),
			),
		),
		'nb_services'     => array(
			'title'       => __( 'Services', 'nation-builders' ),
			'description' => __( 'The cards themselves are edited under Services in the admin menu.', 'nation-builders' ),
			'fields'      => array(
				'services_eyebrow' => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'services_heading' => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'services_sub'     => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'services_fine'    => array(
					'label' => __( 'Fine print', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'sectors_heading'  => array( 'label' => __( 'Sectors heading', 'nation-builders' ) ),
				'sector_one_title' => array( 'label' => __( 'Sector 1 title', 'nation-builders' ) ),
				'sector_one_body'  => array(
					'label' => __( 'Sector 1 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'sector_two_title' => array( 'label' => __( 'Sector 2 title', 'nation-builders' ) ),
				'sector_two_body'  => array(
					'label' => __( 'Sector 2 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
			),
		),
		'nb_apprentice'   => array(
			'title'       => __( 'Apprenticeships', 'nation-builders' ),
			'description' => __( 'The two pathway cards are edited under Pathways in the admin menu.', 'nation-builders' ),
			'fields'      => array(
				'apprentice_eyebrow' => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'apprentice_heading' => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'apprentice_sub'     => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'stage_one'          => array( 'label' => __( 'Stage 1', 'nation-builders' ) ),
				'stage_two'          => array( 'label' => __( 'Stage 2', 'nation-builders' ) ),
				'stage_three'        => array( 'label' => __( 'Stage 3', 'nation-builders' ) ),
				'stage_four'         => array( 'label' => __( 'Stage 4', 'nation-builders' ) ),
				'apprentice_fine'    => array(
					'label' => __( 'Fine print', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'apprentice_cta_one' => array( 'label' => __( 'First button text', 'nation-builders' ) ),
				'apprentice_cta_two' => array( 'label' => __( 'Second button text', 'nation-builders' ) ),
			),
		),
		'nb_technology'   => array(
			'title'       => __( 'Technology', 'nation-builders' ),
			'description' => __( 'The three cards are edited under Photo Cards in the admin menu.', 'nation-builders' ),
			'fields'      => array(
				'technology_eyebrow' => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'technology_heading' => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'technology_sub'     => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
			),
		),
		'nb_quality'      => array(
			'title'  => __( 'How we work', 'nation-builders' ),
			'fields' => array(
				'quality_eyebrow'     => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'quality_heading'     => array(
					'label' => __( 'Heading', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'quality_sub'         => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'quality_one_title'   => array( 'label' => __( 'Item 1 title', 'nation-builders' ) ),
				'quality_one_body'    => array(
					'label' => __( 'Item 1 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'quality_two_title'   => array( 'label' => __( 'Item 2 title', 'nation-builders' ) ),
				'quality_two_body'    => array(
					'label' => __( 'Item 2 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'quality_three_title' => array( 'label' => __( 'Item 3 title', 'nation-builders' ) ),
				'quality_three_body'  => array(
					'label' => __( 'Item 3 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'quality_four_title'  => array( 'label' => __( 'Item 4 title', 'nation-builders' ) ),
				'quality_four_body'   => array(
					'label' => __( 'Item 4 text', 'nation-builders' ),
					'type'  => 'textarea',
				),
			),
		),
		'nb_faq_section'  => array(
			'title'       => __( 'Project questions', 'nation-builders' ),
			'description' => __( 'The questions and answers are edited under FAQs in the admin menu.', 'nation-builders' ),
			'fields'      => array(
				'faq_eyebrow' => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'faq_heading' => array( 'label' => __( 'Heading', 'nation-builders' ) ),
			),
		),
		'nb_contact'      => array(
			'title'  => __( 'Contact', 'nation-builders' ),
			'fields' => array(
				'contact_eyebrow'        => array( 'label' => __( 'Eyebrow', 'nation-builders' ) ),
				'contact_heading'        => array( 'label' => __( 'Heading', 'nation-builders' ) ),
				'contact_sub'            => array(
					'label' => __( 'Standfirst', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'contact_note'           => array(
					'label' => __( 'Service note', 'nation-builders' ),
					'type'  => 'html',
				),
				'contact_email'          => array(
					'label' => __( 'Send inquiries to', 'nation-builders' ),
					'help'  => __( 'The address every inquiry is emailed to. Leave empty to use the site administrator address under Settings → General.', 'nation-builders' ),
				),
				'contact_autoreply'      => array(
					'label' => __( 'Email the sender a confirmation', 'nation-builders' ),
					'type'  => 'checkbox',
					'help'  => __( 'An acknowledgement to the person who filled the form, separate from the copy sent to you. Replies to it come back to you.', 'nation-builders' ),
				),
				'contact_autoreply_subject' => array(
					'label' => __( 'Confirmation subject', 'nation-builders' ),
					'help'  => __( 'You can use {brand}, {name} and {type}.', 'nation-builders' ),
				),
				'contact_autoreply_body' => array(
					'label' => __( 'Confirmation message', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'You can use {name}, {brand}, {type} and {details}, which is replaced by what they wrote.', 'nation-builders' ),
				),
				'contact_success'        => array(
					'label' => __( 'Thank-you message', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'Shown above the form after a successful send.', 'nation-builders' ),
				),
				'contact_fine'           => array(
					'label' => __( 'Fine print under the form', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'contact_form_shortcode' => array(
					'label' => __( 'Form shortcode', 'nation-builders' ),
					'help'  => __( 'Only needed to replace the theme\'s own form with Contact Form 7 or WPForms, e.g. [contact-form-7 id="42"]. Leave empty and the theme handles the form itself.', 'nation-builders' ),
				),
			),
		),
		'nb_footer'       => array(
			'title'  => __( 'Footer', 'nation-builders' ),
			'fields' => array(
				'footer_text' => array(
					'label' => __( 'Footer text', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'Each line becomes its own line of text.', 'nation-builders' ),
				),
			),
		),
		'nb_schema'       => array(
			'title'       => __( 'Search engines', 'nation-builders' ),
			'description' => __( 'The front page title and description, plus the Electrician and FAQPage schema.org data describing the business and its services. All of this stands aside automatically if an SEO plugin is activated.', 'nation-builders' ),
			'fields'      => array(
				'seo_title'          => array(
					'label' => __( 'Front page title', 'nation-builders' ),
					'help'  => __( 'Shown in the browser tab and in search results.', 'nation-builders' ),
				),
				'seo_description'    => array(
					'label' => __( 'Front page description', 'nation-builders' ),
					'type'  => 'textarea',
					'help'  => __( 'The search result snippet. Around 155 characters works best.', 'nation-builders' ),
				),
				'schema_enabled'     => array(
					'label' => __( 'Publish structured data', 'nation-builders' ),
					'type'  => 'checkbox',
				),
				'schema_description' => array(
					'label' => __( 'Business description', 'nation-builders' ),
					'type'  => 'textarea',
				),
				'schema_area_served' => array( 'label' => __( 'City served', 'nation-builders' ) ),
				'schema_region'      => array( 'label' => __( 'State or region', 'nation-builders' ) ),
				'schema_telephone'   => array(
					'label' => __( 'Telephone', 'nation-builders' ),
					'help'  => __( 'Optional. Omitted from the structured data when empty.', 'nation-builders' ),
				),
				'schema_street'      => array(
					'label' => __( 'Street address', 'nation-builders' ),
					'help'  => __( 'Optional.', 'nation-builders' ),
				),
				'schema_postal_code' => array(
					'label' => __( 'Postal code', 'nation-builders' ),
					'help'  => __( 'Optional.', 'nation-builders' ),
				),
			),
		),
	);
}

/**
 * The label and type of one Customizer field, by key.
 *
 * The Elementor widgets read this so their controls carry the same wording
 * and the same kind of input as the Customizer, instead of a second list
 * that would drift from it.
 *
 * @param string $key Field key without the nb_ prefix.
 * @return array{label:string,type:string,help:string}|null
 */
function nation_builders_field_spec( $key ) {
	static $index = null;

	if ( null === $index ) {
		$index = array();

		foreach ( nation_builders_customizer_schema() as $section ) {
			foreach ( $section['fields'] as $field_key => $field ) {
				$index[ $field_key ] = array(
					'label' => $field['label'],
					'type'  => isset( $field['type'] ) ? $field['type'] : 'text',
					'help'  => isset( $field['help'] ) ? $field['help'] : '',
				);
			}
		}
	}

	return isset( $index[ $key ] ) ? $index[ $key ] : null;
}

/**
 * Register the panel, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function nation_builders_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'nb_content',
		array(
			'title'       => __( 'Nation Builders content', 'nation-builders' ),
			'description' => __( 'The copy and photographs used across the one-page site.', 'nation-builders' ),
			'priority'    => 20,
		)
	);

	$priority = 10;

	foreach ( nation_builders_customizer_schema() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'       => $section['title'],
				'description' => isset( $section['description'] ) ? $section['description'] : '',
				'panel'       => 'nb_content',
				'priority'    => $priority,
			)
		);

		$priority += 10;

		foreach ( $section['fields'] as $key => $field ) {
			$type     = isset( $field['type'] ) ? $field['type'] : 'text';
			$setting  = 'nb_' . $key;
			$is_image = ( 'image' === $type );

			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => $is_image ? '' : nation_builders_default( $key ),
					'sanitize_callback' => nation_builders_sanitize_callback( $type ),
					'transport'         => 'refresh',
					'capability'        => 'edit_theme_options',
				)
			);

			if ( $is_image ) {
				$wp_customize->add_control(
					new WP_Customize_Media_Control(
						$wp_customize,
						$setting,
						array(
							'section'     => $section_id,
							'label'       => $field['label'],
							'description' => isset( $field['help'] ) ? $field['help'] : '',
							'mime_type'   => 'image',
						)
					)
				);

				continue;
			}

			$control_type = 'text';

			if ( 'textarea' === $type || 'html' === $type ) {
				$control_type = 'textarea';
			} elseif ( 'url' === $type ) {
				$control_type = 'text';
			} elseif ( 'checkbox' === $type ) {
				$control_type = 'checkbox';
			}

			$wp_customize->add_control(
				$setting,
				array(
					'section'     => $section_id,
					'label'       => $field['label'],
					'description' => isset( $field['help'] ) ? $field['help'] : '',
					'type'        => $control_type,
				)
			);
		}
	}
}
add_action( 'customize_register', 'nation_builders_customize_register' );

/**
 * The sanitize callback for a field type.
 *
 * @param string $type Field type.
 * @return string Callback name.
 */
function nation_builders_sanitize_callback( $type ) {
	switch ( $type ) {
		case 'textarea':
			return 'nation_builders_sanitize_textarea';
		case 'html':
			return 'wp_kses_post';
		case 'url':
			return 'nation_builders_sanitize_link';
		case 'image':
			return 'absint';
		case 'checkbox':
			return 'nation_builders_sanitize_checkbox';
		default:
			return 'sanitize_text_field';
	}
}

/**
 * Keep line breaks but strip tags.
 *
 * @param string $value Raw value.
 * @return string
 */
function nation_builders_sanitize_textarea( $value ) {
	return sanitize_textarea_field( (string) $value );
}

/**
 * Allow both ordinary URLs and same-page anchors such as "#contact".
 *
 * @param string $value Raw value.
 * @return string
 */
function nation_builders_sanitize_link( $value ) {
	$value = trim( (string) $value );

	if ( '' !== $value && '#' === $value[0] ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}

	return esc_url_raw( $value );
}

/**
 * Normalize a checkbox to "1" or "".
 *
 * @param mixed $value Raw value.
 * @return string
 */
function nation_builders_sanitize_checkbox( $value ) {
	return ( $value && 'false' !== $value ) ? '1' : '';
}
