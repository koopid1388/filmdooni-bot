<?php
/**
 * Services / capabilities grid, driven by the "خدمات" post type.
 *
 * @package Base44
 */

$b44_services = b44_get_services();

if ( ! $b44_services ) {
	$b44_fallback = array(
		array( __( 'طراحی گرافیک', 'base-44' ), __( 'پوستر، کاور، اینفوگرافیک و هر تصویری که باید در یک نگاه پیام را برساند.', 'base-44' ) ),
		array( __( 'هویت بصری برند', 'base-44' ), __( 'لوگو، رنگ، تایپوگرافی و کتاب برند؛ یک زبان بصری منسجم برای همه‌ی نقاط تماس.', 'base-44' ) ),
		array( __( 'چاپ و کاتالوگ', 'base-44' ), __( 'کاتالوگ، بروشور و بسته‌بندی با نظارت بر رنگ، کاغذ و صحافی تا لحظه تحویل.', 'base-44' ) ),
		array( __( 'بنر و بیلبورد', 'base-44' ), __( 'طرح‌های مقیاس‌پذیر برای فضای شهری و دیجیتال، با خوانایی از فاصله‌های دور.', 'base-44' ) ),
		array( __( 'محتوای شبکه‌های اجتماعی', 'base-44' ), __( 'پست، استوری و کاور ریلز با ریتم مشخص و هویت یکدست در فید.', 'base-44' ) ),
		array( __( 'تدوین ویدیو', 'base-44' ), __( 'تبلیغات کوتاه، ریلز و ویدیوی برند؛ از تدوین و ریتم تا صداگذاری و رنگ.', 'base-44' ) ),
	);
}
?>
<section id="services" class="b44-section b44-services" aria-labelledby="services-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'خدمات', 'base-44' ); ?></p>
				<h2 id="services-title"><?php esc_html_e( 'از ایده تا خروجی چاپ و ویدیو', 'base-44' ); ?></h2>
			</div>
			<p class="lead b44-section__lead">
				<?php esc_html_e( 'هر خدمت یک قطعه از یک سیستم است؛ وقتی کنار هم می‌نشینند، برند یکدست می‌شود. پروژه‌ها به‌صورت تکی یا بسته‌ی کامل قابل سفارش‌اند.', 'base-44' ); ?>
			</p>
		</header>

		<div class="b44-services__grid" role="list">
			<?php if ( $b44_services ) : ?>
				<?php foreach ( $b44_services as $b44_index => $b44_service ) : ?>
					<?php
					$b44_title = get_the_title( $b44_service );
					$b44_text  = get_the_excerpt( $b44_service );
					?>
					<article class="b44-service" role="listitem" data-b44-reveal>
						<span class="b44-service__num" aria-hidden="true"><?php echo esc_html( b44_fa_digits( str_pad( (string) ( $b44_index + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
						<span class="b44-service__icon" aria-hidden="true"><?php echo b44_icon( b44_service_icon_name( $b44_index ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="b44-service__title"><?php echo esc_html( $b44_title ); ?></h3>
						<div class="b44-service__text"><?php echo wp_kses_post( wpautop( $b44_text ) ); ?></div>
						<a class="b44-service__link" href="#inquiry">
							<span><?php esc_html_e( 'سفارش این خدمت', 'base-44' ); ?></span>
							<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
				<?php endforeach; ?>
			<?php else : ?>
				<?php foreach ( $b44_fallback as $b44_index => $b44_item ) : ?>
					<article class="b44-service" role="listitem" data-b44-reveal>
						<span class="b44-service__num" aria-hidden="true"><?php echo esc_html( b44_fa_digits( str_pad( (string) ( $b44_index + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
						<span class="b44-service__icon" aria-hidden="true"><?php echo b44_icon( b44_service_icon_name( $b44_index ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="b44-service__title"><?php echo esc_html( $b44_item[0] ); ?></h3>
						<p class="b44-service__text"><?php echo esc_html( $b44_item[1] ); ?></p>
						<a class="b44-service__link" href="#inquiry">
							<span><?php esc_html_e( 'سفارش این خدمت', 'base-44' ); ?></span>
							<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
