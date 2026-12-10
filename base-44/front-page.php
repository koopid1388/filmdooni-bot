<?php
/**
 * Front page: hero + modular, content-managed sections.
 *
 * @package Base44
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/gallery-3d' );
get_template_part( 'template-parts/marquee' );
get_template_part( 'template-parts/about' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/portfolio-showcase' );
get_template_part( 'template-parts/inquiry' );

get_footer();
