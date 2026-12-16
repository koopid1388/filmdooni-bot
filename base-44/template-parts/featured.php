<?php
/**
 * Featured case studies: alternating editorial rows.
 *
 * @package Base44
 */

$b44_featured = b44_portfolio_query( array(
	'posts_per_page' => 3,
	'meta_query'     => array(
		array(
			'key'     => '_b44_featured',
			'value'   => '1',
			'compare' => '=',
		),
	),
) );

if ( ! $b44_featured->have_posts() ) {
	$b44_featured = b44_portfolio_query( array( 'posts_per_page' => 3 ) );
}

if ( ! $b44_featured->have_posts() ) {
	return;
}

$b44_archive = get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' );
?>
<section id="featured" class="b44-section b44-featured" aria-labelledby="featured-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'featured_eyebrow' ) ); ?></p>
				<h2 id="featured-title"><?php echo esc_html( b44_opt( 'featured_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'featured_lead' ) ); ?></p>
		</header>

		<div class="b44-features">
			<?php
			$b44_i = 0;
			while ( $b44_featured->have_posts() ) :
				$b44_featured->the_post();
				$b44_terms  = get_the_terms( get_the_ID(), 'portfolio_category' );
				$b44_client = get_post_meta( get_the_ID(), '_b44_client', true );
				$b44_year   = get_post_meta( get_the_ID(), '_b44_year', true );
				$b44_flip   = ( 1 === $b44_i % 2 ) ? ' b44-feature--flip' : '';
				?>
				<article class="b44-feature<?php echo esc_attr( $b44_flip ); ?>" data-b44-reveal>
					<a class="b44-feature__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'b44-wide', array( 'loading' => 'lazy', 'decoding' => 'async' ) );
						}
						?>
					</a>

					<div class="b44-feature__body">
						<span class="b44-feature__index" aria-hidden="true"><?php echo esc_html( b44_fa_digits( str_pad( (string) ( $b44_i + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>

						<?php if ( $b44_terms && ! is_wp_error( $b44_terms ) ) : ?>
							<p class="eyebrow"><?php echo esc_html( implode( ' · ', wp_list_pluck( $b44_terms, 'name' ) ) ); ?></p>
						<?php endif; ?>

						<h3 class="b44-feature__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>

						<p class="b44-feature__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

						<ul class="b44-feature__meta" role="list">
							<?php if ( $b44_client ) : ?>
								<li><strong><?php esc_html_e( 'کارفرما:', 'base-44' ); ?></strong> <?php echo esc_html( $b44_client ); ?></li>
							<?php endif; ?>
							<?php if ( $b44_year ) : ?>
								<li><strong><?php esc_html_e( 'سال:', 'base-44' ); ?></strong> <?php echo esc_html( b44_fa_digits( $b44_year ) ); ?></li>
							<?php endif; ?>
						</ul>

						<a class="b44-feature__link" href="<?php the_permalink(); ?>">
							<span><?php esc_html_e( 'مشاهده پروژه', 'base-44' ); ?></span>
							<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</article>
				<?php
				$b44_i++;
			endwhile;
			wp_reset_postdata();
			?>
		</div>

		<div class="b44-features__foot">
			<a class="btn" href="<?php echo esc_url( $b44_archive ); ?>">
				<span><?php esc_html_e( 'مشاهده همه پروژه‌ها', 'base-44' ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>
