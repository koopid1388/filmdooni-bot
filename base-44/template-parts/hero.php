<?php
/**
 * Hero: full-height sun-drenched studio scene with the headline set in vellum.
 *
 * @package Base44
 */

$b44_hero_image = b44_hero_image_url();
$b44_hero_alt   = b44_opt( 'hero_image_alt' );
?>
<section id="hero" class="b44-hero" data-b44-hero aria-labelledby="hero-title">
	<div class="b44-hero__media" data-b44-hero-media>
		<img class="b44-hero__img"
			src="<?php echo esc_url( $b44_hero_image ); ?>"
			alt="<?php echo esc_attr( $b44_hero_alt ); ?>"
			width="1920" height="1080"
			fetchpriority="high" decoding="async">
		<span class="b44-hero__veil" aria-hidden="true"></span>
	</div>

	<span class="b44-hero__rail" aria-hidden="true">
		<span>STUDIO</span>
		<span class="b44-hero__rail-rule"></span>
		<span><?php echo esc_html( b44_opt( 'hero_rail' ) ); ?></span>
	</span>

	<div class="b44-shell b44-hero__inner">
		<div class="b44-hero__content">
			<p class="eyebrow"><?php echo esc_html( b44_opt( 'hero_eyebrow' ) ); ?></p>

			<h1 id="hero-title" class="b44-hero__title"><?php echo esc_html( b44_opt( 'hero_title' ) ); ?></h1>

			<p class="b44-hero__sub"><?php echo esc_html( b44_opt( 'hero_subtitle' ) ); ?></p>

			<div class="b44-hero__actions">
				<a class="btn-gold" href="<?php echo esc_url( b44_cta_url( 'hero_cta_url', '#portfolio' ) ); ?>">
					<span><?php echo esc_html( b44_opt( 'hero_cta_label' ) ); ?></span>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>

				<a class="btn-ghost" href="<?php echo esc_url( b44_cta_url( 'hero_cta2_url', '#contact' ) ); ?>">
					<span><?php echo esc_html( b44_opt( 'hero_cta2_label' ) ); ?></span>
				</a>
			</div>
		</div>

		<div class="b44-hero__foot">
			<p class="b44-hero__caption"><?php echo esc_html( b44_opt( 'hero_caption' ) ); ?></p>
			<a class="b44-hero__scroll" href="#portfolio">
				<span><?php esc_html_e( 'برای دیدن نمونه‌کارها اسکرول کنید', 'base-44' ); ?></span>
				<span class="b44-hero__scroll-line" aria-hidden="true"></span>
			</a>
		</div>
	</div>
</section>
