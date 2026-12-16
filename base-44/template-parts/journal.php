<?php
/**
 * Creative journal: the three most recent articles.
 *
 * @package Base44
 */

$b44_posts = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $b44_posts->have_posts() ) {
	return;
}

$b44_blog_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/blog/' );
?>
<section id="journal" class="b44-section b44-journal" aria-labelledby="journal-title">
	<div class="b44-shell">
		<header class="b44-section__head">
			<div>
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'journal_eyebrow' ) ); ?></p>
				<h2 id="journal-title"><?php echo esc_html( b44_opt( 'journal_title' ) ); ?></h2>
			</div>
			<div class="b44-section__aside">
				<p class="lead b44-section__lead"><?php echo esc_html( b44_opt( 'journal_lead' ) ); ?></p>
				<a class="b44-section__more" href="<?php echo esc_url( $b44_blog_url ); ?>">
					<span><?php esc_html_e( 'همه مقاله‌ها', 'base-44' ); ?></span>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</header>

		<div class="b44-journal__grid">
			<?php
			while ( $b44_posts->have_posts() ) :
				$b44_posts->the_post();
				?>
				<article id="post-<?php the_ID(); ?>" class="b44-article" data-b44-reveal>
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

					<h3 class="b44-article__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>

					<p class="b44-article__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

					<a class="b44-article__more" href="<?php the_permalink(); ?>">
						<span><?php esc_html_e( 'خواندن مقاله', 'base-44' ); ?></span>
						<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</div>
</section>
