<?php
/**
 * Wireman apprenticeship pathways.
 *
 * @package NationBuilders
 */

$nb_pathways = nation_builders_get_items( 'nb_pathway', nation_builders_limit_args( 'apprenticeships' ) );
$nb_stages   = array( 'stage_one', 'stage_two', 'stage_three', 'stage_four' );
?>
<section class="section"<?php echo nation_builders_section_id( 'apprenticeships' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<p class="eyebrow"><?php nation_builders_the_text( 'apprentice_eyebrow' ); ?></p>
		<h2><?php nation_builders_the_text( 'apprentice_heading' ); ?></h2>
		<p class="sub"><?php nation_builders_the_text( 'apprentice_sub' ); ?></p>

		<?php if ( $nb_pathways ) : ?>
			<div class="paths">
				<?php
				foreach ( $nb_pathways as $nb_pathway ) :
					$nb_track   = (string) get_post_meta( $nb_pathway->ID, '_nb_track', true );
					$nb_intro   = (string) get_post_meta( $nb_pathway->ID, '_nb_intro', true );
					$nb_heading = (string) get_post_meta( $nb_pathway->ID, '_nb_list_heading', true );
					$nb_items   = nation_builders_lines( get_post_meta( $nb_pathway->ID, '_nb_items', true ) );
					$nb_career  = (string) get_post_meta( $nb_pathway->ID, '_nb_career', true );
					?>
					<article class="path">
						<div class="path-head">
							<?php if ( $nb_track ) : ?>
								<span class="track"><?php echo esc_html( $nb_track ); ?></span>
							<?php endif; ?>
							<h3><?php echo esc_html( get_the_title( $nb_pathway ) ); ?></h3>
							<?php if ( $nb_intro ) : ?>
								<p><?php echo esc_html( $nb_intro ); ?></p>
							<?php endif; ?>
						</div>
						<div class="path-body">
							<?php if ( $nb_heading ) : ?>
								<h4><?php echo esc_html( $nb_heading ); ?></h4>
							<?php endif; ?>
							<?php if ( $nb_items ) : ?>
								<ul>
									<?php foreach ( $nb_items as $nb_item ) : ?>
										<li><?php echo esc_html( $nb_item ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( $nb_career ) : ?>
								<div class="career">
									<strong><?php esc_html_e( 'Potential career progression:', 'nation-builders' ); ?></strong>
									<?php echo esc_html( $nb_career ); ?>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="progression">
			<?php
			$nb_number = 0;

			foreach ( $nb_stages as $nb_stage ) :
				$nb_number++;
				?>
				<div class="step">
					<span class="step-no">
						<?php
						printf(
							/* translators: %s: zero-padded stage number. */
							esc_html__( 'STAGE %s', 'nation-builders' ),
							esc_html( str_pad( (string) $nb_number, 2, '0', STR_PAD_LEFT ) )
						);
						?>
					</span>
					<h3><?php nation_builders_the_text( $nb_stage ); ?></h3>
				</div>
			<?php endforeach; ?>
		</div>

		<p class="fine"><?php nation_builders_the_text( 'apprentice_fine' ); ?></p>

		<div class="actions">
			<a class="btn darkbtn" href="<?php echo esc_url( nation_builders_anchor( '#contact' ) ); ?>" data-mode="apprentice"><?php nation_builders_the_text( 'apprentice_cta_one' ); ?> <span class="arrow">&rsaquo;</span></a>
			<a class="btn outline" href="<?php echo esc_url( nation_builders_anchor( '#contact' ) ); ?>" data-mode="partner"><?php nation_builders_the_text( 'apprentice_cta_two' ); ?> <span class="arrow">&rsaquo;</span></a>
		</div>
	</div>
</section>
