<?php
/**
 * "Aperture" hero — full-bleed studio photo with the headline emerging from
 * behind the laptop. #hero-portal is the hook for the Phase 2 scroll scene.
 *
 * @package Base44
 */

$b44_hero_image = b44_hero_image_url();
$b44_telegram   = b44_telegram_url();
?>
<section id="hero-portal" class="hero-section" data-b44-hero data-b44-scene="hero" aria-labelledby="hero-title">
	<div class="hero__media" data-b44-hero-media>
		<img class="hero__img"
			src="<?php echo esc_url( $b44_hero_image ); ?>"
			alt="<?php esc_attr_e( 'میز کار استودیو با لپ‌تاپ، فنجان قهوه و دفتر طراحی', 'base-44' ); ?>"
			width="736" height="805"
			fetchpriority="high" decoding="async">
		<span class="hero__scrim" aria-hidden="true"></span>
		<span class="hero__aperture" aria-hidden="true"></span>
		<span class="hero__zoom" aria-hidden="true"></span>
		<span class="hero__flash" aria-hidden="true"></span>
	</div>

	<span class="hero__rail" aria-hidden="true">
		<span>STUDIO</span>
		<span class="hero__rail-rule"></span>
		<span>EST. ۱۳۹۶</span>
	</span>

	<div class="b44-shell hero__inner">
		<div class="hero__content">
			<p class="eyebrow hero__eyebrow"><?php echo esc_html( b44_opt( 'hero_eyebrow' ) ); ?></p>

			<h1 id="hero-title" class="hero__title">
				<span class="hero__title-main"><?php echo esc_html( b44_opt( 'hero_title' ) ); ?></span>
				<span class="hero__title-latin" aria-hidden="true"><?php echo esc_html( b44_opt( 'hero_title_latin' ) ); ?></span>
			</h1>

			<p class="hero__sub"><?php echo esc_html( b44_opt( 'hero_subtitle' ) ); ?></p>

			<div class="hero__actions">
				<a class="btn-bronze" href="<?php echo esc_url( b44_opt( 'hero_cta_url' ) ); ?>">
					<span><?php echo esc_html( b44_opt( 'hero_cta_label' ) ); ?></span>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>

				<?php if ( $b44_telegram ) : ?>
					<a class="btn-ghost" href="<?php echo esc_url( $b44_telegram ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo b44_icon( 'telegram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( b44_opt( 'hero_cta2_label' ) ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="hero__foot">
			<p class="hero__caption"><?php esc_html_e( 'طراحی گرافیک · هویت بصری · تدوین ویدیو', 'base-44' ); ?></p>
			<a class="hero__scroll" href="#portfolio">
				<span><?php esc_html_e( 'برای دیدن کارها اسکرول کنید', 'base-44' ); ?></span>
				<span class="hero__scroll-line" aria-hidden="true"></span>
			</a>
		</div>
	</div>
</section>
