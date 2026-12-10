<?php
/**
 * About section — editable through the Customizer.
 *
 * @package Base44
 */

$b44_about_image = (string) b44_opt( 'about_image' );
$b44_stats       = array();

for ( $b44_i = 1; $b44_i <= 3; $b44_i++ ) {
	$b44_value = (string) b44_opt( 'about_stat' . $b44_i . '_value' );
	$b44_label = (string) b44_opt( 'about_stat' . $b44_i . '_label' );

	if ( $b44_value || $b44_label ) {
		$b44_stats[] = array( $b44_value, $b44_label );
	}
}
?>
<section id="about" class="b44-section b44-about" aria-labelledby="about-title">
	<div class="b44-shell b44-about__grid">
		<figure class="b44-about__figure" data-b44-reveal>
			<?php if ( $b44_about_image ) : ?>
				<img class="b44-about__img" src="<?php echo esc_url( $b44_about_image ); ?>"
					alt="<?php echo esc_attr( b44_opt( 'brand_name' ) ); ?>" loading="lazy" decoding="async">
			<?php else : ?>
				<span class="b44-about__plate" aria-hidden="true">
					<span class="b44-about__monogram">۴۴</span>
					<span class="b44-about__plate-rule"></span>
					<span class="b44-about__plate-text">GRAPHIC DESIGN<br>VIDEO EDITING</span>
				</span>
			<?php endif; ?>
			<figcaption class="b44-about__caption">
				<span><?php echo esc_html( b44_opt( 'location' ) ); ?></span>
				<span><?php echo esc_html( b44_opt( 'brand_latin' ) ); ?></span>
			</figcaption>
		</figure>

		<div class="b44-about__body" data-b44-reveal>
			<p class="eyebrow"><?php esc_html_e( 'درباره من', 'base-44' ); ?></p>
			<h2 id="about-title" class="b44-about__title"><?php echo esc_html( b44_opt( 'about_title' ) ); ?></h2>
			<div class="b44-about__text lead"><?php echo wp_kses_post( wpautop( b44_opt( 'about_text' ) ) ); ?></div>

			<?php if ( $b44_stats ) : ?>
				<ul class="b44-stats" role="list">
					<?php foreach ( $b44_stats as $b44_stat ) : ?>
						<li class="b44-stats__item">
							<span class="b44-stats__value"><?php echo esc_html( b44_fa_digits( $b44_stat[0] ) ); ?></span>
							<span class="b44-stats__label"><?php echo esc_html( $b44_stat[1] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<a class="btn-ghost b44-about__cta" href="#inquiry">
				<span><?php esc_html_e( 'شروع یک همکاری', 'base-44' ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>
