<?php
/**
 * Static page.
 *
 * @package Base44
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'b44-page' ); ?>>
		<header class="b44-page-head">
			<div class="b44-shell b44-page-head__inner">
				<p class="eyebrow"><?php echo esc_html( b44_opt( 'brand_name' ) ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="b44-shell b44-page__body<?php echo is_active_sidebar( 'sidebar-1' ) ? ' has-sidebar' : ''; ?>">
			<div class="b44-prose">
				<?php
				the_content();

				wp_link_pages( array(
					'before' => '<nav class="b44-page__pages">' . esc_html__( 'صفحات:', 'base-44' ),
					'after'  => '</nav>',
				) );
				?>
			</div>

			<?php get_sidebar(); ?>
		</div>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="b44-shell b44-page__comments">
				<?php comments_template(); ?>
			</div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
