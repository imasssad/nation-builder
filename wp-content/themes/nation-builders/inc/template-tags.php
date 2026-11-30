<?php
/**
 * Template helpers.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * A link to one of the front page's sections.
 *
 * On the front page this is a bare fragment, exactly as in the source, so the
 * browser scrolls smoothly without a navigation. Anywhere else it is an
 * absolute URL, so the link still works from a post or a 404 page.
 *
 * @param string $fragment Fragment including the leading '#'.
 * @return string
 */
function nation_builders_anchor( $fragment ) {
	if ( is_front_page() ) {
		return $fragment;
	}

	return home_url( '/' ) . $fragment;
}

/**
 * Echo a Customizer text value, escaped.
 *
 * @param string $key Field key without the nb_ prefix.
 */
function nation_builders_the_text( $key ) {
	echo esc_html( nation_builders_text( $key ) );
}

/**
 * Echo a Customizer value that is allowed limited markup.
 *
 * @param string $key Field key without the nb_ prefix.
 */
function nation_builders_the_html( $key ) {
	echo wp_kses_post( nation_builders_text( $key ) );
}

/**
 * Echo a Customizer value with its line breaks turned into <br />.
 *
 * Several headings in the design break across lines at a fixed point.
 *
 * @param string $key Field key without the nb_ prefix.
 */
function nation_builders_the_lines( $key ) {
	$value = nation_builders_text( $key );

	echo nl2br( esc_html( $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}

/**
 * A "Request Quote" button, optionally preselecting a service.
 *
 * @param string $service   Service name to preselect, or ''.
 * @param string $class     Extra classes.
 * @param string $aria      Accessible label.
 */
function nation_builders_quote_button( $service = '', $class = '', $aria = '' ) {
	if ( '' === $aria ) {
		$aria = $service
			/* translators: %s: service name. */
			? sprintf( __( 'Request a quote for %s', 'nation-builders' ), $service )
			: __( 'Request Quote for electrical work', 'nation-builders' );
	}

	printf(
		'<a class="btn primary photo-quote%s" href="%s" data-mode="quote"%s aria-label="%s">%s</a>',
		$class ? ' ' . esc_attr( $class ) : '',
		esc_url( nation_builders_anchor( '#contact' ) ),
		$service ? ' data-service="' . esc_attr( $service ) . '"' : '',
		esc_attr( $aria ),
		esc_html__( 'Request Quote', 'nation-builders' )
	);
}

/**
 * The button that opens a photograph in the lightbox.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $aria          Accessible label for the button.
 * @param string $position      CSS object-position for the crop.
 * @param string $loading       'lazy' or 'eager'.
 * @param bool   $priority      Whether to mark the image high priority.
 * @param string $sizes         An explicit sizes attribute. Pass one where
 *                              object-fit: cover crops the image hard enough
 *                              that it consumes more source pixels than its
 *                              box is wide -- WordPress's automatic sizes
 *                              only knows the box width and would pick a
 *                              variant too small, softening the photo.
 */
function nation_builders_photo_button( $attachment_id, $aria, $position = '', $loading = 'lazy', $priority = false, $sizes = '' ) {
	if ( ! $attachment_id ) {
		return;
	}

	$attributes = array(
		'decoding' => 'async',
		'loading'  => $loading,
	);

	if ( $position ) {
		$attributes['style'] = 'object-position:' . $position;
	}

	if ( $priority ) {
		$attributes['fetchpriority'] = 'high';
	}

	if ( $sizes ) {
		$attributes['sizes'] = $sizes;

		// WordPress prepends 'auto' to the sizes attribute of lazy-loaded
		// images, and 'auto' resolves to the box width, overriding the value
		// above. Switch that off for this one image.
		add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
	}

	$full = wp_get_attachment_image_url( $attachment_id, 'full' );

	printf(
		'<button class="photo-open" type="button" data-enlarge="%1$d" data-full="%2$s" aria-label="%3$s">',
		(int) $attachment_id,
		esc_url( $full ),
		esc_attr( $aria )
	);

	echo wp_get_attachment_image( $attachment_id, 'full', false, $attributes );

	if ( $sizes ) {
		remove_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
	}

	echo '<span class="photo-zoom" aria-hidden="true">&#8599;</span></button>';
}

/**
 * One photo card: photograph, quote button, heading and caption.
 *
 * @param WP_Post $photo Photo Card post.
 */
function nation_builders_photo_card( $photo ) {
	$attachment_id = get_post_thumbnail_id( $photo );

	if ( ! $attachment_id ) {
		return;
	}

	$position = (string) get_post_meta( $photo->ID, '_nb_position', true );
	$service  = (string) get_post_meta( $photo->ID, '_nb_service', true );
	$title    = get_the_title( $photo );

	?>
	<figure class="photo-card">
		<div class="photo-quote-wrap">
			<?php
			nation_builders_photo_button(
				$attachment_id,
				/* translators: %s: photo card title. */
				sprintf( __( 'Enlarge photo: %s', 'nation-builders' ), $title ),
				$position
			);
			nation_builders_quote_button( $service );
			?>
		</div>
		<figcaption>
			<strong><?php echo esc_html( $title ); ?></strong>
			<?php if ( $photo->post_excerpt ) : ?>
				<p><?php echo esc_html( $photo->post_excerpt ); ?></p>
			<?php endif; ?>
		</figcaption>
	</figure>
	<?php
}

/**
 * The Photo Card posts belonging to one section.
 *
 * @param string $section 'fieldwork' or 'technology'.
 * @param array  $args    Extra WP_Query arguments.
 * @return WP_Post[]
 */
function nation_builders_photos_for( $section, $args = array() ) {
	return nation_builders_get_items(
		'nb_photo',
		array_merge(
			array(
				'meta_key'   => '_nb_section', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value' => $section,      // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			),
			$args
		)
	);
}

/**
 * An image chosen in the Customizer, as an attachment ID.
 *
 * @param string $key Field key without the nb_ prefix.
 * @return int
 */
function nation_builders_image_id( $key ) {
	$overrides = &nation_builders_overrides();

	if ( isset( $overrides[ $key ] ) ) {
		return (int) $overrides[ $key ];
	}

	return (int) get_theme_mod( 'nb_' . $key, 0 );
}

/**
 * The brand wordmark, used in the header and footer.
 */
function nation_builders_brand() {
	?>
	<a class="logo" href="<?php echo esc_url( nation_builders_anchor( '#home' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: site name. */ __( '%s home', 'nation-builders' ), nation_builders_text( 'brand_name' ) ) ); ?>">
		<?php nation_builders_logo_mark(); ?>
		<span class="brand"><?php nation_builders_the_text( 'brand_name' ); ?><small><?php nation_builders_the_text( 'brand_tagline' ); ?></small></span>
	</a>
	<?php
}

/**
 * Render the one-page site: every section, in the source document's order.
 *
 * Shared by front-page.php and the "Nation Builders one-page site" page
 * template, so the design can be attached to a page other than the front one.
 */
function nation_builders_render_sections() {
	?>
	<main id="home">
		<?php
		get_template_part( 'template-parts/hero' );
		get_template_part( 'template-parts/strip' );
		get_template_part( 'template-parts/mission' );
		get_template_part( 'template-parts/founder' );
		get_template_part( 'template-parts/fieldwork' );
		get_template_part( 'template-parts/services' );
		get_template_part( 'template-parts/sectors' );
		get_template_part( 'template-parts/apprenticeships' );
		get_template_part( 'template-parts/technology' );
		get_template_part( 'template-parts/quality' );
		get_template_part( 'template-parts/faq' );
		get_template_part( 'template-parts/contact' );
		?>
	</main>
	<?php
	get_template_part( 'template-parts/photo-dialog' );
}

/**
 * The service names, used for the quote form's options and the schema.
 *
 * @return string[]
 */
function nation_builders_service_names() {
	$names = array();

	foreach ( nation_builders_get_items( 'nb_service' ) as $service ) {
		$names[] = $service->post_title;
	}

	if ( ! $names ) {
		foreach ( nation_builders_default_services() as $service ) {
			$names[] = $service['title'];
		}
	}

	return $names;
}
