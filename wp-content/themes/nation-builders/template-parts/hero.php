<?php
/**
 * Hero: heading, three-photo mosaic and introduction.
 *
 * @package NationBuilders
 */

$nb_main   = nation_builders_image_id( 'hero_main_image' );
$nb_lab    = nation_builders_image_id( 'hero_lab_image' );
$nb_people = nation_builders_image_id( 'hero_people_image' );
?>
<section class="hero dark community-hero">
	<div class="wrap">
		<div class="hero-heading">
			<p class="eyebrow"><?php nation_builders_the_text( 'hero_eyebrow' ); ?></p>
			<h1><?php nation_builders_the_text( 'hero_heading' ); ?></h1>
			<p class="hero-slogan"><?php nation_builders_the_text( 'hero_slogan' ); ?> <span><?php nation_builders_the_text( 'hero_slogan_accent' ); ?></span></p>
		</div>

		<?php if ( $nb_main || $nb_lab || $nb_people ) : ?>
			<div class="hero-mosaic" aria-label="<?php esc_attr_e( 'Photos of electrical instruction and community training', 'nation-builders' ); ?>">
				<?php if ( $nb_main ) : ?>
					<div class="mosaic-main">
						<?php
						nation_builders_photo_button(
							$nb_main,
							__( 'Enlarge on-site electrical instruction photo', 'nation-builders' ),
							'',
							'eager',
							true
						);
						?>
						<div class="mosaic-caption">
							<span><?php nation_builders_the_text( 'hero_main_caption_eyebrow' ); ?></span>
							<strong><?php nation_builders_the_lines( 'hero_main_caption' ); ?></strong>
							<?php nation_builders_quote_button(); ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $nb_lab ) : ?>
					<div class="mosaic-side mosaic-lab">
						<?php
						nation_builders_photo_button(
							$nb_lab,
							__( 'Enlarge electrical lab photo', 'nation-builders' ),
							'',
							'eager'
						);
						?>
						<span class="mosaic-label"><?php nation_builders_the_text( 'hero_lab_label' ); ?></span>
						<?php nation_builders_quote_button( '', 'mosaic-quote' ); ?>
					</div>
				<?php endif; ?>

				<?php if ( $nb_people ) : ?>
					<div class="mosaic-side mosaic-people">
						<?php
						nation_builders_photo_button(
							$nb_people,
							__( 'Enlarge community mentorship photo', 'nation-builders' ),
							'center 60%',
							'eager'
						);
						?>
						<span class="mosaic-label"><?php nation_builders_the_text( 'hero_people_label' ); ?></span>
						<?php nation_builders_quote_button( '', 'mosaic-quote' ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="hero-intro">
			<p><?php nation_builders_the_text( 'hero_intro' ); ?></p>
			<div class="community-links">
				<a href="<?php echo esc_url( nation_builders_text( 'hero_link_one_url' ) ); ?>"><?php nation_builders_the_text( 'hero_link_one_text' ); ?> <span aria-hidden="true">&#8599;</span></a>
				<a href="<?php echo esc_url( nation_builders_text( 'hero_link_two_url' ) ); ?>"><?php nation_builders_the_text( 'hero_link_two_text' ); ?> <span aria-hidden="true">&#8599;</span></a>
			</div>
		</div>
	</div>
</section>
