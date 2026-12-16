<?php
/**
 * Services grid, driven by the "خدمات" post type.
 *
 * @package Base44
 */

$b44_services = b44_get_services();

if ( ! $b44_services ) {
	$b44_services = b44_service_fallback();
}
?>
<section id="services" class="b44-section b44-section--cream b44-services" aria-labelledby="services-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'services_eyebrow' ) ); ?></p>
				<h2 id="services-title"><?php echo esc_html( b44_opt( 'services_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'services_lead' ) ); ?></p>
		</header>

		<div class="b44-services__grid b44-stagger" role="list">
			<?php foreach ( $b44_services as $b44_index => $b44_service ) : ?>
				<?php
				$b44_id    = is_object( $b44_service ) ? $b44_service->ID : 0;
				$b44_title = is_object( $b44_service ) ? get_the_title( $b44_service ) : $b44_service['title'];
				$b44_text  = is_object( $b44_service ) ? get_the_excerpt( $b44_service ) : $b44_service['text'];
				$b44_latin = $b44_id ? get_post_meta( $b44_id, '_b44_service_latin', true ) : $b44_service['latin'];
				$b44_icon  = $b44_id ? get_post_meta( $b44_id, '_b44_service_icon', true ) : $b44_service['icon'];
				$b44_icon  = $b44_icon ? $b44_icon : b44_service_icon_name( $b44_index );
				?>
				<article class="b44-service" role="listitem" data-b44-reveal style="--i:<?php echo esc_attr( (string) $b44_index ); ?>">
					<div class="b44-service__top">
						<span class="b44-service__icon" aria-hidden="true"><?php echo b44_icon( $b44_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="b44-service__num" aria-hidden="true"><?php echo esc_html( b44_fa_digits( str_pad( (string) ( $b44_index + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
					</div>

					<h3 class="b44-service__title"><?php echo esc_html( $b44_title ); ?></h3>
					<?php if ( $b44_latin ) : ?>
						<span class="b44-service__latin"><?php echo esc_html( $b44_latin ); ?></span>
					<?php endif; ?>

					<div class="b44-service__text"><?php echo wp_kses_post( wpautop( $b44_text ) ); ?></div>

					<a class="b44-service__link" href="#contact" data-b44-service-link="<?php echo esc_attr( $b44_title ); ?>">
						<span><?php esc_html_e( 'سفارش این خدمت', 'base-44' ); ?></span>
						<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
