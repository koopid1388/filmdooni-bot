<?php
/**
 * Why work with me: six quiet differentiators.
 *
 * @package Base44
 */

$b44_items = b44_list_option( 'why_items' );

if ( ! $b44_items ) {
	return;
}
?>
<section id="why" class="b44-section b44-why" aria-labelledby="why-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'why_eyebrow' ) ); ?></p>
				<h2 id="why-title"><?php echo esc_html( b44_opt( 'why_title' ) ); ?></h2>
			</div>
			<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'why_lead' ) ); ?></p>
		</header>

		<ul class="b44-why__grid" role="list">
			<?php foreach ( $b44_items as $b44_item ) : ?>
				<li class="b44-why__item" data-b44-reveal>
					<span class="b44-why__mark" aria-hidden="true"><?php echo b44_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<p class="b44-why__text"><?php echo esc_html( $b44_item ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
