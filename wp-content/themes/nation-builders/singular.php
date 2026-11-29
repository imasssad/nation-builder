<?php
/**
 * A single post or page.
 *
 * @package NationBuilders
 */

get_header();

if ( nation_builders_do_location( 'single' ) ) {
	get_footer();
	return;
}

if ( nation_builders_elementor_has_content() ) :
	?>
	<main id="home" class="nb-builder-page">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
	<?php
	get_footer();
	return;
endif;

while ( have_posts() ) :
	the_post();
	?>
	<main id="home">
		<div class="page-hero">
			<div class="wrap">
				<?php if ( 'post' === get_post_type() ) : ?>
					<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
			</div>
		</div>

		<article <?php post_class( 'entry' ); ?>>
			<div class="wrap">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large' );
				}

				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="pagination">',
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) :
			?>
			<div class="entry">
				<div class="wrap"><?php comments_template(); ?></div>
			</div>
			<?php
		endif;
		?>
	</main>
	<?php
endwhile;

get_footer();
