<?php
/**
 * "From the classroom to the jobsite" — the eight training photo cards.
 *
 * @package NationBuilders
 */

$nb_photos = nation_builders_photos_for( 'fieldwork', nation_builders_limit_args( 'fieldwork' ) );
?>
<section class="section fieldwork"<?php echo nation_builders_section_id( 'fieldwork' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<div class="sectionhead">
			<div>
				<p class="eyebrow"><?php nation_builders_the_text( 'fieldwork_eyebrow' ); ?></p>
				<h2><?php nation_builders_the_text( 'fieldwork_heading' ); ?></h2>
				<p class="sub"><?php nation_builders_the_text( 'fieldwork_sub' ); ?></p>
			</div>
			<a class="btn outline" href="<?php echo esc_url( nation_builders_text( 'fieldwork_cta_url' ) ); ?>"><?php nation_builders_the_text( 'fieldwork_cta_text' ); ?> <span class="arrow">&rsaquo;</span></a>
		</div>

		<?php if ( $nb_photos ) : ?>
			<div class="field-grid">
				<?php
				foreach ( $nb_photos as $nb_photo ) {
					nation_builders_photo_card( $nb_photo );
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
