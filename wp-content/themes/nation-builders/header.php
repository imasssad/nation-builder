<?php
/**
 * The document head and the site header.
 *
 * @package NationBuilders
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#home"><?php esc_html_e( 'Skip to content', 'nation-builders' ); ?></a>

<?php if ( ! nation_builders_do_location( 'header' ) ) : ?>
<header>
	<div class="wrap nav">
		<?php nation_builders_brand(); ?>
		<button class="menu" type="button" aria-expanded="false" aria-controls="navlinks"><?php esc_html_e( 'Menu', 'nation-builders' ); ?></button>
		<?php nation_builders_header_nav(); ?>
	</div>
</header>
<?php endif; ?>
