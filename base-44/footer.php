<?php
/**
 * Site footer: contact strip, navigation, social links.
 *
 * @package Base44
 */

$b44_channels = b44_contact_channels();
$b44_social   = b44_social_links();
$b44_year     = b44_fa_digits( wp_date( 'Y' ) );
?>
	</main>

	<footer id="colophon" class="b44-footer">
		<div class="b44-shell b44-footer__grid">
			<div class="b44-footer__brand">
				<span class="b44-brand__mark" aria-hidden="true">ح</span>
				<p class="b44-footer__name"><?php echo esc_html( b44_opt( 'brand_name' ) ); ?></p>
				<p class="b44-footer__latin"><?php echo esc_html( b44_opt( 'brand_latin' ) ); ?></p>
				<p class="b44-footer__tagline"><?php echo esc_html( b44_opt( 'footer_tagline' ) ); ?></p>
			</div>

			<nav class="b44-footer__nav" aria-label="<?php esc_attr_e( 'منوی پابرگ', 'base-44' ); ?>">
				<h2 class="b44-footer__title"><?php esc_html_e( 'دسترسی سریع', 'base-44' ); ?></h2>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'b44-footer__list',
					'depth'          => 1,
					'fallback_cb'    => 'b44_footer_nav_fallback',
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
								<span dir="<?php echo b44_text_dir( $b44_channel['value'] ); ?>"><?php echo esc_html( $b44_channel['value'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( b44_opt( 'location' ) ) : ?>
					<p class="b44-footer__location"><?php echo esc_html( b44_opt( 'location' ) ); ?></p>
				<?php endif; ?>
			</div>

			<div class="b44-footer__follow">
				<h2 class="b44-footer__title"><?php esc_html_e( 'شبکه‌های اجتماعی', 'base-44' ); ?></h2>
				<?php if ( $b44_social ) : ?>
					<ul class="b44-footer__social" role="list">
						<?php foreach ( $b44_social as $b44_item ) : ?>
							<li>
								<a href="<?php echo esc_url( $b44_item['url'] ); ?>" target="_blank" rel="noopener noreferrer"
									aria-label="<?php echo esc_attr( $b44_item['label'] ); ?>">
									<?php echo b44_icon( $b44_item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="b44-shell b44-footer__bar">
			<p class="b44-footer__copy">
				<?php
				printf(
					/* translators: 1: current year, 2: brand name */
					esc_html__( '© %1$s — تمامی حقوق این وب‌سایت متعلق به %2$s است.', 'base-44' ),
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
