<?php
/**
 * Template Name: Nation Builders one-page site
 *
 * Renders the full one-page design on any page it is assigned to, ignoring
 * that page's own content.
 *
 * Two reasons to use it rather than relying on front-page.php:
 *
 *  - Page builders such as Elementor replace the theme's template through the
 *    template_include filter when a page is set to one of their own page
 *    templates. That happens after the template hierarchy has already chosen
 *    front-page.php, so the design disappears and only the header and footer
 *    are left. Assigning this template instead takes the page back off the
 *    builder.
 *  - It allows the design to live somewhere other than the front page.
 *
 * @package NationBuilders
 */

get_header();
nation_builders_render_sections();
get_footer();
