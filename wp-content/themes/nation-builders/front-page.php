<?php
/**
 * The front page — the whole one-page site.
 *
 * The sections are rendered by nation_builders_render_sections(), which the
 * "Nation Builders one-page site" page template also uses.
 *
 * @package NationBuilders
 */

get_header();
nation_builders_render_sections();
get_footer();
