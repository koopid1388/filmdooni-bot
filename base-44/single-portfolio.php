<?php
/**
 * Single project: an editorial case study.
 *
 * @package Base44
 */

get_header();

while ( have_posts() ) :
	the_post();

	$b44_payload  = b44_lightbox_payload( get_the_ID() );
	$b44_terms    = get_the_terms( get_the_ID(), 'portfolio_category' );
	$b44_client   = get_post_meta( get_the_ID(), '_b44_client', true );
	$b44_year     = get_post_meta( get_the_ID(), '_b44_year', true );
	$b44_notes    = get_post_meta( get_the_ID(), '_b44_notes', true );
	$b44_media    = get_post_meta( get_the_ID(), '_b44_media_type', true ) ?: 'image';
	$b44_gallery  = b44_get_gallery_ids( get_the_ID() );
	$b44_video    = 'video' === $b44_media ? get_post_meta( get_the_ID(), '_b44_video_url', true ) : '';
	$b44_case     = array(
		__( 'اهداف پروژه', 'base-44' )    => get_post_meta( get_the_ID(), '_b44_objective', true ),
		__( 'کانسپت خلاقانه', 'base-44' ) => get_post_meta( get_the_ID(), '_b44_concept', true ),
		__( 'فرآیند طراحی', 'base-44' )   => get_post_meta( get_the_ID(), '_b44_process', true ),
	);
	$b44_case     = array_filter( $b44_case );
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

				<?php if ( $b44_case ) : ?>
					<div class="b44-case">
						<?php foreach ( $b44_case as $b44_label => $b44_text ) : ?>
							<section class="b44-case__block">
								<h2 class="b44-case__title"><?php echo esc_html( $b44_label ); ?></h2>
								<p class="b44-case__text"><?php echo esc_html( $b44_text ); ?></p>
							</section>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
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
						<button type="button" class="btn btn-sm" data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $b44_payload ) ); ?>">
							<?php echo b44_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'پخش ویدیو', 'base-44' ); ?></span>
						</button>
					</div>
				<?php endif; ?>

				<a class="b44-project__cta" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
					<span><?php esc_html_e( 'پروژه‌ای مشابه دارید؟', 'base-44' ); ?></span>
					<strong>
						<?php esc_html_e( 'شروع گفتگو', 'base-44' ); ?>
						<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</strong>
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

		<?php
		$b44_related = new WP_Query( array(
			'post_type'      => 'portfolio',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
			'orderby'        => 'rand',
			'no_found_rows'  => true,
		) );
		?>
		<?php if ( $b44_related->have_posts() ) : ?>
			<section class="b44-section b44-section--cream b44-related" aria-labelledby="related-title">
				<div class="b44-shell">
					<header class="b44-section__head">
						<div>
							<p class="eyebrow"><?php esc_html_e( 'پروژه‌های مرتبط', 'base-44' ); ?></p>
							<h2 id="related-title"><?php esc_html_e( 'کارهای دیگری که ممکن است دوست داشته باشید', 'base-44' ); ?></h2>
						</div>
					</header>

					<div class="b44-grid">
						<?php
						$b44_related_index = 0;
						while ( $b44_related->have_posts() ) :
							$b44_related->the_post();
							b44_portfolio_card( get_the_ID(), true, $b44_related_index );
							$b44_related_index++;
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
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
