<?php
/**
 * FAQ accordion, driven by the "سوالات متداول" post type.
 *
 * @package Base44
 */

$b44_faqs = b44_get_faqs();

if ( ! $b44_faqs ) {
	return;
}
?>
<section id="faq" class="b44-section b44-faq" aria-labelledby="faq-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'faq_eyebrow' ) ); ?></p>
				<h2 id="faq-title"><?php echo esc_html( b44_opt( 'faq_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'faq_lead' ) ); ?></p>
		</header>

		<div class="b44-faq__list" data-b44-accordion>
			<?php foreach ( $b44_faqs as $b44_index => $b44_faq ) : ?>
				<?php
				$b44_qid = 'b44-faq-q-' . ( $b44_index + 1 );
				$b44_pid = 'b44-faq-p-' . ( $b44_index + 1 );
				?>
				<div class="b44-faq__item">
					<h3>
						<button type="button" class="b44-faq__q" id="<?php echo esc_attr( $b44_qid ); ?>"
							aria-expanded="false" aria-controls="<?php echo esc_attr( $b44_pid ); ?>">
							<span><?php echo esc_html( get_the_title( $b44_faq ) ); ?></span>
							<span class="b44-faq__icon" aria-hidden="true"></span>
						</button>
					</h3>
					<div class="b44-faq__panel" id="<?php echo esc_attr( $b44_pid ); ?>" role="region"
						aria-labelledby="<?php echo esc_attr( $b44_qid ); ?>">
						<div class="b44-faq__panel-inner">
							<?php echo wp_kses_post( wpautop( get_the_content( null, false, $b44_faq ) ) ); ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
