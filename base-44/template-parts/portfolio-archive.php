<?php
/**
 * Portfolio archive body: page head, category filter, asymmetric grid.
 *
 * @package Base44
 */

$b44_active = '';
$b44_total  = (int) wp_count_posts( 'portfolio' )->publish;

if ( is_tax( 'portfolio_category' ) ) {
	$b44_term   = get_queried_object();
	$b44_active = $b44_term && isset( $b44_term->slug ) ? $b44_term->slug : '';
}
?>
<header class="b44-page-head">
	<div class="b44-shell b44-page-head__inner">
		<p class="eyebrow"><?php echo esc_html( b44_opt( 'portfolio_eyebrow' ) ); ?></p>
		<h1>
			<?php
			if ( is_tax( 'portfolio_category' ) ) {
				single_term_title();
			} else {
				echo esc_html( b44_opt( 'portfolio_title' ) );
			}
			?>
		</h1>
		<p class="lead"><?php echo esc_html( b44_opt( 'portfolio_lead' ) ); ?></p>
	</div>
</header>

<section class="b44-section b44-work">
	<?php b44_filter_bar( $b44_active, $b44_total ); ?>

	<div class="b44-shell">
		<div class="b44-grid" data-b44-grid aria-live="polite">
			<?php
			if ( have_posts() ) {
				$b44_index = 0;
				while ( have_posts() ) {
					the_post();
					b44_portfolio_card( get_the_ID(), true, $b44_index );
					$b44_index++;
				}
			} else {
				?>
				<p class="b44-empty"><?php esc_html_e( 'در این دسته هنوز پروژه‌ای منتشر نشده است.', 'base-44' ); ?></p>
				<?php
			}
			?>
		</div>

		<?php b44_pagination(); ?>
	</div>
</section>
