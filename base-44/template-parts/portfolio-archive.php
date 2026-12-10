<?php
/**
 * Portfolio archive header, filter bar and grid.
 *
 * @package Base44
 */

$b44_term  = is_tax( 'portfolio_category' ) ? get_queried_object() : null;
$b44_total = (int) wp_count_posts( 'portfolio' )->publish;
$b44_title = $b44_term instanceof WP_Term ? $b44_term->name : __( 'نمونه‌کارها', 'base-44' );
$b44_desc  = $b44_term instanceof WP_Term ? term_description( $b44_term ) : '';
?>
<header class="b44-page-head">
	<div class="b44-shell b44-page-head__inner">
		<p class="eyebrow"><?php esc_html_e( 'آرشیو پروژه‌ها', 'base-44' ); ?></p>
		<h1><?php echo esc_html( $b44_title ); ?></h1>
		<?php if ( $b44_desc ) : ?>
			<div class="lead b44-page-head__desc"><?php echo wp_kses_post( $b44_desc ); ?></div>
		<?php else : ?>
			<p class="lead b44-page-head__desc">
				<?php esc_html_e( 'مجموعه‌ای از هویت‌های بصری، چاپ، محتوای شبکه‌های اجتماعی و ویدیو — هر پروژه با جزئیات کامل.', 'base-44' ); ?>
			</p>
		<?php endif; ?>
	</div>
</header>

<?php b44_filter_bar( $b44_term instanceof WP_Term ? $b44_term->slug : '', $b44_total ); ?>

<div class="b44-shell b44-archive">
	<div class="b44-grid" data-b44-grid aria-live="polite">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				b44_portfolio_card( get_the_ID() );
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
