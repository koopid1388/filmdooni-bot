<?php
/**
 * Search form.
 *
 * @package Base44
 */

$b44_id = 'search-' . wp_unique_id();
?>
<form role="search" method="get" class="b44-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $b44_id ); ?>"><?php esc_html_e( 'جست‌وجو', 'base-44' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $b44_id ); ?>" class="b44-search__field" name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'جست‌وجو در سایت…', 'base-44' ); ?>">
	<button type="submit" class="b44-search__submit">
		<span><?php esc_html_e( 'جست‌وجو', 'base-44' ); ?></span>
	</button>
</form>
