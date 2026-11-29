<?php
/**
 * The front page — the whole one-page site.
 *
 * The sections appear in the same order as the source document. Each is a
 * template part so a section can be reordered, removed or promoted to a page
 * of its own without touching the others.
 *
 * @package NationBuilders
 */

get_header();
?>
<main id="home">
	<?php
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/strip' );
	get_template_part( 'template-parts/mission' );
	get_template_part( 'template-parts/fieldwork' );
	get_template_part( 'template-parts/services' );
	get_template_part( 'template-parts/sectors' );
	get_template_part( 'template-parts/apprenticeships' );
	get_template_part( 'template-parts/technology' );
	get_template_part( 'template-parts/quality' );
	get_template_part( 'template-parts/faq' );
	get_template_part( 'template-parts/contact' );
	?>
</main>
<?php
get_template_part( 'template-parts/photo-dialog' );
get_footer();
