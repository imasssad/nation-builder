<?php
/**
 * Default content, transcribed from the source HTML.
 *
 * These arrays are the single source of truth for two things: the posts
 * created the first time the theme is activated, and the default values of
 * the Customizer fields. Once the site is live the editor's copy in wp-admin
 * wins — nothing here is read again except as a fallback for an empty field.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * The sixteen services shown in the service grid.
 *
 * @return array<int,array<string,mixed>>
 */
function nation_builders_default_services() {
	return array(
		array(
			'icon'    => 'home',
			'title'   => 'Complete wiring & rewiring',
			'summary' => 'Complete or partial rewiring for older homes, rowhouses, new construction and additions.',
			'tag'     => 'Residential / Commercial',
			'items'   => array(
				'Whole-house rewiring',
				'New construction and additions',
				'Partial rewiring and circuit replacement',
				'Rough-in, trim-out and device installation',
			),
		),
		array(
			'icon'    => 'panel',
			'title'   => 'Electrical service & panels',
			'summary' => 'Plan new service lines, electrical panel replacements and capacity upgrades around your property’s electrical needs.',
			'tag'     => 'Power infrastructure',
			'items'   => array(
				'New service entrances and feeders',
				'Panel replacements and service upgrades',
				'Meter bases and disconnects',
				'Grounding, bonding and surge protection',
			),
		),
		array(
			'icon'    => 'building',
			'title'   => 'Commercial electrical construction',
			'summary' => 'Power distribution, tenant fit-outs and electrical infrastructure for commercial construction and renovations.',
			'tag'     => 'Commercial',
			'items'   => array(
				'Tenant fit-outs and building renovations',
				'Conduit, raceways and cable systems',
				'Three-phase power and distribution',
				'Switchgear, transformers and panelboards',
			),
		),
		array(
			'icon'    => 'light',
			'title'   => 'Lighting & controls',
			'summary' => 'Install lighting fixtures, LED upgrades, exterior lighting and compatible lighting controls.',
			'tag'     => 'Residential / Commercial',
			'items'   => array(
				'Interior and exterior lighting',
				'LED retrofits and energy-efficient fixtures',
				'Parking lot and site lighting',
				'Occupancy sensors and dimming controls',
			),
		),
		array(
			'icon'    => 'fire',
			'title'   => 'Fire alarm & life safety',
			'summary' => 'Fire alarm wiring, detection and notification devices, emergency lighting and specialty coordination.',
			'tag'     => 'Life safety',
			'items'   => array(
				'Fire alarm installation and upgrades',
				'Detection and notification devices',
				'Emergency and exit lighting',
				'System testing and specialty coordination',
			),
		),
		array(
			'icon'    => 'shield',
			'title'   => 'Security & access control',
			'summary' => 'Camera systems, intrusion alarms, intercoms, door access and connected security infrastructure.',
			'tag'     => 'Low voltage / Security',
			'items'   => array(
				'Video surveillance and CCTV',
				'Intrusion alarm systems',
				'Door access and intercom systems',
				'Integrated building security',
			),
		),
		array(
			'icon'    => 'smart',
			'title'   => 'Smart homes & buildings',
			'summary' => 'Smart lighting, home automation and connected building controls for modern properties.',
			'tag'     => 'Connected technology',
			'items'   => array(
				'Smart lighting and thermostats',
				'Connected switches and devices',
				'Home automation and controls',
				'Building automation integration',
			),
		),
		array(
			'icon'    => 'screen',
			'title'   => 'Entertainment & audiovisual',
			'summary' => 'Home theater, media room, whole-home audio and commercial audiovisual wiring.',
			'tag'     => 'Residential / Commercial',
			'items'   => array(
				'Home theaters and media rooms',
				'Whole-home audio and speaker wiring',
				'Conference room and display systems',
				'AV infrastructure and device power',
			),
		),
		array(
			'icon'    => 'network',
			'title'   => 'Data, communications & networking',
			'summary' => 'Structured cabling, Ethernet, data outlets and communications infrastructure.',
			'tag'     => 'Low voltage',
			'items'   => array(
				'Structured cabling and network drops',
				'Ethernet and Wi-Fi infrastructure',
				'Telecommunications pathways',
				'Network racks and cable management',
			),
		),
		array(
			'icon'    => 'ev',
			'title'   => 'Electric vehicle charging',
			'summary' => 'Dedicated EV charging circuits, commercial charging stations and electrical capacity planning.',
			'tag'     => 'Transportation',
			'items'   => array(
				'Home EV charging circuits',
				'Commercial charging infrastructure',
				'Load management and dedicated circuits',
				'Charging station readiness',
			),
		),
		array(
			'icon'    => 'battery',
			'title'   => 'Backup & emergency power',
			'summary' => 'Generator-ready wiring, transfer switches, battery storage and backup electrical systems.',
			'tag'     => 'Resilience',
			'items'   => array(
				'Generator-ready electrical systems',
				'Transfer switch installations',
				'Battery storage electrical integration',
				'UPS and emergency power systems',
			),
		),
		array(
			'icon'    => 'sun',
			'title'   => 'Energy management & solar readiness',
			'summary' => 'Electrical efficiency upgrades, load monitoring, solar readiness and energy management.',
			'tag'     => 'Energy solutions',
			'items'   => array(
				'Energy-efficient electrical upgrades',
				'Electrical monitoring and metering',
				'Solar and storage interconnection support',
				'Demand and load-management controls',
			),
		),
		array(
			'icon'    => 'factory',
			'title'   => 'Equipment & dedicated power',
			'summary' => 'Dedicated electrical connections for HVAC, appliances, motors and commercial equipment.',
			'tag'     => 'Equipment infrastructure',
			'items'   => array(
				'HVAC and mechanical equipment power',
				'Commercial equipment connections',
				'Motor circuits and control wiring',
				'Dedicated appliance and equipment circuits',
			),
		),
		array(
			'icon'    => 'tool',
			'title'   => 'Electrical repairs & maintenance',
			'summary' => 'Troubleshooting, outlet and circuit repair, testing and planned electrical maintenance.',
			'tag'     => 'Service & maintenance',
			'items'   => array(
				'Electrical troubleshooting and diagnostics',
				'Circuit, outlet and switch repairs',
				'Preventive facility maintenance',
				'Electrical testing and service support',
			),
		),
		array(
			'icon'    => 'control',
			'title'   => 'Building systems & modernization',
			'summary' => 'Modernize power infrastructure, building controls and electrical systems in existing buildings.',
			'tag'     => 'Building technology',
			'items'   => array(
				'Electrical infrastructure modernization',
				'Facility controls and automation support',
				'Power quality and capacity assessments',
				'Retrofit planning and phased upgrades',
			),
		),
		array(
			'icon'    => 'bolt',
			'title'   => 'Special projects & electrical planning',
			'summary' => 'Electrical scope planning for property rehabilitation, multifamily projects and community developments.',
			'tag'     => 'Project delivery',
			'items'   => array(
				'Electrical scope and project coordination',
				'Load studies and capacity planning support',
				'Multifamily and community developments',
				'Renovation and restoration projects',
			),
		),
	);
}

/**
 * The two apprenticeship pathways.
 *
 * @return array<int,array<string,mixed>>
 */
function nation_builders_default_pathways() {
	return array(
		array(
			'track'    => 'PATHWAY 01 / RESIDENTIAL',
			'title'    => 'Residential Wireman',
			'intro'    => 'Build the skills to install, repair and modernize electrical systems in homes and residential buildings.',
			'heading'  => 'Core learning & field experience',
			'items'    => array(
				'Electrical theory, tools, math and blueprint reading',
				'Residential branch circuits, receptacles and lighting',
				'New construction rough-in, trim-out and full rewiring',
				'Service equipment, panels, grounding and bonding',
				'Load calculations, troubleshooting and testing',
				'Smart-home systems, EV charging and low-voltage fundamentals',
				'Safety, applicable electrical codes and inspections',
			),
			'career'   => 'Residential apprentice → qualified residential wireman/electrician → service technician or crew leader, subject to local requirements.',
		),
		array(
			'track'    => 'PATHWAY 02 / COMMERCIAL',
			'title'    => 'Commercial Wireman',
			'intro'    => 'Develop the capabilities needed for commercial electrical construction, distribution and building systems.',
			'heading'  => 'Core learning & field experience',
			'items'    => array(
				'Electrical theory, jobsite safety and commercial drawings',
				'Conduit bending, raceways and conductor installation',
				'Three-phase systems, feeders and distribution equipment',
				'Transformers, switchgear and panelboards',
				'Commercial lighting, controls and equipment connections',
				'Fire alarm, access control, data and security fundamentals',
				'Testing, maintenance, troubleshooting and code compliance',
			),
			'career'   => 'Commercial apprentice → qualified commercial/inside wireman → lead electrician, foreperson or electrical supervisor, subject to local requirements.',
		),
	);
}

/**
 * The frequently asked questions.
 *
 * @return array<int,array{question:string,answer:string}>
 */
function nation_builders_default_faqs() {
	return array(
		array(
			'question' => 'Can Nation Builders rewire an older Philadelphia rowhouse?',
			'answer'   => 'Whole-house and partial rewiring are part of our electrical service scope. We can discuss the condition of existing wiring, access to walls and ceilings, the number of circuits and devices, and whether electrical service or panel upgrades should be included in the project.',
		),
		array(
			'question' => 'Do you handle new electrical services and electrical panel upgrades?',
			'answer'   => 'Our scope includes service entrances, feeders, meter bases, disconnects, panel replacement, grounding and bonding. Service capacity and utility coordination are evaluated for the specific property, along with applicable permit and inspection requirements.',
		),
		array(
			'question' => 'Do you offer commercial electrical contracting for building renovations?',
			'answer'   => 'Commercial electrical construction includes tenant fit-outs, distribution systems, conduit and wiring, lighting, equipment connections and building controls. We can discuss plans, phasing and the electrical scope for a renovation or new building.',
		),
		array(
			'question' => 'Can you install fire alarms, security cameras and smart-home systems?',
			'answer'   => 'Our service offering includes fire alarm and life-safety systems, security cameras, access control, intrusion alarms, home automation, entertainment wiring and structured cabling. Specialty systems are subject to the required qualifications, approvals and coordination.',
		),
		array(
			'question' => 'Can you install EV chargers and backup power?',
			'answer'   => 'Residential and commercial EV charging circuits, charging infrastructure, transfer switches, generator-ready wiring and battery integration are within our proposed service scope. An estimate should account for equipment specifications and the building’s available electrical capacity.',
		),
		array(
			'question' => 'How do apprentices participate in customer projects?',
			'answer'   => 'Nation Builders combines classroom instruction, practical skills training and supervised project experience. Apprentices work within their assigned competency and applicable supervision requirements. The professional team is responsible for oversight, quality and coordination with applicable codes and inspection authorities.',
		),
		array(
			'question' => 'How do I request an electrical quote?',
			'answer'   => 'Use any Request Quote button to describe the electrical services you need, your property type, location and project timeline. A detailed description and available drawings or equipment information help establish the scope. The website inquiry currently prepares a summary rather than sending it; online delivery will be enabled when the business contact is connected.',
		),
	);
}

/**
 * Alternative text for each source photograph, keyed by its original id.
 *
 * The ids (2438, 9185, …) are the data-photo values from the source markup.
 * They are kept because they identify which file each card used.
 *
 * @return array<string,string>
 */
function nation_builders_photo_alt_text() {
	return array(
		'founder' => 'Newman Lewis, Founder and President of Nation Builders, beside an open electrical panel',
		'2124' => 'Person demonstrates a wheeled quadruped robot using a controller',
		'2438' => 'Electrical instructor and trainee review installation layout inside a framed building',
		'2446' => 'Trainee uses a measuring tool near wood framing to prepare electrical installation layout',
		'2448' => 'Trainee measures the location of an electrical box during rough-in training',
		'2453' => 'Trainee works near brick masonry and wood framing in a renovation training scene',
		'5536' => 'Digital display, computer and virtual reality headsets in a trades workshop',
		'6730' => 'Two people smiling in hoodies bearing the Nation Builders NB symbol',
		'6972' => 'Students use virtual reality headsets during classroom training',
		'9180' => 'Students in an electrical classroom with electrical practice framing',
		'9185' => 'Students practice circuit wiring at electrical training workbenches',
		'9189' => 'Learners assemble wires, electrical boxes and a light fixture on a training board',
	);
}

/**
 * The photo cards in the "From the classroom to the jobsite" and
 * "Technology-enhanced education" sections.
 *
 * 'section' decides which grid a card appears in. 'position' is the CSS
 * object-position the source applied to that crop, and 'service' preselects
 * a service in the quote form when the card's button is used.
 *
 * @return array<int,array<string,string>>
 */
function nation_builders_default_photos() {
	return array(
		array(
			'photo'    => '9185',
			'section'  => 'fieldwork',
			'title'    => 'Hands-on electrical training',
			'caption'  => 'Practical lab exercises bring electrical theory, tools and wiring methods together.',
			'position' => 'center 66%',
			'service'  => '',
		),
		array(
			'photo'    => '2448',
			'section'  => 'fieldwork',
			'title'    => 'Precision and measurement',
			'caption'  => 'Learning how to locate electrical boxes during rough-in.',
			'position' => 'center 60%',
			'service'  => 'Complete wiring & rewiring',
		),
		array(
			'photo'    => '9189',
			'section'  => 'fieldwork',
			'title'    => 'Circuit assembly',
			'caption'  => 'Developing familiarity with electrical connections, lighting circuits and tools.',
			'position' => 'center 35%',
			'service'  => 'Lighting & controls',
		),
		array(
			'photo'    => '6730',
			'section'  => 'fieldwork',
			'title'    => 'Building relationships',
			'caption'  => 'Our mission emphasizes encouragement, guidance and long-term career opportunity.',
			'position' => 'center 60%',
			'service'  => '',
		),
		array(
			'photo'    => '2438',
			'section'  => 'fieldwork',
			'title'    => 'Instruction in the field',
			'caption'  => 'Experienced guidance connects classroom principles to building layouts.',
			'position' => 'center 59%',
			'service'  => '',
		),
		array(
			'photo'    => '9180',
			'section'  => 'fieldwork',
			'title'    => 'Classroom instruction',
			'caption'  => 'A classroom foundation supports the transition from learning concepts to practicing trade skills.',
			'position' => 'center 58%',
			'service'  => '',
		),
		array(
			'photo'    => '2446',
			'section'  => 'fieldwork',
			'title'    => 'Preparing electrical installations',
			'caption'  => 'Practical experience with tools, materials and installation layout.',
			'position' => 'center 50%',
			'service'  => 'Complete wiring & rewiring',
		),
		array(
			'photo'    => '2453',
			'section'  => 'fieldwork',
			'title'    => 'Understanding the building',
			'caption'  => 'Hands-on learning in a framed building with existing masonry.',
			'position' => 'center 70%',
			'service'  => 'Complete wiring & rewiring',
		),
		array(
			'photo'    => '6972',
			'section'  => 'technology',
			'title'    => 'Immersive virtual reality training',
			'caption'  => 'VR provides another way to practice trade concepts and build familiarity with tools and procedures before applying skills in the field.',
			'position' => '',
			'service'  => '',
		),
		array(
			'photo'    => '2124',
			'section'  => 'technology',
			'title'    => 'Robotics and emerging technologies',
			'caption'  => 'Exploring automation and robotics helps learners understand how technology is transforming the skilled trades.',
			'position' => '',
			'service'  => '',
		),
		array(
			'photo'    => '5536',
			'section'  => 'technology',
			'title'    => 'Technology-equipped learning environments',
			'caption'  => 'Digital tools and immersive training equipment support learning alongside traditional shop instruction.',
			'position' => 'center 57%',
			'service'  => '',
		),
	);
}

/**
 * Default values for every Customizer field, transcribed from the source.
 *
 * Keys map one-to-one onto theme mods, so get_theme_mod( $key,
 * nation_builders_default( $key ) ) always has the original copy to fall
 * back on.
 *
 * @return array<string,string>
 */
function nation_builders_defaults() {
	return array(
		// Brand.
		'brand_name'            => 'NATION BUILDERS',
		'brand_tagline'         => 'ELECTRICAL CONTRACTING',

		// Hero.
		'hero_eyebrow'          => 'Philadelphia • Residential & Commercial',
		'hero_heading'          => 'Philadelphia electrical contracting.',
		'hero_slogan'           => 'Powering buildings.',
		'hero_slogan_accent'    => 'Building futures.',
		'hero_intro'            => 'Nation Builders provides residential and commercial electrical services in Philadelphia, from complete house rewiring and electrical panel upgrades to fire alarms, security, smart homes and EV chargers. Every project helps young adults from our urban communities build lasting careers.',
		'hero_main_caption_eyebrow' => 'ON THE JOBSITE',
		'hero_main_caption'     => "Real work.\nReal opportunity.",
		'hero_lab_label'        => 'Learning the trade',
		'hero_people_label'     => 'Building community',
		'hero_link_one_text'    => 'Explore our services',
		'hero_link_one_url'     => '#services',
		'hero_link_two_text'    => 'Build your career',
		'hero_link_two_url'     => '#apprenticeships',

		// Credential strip.
		'strip_one'             => 'Homes, renovations & new construction',
		'strip_two'             => 'Commercial buildings & facilities',
		'strip_three'           => 'Skilled-trades career pathways',

		// Mission.
		'mission_eyebrow'       => 'Your project. Our community.',
		'mission_heading'       => 'When you hire Nation Builders,',
		'mission_heading_accent' => 'you build futures.',
		'mission_sub'           => 'When you hire Nation Builders, you are helping young adults from our urban communities build the skills they need to create meaningful career opportunities well into the future.',
		'mission_body'          => 'Under the guidance and supervision of experienced electrical professionals, our students and apprentices receive extensive classroom instruction and hands-on trade skills training. Using a variety of proprietary training technologies, they learn to apply applicable building and electrical codes to your projects, with a focus on meeting Philadelphia’s Department of Licenses and Inspections (L&I) requirements and passing required inspections.',
		'mission_figure_caption' => 'Skills today. Careers tomorrow.',
		'team_eyebrow'          => 'Our professional personnel',
		'team_heading'          => "Local professionals.\nPhiladelphia roots.",
		'team_description'      => 'Nation Builders’ professional personnel come from Philadelphia’s urban community and include <strong>engineers, master electricians, journeymen electricians, contractors, skilled tradesmen, trade educators, and members of trade unions.</strong>',
		'principles_heading'    => "Real work. Real skills.\nReal career potential.",
		'principle_one_title'   => 'Earn while learning',
		'principle_one_body'    => 'Paid employment opportunities through structured on-the-job training, where available.',
		'principle_two_title'   => 'Learn from qualified electrical professionals',
		'principle_two_body'    => 'Extensive classroom and hands-on instruction, proprietary training technologies and supervised electrical project experience.',
		'principle_three_title' => 'Build community wealth',
		'principle_three_body'  => 'Help local talent gain marketable skills and pursue long-term careers in the electrical industry.',

		// Founder.
		'founder_eyebrow'       => 'Leadership',
		'founder_heading'       => 'Meet Newman Lewis',
		'founder_role'          => 'Founder & President | Nation Builders',
		'founder_bio'           => "Newman Lewis is a Philadelphia-based entrepreneur, licensed electrical contractor, skilled-trades educator and workforce development leader.\nWith a background in electrical construction, technical education and apprenticeship development, Mr. Lewis is committed to connecting professional contracting services with meaningful workforce opportunities.\nThrough Nation Builders, his vision is to deliver quality construction services while developing the next generation of skilled tradespeople through mentorship, hands-on experience and apprenticeship opportunities.\nHis mission extends beyond constructing and improving buildings. It is about building careers, strengthening families, revitalizing communities and developing America’s skilled workforce.",
		'founder_quote'         => 'Building People. Building Communities. Building the Nation.',
		'founder_image_position' => 'center center',

		// Fieldwork.
		'fieldwork_eyebrow'     => 'Our community at work',
		'fieldwork_heading'     => 'From the classroom to the jobsite.',
		'fieldwork_sub'         => 'Electrical instruction, practical wiring labs and supervised field experience help young adults from Philadelphia build the skills needed for careers in residential and commercial electrical construction.',
		'fieldwork_cta_text'    => 'Explore apprenticeship pathways',
		'fieldwork_cta_url'     => '#apprenticeships',

		// Services.
		'services_eyebrow'      => 'What we build',
		'services_heading'      => 'Residential & commercial electrical services in Philadelphia',
		'services_sub'          => 'Planning a home renovation, new construction, commercial tenant fit-out or an electrical repair? Explore wiring, power distribution, lighting, life-safety and connected building systems. Nation Builders brings professional oversight and community-focused workforce development to each project.',
		'services_fine'         => 'Specialty systems, utility connections and regulated work are subject to applicable licensing, permitting, inspection, manufacturer requirements and qualified personnel or specialty partners.',

		// Sectors.
		'sectors_heading'       => 'Electrical solutions for homes & businesses',
		'sector_one_title'      => 'Residential',
		'sector_one_body'       => 'Philadelphia rowhouses, single-family homes, apartments and multifamily properties. From old wiring replacement and new circuits to whole-home upgrades and additions.',
		'sector_two_title'      => 'Commercial',
		'sector_two_body'       => 'Offices, retail stores, schools, healthcare facilities, warehouses and mixed-use developments. Electrical installations, commercial renovations and facility maintenance.',

		// Apprenticeships.
		'apprentice_eyebrow'    => 'Workforce development',
		'apprentice_heading'    => 'Wireman Apprenticeship Pathways',
		'apprentice_sub'        => 'Choose a pathway that matches your interests. Both combine electrical theory, jobsite safety, practical instruction and supervised project experience, with advancement based on demonstrated competency and applicable apprenticeship standards.',
		'apprentice_fine'       => 'These are proposed pathways, not a representation of current registered apprenticeship approval. Official occupation titles, hours, wage progression, eligibility, supervision ratios and completion requirements must follow the approved sponsor standards and local rules.',
		'apprentice_cta_one'    => 'Express apprenticeship interest',
		'apprentice_cta_two'    => 'Partner with Nation Builders',
		'stage_one'             => 'Recruit',
		'stage_two'             => 'Learn',
		'stage_three'           => 'Train',
		'stage_four'            => 'Advance',

		// Technology.
		'technology_eyebrow'    => 'Technology-enhanced education',
		'technology_heading'    => 'Preparing for the future of the trades.',
		'technology_sub'        => 'Traditional classroom instruction and hands-on learning can be strengthened by proprietary training technologies, immersive simulations and exposure to emerging technology.',

		// Quality.
		'quality_eyebrow'       => 'How we work',
		'quality_heading'       => "Professional work.\nAccountable training.",
		'quality_sub'           => 'A workforce mission does not replace professional standards. The Nation Builders operating model puts safety, supervision and quality at the center of each project.',
		'quality_one_title'     => 'Qualified supervision',
		'quality_one_body'      => 'Apprentice work assigned according to skill level and applicable supervision requirements.',
		'quality_two_title'     => 'Safety first',
		'quality_two_body'      => 'Job hazard assessment, protective equipment, safe work practices and training.',
		'quality_three_title'   => 'Code & inspection readiness',
		'quality_three_body'    => 'Applicable codes, permits, testing and coordination with inspection authorities.',
		'quality_four_title'    => 'Documented quality',
		'quality_four_body'     => 'Defined project scope, progress checks, final testing and clear turnover documentation.',

		// FAQ.
		'faq_eyebrow'           => 'Planning your project',
		'faq_heading'           => 'Electrical contracting questions',

		// Contact.
		'contact_eyebrow'       => "Let's build together",
		'contact_heading'       => 'Request an electrical project estimate in Philadelphia',
		'contact_sub'           => 'Tell us about your home or commercial building, the electrical work you need and your project timeline. We can discuss the scope, electrical service requirements and next steps for your estimate.',
		'contact_note'          => '<strong>Service focus:</strong> Philadelphia and surrounding communities (proposed).<br />Project availability, service coverage and apprenticeship intake are subject to confirmation.',
		'contact_email'         => '',
		'contact_autoreply'     => '1',
		'contact_autoreply_subject' => 'We have received your inquiry — {brand}',
		'contact_autoreply_body' => "Hi {name},\n\nThank you for contacting {brand}. We have received your inquiry about {type} and will be in touch shortly.\n\nFor your records, this is what you sent us:\n\n{details}\n\n—\n{brand}\nPowering buildings. Building futures.",
		'contact_success'       => 'Thank you — your inquiry has been sent. We will reply to the email address you gave us.',
		'contact_fine'          => 'We will only use these details to answer your inquiry. Please do not include sensitive personal information.',
		'contact_form_shortcode' => '',

		// Footer.
		'footer_text'           => "Powering buildings. Building futures.\nWebsite concept • Confirm operating details before public launch.",

		// Search engines.
		'seo_title'             => 'Philadelphia Electrical Contractor | Nation Builders',
		'seo_description'       => 'Nation Builders provides residential and commercial electrical contracting in Philadelphia: rewiring, panel upgrades, fire alarms, security, smart homes and more.',

		// Structured data.
		'schema_enabled'        => '1',
		'schema_area_served'    => 'Philadelphia',
		'schema_region'         => 'Pennsylvania',
		'schema_description'    => 'Residential and commercial electrical contracting with community-focused wireman apprenticeship pathways.',
		'schema_telephone'      => '',
		'schema_street'         => '',
		'schema_postal_code'    => '',
	);
}

/**
 * One default value.
 *
 * @param string $key Theme mod key, without the nb_ prefix.
 * @return string
 */
function nation_builders_default( $key ) {
	$defaults = nation_builders_defaults();

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Per-render content overrides.
 *
 * An Elementor widget fills this in before it renders a section and empties
 * it afterwards, so a section placed on a page can say something different
 * from the same section on the front page without either needing its own
 * copy of the template. Empty everywhere else, in which case every lookup
 * falls through to the Customizer exactly as before.
 *
 * @return array Reference to the override store.
 */
function &nation_builders_overrides() {
	static $overrides = array();

	return $overrides;
}

/**
 * Replace the override store, returning what was there.
 *
 * Callers keep the return value and hand it back afterwards, so nested
 * renders cannot leak values into one another.
 *
 * @param array $values New overrides. Blank values are dropped, so clearing
 *                      a field in the widget falls back to the Customizer.
 * @return array The previous overrides.
 */
function nation_builders_set_overrides( $values ) {
	$store    = &nation_builders_overrides();
	$previous = $store;

	$store = is_array( $values )
		? array_filter(
			$values,
			static function ( $value ) {
				return '' !== $value && null !== $value;
			}
		)
		: array();

	return $previous;
}

/**
 * A theme mod, falling back to the source site's copy.
 *
 * @param string $key Theme mod key, without the nb_ prefix.
 * @return string
 */
function nation_builders_text( $key ) {
	$overrides = &nation_builders_overrides();

	if ( isset( $overrides[ $key ] ) ) {
		return (string) $overrides[ $key ];
	}

	$value = get_theme_mod( 'nb_' . $key, nation_builders_default( $key ) );

	return ( '' === $value || null === $value ) ? nation_builders_default( $key ) : $value;
}

/**
 * Read a checkbox setting.
 *
 * nation_builders_text() treats an empty value as "fall back to the shipped
 * copy", which is what a blank heading should do but the opposite of what an
 * unticked box means. Reading a checkbox through it would make the box
 * impossible to untick, so booleans come through here instead.
 *
 * @param string $key Field key without the nb_ prefix.
 * @return bool
 */
function nation_builders_enabled( $key ) {
	$value = get_theme_mod( 'nb_' . $key, nation_builders_default( $key ) );

	return ! ( '' === $value || null === $value || '0' === $value || false === $value );
}

/**
 * How many items a list section should show, or 0 for all of them.
 *
 * Only ever set by an Elementor widget; the front page always shows the lot.
 *
 * @param string $section Section slug, e.g. 'services'.
 * @return int
 */
function nation_builders_limit( $section ) {
	$overrides = &nation_builders_overrides();
	$key       = $section . '_limit';

	return isset( $overrides[ $key ] ) ? max( 0, (int) $overrides[ $key ] ) : 0;
}

/**
 * WP_Query arguments honouring that limit.
 *
 * @param string $section Section slug.
 * @return array
 */
function nation_builders_limit_args( $section ) {
	$limit = nation_builders_limit( $section );

	return $limit ? array( 'numberposts' => $limit ) : array();
}

/**
 * An HTML id for a section, used once per page.
 *
 * The anchor navigation depends on these ids, but a section dropped twice on
 * one page would otherwise repeat one, which is invalid and sends every link
 * to whichever came first. The first use gets the id; later ones get none.
 *
 * @param string $id Desired id.
 * @return string An id attribute, or '' when the id is already spoken for.
 */
function nation_builders_section_id( $id ) {
	static $used = array();

	if ( isset( $used[ $id ] ) ) {
		return '';
	}

	$used[ $id ] = true;

	return ' id="' . esc_attr( $id ) . '"';
}
