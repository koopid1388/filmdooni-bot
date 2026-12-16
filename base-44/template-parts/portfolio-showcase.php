<?php
/**
 * Featured portfolio gallery: asymmetric editorial grid with category filtering.
 *
 * @package Base44
 */

$b44_count  = max( 1, (int) b44_opt( 'showcase_count', 6 ) );
$b44_source = (string) b44_opt( 'showcase_source', 'featured' );

$b44_args = array(
	'posts_per_page' => $b44_count,
);

if ( 'featured' === $b44_source ) {
	$b44_args['meta_query'] = array(
		array(
			'key'     => '_b44_featured',
			'value'   => '1',
			'compare' => '=',
		),
	);
}

$b44_query = b44_portfolio_query( $b44_args );

// Fall back to the latest projects when nothing is flagged as featured yet.
if ( ! $b44_query->have_posts() && 'featured' === $b44_source ) {
	$b44_query = b44_portfolio_query( array( 'posts_per_page' => $b44_count ) );
}

$b44_archive = get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' );
$b44_total   = (int) wp_count_posts( 'portfolio' )->publish;
?>
<section id="portfolio" class="b44-section b44-work" aria-labelledby="portfolio-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'portfolio_eyebrow' ) ); ?></p>
				<h2 id="portfolio-title"><?php echo esc_html( b44_opt( 'portfolio_title' ) ); ?></h2>
			</div>
			<div class="b44-section__aside">
				<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'portfolio_lead' ) ); ?></p>
				<a class="b44-section__more" href="<?php echo esc_url( $b44_archive ); ?>">
					<span><?php esc_html_e( 'همه پروژه‌ها', 'base-44' ); ?></span>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</header>
	</div>

	<?php b44_filter_bar( '', $b44_total ); ?>

	<div class="b44-shell">
		<div class="b44-grid" data-b44-grid aria-live="polite">
			<?php
			if ( $b44_query->have_posts() ) {
				$b44_index = 0;
				while ( $b44_query->have_posts() ) {
					$b44_query->the_post();
					b44_portfolio_card( get_the_ID(), true, $b44_index );
					$b44_index++;
				}
				wp_reset_postdata();
			} else {
				?>
				<p class="b44-empty">
					<?php esc_html_e( 'هنوز پروژه‌ای منتشر نشده است. از پیشخوان، در بخش «نمونه‌کارها»، اولین پروژه را اضافه کنید.', 'base-44' ); ?>
				</p>
				<?php
			}
			?>
		</div>
	</div>
</section>
