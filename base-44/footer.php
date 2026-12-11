<?php
/**
 * Site footer, contact strip, lightbox shell.
 *
 * @package Base44
 */

$b44_channels = b44_contact_channels();
$b44_year     = b44_fa_digits( wp_date( 'Y' ) );
?>
	</main>

	<footer id="colophon" class="b44-footer">
		<div class="b44-shell b44-footer__grid">
			<div class="b44-footer__brand">
				<span class="b44-brand__mark" aria-hidden="true"><?php echo esc_html( b44_brand_mark() ); ?></span>
				<p class="b44-footer__name"><?php echo esc_html( b44_opt( 'brand_name' ) ); ?></p>
				<p class="b44-footer__latin"><?php echo esc_html( b44_opt( 'brand_latin' ) ); ?></p>
				<p class="b44-footer__tagline"><?php echo esc_html( b44_opt( 'hero_eyebrow' ) ); ?></p>
			</div>

			<nav class="b44-footer__nav" aria-label="<?php esc_attr_e( 'منوی پابرگ', 'base-44' ); ?>">
				<h2 class="b44-footer__title"><?php esc_html_e( 'دسترسی سریع', 'base-44' ); ?></h2>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'b44-footer__list',
					'depth'          => 1,
					'fallback_cb'    => 'b44_nav_fallback',
				) );
				?>
			</nav>

			<div class="b44-footer__contact">
				<h2 class="b44-footer__title"><?php esc_html_e( 'ارتباط', 'base-44' ); ?></h2>
				<ul class="b44-footer__list">
					<?php foreach ( $b44_channels as $b44_channel ) : ?>
						<li>
							<a href="<?php echo esc_url( $b44_channel['url'] ); ?>"<?php echo ! empty( $b44_channel['external'] ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
								<?php echo b44_icon( $b44_channel['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span dir="<?php echo is_rtl() && ! preg_match( '/[\x{0600}-\x{06FF}]/u', $b44_channel['value'] ) ? 'ltr' : 'rtl'; ?>"><?php echo esc_html( $b44_channel['value'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( b44_opt( 'location' ) ) : ?>
					<p class="b44-footer__location"><?php echo esc_html( b44_opt( 'location' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>

		<div class="b44-shell b44-footer__bar">
			<p class="b44-footer__copy">
				<?php
				printf(
					/* translators: 1: current year, 2: studio name */
					esc_html__( '© %1$s — %2$s. تمام حقوق محفوظ است.', 'base-44' ),
					esc_html( $b44_year ),
					esc_html( b44_opt( 'brand_name' ) )
				);
				?>
			</p>
			<a class="b44-footer__top" href="#page" data-b44-top>
				<?php echo b44_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'بازگشت به بالا', 'base-44' ); ?></span>
			</a>
		</div>
	</footer>
</div><!-- #page -->

<?php get_template_part( 'template-parts/lightbox' ); ?>

<?php wp_footer(); ?>
</body>
</html>
