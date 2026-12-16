<?php
/**
 * 404.
 *
 * @package Base44
 */

get_header();
?>
<div class="b44-404">
	<div class="b44-shell">
		<p class="b44-404__code" aria-hidden="true">۴۰۴</p>
		<h1><?php esc_html_e( 'این صفحه در آرشیو نیست', 'base-44' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'ممکن است آدرس تغییر کرده باشد. از میان نمونه‌کارها شروع کنید یا مستقیم پیام دهید.', 'base-44' ); ?></p>

		<div class="b44-actions">
			<a class="btn-gold" href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ?: home_url( '/' ) ); ?>">
				<span><?php esc_html_e( 'نمونه‌کارها', 'base-44' ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span><?php esc_html_e( 'صفحه اصلی', 'base-44' ); ?></span>
			</a>
		</div>

		<div class="b44-404__search"><?php get_search_form(); ?></div>
	</div>
</div>
<?php
get_footer();
