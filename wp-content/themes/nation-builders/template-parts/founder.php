<?php
/**
 * "Meet Mr Newman" — the founder.
 *
 * The biography is empty until someone writes one, in which case the section
 * shows the name, the role and the photograph alone rather than inventing
 * anything about him.
 *
 * @package NationBuilders
 */

$nb_portrait = nation_builders_image_id( 'founder_image' );
$nb_position = nation_builders_text( 'founder_image_position' );
$nb_bio      = nation_builders_text( 'founder_bio' );
$nb_quote    = nation_builders_text( 'founder_quote' );

if ( ! $nb_portrait && '' === trim( nation_builders_text( 'founder_heading' ) ) ) {
	return;
}
?>
<section class="section founder"<?php echo nation_builders_section_id( 'founder' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap founder-grid">
		<?php if ( $nb_portrait ) : ?>
			<figure class="founder-photo">
				<?php
				nation_builders_photo_button(
					$nb_portrait,
					/* translators: %s: person's name. */
					sprintf( __( 'Enlarge photograph of %s', 'nation-builders' ), wp_strip_all_tags( nation_builders_text( 'founder_heading' ) ) ),
					$nb_position,
					'lazy',
					false,
					'(max-width: 850px) 100vw, 460px'
				);
				?>
			</figure>
		<?php endif; ?>

		<div class="founder-text">
			<p class="eyebrow"><?php nation_builders_the_text( 'founder_eyebrow' ); ?></p>
			<h2><?php nation_builders_the_text( 'founder_heading' ); ?></h2>
			<?php if ( '' !== trim( nation_builders_text( 'founder_role' ) ) ) : ?>
				<p class="founder-role"><?php nation_builders_the_text( 'founder_role' ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== trim( $nb_bio ) ) : ?>
				<?php foreach ( nation_builders_lines( $nb_bio ) as $nb_paragraph ) : ?>
					<p class="sub"><?php echo esc_html( $nb_paragraph ); ?></p>
				<?php endforeach; ?>
			<?php endif; ?>

			<?php if ( '' !== trim( $nb_quote ) ) : ?>
				<p class="founder-quote"><?php echo esc_html( $nb_quote ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
