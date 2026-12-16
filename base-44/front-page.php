<?php
/**
 * Front page: a single editorial narrative, every block managed from the dashboard.
 *
 * @package Base44
 */

get_header();

get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/marquee' );
get_template_part( 'template-parts/about' );
get_template_part( 'template-parts/services' );
get_template_part( 'template-parts/portfolio-showcase' );
get_template_part( 'template-parts/featured' );
get_template_part( 'template-parts/process' );
get_template_part( 'template-parts/why' );
get_template_part( 'template-parts/testimonials' );
get_template_part( 'template-parts/journal' );
get_template_part( 'template-parts/inquiry' );
get_template_part( 'template-parts/social' );
get_template_part( 'template-parts/faq' );
get_template_part( 'template-parts/final-cta' );

get_footer();
