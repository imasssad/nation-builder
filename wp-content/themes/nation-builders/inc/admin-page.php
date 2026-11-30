<?php
/**
 * Appearance -> Nation Builders.
 *
 * A setup screen whose job is the contact form: it generates the exact
 * Contact Form 7 form and mail templates for this site, with the service
 * options taken from the live Service posts, and reports what still needs
 * connecting.
 *
 * @package NationBuilders
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the screen.
 */
function nation_builders_add_admin_page() {
	add_theme_page(
		__( 'Nation Builders setup', 'nation-builders' ),
		__( 'Nation Builders', 'nation-builders' ),
		'edit_theme_options',
		'nation-builders',
		'nation_builders_render_admin_page'
	);
}
add_action( 'admin_menu', 'nation_builders_add_admin_page' );

/**
 * Render the screen.
 */
function nation_builders_render_admin_page() {
	$cf7_active  = defined( 'WPCF7_VERSION' );
	$shortcode   = trim( (string) nation_builders_text( 'contact_form_shortcode' ) );
	$form_wired  = nation_builders_using_plugin_form();
	$counts      = array(
		'nb_service' => count( nation_builders_get_items( 'nb_service' ) ),
		'nb_photo'   => count( nation_builders_get_items( 'nb_photo' ) ),
		'nb_pathway' => count( nation_builders_get_items( 'nb_pathway' ) ),
		'nb_faq'     => count( nation_builders_get_items( 'nb_faq' ) ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Nation Builders setup', 'nation-builders' ); ?></h1>

		<?php if ( isset( $_GET['nb_fixed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php esc_html_e( 'The front page is back on the default template. Open the site to check it.', 'nation-builders' ); ?>
			</p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Status', 'nation-builders' ); ?></h2>
		<table class="widefat striped" style="max-width:860px">
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Front page', 'nation-builders' ); ?></td>
					<td>
						<?php
						if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
							printf(
								'%s — <a href="%s">%s</a>',
								esc_html__( 'Set to a static page', 'nation-builders' ),
								esc_url( get_edit_post_link( (int) get_option( 'page_on_front' ) ) ),
								esc_html__( 'edit it', 'nation-builders' )
							);
						} else {
							printf(
								'%s <a href="%s">%s</a>',
								esc_html__( 'Showing the blog. The one-page design renders on the front page either way, but set a static front page under', 'nation-builders' ),
								esc_url( admin_url( 'options-reading.php' ) ),
								esc_html__( 'Settings → Reading', 'nation-builders' )
							);
						}
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Front page template', 'nation-builders' ); ?></td>
					<td>
						<?php
						$blocking = nation_builders_blocking_front_template();

						if ( '' === $blocking ) {
							esc_html_e( 'Default — the theme renders the one-page design.', 'nation-builders' );
						} else {
							echo '<strong style="color:#b32d2e">';
							printf(
								/* translators: %s: page template slug. */
								esc_html__( 'Blocked by %s', 'nation-builders' ),
								'<code>' . esc_html( $blocking ) . '</code>'
							);
							echo '</strong><br />';
							esc_html_e( 'A page builder template is replacing the theme\'s front page, so only the header and footer are shown. Use the notice at the top of this screen to switch it to the default template, or assign the "Nation Builders one-page site" template to the page.', 'nation-builders' );
						}
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Header navigation', 'nation-builders' ); ?></td>
					<td>
						<?php
						if ( has_nav_menu( 'primary' ) ) {
							esc_html_e( 'Assigned', 'nation-builders' );
						} else {
							printf(
								'%s <a href="%s">%s</a>',
								esc_html__( 'No menu assigned, so the design\'s five default links are shown. Assign one under', 'nation-builders' ),
								esc_url( admin_url( 'nav-menus.php' ) ),
								esc_html__( 'Appearance → Menus', 'nation-builders' )
							);
						}
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Content', 'nation-builders' ); ?></td>
					<td>
						<?php
						printf(
							/* translators: 1: service count, 2: photo card count, 3: pathway count, 4: FAQ count. */
							esc_html__( '%1$d services, %2$d photo cards, %3$d pathways, %4$d FAQs', 'nation-builders' ),
							(int) $counts['nb_service'],
							(int) $counts['nb_photo'],
							(int) $counts['nb_pathway'],
							(int) $counts['nb_faq']
						);
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Contact form', 'nation-builders' ); ?></td>
					<td>
						<?php if ( $form_wired ) : ?>
							<strong style="color:#1a7f37"><?php esc_html_e( 'Connected', 'nation-builders' ); ?></strong>
							— <code><?php echo esc_html( $shortcode ); ?></code>
						<?php elseif ( '' !== $shortcode ) : ?>
							<strong style="color:#b32d2e"><?php esc_html_e( 'Shortcode set but its plugin is not active', 'nation-builders' ); ?></strong>
							— <code><?php echo esc_html( $shortcode ); ?></code>
						<?php else : ?>
							<strong style="color:#1a7f37"><?php esc_html_e( 'Handled by the theme', 'nation-builders' ); ?></strong>
							—
							<?php
							printf(
								/* translators: %s: email address. */
								esc_html__( 'inquiries are emailed to %s and saved under Inquiries.', 'nation-builders' ),
								'<strong>' . esc_html( nation_builders_inquiry_recipient() ) . '</strong>'
							);
							?>
						<?php endif; ?>
					</td>
				</tr>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'The contact form', 'nation-builders' ); ?></h2>

		<p style="max-width:860px">
			<?php
			printf(
				/* translators: 1: recipient address, 2: Customizer link. */
				esc_html__( 'The theme handles the form itself: every inquiry is emailed to %1$s and saved under Inquiries, so nothing is lost if mail fails. %2$s. If messages do not arrive, the site cannot send mail — install an SMTP plugin.', 'nation-builders' ),
				'<strong>' . esc_html( nation_builders_inquiry_recipient() ) . '</strong>',
				'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=nb_contact' ) ) . '">' . esc_html__( 'Change the address in the Customizer', 'nation-builders' ) . '</a>'
			);
			?>
		</p>

		<h2><?php esc_html_e( 'Using Contact Form 7 instead', 'nation-builders' ); ?></h2>

		<?php if ( ! $cf7_active ) : ?>
			<div class="notice notice-warning inline">
				<p>
					<?php
					printf(
						/* translators: %s: plugin install link. */
						esc_html__( 'Contact Form 7 is not active. %s, then follow the three steps below.', 'nation-builders' ),
						'<a href="' . esc_url( admin_url( 'plugin-install.php?s=contact+form+7&tab=search&type=term' ) ) . '">' . esc_html__( 'Install it', 'nation-builders' ) . '</a>'
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<p style="max-width:860px">
			<?php esc_html_e( 'The form on the page reshapes itself into three — a project quote, an apprenticeship interest form and a partnership inquiry — depending on which button the visitor used. The template below keeps that working: it carries the ids the theme\'s script looks for, and its dropdown lists every option from all three modes so whichever one is submitted is a value the plugin itself rendered.', 'nation-builders' ); ?>
		</p>

		<h3><?php esc_html_e( 'Step 1 — paste this into the form\'s Form tab', 'nation-builders' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Contact → Add New, then replace the default contents of the Form tab entirely.', 'nation-builders' ); ?></p>
		<textarea readonly rows="14" class="large-text code" onclick="this.select()"><?php echo esc_textarea( nation_builders_cf7_form_template() ); ?></textarea>

		<h3><?php esc_html_e( 'Step 2 — paste this into the Mail tab\'s message body', 'nation-builders' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Set the Mail tab\'s "Reply-To" to [email] so replies reach the sender.', 'nation-builders' ); ?></p>
		<textarea readonly rows="17" class="large-text code" onclick="this.select()"><?php echo esc_textarea( nation_builders_cf7_mail_template() ); ?></textarea>

		<h3><?php esc_html_e( 'Step 3 — tell the theme which form to render', 'nation-builders' ); ?></h3>
		<p>
			<?php
			printf(
				/* translators: %s: Customizer link. */
				esc_html__( 'Copy the form\'s shortcode and paste it into %s. The contact section then renders that form in place of the placeholder.', 'nation-builders' ),
				'<a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=nb_contact' ) ) . '">' . esc_html__( 'Customizer → Nation Builders content → Contact → Form shortcode', 'nation-builders' ) . '</a>'
			);
			?>
		</p>

		<h3><?php esc_html_e( 'Notes', 'nation-builders' ); ?></h3>
		<ul class="ul-disc" style="max-width:860px">
			<li><?php esc_html_e( 'Regenerate the Form tab after adding, removing or renaming a Service or Pathway — the template above is rebuilt from them each time this screen loads, but Contact Form 7 keeps whatever was pasted.', 'nation-builders' ); ?></li>
			<li><?php esc_html_e( 'If your Contact Form 7 version has no [hidden] field tag, drop that line. The email then reports the selected option without naming the inquiry type.', 'nation-builders' ); ?></li>
			<li><?php esc_html_e( 'WPForms or another plugin works too: give the fields the ids inquiry-type, details and inquiry-mode, keep the location, type and detail labels wrapped in spans with the ids location-title, type-title and detail-title, and the mode switching will drive them.', 'nation-builders' ); ?></li>
			<li><?php esc_html_e( 'Form delivery depends on the site being able to send mail. If messages do not arrive, install an SMTP plugin.', 'nation-builders' ); ?></li>
		</ul>
	</div>
	<?php
}
