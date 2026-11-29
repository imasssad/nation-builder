<?php
/**
 * The three-item credential strip under the hero.
 *
 * @package NationBuilders
 */

$nb_items = array(
	'strip_one'   => '<path d="M3 11l9-8 9 8v10H3zM9 21v-7h6v7"></path>',
	'strip_two'   => '<path d="M4 21V4h11v17M15 10h5v11M7 8h5M7 12h5M7 16h5M2 21h20"></path>',
	'strip_three' => '<path d="M12 3l9 5-9 5-9-5zM6 10v7l6 4 6-4v-7M21 8v8"></path>',
);
?>
<div class="strip">
	<div class="wrap">
		<?php foreach ( $nb_items as $nb_key => $nb_path ) : ?>
			<div>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><?php echo $nb_path; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup above. ?></svg>
				<?php nation_builders_the_text( $nb_key ); ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
