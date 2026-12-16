<?php
/**
 * Social band: monochrome links to the designer's channels.
 *
 * @package Base44
 */

$b44_social = b44_social_links();

if ( ! $b44_social ) {
	return;
}
?>
<section id="social" class="b44-section b44-section--tight b44-social" aria-labelledby="social-title">
	<div class="b44-shell">
		<p class="eyebrow eyebrow--plain"><?php echo esc_html( b44_opt( 'social_eyebrow' ) ); ?></p>
		<h2 id="social-title" class="b44-social__title"><?php echo esc_html( b44_opt( 'social_title' ) ); ?></h2>
		<p class="b44-social__lead"><?php echo esc_html( b44_opt( 'social_lead' ) ); ?></p>

		<ul class="b44-social__list" role="list">
			<?php foreach ( $b44_social as $b44_item ) : ?>
				<li>
					<a class="b44-social__link" href="<?php echo esc_url( $b44_item['url'] ); ?>"
						target="_blank" rel="noopener noreferrer">
						<span class="b44-social__icon" aria-hidden="true"><?php echo b44_icon( $b44_item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="b44-social__label"><?php echo esc_html( $b44_item['label'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
