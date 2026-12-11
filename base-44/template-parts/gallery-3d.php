<?php
/**
 * The inside of the laptop screen: a 3D corridor of the studio's projects.
 *
 * Rendered inside the pinned hero stage (see template-parts/hero.php), so the
 * visitor walks straight from the laptop scene into the gallery. Frames come
 * from the `portfolio` post type, are filtered by `portfolio_category` on the
 * client, and open the lightbox with the project description.
 *
 * @package Base44
 */

$b44_items = b44_gallery_items( (int) b44_opt( 'gallery_count', 10 ) );

if ( ! $b44_items ) {
	return;
}

$b44_terms = get_terms( array(
	'taxonomy'   => 'portfolio_category',
	'hide_empty' => true,
) );

$b44_terms = ( $b44_terms && ! is_wp_error( $b44_terms ) ) ? $b44_terms : array();
$b44_arch_count = 11;
?>
<div id="gallery" class="b44-g3d" data-b44-g3d aria-labelledby="gallery-title">
	<div class="b44-g3d__viewport" data-b44-g3d-viewport>
		<span class="b44-g3d__lights" aria-hidden="true"></span>

		<div class="b44-g3d__scene" data-b44-g3d-scene>
			<div class="b44-g3d__hall" data-b44-g3d-hall>
				<?php for ( $b44_i = 0; $b44_i < $b44_arch_count; $b44_i++ ) : ?>
					<span class="b44-g3d__arch" style="--i:<?php echo (int) $b44_i; ?>" aria-hidden="true"></span>
				<?php endfor; ?>

				<?php foreach ( $b44_items as $b44_index => $b44_item ) : ?>
					<?php
					$b44_side = ( 0 === $b44_index % 2 ) ? -1 : 1;
					$b44_meta = array_filter( array(
						$b44_item['client'],
						$b44_item['year'] ? b44_fa_digits( $b44_item['year'] ) : '',
					) );
					?>
					<a class="b44-g3d__frame"
						href="<?php echo esc_url( $b44_item['url'] ); ?>"
						data-b44-g3d-frame
						data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $b44_item['payload'] ) ); ?>"
						data-terms="<?php echo esc_attr( implode( ' ', $b44_item['terms'] ) ); ?>"
						data-title="<?php echo esc_attr( $b44_item['title'] ); ?>"
						style="--i:<?php echo (int) $b44_index; ?>; --side:<?php echo (int) $b44_side; ?>; --z:-<?php echo (int) ( 460 + $b44_index * 430 ); ?>px;"
						aria-label="<?php echo esc_attr( sprintf( __( 'بزرگ‌نمایی پروژه %s', 'base-44' ), $b44_item['title'] ) ); ?>">
						<span class="b44-g3d__art">
							<?php if ( $b44_item['video'] ) : ?>
								<video class="b44-g3d__video"
									src="<?php echo esc_url( $b44_item['video'] ); ?>"
									<?php if ( $b44_item['thumb'] ) : ?>poster="<?php echo esc_url( $b44_item['thumb'] ); ?>"<?php endif; ?>
									muted loop playsinline autoplay preload="metadata"
									aria-hidden="true" tabindex="-1"></video>
							<?php elseif ( $b44_item['thumb'] ) : ?>
								<img src="<?php echo esc_url( $b44_item['thumb'] ); ?>"
									alt="<?php echo esc_attr( $b44_item['title'] ); ?>"
									loading="lazy" decoding="async">
							<?php else : ?>
								<span class="b44-g3d__art-empty" aria-hidden="true"><?php echo b44_icon( 'palette' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php endif; ?>

							<?php if ( 'video' === $b44_item['media'] ) : ?>
								<span class="b44-g3d__badge"><?php echo b44_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'ویدیو', 'base-44' ); ?></span>
							<?php elseif ( 'gallery' === $b44_item['media'] ) : ?>
								<span class="b44-g3d__badge"><?php echo b44_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'گالری', 'base-44' ); ?></span>
							<?php endif; ?>
						</span>

						<span class="b44-g3d__plaque">
							<span class="b44-g3d__plaque-title"><?php echo esc_html( $b44_item['title'] ); ?></span>
							<?php if ( $b44_meta ) : ?>
								<span class="b44-g3d__plaque-meta"><?php echo esc_html( implode( ' · ', $b44_meta ) ); ?></span>
							<?php endif; ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="b44-g3d__hud">
			<p class="eyebrow"><?php esc_html_e( 'داخل صفحه لپ‌تاپ', 'base-44' ); ?></p>
			<h2 id="gallery-title" class="b44-g3d__title"><?php echo esc_html( b44_opt( 'gallery_title' ) ); ?></h2>
			<p class="b44-g3d__lead"><?php echo esc_html( b44_opt( 'gallery_lead' ) ); ?></p>

			<?php if ( $b44_terms ) : ?>
				<div class="b44-g3d__filters" data-b44-g3d-filters role="group" aria-label="<?php esc_attr_e( 'فیلتر دسته‌بندی گالری', 'base-44' ); ?>">
					<button type="button" class="b44-g3d__chip is-active" data-b44-g3d-filter data-term="" aria-pressed="true">
						<?php esc_html_e( 'همه', 'base-44' ); ?>
					</button>
					<?php foreach ( $b44_terms as $b44_term ) : ?>
						<button type="button" class="b44-g3d__chip" data-b44-g3d-filter data-term="<?php echo esc_attr( $b44_term->slug ); ?>" aria-pressed="false">
							<?php echo esc_html( $b44_term->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<p class="b44-g3d__hint" aria-hidden="true">
			<span><?php esc_html_e( 'برای قدم زدن در گالری اسکرول کنید', 'base-44' ); ?></span>
			<span class="b44-g3d__hint-line"></span>
		</p>

		<div class="b44-g3d__meter" aria-hidden="true">
			<span class="b44-g3d__meter-bar" data-b44-g3d-meter></span>
		</div>
	</div>
</div>
