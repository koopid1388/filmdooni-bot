<?php
/**
 * Blog listing / generic fallback.
 *
 * @package Base44
 */

get_header();

$b44_title = __( 'یادداشت‌ها', 'base-44' );

if ( is_search() ) {
	$b44_title = sprintf( __( 'نتایج جست‌وجو برای «%s»', 'base-44' ), get_search_query() );
} elseif ( is_archive() ) {
	$b44_title = wp_strip_all_tags( get_the_archive_title() );
}
?>
<header class="b44-page-head">
	<div class="b44-shell b44-page-head__inner">
		<p class="eyebrow"><?php esc_html_e( 'استودیو گرافیک حنانه پوربهزاد', 'base-44' ); ?></p>
		<h1><?php echo esc_html( $b44_title ); ?></h1>
	</div>
</header>

<div class="b44-shell b44-blog">
	<?php if ( have_posts() ) : ?>
		<div class="b44-blog__list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'b44-post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="b44-post__media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php the_post_thumbnail( 'b44-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						</a>
					<?php endif; ?>

					<div class="b44-post__body">
						<p class="b44-caption"><?php echo esc_html( b44_fa_digits( get_the_date() ) ); ?></p>
						<h2 class="b44-post__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<p class="b44-post__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<a class="b44-post__more" href="<?php the_permalink(); ?>">
							<span><?php esc_html_e( 'ادامه مطلب', 'base-44' ); ?></span>
							<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php b44_pagination(); ?>
	<?php else : ?>
		<p class="b44-empty"><?php esc_html_e( 'موردی پیدا نشد.', 'base-44' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>

<?php
get_footer();
