<?php
/**
 * Client testimonials. Renders only when genuine feedback has been published.
 *
 * @package Base44
 */

$b44_quotes = new WP_Query( array(
	'post_type'      => 'b44_testimonial',
	'posts_per_page' => 6,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	'no_found_rows'  => true,
) );

if ( ! $b44_quotes->have_posts() ) {
	return;
}
?>
<section id="testimonials" class="b44-section b44-section--cream b44-testimonials" aria-labelledby="testimonials-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'testimonials_eyebrow' ) ); ?></p>
				<h2 id="testimonials-title"><?php echo esc_html( b44_opt( 'testimonials_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'testimonials_lead' ) ); ?></p>
		</header>

		<div class="b44-quotes">
			<?php
			while ( $b44_quotes->have_posts() ) :
				$b44_quotes->the_post();
				$b44_company = get_post_meta( get_the_ID(), '_b44_company', true );
				$b44_project = get_post_meta( get_the_ID(), '_b44_project', true );
				?>
				<figure class="b44-quote" data-b44-reveal>
					<span class="b44-quote__mark" aria-hidden="true">”</span>
					<blockquote class="b44-quote__text"><?php echo esc_html( get_the_excerpt() ); ?></blockquote>
					<figcaption class="b44-quote__foot">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'b44-quote__avatar', 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
						<span>
							<span class="b44-quote__name"><?php the_title(); ?></span>
							<?php if ( $b44_company || $b44_project ) : ?>
								<span class="b44-quote__company">
									<?php echo esc_html( implode( ' · ', array_filter( array( $b44_company, $b44_project ) ) ) ); ?>
								</span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
