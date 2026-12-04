<?php
/**
 * schema.org structured data.
 *
 * The source page carried a hand-written Electrician block listing all
 * sixteen services. It is rebuilt here from the Service posts, so adding or
 * renaming a service in wp-admin updates the structured data too. The FAQ
 * section now also publishes FAQPage data, which the static page did not.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD in the document head of the front page.
 */
function nation_builders_print_schema() {
	if ( ! is_front_page() || ! nation_builders_enabled( 'schema_enabled' ) ) {
		return;
	}

	$graph = array( nation_builders_business_schema() );

	$faq = nation_builders_faq_schema();

	if ( $faq ) {
		$graph[] = $faq;
	}

	foreach ( $graph as $node ) {
		printf(
			'<script type="application/ld+json">%s</script>' . "\n",
			wp_json_encode( $node, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		);
	}
}
add_action( 'wp_head', 'nation_builders_print_schema', 20 );

/**
 * The Electrician node, including the service offer catalog.
 *
 * @return array<string,mixed>
 */
function nation_builders_business_schema() {
	$schema = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Electrician',
		'name'        => nation_builders_plain( nation_builders_text( 'brand_name' ) ),
		'description' => nation_builders_plain( nation_builders_text( 'schema_description' ) ),
		'url'         => home_url( '/' ),
	);

	$city   = nation_builders_text( 'schema_area_served' );
	$region = nation_builders_text( 'schema_region' );

	if ( $city ) {
		$schema['areaServed'] = array(
			'@type' => 'City',
			'name'  => $city,
		);

		if ( $region ) {
			$schema['areaServed']['containedInPlace'] = array(
				'@type' => 'State',
				'name'  => $region,
			);
		}
	}

	$telephone = nation_builders_text( 'schema_telephone' );

	if ( $telephone ) {
		$schema['telephone'] = $telephone;
	}

	$street = nation_builders_text( 'schema_street' );
	$postal = nation_builders_text( 'schema_postal_code' );

	if ( $street || $postal ) {
		$address = array( '@type' => 'PostalAddress' );

		if ( $street ) {
			$address['streetAddress'] = $street;
		}

		if ( $city ) {
			$address['addressLocality'] = $city;
		}

		if ( $region ) {
			$address['addressRegion'] = $region;
		}

		if ( $postal ) {
			$address['postalCode'] = $postal;
		}

		$schema['address'] = $address;
	}

	$offers = array();

	foreach ( nation_builders_get_items( 'nb_service' ) as $service ) {
		$offers[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type'       => 'Service',
				// The raw column, not get_the_title(): the_title's filters
				// run wptexturize, which would put HTML entities such as
				// &#038; into what has to be plain JSON text.
				'name'        => nation_builders_plain( $service->post_title ),
				'description' => nation_builders_plain( $service->post_excerpt ),
			),
		);
	}

	if ( $offers ) {
		$schema['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'Electrical contracting services', 'nation-builders' ),
			'itemListElement' => $offers,
		);
	}

	$logo_id = get_theme_mod( 'custom_logo' );

	if ( $logo_id ) {
		$logo = wp_get_attachment_image_url( $logo_id, 'full' );

		if ( $logo ) {
			$schema['logo'] = $logo;
		}
	}

	return $schema;
}

/**
 * The FAQPage node.
 *
 * @return array<string,mixed>|null
 */
function nation_builders_faq_schema() {
	$entities = array();

	foreach ( nation_builders_get_items( 'nb_faq' ) as $faq ) {
		$answer = nation_builders_plain( $faq->post_content );

		if ( '' === trim( $answer ) ) {
			continue;
		}

		$entities[] = array(
			'@type'          => 'Question',
			'name'           => nation_builders_plain( $faq->post_title ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $answer,
			),
		);
	}

	if ( ! $entities ) {
		return null;
	}

	return array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $entities,
	);
}

/**
 * Reduce a stored value to plain text suitable for JSON-LD or a meta tag.
 *
 * Strips tags and resolves HTML entities, so an ampersand is an ampersand
 * rather than &amp; or &#038;.
 *
 * @param string $value Stored value.
 * @return string
 */
function nation_builders_plain( $value ) {
	$value = wp_strip_all_tags( (string) $value );
	$value = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) );

	return trim( preg_replace( '/\s+/u', ' ', $value ) );
}

/**
 * Use the front page's own title rather than just the site name.
 *
 * The source document had a search-targeted title. WordPress would otherwise
 * title the front page with the site name alone.
 *
 * @param array $parts Title parts.
 * @return array
 */
function nation_builders_document_title( $parts ) {
	if ( ! is_front_page() || nation_builders_seo_plugin_active() ) {
		return $parts;
	}

	$title = nation_builders_text( 'seo_title' );

	if ( '' === $title ) {
		return $parts;
	}

	return array( 'title' => $title );
}
add_filter( 'document_title_parts', 'nation_builders_document_title' );

/**
 * Print the Open Graph, Twitter card and theme-colour tags the source had.
 *
 * Skipped entirely when an SEO plugin is handling them, so the page never
 * ends up with two competing sets.
 */
function nation_builders_print_meta_tags() {
	if ( nation_builders_seo_plugin_active() ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = nation_builders_meta_description();

	echo '<meta name="theme-color" content="#101e2b" />' . "\n";

	if ( $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", is_singular() && ! is_front_page() ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( nation_builders_current_url() ) );
	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( get_locale() ) );
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";

	$image_id = nation_builders_image_id( 'hero_main_image' );

	if ( is_singular() && has_post_thumbnail() ) {
		$image_id = get_post_thumbnail_id();
	}

	if ( $image_id ) {
		$image = wp_get_attachment_image_url( $image_id, 'full' );

		if ( $image ) {
			printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		}
	}
}
add_action( 'wp_head', 'nation_builders_print_meta_tags', 5 );

/**
 * Whether the owner has asked for the site to be kept out of search.
 *
 * This is WordPress's own switch, Settings -> Reading -> "Discourage search
 * engines from indexing this site". The theme adds no setting of its own.
 *
 * @return bool
 */
function nation_builders_hidden_from_search() {
	return '0' === (string) get_option( 'blog_public' );
}

/**
 * Send X-Robots-Tag while the site is hidden from search.
 *
 * WordPress prints a robots meta tag, which covers the HTML pages. It sends
 * no header, so nothing covers what is not a page: the photographs, the
 * feeds, the REST responses. This covers those too.
 *
 * Files served straight off disk never reach PHP, so a complete block also
 * needs a server rule. That matters least here because the photographs are
 * the only large static assets.
 */
function nation_builders_robots_header() {
	if ( ! nation_builders_hidden_from_search() || headers_sent() ) {
		return;
	}

	header( 'X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex', true );
}
add_action( 'send_headers', 'nation_builders_robots_header' );
add_action( 'rest_api_init', 'nation_builders_robots_header' );

/**
 * The meta description for the current view.
 *
 * @return string
 */
function nation_builders_meta_description() {
	if ( is_front_page() ) {
		$description = nation_builders_text( 'seo_description' );

		if ( ! $description ) {
			$description = get_bloginfo( 'description' );
		}

		if ( ! $description ) {
			$description = nation_builders_text( 'hero_intro' );
		}

		return nation_builders_plain( $description );
	}

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post ) {
			$excerpt = $post->post_excerpt ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 );

			return nation_builders_plain( $excerpt );
		}
	}

	return nation_builders_plain( get_bloginfo( 'description' ) );
}

/**
 * The canonical-ish URL of the current view.
 *
 * @return string
 */
function nation_builders_current_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}

	if ( is_singular() ) {
		return (string) get_permalink();
	}

	return home_url( add_query_arg( array() ) );
}

/**
 * Whether a well-known SEO plugin is active and owns the head tags.
 *
 * @return bool
 */
function nation_builders_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )          // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' )      // Rank Math.
		|| defined( 'AIOSEO_VERSION' )         // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )       // SEOPress.
		|| class_exists( 'The_SEO_Framework\\Load' );
}
