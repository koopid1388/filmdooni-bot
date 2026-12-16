<?php
/**
 * Single blog post.
 *
 * @package Base44
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'b44-single' ); ?>>
		<header class="b44-page-head">
			<div class="b44-shell b44-page-head__inner">
				<p class="eyebrow">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( b44_fa_digits( get_the_date() ) ); ?></time>
					<span aria-hidden="true">·</span>
					<?php echo esc_html( b44_reading_time( get_the_ID() ) ); ?>
				</p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="b44-shell">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="b44-single__media">
					<?php the_post_thumbnail( 'b44-wide', array( 'fetchpriority' => 'high', 'decoding' => 'async' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="b44-prose">
				<?php
				the_content();

				wp_link_pages( array(
					'before' => '<nav class="b44-page__pages">' . esc_html__( 'صفحات:', 'base-44' ),
					'after'  => '</nav>',
				) );
				?>
			</div>
		</div>

		<nav class="b44-shell b44-project__nav" aria-label="<?php esc_attr_e( 'پیمایش نوشته‌ها', 'base-44' ); ?>">
			<?php
			$b44_prev = get_previous_post();
			$b44_next = get_next_post();
			?>
			<?php if ( $b44_prev ) : ?>
				<a class="b44-project__navlink" href="<?php echo esc_url( get_permalink( $b44_prev ) ); ?>">
					<span class="b44-project__navlabel"><?php esc_html_e( 'نوشته قبلی', 'base-44' ); ?></span>
					<strong><?php echo esc_html( get_the_title( $b44_prev ) ); ?></strong>
				</a>
			<?php endif; ?>
			<?php if ( $b44_next ) : ?>
				<a class="b44-project__navlink b44-project__navlink--next" href="<?php echo esc_url( get_permalink( $b44_next ) ); ?>">
					<span class="b44-project__navlabel"><?php esc_html_e( 'نوشته بعدی', 'base-44' ); ?></span>
					<strong><?php echo esc_html( get_the_title( $b44_next ) ); ?></strong>
				</a>
			<?php endif; ?>
		</nav>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="b44-shell b44-single__comments">
				<?php comments_template(); ?>
			</div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
