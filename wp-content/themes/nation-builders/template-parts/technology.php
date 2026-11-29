<?php
/**
 * Technology-enhanced education — the three technology photo cards.
 *
 * @package NationBuilders
 */

$nb_photos = nation_builders_photos_for( 'technology', nation_builders_limit_args( 'technology' ) );
?>
<section class="section technology dark"<?php echo nation_builders_section_id( 'technology' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<p class="eyebrow"><?php nation_builders_the_text( 'technology_eyebrow' ); ?></p>
		<h2><?php nation_builders_the_text( 'technology_heading' ); ?></h2>
		<p class="sub"><?php nation_builders_the_text( 'technology_sub' ); ?></p>

		<?php if ( $nb_photos ) : ?>
			<div class="tech-grid">
				<?php
				foreach ( $nb_photos as $nb_photo ) {
					nation_builders_photo_card( $nb_photo );
				}
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
