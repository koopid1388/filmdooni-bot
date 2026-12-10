<?php
/**
 * Capability ticker between the hero and the content sections.
 *
 * @package Base44
 */

$b44_items = array();

foreach ( b44_get_services() as $b44_service ) {
	$b44_items[] = get_the_title( $b44_service );
}

if ( ! $b44_items ) {
	$b44_items = array(
		__( 'هویت بصری', 'base-44' ),
		__( 'کاور ریلز', 'base-44' ),
		__( 'بنر و بیلبورد', 'base-44' ),
		__( 'کارت ویزیت NFC', 'base-44' ),
		__( 'کاتالوگ چاپی', 'base-44' ),
		__( 'تدوین ویدیو', 'base-44' ),
	);
}
?>
<div class="b44-marquee" aria-hidden="true">
	<div class="b44-marquee__track" data-b44-marquee>
		<?php for ( $b44_pass = 0; $b44_pass < 2; $b44_pass++ ) : ?>
			<?php foreach ( $b44_items as $b44_item ) : ?>
				<span class="b44-marquee__item">
					<?php echo esc_html( $b44_item ); ?>
					<span class="b44-marquee__dot">◆</span>
				</span>
			<?php endforeach; ?>
		<?php endfor; ?>
	</div>
</div>
