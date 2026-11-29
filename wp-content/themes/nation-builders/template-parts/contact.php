<?php
/**
 * The contact section and the inquiry form.
 *
 * @package NationBuilders
 */

$nb_headings = nation_builders_inquiry_headings();
?>
<section class="section contact dark"<?php echo nation_builders_section_id( 'contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<div>
			<p class="eyebrow"><?php nation_builders_the_text( 'contact_eyebrow' ); ?></p>
			<h2><?php nation_builders_the_text( 'contact_heading' ); ?></h2>
			<p class="sub"><?php nation_builders_the_text( 'contact_sub' ); ?></p>
			<div class="contact-note"><?php nation_builders_the_html( 'contact_note' ); ?></div>
		</div>
		<div class="contact-card">
			<div class="inquiry-heading">
				<h3 id="inquiry-heading"><?php echo esc_html( $nb_headings['quote'][0] ); ?><span><?php echo esc_html( $nb_headings['quote'][1] ); ?></span></h3>
				<button class="return-quote" id="return-quote" type="button" hidden><?php esc_html_e( 'Return to quote request', 'nation-builders' ); ?></button>
			</div>
			<?php nation_builders_render_inquiry_form(); ?>
			<p class="status" id="status" role="status" aria-live="polite"></p>
		</div>
	</div>
</section>
