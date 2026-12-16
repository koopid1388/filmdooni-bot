<?php
/**
 * Final call to action.
 *
 * @package Base44
 */
?>
<section id="final-cta" class="b44-section b44-final" aria-labelledby="final-title">
	<div class="b44-shell">
		<div class="b44-final__inner" data-b44-reveal>
			<p class="eyebrow eyebrow--plain"><?php echo esc_html( b44_opt( 'final_eyebrow' ) ); ?></p>
			<h2 id="final-title" class="b44-final__title"><?php echo esc_html( b44_opt( 'final_title' ) ); ?></h2>
			<p class="b44-final__text"><?php echo esc_html( b44_opt( 'final_text' ) ); ?></p>

			<a class="btn-gold" href="<?php echo esc_url( b44_cta_url( 'final_cta_url', '#contact' ) ); ?>">
				<span><?php echo esc_html( b44_opt( 'final_cta_label' ) ); ?></span>
				<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>
