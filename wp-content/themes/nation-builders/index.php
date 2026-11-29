<?php
/**
 * The blog index, and the fallback template for any view without its own.
 *
 * The site is a one-page design; this exists so posts, archives and searches
 * still render in the site's styling rather than falling back to nothing.
 *
 * @package NationBuilders
 */

get_header();

if ( nation_builders_do_location( 'archive' ) ) {
	get_footer();
	return;
}
?>
<main id="home">
	<div class="page-hero">
		<div class="wrap">
			<h1>
				<?php
				if ( is_home() && ! is_front_page() ) {
					echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) );
				} elseif ( is_search() ) {
					/* translators: %s: search query. */
					printf( esc_html__( 'Search results for “%s”', 'nation-builders' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
				} else {
					esc_html_e( 'Latest updates', 'nation-builders' );
				}
				?>
			</h1>
			<?php if ( is_archive() && get_the_archive_description() ) : ?>
				<p class="sub"><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="entry">
		<div class="wrap">
			<?php if ( have_posts() ) : ?>
				<div class="entry-list">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article <?php post_class( 'entry-card' ); ?>>
							<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
							<a class="btn outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'nation-builders' ); ?> <span class="arrow">&rsaquo;</span></a>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'class'     => 'pagination',
						'mid_size'  => 2,
						'prev_text' => esc_html__( 'Previous', 'nation-builders' ),
						'next_text' => esc_html__( 'Next', 'nation-builders' ),
					)
				);
				?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing found.', 'nation-builders' ); ?></p>
				<p><a class="btn primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'nation-builders' ); ?></a></p>
			<?php endif; ?>
		</div>
	</div>
</main>
<?php
get_footer();
