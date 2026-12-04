<?php
/**
 * The inquiry form.
 *
 * The source site had a single form that reshaped itself into three — a
 * project quote request, an apprenticeship interest form and a partnership
 * inquiry — driven by the data-mode attribute on every call-to-action.
 *
 * In WordPress the fields are rendered by a contact-form plugin (Contact
 * Form 7 or WPForms) so submissions are actually delivered, while the mode
 * switching stays in the theme. Appearance -> Nation Builders generates the
 * exact form template to paste into the plugin, with the service list taken
 * from the Service posts so the two cannot drift apart.
 *
 * Until a form is configured the section falls back to the source site's own
 * form, which prepares a copyable summary and sends nothing.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * The three form modes.
 *
 * @return array<string,array<string,mixed>>
 */
function nation_builders_inquiry_modes() {
	$pathways = array();

	foreach ( nation_builders_get_items( 'nb_pathway' ) as $pathway ) {
		$pathways[] = $pathway->post_title;
	}

	if ( ! $pathways ) {
		foreach ( nation_builders_default_pathways() as $pathway ) {
			$pathways[] = $pathway['title'];
		}
	}

	$pathways[] = __( 'Both / undecided', 'nation-builders' );

	return array(
		'quote'      => array(
			'title'       => __( 'Type of electrical work *', 'nation-builders' ),
			'location'    => __( 'Project ZIP code / city', 'nation-builders' ),
			'detail'      => __( 'Tell us about your project', 'nation-builders' ),
			'placeholder' => __( 'Scope, property type, timing and any other relevant details', 'nation-builders' ),
			'options'     => array_merge(
				nation_builders_service_names(),
				array( __( 'Multiple services / not sure', 'nation-builders' ) )
			),
		),
		'apprentice' => array(
			'title'       => __( 'Preferred apprenticeship pathway *', 'nation-builders' ),
			'location'    => __( 'City / ZIP code', 'nation-builders' ),
			'detail'      => __( 'Tell us about your career interests', 'nation-builders' ),
			'placeholder' => __( 'Your interests, prior experience or training, and availability. Please do not include sensitive personal information.', 'nation-builders' ),
			'options'     => $pathways,
		),
		'partner'    => array(
			'title'       => __( 'Type of partnership *', 'nation-builders' ),
			'location'    => __( 'Organization / city', 'nation-builders' ),
			'detail'      => __( 'Tell us about your organization and partnership idea', 'nation-builders' ),
			'placeholder' => __( 'Workforce referrals, construction opportunities, training support, or other collaboration', 'nation-builders' ),
			'options'     => array(
				__( 'Employer / contractor', 'nation-builders' ),
				__( 'Developer / property owner', 'nation-builders' ),
				__( 'School / workforce organization', 'nation-builders' ),
				__( 'Community / nonprofit organization', 'nation-builders' ),
				__( 'Government / public agency', 'nation-builders' ),
				__( 'Other partnership', 'nation-builders' ),
			),
		),
	);
}

/**
 * The two-part card heading for each mode.
 *
 * @return array<string,array<int,string>>
 */
function nation_builders_inquiry_headings() {
	return array(
		'quote'      => array( __( 'Request a Quote', 'nation-builders' ), __( 'From Nation Builders', 'nation-builders' ) ),
		'apprentice' => array( __( 'Apprenticeship Interest', 'nation-builders' ), __( 'Nation Builders', 'nation-builders' ) ),
		'partner'    => array( __( 'Partnership Inquiry', 'nation-builders' ), __( 'Nation Builders', 'nation-builders' ) ),
	);
}

/**
 * Every option across all three modes, de-duplicated.
 *
 * The plugin's select is rendered with all of them so that whichever mode a
 * visitor submits, the value is one the plugin produced server-side. The
 * browser only ever shows the subset belonging to the active mode.
 *
 * @return string[]
 */
function nation_builders_all_inquiry_options() {
	$options = array();

	foreach ( nation_builders_inquiry_modes() as $mode ) {
		$options = array_merge( $options, $mode['options'] );
	}

	return array_values( array_unique( $options ) );
}

/**
 * Which mode an option belongs to.
 *
 * The three option lists share no entry, so the choice alone identifies the
 * inquiry: a reader who picked "Government / public agency" wanted the
 * partnership form whatever the hidden field says they were on.
 *
 * @param string $option The chosen option.
 * @return string Mode slug, or '' when the option belongs to none.
 */
function nation_builders_mode_for_option( $option ) {
	foreach ( nation_builders_inquiry_modes() as $slug => $config ) {
		if ( in_array( $option, $config['options'], true ) ) {
			return $slug;
		}
	}

	return '';
}

/**
 * The options grouped by mode, for the select a visitor sees before the
 * script has narrowed it.
 *
 * @return array<string,string[]> Group label => options.
 */
function nation_builders_grouped_options() {
	$groups = array();
	$titles = array(
		'quote'      => __( 'Electrical work', 'nation-builders' ),
		'apprentice' => __( 'Apprenticeship pathways', 'nation-builders' ),
		'partner'    => __( 'Partnership', 'nation-builders' ),
	);

	foreach ( nation_builders_inquiry_modes() as $slug => $config ) {
		$label            = isset( $titles[ $slug ] ) ? $titles[ $slug ] : $slug;
		$groups[ $label ] = $config['options'];
	}

	return $groups;
}

/**
 * The configured form shortcode, or '' when none is set or usable.
 *
 * @return string
 */
function nation_builders_form_shortcode() {
	$shortcode = trim( (string) nation_builders_text( 'contact_form_shortcode' ) );

	if ( '' === $shortcode ) {
		return '';
	}

	if ( ! preg_match( '/\[([a-zA-Z0-9_-]+)/', $shortcode, $matches ) ) {
		return '';
	}

	return shortcode_exists( $matches[1] ) ? $shortcode : '';
}

/**
 * Whether a contact-form plugin is providing the form.
 *
 * @return bool
 */
function nation_builders_using_plugin_form() {
	return '' !== nation_builders_form_shortcode();
}

/**
 * Render the form: the plugin's, or the built-in fallback.
 */
function nation_builders_render_inquiry_form() {
	$shortcode = nation_builders_form_shortcode();

	if ( '' !== $shortcode ) {
		// Contact Form 7 runs wpautop over the form template by default,
		// which wraps the whole field block in one <p> and separates the
		// labels with <br>. That collapses the two-column .formgrid grid, so
		// autop is switched off for the duration of this one render.
		$GLOBALS['nation_builders_rendering_form'] = true;

		echo do_shortcode( $shortcode );

		unset( $GLOBALS['nation_builders_rendering_form'] );

		return;
	}

	if ( current_user_can( 'edit_theme_options' ) ) {
		$configured = trim( (string) nation_builders_text( 'contact_form_shortcode' ) );

		echo '<div class="form-plugin-notice"><strong>' . esc_html__( 'Only administrators see this notice.', 'nation-builders' ) . '</strong>';

		if ( '' === $configured ) {
			printf(
				/* translators: 1: recipient address, 2: link to the Customizer. */
				esc_html__( 'The theme\'s own form is in use. It emails each inquiry to %1$s and saves a copy under Inquiries, so nothing is lost if mail fails. %2$s', 'nation-builders' ),
				'<strong>' . esc_html( nation_builders_inquiry_recipient() ) . '</strong>',
				'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=nb_contact' ) ) . '">' . esc_html__( 'Change the address', 'nation-builders' ) . '</a>'
			);
		} else {
			printf(
				/* translators: %s: the configured shortcode. */
				esc_html__( 'The configured shortcode %s is not registered — its plugin is probably deactivated — so the placeholder form is shown instead.', 'nation-builders' ),
				'<code>' . esc_html( $configured ) . '</code>'
			);
		}

		echo '</div>';
	}

	nation_builders_render_native_form();
}

/**
 * Switch Contact Form 7's wpautop off while the theme renders its form.
 *
 * Scoped to this theme's own render and to the form markup only, so other
 * forms on the site, and Contact Form 7's HTML mail, are left alone.
 *
 * @param bool  $enabled Whether autop runs.
 * @param array $options Context; 'for' is 'form' or 'mail'.
 * @return bool
 */
function nation_builders_cf7_disable_autop( $enabled, $options = array() ) {
	if ( empty( $GLOBALS['nation_builders_rendering_form'] ) ) {
		return $enabled;
	}

	if ( is_array( $options ) && isset( $options['for'] ) && 'form' !== $options['for'] ) {
		return $enabled;
	}

	return false;
}
add_filter( 'wpcf7_autop_or_not', 'nation_builders_cf7_disable_autop', 10, 2 );

/**
 * The theme's own inquiry form, which emails and stores the submission.
 *
 * A plain POST to admin-post.php: it works without JavaScript, and a POST is
 * never answered from a page cache. The mode switching on top of it is the
 * same script the plugin form uses.
 */
function nation_builders_render_native_form() {
	$modes  = nation_builders_inquiry_modes();
	$notice = nation_builders_inquiry_notice();
	?>
	<?php if ( $notice ) : ?>
		<p class="inquiry-notice inquiry-notice--<?php echo esc_attr( $notice['tone'] ); ?>" role="status">
			<?php echo esc_html( $notice['text'] ); ?>
		</p>
	<?php endif; ?>

	<form id="inquiry" aria-labelledby="inquiry-heading" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="<?php echo esc_attr( NATION_BUILDERS_INQUIRY_ACTION ); ?>" />
		<?php wp_nonce_field( NATION_BUILDERS_INQUIRY_ACTION, 'nb_nonce' ); ?>
		<input type="hidden" name="nb_t" value="<?php echo esc_attr( (string) time() ); ?>" />

		<?php /* Seen by robots filling in every field, never by a visitor. */ ?>
		<div class="nb-hp" aria-hidden="true">
			<label><?php esc_html_e( 'Leave this field empty', 'nation-builders' ); ?>
				<input type="text" name="nb_website" tabindex="-1" autocomplete="off" />
			</label>
		</div>

		<div class="formgrid" id="form-fields">
			<label class="field">
				<?php esc_html_e( 'Full name *', 'nation-builders' ); ?>
				<input type="text" name="name" autocomplete="name" placeholder="<?php esc_attr_e( 'Your name', 'nation-builders' ); ?>" required />
			</label>
			<label class="field">
				<?php esc_html_e( 'Email *', 'nation-builders' ); ?>
				<input type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'nation-builders' ); ?>" required />
			</label>
			<label class="field">
				<?php esc_html_e( 'Phone', 'nation-builders' ); ?>
				<input type="tel" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Phone number', 'nation-builders' ); ?>" />
			</label>
			<label class="field" id="location-label">
				<span id="location-title"><?php echo esc_html( $modes['quote']['location'] ); ?></span>
				<input type="text" name="location" autocomplete="address-level2" placeholder="<?php esc_attr_e( 'City or ZIP code', 'nation-builders' ); ?>" />
			</label>
			<label class="field full">
				<span id="type-title"><?php echo esc_html( $modes['quote']['title'] ); ?></span>
				<select id="inquiry-type" name="type" required>
					<option value=""><?php esc_html_e( 'Select an option', 'nation-builders' ); ?></option>
					<?php /* Grouped, because before the script narrows this list -- or if it never runs -- the visitor sees all three paths at once. */ ?>
					<?php foreach ( nation_builders_grouped_options() as $nb_group => $nb_options ) : ?>
						<optgroup label="<?php echo esc_attr( $nb_group ); ?>">
							<?php foreach ( $nb_options as $option ) : ?>
								<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $option ); ?></option>
							<?php endforeach; ?>
						</optgroup>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="field full">
				<span id="detail-title"><?php echo esc_html( $modes['quote']['detail'] ); ?></span>
				<textarea id="details" name="details" placeholder="<?php echo esc_attr( $modes['quote']['placeholder'] ); ?>"></textarea>
			</label>
		</div>

		<input type="hidden" id="inquiry-mode" name="inquiry-mode" value="quote" />

		<div class="formbuttons">
			<button class="btn primary" type="submit"><?php esc_html_e( 'Send inquiry', 'nation-builders' ); ?> <span class="arrow">&rsaquo;</span></button>
		</div>

		<p class="fine"><?php nation_builders_the_text( 'contact_fine' ); ?></p>
	</form>
	<?php
}

/**
 * The Contact Form 7 form template for this site.
 *
 * Generated from the live Service and Pathway posts so the select options
 * always match what the page offers.
 *
 * @return string
 */
function nation_builders_cf7_form_template() {
	$modes   = nation_builders_inquiry_modes();
	$options = array();

	foreach ( nation_builders_all_inquiry_options() as $option ) {
		// Contact Form 7 separates options with spaces, so each is quoted.
		$options[] = '"' . str_replace( '"', '', $option ) . '"';
	}

	// The textarea carries an explicit 40x2 size because Contact Form 7
	// defaults to rows="10", which would make the field three times the
	// height the design calls for. At two rows the stylesheet's min-height
	// decides, exactly as in the original markup.
	$lines = array(
		'<div class="formgrid" id="form-fields">',
		'<label class="field">Full name *[text* name autocomplete:name placeholder "Your name"]</label>',
		'<label class="field">Email *[email* email autocomplete:email placeholder "you@example.com"]</label>',
		'<label class="field">Phone[tel phone autocomplete:tel placeholder "Phone number"]</label>',
		'<label class="field" id="location-label"><span id="location-title">' . $modes['quote']['location'] . '</span>[text location autocomplete:address-level2 placeholder "City or ZIP code"]</label>',
		'<label class="field full"><span id="type-title">' . $modes['quote']['title'] . '</span>[select* type id:inquiry-type first_as_label "Select an option" ' . implode( ' ', $options ) . ']</label>',
		'<label class="field full"><span id="detail-title">' . $modes['quote']['detail'] . '</span>[textarea details 40x2 id:details placeholder "' . $modes['quote']['placeholder'] . '"]</label>',
		'</div>',
		'[hidden inquiry-mode id:inquiry-mode default:quote]',
		'<div class="formbuttons">[submit class:btn class:primary "Send inquiry"]</div>',
		'<p class="fine">We will reply to the email address you provide. Please do not include sensitive personal information.</p>',
	);

	return implode( "\n", $lines );
}

/**
 * The Contact Form 7 mail template for this site.
 *
 * @return string
 */
function nation_builders_cf7_mail_template() {
	return implode(
		"\n",
		array(
			'NATION BUILDERS — website inquiry',
			'',
			'Inquiry type: [inquiry-mode]',
			'',
			'Name: [name]',
			'Email: [email]',
			'Phone: [phone]',
			'Location: [location]',
			'Selected option: [type]',
			'',
			'Details:',
			'[details]',
			'',
			'--',
			'Sent from [_site_title] ([_site_url])',
		)
	);
}
