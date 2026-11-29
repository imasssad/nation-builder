<?php
/**
 * The photograph lightbox.
 *
 * @package NationBuilders
 */

?>
<dialog class="photo-dialog" id="photo-dialog" aria-label="<?php esc_attr_e( 'Training photograph', 'nation-builders' ); ?>">
	<button class="close-photo" type="button"><?php esc_html_e( 'Close', 'nation-builders' ); ?> &times;</button>
	<img alt="" />
	<p></p>
	<a class="btn primary dialog-quote" href="<?php echo esc_url( nation_builders_anchor( '#contact' ) ); ?>" data-mode="quote"><?php esc_html_e( 'Request Quote', 'nation-builders' ); ?></a>
</dialog>
