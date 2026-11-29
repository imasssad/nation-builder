<?php
/**
 * The service grid.
 *
 * @package NationBuilders
 */

$nb_services = nation_builders_get_items( 'nb_service', nation_builders_limit_args( 'services' ) );
?>
<section class="section"<?php echo nation_builders_section_id( 'services' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<div class="sectionhead">
			<div>
				<p class="eyebrow"><?php nation_builders_the_text( 'services_eyebrow' ); ?></p>
				<h2><?php nation_builders_the_text( 'services_heading' ); ?></h2>
				<p class="sub"><?php nation_builders_the_text( 'services_sub' ); ?></p>
			</div>
		</div>

		<div class="service-grid" id="service-grid">
			<?php
			foreach ( $nb_services as $nb_service ) :
				$nb_icon  = (string) get_post_meta( $nb_service->ID, '_nb_icon', true );
				$nb_tag   = (string) get_post_meta( $nb_service->ID, '_nb_tag', true );
				$nb_items = nation_builders_lines( get_post_meta( $nb_service->ID, '_nb_items', true ) );
				?>
				<article class="service" id="service-<?php echo esc_attr( $nb_service->post_name ); ?>">
					<div class="sicon" aria-hidden="true"><?php nation_builders_icon( $nb_icon ); ?></div>
					<h3><?php echo esc_html( get_the_title( $nb_service ) ); ?></h3>
					<?php if ( $nb_service->post_excerpt ) : ?>
						<p class="service-summary"><?php echo esc_html( $nb_service->post_excerpt ); ?></p>
					<?php endif; ?>
					<?php if ( $nb_items ) : ?>
						<ul>
							<?php foreach ( $nb_items as $nb_item ) : ?>
								<li><?php echo esc_html( $nb_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( $nb_tag ) : ?>
						<div class="tag"><?php echo esc_html( $nb_tag ); ?></div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<p class="fine"><?php nation_builders_the_text( 'services_fine' ); ?></p>
	</div>
</section>
