<?php
/**
 * Blog / journal archive and generic fallback.
 *
 * @package Base44
 */

get_header();

$b44_title = __( 'مجله خلاقیت', 'base-44' );

if ( is_search() ) {
	$b44_title = sprintf( __( 'نتایج جست‌وجو برای «%s»', 'base-44' ), get_search_query() );
} elseif ( is_archive() ) {
	$b44_title = wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$b44_title = get_the_title( (int) get_option( 'page_for_posts' ) );
}
?>
<header class="b44-page-head">
	<div class="b44-shell b44-page-head__inner">
		<p class="eyebrow"><?php echo esc_html( b44_opt( 'journal_eyebrow' ) ); ?></p>
		<h1><?php echo esc_html( $b44_title ); ?></h1>
		<p class="lead"><?php echo esc_html( b44_opt( 'journal_lead' ) ); ?></p>
	</div>
</header>

<div class="b44-shell b44-blog">
	<?php if ( have_posts() ) : ?>
		<div class="b44-journal__grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'b44-article' ); ?>>
					<a class="b44-article__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'b44-card', array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
						<?php endif; ?>
					</a>

					<p class="b44-article__meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( b44_fa_digits( get_the_date() ) ); ?></time>
						<span class="b44-article__dot" aria-hidden="true"></span>
						<span><?php echo esc_html( b44_reading_time( get_the_ID() ) ); ?></span>
					</p>

					<h2 class="b44-article__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<p class="b44-article__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

					<a class="b44-article__more" href="<?php the_permalink(); ?>">
						<span><?php esc_html_e( 'خواندن مقاله', 'base-44' ); ?></span>
						<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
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
