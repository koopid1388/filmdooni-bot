<?php
/**
 * AJAX portfolio filtering (progressive enhancement over taxonomy archives).
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the portfolio grid markup for a category (or all categories).
 */
function b44_ajax_filter_portfolio() {
	check_ajax_referer( 'b44_ajax', 'nonce' );

	$term  = isset( $_POST['term'] ) ? sanitize_title( wp_unslash( $_POST['term'] ) ) : '';
	$paged = isset( $_POST['paged'] ) ? max( 1, absint( $_POST['paged'] ) ) : 1;

	$args = array(
		'posts_per_page' => 12,
		'paged'          => $paged,
	);

	if ( $term ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'portfolio_category',
				'field'    => 'slug',
				'terms'    => $term,
			),
		);
	}

	$query = b44_portfolio_query( $args );

	ob_start();

	if ( $query->have_posts() ) {
		$index = 0;

		while ( $query->have_posts() ) {
			$query->the_post();
			b44_portfolio_card( get_the_ID(), true, $index );
			$index++;
		}
	} else {
		echo '<p class="b44-empty">' . esc_html__( 'در این دسته هنوز پروژه‌ای منتشر نشده است.', 'base-44' ) . '</p>';
	}

	wp_reset_postdata();

	wp_send_json_success( array(
		'html'  => ob_get_clean(),
		'found' => (int) $query->found_posts,
		'label' => b44_fa_digits( (string) $query->found_posts ),
	) );
}
add_action( 'wp_ajax_b44_filter_portfolio', 'b44_ajax_filter_portfolio' );
add_action( 'wp_ajax_nopriv_b44_filter_portfolio', 'b44_ajax_filter_portfolio' );
