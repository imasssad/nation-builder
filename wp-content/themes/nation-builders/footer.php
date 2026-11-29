<?php
/**
 * The site footer.
 *
 * @package NationBuilders
 */

?>
<?php if ( ! nation_builders_do_location( 'footer' ) ) : ?>
<footer class="footer">
	<div class="wrap">
		<?php nation_builders_brand(); ?>
		<p><?php nation_builders_the_lines( 'footer_text' ); ?></p>
		<?php nation_builders_footer_nav(); ?>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
