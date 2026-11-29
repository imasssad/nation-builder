<?php
/**
 * "Your project. Our community." — mission, personnel and the three principles.
 *
 * @package NationBuilders
 */

$nb_figure   = nation_builders_image_id( 'mission_image' );
$nb_position = (string) get_theme_mod( 'nb_mission_image_position', 'center 58%' );
?>
<section class="section mission community-mission"<?php echo nation_builders_section_id( 'mission' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<div>
			<p class="eyebrow"><?php nation_builders_the_text( 'mission_eyebrow' ); ?></p>
			<h2><?php nation_builders_the_text( 'mission_heading' ); ?><br /><span><?php nation_builders_the_text( 'mission_heading_accent' ); ?></span></h2>
			<p class="sub"><?php nation_builders_the_text( 'mission_sub' ); ?></p>
			<p><?php nation_builders_the_text( 'mission_body' ); ?></p>
		</div>

		<?php if ( $nb_figure ) : ?>
			<figure class="mission-visual">
				<?php
				nation_builders_photo_button(
					$nb_figure,
					__( 'Enlarge electrical classroom photo', 'nation-builders' ),
					$nb_position,
					'lazy',
					false,
					// This figure crops a wide photograph into a tall box, so
					// it draws on roughly twice as many source pixels as the
					// box is wide. Measured across the layout's breakpoints.
					'(max-width: 850px) 100vw, 1000px'
				);
				?>
				<figcaption><?php nation_builders_the_text( 'mission_figure_caption' ); ?></figcaption>
				<?php nation_builders_quote_button( '', 'mission-quote' ); ?>
			</figure>
		<?php endif; ?>

		<section class="professional-team" aria-labelledby="professional-team-heading">
			<div>
				<p class="eyebrow"><?php nation_builders_the_text( 'team_eyebrow' ); ?></p>
				<h3 id="professional-team-heading"><?php nation_builders_the_lines( 'team_heading' ); ?></h3>
			</div>
			<p class="team-description"><?php nation_builders_the_html( 'team_description' ); ?></p>
		</section>

		<div class="mission-panel community-principles">
			<div class="big"><?php nation_builders_the_lines( 'principles_heading' ); ?></div>
			<?php
			$nb_principles = array(
				array( '01', 'principle_one_title', 'principle_one_body' ),
				array( '02', 'principle_two_title', 'principle_two_body' ),
				array( '03', 'principle_three_title', 'principle_three_body' ),
			);

			foreach ( $nb_principles as $nb_principle ) :
				list( $nb_number, $nb_title, $nb_body ) = $nb_principle;
				?>
				<div class="principle">
					<div class="num"><?php echo esc_html( $nb_number ); ?></div>
					<div>
						<strong><?php nation_builders_the_text( $nb_title ); ?></strong>
						<p><?php nation_builders_the_text( $nb_body ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
