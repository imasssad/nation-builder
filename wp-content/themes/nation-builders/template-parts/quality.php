<?php
/**
 * "How we work" — the four operating standards.
 *
 * @package NationBuilders
 */

$nb_items = array(
	array( 'quality_one_title', 'quality_one_body' ),
	array( 'quality_two_title', 'quality_two_body' ),
	array( 'quality_three_title', 'quality_three_body' ),
	array( 'quality_four_title', 'quality_four_body' ),
);
?>
<section class="section quality">
	<div class="wrap quality-grid">
		<div>
			<p class="eyebrow"><?php nation_builders_the_text( 'quality_eyebrow' ); ?></p>
			<h2><?php nation_builders_the_lines( 'quality_heading' ); ?></h2>
			<p class="sub"><?php nation_builders_the_text( 'quality_sub' ); ?></p>
		</div>
		<div class="quality-list">
			<?php
			foreach ( $nb_items as $nb_item ) :
				list( $nb_title, $nb_body ) = $nb_item;
				?>
				<div class="quality-item">
					<strong><?php nation_builders_the_text( $nb_title ); ?></strong>
					<p><?php nation_builders_the_text( $nb_body ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
