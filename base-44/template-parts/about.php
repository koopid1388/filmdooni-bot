<?php
/**
 * About: editorial introduction with portrait, philosophy and signature.
 *
 * @package Base44
 */

$b44_image = b44_opt( 'about_image' ) ? b44_opt( 'about_image' ) : B44_URI . '/assets/img/about-studio.jpg';
$b44_philosophy = b44_list_option( 'about_philosophy' );
$b44_cta  = b44_about_cta_url();
?>
<section id="about" class="b44-section b44-about" aria-labelledby="about-title">
	<div class="b44-shell b44-about__grid">
		<figure class="b44-about__media" data-b44-reveal>
			<img src="<?php echo esc_url( $b44_image ); ?>"
				alt="<?php echo esc_attr( b44_opt( 'about_image_alt' ) ); ?>"
				width="900" height="1125" loading="lazy" decoding="async">
			<?php if ( b44_opt( 'location' ) ) : ?>
				<figcaption class="b44-about__caption">
					<span><?php echo esc_html( b44_opt( 'location' ) ); ?></span>
					<span><?php echo esc_html( b44_opt( 'brand_latin' ) ); ?></span>
				</figcaption>
			<?php endif; ?>
		</figure>

		<div class="b44-about__body" data-b44-reveal>
			<p class="eyebrow"><?php echo esc_html( b44_opt( 'about_eyebrow' ) ); ?></p>
			<h2 id="about-title"><?php echo esc_html( b44_opt( 'about_title' ) ); ?></h2>

			<div class="b44-about__text lead">
				<?php echo wp_kses_post( wpautop( b44_opt( 'about_text' ) ) ); ?>
			</div>

			<?php if ( $b44_philosophy ) : ?>
				<ul class="b44-about__philosophy" role="list">
					<?php foreach ( $b44_philosophy as $b44_line ) : ?>
						<li><?php echo esc_html( $b44_line ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<p class="b44-about__sign" aria-hidden="true"><?php echo esc_html( b44_opt( 'brand_name' ) ); ?></p>

			<a class="btn" href="<?php echo esc_url( $b44_cta ); ?>">
				<span><?php echo esc_html( b44_opt( 'about_cta_label' ) ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>
