<?php
/**
 * Template Name: Full width (for page builders)
 *
 * No reading column and no heading: the page controls its own layout, which
 * is what a page built in a builder expects. The site header and footer stay,
 * so the page still sits inside the site.
 *
 * @package NationBuilders
 */

get_header();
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
