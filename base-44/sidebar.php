<?php
/**
 * Sidebar.
 *
 * @package Base44
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="b44-sidebar" aria-label="<?php esc_attr_e( 'ستون کنار', 'base-44' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
