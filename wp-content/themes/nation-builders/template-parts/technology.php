<?php
/**
 * Technology-enhanced education — the three technology photo cards.
 *
 * @package NationBuilders
 */

$nb_photos = nation_builders_photos_for( 'technology' );
?>
<section class="section technology dark" id="technology">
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
