<?php
/**
 * Marquee strip: the disciplines, in refined Latin type.
 *
 * @package Base44
 */

$b44_items = b44_list_option( 'marquee_items' );

if ( ! $b44_items ) {
	return;
}
?>
<div class="b44-marquee" aria-hidden="true">
	<div class="b44-marquee__track">
		<?php for ( $b44_pass = 0; $b44_pass < 2; $b44_pass++ ) : ?>
			<?php foreach ( $b44_items as $b44_item ) : ?>
				<span class="b44-marquee__item"><?php echo esc_html( $b44_item ); ?></span>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div>
</div>
