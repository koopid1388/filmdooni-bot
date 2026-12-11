<?php
/**
 * Template helpers: contact links, Persian numerals, icons, portfolio data.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convert Latin digits to Persian digits.
 *
 * @param string $value Raw value.
 * @return string
 */
function b44_fa_digits( $value ) {
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );

	return str_replace( $latin, $persian, (string) $value );
}

/**
 * Short brand mark shown next to the wordmark.
 *
 * @return string
 */
function b44_brand_mark() {
	$mark = trim( (string) b44_opt( 'brand_mark' ) );

	return $mark ? $mark : 'ح';
}

/**
 * Portfolio projects shaped for the 3D gallery scene.
 *
 * @param int $limit Max number of frames.
 * @return array[]
 */
function b44_gallery_items( $limit = 10 ) {
	$query = b44_portfolio_query( array( 'posts_per_page' => max( 1, (int) $limit ) ) );
	$items = array();

	foreach ( $query->posts as $post ) {
		$terms = get_the_terms( $post->ID, 'portfolio_category' );
		$slugs = ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array();

		$items[] = array(
			'id'      => (int) $post->ID,
			'title'   => get_the_title( $post ),
			'client'  => (string) get_post_meta( $post->ID, '_b44_client', true ),
			'year'    => (string) get_post_meta( $post->ID, '_b44_year', true ),
			'terms'   => $slugs,
			'media'   => get_post_meta( $post->ID, '_b44_media_type', true ) ?: 'image',
			'thumb'   => get_the_post_thumbnail_url( $post->ID, 'b44-card' ),
			'video'   => b44_gallery_video_src( $post->ID ),
			'url'     => get_permalink( $post->ID ),
			'payload' => b44_lightbox_payload( $post->ID ),
		);
	}

	return $items;
}

/**
 * Direct video file URL for a project, so its frame can play inline.
 * Hosted players (Aparat, YouTube, Vimeo) return an empty string.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function b44_gallery_video_src( $post_id ) {
	$media_type = get_post_meta( $post_id, '_b44_media_type', true ) ?: 'image';

	if ( 'video' !== $media_type ) {
		return '';
	}

	$url = (string) get_post_meta( $post_id, '_b44_video_url', true );
	$ext = strtolower( (string) pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );

	return in_array( $ext, array( 'mp4', 'webm', 'ogg', 'm4v' ), true ) ? esc_url_raw( $url ) : '';
}

/**
 * Readable description shown under a project in the viewer.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function b44_project_description( $post_id ) {
	$notes = trim( (string) get_post_meta( $post_id, '_b44_notes', true ) );

	if ( '' !== $notes ) {
		return $notes;
	}

	$excerpt = trim( (string) get_post_field( 'post_excerpt', $post_id ) );

	if ( '' === $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 60 );
	}

	return $excerpt;
}

/**
 * Telegram handle without the leading @.
 *
 * @return string
 */
function b44_telegram_handle() {
	$raw = trim( (string) b44_opt( 'telegram' ) );

	if ( preg_match( '#t\.me/(.+)$#i', $raw, $m ) ) {
		$raw = $m[1];
	}

	return ltrim( trim( $raw ), '@' );
}

/**
 * Public Telegram chat URL, or an empty string when unset.
 *
 * @return string
 */
function b44_telegram_url() {
	$handle = b44_telegram_handle();

	return $handle ? 'https://t.me/' . rawurlencode( $handle ) : '';
}

/**
 * Public e-mail address.
 *
 * @return string
 */
function b44_email() {
	return sanitize_email( (string) b44_opt( 'email' ) );
}

/**
 * tel: link for the configured phone number.
 *
 * @return string
 */
function b44_phone_url() {
	$phone = preg_replace( '/[^\d+]/', '', (string) b44_opt( 'phone' ) );

	return $phone ? 'tel:' . $phone : '';
}

/**
 * Instagram profile URL.
 *
 * @return string
 */
function b44_instagram_url() {
	$raw = trim( (string) b44_opt( 'instagram' ) );

	if ( ! $raw ) {
		return '';
	}

	if ( preg_match( '#^https?://#i', $raw ) ) {
		return $raw;
	}

	return 'https://instagram.com/' . rawurlencode( ltrim( $raw, '@' ) );
}

/**
 * Hero image URL (customizer value, falling back to the bundled photo).
 *
 * @return string
 */
function b44_hero_image_url() {
	$url = (string) b44_opt( 'hero_image' );

	return $url ? $url : B44_URI . '/assets/img/hero.jpg';
}

/**
 * Published services ordered by menu order.
 *
 * @param int $limit Max items (0 = all).
 * @return WP_Post[]
 */
function b44_get_services( $limit = 0 ) {
	$query = new WP_Query( array(
		'post_type'      => 'b44_service',
		'posts_per_page' => $limit ? (int) $limit : 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'no_found_rows'  => true,
	) );

	return $query->posts;
}

/**
 * Service titles, used by the inquiry form selector.
 *
 * @return string[]
 */
function b44_inquiry_service_options() {
	$options = array();

	foreach ( b44_get_services() as $service ) {
		$options[] = get_the_title( $service );
	}

	if ( ! $options ) {
		$options = array(
			__( 'طراحی گرافیک', 'base-44' ),
			__( 'هویت بصری برند', 'base-44' ),
			__( 'چاپ و کاتالوگ', 'base-44' ),
			__( 'بنر و بیلبورد', 'base-44' ),
			__( 'محتوای شبکه‌های اجتماعی', 'base-44' ),
			__( 'تدوین ویدیو', 'base-44' ),
		);
	}

	$options[] = __( 'سایر / مشاوره', 'base-44' );

	return $options;
}

/**
 * Inline SVG icon set (no external requests).
 *
 * @param string $name  Icon name.
 * @param string $class Extra CSS class.
 * @return string
 */
function b44_icon( $name, $class = '' ) {
	$paths = array(
		'palette'  => '<path d="M12 3a9 9 0 1 0 0 18h1.6a1.9 1.9 0 0 0 0-3.8 1.6 1.6 0 0 1 0-3.2H16A5 5 0 0 0 21 9c0-3.3-4-6-9-6Z"/><circle cx="7.5" cy="10" r="1"/><circle cx="10" cy="6.8" r="1"/><circle cx="14.5" cy="7.2" r="1"/>',
		'diamond'  => '<path d="M12 3 4.5 9.2 12 21l7.5-11.8L12 3Z"/><path d="M4.5 9.2h15M12 3v18"/>',
		'printer'  => '<path d="M7 8V4h10v4"/><rect x="4" y="8" width="16" height="8" rx="1.5"/><path d="M7 13h10v7H7z"/>',
		'billboard'=> '<rect x="3" y="5" width="18" height="11" rx="1.5"/><path d="M9 20l1.5-4M15 20l-1.5-4"/>',
		'social'   => '<rect x="4" y="4" width="7" height="10" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/><rect x="4" y="16" width="7" height="4" rx="1.5"/>',
		'film'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M8 5v14M16 5v14M3 10h5M3 14h5M16 10h5M16 14h5"/>',
		'telegram' => '<path d="M21.5 4.5 2.8 11.3c-.9.3-.9 1.5 0 1.8l4.4 1.4 1.7 5.1c.3.8 1.3.9 1.8.3l2.4-2.6 4.5 3.3c.7.5 1.7.1 1.9-.8l3-13.3c.2-.9-.6-1.6-1.5-1.3Z"/><path d="m7.2 14.5 10.6-7.7-8.3 9"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.6 6.4 8.4 6 8.4-6"/>',
		'phone'    => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/>',
		'instagram'=> '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r="1"/>',
		'arrow'    => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'arrow-up' => '<path d="M12 19V5M6 11l6-6 6 6"/>',
		'zoom'     => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5M11 8.5v5M8.5 11h5"/>',
		'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
		'play'     => '<path d="M8 5.5v13l11-6.5-11-6.5Z"/>',
		'grid'     => '<rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="b44-icon %s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( $class ),
		$paths[ $name ]
	);
}

/**
 * Icon name for the nth service card.
 *
 * @param int $index Zero-based index.
 * @return string
 */
function b44_service_icon_name( $index ) {
	$icons = array( 'palette', 'diamond', 'printer', 'billboard', 'social', 'film' );

	return $icons[ $index % count( $icons ) ];
}

/**
 * Portfolio query used by the archive and the home showcase.
 *
 * @param array $args Overrides.
 * @return WP_Query
 */
function b44_portfolio_query( $args = array() ) {
	$defaults = array(
		'post_type'      => 'portfolio',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
	);

	return new WP_Query( wp_parse_args( $args, $defaults ) );
}

/**
 * Card size class derived from the featured image proportions.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function b44_card_span_class( $post_id ) {
	$meta = wp_get_attachment_metadata( get_post_thumbnail_id( $post_id ) );

	if ( empty( $meta['width'] ) || empty( $meta['height'] ) ) {
		return 'b44-card--square';
	}

	$ratio = $meta['height'] / max( 1, $meta['width'] );

	if ( $ratio > 1.15 ) {
		return 'b44-card--tall';
	}

	if ( $ratio < 0.72 ) {
		return 'b44-card--wide';
	}

	return 'b44-card--square';
}

/**
 * Media payload for the lightbox.
 *
 * @param int $post_id Post ID.
 * @return array
 */
function b44_lightbox_payload( $post_id ) {
	$media_type = get_post_meta( $post_id, '_b44_media_type', true ) ?: 'image';
	$items      = array();

	$featured_id = get_post_thumbnail_id( $post_id );
	if ( $featured_id ) {
		$item = b44_image_item( $featured_id, get_the_title( $post_id ) );
		if ( $item ) {
			$items[] = $item;
		}
	}

	if ( 'gallery' === $media_type ) {
		foreach ( b44_get_gallery_ids( $post_id ) as $attachment_id ) {
			if ( (int) $attachment_id !== (int) $featured_id ) {
				$item = b44_image_item( $attachment_id, get_the_title( $post_id ) );
				if ( $item ) {
					$items[] = $item;
				}
			}
		}
	}

	if ( 'video' === $media_type ) {
		$video_url = get_post_meta( $post_id, '_b44_video_url', true );

		if ( $video_url ) {
			$poster_id = (int) get_post_meta( $post_id, '_b44_video_poster', true );
			$poster    = $poster_id ? wp_get_attachment_image_url( $poster_id, 'large' ) : '';
			$ext       = strtolower( pathinfo( wp_parse_url( $video_url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );

			if ( in_array( $ext, array( 'mp4', 'webm', 'ogg', 'mov', 'm4v' ), true ) ) {
				$items[] = array(
					'type'   => 'file',
					'src'    => esc_url_raw( $video_url ),
					'poster' => $poster ? esc_url_raw( $poster ) : '',
				);
			} else {
				$embed = wp_oembed_get( $video_url );
				if ( $embed ) {
					$items[] = array(
						'type'  => 'embed',
						'html'  => $embed,
						'label' => get_the_title( $post_id ),
					);
				}
			}
		}
	}

	/**
	 * Filter the lightbox payload for a project.
	 *
	 * @param array $payload Payload.
	 * @param int   $post_id Post ID.
	 */
	return apply_filters( 'b44_lightbox_payload', array(
		'title'  => get_the_title( $post_id ),
		'client' => get_post_meta( $post_id, '_b44_client', true ),
		'notes'  => b44_project_description( $post_id ),
		'url'    => get_permalink( $post_id ),
		'items'  => $items,
	), $post_id );
}

/**
 * Build one image item for the lightbox.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $alt           Fallback alt text.
 * @return array
 */
function b44_image_item( $attachment_id, $alt = '' ) {
	$full = wp_get_attachment_image_src( $attachment_id, 'full' );

	if ( ! $full ) {
		return array();
	}

	return array(
		'type'   => 'image',
		'src'    => esc_url_raw( $full[0] ),
		'width'  => (int) $full[1],
		'height' => (int) $full[2],
		'alt'    => esc_attr( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ?: $alt ),
	);
}

/**
 * Render a portfolio card.
 *
 * @param int  $post_id Post ID.
 * @param bool $echo    Print or return.
 * @return string
 */
function b44_portfolio_card( $post_id = 0, $echo = true ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$payload = b44_lightbox_payload( $post_id );
	$terms   = get_the_terms( $post_id, 'portfolio_category' );
	$client  = get_post_meta( $post_id, '_b44_client', true );
	$year    = get_post_meta( $post_id, '_b44_year', true );
	$media   = get_post_meta( $post_id, '_b44_media_type', true ) ?: 'image';

	ob_start();
	?>
	<article id="project-<?php echo esc_attr( $post_id ); ?>" class="b44-card <?php echo esc_attr( b44_card_span_class( $post_id ) ); ?>" data-b44-reveal>
		<a class="b44-card__link" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
			data-b44-lightbox="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>"
			aria-label="<?php echo esc_attr( sprintf( __( 'مشاهده پروژه %s', 'base-44' ), get_the_title( $post_id ) ) ); ?>">
			<figure class="b44-card__media">
				<?php if ( has_post_thumbnail( $post_id ) ) : ?>
					<?php
					echo get_the_post_thumbnail( $post_id, 'b44-card', array(
						'class'    => 'b44-card__img',
						'loading'  => 'lazy',
						'decoding' => 'async',
					) );
					?>
				<?php else : ?>
					<span class="b44-card__placeholder" aria-hidden="true"><?php echo b44_icon( 'palette' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>

				<span class="b44-card__veil" aria-hidden="true"></span>

				<?php if ( 'video' === $media ) : ?>
					<span class="b44-card__badge"><?php echo b44_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'ویدیو', 'base-44' ); ?></span>
				<?php elseif ( 'gallery' === $media ) : ?>
					<span class="b44-card__badge"><?php echo b44_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'گالری', 'base-44' ); ?></span>
				<?php endif; ?>

				<span class="b44-card__zoom" aria-hidden="true"><?php echo b44_icon( 'zoom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</figure>

			<div class="b44-card__body">
				<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
					<p class="b44-card__meta">
						<?php echo esc_html( implode( ' · ', wp_list_pluck( $terms, 'name' ) ) ); ?>
						<?php if ( $year ) : ?>
							<span class="b44-card__year"><?php echo esc_html( b44_fa_digits( $year ) ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<h3 class="b44-card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>

				<?php if ( $client ) : ?>
					<p class="b44-card__client"><?php echo esc_html( $client ); ?></p>
				<?php endif; ?>
			</div>
		</a>
	</article>
	<?php
	$html = ob_get_clean();

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	return $html;
}

/**
 * Category filter bar for the portfolio grid.
 *
 * @param string $active_slug Currently active term slug.
 * @param int    $count_all   Total published projects.
 */
function b44_filter_bar( $active_slug = '', $count_all = 0 ) {
	$terms = get_terms( array(
		'taxonomy'   => 'portfolio_category',
		'hide_empty' => true,
	) );

	$archive = get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' );
	?>
	<div class="b44-filter" data-b44-filter>
		<div class="b44-shell b44-filter__inner">
			<span class="b44-filter__label"><?php esc_html_e( 'دسته‌بندی', 'base-44' ); ?></span>
			<ul class="b44-filter__list" role="list">
				<li>
					<a href="<?php echo esc_url( $archive ); ?>" class="b44-filter__btn<?php echo $active_slug ? '' : ' is-active'; ?>"
						data-b44-filter-btn data-term=""
						aria-current="<?php echo $active_slug ? 'false' : 'true'; ?>">
						<?php esc_html_e( 'همه', 'base-44' ); ?>
						<?php if ( $count_all ) : ?>
							<span class="b44-filter__count"><?php echo esc_html( b44_fa_digits( (string) $count_all ) ); ?></span>
						<?php endif; ?>
					</a>
				</li>
				<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
					<?php foreach ( $terms as $term ) : ?>
						<li>
							<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"
								class="b44-filter__btn<?php echo $active_slug === $term->slug ? ' is-active' : ''; ?>"
								data-b44-filter-btn
								data-term="<?php echo esc_attr( $term->slug ); ?>"
								aria-current="<?php echo $active_slug === $term->slug ? 'true' : 'false'; ?>">
								<?php echo esc_html( $term->name ); ?>
								<span class="b44-filter__count"><?php echo esc_html( b44_fa_digits( (string) $term->count ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				<?php endif; ?>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Primary navigation fallback when no menu is assigned yet.
 */
function b44_nav_fallback() {
	/* On the front page plain hashes keep the jump smooth and in-place. */
	$home = is_front_page() ? '' : home_url( '/' );

	$items = array(
		$home . '#gallery'   => __( 'گالری سه‌بعدی', 'base-44' ),
		$home . '#portfolio' => __( 'نمونه‌کارها', 'base-44' ),
		$home . '#services'  => __( 'خدمات', 'base-44' ),
		$home . '#about'     => __( 'درباره من', 'base-44' ),
		$home . '#inquiry'   => __( 'سفارش و تماس', 'base-44' ),
	);

	echo '<ul class="nav__list">';
	foreach ( $items as $url => $label ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Pagination styled for the studio layout.
 */
function b44_pagination() {
	the_posts_pagination( array(
		'mid_size'           => 1,
		'prev_text'          => b44_icon( 'arrow' ) . '<span class="screen-reader-text">' . esc_html__( 'صفحه قبل', 'base-44' ) . '</span>',
		'next_text'          => '<span class="screen-reader-text">' . esc_html__( 'صفحه بعد', 'base-44' ) . '</span>' . b44_icon( 'arrow' ),
		'screen_reader_text' => __( 'صفحه‌بندی نمونه‌کارها', 'base-44' ),
		'class'              => 'b44-pagination',
	) );
}

/**
 * Contact channels as an array of [icon, label, value, url].
 *
 * @return array[]
 */
function b44_contact_channels() {
	$channels = array();

	if ( b44_telegram_url() ) {
		$channels[] = array(
			'icon'  => 'telegram',
			'label' => __( 'تلگرام', 'base-44' ),
			'value' => '@' . b44_telegram_handle(),
			'url'   => b44_telegram_url(),
			'external' => true,
		);
	}

	if ( b44_email() ) {
		$channels[] = array(
			'icon'  => 'mail',
			'label' => __( 'ایمیل', 'base-44' ),
			'value' => b44_email(),
			'url'   => 'mailto:' . b44_email(),
		);
	}

	if ( b44_phone_url() ) {
		$channels[] = array(
			'icon'  => 'phone',
			'label' => __( 'تلفن', 'base-44' ),
			'value' => b44_fa_digits( (string) b44_opt( 'phone' ) ),
			'url'   => b44_phone_url(),
		);
	}

	if ( b44_instagram_url() ) {
		$channels[] = array(
			'icon'  => 'instagram',
			'label' => __( 'اینستاگرام', 'base-44' ),
			'value' => '@' . ltrim( (string) b44_opt( 'instagram' ), '@' ),
			'url'   => b44_instagram_url(),
			'external' => true,
		);
	}

	return $channels;
}
