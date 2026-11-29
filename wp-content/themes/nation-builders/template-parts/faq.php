<?php
/**
 * Project questions.
 *
 * @package NationBuilders
 */

$nb_faqs = nation_builders_get_items( 'nb_faq', nation_builders_limit_args( 'faq' ) );

if ( ! $nb_faqs ) {
	return;
}
?>
<section class="section seo-faq"<?php echo nation_builders_section_id( 'faq' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the helper. ?>>
	<div class="wrap">
		<p class="eyebrow"><?php nation_builders_the_text( 'faq_eyebrow' ); ?></p>
		<h2><?php nation_builders_the_text( 'faq_heading' ); ?></h2>
		<div class="faq-grid">
			<?php foreach ( $nb_faqs as $nb_faq ) : ?>
				<article>
					<h3><?php echo esc_html( get_the_title( $nb_faq ) ); ?></h3>
					<?php echo wp_kses_post( wpautop( $nb_faq->post_content ) ); ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
