<?php
/**
 * The 404 page.
 *
 * @package NationBuilders
 */

get_header();
?>
<main id="home">
	<div class="page-hero">
		<div class="wrap">
			<p class="eyebrow"><?php esc_html_e( 'Page not found', 'nation-builders' ); ?></p>
			<h1><?php esc_html_e( 'That page does not exist.', 'nation-builders' ); ?></h1>
			<p class="sub"><?php esc_html_e( 'The address may have changed. The links below cover everything on the site.', 'nation-builders' ); ?></p>
		</div>
	</div>
	<div class="entry">
		<div class="wrap">
			<div class="actions">
				<a class="btn primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'nation-builders' ); ?></a>
				<a class="btn outline" href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Our services', 'nation-builders' ); ?> <span class="arrow">&rsaquo;</span></a>
				<a class="btn outline" href="<?php echo esc_url( home_url( '/#apprenticeships' ) ); ?>"><?php esc_html_e( 'Apprenticeships', 'nation-builders' ); ?> <span class="arrow">&rsaquo;</span></a>
				<a class="btn darkbtn" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Request Quote', 'nation-builders' ); ?></a>
			</div>
			<?php get_search_form(); ?>
		</div>
	</div>
</main>
<?php
get_footer();
