<?php
/**
 * Lightbox / zoom modal shell. Content is injected by interaction.js from the
 * data-b44-lightbox payload attached to each portfolio card.
 *
 * @package Base44
 */

?>
<div id="b44-lightbox" class="b44-lightbox" data-b44-lightbox-root hidden>
	<div class="b44-lightbox__scrim" data-b44-lb-close aria-hidden="true"></div>

	<div class="b44-lightbox__dialog" role="dialog" aria-modal="true" aria-labelledby="b44-lb-title" aria-describedby="b44-lb-meta">
		<div class="b44-lightbox__bar">
			<div class="b44-lightbox__headings">
				<p class="b44-lightbox__kicker" id="b44-lb-meta" data-b44-lb-meta></p>
				<h2 class="b44-lightbox__title" id="b44-lb-title" data-b44-lb-title></h2>
			</div>

			<div class="b44-lightbox__tools">
				<button type="button" class="b44-lightbox__btn" data-b44-lb-zoom aria-pressed="false">
					<?php echo b44_icon( 'zoom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'بزرگ‌نمایی', 'base-44' ); ?></span>
				</button>
				<a class="b44-lightbox__btn b44-lightbox__btn--link" data-b44-lb-link href="#">
					<span><?php esc_html_e( 'صفحه پروژه', 'base-44' ); ?></span>
				</a>
				<button type="button" class="b44-lightbox__btn" data-b44-lb-close>
					<?php echo b44_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="screen-reader-text"><?php esc_html_e( 'بستن', 'base-44' ); ?></span>
				</button>
			</div>
		</div>

		<div class="b44-lightbox__stage" data-b44-lb-stage tabindex="0"></div>

		<div class="b44-lightbox__text" data-b44-lb-text hidden>
			<p class="b44-lightbox__desc" data-b44-lb-desc></p>
		</div>

		<div class="b44-lightbox__foot">
			<button type="button" class="b44-lightbox__nav" data-b44-lb-prev>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'قبلی', 'base-44' ); ?></span>
			</button>
			<span class="b44-lightbox__count" data-b44-lb-count aria-live="polite"></span>
			<button type="button" class="b44-lightbox__nav" data-b44-lb-next>
				<span><?php esc_html_e( 'بعدی', 'base-44' ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>
</div>
