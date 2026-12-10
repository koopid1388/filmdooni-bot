<?php
/**
 * Single project.
 *
 * @package Base44
 */

get_header();

while ( have_posts() ) :
	the_post();

	$b44_payload = b44_lightbox_payload( get_the_ID() );
	$b44_terms   = get_the_terms( get_the_ID(), 'portfolio_category' );
	$b44_client  = get_post_meta( get_the_ID(), '_b44_client', true );
	$b44_year    = get_post_meta( get_the_ID(), '_b44_year', true );
	$b44_notes   = get_post_meta( get_the_ID(), '_b44_notes', true );
	$b44_media   = get_post_meta( get_the_ID(), '_b44_media_type', true ) ?: 'image';
	$b44_gallery = 'gallery' === $b44_media ? b44_get_gallery_ids( get_the_ID() ) : array();
	$b44_video   = 'video' === $b44_media ? get_post_meta( get_the_ID(), '_b44_video_url', true ) : '';
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'b44-project' ); ?>>
		<header class="b44-shell b44-project__head">
			<div class="b44-project__intro">
				<?php if ( $b44_terms && ! is_wp_error( $b44_terms ) ) : ?>
					<p class="eyebrow"><?php echo esc_html( implode( ' · ', wp_list_pluck( $b44_terms, 'name' ) ) ); ?></p>
				<?php endif; ?>
				<h1 class="b44-project__title"><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="lead b44-project__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>

			<dl class="b44-project__meta">
				<?php if ( $b44_client ) : ?>
					<div>
						<dt><?php esc_html_e( 'کارفرما', 'base-44' ); ?></dt>
						<dd><?php echo esc_html( $b44_client ); ?></dd>
					</div>
				<?php endif; ?>
				<?php if ( $b44_year ) : ?>
					<div>
						<dt><?php esc_html_e( 'سال', 'base-44' ); ?></dt>
						<dd><?php echo esc_html( b44_fa_digits( $b44_year ) ); ?></dd>
					</div>
				<?php endif; ?>
				<div>
					<dt><?php esc_html_e( 'خدمت', 'base-44' ); ?></dt>
					<dd><?php echo esc_html( $b44_terms && ! is_wp_error( $b44_terms ) ? implode( '، ', wp_list_pluck( $b44_terms, 'name' ) ) : '—' ); ?></dd>
				</div>
			</dl>
		</header>

		<div class="b44-shell">
			<a class="b44-project__stage"
				href="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ?: get_permalink() ); ?>"
				data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $b44_payload ) ); ?>"
				aria-label="<?php esc_attr_e( 'باز کردن نمای نزدیک', 'base-44' ); ?>">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php
					the_post_thumbnail( 'b44-wide', array(
						'class'         => 'b44-project__img',
						'fetchpriority' => 'high',
						'decoding'      => 'async',
					) );
					?>
				<?php endif; ?>
				<span class="b44-project__hint">
					<?php echo b44_icon( 'zoom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'نمای نزدیک', 'base-44' ); ?></span>
				</span>
			</a>
		</div>

		<div class="b44-shell b44-project__body">
			<div class="b44-project__content b44-prose">
				<?php the_content(); ?>
			</div>

			<aside class="b44-project__aside">
				<?php if ( $b44_notes ) : ?>
					<div class="b44-project__notes">
						<h2 class="b44-project__subtitle"><?php esc_html_e( 'یادداشت پروژه', 'base-44' ); ?></h2>
						<p><?php echo esc_html( $b44_notes ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $b44_video ) : ?>
					<div class="b44-project__notes">
						<h2 class="b44-project__subtitle"><?php esc_html_e( 'ویدیو', 'base-44' ); ?></h2>
						<button type="button" class="btn-ghost" data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $b44_payload ) ); ?>">
							<?php echo b44_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'پخش ویدیو', 'base-44' ); ?></span>
						</button>
					</div>
				<?php endif; ?>

				<a class="b44-project__cta" href="<?php echo esc_url( home_url( '/#inquiry' ) ); ?>">
					<span><?php esc_html_e( 'پروژه‌ای مشابه دارید؟', 'base-44' ); ?></span>
					<strong><?php esc_html_e( 'شروع گفتگو', 'base-44' ); ?></strong>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</aside>
		</div>

		<?php if ( $b44_gallery ) : ?>
			<div class="b44-shell b44-project__gallery">
				<h2 class="b44-project__subtitle"><?php esc_html_e( 'گالری پروژه', 'base-44' ); ?></h2>
				<ul class="b44-project__thumbs" role="list">
					<?php foreach ( $b44_gallery as $b44_attachment ) : ?>
						<li>
							<button type="button" class="b44-project__thumb"
								data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $b44_payload ) ); ?>"
								data-b44-lightbox-index="<?php echo esc_attr( (string) ( array_search( $b44_attachment, $b44_gallery, true ) + 1 ) ); ?>">
								<?php echo wp_get_attachment_image( $b44_attachment, 'medium', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<nav class="b44-shell b44-project__nav" aria-label="<?php esc_attr_e( 'پیمایش پروژه‌ها', 'base-44' ); ?>">
			<?php
			$b44_prev = get_previous_post();
			$b44_next = get_next_post();
			?>
			<?php if ( $b44_prev ) : ?>
				<a class="b44-project__navlink" href="<?php echo esc_url( get_permalink( $b44_prev ) ); ?>">
					<span class="b44-project__navlabel"><?php esc_html_e( 'پروژه قبلی', 'base-44' ); ?></span>
					<strong><?php echo esc_html( get_the_title( $b44_prev ) ); ?></strong>
				</a>
			<?php endif; ?>
			<?php if ( $b44_next ) : ?>
				<a class="b44-project__navlink b44-project__navlink--next" href="<?php echo esc_url( get_permalink( $b44_next ) ); ?>">
					<span class="b44-project__navlabel"><?php esc_html_e( 'پروژه بعدی', 'base-44' ); ?></span>
					<strong><?php echo esc_html( get_the_title( $b44_next ) ); ?></strong>
				</a>
			<?php endif; ?>
		</nav>
	</article>
	<?php
endwhile;

get_footer();
