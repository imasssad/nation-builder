<?php
/**
 * The front page — the whole one-page site.
 *
 * If the owner has made a static front page and genuinely built THAT page in
 * Elementor, their page wins: that is the documented way to take the home
 * page over in a builder, and overruling it would be rude. Otherwise the
 * theme draws its own sections.
 *
 * @package NationBuilders
 */

get_header();

if ( nation_builders_front_page_is_owner_built() ) :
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
else :
	nation_builders_render_sections();
endif;

get_footer();
